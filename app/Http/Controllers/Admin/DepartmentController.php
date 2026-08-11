<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use App\Traits\BulkActions;

class DepartmentController extends Controller
{
    use BulkActions;

    public function index(Request $request)
    {
        $this->authorize('view_department');

        $search = $request->input('search');
        $status = $request->input('is_active');
        $branchId = $request->input('branch_id');

        $query = Department::with('branch');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhereHas('manager', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($status !== null && $status !== '') {
            $query->where('is_active', $status);
        }

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['name', 'code', 'is_active', 'created_at'];
        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->latest();
        }

        $perPage = $request->get('per_page', 15);
        $departments = $query->paginate($perPage)->withQueryString();
        $branches = Branch::orderBy('name')->get(['id', 'name']);

        return view('admin.departments.index', compact('departments', 'branches', 'sortColumn', 'sortOrder'));
    }

    public function create()
    {
        $this->authorize('create_department');
        $branches = Branch::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('admin.departments.create', compact('branches', 'users'));
    }

    public function store(Request $request)
    {
        $this->authorize('create_department');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:departments,code',
            'branch_id' => 'nullable|exists:branches,id',
            'manager_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Department::create($validated);

        return redirect()->route('admin.departments.index')
            ->with('success', 'Thêm phòng ban thành công.');
    }

    public function edit(Department $department)
    {
        $this->authorize('update_department');
        $branches = Branch::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('admin.departments.edit', compact('department', 'branches', 'users'));
    }

    public function update(Request $request, Department $department)
    {
        $this->authorize('update_department');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:departments,code,'.$department->id,
            'branch_id' => 'nullable|exists:branches,id',
            'manager_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $department->update($validated);

        return redirect()->route('admin.departments.index')
            ->with('success', 'Cập nhật phòng ban thành công.');
    }

    public function destroy(Department $department)
    {
        $this->authorize('delete_department');

        $department->delete();

        return redirect()->route('admin.departments.index')
            ->with('success', 'Xóa phòng ban thành công.');
    }

    private function buildFilterQuery(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('is_active');
        $branchId = $request->input('branch_id');

        $query = Department::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhereHas('manager', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($status !== null && $status !== '') {
            $query->where('is_active', $status);
        }

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query;
    }

    public function bulkDestroy(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildFilterQuery($request), 'delete_department');
    }
}
