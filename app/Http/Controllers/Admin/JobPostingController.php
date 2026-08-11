<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use App\Models\User;
use App\Models\Worker;
use App\Models\Factory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Traits\BulkActions;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class JobPostingController extends Controller
{
    use BulkActions;

    public function index(Request $request)
    {
        $this->authorize('view_job_posting');

        $query = JobPosting::with('manager');

        if ($request->get('scope') === 'abroad') {
            $query->where('is_domestic', 0);
        } else {
            $query->where('is_domestic', 1);
        }

        // Search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('region', 'like', "%{$s}%")
                    ->orWhere('work_type', 'like', "%{$s}%")
                    ->orWhere('requirements', 'like', "%{$s}%")
                    ->orWhere('benefits', 'like', "%{$s}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sort
        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowed = ['id', 'name', 'posted_date', 'start_date', 'end_date', 'quantity', 'status', 'created_at'];
        $query->orderBy(in_array($sortColumn, $allowed) ? $sortColumn : 'created_at', $sortOrder);

        $perPage = $request->get('per_page', 20);
        $jobPostings = $query->paginate($perPage)->withQueryString();
        $managers = User::orderBy('name')->get(['id', 'name']);
        $factories = Factory::orderBy('name')->get(['id', 'name']);

        return view('admin.job-postings.index', compact('jobPostings', 'sortColumn', 'sortOrder', 'managers', 'factories'));
    }

    private function buildFilterQuery(Request $request)
    {
        $query = JobPosting::query();

        if ($request->get('scope') === 'abroad') {
            $query->where('is_domestic', 0);
        } else {
            $query->where('is_domestic', 1);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('region', 'like', "%{$s}%")
                    ->orWhere('work_type', 'like', "%{$s}%")
                    ->orWhere('requirements', 'like', "%{$s}%")
                    ->orWhere('benefits', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query;
    }

    public function bulkDestroy(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildFilterQuery($request), 'delete_job_posting');
    }

    public function create(Request $request)
    {
        $this->authorize('create_job_posting');
        $managers = User::orderBy('name')->get(['id', 'name']);
        $factories = Factory::orderBy('name')->get(['id', 'name']);
        $departments = \App\Models\Department::orderBy('name')->get(['id', 'name']);

        $jobPosting = new JobPosting();
        $jobPosting->is_domestic = $request->get('scope') === 'abroad' ? 0 : 1;

        return view('admin.job-postings.create', compact('managers', 'factories', 'departments', 'jobPosting'));
    }

    public function store(Request $request)
    {
        $this->authorize('create_job_posting');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_domestic' => 'boolean',
            'age' => 'nullable|string|max:255',
            'job_description' => 'nullable|string|max:255',
            'recruitment_period' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'manager_id' => 'nullable|exists:users,id',
            'factory_id' => 'nullable|exists:factories,id',
            'posted_date' => 'nullable|date',
            'status' => 'nullable|string|max:100',
            'work_type' => 'nullable|string|max:100',
            'work_shift' => 'nullable|string|max:255',
            'ot_work_shift' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'interview_location' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'interview_time' => 'nullable|string|max:255',
            'interview_bring' => 'nullable|string',
            'quantity' => 'nullable|integer|min:0',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'salaries' => 'nullable|array',
            'salaries.*.title' => 'required_with:salaries|string|max:255',
            'salaries.*.amount' => 'required_with:salaries|string|max:255',
            'salaries.*.is_bonus' => 'nullable|boolean',
            'notification_department_ids' => 'nullable|array',
            'notification_department_ids.*' => 'exists:departments,id',
            'notifications' => 'nullable|array',
            'notifications.*.required_days' => 'required_with:notifications|numeric|min:0',
            'notifications.*.content' => 'required_with:notifications|string',
        ]);

        $jobPosting = JobPosting::create($validated);

        if ($request->has('salaries') && is_array($request->salaries)) {
            foreach ($request->salaries as $salary) {
                $jobPosting->salaries()->create([
                    'title' => $salary['title'],
                    'amount' => $salary['amount'],
                    'is_bonus' => ! empty($salary['is_bonus']),
                ]);
            }
        }

        if ($request->has('notifications') && is_array($request->notifications)) {
            $departmentIds = $request->input('notification_department_ids', []);
            foreach ($request->notifications as $notif) {
                if (empty($notif['required_days'])) continue;
                $config = $jobPosting->notificationConfigs()->create([
                    'required_days' => $notif['required_days'],
                    'content' => $notif['content'] ?? '',
                ]);
                $config->departments()->sync($departmentIds);
            }
        }

        $scope = $jobPosting->is_domestic ? 'domestic' : 'abroad';
        return redirect()->route('admin.job-postings.index', ['scope' => $scope])->with('success', 'Tin tuyển dụng đã được tạo thành công.');
    }

    public function show(JobPosting $jobPosting)
    {
        $this->authorize('view_job_posting');

        return view('admin.job-postings.show', compact('jobPosting'));
    }

    public function edit(JobPosting $jobPosting)
    {
        $this->authorize('update_job_posting');
        $jobPosting->load(['salaries', 'notificationConfigs.departments']);
        $managers = User::orderBy('name')->get(['id', 'name']);
        $factories = Factory::orderBy('name')->get(['id', 'name']);
        $departments = \App\Models\Department::orderBy('name')->get(['id', 'name']);

        return view('admin.job-postings.edit', compact('jobPosting', 'managers', 'factories', 'departments'));
    }

    public function update(Request $request, JobPosting $jobPosting)
    {
        $this->authorize('update_job_posting');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_domestic' => 'boolean',
            'age' => 'nullable|string|max:255',
            'job_description' => 'nullable|string|max:255',
            'recruitment_period' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'manager_id' => 'nullable|exists:users,id',
            'factory_id' => 'nullable|exists:factories,id',
            'posted_date' => 'nullable|date',
            'status' => 'nullable|string|max:100',
            'work_type' => 'nullable|string|max:100',
            'work_shift' => 'nullable|string|max:255',
            'ot_work_shift' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'interview_location' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'interview_time' => 'nullable|string|max:255',
            'interview_bring' => 'nullable|string',
            'quantity' => 'nullable|integer|min:0',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'salaries' => 'nullable|array',
            'salaries.*.title' => 'required_with:salaries|string|max:255',
            'salaries.*.amount' => 'required_with:salaries|string|max:255',
            'salaries.*.is_bonus' => 'nullable|boolean',
            'notification_department_ids' => 'nullable|array',
            'notification_department_ids.*' => 'exists:departments,id',
            'notifications' => 'nullable|array',
            'notifications.*.required_days' => 'required_with:notifications|numeric|min:0',
            'notifications.*.content' => 'required_with:notifications|string',
        ]);

        $jobPosting->update($validated);

        $jobPosting->salaries()->delete();
        if ($request->has('salaries') && is_array($request->salaries)) {
            foreach ($request->salaries as $salary) {
                $jobPosting->salaries()->create([
                    'title' => $salary['title'],
                    'amount' => $salary['amount'],
                    'is_bonus' => ! empty($salary['is_bonus']),
                ]);
            }
        }

        $jobPosting->notificationConfigs()->delete();
        if ($request->has('notifications') && is_array($request->notifications)) {
            $departmentIds = $request->input('notification_department_ids', []);
            foreach ($request->notifications as $notif) {
                if (empty($notif['required_days'])) continue;
                $config = $jobPosting->notificationConfigs()->create([
                    'required_days' => $notif['required_days'],
                    'content' => $notif['content'] ?? '',
                ]);
                $config->departments()->sync($departmentIds);
            }
        }

        $scope = $jobPosting->is_domestic ? 'domestic' : 'abroad';
        return redirect()->route('admin.job-postings.index', ['scope' => $scope])->with('success', 'Cập nhật tin tuyển dụng thành công.');
    }

    public function destroy(JobPosting $jobPosting)
    {
        $this->authorize('delete_job_posting');
        $jobPosting->delete();

        return redirect()->route('admin.job-postings.index')->with('success', 'Xóa tin tuyển dụng thành công.');
    }

    public function getApplicants(JobPosting $jobPosting)
    {
        $this->authorize('view_job_posting');
        $applicants = $jobPosting->applicants()->orderBy('created_at', 'desc')->get();

        return response()->json($applicants);
    }

    public function storeApplicant(Request $request, JobPosting $jobPosting)
    {
        $this->authorize('update_job_posting');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'position' => 'nullable|string|max:255',
            'interview_time' => 'nullable|date',
            'status' => 'nullable|string|max:255',
            'interview_result' => 'nullable|string',
            'source' => 'nullable|string|max:255',
            'onboarding_date' => 'nullable|date',
            'note' => 'nullable|string',
            'cv_file' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        if ($request->filled('phone')) {
            $duplicate = \App\Models\Worker::with(['recruiter', 'user', 'inputDepartment'])->where('phone', $request->phone)->first();
            if ($duplicate) {
                $recruiterName = $duplicate->recruiter ? $duplicate->recruiter->name : 'Chưa phân công';
                $creatorName = $duplicate->user ? $duplicate->user->name : 'Tự động';
                $deptName = $duplicate->inputDepartment ? $duplicate->inputDepartment->name : 'Không rõ';
                
                $msg = "Số điện thoại [{$request->phone}] đã tồn tại trong hệ thống. Chi tiết bản ghi cũ: Nhân viên phụ trách: {$recruiterName} | Người nhập: {$creatorName} | Phòng ban: {$deptName}.";
                
                return response()->json([
                    'success' => false,
                    'message' => $msg
                ], 422);
            }
        }
        if ($request->hasFile('cv_file')) {
            $path = $request->file('cv_file')->store('applicants/cvs', 'public');
            $validated['cv_file'] = $path;
        }

        $validated['input_department_id'] = \Auth::user()->department_id;
        $validated['demand'] = $jobPosting->is_domestic ? 'Việc làm trong nước' : 'Xuất khẩu';
        $applicant = $jobPosting->applicants()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Lưu ứng viên thành công.',
            'applicant' => $applicant,
        ]);
    }

    public function importApplicants(Request $request, JobPosting $jobPosting)
    {
        $this->authorize('update_job_posting');

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        try {
            $file = $request->file('file');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Skip header (row 1-2 based on the image provided)
            // Real data starts from row 3
            $count = 0;
            $duplicates = [];
            foreach ($rows as $index => $row) {
                if ($index < 2) {
                    continue;
                } // Skip first 2 rows if they are headers

                if (empty($row[1])) {
                    continue;
                } // Skip if Name is empty

                $phone = $row[9] ?? null;
                if (!empty($phone) && \Auth::check()) {
                    $duplicate = \App\Models\Worker::with(['recruiter', 'user', 'inputDepartment'])->where('phone', $phone)->first();
                    if ($duplicate) {
                        $recruiterName = $duplicate->recruiter ? $duplicate->recruiter->name : 'Chưa phân công';
                        $creatorName = $duplicate->user ? $duplicate->user->name : 'Tự động';
                        $deptName = $duplicate->inputDepartment ? $duplicate->inputDepartment->name : 'Không rõ';

                        $duplicates[] = [
                            'name'   => $row[1],
                            'phone'  => $phone,
                            'detail' => "Số điện thoại [{$phone}] đã tồn tại. Nhân viên phụ trách: {$recruiterName} | Người nhập: {$creatorName} | Phòng ban: {$deptName}.",
                        ];
                        continue; // Bỏ qua dòng trùng, tiếp tục dòng kế
                    }
                }

                $jobPosting->applicants()->create([
                    'name' => $row[1] ?? '',
                    'position' => $row[2] ?? '',
                    'interview_time' => $this->parseDate($row[3] ?? null),
                    'status' => $row[4] ?? '',
                    'interview_result' => $row[5] ?? '',
                    'source' => $row[6] ?? '',
                    'onboarding_date' => $this->parseDate($row[7] ?? null),
                    'note' => $row[8] ?? '',
                    'phone' => $row[9] ?? null,
                    'email' => $row[10] ?? null,
                    'input_department_id' => \Auth::user()->department_id,
                    'demand' => $jobPosting->is_domestic ? 'Việc làm trong nước' : 'Xuất khẩu',
                ]);
                $count++;
            }

            return response()->json([
                'success'    => true,
                'count'      => $count,
                'message'    => "Đã nhập thành công {$count} ứng viên" . (count($duplicates) > 0 ? ', ' . count($duplicates) . ' dòng bị trùng đã bỏ qua.' : '.'),
                'duplicates' => $duplicates,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi nhập file: '.$e->getMessage(),
            ], 500);
        }
    }

    public function updateApplicant(Request $request, Worker $applicant)
    {
        $this->authorize('update_job_posting');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'position' => 'nullable|string|max:255',
            'interview_time' => 'nullable|date',
            'status' => 'nullable|string|max:255',
            'interview_result' => 'nullable|string',
            'source' => 'nullable|string|max:255',
            'onboarding_date' => 'nullable|date',
            'note' => 'nullable|string',
            'cv_file' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        if ($request->hasFile('cv_file')) {
            if ($applicant->cv_file) {
                Storage::disk('public')->delete($applicant->cv_file);
            }
            $path = $request->file('cv_file')->store('applicants/cvs', 'public');
            $validated['cv_file'] = $path;
        }

        $applicant->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật ứng viên thành công.',
            'applicant' => $applicant,
        ]);
    }

    public function destroyApplicant(Worker $applicant)
    {
        $this->authorize('update_job_posting');
        
        if ($applicant->cv_file) {
            Storage::disk('public')->delete($applicant->cv_file);
        }
        
        $applicant->delete();

        return response()->json(['success' => true, 'message' => 'Đã xóa ứng viên.']);
    }
    public function exportApplicants(JobPosting $jobPosting)
    {
        $this->authorize('view_job_posting');
        $applicants = $jobPosting->applicants()->orderBy('created_at', 'desc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set Headers
        $headers = ['STT', 'Họ tên', 'Vị trí', 'Thời gian PV', 'Tình trạng', 'Kết quả PV', 'Nguồn CV', 'Ngày nhận việc', 'Ghi chú', 'SĐT', 'Email'];
        foreach ($headers as $key => $header) {
            $sheet->setCellValue([$key + 1, 1], $header);
        }

        // Add Data
        foreach ($applicants as $index => $app) {
            $row = $index + 2;
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $app->name);
            $sheet->setCellValue('C' . $row, $app->position);
            $sheet->setCellValue('D' . $row, $app->interview_time ? \Carbon\Carbon::parse($app->interview_time)->format('H:i d/m/Y') : '');
            $sheet->setCellValue('E' . $row, $app->status);
            $sheet->setCellValue('F' . $row, $app->interview_result);
            $sheet->setCellValue('G' . $row, $app->source);
            $sheet->setCellValue('H' . $row, $app->onboarding_date ? \Carbon\Carbon::parse($app->onboarding_date)->format('d/m/Y') : '');
            $sheet->setCellValue('I' . $row, $app->note);
            $sheet->setCellValue('J' . $row, $app->phone);
            $sheet->setCellValue('K' . $row, $app->email);
        }

        // Style headers
        $sheet->getStyle('A1:K1')->getFont()->setBold(true);
        foreach (range('A', 'K') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Danh_sach_ung_vien_' . \Illuminate\Support\Str::slug($jobPosting->name) . '.xlsx';
        
        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $fileName);
    }

    public function publicApply(Request $request, JobPosting $job_posting)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'position' => 'nullable|string|max:255',
                'cv_file' => 'nullable|file|mimes:pdf|max:5120',
            ]);

            if ($request->hasFile('cv_file')) {
                $path = $request->file('cv_file')->store('applicants/cvs', 'public');
                $validated['cv_file'] = $path;
            }

            $validated['source'] = 'Website';
            $validated['demand'] = $job_posting->is_domestic ? 'Việc làm trong nước' : 'Xuất khẩu';
            $validated['status'] = 'Data chăm sóc';

            $job_posting->applicants()->create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã ứng tuyển! Hồ sơ của bạn đã được gửi thành công.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi máy chủ: ' . $e->getMessage()
            ], 500);
        }
    }

    private function parseDate($value)
    {
        if (empty($value)) {
            return null;
        }
        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
        } catch (\Exception $e) {
            return null;
        }
    }
    public function getSalaries(JobPosting $jobPosting)
    {
        $this->authorize('view_job_posting');
        $salaries = $jobPosting->salaries()->orderBy('is_bonus', 'asc')->get();

        return response()->json($salaries);
    }
}
