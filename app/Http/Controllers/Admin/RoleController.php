<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(
            auth()->user()->can('view_role') || auth()->user()->can('view_dept_role'),
            403
        );

        $query = Role::with(['department'])->withCount('users');

        // Phân quyền theo phòng ban: Nếu chỉ có quyền view_dept_role (không có view_role)
        // thì chỉ thấy các chức vụ thuộc cùng phòng ban với mình.
        if (!auth()->user()->can('view_role') && auth()->user()->can('view_dept_role')) {
            $userDeptId = auth()->user()->department_id;
            $query->where('department_id', $userDeptId);
        }

         // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('display_name', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortColumn = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');
        
        $allowedSorts = ['id', 'name', 'display_name', 'users_count']; 
        
        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
             $query->orderBy('id', 'asc');
        }

        // Pagination
        $perPage = $request->get('per_page', 20);
        $roles = $query->paginate($perPage)->withQueryString();

        return view('admin.roles.index', compact('roles', 'sortColumn', 'sortOrder'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('create_role') || auth()->user()->can('view_dept_role'), 403);
        
        if (!auth()->user()->can('create_role')) {
            // Lấy danh sách quyền của người đang đăng nhập, trừ view_dept_role
            if (strtolower(auth()->user()->role->name ?? '') === 'admin') {
                $grantableIds = Permission::where('name', '!=', 'view_dept_role')->pluck('id')->toArray();
            } else {
                $grantableIds = auth()->user()->role->permissions()
                    ->where('name', '!=', 'view_dept_role')
                    ->pluck('id')->toArray();
            }
            return view('admin.roles.create_dept', compact('grantableIds'));
        }

        $departments = Department::orderBy('name')->pluck('name', 'id');
        return view('admin.roles.create', compact('departments'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('create_role') || auth()->user()->can('view_dept_role'), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:roles',
            'display_name' => 'required|string|max:100',
            'department_id' => 'nullable|exists:departments,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        // Giới hạn phòng ban nếu chỉ có quyền bộ phận
        if (!auth()->user()->can('create_role')) {
            $validated['department_id'] = auth()->user()->department_id;
            // Đảm bảo mã chức vụ không bị trùng hoặc có prefix riêng nếu cần, nhưng ở đây cứ để theo validate
        }

        $role = Role::create([
            'name' => $validated['name'],
            'display_name' => $validated['display_name'],
            'department_id' => $validated['department_id'],
            'guard_name' => 'web'
        ]);

        if (!empty($validated['permissions'])) {
            $role->permissions()->sync($validated['permissions']);
        }

        return redirect()->route('admin.roles.index')->with('success', 'Thêm chức vụ thành công.');
    }

    public function edit($id)
    {
        abort_unless(auth()->user()->can('update_role') || auth()->user()->can('view_dept_role'), 403);
        
        $role = Role::with('permissions')->findOrFail($id);

        // Kiểm tra quyền hạn phòng ban
        if (!auth()->user()->can('update_role')) {
            abort_unless($role->department_id === auth()->user()->department_id, 403);
        }

        $departments = Department::orderBy('name')->pluck('name', 'id');
        return view('admin.roles.edit', compact('role', 'departments'));
    }

    public function update(Request $request, $id)
    {
        abort_unless(auth()->user()->can('update_role') || auth()->user()->can('view_dept_role'), 403);
        
        $role = Role::findOrFail($id);
        
        // Kiểm tra quyền hạn phòng ban
        if (!auth()->user()->can('update_role')) {
            abort_unless($role->department_id === auth()->user()->department_id, 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('roles')->ignore($role->id)],
            'display_name' => 'required|string|max:100',
            'department_id' => 'nullable|exists:departments,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        // Nếu chỉ có quyền phòng ban, không cho phép đổi phòng ban của chức vụ
        if (!auth()->user()->can('update_role')) {
            $validated['department_id'] = $role->department_id;
        }

        // Prevent changing name of system roles
        if (in_array($role->name, ['admin', 'employee', 'customer'])) {
             if ($role->name !== $validated['name']) {
                 return back()->withErrors(['name' => 'Không thể thay đổi mã của chức vụ mặc định.']);
             }
        }

        $role->update([
            'name' => $validated['name'],
            'display_name' => $validated['display_name'],
            'department_id' => $validated['department_id'],
        ]);
        
        // Sync permissions
        if (isset($validated['permissions'])) {
            $role->permissions()->sync($validated['permissions']);
        } else {
            $role->permissions()->detach();
        }

        return redirect()->route('admin.roles.index')->with('success', 'Cập nhật chức vụ và quyền hạn thành công.');
    }

    public function destroy($id)
    {
        abort_unless(auth()->user()->can('delete_role') || auth()->user()->can('view_dept_role'), 403);
        
        $role = Role::findOrFail($id);
        
        // Kiểm tra quyền hạn phòng ban
        if (!auth()->user()->can('delete_role')) {
            abort_unless($role->department_id === auth()->user()->department_id, 403);
        }
        
        // Prevent deleting critical roles
        if (in_array($role->name, ['admin', 'employee', 'customer'])) {
            return redirect()->route('admin.roles.index')->with('error', 'Không thể xóa các chức vụ mặc định của hệ thống.');
        }

        if ($role->users()->count() > 0) {
            return redirect()->route('admin.roles.index')->with('error', 'Chức vụ này đang có người dùng, không thể xóa.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')->with('success', 'Xóa chức vụ thành công.');
    }

    /**
     * Hiển thị form phân quyền phòng ban.
     * Người dùng chỉ có thể phân các quyền mình có (trừ assign_dept_role).
     */
    public function editDept($id)
    {
        abort_unless(auth()->user()->can('view_dept_role'), 403);

        $role = Role::with('permissions')->findOrFail($id);

        // Bảo mật: Nếu không có quyền xem tất cả, chỉ được sửa role cùng phòng ban
        if (!auth()->user()->can('view_role')) {
            abort_unless($role->department_id === auth()->user()->department_id, 403);
        }

        // Lấy danh sách quyền của người đang đăng nhập, trừ view_dept_role
        if (strtolower(auth()->user()->role->name ?? '') === 'admin') {
            $grantableIds = Permission::where('name', '!=', 'view_dept_role')->pluck('id')->toArray();
        } else {
            $grantableIds = auth()->user()->role->permissions()
                ->where('name', '!=', 'view_dept_role')
                ->pluck('id')->toArray();
        }

        return view('admin.roles.edit_dept', compact('role', 'grantableIds'));
    }

    /**
     * Lưu quyền được phân cấp. Chỉ được sync các quyền mà người dùng có.
     */
    public function updateDept(Request $request, $id)
    {
        abort_unless(auth()->user()->can('view_dept_role'), 403);

        $role = Role::findOrFail($id);

        // Bảo mật: Nếu không có quyền xem tất cả, chỉ được sửa role cùng phòng ban
        if (!auth()->user()->can('view_role')) {
            abort_unless($role->department_id === auth()->user()->department_id, 403);
        }

        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        // Quyền mà người dùng có thể cấp
        if (strtolower(auth()->user()->role->name ?? '') === 'admin') {
            $grantableIds = Permission::where('name', '!=', 'view_dept_role')->pluck('id')->toArray();
        } else {
            $grantableIds = auth()->user()->role->permissions()
                ->where('name', '!=', 'view_dept_role')
                ->pluck('id')->toArray();
        }

        $requestedIds = $request->input('permissions', []);

        // Chỉ giữ các id hợp lệ (trong danh sách có thể cấp)
        $safeIds = array_intersect($requestedIds, $grantableIds);

        // Giữ lại các quyền mà role đang có nhưng người dùng không được phép chạm tới
        $existingUnchangedIds = $role->permissions
            ->pluck('id')
            ->filter(fn($pid) => !in_array($pid, $grantableIds))
            ->toArray();

        $finalIds = array_merge($safeIds, $existingUnchangedIds);

        $role->permissions()->sync($finalIds);

        return redirect()->route('admin.roles.index')->with('success', 'Phân quyền phòng ban cho chức vụ "' . $role->display_name . '" thành công.');
    }
}
