<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Traits\BulkActions;

class OrdersManagementController extends Controller
{
    use BulkActions;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view_orders');

        $sortColumn = $request->get('sort_by', 'order_code');
        $sortOrder = $request->get('sort_order', 'asc');

        $query = Order::query()->with(['candidates']);

        if ($request->filled('search_order')) {
            $search = $request->search_order;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('market', 'like', "%{$search}%")
                    ->orWhere('order_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('search_status') && $request->search_status !== 'all') {
            $query->where('status', $request->search_status);
        }

        if ($request->filled('search_market') && $request->search_market !== 'all') {
            $query->where('market', $request->search_market);
        }

        if ($request->filled('search_type') && $request->search_type !== 'all') {
            $query->where('order_type', $request->search_type);
        }

        $allowedSorts = ['order_code', 'created_at', 'name', 'quantity', 'market', 'order_type', 'status'];

        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy('orders.' . $sortColumn, $sortOrder);
        } else {
            $query->orderBy('orders.created_at', 'desc');
        }

        $perPage = $request->input('per_page_order', 20);

        $stats = Order::query()
            ->selectRaw('
                COUNT(id) AS total_orders,
                SUM(CASE WHEN status = "recruiting" THEN 1 ELSE 0 END) AS recruiting_orders,
                SUM(CASE WHEN status = "closed" THEN 1 ELSE 0 END) AS closed_orders,
                SUM(quantity) AS total_quantity
            ')->first();

        $orders = $query->paginate($perPage)->appends($request->query());

        $processingStudents = StudentProfile::where('profile_type', StudentProfile::PROFILE_TYPE_PROCESSING)
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'student_code']);

        return view('admin.orders-management.index', compact('orders', 'stats', 'sortColumn', 'sortOrder', 'processingStudents'));
    }

    private function buildFilterQuery(Request $request)
    {
        $query = Order::query()->with(['candidates']);

        if ($request->filled('search_order')) {
            $search = $request->search_order;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('market', 'like', "%{$search}%")
                    ->orWhere('order_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('search_status') && $request->search_status !== 'all') {
            $query->where('status', $request->search_status);
        }

        if ($request->filled('search_market') && $request->search_market !== 'all') {
            $query->where('market', $request->search_market);
        }

        if ($request->filled('search_type') && $request->search_type !== 'all') {
            $query->where('order_type', $request->search_type);
        }

        return $query;
    }

    public function bulkDestroy(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildFilterQuery($request), 'delete_orders');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create_orders');

        $request->validate([
            'order_code' => 'required|string|max:50|unique:orders,order_code',
            'name' => 'required|string|max:255',
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',
            'quantity' => 'required|integer|min:1',
            'market' => 'required|string',
            'order_type' => 'required|string',
            'status' => 'required|in:recruiting,closed',
            'amount' => 'required|numeric|min:0',
            'note' => 'nullable|string',
            'candidate_ids' => 'nullable|array',
            'candidate_ids.*' => 'exists:student_profiles,id',
            'work_location' => 'nullable|string|max:255',
            'job_description' => 'nullable|string',
            'salary_benefits' => 'nullable|string',
            'exam_quantity' => 'nullable|integer|min:0',
            'gender' => 'nullable|string|max:255',
            'age_requirement' => 'nullable|string|max:255',
            'height_weight' => 'nullable|string|max:255',
            'eyesight' => 'nullable|string|max:255',
            'marital_status' => 'nullable|string|max:255',
            'japanese_level' => 'nullable|string',
            'education_level' => 'nullable|string',
            'experience_requirement' => 'nullable|string',
            'other_requirements' => 'nullable|string',
            'exam_date' => 'nullable|string|max:255',
            'entry_date' => 'nullable|string|max:255',
            'exam_method' => 'nullable|string|max:255',
            'currency' => 'required|in:VND,USD,EUR',
        ], [
            'order_code.required' => 'Vui lòng nhập mã đơn hàng.',
            'order_code.unique' => 'Mã đơn hàng này đã tồn tại.',
            'name.required' => 'Vui lòng nhập tên đơn hàng.',
            'quantity.required' => 'Vui lòng nhập số lượng chỉ tiêu.',
            'market.required' => 'Vui lòng chọn thị trường.',
            'order_type.required' => 'Vui lòng chọn loại đơn.',
            'amount.required' => 'Vui lòng nhập chi phí đơn hàng.',
        ]);

        $imagesPaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $imagesPaths[] = $file->store('orders', 'public');
            }
        }

        $order = Order::create([
            'order_code' => $request->order_code,
            'name' => $request->name,
            'image' => count($imagesPaths) > 0 ? $imagesPaths[0] : null,
            'images' => $imagesPaths,
            'quantity' => $request->quantity,
            'market' => $request->market,
            'order_type' => $request->order_type,
            'status' => $request->status,
            'amount' => $request->amount,
            'note' => $request->note,
            'work_location' => $request->work_location,
            'job_description' => $request->job_description,
            'salary_benefits' => $request->salary_benefits,
            'exam_quantity' => $request->exam_quantity,
            'gender' => $request->gender,
            'age_requirement' => $request->age_requirement,
            'height_weight' => $request->height_weight,
            'eyesight' => $request->eyesight,
            'marital_status' => $request->marital_status,
            'japanese_level' => $request->japanese_level,
            'education_level' => $request->education_level,
            'experience_requirement' => $request->experience_requirement,
            'other_requirements' => $request->other_requirements,
            'exam_date' => $request->exam_date,
            'entry_date' => $request->entry_date,
            'exam_method' => $request->exam_method,
            'currency' => $request->currency,
        ]);

        if ($request->filled('candidate_ids')) {
            $syncData = [];
            foreach ($request->candidate_ids as $cid) {
                $syncData[$cid] = ['status' => 'pending'];
            }
            $order->candidates()->sync($syncData);
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', "Tạo đơn hàng {$orderCode} thành công!");
    }

    public function show($id)
    {
        $this->authorize('view_orders');
        $order = Order::with(['candidates'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $order,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'order_code' => 'required|string|max:50|unique:orders,order_code,' . $id,
            'name' => 'required|string|max:255',
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',
            'quantity' => 'required|integer|min:0',
            'market' => 'required|string',
            'order_type' => 'required|string',
            'status' => 'required|in:recruiting,closed',
            'amount' => 'required|numeric|min:0',
            'note' => 'nullable|string',
            'candidate_ids' => 'nullable|array',
            'candidate_ids.*' => 'exists:student_profiles,id',
            'work_location' => 'nullable|string|max:255',
            'job_description' => 'nullable|string',
            'salary_benefits' => 'nullable|string',
            'exam_quantity' => 'nullable|integer|min:0',
            'gender' => 'nullable|string|max:255',
            'age_requirement' => 'nullable|string|max:255',
            'height_weight' => 'nullable|string|max:255',
            'eyesight' => 'nullable|string|max:255',
            'marital_status' => 'nullable|string|max:255',
            'japanese_level' => 'nullable|string',
            'education_level' => 'nullable|string',
            'experience_requirement' => 'nullable|string',
            'other_requirements' => 'nullable|string',
            'exam_date' => 'nullable|string|max:255',
            'entry_date' => 'nullable|string|max:255',
            'exam_method' => 'nullable|string|max:255',
            'currency' => 'required|in:VND,USD,EUR',
            'candidate_statuses' => 'nullable|array',
            'candidate_statuses.*' => 'in:pending,passed,failed,reserve',
        ], [
            'name.required' => 'Vui lòng nhập tên đơn hàng.',
            'quantity.required' => 'Vui lòng nhập số lượng chỉ tiêu.',
            'market.required' => 'Vui lòng chọn thị trường.',
            'order_type.required' => 'Vui lòng chọn loại đơn.',
            'amount.required' => 'Vui lòng nhập chi phí đơn hàng.',
        ]);

        $data = [
            'order_code' => $request->order_code,
            'name' => $request->name,
            'quantity' => $request->quantity,
            'market' => $request->market,
            'order_type' => $request->order_type,
            'status' => $request->status,
            'amount' => $request->amount,
            'note' => $request->note,
            'work_location' => $request->work_location,
            'job_description' => $request->job_description,
            'salary_benefits' => $request->salary_benefits,
            'exam_quantity' => $request->exam_quantity,
            'gender' => $request->gender,
            'age_requirement' => $request->age_requirement,
            'height_weight' => $request->height_weight,
            'eyesight' => $request->eyesight,
            'marital_status' => $request->marital_status,
            'japanese_level' => $request->japanese_level,
            'education_level' => $request->education_level,
            'experience_requirement' => $request->experience_requirement,
            'other_requirements' => $request->other_requirements,
            'exam_date' => $request->exam_date,
            'entry_date' => $request->entry_date,
            'exam_method' => $request->exam_method,
            'currency' => $request->currency,
        ];

        $imagesPaths = $request->input('retained_images', []);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $imagesPaths[] = $file->store('orders', 'public');
            }
        }
        $data['images'] = $imagesPaths;
        $data['image'] = count($imagesPaths) > 0 ? $imagesPaths[0] : null;

        $order->update($data);
        
        $syncData = [];
        if ($request->filled('candidate_ids')) {
            foreach ($request->candidate_ids as $cid) {
                $status = $request->input("candidate_statuses.{$cid}", 'pending');
                $syncData[$cid] = ['status' => $status];
            }
        }
        $order->candidates()->sync($syncData);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', "Cập nhật đơn hàng {$order->order_code} thành công!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->authorize('delete_orders');
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', "Xóa đơn hàng thành công!");
    }
}
