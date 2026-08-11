<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Traits\BulkActions;

class UserController extends Controller
{
    use BulkActions;

    public function index(Request $request)
    {
        if (!auth()->user()->can('view_user') && !auth()->user()->can('view_dept_role')) {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        $query = User::with(['role']);

        $authUser = auth()->user();
        if (!$authUser->can('view_user') && $authUser->can('view_dept_role')) {
            $query->where('department_id', $authUser->department_id);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter by Role
        if ($request->has('role_id') && $request->role_id != '') {
            $query->where('role_id', $request->role_id);
        }

        // Filter by Department
        if ($request->has('department_id') && $request->department_id != '') {
            $query->where('department_id', $request->department_id);
        }

        // Filter by Status
        if ($request->has('is_active') && $request->is_active != '') {
            $query->where('is_active', $request->is_active);
        }

        // Sort
        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSorts = ['id', 'name', 'email', 'created_at', 'resignation_date', 'is_active'];
        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->latest();
        }

        // Pagination
        $perPage = $request->get('per_page', 20);
        $users = $query->paginate($perPage)->withQueryString();

        if (!$authUser->can('view_role') && $authUser->can('view_dept_role')) {
            $roles = Role::where('department_id', $authUser->department_id)->get();
        } else {
            $roles = Role::all();
        }
        $branches = Branch::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        if (!$authUser->can('view_user') && $authUser->can('view_dept_role')) {
            $departments = Department::where('is_active', true)->where('id', $authUser->department_id)->orderBy('name')->with('branch:id,name')->get(['id', 'name', 'branch_id']);
        } else {
            $departments = Department::where('is_active', true)->orderBy('name')->with('branch:id,name')->get(['id', 'name', 'branch_id']);
        }
        $allUsers = User::orderBy('name')->get(['id', 'name']);

        return view('admin.users.index', compact('users', 'sortColumn', 'sortOrder', 'roles', 'branches', 'departments', 'allUsers'));
    }

    public function ctvIndex(Request $request)
    {
        $this->authorize('view_ctv');

        $query = User::with(['role']);

        // Scope to only Cộng tác viên
        $query->whereHas('role', function ($q) {
            $q->where('display_name', 'Cộng tác viên')
                ->orWhere('name', 'Cộng tác viên')
                ->orWhere('name', 'CTV');
        });

        // Visibility Scope
        $authUser = auth()->user();
        if (!$authUser->isAdmin()) {
            $query->where('user_id', $authUser->id);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter by Status
        if ($request->has('is_active') && $request->is_active != '') {
            $query->where('is_active', $request->is_active);
        }

        // Sort
        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSorts = ['id', 'name', 'email', 'created_at', 'resignation_date', 'is_active'];
        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->latest();
        }

        // Pagination
        $perPage = $request->get('per_page', 20);
        $users = $query->paginate($perPage)->withQueryString();

        $roles = Role::where('display_name', 'Cộng tác viên')->orWhere('name', 'Cộng tác viên')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $departments = Department::where('is_active', true)->orderBy('name')->with('branch:id,name')->get(['id', 'name', 'branch_id']);

        // Managers List for dropdowns
        $managers = User::whereHas('role', function ($q) {
            $q->whereIn('name', ['admin', 'manager', 'Administrator'])
                ->orWhere('display_name', 'Trưởng phòng');
        })->orWhereDoesntHave('role')->get(['id', 'name']);

        return view('admin.ctv.index', compact('users', 'sortColumn', 'sortOrder', 'roles', 'branches', 'departments', 'managers'));
    }

    public function create()
    {
        $this->authorize('create_user');
        $roles = Role::all();
        $branches = Branch::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $departments = Department::where('is_active', true)->orderBy('name')->with('branch:id,name')->get(['id', 'name', 'branch_id']);

        return view('admin.users.create', compact('roles', 'branches', 'departments'));
    }

    public function store(Request $request)
    {
        $this->authorize('create_user');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'extension' => 'nullable|string|max:10',
            'street_address' => 'nullable|string|max:255',
            'province_id' => 'nullable|string|max:100',
            'ward_id' => 'nullable|string|max:100',
            'is_active' => 'boolean',
            'code' => 'nullable|string|unique:users',
            'start_date' => 'nullable|date',
            'branch_id' => 'nullable|exists:branches,id',
            'department_id' => 'nullable|exists:departments,id',
            'user_id' => 'nullable|exists:users,id',
            'degree' => 'nullable|string|max:255',
            'major' => 'nullable|string|max:255',
            // Business Info
            'company_name' => 'nullable|string|max:255',
            'tax_code' => 'nullable|string|max:50',
            'bank_account' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:255',
            // Viettel MySign CA Info
            'mysign_client_id' => 'nullable|string|max:255',
            'mysign_client_secret' => 'nullable|string|max:255',
            'mysign_profile_id' => 'nullable|string|max:255',
            'mysign_user_id' => 'nullable|string|max:255',
            'mysign_credential_id' => 'nullable|string|max:255',
            'mysign_signature_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // HR Fields
            'date_of_birth' => 'nullable|date',
            'cccd_number' => 'nullable|string|max:20',
            'cccd_issued_date' => 'nullable|date',
            'joined_date' => 'nullable|date',
            'resignation_date' => 'nullable|date',
            'employment_status' => ['nullable', 'string', Rule::in(['đang làm', 'nghỉ làm'])],
            'contract_type' => 'nullable|string|max:100',
            'intern_from' => 'nullable|date',
            'intern_to' => 'nullable|date',
            'probation_from' => 'nullable|date',
            'probation_to' => 'nullable|date',
            'contract1_from' => 'nullable|date',
            'contract1_to' => 'nullable|date',
            'contract2_from' => 'nullable|date',
            'contract2_to' => 'nullable|date',
            'contract_indefinite_from' => 'nullable|date',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->has('is_active');
        $validated['role_id'] = Role::where('name', 'customer')->value('id') ?? null; // Default to customer if not specified, or null

        // Tự động sinh mã nhân viên nếu để trống và có chọn phòng ban
        if (empty($validated['code']) && !empty($validated['department_id'])) {
            $dept = Department::find($validated['department_id']);
            if ($dept && $dept->code) {
                $prefix = $dept->code;
                $latestUsers = User::where('code', 'like', $prefix . '%')->get();
                $maxNumber = 0;
                foreach ($latestUsers as $u) {
                    $numStr = str_replace($prefix, '', $u->code);
                    if (is_numeric($numStr)) {
                        $num = (int)$numStr;
                        if ($num > $maxNumber) {
                            $maxNumber = $num;
                        }
                    }
                }
                $validated['code'] = $prefix . sprintf('%03d', $maxNumber + 1);
            }
        }

        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'Tài khoản đã được tạo thành công.');
    }

    public function edit(User $user)
    {
        $this->authorize('update_user');
        $roles = Role::all();
        $branches = Branch::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $departments = Department::where('is_active', true)->orderBy('name')->with('branch:id,name')->get(['id', 'name', 'branch_id']);

        return view('admin.users.edit', compact('user', 'roles', 'branches', 'departments'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('update_user');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'extension' => 'nullable|string|max:10',
            'street_address' => 'nullable|string|max:255',
            'province_id' => 'nullable|string|max:100',
            'ward_id' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
            'code' => ['nullable', 'string', Rule::unique('users')->ignore($user->id)],
            'start_date' => 'nullable|date',
            'branch_id' => 'nullable|exists:branches,id',
            'department_id' => 'nullable|exists:departments,id',
            'user_id' => 'nullable|exists:users,id',
            'degree' => 'nullable|string|max:255',
            'major' => 'nullable|string|max:255',
            // Business Info
            'company_name' => 'nullable|string|max:255',
            'tax_code' => 'nullable|string|max:50',
            'bank_account' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:255',
            // Viettel MySign CA Info
            'mysign_client_id' => 'nullable|string|max:255',
            'mysign_client_secret' => 'nullable|string|max:255',
            'mysign_profile_id' => 'nullable|string|max:255',
            'mysign_user_id' => 'nullable|string|max:255',
            'mysign_credential_id' => 'nullable|string|max:255',
            'mysign_signature_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // HR Fields
            'date_of_birth' => 'nullable|date',
            'cccd_number' => 'nullable|string|max:20',
            'cccd_issued_date' => 'nullable|date',
            'joined_date' => 'nullable|date',
            'resignation_date' => 'nullable|date',
            'employment_status' => ['nullable', 'string', Rule::in(['đang làm', 'nghỉ làm'])],
            'contract_type' => 'nullable|string|max:100',
            'intern_from' => 'nullable|date',
            'intern_to' => 'nullable|date',
            'probation_from' => 'nullable|date',
            'probation_to' => 'nullable|date',
            'contract1_from' => 'nullable|date',
            'contract1_to' => 'nullable|date',
            'contract2_from' => 'nullable|date',
            'contract2_to' => 'nullable|date',
            'contract_indefinite_from' => 'nullable|date',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Không update client_secret nếu để trống
        if (! $request->filled('mysign_client_secret')) {
            unset($validated['mysign_client_secret']);
        }

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                $storagePath = str_replace('storage/', '', $user->avatar);
                if (Storage::disk('public')->exists($storagePath)) {
                    Storage::disk('public')->delete($storagePath);
                }
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        }

        if ($request->hasFile('mysign_signature_image')) {
            if ($user->mysign_signature_image) {
                $storagePath = str_replace('storage/', '', $user->mysign_signature_image);
                if (Storage::disk('public')->exists($storagePath)) {
                    Storage::disk('public')->delete($storagePath);
                }
            }
            $path = $request->file('mysign_signature_image')->store('mysign_signatures', 'public');
            $validated['mysign_signature_image'] = $path;
        }

        // Tự động sinh mã nhân viên nếu để trống và có chọn phòng ban
        if (empty($validated['code']) && !empty($validated['department_id'])) {
            $dept = Department::find($validated['department_id']);
            if ($dept && $dept->code) {
                $prefix = $dept->code;
                $latestUsers = User::where('code', 'like', $prefix . '%')
                    ->where('id', '!=', $user->id)
                    ->get();
                $maxNumber = 0;
                foreach ($latestUsers as $u) {
                    $numStr = str_replace($prefix, '', $u->code);
                    if (is_numeric($numStr)) {
                        $num = (int)$numStr;
                        if ($num > $maxNumber) {
                            $maxNumber = $num;
                        }
                    }
                }
                $validated['code'] = $prefix . sprintf('%03d', $maxNumber + 1);
            }
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'Cập nhật tài khoản thành công.');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete_user');

        if ($user->id === auth()->id()) {
            return back()->withErrors('Bạn không thể xóa chính mình.');
        }
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Xóa tài khoản thành công.');
    }

    private function buildFilterQuery(Request $request)
    {
        $query = User::query();
        $isCtvMode = $request->input('is_ctv_mode') == '1';

        if ($isCtvMode) {
            $query->whereHas('role', function ($q) {
                $q->where('display_name', 'Cộng tác viên')
                    ->orWhere('name', 'Cộng tác viên')
                    ->orWhere('name', 'CTV');
            });

            $authUser = auth()->user();
            if (!$authUser->isAdmin()) {
                $query->where('user_id', $authUser->id);
            }
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter by Role (Only for normal index)
        if (!$isCtvMode && $request->has('role_id') && $request->role_id != '') {
            $query->where('role_id', $request->role_id);
        }

        // Filter by Department (Only for normal index)
        if (!$isCtvMode && $request->has('department_id') && $request->department_id != '') {
            $query->where('department_id', $request->department_id);
        }

        // Filter by Status
        if ($request->has('is_active') && $request->is_active != '') {
            $query->where('is_active', $request->is_active);
        }

        return $query;
    }

    public function bulkDestroy(Request $request)
    {
        // Don't allow user to delete themselves
        // Note: performBulkDelete does `$query->delete()`, but doesn't check if the current user is in the query.
        // We can add a simple where clause to exclude auth()->id()
        $query = $this->buildFilterQuery($request)->where('id', '!=', auth()->id());
        
        return $this->performBulkDelete($request, $query, 'delete_user');
    }


    public function updateRole(Request $request, User $user)
    {
        $authUser = auth()->user();
        $isAuthorized = false;

        if ($authUser->can('assign_role')) {
            $isAuthorized = true;
        } elseif ($authUser->can('view_dept_role')) {
            if ($user->department_id && $user->department_id === $authUser->department_id) {
                $isAuthorized = true;
            }
        }

        if (!$isAuthorized) {
            abort(403, 'Bạn không có quyền phân quyền cho nhân sự này.');
        }

        $request->validate(['role_id' => 'required|exists:roles,id']);
        $user->update(['role_id' => $request->role_id]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Cập nhật chức vụ thành công.']);
        }

        return back()->with('success', 'Cập nhật chức vụ thành công.');
    }

    public function updateBranch(Request $request, User $user)
    {
        $this->authorize('update_user');
        $request->validate(['branch_id' => 'nullable|exists:branches,id']);
        $user->update(['branch_id' => $request->branch_id ?: null]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Cập nhật chi nhánh thành công.']);
        }

        return back()->with('success', 'Cập nhật chi nhánh thành công.');
    }

    public function updateDepartment(Request $request, User $user)
    {
        $this->authorize('update_user');
        $request->validate(['department_id' => 'nullable|exists:departments,id']);
        $user->update(['department_id' => $request->department_id ?: null]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Cập nhật phòng ban thành công.']);
        }

        return back()->with('success', 'Cập nhật phòng ban thành công.');
    }

    public function updateManager(Request $request, User $user)
    {
        $this->authorize('update_user');
        $request->validate(['user_id' => 'nullable|exists:users,id']);
        $user->update(['user_id' => $request->user_id ?: null]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Cập nhật Người quản lý thành công.']);
        }

        return back()->with('success', 'Cập nhật Người quản lý thành công.');
    }

    /**
     * Import hàng loạt users từ JSON (Column Mapper)
     */
    public function importJson(Request $request)
    {
        $this->authorize('create_user');

        try {
            $rows = $request->input('users', []);
            $mode = $request->input('mode', 'create'); // 'create' or 'update'
            if (empty($rows) || ! is_array($rows)) {
                return response()->json(['success' => false, 'message' => 'Không có dữ liệu hợp lệ.'], 422);
            }

            $created = 0;
            $updated = 0;
            $skipped = 0;
            $errors = [];

            $parseDate = function ($val) {
                $val = trim((string) $val);
                if (! $val) {
                    return null;
                }
                try {
                    // Đổi / thành - để Carbon hiểu là DD-MM-YYYY thay vì MM/DD/YYYY
                    return \Carbon\Carbon::parse(str_replace('/', '-', $val))->format('Y-m-d');
                } catch (\Exception $e) {
                    return null;
                }
            };

            foreach ($rows as $i => $row) {
                try {
                    $email = trim($row['email'] ?? '');
                    $name = trim($row['name'] ?? '');

                    if (! $email) {
                        $skipped++;
                        $errors[] = 'Dòng '.($i + 1).': Thiếu địa chỉ Email.';
                        continue;
                    }

                    if ($mode === 'update') {
                        $user = User::where('email', $email)->first();
                        if (! $user) {
                            $skipped++;
                            $errors[] = 'Dòng '.($i + 1).": Không tìm thấy tài khoản có Email \"$email\" để cập nhật.";
                            continue;
                        }

                        $updateData = [];
                        if ($name) $updateData['name'] = $name;
                        
                        $phone = trim($row['phone'] ?? '');
                        if ($phone) {
                            if (User::where('phone', $phone)->where('id', '!=', $user->id)->exists()) {
                                $skipped++;
                                $errors[] = 'Dòng '.($i + 1).": Số điện thoại \"$phone\" đã được sử dụng bởi tài khoản khác.";
                                continue;
                            }
                            $updateData['phone'] = $phone;
                        }
                        
                        $code = trim($row['code'] ?? '');
                        if ($code) {
                            if (User::where('code', $code)->where('id', '!=', $user->id)->exists()) {
                                $skipped++;
                                $errors[] = 'Dòng '.($i + 1).": Mã nhân viên \"$code\" đã được sử dụng bởi tài khoản khác.";
                                continue;
                            }
                            $updateData['code'] = $code;
                        }
                        
                        $dob = $parseDate($row['date_of_birth'] ?? '');
                        if ($dob) $updateData['date_of_birth'] = $dob;
                        
                        $cccd = trim($row['cccd_number'] ?? '');
                        if ($cccd) $updateData['cccd_number'] = $cccd;
                        
                        $cccd_date = $parseDate($row['cccd_issued_date'] ?? '');
                        if ($cccd_date) $updateData['cccd_issued_date'] = $cccd_date;
                        
                        $joined = $parseDate($row['joined_date'] ?? '');
                        if ($joined) $updateData['joined_date'] = $joined;
                        
                        $resign = $parseDate($row['resignation_date'] ?? '');
                        if ($resign) $updateData['resignation_date'] = $resign;
                        
                        $status = trim($row['employment_status'] ?? '');
                        if ($status) $updateData['employment_status'] = $status;
                        
                        $contract = trim($row['contract_type'] ?? '');
                        if ($contract) $updateData['contract_type'] = $contract;
                        
                        $intern_from = $parseDate($row['intern_from'] ?? '');
                        if ($intern_from) $updateData['intern_from'] = $intern_from;
                        
                        $intern_to = $parseDate($row['intern_to'] ?? '');
                        if ($intern_to) $updateData['intern_to'] = $intern_to;
                        
                        $probation_from = $parseDate($row['probation_from'] ?? '');
                        if ($probation_from) $updateData['probation_from'] = $probation_from;
                        
                        $probation_to = $parseDate($row['probation_to'] ?? '');
                        if ($probation_to) $updateData['probation_to'] = $probation_to;
                        
                        $c1_from = $parseDate($row['contract1_from'] ?? '');
                        if ($c1_from) $updateData['contract1_from'] = $c1_from;
                        
                        $c1_to = $parseDate($row['contract1_to'] ?? '');
                        if ($c1_to) $updateData['contract1_to'] = $c1_to;
                        
                        $c2_from = $parseDate($row['contract2_from'] ?? '');
                        if ($c2_from) $updateData['contract2_from'] = $c2_from;
                        
                        $c2_to = $parseDate($row['contract2_to'] ?? '');
                        if ($c2_to) $updateData['contract2_to'] = $c2_to;
                        
                        $c_indef = $parseDate($row['contract_indefinite_from'] ?? '');
                        if ($c_indef) $updateData['contract_indefinite_from'] = $c_indef;

                        $user->update($updateData);
                        $updated++;
                    } else {
                        // Mode: Create
                        if (! $name) {
                            $skipped++;
                            $errors[] = 'Dòng '.($i + 1).': Thiếu Họ và tên để tạo tài khoản mới.';
                            continue;
                        }

                        if (User::where('email', $email)->exists()) {
                            $skipped++;
                            $errors[] = 'Dòng '.($i + 1).": Email \"$email\" đã tồn tại.";
                            continue;
                        }

                        $phone = trim($row['phone'] ?? '');
                        if ($phone && User::where('phone', $phone)->exists()) {
                            $skipped++;
                            $errors[] = 'Dòng '.($i + 1).": Số điện thoại \"$phone\" đã tồn tại.";
                            continue;
                        }

                        $code = trim($row['code'] ?? '');
                        if ($code && User::where('code', $code)->exists()) {
                            $skipped++;
                            $errors[] = 'Dòng '.($i + 1).": Mã nhân viên \"$code\" đã tồn tại.";
                            continue;
                        }

                        $password = Hash::make($phone ?: '12345678');

                        User::create([
                            'name' => $name,
                            'email' => $email,
                            'password' => $password,
                            'phone' => $phone ?: null,
                            'code' => $code ?: null,
                            'date_of_birth' => $parseDate($row['date_of_birth'] ?? ''),
                            'cccd_number' => trim($row['cccd_number'] ?? '') ?: null,
                            'cccd_issued_date' => $parseDate($row['cccd_issued_date'] ?? ''),
                            'joined_date' => $parseDate($row['joined_date'] ?? ''),
                            'resignation_date' => $parseDate($row['resignation_date'] ?? ''),
                            'employment_status' => trim($row['employment_status'] ?? '') ?: null,
                            'contract_type' => trim($row['contract_type'] ?? '') ?: null,
                            'intern_from' => $parseDate($row['intern_from'] ?? ''),
                            'intern_to' => $parseDate($row['intern_to'] ?? ''),
                            'probation_from' => $parseDate($row['probation_from'] ?? ''),
                            'probation_to' => $parseDate($row['probation_to'] ?? ''),
                            'contract1_from' => $parseDate($row['contract1_from'] ?? ''),
                            'contract1_to' => $parseDate($row['contract1_to'] ?? ''),
                            'contract2_from' => $parseDate($row['contract2_from'] ?? ''),
                            'contract2_to' => $parseDate($row['contract2_to'] ?? ''),
                            'contract_indefinite_from' => $parseDate($row['contract_indefinite_from'] ?? ''),
                            'role_id' => null,
                            'branch_id' => null,
                            'department_id' => null,
                            'is_active' => 1,
                        ]);
                        $created++;
                    }
                } catch (\Exception $e) {
                    $skipped++;
                    $errors[] = 'Dòng '.($i + 1).': Lỗi xử lý dữ liệu (' . $e->getMessage() . ')';
                }
            }

            if ($mode === 'update') {
                $message = "Đã cập nhật $updated tài khoản".($skipped ? ", bỏ qua $skipped dòng." : '.');
            } else {
                $message = "Đã tạo $created tài khoản".($skipped ? ", bỏ qua $skipped dòng." : '.');
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'errors' => $errors,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi hệ thống khi import: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Universal fallback to serve any public storage file (avatars, uploads, etc)
     * on shared hosting where storage:link fails to create a symlink.
     */
    public function servePublicStorageFile($path)
    {
        // 1. Basic security against directory traversal
        $path = str_replace(['..', '\\'], ['', '/'], $path);

        $fullPath = storage_path('app/public/'.$path);

        if (! file_exists($fullPath) || is_dir($fullPath)) {
            abort(404);
        }

        // 2. Fetch MIME type
        $mimeType = mime_content_type($fullPath);

        // Use a generic octet-stream if PHP cant guess it
        if (! $mimeType) {
            $mimeType = 'application/octet-stream';
        }

        $headers = [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=86400', // Cache for 1 day
        ];
        return response()->file($fullPath, $headers);
    }

    /**
     * Xuất danh sách nhân viên ra Excel
     */
    public function export(Request $request)
    {
        $this->authorize('view_user');

        $query = User::with(['role', 'department', 'branch']);

        // Apply filters
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->has('role_id') && $request->role_id != '') {
            $query->where('role_id', $request->role_id);
        }

        if ($request->has('department_id') && $request->department_id != '') {
            $query->where('department_id', $request->department_id);
        }

        if ($request->has('is_active') && $request->is_active != '') {
            $query->where('is_active', $request->is_active);
        }

        // Sắp xếp theo phòng ban như yêu cầu
        $query->leftJoin('departments', 'users.department_id', '=', 'departments.id')
            ->select('users.*')
            ->orderBy('departments.name', 'asc');

        $users = $query->get();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Danh sách nhân viên');

        // Các trường cố định
        $headers = ['Họ tên', 'Ngày tháng năm sinh', 'Phòng ban', 'Chức vụ'];
        $fields = ['name', 'date_of_birth', 'department_name', 'role_name'];

        // Các trường tùy chọn
        $optionalFields = $request->input('optional_fields', []);
        $allOptional = [
            'email' => 'Email',
            'phone' => 'Số điện thoại',
            'code' => 'Mã nhân viên',
            'cccd_number' => 'Số CCCD',
            'cccd_issued_date' => 'Ngày cấp CCCD',
            'joined_date' => 'Ngày vào C.ty',
            'resignation_date' => 'Ngày nghỉ việc',
            'employment_status' => 'Tình trạng',
            'contract_type' => 'Loại hợp đồng',
            'intern_from' => 'Học việc từ',
            'intern_to' => 'Học việc đến',
            'probation_from' => 'Thử việc từ',
            'probation_to' => 'Thử việc đến',
            'contract1_from' => 'HĐ 1 từ',
            'contract1_to' => 'HĐ 1 đến',
            'contract2_from' => 'HĐ 2 từ',
            'contract2_to' => 'HĐ 2 đến',
            'contract_indefinite_from' => 'HĐ không TH từ',
            'branch' => 'Chi nhánh',
        ];

        foreach ($optionalFields as $f) {
            if (isset($allOptional[$f])) {
                $headers[] = $allOptional[$f];
                $fields[] = $f;
            }
        }

        // Set headers
        foreach ($headers as $index => $header) {
            $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($column . '1', $header);
            $sheet->getStyle($column . '1')->getFont()->setBold(true);
        }

        // Fill data
        $row = 2;
        foreach ($users as $user) {
            foreach ($fields as $index => $field) {
                $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
                $value = '';

                switch ($field) {
                    case 'name': $value = $user->name; break;
                    case 'date_of_birth': $value = $user->date_of_birth ? $user->date_of_birth->format('d/m/Y') : ''; break;
                    case 'department_name': $value = $user->department ? $user->department->name : ''; break;
                    case 'role_name': $value = $user->role ? ($user->role->display_name ?? $user->role->name) : ''; break;
                    case 'branch': $value = $user->branch ? $user->branch->name : ''; break;
                    case 'email': $value = $user->email; break;
                    case 'phone': $value = $user->phone; break;
                    case 'code': $value = $user->code; break;
                    case 'cccd_number': $value = $user->cccd_number; break;
                    case 'cccd_issued_date': $value = $user->cccd_issued_date ? $user->cccd_issued_date->format('d/m/Y') : ''; break;
                    case 'joined_date': $value = $user->joined_date ? $user->joined_date->format('d/m/Y') : ''; break;
                    case 'resignation_date': $value = $user->resignation_date ? $user->resignation_date->format('d/m/Y') : ''; break;
                    case 'employment_status': $value = $user->employment_status; break;
                    case 'contract_type': $value = $user->contract_type; break;
                    case 'intern_from': $value = $user->intern_from ? $user->intern_from->format('d/m/Y') : ''; break;
                    case 'intern_to': $value = $user->intern_to ? $user->intern_to->format('d/m/Y') : ''; break;
                    case 'probation_from': $value = $user->probation_from ? $user->probation_from->format('d/m/Y') : ''; break;
                    case 'probation_to': $value = $user->probation_to ? $user->probation_to->format('d/m/Y') : ''; break;
                    case 'contract1_from': $value = $user->contract1_from ? $user->contract1_from->format('d/m/Y') : ''; break;
                    case 'contract1_to': $value = $user->contract1_to ? $user->contract1_to->format('d/m/Y') : ''; break;
                    case 'contract2_from': $value = $user->contract2_from ? $user->contract2_from->format('d/m/Y') : ''; break;
                    case 'contract2_to': $value = $user->contract2_to ? $user->contract2_to->format('d/m/Y') : ''; break;
                    case 'contract_indefinite_from': $value = $user->contract_indefinite_from ? $user->contract_indefinite_from->format('d/m/Y') : ''; break;
                }

                $sheet->setCellValue($column . $row, $value);
            }
            $row++;
        }

        // Auto size columns
        foreach ($headers as $index => $header) {
            $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'danh_sach_nhan_vien_' . date('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename);
    }

    public function searchEmployees(Request $request)
    {
        $this->authorize('view_user');

        $query = $request->get('q', '');
        $employees = User::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('code', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'code', 'phone', 'email']);

        return response()->json([
            'results' => $employees->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'text' => $employee->name . ' (' . $employee->code . ')',
                    'name' => $employee->name,
                    'code' => $employee->code,
                    'phone' => $employee->phone,
                    'email' => $employee->email,
                ];
            })
        ]);
    }

    public function downloadTemplate()
    {
        $this->authorize('create_user');

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Mẫu nhập nhân viên');

        $headers = [
            'Họ và tên',
            'Email',
            'Số điện thoại',
            'Mã nhân viên',
            'Ngày sinh',
            'Số CCCD',
            'Ngày cấp CCCD',
            'Ngày vào công ty',
            'Ngày nghỉ việc',
            'Tình trạng việc làm',
            'Loại hợp đồng',
            'Học việc từ',
            'Học việc đến',
            'Thử việc từ',
            'Thử việc đến',
            'Hợp đồng lần 1 từ',
            'Hợp đồng lần 1 đến',
            'Hợp đồng lần 2 từ',
            'Hợp đồng lần 2 đến',
            'Hợp đồng không xác định thời hạn từ'
        ];

        // Write headers
        foreach ($headers as $index => $header) {
            $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($column . '1', $header);
        }

        // Apply styles to headers
        $columnCount = count($headers);
        $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnCount);
        $headerRange = 'A1:' . $lastColumn . '1';

        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => [
                'name' => 'Arial',
                'size' => 11,
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1F4E79'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getRowDimension('1')->setRowHeight(30);

        // Add some dummy row data to show formatting
        $dummy = [
            'Nguyễn Văn A',
            'nguyenvana@gmail.com',
            '0987654321',
            'NV001',
            '1995-01-01',
            '012345678912',
            '2021-01-01',
            '2023-01-01',
            '',
            'Đang làm việc',
            'Hợp đồng chính thức',
            '', '',
            '2023-01-01', '2023-03-01',
            '2023-03-01', '2024-03-01',
            '', '',
            ''
        ];

        foreach ($dummy as $index => $val) {
            $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($column . '2', $val);
        }

        // Auto size columns
        foreach ($headers as $index => $header) {
            $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'mau_nhap_lieu_nhan_vien.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename);
    }
}

