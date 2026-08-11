<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Worker;
use App\Models\Department;
use App\Models\JobPosting;
use App\Models\User;
use App\Models\Factory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Traits\BulkActions;

class WorkerController extends Controller
{
    use BulkActions;

    public function index(Request $request)
    {
        $this->authorize('view_worker');
        
        $query = Worker::with(['department', 'jobPosting', 'recruiter'])
            ->where('demand', 'Việc làm trong nước');

        $this->applyRoleScope($query);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('id_card', 'like', "%{$search}%");
        }

        $allowedStatuses = ['Đang làm', 'Đã nghỉ'];

        if ($request->filled('status') && in_array($request->status, $allowedStatuses)) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', $allowedStatuses);
        }

        if ($request->filled('evaluation')) {
            $query->where('evaluation', $request->evaluation);
        }

        $sortColumn = $request->get('sort', 'id');
        $sortOrder  = $request->get('order', 'desc');
        $validColumns = ['id', 'name', 'phone', 'status', 'onboarding_date', 'created_at'];

        if (in_array($sortColumn, $validColumns)) {
            $query->orderBy($sortColumn, $sortOrder);
        }

        $workers = $query->paginate(15)->appends($request->all());

        return view('admin.workers.index', compact('workers', 'sortColumn', 'sortOrder'));
    }

    public function create()
    {
        $this->authorize('create_worker');
        
        $departments = Department::orderBy('name')->get(['id', 'name']);
        $jobPostings = JobPosting::orderBy('name')->get(['id', 'name']);
        $recruiters  = User::orderBy('name')->get(['id', 'name']);
        $factories   = Factory::orderBy('name')->get(['id', 'name']);

        return view('admin.workers.create', compact('departments', 'jobPostings', 'recruiters', 'factories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create_worker');
        
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'gender'         => 'required|string|max:50',
            'work_type'      => 'nullable|string|max:255',
            'id_card'        => 'nullable|string|max:50',
            'phone'          => 'nullable|string|max:50',
            'job_posting_id' => 'nullable|exists:job_postings,id',
            'department_id'  => 'nullable|array',
            'department_id.*'=> 'exists:departments,id',
            'recruiter_id'   => 'nullable|exists:users,id',
            'source'         => 'nullable|string|max:255',
            'status'         => 'required|string|max:100',
            'factory_id'     => 'nullable|exists:factories,id',
            'evaluation'     => 'nullable|string',
            'charge_time'    => 'nullable|string|max:255',
            'call_description'=> 'nullable|string',
            'address'        => 'nullable|string|max:500',
            'demand'         => 'nullable|string|max:255',
            'market'         => 'nullable|string|max:255',
            'password'       => 'nullable|string|min:6|confirmed',
        ]);

        $duplicateMsg = $this->checkDuplicateWorker($request->phone, $request->id_card);
        if ($duplicateMsg) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                $duplicateMsg['field'] => [$duplicateMsg['message']]
            ]);
        }

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $validated['user_id'] = Auth::id();
        $validated['input_department_id'] = Auth::user()->department_id;
        Worker::create($validated);

        return redirect()->route('admin.workers.index')->with('success', 'Đã thêm lao động thành công.');
    }

    public function edit(Worker $worker)
    {
        $this->authorize('update_worker');

        $departments = Department::orderBy('name')->get(['id', 'name']);
        $jobPostings = JobPosting::orderBy('name')->get(['id', 'name']);
        $recruiters  = User::orderBy('name')->get(['id', 'name']);
        $factories   = Factory::orderBy('name')->get(['id', 'name']);
        
        $proposals = $worker->proposals()->with('transactions')->latest()->get();

        // Lấy cả giao dịch liên kết theo kiểu cũ (reference_id) và mới (worker_id từ finance module)
        $transactions = \App\Models\Transaction::where('type', 'expense')
            ->where('status', '!=', 'rejected')
            ->where(function ($q) use ($worker) {
                $q->where(function ($q2) use ($worker) {
                    // Kiểu cũ: reference_id + reference_type
                    $q2->where('reference_id', $worker->id)
                       ->where('reference_type', 'worker');
                })->orWhere('worker_id', $worker->id); // Kiểu mới: worker_id từ finance
            })
            ->whereNull('proposal_id')
            ->latest('transaction_date')
            ->get();

        return view('admin.workers.edit', compact('worker', 'departments', 'jobPostings', 'recruiters', 'factories', 'transactions', 'proposals'));
    }

    public function update(Request $request, Worker $worker)
    {
        $this->authorize('update_worker');
        
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'gender'         => 'required|string|max:50',
            'work_type'      => 'nullable|string|max:255',
            'id_card'        => 'nullable|string|max:50',
            'phone'          => 'nullable|string|max:50',
            'job_posting_id' => 'nullable|exists:job_postings,id',
            'department_id'  => 'nullable|array',
            'department_id.*'=> 'exists:departments,id',
            'recruiter_id'   => 'nullable|exists:users,id',
            'source'         => 'nullable|string|max:255',
            'status'         => 'required|string|max:100',
            'contact_date'   => 'nullable|date',
            'factory_id'     => 'nullable|exists:factories,id',
            'evaluation'     => 'nullable|string',
            'charge_time'    => 'nullable|string|max:255',
            'call_description'=> 'nullable|string',
            'address'        => 'nullable|string|max:500',
            'demand'         => 'nullable|string|max:255',
            'market'         => 'nullable|string|max:255',
            'onboarding_date'=> 'nullable|date',
            'password'       => 'nullable|string|min:6|confirmed',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $worker->update($validated);

        return redirect()->route('admin.workers.index')->with('success', 'Đã cập nhật thông tin lao động.');
    }

    public function destroy(Worker $worker)
    {
        $user = Auth::user();
        $isOwner = $worker->user_id == $user->id || in_array($worker->user_id, $user->getAllSubordinateIds());
        $isDeptManager = $user->hasPermission('delete_dept_worker') && ($worker->input_department_id == $user->department_id || (is_array($worker->department_id) && in_array($user->department_id, $worker->department_id)));

        if (!$user->isAdmin() && !$isOwner && !$isDeptManager) {
            $this->authorize('delete_worker');
        }
        
        $worker->delete();
        return back()->with('success', 'Đã xóa thành công.');
    }

    private function buildWorkerFilterQuery(Request $request)
    {
        $query = Worker::with(['department', 'jobPosting', 'recruiter'])
            ->where('demand', 'Việc làm trong nước');

        $this->applyRoleScope($query);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('id_card', 'like', "%{$search}%");
        }

        $allowedStatuses = ['Đang làm', 'Đã nghỉ'];

        if ($request->filled('status') && in_array($request->status, $allowedStatuses)) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', $allowedStatuses);
        }

        if ($request->filled('evaluation')) {
            $query->where('evaluation', $request->evaluation);
        }

        return $query;
    }

    public function bulkDestroy(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildWorkerFilterQuery($request), 'delete_worker');
    }

    public function applicants(Request $request)
    {
        $this->authorize('view_worker');
        
        $applicantStatuses = [
            'chưa liên hệ', 'Có lịch phỏng vấn', 'Tham gia phỏng vấn', 'Trúng tuyển',
            'Không trúng tuyển', 'Từ chối'
        ];

        $query = Worker::with(['department', 'jobPosting', 'recruiter', 'user'])
            ->where('demand', 'Việc làm trong nước')
            ->where(function($q) use ($applicantStatuses) {
                $q->whereNotNull('job_posting_id')
                  ->orWhereIn('status', $applicantStatuses)
                  ->orWhereNull('department_id')
                  ->orWhere('department_id', '[]')
                  ->orWhere('department_id', '');
            });

        $this->applyRoleScope($query);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('evaluation')) {
            $query->where('evaluation', $request->evaluation);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }
        
        // Advanced Filters
        if ($request->filled('recruiter_id')) {
            $query->where('recruiter_id', $request->recruiter_id);
        }
        
        // Unassigned filter
        if ($request->has('unassigned')) {
            $query->whereNull('recruiter_id');
        }

        // No Department filter
        if ($request->has('no_dept')) {
            $query->where(function($q) {
                $q->whereNull('department_id')
                  ->orWhere('department_id', '[]')
                  ->orWhere('department_id', '');
            });
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        // Date ranges
        if ($request->filled('created_at_from')) {
            $query->whereDate('created_at', '>=', $request->created_at_from);
        }
        if ($request->filled('created_at_to')) {
            $query->whereDate('created_at', '<=', $request->created_at_to);
        }
        
        if ($request->filled('interview_time_from')) {
            $query->whereDate('interview_time', '>=', $request->interview_time_from);
        }
        if ($request->filled('interview_time_to')) {
            $query->whereDate('interview_time', '<=', $request->interview_time_to);
        }
        
        if ($request->filled('onboarding_date_from')) {
            $query->whereDate('onboarding_date', '>=', $request->onboarding_date_from);
        }
        if ($request->filled('onboarding_date_to')) {
            $query->whereDate('onboarding_date', '<=', $request->onboarding_date_to);
        }
        
        if ($request->filled('contact_date_from')) {
            $query->whereDate('contact_date', '>=', $request->contact_date_from);
        }
        if ($request->filled('contact_date_to')) {
            $query->whereDate('contact_date', '<=', $request->contact_date_to);
        }

        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder  = $request->get('sort_order', 'desc');
        $validColumns = ['id', 'name', 'phone', 'status', 'created_at', 'interview_time', 'onboarding_date', 'contact_date', 'recruiter_id', 'user_id', 'source'];

        if (in_array($sortColumn, $validColumns)) {
            $query->orderBy($sortColumn, $sortOrder);
        }

        $perPage = $request->get('per_page', 30);
        $applicants = $query->paginate($perPage)->withQueryString();

        // Get subordinates/recruiters list based on role
        $user = Auth::user();
        if ($user->isAdmin()) {
            $recruiters = User::orderBy('name')->get(['id', 'name']);
            $subordinates = $recruiters->where('id', '!=', $user->id);
        } else {
            // Managers see themselves + subordinates in filters
            $subordinates = $user->subordinates()->orderBy('name')->get(['id', 'name']);
            $recruiters = collect([$user])->merge($subordinates);
        }

        $users = User::orderBy('name')->get(['id', 'name']); // For data entry users
        $jobPostings = JobPosting::orderBy('name')->get(['id', 'name']);
        $departments = Department::orderBy('name')->get(['id', 'name']);

        $indexRoute = 'admin.applicants.index';
        $exportRoute = 'admin.applicants.export';
        $defaultDemand = 'Việc làm trong nước';

        $sources = Worker::where('demand', 'Việc làm trong nước')
            ->whereNotNull('source')
            ->where('source', '!=', '')
            ->distinct()
            ->pluck('source');

        return view('admin.applicants.index', compact('applicants', 'sortColumn', 'sortOrder', 'recruiters', 'users', 'jobPostings', 'subordinates', 'departments', 'indexRoute', 'exportRoute', 'defaultDemand', 'sources'));
    }

    private function buildApplicantFilterQuery(Request $request)
    {
        $applicantStatuses = [
            'chưa liên hệ', 'Có lịch phỏng vấn', 'Tham gia phỏng vấn', 'Trúng tuyển',
            'Không trúng tuyển', 'Từ chối'
        ];

        $query = Worker::with(['department', 'jobPosting', 'recruiter', 'user'])
            ->where('demand', 'Việc làm trong nước')
            ->where(function($q) use ($applicantStatuses) {
                $q->whereNotNull('job_posting_id')
                  ->orWhereIn('status', $applicantStatuses)
                  ->orWhereNull('department_id')
                  ->orWhere('department_id', '[]')
                  ->orWhere('department_id', '');
            });

        $this->applyRoleScope($query);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('evaluation')) {
            $query->where('evaluation', $request->evaluation);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }
        
        // Advanced Filters
        if ($request->filled('recruiter_id')) {
            $query->where('recruiter_id', $request->recruiter_id);
        }
        
        // Unassigned filter
        if ($request->has('unassigned')) {
            $query->whereNull('recruiter_id');
        }

        // No Department filter
        if ($request->has('no_dept')) {
            $query->where(function($q) {
                $q->whereNull('department_id')
                  ->orWhere('department_id', '[]')
                  ->orWhere('department_id', '');
            });
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        // Date ranges
        if ($request->filled('created_at_from')) {
            $query->whereDate('created_at', '>=', $request->created_at_from);
        }
        if ($request->filled('created_at_to')) {
            $query->whereDate('created_at', '<=', $request->created_at_to);
        }
        
        if ($request->filled('interview_time_from')) {
            $query->whereDate('interview_time', '>=', $request->interview_time_from);
        }
        if ($request->filled('interview_time_to')) {
            $query->whereDate('interview_time', '<=', $request->interview_time_to);
        }
        
        if ($request->filled('onboarding_date_from')) {
            $query->whereDate('onboarding_date', '>=', $request->onboarding_date_from);
        }
        if ($request->filled('onboarding_date_to')) {
            $query->whereDate('onboarding_date', '<=', $request->onboarding_date_to);
        }
        
        if ($request->filled('contact_date_from')) {
            $query->whereDate('contact_date', '>=', $request->contact_date_from);
        }
        if ($request->filled('contact_date_to')) {
            $query->whereDate('contact_date', '<=', $request->contact_date_to);
        }

        return $query;
    }

    public function bulkDestroyApplicants(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildApplicantFilterQuery($request), 'delete_worker');
    }

    public function marketingApplicants(Request $request)
    {
        $this->authorize('view_worker');

        $user = Auth::user();

        $query = Worker::with(['department', 'jobPosting', 'recruiter', 'user']);

        $this->applyRoleScope($query);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('evaluation')) {
            $query->where('evaluation', $request->evaluation);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        // Advanced Filters
        if ($request->filled('recruiter_id')) {
            $query->where('recruiter_id', $request->recruiter_id);
        }

        // Unassigned filter
        if ($request->has('unassigned')) {
            $query->whereNull('recruiter_id');
        }

        // No Department filter
        if ($request->has('no_dept')) {
            $query->where(function($q) {
                $q->whereNull('department_id')
                  ->orWhere('department_id', '[]')
                  ->orWhere('department_id', '');
            });
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Date ranges
        if ($request->filled('created_at_from')) {
            $query->whereDate('created_at', '>=', $request->created_at_from);
        }
        if ($request->filled('created_at_to')) {
            $query->whereDate('created_at', '<=', $request->created_at_to);
        }

        if ($request->filled('interview_time_from')) {
            $query->whereDate('interview_time', '>=', $request->interview_time_from);
        }
        if ($request->filled('interview_time_to')) {
            $query->whereDate('interview_time', '<=', $request->interview_time_to);
        }

        if ($request->filled('onboarding_date_from')) {
            $query->whereDate('onboarding_date', '>=', $request->onboarding_date_from);
        }
        if ($request->filled('onboarding_date_to')) {
            $query->whereDate('onboarding_date', '<=', $request->onboarding_date_to);
        }

        if ($request->filled('contact_date_from')) {
            $query->whereDate('contact_date', '>=', $request->contact_date_from);
        }
        if ($request->filled('contact_date_to')) {
            $query->whereDate('contact_date', '<=', $request->contact_date_to);
        }

        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder  = $request->get('sort_order', 'desc');
        $validColumns = ['id', 'name', 'phone', 'status', 'created_at', 'interview_time', 'onboarding_date', 'contact_date', 'recruiter_id', 'user_id', 'source'];

        if (in_array($sortColumn, $validColumns)) {
            $query->orderBy($sortColumn, $sortOrder);
        }

        $perPage = $request->get('per_page', 30);
        $applicants = $query->paginate($perPage)->withQueryString();

        // Build users list for filter dropdown (current user + subordinates only)
        if ($user->isAdmin()) {
            $subordinates = User::orderBy('name')->get(['id', 'name']);
            $recruiters   = $subordinates;
            $users        = $subordinates;
            $departments  = Department::orderBy('name')->get(['id', 'name']);
        } else {
            $subordinateUsers = User::whereIn('id', $this->getAllSubordinateIds($user->id))
                ->orderBy('name')->get(['id', 'name']);
            $subordinates = $subordinateUsers;
            $recruiters   = collect([$user])->merge($subordinateUsers);
            $users        = $recruiters;
            $departments  = Department::orderBy('name')->get(['id', 'name']);
        }

        $jobPostings = JobPosting::orderBy('name')->get(['id', 'name']);

        $indexRoute    = 'admin.marketing-applicants.index';
        $exportRoute   = 'admin.marketing-applicants.export';
        $defaultDemand = null;

        $sources = Worker::whereNotNull('source')
            ->where('source', '!=', '')
            ->distinct()
            ->pluck('source');

        return view('admin.applicants.index', compact(
            'applicants', 'sortColumn', 'sortOrder',
            'recruiters', 'users', 'jobPostings',
            'subordinates', 'departments',
            'indexRoute', 'exportRoute', 'defaultDemand', 'sources'
        ));
    }

    private function buildMarketingApplicantFilterQuery(Request $request)
    {
        $query = Worker::with(['department', 'jobPosting', 'recruiter', 'user']);

        $this->applyRoleScope($query);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('evaluation')) {
            $query->where('evaluation', $request->evaluation);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        // Advanced Filters
        if ($request->filled('recruiter_id')) {
            $query->where('recruiter_id', $request->recruiter_id);
        }

        // Unassigned filter
        if ($request->has('unassigned')) {
            $query->whereNull('recruiter_id');
        }

        // No Department filter
        if ($request->has('no_dept')) {
            $query->where(function($q) {
                $q->whereNull('department_id')
                  ->orWhere('department_id', '[]')
                  ->orWhere('department_id', '');
            });
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Date ranges
        if ($request->filled('created_at_from')) {
            $query->whereDate('created_at', '>=', $request->created_at_from);
        }
        if ($request->filled('created_at_to')) {
            $query->whereDate('created_at', '<=', $request->created_at_to);
        }

        if ($request->filled('interview_time_from')) {
            $query->whereDate('interview_time', '>=', $request->interview_time_from);
        }
        if ($request->filled('interview_time_to')) {
            $query->whereDate('interview_time', '<=', $request->interview_time_to);
        }

        if ($request->filled('onboarding_date_from')) {
            $query->whereDate('onboarding_date', '>=', $request->onboarding_date_from);
        }
        if ($request->filled('onboarding_date_to')) {
            $query->whereDate('onboarding_date', '<=', $request->onboarding_date_to);
        }

        if ($request->filled('contact_date_from')) {
            $query->whereDate('contact_date', '>=', $request->contact_date_from);
        }
        if ($request->filled('contact_date_to')) {
            $query->whereDate('contact_date', '<=', $request->contact_date_to);
        }

        return $query;
    }

    public function bulkDestroyMarketingApplicants(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildMarketingApplicantFilterQuery($request), 'delete_worker');
    }

    /**
     * Recursively get all subordinate user IDs for a given user.
     */
    private function getAllSubordinateIds(int $userId): array
    {
        $user = User::find($userId);
        return $user ? $user->getAllSubordinateIds() : [];
    }


    public function marketingExport(Request $request)
    {
        $this->authorize('view_worker');
        $user = Auth::user();
        
        $query = Worker::with(['jobPosting', 'recruiter', 'user']);

        $this->applyRoleScope($query);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('evaluation')) {
            $query->where('evaluation', $request->evaluation);
        }
        if ($request->filled('recruiter_id')) {
            $query->where('recruiter_id', $request->recruiter_id);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('created_at_from')) {
            $query->whereDate('created_at', '>=', $request->created_at_from);
        }
        if ($request->filled('created_at_to')) {
            $query->whereDate('created_at', '<=', $request->created_at_to);
        }

        $isTemplate = $request->input('template') == 1;
        if ($isTemplate) {
            $applicants = collect();
            $fileName = 'Mau_nhap_lieu_ung_vien_marketing.xlsx';
        } else {
            $applicants = $query->orderBy('created_at', 'desc')->get();
            $fileName = 'Marketing_applicants_' . date('d_m_Y') . '.xlsx';
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = ['STT', 'Họ tên', 'SĐT', 'Email', 'Tin tuyển dụng', 'Trạng thái', 'Ngày phỏng vấn', 'Ngày nhận việc', 'Nhân viên phụ trách', 'Ngày nhập liệu', 'Ngày liên hệ', 'Người nhập liệu', 'Nguồn', 'Thị trường', 'Ghi chú', 'Mô tả cuộc gọi'];
        foreach ($headers as $key => $header) {
            $sheet->setCellValue([$key + 1, 1], $header);
        }

        foreach ($applicants as $index => $app) {
            $row = $index + 2;
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $app->name);
            $sheet->setCellValue('C' . $row, $app->phone);
            $sheet->setCellValue('D' . $row, $app->email);
            $sheet->setCellValue('E' . $row, $app->jobPosting ? $app->jobPosting->name : '');
            $sheet->setCellValue('F' . $row, $app->status);
            $sheet->setCellValue('G' . $row, $app->interview_time ? Carbon::parse($app->interview_time)->format('d/m/Y H:i') : '');
            $sheet->setCellValue('H' . $row, $app->onboarding_date ? Carbon::parse($app->onboarding_date)->format('d/m/Y') : '');
            $sheet->setCellValue('I' . $row, $app->recruiter ? $app->recruiter->name : '');
            $sheet->setCellValue('J' . $row, $app->created_at->format('d/m/Y H:i'));
            $sheet->setCellValue('K' . $row, $app->contact_date ? Carbon::parse($app->contact_date)->format('d/m/Y') : '');
            $sheet->setCellValue('L' . $row, $app->user ? $app->user->name : '');
            $sheet->setCellValue('M' . $row, $app->source);
            $sheet->setCellValue('N' . $row, $app->market);
            $sheet->setCellValue('O' . $row, $app->note);
            $sheet->setCellValue('P' . $row, $app->call_description);
        }

        $sheet->getStyle('A1:P1')->getFont()->setBold(true);
        foreach (range('A', 'P') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $fileName);
    }

    public function applicantCreate()
    {
        $this->authorize('create_worker');

        $jobPostings = JobPosting::orderBy('name')->get(['id', 'name']);
        $departments = Department::orderBy('name')->get(['id', 'name']);
        $recruiters  = User::orderBy('name')->get(['id', 'name']);
        $factories   = Factory::orderBy('name')->get(['id', 'name']);

        return view('admin.applicants.create', compact('jobPostings', 'departments', 'recruiters', 'factories'));
    }

    public function applicantStore(Request $request)
    {
        $this->authorize('create_worker');

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'gender'         => 'nullable|string|max:50',
            'phone'          => 'required_if:status,Đang làm|nullable|string|max:50',
            'email'          => 'nullable|email|max:255',
            'id_card'        => 'required_if:status,Đang làm|nullable|string|max:50',
            'work_type'      => 'nullable|string|max:255',
            'job_posting_id' => 'nullable|exists:job_postings,id',
            'department_id'  => 'nullable|array',
            'department_id.*'=> 'exists:departments,id',
            'recruiter_id'   => 'nullable|exists:users,id',
            'source'         => 'nullable|string|max:255',
            'status'         => 'nullable|string|max:100',
            'interview_time' => 'nullable|date',
            'onboarding_date'=> 'nullable|date',
            'contact_date'   => 'nullable|date',
            'note'           => 'nullable|string',
            'cv_file'        => 'nullable|file|mimes:pdf|max:5120',
            'address'        => 'nullable|string|max:500',
            'factory_id'      => 'nullable|exists:factories,id',
            'evaluation'      => 'nullable|string',
            'charge_time'     => 'nullable|string|max:255',
            'call_description'=> 'nullable|string',
            'id_card_front'   => 'nullable|image|max:5120',
            'id_card_back'    => 'nullable|image|max:5120',
            'market'         => 'nullable|string|max:255',
        ], [
            'phone.required_if' => 'Số điện thoại là bắt buộc khi chuyển trạng thái thành "Đang làm".',
            'id_card.required_if' => 'Số CCCD là bắt buộc khi chuyển trạng thái thành "Đang làm".',
        ]);

        $duplicateMsg = $this->checkDuplicateWorker($request->phone, $request->id_card);
        if ($duplicateMsg) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                $duplicateMsg['field'] => [$duplicateMsg['message']]
            ]);
        }

        $validated['user_id'] = Auth::id();
        $validated['demand']  = 'Việc làm trong nước';
        $validated['status']  = $request->status ?? 'chưa liên hệ';
        $validated['input_department_id'] = Auth::user()->department_id;

        if ($request->hasFile('cv_file')) {
            $validated['cv_file'] = $request->file('cv_file')->store('applicants/cvs', 'public');
        }

        if ($request->hasFile('id_card_front')) {
            $validated['id_card_front'] = $request->file('id_card_front')->store('applicants/id_cards', 'public');
        }

        if ($request->hasFile('id_card_back')) {
            $validated['id_card_back'] = $request->file('id_card_back')->store('applicants/id_cards', 'public');
        }

        Worker::create($validated);

        return redirect()->route('admin.applicants.index')->with('success', 'Đã thêm ứng viên thành công.');
    }

    public function applicantEdit(Worker $worker)
    {
        $this->authorize('update_worker');

        $jobPostings = JobPosting::orderBy('name')->get(['id', 'name']);
        $departments = Department::orderBy('name')->get(['id', 'name']);
        $recruiters  = User::orderBy('name')->get(['id', 'name']);
        $factories   = Factory::orderBy('name')->get(['id', 'name']);

        return view('admin.applicants.edit', compact('worker', 'jobPostings', 'departments', 'recruiters', 'factories'));
    }

    public function applicantUpdate(Request $request, Worker $worker)
    {
        $user = Auth::user();
        $isOwner = $worker->user_id == $user->id || in_array($worker->user_id, $user->getAllSubordinateIds());
        $isDeptManager = $user->hasPermission('update_dept_worker') && ($worker->input_department_id == $user->department_id || (is_array($worker->department_id) && in_array($user->department_id, $worker->department_id)));

        if (!$user->isAdmin() && !$isOwner && !$isDeptManager) {
            $this->authorize('update_worker');
        }

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'gender'         => 'nullable|string|max:50',
            'phone'          => 'required_if:status,Đang làm|nullable|string|max:50',
            'email'          => 'nullable|email|max:255',
            'id_card'        => 'required_if:status,Đang làm|nullable|string|max:50',
            'work_type'      => 'nullable|string|max:255',
            'job_posting_id' => 'nullable|exists:job_postings,id',
            'department_id'  => 'nullable|array',
            'department_id.*'=> 'exists:departments,id',
            'recruiter_id'   => 'nullable|exists:users,id',
            'source'         => 'nullable|string|max:255',
            'status'         => 'required|string|max:100',
            'interview_time' => 'nullable|date',
            'onboarding_date'=> 'nullable|date',
            'contact_date'   => 'nullable|date',
            'note'           => 'nullable|string',
            'cv_file'        => 'nullable|file|mimes:pdf|max:5120',
            'address'        => 'nullable|string|max:500',
            'factory_id'      => 'nullable|exists:factories,id',
            'evaluation'      => 'nullable|string',
            'charge_time'     => 'nullable|string|max:255',
            'call_description'=> 'nullable|string',
            'id_card_front'   => 'nullable|image|max:5120',
            'id_card_back'    => 'nullable|image|max:5120',
            'demand'         => 'nullable|string|max:255',
            'market'         => 'nullable|string|max:255',
        ], [
            'phone.required_if' => 'Số điện thoại là bắt buộc khi chuyển trạng thái thành "Đang làm".',
            'id_card.required_if' => 'Số CCCD là bắt buộc khi chuyển trạng thái thành "Đang làm".',
        ]);

        if ($request->hasFile('cv_file')) {
            $validated['cv_file'] = $request->file('cv_file')->store('applicants/cvs', 'public');
        }

        if ($request->hasFile('id_card_front')) {
            $validated['id_card_front'] = $request->file('id_card_front')->store('applicants/id_cards', 'public');
        }

        if ($request->hasFile('id_card_back')) {
            $validated['id_card_back'] = $request->file('id_card_back')->store('applicants/id_cards', 'public');
        }

        $worker->update($validated);

        return redirect()->route('admin.applicants.index')->with('success', 'Đã cập nhật thông tin ứng viên.');
    }

    public function export(Request $request)
    {
        $this->authorize('view_worker');

        $query = Worker::with(['department', 'jobPosting', 'recruiter', 'factory', 'user'])
            ->where('demand', 'Việc làm trong nước');

        $this->applyRoleScope($query);

        $allowedStatuses = ['Đang làm', 'Đã nghỉ'];
        if ($request->filled('status') && in_array($request->status, $allowedStatuses)) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', $allowedStatuses);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('id_card', 'like', "%{$search}%");
            });
        }

        $workers = $query->orderBy('created_at', 'desc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = [
            'STT', 'Họ tên', 'SĐT', 'CCCD', 'Giới tính', 'Chiến dịch', 'Trạng thái', 
            'Ngày nhận việc', 'Thời gian tính phí', 'Nhà máy', 'Nguồn', 'Địa chỉ', 'Ngày vào hệ thống', 'Thị trường', 'Mô tả cuộc gọi'
        ];
        foreach ($headers as $key => $header) {
            $sheet->setCellValue([$key + 1, 1], $header);
        }

        foreach ($workers as $index => $w) {
            $row = $index + 2;
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $w->name);
            $sheet->setCellValue('C' . $row, $w->phone);
            $sheet->setCellValue('D' . $row, $w->id_card);
            $sheet->setCellValue('E' . $row, ucfirst($w->gender));
            $sheet->setCellValue('F' . $row, $w->jobPosting ? $w->jobPosting->name : '');
            $sheet->setCellValue('G' . $row, $w->status);
            $sheet->setCellValue('H' . $row, $w->onboarding_date ? Carbon::parse($w->onboarding_date)->format('d/m/Y') : '');
            $sheet->setCellValue('I' . $row, $w->charge_time);
            $sheet->setCellValue('J' . $row, $w->factory ? $w->factory->name : '');
            $sheet->setCellValue('K' . $row, $w->source);
            $sheet->setCellValue('L' . $row, $w->address);
            $sheet->setCellValue('M' . $row, $w->created_at->format('d/m/Y H:i'));
            $sheet->setCellValue('N' . $row, $w->market);
            $sheet->setCellValue('O' . $row, $w->call_description);
        }

        $sheet->getStyle('A1:O1')->getFont()->setBold(true);
        foreach (range('A', 'O') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Danh_sach_lao_dong_' . now()->format('d-m-Y') . '.xlsx';

        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $fileName);
    }

    public function applicantExport(Request $request)
    {
        $this->authorize('view_worker');

        $isTemplate = $request->input('template') == 1;

        if ($isTemplate) {
            $applicants = collect();
            $fileName = 'Mau_nhap_lieu_ung_vien.xlsx';
        } else {
            $applicantStatuses = [
                'Data không chất lượng', 'Data khác', 'Data chăm sóc',
                'Có lịch phỏng vấn', 'Tham gia phỏng vấn', 'Trúng tuyển',
                'Không trúng tuyển', 'Từ chối'
            ];

            $query = Worker::with(['jobPosting', 'recruiter', 'user'])
                ->where('demand', 'Việc làm trong nước')
                ->where(function($q) use ($applicantStatuses) {
                    $q->whereNotNull('job_posting_id')
                      ->orWhereIn('status', $applicantStatuses)
                      ->orWhereNull('department_id')
                      ->orWhere('department_id', '[]')
                      ->orWhere('department_id', '');
                });

            $this->applyRoleScope($query);

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }
            
            // Advanced Filters for Export
            if ($request->filled('recruiter_id')) {
                $query->where('recruiter_id', $request->recruiter_id);
            }
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }
            
            // Date ranges for Export
            if ($request->filled('created_at_from')) {
                $query->whereDate('created_at', '>=', $request->created_at_from);
            }
            if ($request->filled('created_at_to')) {
                $query->whereDate('created_at', '<=', $request->created_at_to);
            }
            if ($request->filled('interview_time_from')) {
                $query->whereDate('interview_time', '>=', $request->interview_time_from);
            }
            if ($request->filled('interview_time_to')) {
                $query->whereDate('interview_time', '<=', $request->interview_time_to);
            }
            if ($request->filled('onboarding_date_from')) {
                $query->whereDate('onboarding_date', '>=', $request->onboarding_date_from);
            }
            if ($request->filled('onboarding_date_to')) {
                $query->whereDate('onboarding_date', '<=', $request->onboarding_date_to);
            }
            if ($request->filled('contact_date_from')) {
                $query->whereDate('contact_date', '>=', $request->contact_date_from);
            }
            if ($request->filled('contact_date_to')) {
                $query->whereDate('contact_date', '<=', $request->contact_date_to);
            }

            $applicants = $query->orderBy('created_at', 'desc')->get();
            $fileName = 'Danh_sach_ung_vien_' . now()->format('d-m-Y') . '.xlsx';
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = ['STT', 'Họ tên', 'SĐT', 'Email', 'Tin tuyển dụng', 'Trạng thái', 'Ngày phỏng vấn', 'Ngày nhận việc', 'Nhân viên phụ trách', 'Ngày nhập liệu', 'Ngày liên hệ', 'Người nhập liệu', 'Nguồn', 'Thị trường', 'Ghi chú', 'Mô tả cuộc gọi'];
        foreach ($headers as $key => $header) {
            $sheet->setCellValue([$key + 1, 1], $header);
        }

        foreach ($applicants as $index => $app) {
            $row = $index + 2;
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $app->name);
            $sheet->setCellValue('C' . $row, $app->phone);
            $sheet->setCellValue('D' . $row, $app->email);
            $sheet->setCellValue('E' . $row, $app->jobPosting ? $app->jobPosting->name : '');
            $sheet->setCellValue('F' . $row, $app->status);
            $sheet->setCellValue('G' . $row, $app->interview_time ? Carbon::parse($app->interview_time)->format('d/m/Y H:i') : '');
            $sheet->setCellValue('H' . $row, $app->onboarding_date ? Carbon::parse($app->onboarding_date)->format('d/m/Y') : '');
            $sheet->setCellValue('I' . $row, $app->recruiter ? $app->recruiter->name : '');
            $sheet->setCellValue('J' . $row, $app->created_at->format('d/m/Y H:i'));
            $sheet->setCellValue('K' . $row, $app->contact_date ? Carbon::parse($app->contact_date)->format('d/m/Y') : '');
            $sheet->setCellValue('L' . $row, $app->user ? $app->user->name : '');
            $sheet->setCellValue('M' . $row, $app->source);
            $sheet->setCellValue('N' . $row, $app->market);
            $sheet->setCellValue('O' . $row, $app->note);
            $sheet->setCellValue('P' . $row, $app->call_description);
        }

        $sheet->getStyle('A1:P1')->getFont()->setBold(true);
        foreach (range('A', 'P') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $fileName);
    }

    public function applicantImport(Request $request)
    {
        $this->authorize('create_worker');

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        try {
            $file = $request->file('file');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            $count = 0;
            foreach ($rows as $index => $row) {
                if ($index < 1) continue; // Skip header row
                if (empty($row[1])) continue; // Skip if name is empty

                Worker::create([
                    'name'                => $row[1] ?? '',
                    'phone'               => $row[2] ?? null,
                    'email'               => $row[3] ?? null,
                    'job_posting_id'      => $this->findJobPostingId($row[4] ?? null),
                    'status'              => $row[5] ?? 'Data chăm sóc',
                    'interview_time'      => $this->parseDate($row[6] ?? null),
                    'onboarding_date'     => $this->parseDate($row[7] ?? null),
                    'contact_date'        => $this->parseDate($row[10] ?? null),
                    'source'              => $row[12] ?? null,
                    'market'              => $row[13] ?? null,
                    'note'                => $row[14] ?? null,
                    'call_description'    => $row[15] ?? null,
                    'user_id'             => Auth::id(),
                    'demand'              => $request->input('demand') ?? 'Việc làm trong nước',
                    'input_department_id' => Auth::user()->department_id,
                ]);
                $count++;
            }

            return redirect()->route('admin.applicants.index')->with('success', "Đã nhập thành công {$count} ứng viên.");
        } catch (\Exception $e) {
            return redirect()->route('admin.applicants.index')->with('error', 'Lỗi khi nhập file: ' . $e->getMessage());
        }
    }

    private function matchDemand($value, $default)
    {
        if (!$value) {
            return is_array($default) ? ($default[0] ?? null) : $default;
        }

        $val = mb_strtolower(trim($value));
        if (str_contains($val, 'du học') || str_contains($val, 'du hoc')) return 'Du học';
        if (str_contains($val, 'xuất khẩu') || str_contains($val, 'xuat khau')) return 'Xuất khẩu';
        if (str_contains($val, 'khóa học') || str_contains($val, 'khoa hoc')) return 'Khóa học';
        if (str_contains($val, 'thpt') || str_contains($val, 'trường học')) return 'Du học'; // Common default for students

        return $value;
    }

    private function parseDate($value)
    {
        if (empty($value)) return null;
        try {
            return Carbon::parse($value)->format('Y-m-d H:i:s');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function findJobPostingId($name)
    {
        if (empty($name)) return null;
        $job = JobPosting::where('name', 'like', "%{$name}%")->first();
        return $job ? $job->id : null;
    }

    public function applicantImportJson(Request $request)
    {
        $this->authorize('create_worker');

        $records = $request->input('records', []);
        if (empty($records)) {
            return response()->json(['success' => false, 'message' => 'Không có dữ liệu để nhập.']);
        }

        try {
            $count = 0;
            $duplicates = [];
            foreach ($records as $row) {
                if (empty($row['name'])) continue;

                $phone = $row['phone'] ?? null;
                $idCard = $row['id_card'] ?? null;
                $dupError = $this->checkDuplicateWorker($phone, $idCard);
                if ($dupError) {
                    $duplicates[] = [
                        'name'   => $row['name'] ?? '',
                        'phone'  => $phone,
                        'detail' => $dupError['message'],
                    ];
                    continue; // Bỏ qua dòng trùng, tiếp tục dòng kế
                }

                Worker::create([
                    'name'                => $row['name'] ?? '',
                    'phone'               => $row['phone'] ?? null,
                    'email'               => $row['email'] ?? null,
                    'job_posting_id'      => $row['job_posting_id'] ?? $this->findJobPostingId($row['job_posting'] ?? null),
                    'department_id'       => $row['department_id'] ?? null,
                    'status'              => $row['status'] ?? 'chưa liên hệ',
                    'interview_time'      => $this->parseDate($row['interview_time'] ?? null),
                    'onboarding_date'     => $this->parseDate($row['onboarding_date'] ?? null),
                    'contact_date'        => $this->parseDate($row['contact_date'] ?? null),
                    'source'              => $row['source'] ?? null,
                    'market'              => $row['market'] ?? null,
                    'note'                => $row['note'] ?? null,
                    'call_description'    => $row['call_description'] ?? null,
                    'user_id'             => Auth::id(),
                    'demand'              => $row['demand'] ?? $request->input('demand'),
                    'input_department_id' => Auth::user()->department_id,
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
            return response()->json(['success' => false, 'message' => 'Lỗi khi nhập dữ liệu: ' . $e->getMessage()]);
        }
    }

    private function applyRoleScope($query)
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            return;
        }

        // If user has view_dept_worker, they see everything in their department
        if ($user->hasPermission('view_dept_worker') && $user->department_id) {
            $query->where(function($q) use ($user) {
                $q->where('workers.input_department_id', $user->department_id)
                  ->orWhereRaw("JSON_CONTAINS(workers.department_id, ?)", [json_encode((string) $user->department_id)])
                  ->orWhereIn('workers.user_id', collect([$user->id])->merge($user->getAllSubordinateIds())->values()->toArray());
            });
            return;
        }

        // Get recursive subordinate IDs
        $allowedUserIds = collect([$user->id])->merge($user->getAllSubordinateIds())->values();
        
        $query->whereIn('workers.user_id', $allowedUserIds);
    }

    // --- Specialized Modules Helpers ---

    private function specializedIndex(Request $request, $demand, $title, $view = 'admin.specialized.index', $customFilter = null, $slug = null)
    {
        $this->authorize('view_worker');
        $applicantStatuses = ['chưa liên hệ', 'Đang chăm sóc', 'khách phát sinh', 'không có nhu cầu nữa', 'đã đăng kí'];

        $query = Worker::with(['department', 'jobPosting', 'recruiter', 'user', 'factory']);
        
        if ($demand !== null) {
            if (is_array($demand)) {
                $query->whereIn('demand', $demand);
            } else {
                $query->where('demand', $demand);
            }
        }

        if ($customFilter) {
            $customFilter($query);
        }

        $this->applyRoleScope($query);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('evaluation')) $query->where('evaluation', $request->evaluation);
        if ($request->filled('source')) $query->where('source', $request->source);
        if ($request->filled('school')) $query->where('school', $request->school);
        if ($request->filled('demand')) $query->where('demand', $request->demand);
        if ($request->filled('recruiter_id')) $query->where('recruiter_id', $request->recruiter_id);
        if ($request->filled('user_id')) $query->where('user_id', $request->user_id);
        if ($request->filled('job_posting_id')) $query->where('job_posting_id', $request->job_posting_id);
        if ($request->filled('class')) $query->where('class', $request->class);

        if ($request->has('unassigned')) {
            $query->whereNull('recruiter_id');
        }
        
        $this->applyDateFilters($query, $request);

        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder  = $request->get('sort_order', 'desc');
        $query->orderBy($sortColumn, $sortOrder);

        $perPage = $request->get('per_page', 30);
        $records = $query->paginate($perPage)->withQueryString();

        // Prepare data for bulk actions
        $user = Auth::user();
        if ($user->isAdmin()) {
            $recruitersList = User::orderBy('name')->get(['id', 'name']);
            $subordinates = $recruitersList->where('id', '!=', $user->id);
        } else {
            $subordinates = $user->subordinates()->orderBy('name')->get(['id', 'name']);
        }

        $displayDemand = is_array($demand) ? implode(', ', $demand) : ($demand ?: $title);

        return view($view, [
            'records' => $records,
            'title' => $title,
            'demand' => $displayDemand,
            'routePrefix' => 'admin.' . ($slug ?: Str::slug($demand)),
            'recruiters' => User::orderBy('name')->get(['id', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name']),
            'sortColumn' => $sortColumn,
            'sortOrder' => $sortOrder,
            'jobPostings' => JobPosting::orderBy('name')->get(['id', 'name']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'subordinates' => $subordinates,
            'sources' => Worker::whereNotNull('source')
                ->where('source', '!=', '')
                ->distinct()
                ->pluck('source'),
            'schools' => Worker::whereNotNull('school')
                ->where('school', '!=', '')
                ->distinct()
                ->pluck('school'),
            'classes' => $request->filled('school') 
                ? Worker::where('school', $request->school)
                    ->whereNotNull('class')
                    ->where('class', '!=', '')
                    ->distinct()
                    ->pluck('class')
                : [],
        ]);
    }

    private function applyDateFilters($query, $request)
    {
        if ($request->filled('created_at_from')) $query->whereDate('created_at', '>=', $request->created_at_from);
        if ($request->filled('created_at_to')) $query->whereDate('created_at', '<=', $request->created_at_to);
        if ($request->filled('interview_time_from')) $query->whereDate('interview_time', '>=', $request->interview_time_from);
        if ($request->filled('interview_time_to')) $query->whereDate('interview_time', '<=', $request->interview_time_to);
        if ($request->filled('onboarding_date_from')) $query->whereDate('onboarding_date', '>=', $request->onboarding_date_from);
        if ($request->filled('onboarding_date_to')) $query->whereDate('onboarding_date', '<=', $request->onboarding_date_to);
        if ($request->filled('contact_date_from')) $query->whereDate('contact_date', '>=', $request->contact_date_from);
        if ($request->filled('contact_date_to')) $query->whereDate('contact_date', '<=', $request->contact_date_to);
    }

    private function specializedCreate($demand, $title, $view = 'admin.specialized.create', $slug = null, $permission = 'worker')
    {
        $this->authorize("create_{$permission}");
        return view($view, [
            'title' => $title,
            'demand' => $demand,
            'routePrefix' => 'admin.' . ($slug ?: Str::slug($demand)),
            'jobPostings' => JobPosting::orderBy('name')->get(['id', 'name']),
            'recruiters' => User::orderBy('name')->get(['id', 'name']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'factories' => Factory::orderBy('name')->get(['id', 'name']),
        ]);
    }

    private function specializedStore(Request $request, $demand, $redirectRoute, $permission = 'worker')
    {
        $user = Auth::user();
        $canCreate = $user->hasPermission("create_{$permission}") || $user->hasPermission("create_dept_{$permission}");
        if (!$canCreate && !$user->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'gender' => 'nullable|string|max:50',
            'id_card' => 'nullable|string|max:50',
            'work_type' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'status' => 'required|string|max:100',
            'job_posting_id' => 'nullable|exists:job_postings,id',
            'recruiter_id' => 'nullable|exists:users,id',
            'department_id'  => 'nullable|array',
            'department_id.*'=> 'exists:departments,id',
            'factory_id' => 'nullable|exists:factories,id',
            'source' => 'nullable|string|max:255',
            'interview_time' => 'nullable|date',
            'onboarding_date' => 'nullable|date',
            'contact_date' => 'nullable|date',
            'note' => 'nullable|string',
            'evaluation' => 'nullable|string',
            'charge_time' => 'nullable|string|max:255',
            'call_description' => 'nullable|string',
            'cv_file' => 'nullable|file|mimes:pdf|max:5120',
            'id_card_front' => 'nullable|image|max:5120',
            'id_card_back' => 'nullable|image|max:5120',
            'school' => 'nullable|string|max:255',
            'class' => 'nullable|string|max:100',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:50',
            'market' => 'nullable|string|max:255',
        ]);

        $duplicateMsg = $this->checkDuplicateWorker($request->phone, $request->id_card);
        if ($duplicateMsg) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                $duplicateMsg['field'] => [$duplicateMsg['message']]
            ]);
        }

        $validated['user_id'] = Auth::id();
        $validated['demand'] = $demand;
        $validated['input_department_id'] = Auth::user()->department_id;

        if ($request->hasFile('cv_file')) {
            $validated['cv_file'] = $request->file('cv_file')->store('applicants/cvs', 'public');
        }

        if ($request->hasFile('id_card_front')) {
            $validated['id_card_front'] = $request->file('id_card_front')->store('applicants/id_cards', 'public');
        }

        if ($request->hasFile('id_card_back')) {
            $validated['id_card_back'] = $request->file('id_card_back')->store('applicants/id_cards', 'public');
        }

        Worker::create($validated);
        return redirect()->route($redirectRoute)->with('success', 'Đã lưu thành công.');
    }

    private function specializedEdit($worker, $demand, $title, $view = 'admin.specialized.edit', $slug = null, $permission = 'worker')
    {
        $user = Auth::user();
        $isOwner = $worker->user_id == $user->id || in_array($worker->user_id, $user->getAllSubordinateIds());
        $isDeptManager = $user->hasPermission("update_dept_{$permission}") && ($worker->input_department_id == $user->department_id || (is_array($worker->department_id) && in_array($user->department_id, $worker->department_id)));

        if (!$user->isAdmin() && !$isOwner && !$isDeptManager) {
            $this->authorize("update_{$permission}"); // Fallback to standard check which might fail
        }

        return view($view, [
            'worker' => $worker,
            'title' => $title,
            'demand' => $demand,
            'routePrefix' => 'admin.' . ($slug ?: Str::slug($demand)),
            'jobPostings' => JobPosting::orderBy('name')->get(['id', 'name']),
            'recruiters' => User::orderBy('name')->get(['id', 'name']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'factories' => Factory::orderBy('name')->get(['id', 'name']),
        ]);
    }

    private function specializedUpdate(Request $request, Worker $worker, $redirectRoute, $permission = 'worker')
    {
        $user = Auth::user();
        $isOwner = $worker->user_id == $user->id || in_array($worker->user_id, $user->getAllSubordinateIds());
        $isDeptManager = $user->hasPermission("update_dept_{$permission}") && ($worker->input_department_id == $user->department_id || (is_array($worker->department_id) && in_array($user->department_id, $worker->department_id)));

        if (!$user->isAdmin() && !$isOwner && !$isDeptManager) {
            $this->authorize("update_{$permission}");
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'gender' => 'nullable|string|max:50',
            'id_card' => 'nullable|string|max:50',
            'work_type' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'status' => 'required|string|max:100',
            'job_posting_id' => 'nullable|exists:job_postings,id',
            'recruiter_id' => 'nullable|exists:users,id',
            'department_id'  => 'nullable|array',
            'department_id.*'=> 'exists:departments,id',
            'factory_id' => 'nullable|exists:factories,id',
            'source' => 'nullable|string|max:255',
            'interview_time' => 'nullable|date',
            'onboarding_date' => 'nullable|date',
            'contact_date' => 'nullable|date',
            'note' => 'nullable|string',
            'evaluation' => 'nullable|string',
            'charge_time' => 'nullable|string|max:255',
            'call_description' => 'nullable|string',
            'cv_file' => 'nullable|file|mimes:pdf|max:5120',
            'demand' => 'nullable|string|max:255',
            'id_card_front' => 'nullable|image|max:5120',
            'id_card_back' => 'nullable|image|max:5120',
            'school' => 'nullable|string|max:255',
            'class' => 'nullable|string|max:100',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:50',
            'market' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('cv_file')) {
            $validated['cv_file'] = $request->file('cv_file')->store('applicants/cvs', 'public');
        }

        if ($request->hasFile('id_card_front')) {
            $validated['id_card_front'] = $request->file('id_card_front')->store('applicants/id_cards', 'public');
        }

        if ($request->hasFile('id_card_back')) {
            $validated['id_card_back'] = $request->file('id_card_back')->store('applicants/id_cards', 'public');
        }

        $worker->update($validated);
        return redirect()->route($redirectRoute)->with('success', 'Đã cập nhật thành công.');
    }

    private function specializedImportJson(Request $request, $demand, $permission = 'worker')
    {
        $this->authorize("create_{$permission}");
        $records = $request->input('records', []);
        if (empty($records)) return response()->json(['success' => false, 'message' => 'Không có dữ liệu.']);

        try {
            $count = 0;
            $duplicates = [];
            foreach ($records as $row) {
                if (empty($row['name'])) continue;

                $phone = $row['phone'] ?? null;
                $idCard = $row['id_card'] ?? null;
                $dupError = $this->checkDuplicateWorker($phone, $idCard);
                if ($dupError) {
                    $duplicates[] = [
                        'name'   => $row['name'] ?? '',
                        'phone'  => $phone,
                        'detail' => $dupError['message'],
                    ];
                    continue; // Bỏ qua dòng trùng, tiếp tục dòng kế
                }

                Worker::create([
                    'name'                => $row['name'] ?? '',
                    'phone'               => $row['phone'] ?? null,
                    'email'               => $row['email'] ?? null,
                    'gender'              => $row['gender'] ?? null,
                    'address'             => $row['address'] ?? null,
                    'school'              => $row['school'] ?? null,
                    'class'               => $row['class'] ?? null,
                    'parent_name'         => $row['parent_name'] ?? null,
                    'parent_phone'        => $row['parent_phone'] ?? null,
                    'job_posting_id'      => $this->findJobPostingId($row['job_posting'] ?? null),
                    'status'              => $row['status'] ?? 'Đang chăm sóc',
                    'interview_time'      => $this->parseDate($row['interview_time'] ?? null),
                    'onboarding_date'     => $this->parseDate($row['onboarding_date'] ?? null),
                    'contact_date'        => $this->parseDate($row['contact_date'] ?? null),
                    'source'              => $row['source'] ?? null,
                    'market'              => $row['market'] ?? null,
                    'note'                => $row['note'] ?? null,
                    'call_description'    => $row['call_description'] ?? null,
                    'user_id'             => Auth::id(),
                    'input_department_id' => Auth::user()->department_id,
                    'demand'              => $this->matchDemand($row['demand'] ?? null, $demand),
                ]);
                $count++;
            }
            return response()->json([
                'success'    => true,
                'count'      => $count,
                'message'    => "Đã nhập thành công {$count} bản ghi" . (count($duplicates) > 0 ? ', ' . count($duplicates) . ' dòng bị trùng đã bỏ qua.' : '.'),
                'duplicates' => $duplicates,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
        }
    }

    private function specializedExport(Request $request, $demand, $title, $permission = 'worker')
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->hasPermission("view_{$permission}") && !$user->hasPermission("view_dept_{$permission}")) {
            abort(403);
        }
        $query = Worker::with(['jobPosting', 'recruiter', 'user']);
        
        if (is_array($demand)) {
            $query->whereIn('demand', $demand);
        } else {
            $query->where('demand', $demand);
        }
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%");
            });
        }
        $this->applyDateFilters($query, $request);
        $records = $query->orderBy('created_at', 'desc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $headers = ['STT', 'Họ tên', 'SĐT', 'Email', 'Tin tuyển dụng', 'Trạng thái', 'Ngày phỏng vấn', 'Nhân viên phụ trách', 'Ngày nhập liệu', 'Ngày liên hệ', 'Người nhập liệu', 'Nguồn', 'Thị trường', 'Ghi chú', 'Mô tả cuộc gọi'];
        foreach ($headers as $key => $header) $sheet->setCellValue([$key + 1, 1], $header);

        foreach ($records as $index => $app) {
            $row = $index + 2;
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $app->name);
            $sheet->setCellValue('C' . $row, $app->phone);
            $sheet->setCellValue('D' . $row, $app->email);
            $sheet->setCellValue('E' . $row, $app->jobPosting ? $app->jobPosting->name : '');
            $sheet->setCellValue('F' . $row, $app->status);
            $sheet->setCellValue('G' . $row, $app->interview_time ? Carbon::parse($app->interview_time)->format('d/m/Y H:i') : '');
            $sheet->setCellValue('H' . $row, $app->recruiter ? $app->recruiter->name : '');
            $sheet->setCellValue('I' . $row, $app->created_at->format('d/m/Y H:i'));
            $sheet->setCellValue('J' . $row, $app->contact_date ? Carbon::parse($app->contact_date)->format('d/m/Y') : '');
            $sheet->setCellValue('K' . $row, $app->user ? $app->user->name : '');
            $sheet->setCellValue('L' . $row, $app->source);
            $sheet->setCellValue('M' . $row, $app->market);
            $sheet->setCellValue('N' . $row, $app->note);
            $sheet->setCellValue('O' . $row, $app->call_description);
        }

        $sheet->getStyle('A1:O1')->getFont()->setBold(true);
        foreach (range('A', 'O') as $col) $sheet->getColumnDimension($col)->setAutoSize(true);

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Danh_sach_' . Str::slug($title) . '_' . now()->format('d-m-Y') . '.xlsx';

        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $fileName);
    }

    // --- specialized Entry Points ---

    // Du học
    public function duHocIndex(Request $request) { return $this->specializedIndex($request, 'Du học', 'Quản lý Du học'); }
    public function duHocCreate() { return $this->specializedCreate('Du học', 'Thêm mới Du học'); }
    public function duHocStore(Request $request) { return $this->specializedStore($request, 'Du học', 'admin.du-hoc.index'); }
    public function duHocEdit(Worker $worker) { return $this->specializedEdit($worker, 'Du học', 'Chỉnh sửa Du học'); }
    public function duHocUpdate(Request $request, Worker $worker) { return $this->specializedUpdate($request, $worker, 'admin.du-hoc.index'); }
    public function duHocExport(Request $request) { return $this->specializedExport($request, 'Du học', 'Du học'); }
    public function duHocImportJson(Request $request) { return $this->specializedImportJson($request, 'Du học'); }

    // Xuất khẩu
    public function xuatKhauIndex(Request $request) { return $this->specializedIndex($request, 'Xuất khẩu', 'Quản lý Xuất khẩu'); }
    public function xuatKhauCreate() { return $this->specializedCreate('Xuất khẩu', 'Thêm mới Xuất khẩu'); }
    public function xuatKhauStore(Request $request) { return $this->specializedStore($request, 'Xuất khẩu', 'admin.xuat-khau.index'); }
    public function xuatKhauEdit(Worker $worker) { return $this->specializedEdit($worker, 'Xuất khẩu', 'Chỉnh sửa Xuất khẩu'); }
    public function xuatKhauUpdate(Request $request, Worker $worker) { return $this->specializedUpdate($request, $worker, 'admin.xuat-khau.index'); }
    public function xuatKhauExport(Request $request) { return $this->specializedExport($request, 'Xuất khẩu', 'Xuất khẩu'); }
    public function xuatKhauImportJson(Request $request) { return $this->specializedImportJson($request, 'Xuất khẩu'); }

    // Khóa học
    public function khoaHocIndex(Request $request) { return $this->specializedIndex($request, 'Khóa học', 'Quản lý Khóa học'); }
    public function khoaHocCreate() { return $this->specializedCreate('Khóa học', 'Thêm mới Khóa học'); }
    public function khoaHocStore(Request $request) { return $this->specializedStore($request, 'Khóa học', 'admin.khoa-hoc.index'); }
    public function khoaHocEdit(Worker $worker) { return $this->specializedEdit($worker, 'Khóa học', 'Chỉnh sửa Khóa học'); }
    public function khoaHocUpdate(Request $request, Worker $worker) { return $this->specializedUpdate($request, $worker, 'admin.khoa-hoc.index'); }
    public function khoaHocExport(Request $request) { return $this->specializedExport($request, 'Khóa học', 'Khóa học'); }
    public function khoaHocImportJson(Request $request) { return $this->specializedImportJson($request, 'Khóa học'); }

    // Tất cả ứng viên (All specialized)
    public function allApplicantsIndex(Request $request)
    {
        return $this->specializedIndex($request, null, 'Tất cả Ứng viên', 'admin.specialized.all-applicants.index', function ($query) {
            $query->where(function ($q) {
                $q->whereIn('demand', ['Du học', 'Xuất khẩu', 'Khóa học'])
                  ->orWhere(function ($sub) {
                      $sub->whereNotNull('school')->where('school', '!=', '');
                  });
            });
        }, 'all-applicants');
    }

    public function allApplicantsCreate()
    {
        return $this->specializedCreate(null, 'Thêm mới Ứng viên (Tổng hợp)', 'admin.specialized.all-applicants.create', 'all-applicants');
    }

    public function allApplicantsEdit(Worker $worker)
    {
        return $this->specializedEdit($worker, 'Tất cả', 'Cập nhật Ứng viên (Tổng hợp)', 'admin.specialized.edit', 'all-applicants');
    }

    public function allApplicantsStore(Request $request) { return $this->specializedStore($request, $request->input('demand', 'Du học'), 'admin.all-applicants.index'); }
    public function allApplicantsUpdate(Request $request, Worker $worker) { return $this->specializedUpdate($request, $worker, 'admin.all-applicants.index'); }
    public function allApplicantsExport(Request $request) { return $this->specializedExport($request, ['Du học', 'Xuất khẩu', 'Khóa học'], 'Tất cả Ứng viên'); }
    public function allApplicantsImportJson(Request $request) { return $this->specializedImportJson($request, null); }

    // Trường THPT
    public function highSchoolIndex(Request $request)
    {
        return $this->specializedIndex($request, null, 'Ứng viên Trường THPT', 'admin.specialized.high-school.index', function ($query) {
            $query->whereNotNull('school')->where('school', '!=', '');
        }, 'high-school');
    }

    public function highSchoolCreate()
    {
        return $this->specializedCreate('Trường THPT', 'Thêm mới học sinh Trường THPT', 'admin.specialized.high-school.create', 'high-school');
    }

    public function highSchoolEdit(Worker $worker)
    {
        return $this->specializedEdit($worker, 'Trường THPT', 'Cập nhật học sinh Trường THPT', 'admin.specialized.edit', 'high-school');
    }

    public function highSchoolStore(Request $request) { return $this->specializedStore($request, 'Trường THPT', 'admin.high-school.index'); }
    public function highSchoolUpdate(Request $request, Worker $worker) { return $this->specializedUpdate($request, $worker, 'admin.high-school.index'); }
    public function highSchoolExport(Request $request) { return $this->specializedExport($request, null, 'Trường THPT'); }
    public function highSchoolImportJson(Request $request) { return $this->specializedImportJson($request, null); }

    // Ứng viên CTV
    public function ungVienCtvIndex(Request $request)
    {
        $this->authorize('view_ctv');

        $query = Worker::with(['department', 'jobPosting', 'recruiter', 'user', 'factory'])
            ->whereIn('demand', ['Ứng viên CTV', 'CTV']);

        $this->applyRoleScope($query);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status'))       $query->where('status', $request->status);
        if ($request->filled('evaluation'))   $query->where('evaluation', $request->evaluation);
        if ($request->filled('source'))       $query->where('source', $request->source);
        if ($request->filled('recruiter_id')) $query->where('recruiter_id', $request->recruiter_id);
        if ($request->filled('user_id'))      $query->where('user_id', $request->user_id);

        $this->applyDateFilters($query, $request);

        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder  = $request->get('sort_order', 'desc');
        $query->orderBy($sortColumn, $sortOrder);

        $perPage = $request->get('per_page', 30);
        $records = $query->paginate($perPage)->withQueryString();

        return view('admin.ctv.ung-vien', [
            'records'     => $records,
            'title'       => 'Quản lý Ứng viên CTV',
            'demand'      => 'Ứng viên CTV',
            'routePrefix' => 'admin.ung-vien-ctv',
            'recruiters'  => User::orderBy('name')->get(['id', 'name']),
            'users'       => User::orderBy('name')->get(['id', 'name']),
            'sortColumn'  => $sortColumn,
            'sortOrder'   => $sortOrder,
            'sources' => Worker::whereIn('demand', ['Ứng viên CTV', 'CTV'])
                ->whereNotNull('source')
                ->where('source', '!=', '')
                ->distinct()
                ->pluck('source'),
            'schools' => Worker::whereIn('demand', ['Ứng viên CTV', 'CTV'])
                ->whereNotNull('school')
                ->where('school', '!=', '')
                ->distinct()
                ->pluck('school'),
        ]);
    }

    public function bulkDestroyUngVienCtv(Request $request)
    {
        $query = Worker::whereIn('demand', ['Ứng viên CTV', 'CTV']);
        return $this->performBulkDelete($request, $query, 'delete_worker');
    }

    public function bulkDestroyAllApplicants(Request $request)
    {
        $query = Worker::where(function ($q) {
            $q->whereIn('demand', ['Du học', 'Xuất khẩu', 'Khóa học'])
              ->orWhere(function ($sub) {
                  $sub->whereNotNull('school')->where('school', '!=', '');
              });
        });
        return $this->performBulkDelete($request, $query, 'delete_worker');
    }

    public function bulkDestroyHighSchool(Request $request)
    {
        $query = Worker::whereNotNull('school')->where('school', '!=', '');
        return $this->performBulkDelete($request, $query, 'delete_worker');
    }

    public function bulkDestroyDuHoc(Request $request)
    {
        $query = Worker::where('demand', 'Du học');
        return $this->performBulkDelete($request, $query, 'delete_worker');
    }

    public function bulkDestroyXuatKhau(Request $request)
    {
        $query = Worker::where('demand', 'Xuất khẩu');
        return $this->performBulkDelete($request, $query, 'delete_worker');
    }

    public function bulkDestroyKhoaHoc(Request $request)
    {
        $query = Worker::where('demand', 'Khóa học');
        return $this->performBulkDelete($request, $query, 'delete_worker');
    }
    public function ungVienCtvCreate() { return $this->specializedCreate('Ứng viên CTV', 'Thêm mới Ứng viên CTV', 'admin.ctv.ung-vien-create', 'ctv'); }
    public function ungVienCtvStore(Request $request) { return $this->specializedStore($request, 'Ứng viên CTV', 'admin.ung-vien-ctv.index', 'ctv'); }
    public function ungVienCtvEdit(Worker $worker) { return $this->specializedEdit($worker, 'Ứng viên CTV', 'Chỉnh sửa Ứng viên CTV', 'admin.ctv.ung-vien-edit', 'ctv'); }
    public function ungVienCtvUpdate(Request $request, Worker $worker) { return $this->specializedUpdate($request, $worker, 'admin.ung-vien-ctv.index', 'ctv'); }
    public function ungVienCtvExport(Request $request) { return $this->specializedExport($request, ['Ứng viên CTV', 'CTV'], 'Ứng viên CTV', 'ctv'); }
    public function ungVienCtvImportJson(Request $request) { return $this->specializedImportJson($request, ['Ứng viên CTV', 'CTV'], 'ctv'); }

    public function ungVienCtvConvertToUser(Worker $worker, Request $request)
    {
        $this->authorize('create_ctv');

        $request->validate([
            'manager_id' => 'required|exists:users,id',
        ]);

        $exists = User::where('phone', $worker->phone)->orWhere('email', $worker->email)->first();
        if ($exists) {
            return back()->with('error', 'SĐT hoặc Email đã tồn tại trong hệ thống User.');
        }

        User::create([
            'name'           => $worker->name,
            'email'          => $worker->email,
            'phone'          => $worker->phone,
            'street_address' => $worker->address,
            'user_id'        => $request->manager_id,
            'role_id'        => 6, // ctv role
            'password'       => Hash::make($worker->phone), // Default password is phone number
            'is_active'      => 1,
        ]);

        $worker->update([
            'status' => 'Đã chuyển thành CTV',
            'note'   => $worker->note . "\n---\nĐã chuyển thành CTV vào ngày " . now()->format('d/m/Y H:i')
        ]);

        return back()->with('success', 'Đã chuyển ứng viên thành CTV thành công. Mật khẩu mặc định là số điện thoại.');
    }

    public function applicantUpdateField(Request $request, Worker $worker)
    {
        $this->authorize('update_worker');

        $validated = $request->validate([
            'field' => 'required|string|in:status,job_posting_id,evaluation,demand',
            'value' => 'nullable|string'
        ]);

        $field = $validated['field'];
        $value = $validated['value'];

        // Specific validation for job_posting_id
        if ($field === 'job_posting_id' && $value !== null) {
            if (!JobPosting::where('id', $value)->exists()) {
                return response()->json(['success' => false, 'message' => 'Chiến dịch không tồn tại.'], 422);
            }
        }

        // Specific validation for status "Đang làm"
        if ($field === 'status' && $value === 'Đang làm') {
            $missing = [];
            if (empty($worker->phone)) {
                $missing[] = 'Số điện thoại';
            }
            if (empty($worker->id_card)) {
                $missing[] = 'Số CCCD';
            }

            if (!empty($missing)) {
                $msg = 'Không thể chuyển sang trạng thái "Đang làm" vì thiếu thông tin: ' . implode(' và ', $missing) . '.';
                return response()->json([
                    'success' => false,
                    'message' => $msg
                ], 200);
            }
        }

        // Auto-generate password when status changes to 'Đang làm'
        $updateData = [$field => $value];
        if ($field === 'status' && $value === 'Đang làm') {
            \Log::info('Status changing to Đang làm', [
                'worker_id' => $worker->id,
                'phone' => $worker->phone,
                'current_password' => $worker->password,
                'has_phone' => !empty($worker->phone),
                'has_password' => !empty($worker->password),
            ]);
            if ($worker->phone) {
                $updateData['password'] = bcrypt($worker->phone);
                \Log::info('Password generated for worker', ['worker_id' => $worker->id]);
            }
        }

        \Log::info('Updating worker with data', ['worker_id' => $worker->id, 'updateData' => $updateData]);
        $worker->update($updateData);
        \Log::info('Worker updated successfully', ['worker_id' => $worker->id]);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thành công.',
            'data' => [
                'field' => $field,
                'value' => $value
            ]
        ]);
    }

    public function applicantBulkAssign(Request $request)
    {
        $this->authorize('update_worker');

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:workers,id',
            'recruiter_id' => 'required|exists:users,id',
        ]);

        $ids = $request->ids;
        $recruiterId = $request->recruiter_id;

        Worker::whereIn('id', $ids)->update(['recruiter_id' => $recruiterId]);

        return response()->json([
            'success' => true,
            'message' => 'Đã phân công ' . count($ids) . ' ứng viên thành công.'
        ]);
    }

    public function applicantBulkAssignDept(Request $request)
    {
        $this->authorize('update_worker');

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:workers,id',
            'department_id' => 'required',
        ]);

        $ids = $request->ids;
        $deptIdInput = $request->department_id;
        $deptIds = is_array($deptIdInput) ? $deptIdInput : [$deptIdInput];

        foreach (Worker::whereIn('id', $ids)->get() as $worker) {
            $worker->update(['department_id' => $deptIds]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã phân ' . count($ids) . ' ứng viên vào phòng ban thành công.'
        ]);
    }

    public function applicantBulkUpdateDemand(Request $request)
    {
        $this->authorize('update_worker');

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:workers,id',
            'demand' => 'required|string|max:255',
        ]);

        $ids = $request->ids;
        $demand = $request->demand;

        Worker::whereIn('id', $ids)->update(['demand' => $demand]);

        return response()->json([
            'success' => true,
            'message' => 'Đã cập nhật nhu cầu cho ' . count($ids) . ' ứng viên thành công.'
        ]);
    }

    public function applicantBulkAssignCampaign(Request $request)
    {
        $this->authorize('update_worker');

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:workers,id',
            'job_posting_id' => 'required|exists:job_postings,id',
        ]);

        $ids = $request->ids;
        $jobPostingId = $request->job_posting_id;

        Worker::whereIn('id', $ids)->update(['job_posting_id' => $jobPostingId]);

        return response()->json([
            'success' => true,
            'message' => 'Đã gán ' . count($ids) . ' ứng viên vào chiến dịch thành công.'
        ]);
    }

    private function checkDuplicateWorker($phone, $idCard)
    {
        if (!auth()->check()) {
            return null; // Skip if guest user (e.g. website submission)
        }

        $duplicate = null;
        $field = '';
        $value = '';
        $key = '';

        if (!empty($phone)) {
            $duplicate = Worker::with(['recruiter', 'user', 'inputDepartment'])->where('phone', $phone)->first();
            if ($duplicate) {
                $field = 'Số điện thoại';
                $value = $phone;
                $key = 'phone';
            }
        }

        if (!$duplicate && !empty($idCard)) {
            $duplicate = Worker::with(['recruiter', 'user', 'inputDepartment'])->where('id_card', $idCard)->first();
            if ($duplicate) {
                $field = 'Số CCCD';
                $value = $idCard;
                $key = 'id_card';
            }
        }

        if ($duplicate) {
            $recruiterName = $duplicate->recruiter ? $duplicate->recruiter->name : 'Chưa phân công';
            $creatorName = $duplicate->user ? $duplicate->user->name : 'Tự động';
            $deptName = $duplicate->inputDepartment ? $duplicate->inputDepartment->name : 'Không rõ';

            return [
                'field' => $key,
                'message' => "{$field} [{$value}] đã tồn tại trong hệ thống. Chi tiết bản ghi cũ: Nhân viên phụ trách: {$recruiterName} | Người nhập: {$creatorName} | Phòng ban: {$deptName}."
            ];
        }

        return null;
    }

    /**
     * API: Tìm kiếm lao động đang làm (dùng cho TomSelect trong phiếu thu/chi)
     */
    public function searchWorkers(Request $request)
    {
        $query = $request->get('q', '');

        $workers = \App\Models\Worker::where('status', 'Đang làm')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('phone', 'like', "%{$query}%")
                  ->orWhere('id_card', 'like', "%{$query}%");
            })
            ->limit(15)
            ->get(['id', 'name', 'phone', 'id_card', 'address']);

        return response()->json([
            'results' => $workers->map(function ($w) {
                return [
                    'id'      => $w->id,
                    'text'    => $w->name . ($w->id_card ? " ({$w->id_card})" : ''),
                    'name'    => $w->name,
                    'phone'   => $w->phone,
                    'id_card' => $w->id_card,
                    'address' => $w->address,
                ];
            })
        ]);
    }
}
