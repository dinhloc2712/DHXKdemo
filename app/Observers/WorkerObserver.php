<?php

namespace App\Observers;

use App\Models\Worker;
use App\Models\User;
use App\Models\News;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class WorkerObserver
{
    /**
     * Handle the Worker "created" event.
     */
    public function created(Worker $worker): void
    {
        if ($worker->department_id) {
            $this->notifyHeads($worker, 'mới');
        }

        if ($worker->recruiter_id) {
            $this->notifyRecruiter($worker, 'mới');
        }
    }

    /**
     * Handle the Worker "updated" event.
     */
    public function updated(Worker $worker): void
    {
        if ($worker->wasChanged('department_id')) {
            if ($worker->department_id) {
                $this->notifyHeads($worker, 'chuyển đến');
            }
        }

        if ($worker->wasChanged('recruiter_id')) {
            if ($worker->recruiter_id) {
                $this->notifyRecruiter($worker, 'được gán cho bạn');
            }
        }
    }

    /**
     * Notify department heads about the worker event.
     */
    private function notifyHeads(Worker $worker, string $type): void
    {
        $heads = User::where('department_id', $worker->department_id)
            ->whereHas('role', function($q) {
                $q->whereIn('display_name', ['Trưởng phòng', 'Trưởng Phòng', 'trưởng phòng']);
            })
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->toArray();

        if (empty($heads)) {
            return;
        }

        $routeName = $this->resolveRouteName($worker);
        $url = Route::has($routeName) ? route($routeName, $worker->id) : '#';
        
        $title = "Thông báo ứng viên " . $type;
        $content = "Có ứng viên {$type}: **{$worker->name}** thuộc phòng ban của bạn.";

        News::create([
            'title' => $title,
            'content' => $content,
            'recipient_type' => 'user',
            'recipient_ids' => $heads,
            'attachment' => [$url], // Lưu URL vào attachment kiểu mảng
            'created_by' => Auth::id() ?? 1,
        ]);
    }

    /**
     * Notify the assigned recruiter about the worker event.
     */
    private function notifyRecruiter(Worker $worker, string $type): void
    {
        $routeName = $this->resolveRouteName($worker);
        $url = Route::has($routeName) ? route($routeName, $worker->id) : '#';

        $title = "Thông báo ứng viên " . $type;
        $content = "Bạn có ứng viên {$type}: **{$worker->name}**.";

        News::create([
            'title' => $title,
            'content' => $content,
            'recipient_type' => 'user',
            'recipient_ids' => [(string) $worker->recruiter_id],
            'attachment' => [$url],
            'created_by' => Auth::id() ?? 1,
        ]);
    }

    /**
     * Resolve the route name for editing the worker based on demand.
     */
    private function resolveRouteName(Worker $worker): string
    {
        if ($worker->demand === 'Việc làm trong nước') {
            $routeName = 'admin.applicants.edit';
        } elseif (in_array($worker->demand, ['Ứng viên CTV', 'CTV'])) {
            $routeName = 'admin.ung-vien-ctv.edit';
        } else {
            $slug = Str::slug($worker->demand);
            $routeName = "admin.{$slug}.edit";
        }

        if (Route::has($routeName)) {
            return $routeName;
        }

        if (Route::has('admin.workers.edit')) {
            return 'admin.workers.edit';
        }

        return 'admin.applicants.index';
    }
}
