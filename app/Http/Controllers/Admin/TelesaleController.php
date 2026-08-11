<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Worker;
use App\Traits\BulkActions;
use App\Models\WorkerInteraction;
use App\Models\JobPosting;
use App\Models\Factory;
use Illuminate\Http\Request;

class TelesaleController extends Controller
{
    use BulkActions;

    public function index(Request $request)
    {
        $this->authorize('view_worker');

        $tab  = $request->get('tab', 'workspace');
        $view = $request->get('view', 'supervisor'); // supervisor | staff
        $filter = $request->get('domestic', ''); // '' | domestic | international
        $type   = $request->get('type', '');     // '' | Du học | Xuất khẩu | Khóa học

        $query = Worker::with(['jobPosting', 'recruiter', 'latestInteraction'])
            ->when($filter === 'domestic', fn($q) => $q->whereHas('jobPosting', fn($j) => $j->where('is_domestic', true)))
            ->when($filter === 'international', fn($q) => $q->whereHas('jobPosting', fn($j) => $j->where('is_domestic', false)))
            ->when($type, fn($q) => $q->where('demand', $type));

        // Staff tab: chỉ show lead được giao cho mình
        if ($tab === 'pool') {
            $query->whereNull('recruiter_id');
        } elseif ($view === 'staff') {
            $query->where('recruiter_id', auth()->id());
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        $workers = $query->orderBy('id', 'desc')->paginate(50, ['*'], 'page')->appends($request->all());

        // Selected worker
        $selectedId = $request->get('worker_id');
        $selected = $selectedId
            ? Worker::with(['jobPosting', 'recruiter', 'interactions.user'])->find($selectedId)
            : null;

        $jobPostings = JobPosting::orderBy('name')->get(['id', 'name', 'is_domestic']);
        $factories = Factory::orderBy('name')->get(['id', 'name']);

        return view('admin.telesale.index', compact('workers', 'selected', 'tab', 'view', 'filter', 'jobPostings', 'factories'));
    }

    public function saveInteraction(Request $request, Worker $worker)
    {
        $this->authorize('update_worker');
        $validated = $request->validate([
            'call_status'      => 'required|string|max:100',
            'note'             => 'nullable|string',
            'scheduled_at'     => 'nullable|date',
            'evaluation'       => 'nullable|string',
            'factory_id'       => 'nullable|exists:factories,id',
            'charge_time'      => 'nullable|string',
            'call_description' => 'nullable|string',
        ]);

        $validated['worker_id'] = $worker->id;
        $validated['user_id']   = auth()->id();

        WorkerInteraction::create($validated);

        // Update worker status and extra fields
        $updateData = [];
        if ($request->filled('evaluation'))       $updateData['evaluation'] = $request->evaluation;
        if ($request->filled('factory_id'))      $updateData['factory_id'] = $request->factory_id;
        if ($request->filled('charge_time'))      $updateData['charge_time'] = $request->charge_time;
        if ($request->filled('call_description')) $updateData['call_description'] = $request->call_description;
        
        $statusMap = [
            'Đã gọi'          => 'Đang chờ xử lý',
            'Quan tâm'        => 'Đang chờ xử lý',
            'K.Nhu Cầu'       => 'Từ chối',
            'Hẹn PV'          => 'Đang chờ xử lý',
            'Đã PV'           => 'Đang làm',
            'Đang cần nhắc'   => 'Đang chờ xử lý',
        ];

        if (isset($statusMap[$validated['call_status']])) {
            $updateData['status'] = $statusMap[$validated['call_status']];
        }

        if (!empty($updateData)) {
            $worker->update($updateData);
        }

        return back()->with('success', 'Đã lưu tương tác thành công.');
    }

    public function assignRecruiter(Request $request, Worker $worker)
    {
        $this->authorize('update_worker');

        $request->validate(['recruiter_id' => 'nullable|exists:users,id']);
        $worker->update(['recruiter_id' => $request->recruiter_id]);

        return back()->with('success', 'Đã phân bổ nhân viên.');
    }

    public function bulkDestroy(Request $request)
    {
        return $this->performBulkDelete($request, $this->buildFilterQuery($request), 'delete_worker');
    }

    private function buildFilterQuery(Request $request)
    {
        $tab  = $request->get('tab', 'workspace');
        $view = $request->get('view', 'supervisor');
        $filter = $request->get('domestic', '');
        $type   = $request->get('type', '');

        $query = Worker::query()
            ->when($filter === 'domestic', fn($q) => $q->whereHas('jobPosting', fn($j) => $j->where('is_domestic', true)))
            ->when($filter === 'international', fn($q) => $q->whereHas('jobPosting', fn($j) => $j->where('is_domestic', false)))
            ->when($type, fn($q) => $q->where('demand', $type));

        if ($tab === 'pool') {
            $query->whereNull('recruiter_id');
        } elseif ($view === 'staff') {
            $query->where('recruiter_id', auth()->id());
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        return $query;
    }
}
