<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Worker;
use App\Models\LaborAttendance;
use App\Models\JobPostingNotificationConfig;
use App\Models\User;
use App\Notifications\LaborThresholdReachedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;

class CheckLaborAttendanceThresholds extends Command
{
    protected $signature = 'app:check-labor-attendance-thresholds';
    protected $description = 'Kiểm tra mốc công lao động và gửi thông báo tới các phòng ban liên quan';

    public function handle()
    {
        $this->info('Bắt đầu kiểm tra mốc công lao động...');

        // Lấy tất cả lao động đang làm có gắn với tin tuyển dụng
        $workers = Worker::where('status', 'Đang làm')
            ->whereNotNull('job_posting_id')
            ->get();

        $this->info('Số lượng lao động cần quét: ' . $workers->count());

        foreach ($workers as $worker) {
            $result = self::checkWorkerThresholds($worker->id);
            if ($result) {
                $this->info("Gửi thông báo cho Lao động {$worker->name} (ID {$worker->id}) thành công.");
            }
        }

        $this->info('Hoàn thành kiểm tra mốc công.');
    }

    /**
     * Kiểm tra mốc công và kích hoạt gửi thông báo cho một lao động cụ thể.
     */
    public static function checkWorkerThresholds($workerId)
    {
        $worker = Worker::where('status', 'Đang làm')
            ->whereNotNull('job_posting_id')
            ->find($workerId);

        if (!$worker) {
            return false;
        }

        $accumulatedCong = self::getWorkerAccumulatedCong($worker->id);

        // Lấy tất cả cấu hình thông báo của Job Posting này
        $configs = JobPostingNotificationConfig::with('departments')
            ->where('job_posting_id', $worker->job_posting_id)
            ->get();

        $triggered = false;

        foreach ($configs as $config) {
            // Nếu số công đạt hoặc vượt mốc
            if ($accumulatedCong >= $config->required_days) {
                // Kiểm tra xem đã gửi chưa
                $alreadySent = DB::table('worker_attendance_notifications')
                    ->where('worker_id', $worker->id)
                    ->where('config_id', $config->id)
                    ->exists();

                if (!$alreadySent) {
                    // Lấy danh sách ID phòng ban nhận tin
                    $departmentIds = $config->departments->pluck('id')->toArray();

                    if (!empty($departmentIds)) {
                        // Lấy tất cả user thuộc các phòng ban này
                        $recipients = User::whereIn('department_id', $departmentIds)->get();

                        if ($recipients->isNotEmpty()) {
                            // Thay thế placeholders trong nội dung tin nhắn
                            $message = str_replace(
                                ['{worker_name}', '{worker_id}', '{required_days}', '{actual_days}', '{job_title}'],
                                [
                                    $worker->name,
                                    $worker->id,
                                    $config->required_days,
                                    number_format($accumulatedCong, 2),
                                    $worker->jobPosting->name ?? 'N/A'
                                ],
                                $config->content
                            );

                            $detailLink = route('admin.work-shifts-labor.index', ['worker_id' => $worker->id, 'tab' => 'attendance']);
                            $buttonHtml = '<div class="mt-3">'
                                . '<a href="' . $detailLink . '" class="btn btn-sm btn-primary rounded-pill px-3 py-1-5 fw-bold" style="text-decoration: none; display: inline-block; background-color: #4e73df; color: #fff; padding: 6px 16px; border-radius: 50px;">'
                                . '<i class="fas fa-calendar-check me-1"></i> Xem chi tiết bảng công'
                                . '</a>'
                                . '</div>';
                            $message .= $buttonHtml;

                            // Gửi thông báo qua bảng news
                            $recipientUserIds = $recipients->pluck('id')->map(fn($uid) => (string)$uid)->toArray();
                            \App\Models\News::create([
                                'title' => 'Thông báo mốc công lao động',
                                'content' => $message,
                                'attachment' => [$detailLink],
                                'recipient_type' => 'user',
                                'recipient_ids' => $recipientUserIds,
                                'created_by' => 1, // Hệ thống / Admin
                                'is_pinned' => false,
                            ]);

                            $triggered = true;
                        }
                    }

                    // Ghi lại lịch sử gửi thông báo
                    DB::table('worker_attendance_notifications')->insert([
                        'worker_id' => $worker->id,
                        'config_id' => $config->id,
                        'sent_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        return $triggered;
    }

    /**
     * Tính toán tổng số công tích lũy thực tế của một lao động.
     */
    public static function getWorkerAccumulatedCong($workerId)
    {
        $attendances = LaborAttendance::where('worker_id', $workerId)
            ->where('status', '!=', 'absent')
            ->whereNotNull('check_in')
            ->whereNotNull('check_out')
            ->get();

        $totalCappedHours = 0;
        foreach ($attendances as $att) {
            $hours = abs($att->check_out->diffInMinutes($att->check_in) / 60);
            $totalCappedHours += min(8, $hours);
        }

        return $totalCappedHours / 8;
    }
}
