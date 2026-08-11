<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InspectionProcess;
use App\Models\InspectionStep;
use App\Models\InspectionStepItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InspectionProcessController extends Controller
{
    public function index()
    {
        $this->authorize('view_inspection_process');
        $processes = InspectionProcess::with(['steps.items'])->get();
        $users = \App\Models\User::where('is_active', 1)
            ->whereHas('role', function ($query) {
                $query->whereRaw('LOWER(name) = ?', ['admin'])
                      ->orWhereHas('permissions', function ($q) {
                          $q->where('name', 'approve_proposal');
                      });
            })
            ->select('id', 'name')
            ->get();
        return view('admin.inspection_processes.index', compact('processes', 'users'));
    }

    public function store(Request $request)
    {
        $this->authorize('create_inspection_process');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $process = InspectionProcess::create($validated);

            // Tự động tạo Bước 1 với người duyệt là cấp trên
            $step = $process->steps()->create([
                'title' => 'Bước 1',
                'amount' => 0,
                'order_index' => 0,
            ]);

            $step->items()->create([
                'content' => 'Cấp trên trực tiếp phê duyệt',
                'is_required' => true,
                'requires_approval' => true,
                'require_all_approvers' => false,
                'approvers' => ['manager'],
                'field_type' => 'file',
                'order_index' => 0,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Lỗi khi tạo quy trình: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Lỗi khi tạo quy trình: ' . $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json($process->load('steps.items'));
        }

        return redirect()->route('admin.inspection-processes.index')->with('success', 'Quy trình mới đã được tạo với Bước 1 mặc định.');
    }

    public function update(Request $request, InspectionProcess $inspection_process)
    {
        $this->authorize('update_inspection_process');
        // This method handles saving the entire structure (Steps + Items)
        // Expecting JSON payload: { steps: [ { title, items: [ { content, is_required, field_type } ] } ] }

        $data = $request->validate([
            'steps' => 'nullable|array',
            'steps.*.title' => 'required|string',
            'steps.*.rawAmount' => 'nullable|numeric|min:0',
            'steps.*.items' => 'nullable|array',
            'steps.*.items.*.content' => 'required|string',
            'steps.*.items.*.is_required' => 'boolean',
            'steps.*.items.*.requires_approval' => 'boolean',
            'steps.*.items.*.require_all_approvers' => 'boolean',
            'steps.*.items.*.approvers' => 'nullable|array',
            'steps.*.items.*.field_type' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Remove old steps (cascade delete items)
            $inspection_process->steps()->delete();

            if (!empty($data['steps'])) {
                foreach ($data['steps'] as $stepIndex => $stepData) {
                    $step = $inspection_process->steps()->create([
                        'title' => $stepData['title'],
                        'amount' => $stepData['rawAmount'] ?? 0,
                        'order_index' => $stepIndex,
                    ]);

                    if (!empty($stepData['items'])) {
                        foreach ($stepData['items'] as $itemIndex => $itemData) {
                            $step->items()->create([
                                'content' => $itemData['content'],
                                'is_required' => $itemData['is_required'] ?? true,
                                'requires_approval' => $itemData['requires_approval'] ?? false,
                                'require_all_approvers' => $itemData['require_all_approvers'] ?? false,
                                'approvers' => $itemData['approvers'] ?? null,
                                'field_type' => $itemData['field_type'] ?? 'file',
                                'order_index' => $itemIndex,
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return response()->json(['message' => 'Cấu hình quy trình đã được lưu thành công.', 'process' => $inspection_process->load('steps.items')]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Lỗi khi lưu: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(InspectionProcess $inspection_process)
    {
        $this->authorize('delete_inspection_process');
        $inspection_process->delete();
        return redirect()->route('admin.inspection-processes.index')->with('success', 'Quy trình đã được xóa.');
    }
}
