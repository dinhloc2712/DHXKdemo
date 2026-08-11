<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProposalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view_proposal');

        $user = Auth::user();
        
        $query = Proposal::with(['creator', 'steps.approvals.user'])->latest();
        
        // Admin displays all, other users can only see their own, subordinates', and assigned proposals
        if (!$user->isAdmin()) {
            $subordinateIds = $user->getAllSubordinateIds();
            $query->where(function($q) use ($user, $subordinateIds) {
                $q->where('user_id', $user->id)
                  ->when(!empty($subordinateIds), function($sq) use ($subordinateIds) {
                      $sq->orWhereIn('user_id', $subordinateIds);
                  })
                  ->orWhereHas('steps.approvals', function($aq) use ($user) {
                      $aq->where('user_id', $user->id);
                  });
            });
        }

        $proposals = $query->get()->map(function ($p) use ($user) {
            // Append serve URLs for attachments
            $p->attachment_urls = collect($p->attachment_files ?? [])->map(function ($filename) {
                return [
                    'filename' => $filename,
                    'url' => route('admin.media.serve', ['filename' => $filename]),
                ];
            })->values()->toArray();

            $p->can_approve = false;
            $p->active_step_level = null;

            if ($p->status === 'pending') {
                $activeStep = $p->steps->where('status', 'pending')->sortBy('step_level')->first();
                $p->active_step_level = $activeStep ? $activeStep->step_level : null;

                if ($activeStep) {
                    $p->can_approve = $activeStep->approvals->where('user_id', $user->id)->where('status', 'pending')->isNotEmpty();
                }
            }

            // Strip metadata JSON suffix from content for UI display
            if (str_contains($p->content, "\n\n---JSON_DATA---\n")) {
                $parts = explode("\n\n---JSON_DATA---\n", $p->content);
                $p->content = $parts[0];
            }

            return $p;
        });

        $users = \App\Models\User::where('is_active', 1)
            ->whereHas('role', function ($query) {
                $query->whereRaw('LOWER(name) = ?', ['admin'])
                      ->orWhereHas('permissions', function ($q) {
                          $q->where('name', 'approve_proposal');
                      });
            })
            ->select('id', 'name')
            ->get();
        

        $processes = \App\Models\InspectionProcess::with('steps.items')->where('is_active', true)->get();

        return view('admin.proposals.index', compact('proposals', 'users', 'processes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create_proposal');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'content' => 'required|string',
            'amount'  => 'nullable|numeric|min:0',
            'priority' => ['nullable', 'string', \Illuminate\Validation\Rule::in(\App\Enums\ProposalPriority::values())],
            'steps' => 'required|array|min:1',
            'steps.*.type'      => 'required|in:and,or',
            'steps.*.name'      => 'nullable|string|max:255',
            'steps.*.approvers' => 'required|array|min:1',
            'steps.*.approvers.*' => ['required', function($attribute, $value, $fail) {
                if ($value !== 'manager' && !\App\Models\User::where('id', $value)->exists()) {
                    $fail('Người duyệt không hợp lệ.');
                }
            }],
            'steps.*.files'     => 'nullable|array',
            'steps.*.files.*'   => 'file|max:20480',
            'reference_type'    => 'nullable|string|max:255',
            'reference_id'      => 'nullable|integer',
            'payment_metadata'  => 'nullable|string',
        ]);

        $metadata = null;
        $amount = $validated['amount'] ?? null;
        if (!empty($validated['payment_metadata'])) {
            $decoded = json_decode($validated['payment_metadata'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $metadata = $decoded;
                if (isset($decoded['total_amount'])) {
                    $amount = $decoded['total_amount'];
                }
            }
        }

        $proposal = Proposal::create([
            'title'            => $validated['title'],
            'category'         => $validated['category'],
            'content'          => $validated['content'],
            'amount'           => $amount,
            'priority'         => $validated['priority'] ?? \App\Enums\ProposalPriority::Normal->value,
            'user_id'          => Auth::id(),
            'status'           => 'pending',
            'reference_type'   => $validated['reference_type'] ?? null,
            'reference_id'     => $validated['reference_id'] ?? null,
            'metadata'         => $metadata,
        ]);

        foreach ($validated['steps'] as $index => $stepData) {
            $stepFilenames = [];
            $stepFiles = $request->file("steps.{$index}.files");
            if (!empty($stepFiles)) {
                foreach ($stepFiles as $file) {
                    $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $ext = $file->getClientOriginalExtension();
                    $filename = 'proposal_' . time() . '_' . \Illuminate\Support\Str::slug($originalName) . '.' . $ext;
                    $file->storeAs('/', $filename, 'private');
                    $stepFilenames[] = $filename;
                }
            }

            $step = $proposal->steps()->create([
                'step_level'       => $index + 1,
                'name'             => $stepData['name'] ?? null,
                'approval_type'    => $stepData['type'],
                'status'           => 'pending',
                'attachment_files' => !empty($stepFilenames) ? $stepFilenames : null,
            ]);

            $creator = Auth::user();
            $resolvedApprovers = [];
            foreach ($stepData['approvers'] as $userId) {
                if ($userId === 'manager') {
                    // Resolve 'manager' → user_id trên bảng users = cấp trên trực tiếp
                    if ($creator && $creator->user_id) {
                        $resolvedApprovers[] = $creator->user_id;
                    }
                    // Nếu user chưa được gán cấp trên → bỏ qua, không thêm tất cả
                } else {
                    $resolvedApprovers[] = $userId;
                }
            }
            $resolvedApprovers = array_values(array_filter(array_unique($resolvedApprovers)));
            if (!empty($resolvedApprovers)) {
                $resolvedApprovers = \App\Models\User::whereIn('id', $resolvedApprovers)->pluck('id')->toArray();
            }

            // Nếu không có người duyệt hợp lệ → báo lỗi rõ ràng
            if (empty($resolvedApprovers)) {
                $proposal->steps()->delete();
                $proposal->delete();
                return redirect()->back()->with('error', 'Không thể tạo đề xuất: Bước ' . ($index + 1) . ' không có người duyệt hợp lệ. Tài khoản của bạn chưa được gán cấp trên trực tiếp, vui lòng liên hệ quản trị viên hoặc chọn người duyệt cụ thể.');
            }

            foreach ($resolvedApprovers as $userId) {
                $step->approvals()->create([
                    'user_id' => $userId,
                    'status'  => 'pending',
                ]);
            }
        }

        $firstStep = $proposal->steps()->where('step_level', 1)->first();
        if ($firstStep && $firstStep->approvals->isNotEmpty()) {
            $approverIds = $firstStep->approvals->pluck('user_id')->map(fn($id) => (string)$id)->toArray();
            $link = '<br><br><a href="' . route('admin.proposals.index') . '?proposal_id=' . $proposal->id . '" class="btn btn-sm btn-primary">Xem chi tiết đề xuất</a>';
            \App\Models\News::create([
                'title' => 'Bạn có một đề xuất mới cần duyệt từ ' . Auth::user()->name,
                'content' => 'Bạn được chỉ định duyệt đề xuất "' . $proposal->title . '" do ' . Auth::user()->name . ' tạo.' . $link,
                'recipient_type' => 'user',
                'recipient_ids' => $approverIds,
                'created_by' => Auth::id()
            ]);
        }

        return redirect()->back()->with('success', 'Đã tạo đề xuất thành công.');
    }

    /**
     * Upload additional files to a proposal step (AJAX).
     */
    public function uploadFile(Request $request, \App\Models\ProposalStep $step)
    {
        $this->authorize('create_proposal');

        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|max:10240',
        ]);

        $existing = $step->attachment_files ?? [];
        $newFiles = [];

        foreach ($request->file('files') as $file) {
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $ext = $file->getClientOriginalExtension();
            $filename = 'proposal_step_' . $step->id . '_' . time() . '_' . Str::slug($originalName) . '.' . $ext;
            $file->storeAs('/', $filename, 'private');
            $newFiles[] = $filename;
        }

        $step->attachment_files = array_merge($existing, $newFiles);
        $step->save();

        $urls = collect($step->attachment_files)->map(fn($f) => [
            'filename' => $f,
            'url' => route('admin.media.serve', ['filename' => $f]),
        ])->values()->toArray();

        return response()->json(['success' => true, 'attachment_urls' => $urls]);
    }

    /**
     * Delete a specific file from a proposal step (AJAX).
     */
    public function deleteFile(Request $request, \App\Models\ProposalStep $step)
    {
        $this->authorize('create_proposal');

        $request->validate(['filename' => 'required|string']);
        $filename = $request->filename;

        $files = $step->attachment_files ?? [];
        if (!in_array($filename, $files)) {
            return response()->json(['success' => false, 'message' => 'File không tồn tại trên bước này.'], 404);
        }

        // Remove from storage
        if (Storage::disk('private')->exists($filename)) {
            Storage::disk('private')->delete($filename);
        }

        $step->attachment_files = array_values(array_filter($files, fn($f) => $f !== $filename));
        $step->save();

        return response()->json(['success' => true]);
    }

    /**
     * Update the status of the specified resource in storage.
     */
    public function updateStatus(Request $request, Proposal $proposal)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:status,rejected|nullable|string',
            'comment' => 'required_if:status,approved|nullable|string',
        ]);

        $user = Auth::user();

        // 1. Locate the active step (lowest step_level with status = pending)
        $activeStep = collect($proposal->steps)->where('status', 'pending')->sortBy('step_level')->first();

        if (!$activeStep) {
            return back()->withErrors('Đề xuất này đã kết thúc quá trình duyệt.');
        }

        // 2. Check if current user is an assigned approver at this step and hasn't acted yet
        $approval = $activeStep->approvals()->where('user_id', $user->id)->where('status', 'pending')->first();

        if (!$approval) {
            abort(403, 'Bạn không được chỉ định là người duyệt ở bước này.');
        }

        // 3. Handle Reject
        if ($validated['status'] === 'rejected') {
            // Log rejection
            $approval->update([
                'status'   => 'rejected',
                'comment'  => $validated['rejection_reason'],
                'acted_at' => now(),
            ]);

            // Set all other pending approvals in this step to skipped
            $activeStep->approvals()
                ->where('id', '!=', $approval->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'skipped'
                ]);

            // Mark active step as rejected
            $activeStep->update(['status' => 'rejected']);

            // Xoá các thông báo "cần duyệt" của đề xuất này để tránh hiện chuông báo
            \App\Models\News::where('content', 'like', '%proposal_id=' . $proposal->id . '%')
                ->where(function($q) {
                    $q->where('title', 'like', '%cần duyệt%')
                      ->orWhere('title', 'like', '%phê duyệt%');
                })
                ->delete();

            // DELETE all subsequent steps and their approvals from the database
            $subsequentSteps = $proposal->steps()->where('step_level', '>', $activeStep->step_level)->get();
            foreach ($subsequentSteps as $subStep) {
                $subStep->approvals()->delete();
                $subStep->delete();
            }

            // Mark proposal as rejected (ending the approval process immediately!)
            $proposal->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason']
            ]);

            // Gửi thông báo (News) cho người tạo đề xuất
            $stepName = $activeStep->name ? $activeStep->name : 'Tầng ' . $activeStep->step_level;
            $link = '<br><br><a href="' . route('admin.proposals.index') . '?proposal_id=' . $proposal->id . '" class="btn btn-sm btn-primary">Xem chi tiết đề xuất</a>';
            \App\Models\News::create([
                'title' => 'Đề xuất bị từ chối',
                'content' => 'Đề xuất "' . $proposal->title . '" của bạn đã bị từ chối ở bước: ' . $stepName . ".<br>Lý do từ chối: " . $validated['rejection_reason'] . $link,
                'recipient_type' => 'user',
                'recipient_ids' => [(string) $proposal->user_id],
                'created_by' => $user->id
            ]);

            // Đồng bộ ngược: Từ chối LeaveRequest liên kết (nếu có)
            $linkedLeave = $proposal->leaveRequest;
            if ($linkedLeave && $linkedLeave->status !== 'rejected') {
                $linkedLeave->update([
                    'status' => 'rejected',
                    'manager_id' => $user->id,
                ]);
            }

            return redirect()->back()->with('error', 'Đề xuất đã bị từ chối và kết thúc quá trình duyệt.');
        }


        // 4. Handle Approve
        if ($validated['status'] === 'approved') {
            $approval->update([
                'status'   => 'approved',
                'comment'  => $validated['comment'] ?? 'Đã duyệt',
                'acted_at' => now(),
            ]);

            $stepCompleted = false;

            if ($activeStep->approval_type === 'or') {
                $stepCompleted = true; // Any single approval is enough
            } else {
                // approval_type == 'and' -> check if no pending approvals left
                $pendingCount = $activeStep->approvals()->where('status', 'pending')->count();
                if ($pendingCount === 0) {
                    $stepCompleted = true;
                }
            }

            if ($stepCompleted) {
                // Mark step as approved and optionally skip others
                if ($activeStep->approval_type === 'or') {
                    $activeStep->approvals()->where('status', 'pending')->update(['status' => 'skipped']);
                }
                $activeStep->update(['status' => 'approved']);

                // Xoá các thông báo "cần duyệt" của bước này để tránh hiện chuông báo cho những người còn lại
                \App\Models\News::where('content', 'like', '%proposal_id=' . $proposal->id . '%')
                    ->where(function($q) {
                        $q->where('title', 'like', '%cần duyệt%')
                          ->orWhere('title', 'like', '%phê duyệt%');
                    })
                    ->delete();

                // Find if there is a next step
                $nextStep = $proposal->steps()->where('step_level', '>', $activeStep->step_level)->orderBy('step_level')->first();

                if (!$nextStep) {
                    // No more steps -> proposal fully approved
                    $proposal->update(['status' => 'approved']);

                     // Đồng bộ ngược: Duyệt LeaveRequest liên kết (nếu có)
                    $linkedLeave = $proposal->leaveRequest;
                    if ($linkedLeave && $linkedLeave->status !== 'approved') {
                        $linkedLeave->update([
                            'status' => 'approved',
                            'manager_id' => $user->id,
                            'approver_name' => $user->name,
                        ]);

                        // Đồng bộ ngày phép có lương/tăng ca và cập nhật bảng lương nháp
                        if ($linkedLeave->type === 'paid') {
                            app(\App\Http\Controllers\Admin\WorkShiftController::class)->syncPaidLeaveToConfigFromProposal($linkedLeave);
                        } elseif ($linkedLeave->type === 'compensatory') {
                            app(\App\Http\Controllers\Admin\WorkShiftController::class)->syncCompensatoryLeaveFromProposal($linkedLeave);
                        } elseif ($linkedLeave->type === 'overtime') {
                            app(\App\Http\Controllers\Admin\WorkShiftController::class)->syncOvertimeToPayrollFromProposal($linkedLeave);
                        } elseif ($linkedLeave->type === 'attendance_clarification') {
                            app(\App\Http\Controllers\Admin\WorkShiftController::class)->syncAttendanceClarificationFromProposal($linkedLeave);
                        } elseif ($linkedLeave->type === 'business_trip') {
                            app(\App\Http\Controllers\Admin\WorkShiftController::class)->syncBusinessTripFromProposal($linkedLeave);
                        }
                    } elseif ($proposal->category === 'Đề xuất tăng ca phòng ban') {
                        app(\App\Http\Controllers\Admin\WorkShiftController::class)->syncDeptShiftFromProposal($proposal);
                    }

                    // Notify creator that the proposal is fully approved
                    $link = '<br><br><a href="' . route('admin.proposals.index') . '?proposal_id=' . $proposal->id . '" class="btn btn-sm btn-primary">Xem chi tiết đề xuất</a>';
                    \App\Models\News::create([
                        'title' => 'Đề xuất đã được duyệt hoàn toàn',
                        'content' => 'Đề xuất "' . $proposal->title . '" của bạn đã được duyệt thành công.' . $link,
                        'recipient_type' => 'user',
                        'recipient_ids' => [(string) $proposal->user_id],
                        'created_by' => $user->id
                    ]);

                    return redirect()->back()->with('success', 'Đã duyệt toàn bộ đề xuất thành công.');
                }

                // Send notification to creator and next step's approvers
                $nextApproverIds = $nextStep->approvals->pluck('user_id')->map(fn($id) => (string)$id)->toArray();
                $link = '<br><br><a href="' . route('admin.proposals.index') . '?proposal_id=' . $proposal->id . '" class="btn btn-sm btn-primary">Xem chi tiết đề xuất</a>';
                
                \App\Models\News::create([
                    'title' => 'Đề xuất đã được duyệt một bước',
                    'content' => 'Đề xuất "' . $proposal->title . '" của bạn đã được duyệt ở bước: ' . ($activeStep->name ?: 'Tầng ' . $activeStep->step_level) . '. Đang chuyển sang bước tiếp theo.' . $link,
                    'recipient_type' => 'user',
                    'recipient_ids' => [(string) $proposal->user_id],
                    'created_by' => $user->id
                ]);

                if (!empty($nextApproverIds)) {
                    \App\Models\News::create([
                        'title' => 'Bạn có một đề xuất mới cần duyệt từ ' . (optional($proposal->creator)->name ?? 'nhân viên'),
                        'content' => 'Đề xuất "' . $proposal->title . '" vừa chuyển đến bước của bạn.' . $link,
                        'recipient_type' => 'user',
                        'recipient_ids' => $nextApproverIds,
                        'created_by' => $user->id
                    ]);
                }

                return redirect()->back()->with('success', 'Đã duyệt tầng hiện tại. Chuyển cấp phê duyệt tiếp theo.');
            }

            return redirect()->back()->with('success', 'Đã ghi nhận phê duyệt, cần chờ các người khác trong tầng xác nhận.');
        }

        return redirect()->back();
    }

    /**
     * Start MatBao CA Document Signature process (Synchronous)
     */
    public function signDocument(Request $request, Proposal $proposal)
    {
        $this->authorize('approve_proposal');

        $user = Auth::user();
        $stepId = $request->input('step_id');
        $activeStep = $stepId ? $proposal->steps()->find($stepId) : $proposal->steps()->where('status', 'pending')->orderBy('step_level')->first();
        if (!$activeStep) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy bước duyệt nào hợp lệ.']);
        }

        $approval = $activeStep->approvals()->where('user_id', $user->id)->first();
        if (!$approval) {
            return response()->json(['success' => false, 'message' => 'Bạn không có quyền thao tác ở bước này.']);
        }

        try {
            $matbaoService = new \App\Services\MatBaoService($user);

            // Find the first PDF attachment
            $attachments = $activeStep->attachment_files ?? [];
            $pdfAttachment = null;
            $originalPdfIndex = -1;
            
            foreach ($attachments as $index => $filename) {
                if (is_string($filename) && strtolower(pathinfo($filename, PATHINFO_EXTENSION)) === 'pdf') {
                    $pdfAttachment = $filename;
                    $originalPdfIndex = $index;
                    break;
                }
            }

            if (!$pdfAttachment || !Storage::disk('private')->exists($pdfAttachment)) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Không tìm thấy file PDF đính kèm. Bạn phải tải lên ít nhất 1 file PDF để thực hiện ký số văn bản.'
                ]);
            }

            // 1. Read PDF and convert to Base64
            $pdfContent = Storage::disk('private')->get($pdfAttachment);
            $base64Pdf = base64_encode($pdfContent);

            // 2. Call MatBao CA
            $signConfig = [];
            if ($request->has('page')) $signConfig['Page'] = (int)$request->input('page');
            if ($request->has('x')) $signConfig['X'] = (int)$request->input('x');
            if ($request->has('y')) $signConfig['Y'] = (int)$request->input('y');
            
            $signedBase64 = $matbaoService->signPdf($base64Pdf, $signConfig);

            // 3. Decode and save the signed PDF
            $decodedPdf = base64_decode($signedBase64);
            $pathInfo = pathinfo($pdfAttachment);
            $signedFilename = $pathInfo['filename'] . '_signed_' . time() . '.pdf';
            
            Storage::disk('private')->put($signedFilename, $decodedPdf);

            // 4. Update the proposal attachments (replace or append)
            // User requested to remove the unsigned PDF from the proposal
            // We'll replace the original PDF filename with the new signed one in the array
            if (isset($originalPdfIndex)) {
                $attachments[$originalPdfIndex] = $signedFilename;
            } else {
                $attachments[] = $signedFilename;
            }
            $activeStep->attachment_files = array_values($attachments);
            $activeStep->save();

            return response()->json([
                'success' => true, 
                'message' => 'Ký tài liệu thành công. Đã tạo bản sao có chứa chữ ký số.',
                'signed_file' => route('admin.media.serve', ['filename' => $signedFilename])
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('MatBao CA sign error', ['msg' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Viettel MySign - Bước 1: Upload file + gửi yêu cầu ký
     * Trả về transactionId + fileId để frontend polling
     */
    public function mySignDocument(Request $request, Proposal $proposal)
    {
        $this->authorize('approve_proposal');

        $user = Auth::user();

        $stepId = $request->input('step_id');
        $activeStep = $stepId ? $proposal->steps()->find($stepId) : $proposal->steps()->where('status', 'pending')->orderBy('step_level')->first();
        if (!$activeStep) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy bước duyệt nào hợp lệ.']);
        }

        // Allow signing any step as long as they are an approver for that step
        $approval = $activeStep->approvals()->where('user_id', $user->id)->first();
        if (!$approval) {
            return response()->json(['success' => false, 'message' => 'Bạn không có quyền thao tác ở bước này.']);
        }

        // Tìm file PDF
        $attachments = $activeStep->attachment_files ?? [];
        $pdfFilename = null;
        $pdfIndex    = -1;
        
        // Nếu client gửi lên tên file cụ thể
        $requestedFilename = rtrim(basename(parse_url($request->input('filename', ''), PHP_URL_PATH)));

        foreach ($attachments as $idx => $f) {
            if (is_string($f) && strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'pdf') {
                if ($requestedFilename && $f !== $requestedFilename) {
                    continue; // Bỏ qua nếu không đúng file được yêu cầu
                }
                $pdfFilename = $f;
                $pdfIndex    = $idx;
                break;
            }
        }

        if (!$pdfFilename || !Storage::disk('private')->exists($pdfFilename)) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy file PDF đính kèm. Vui lòng tải lên ít nhất 1 file PDF để thực hiện ký số.'
            ]);
        }

        try {
            $mySign = app(\App\Services\MySignService::class)->setUser($user);

            // Copy file PDF sang temp để truyền path cho service
            $pdfContent  = Storage::disk('private')->get($pdfFilename);
            $tmpPath     = sys_get_temp_dir() . '/' . $pdfFilename;
            file_put_contents($tmpPath, $pdfContent);

            // Vị trí chữ ký từ request
            $page       = (int)   $request->input('page', 1);
            $ptX        = (int)   $request->input('x', 10);
            $ptY        = (int)   $request->input('y', 10);
            $pageHeight = (float) $request->input('pageHeight', 842); // A4 = 842pt
            $stampH     = 70; // heightRectangle

            // MySign dùng bottom-left origin (PDF chuẩn), canvas dùng top-left → cần đảo Y
            $apiY = max(0, (int)($pageHeight - $ptY - $stampH));

            $display = [[
                'page'            => $page,
                'coorX'           => $ptX,
                'coorY'           => $apiY,   // ← đã convert sang bottom-left
                'widthRectangle'  => 200,
                'heightRectangle' => $stampH,
            ]];

            // Ảnh chữ ký của user (nếu có)
            $signatureImageBase64 = null;
            if ($user->mysign_signature_image && Storage::disk('public')->exists($user->mysign_signature_image)) {
                $signatureImageBase64 = base64_encode(Storage::disk('public')->get($user->mysign_signature_image));
            }

            // Kéo renderType từ request, mặc định 2 (Text + Logo trái)
            $renderType = (int) $request->input('renderType', 2);

            // Upload file → fileId
            $fileId = $mySign->uploadFile($tmpPath, $proposal->title, $display, $signatureImageBase64, $renderType);

            // Gửi yêu cầu ký → transactionId
            $transactionId = $mySign->signFile($fileId, 'Ký duyệt: ' . $proposal->title);

            @unlink($tmpPath);

            return response()->json([
                'success'        => true,
                'file_id'        => $fileId,
                'transaction_id' => $transactionId,
                'pdf_index'      => $pdfIndex,
                'pdf_filename'   => $pdfFilename,
                'step_id'        => $activeStep->id,
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('MySign upload/sign error', [
                'msg'   => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Viettel MySign - Bước 2: Poll trạng thái ký (frontend gọi mỗi 3s)
     * Khi status = "1" → download file đã ký, lưu storage, cập nhật proposal
     */
    public function mySignPoll(Request $request, Proposal $proposal)
    {
        $this->authorize('approve_proposal');

        $user          = Auth::user();
        $transactionId = $request->query('transaction_id');
        $fileId        = (int) $request->query('file_id');
        $pdfFilename   = $request->query('pdf_filename');
        $pdfIndex      = (int) $request->query('pdf_index', -1);
        $stepId        = $request->query('step_id');

        if (!$transactionId || !$fileId) {
            return response()->json(['success' => false, 'message' => 'Thiếu tham số transaction_id hoặc file_id.']);
        }

        $activeStep = $stepId ? $proposal->steps()->find($stepId) : $proposal->steps()->where('status', 'pending')->orderBy('step_level')->first();
        if (!$activeStep) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy bước duyệt nào hợp lệ.']);
        }

        try {
            $mySign = app(\App\Services\MySignService::class)->setUser($user);

            $signResult  = $mySign->checkSignStatus($transactionId);
            $status      = (string)($signResult['status'] ?? '');
            $description = mb_strtolower($signResult['description'] ?? '');

            // ── Ký thành công ──────────────────────────────────────────────
            if ($status === '1') {
                // Kiểm tra file đã được apply chữ ký chưa
                $fileStatus = $mySign->checkFileStatus($fileId, $transactionId);
                if (($fileStatus['status'] ?? 0) !== 1) {
                    return response()->json([
                        'success' => true,
                        'status'  => 'pending',
                        'message' => 'Đang xử lý file sau ký...',
                    ]);
                }

                // Download file đã ký và ghi đè
                $pdfContent     = $mySign->downloadSignedFile($fileId);
                $signedFilename = $pdfFilename ?: 'proposal_' . time() . '.pdf';
                
                Storage::disk('private')->put($signedFilename, $pdfContent);

                // Nếu là overwrite thì tên không đổi, không cần append mảng mới
                // nhưng để cẩn thận, ta update array values:
                $attachments = $activeStep->attachment_files ?? [];
                if ($pdfIndex >= 0 && isset($attachments[$pdfIndex])) {
                    $attachments[$pdfIndex] = $signedFilename;
                } else {
                    $attachments[] = $signedFilename;
                    $activeStep->attachment_files = array_values(array_unique($attachments));
                    $activeStep->save();
                }

                return response()->json([
                    'success'     => true,
                    'status'      => 'done',
                    'message'     => 'Ký số thành công! File đã được lưu.',
                    'signed_file' => route('admin.media.serve', ['filename' => $signedFilename]),
                ]);
            }

            // ── Vẫn đang chờ người dùng xác nhận ──────────────────────────
            // status "0" hoặc description cho thấy đang chờ
            $isWaiting = $status === '0'
                || str_contains($description, 'chờ')
                || str_contains($description, 'xác nhận')
                || str_contains($description, 'waiting')
                || str_contains($description, 'pending')
                || $status === '';   // chưa có status rõ ràng

            if ($isWaiting) {
                return response()->json([
                    'success' => true,
                    'status'  => 'pending',
                    'message' => 'Đang chờ xác nhận trên điện thoại...',
                ]);
            }

            // ── Thực sự thất bại (từ chối, hết hạn, lỗi server...) ────────
            return response()->json([
                'success' => false,
                'status'  => 'failed',
                'message' => 'Ký số thất bại: ' . ($signResult['description'] ?? 'Lỗi không xác định') . ' (status=' . $status . ')',
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('MySign poll error', ['msg' => $e->getMessage()]);
            return response()->json(['success' => false, 'status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Receive a PDF (with QR already embedded client-side via pdf-lib.js),
     * save it to private storage, and update the proposal's attachment_files.
     */
    public function embedQr(Request $request, Proposal $proposal)
    {
        $this->authorize('approve_proposal');

        $request->validate([
            'pdf_base64'    => 'required|string',
            'original_filename' => 'nullable|string',
            'pdf_index'     => 'nullable|integer',
        ]);

        try {
            $stepId     = $request->input('step_id');
            $activeStep = $stepId ? $proposal->steps()->find($stepId) : $proposal->steps()->orderBy('step_level', 'desc')->first();

            if (!$activeStep) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy bước duyệt nào hợp lệ.']);
            }

            // Decode base64 PDF sent from client (pdf-lib modified bytes)
            $pdfBytes = base64_decode($request->input('pdf_base64'));

            if (!$pdfBytes || strlen($pdfBytes) < 100) {
                return response()->json(['success' => false, 'message' => 'Dữ liệu PDF không hợp lệ.'], 422);
            }

            // Ghi đè file cũ
            $originalFilename = $request->input('original_filename', 'proposal_' . time() . '.pdf');
            
            Storage::disk('private')->put($originalFilename, $pdfBytes);

            // Cập nhật mảng attachment (giữ nguyên nếu overwrite)
            $attachments = $activeStep->attachment_files ?? [];
            $pdfIndex    = $request->input('pdf_index', -1);

            if ($pdfIndex >= 0 && isset($attachments[$pdfIndex])) {
                $attachments[$pdfIndex] = $originalFilename;
            } else {
                $attachments[] = $originalFilename;
                $activeStep->attachment_files = array_values(array_unique($attachments));
                $activeStep->save();
            }

            return response()->json([
                'success'      => true,
                'message'      => 'Đã dán QR vào PDF thành công!',
                'new_filename' => $originalFilename,
                'step_id'      => $activeStep->id,
                'new_url'      => route('admin.media.serve', ['filename' => $originalFilename]),
                'attachment_urls' => collect($activeStep->attachment_files)->map(fn($f) => [
                    'filename' => $f,
                    'url'      => route('admin.media.serve', ['filename' => $f]),
                ])->values()->toArray(),
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('embedQr error', ['msg' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proposal $proposal)
    {
        $this->authorize('delete_proposal');

        // Delete attached files from storage
        foreach ($proposal->steps as $step) {
            foreach ($step->attachment_files ?? [] as $filename) {
                if (Storage::disk('private')->exists($filename)) {
                    Storage::disk('private')->delete($filename);
                }
            }
        }

        // Xóa LeaveRequest liên kết (nếu có) và tính lại phép/lương
        $linkedLeave = $proposal->leaveRequest;
        if ($linkedLeave) {
            $wasApprovedPaid = ($linkedLeave->status === 'approved' && $linkedLeave->type === 'paid');
            $wasApprovedClarification = ($linkedLeave->status === 'approved' && $linkedLeave->type === 'attendance_clarification');
            $wasApprovedBusinessTrip = ($linkedLeave->status === 'approved' && $linkedLeave->type === 'business_trip');
            $linkedLeave->delete();
            if ($wasApprovedPaid) {
                app(\App\Http\Controllers\Admin\WorkShiftController::class)->syncPaidLeaveToConfigFromProposal($linkedLeave);
            } elseif ($wasApprovedClarification) {
                app(\App\Http\Controllers\Admin\WorkShiftController::class)->deleteAttendanceClarificationFromProposal($linkedLeave);
            } elseif ($wasApprovedBusinessTrip) {
                app(\App\Http\Controllers\Admin\WorkShiftController::class)->deleteBusinessTripFromProposal($linkedLeave);
            }
        }

        $proposal->delete();

        return redirect()->back()->with('success', 'Đã xóa đề xuất thành công.');
    }
}
