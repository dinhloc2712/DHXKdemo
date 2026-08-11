<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorldfonePbxManager;
use App\Services\WorldfoneService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WorldfoneController extends Controller
{
    protected WorldfoneService $worldfone;

    public function __construct(WorldfoneService $worldfone)
    {
        $this->worldfone = $worldfone;
    }

    /**
     * Trang lịch sử cuộc gọi – lấy CDR trực tiếp từ API Worldfone
     */
    public function callHistory(Request $request)
    {
        $this->authorize('view_worker');

        $calls      = [];
        $error      = null;
        $totalItems = 0;
        $totalPages = 1;
        $currentPage = (int) $request->get('page', 1);
        $pageSize    = (int) $request->get('pageSize', 50);

        $startdate = $request->get('startdate', now()->startOfMonth()->format('Y-m-d'));
        $enddate   = $request->get('enddate', now()->endOfMonth()->format('Y-m-d'));
        $dst       = preg_replace('/\D/', '', $request->get('dst', ''));

        try {
            $result = $this->worldfone->getCdrs($startdate, $enddate, $pageSize, $currentPage, $dst ?: null);

            if (isset($result['error'])) {
                $error = 'Worldfone API lỗi: '.($result['message'] ?? $result['error']);
            } else {
                $calls = $result['data'] ?? [];
                if (!is_array($calls)) {
                    $calls = [];
                }
                // Sort theo calldate descending (mới nhất trước)
                usort($calls, fn($a, $b) => strcmp($b['calldate'] ?? '', $a['calldate'] ?? ''));
                $totalItems = $result['total']      ?? count($calls);
                $totalPages = $result['max_page']   ?? (int) ceil($totalItems / max($pageSize, 1));
                $pageSize   = $result['page_size']  ?? $pageSize;
            }
        } catch (\Exception $e) {
            $error = 'Có lỗi xảy ra: '.$e->getMessage();
            Log::error('Worldfone callHistory Exception: '.$e->getMessage());
        }

        return view('admin.worldfone.call_history', compact(
            'calls', 'error', 'totalItems', 'totalPages',
            'currentPage', 'pageSize', 'startdate', 'enddate'
        ));
    }

    /**
     * AJAX: lấy lịch sử cuộc gọi theo số điện thoại (cho telesale panel)
     * GET admin/worldfone/calls-for-phone?phone=0xxxxxxxxx&days=60
     */
    public function callsForPhone(Request $request)
    {
        $this->authorize('view_worker');

        $phone = preg_replace('/\D/', '', $request->get('phone', ''));
        if (!$phone) {
            return response()->json(['calls' => [], 'error' => 'Thiếu số điện thoại']);
        }

        $days      = max(1, min((int) $request->get('days', 60), 180));
        $startDate = now()->subDays($days);
        $endDate   = now();

        try {
            $allCalls     = [];
            $totalScanned = 0;

            Log::info("Worldfone callsForPhone: phone={$phone}, days={$days}");

            $current = clone $startDate;
            while ($current <= $endDate) {
                $monthStart = $current->copy()->startOfMonth()->format('Y-m-d');
                $monthEnd   = $current->copy()->endOfMonth()->format('Y-m-d');

                Log::info("Worldfone fetching month: {$monthStart} to {$monthEnd} with dst={$phone}");

                for ($page = 1; $page <= 20; $page++) {
                    $result = $this->worldfone->getCdrs($monthStart, $monthEnd, 50, $page, $phone);

                    if (isset($result['error'])) {
                        Log::warning("Worldfone error page {$page}: " . json_encode($result));
                        break;
                    }

                    $data = $result['data'] ?? [];
                    if (empty($data)) {
                        break;
                    }

                    $totalScanned += count($data);
                    $allCalls = array_merge($allCalls, $data);

                    $maxPage = $result['max_page'] ?? $page;
                    if ($page >= $maxPage) {
                        break;
                    }
                }

                $current->addMonth()->startOfMonth();
            }

            usort($allCalls, fn($a, $b) => strcmp($b['calldate'] ?? '', $a['calldate'] ?? ''));

            return response()->json([
                'calls'        => array_slice($allCalls, 0, 30),
                'scanned'      => $totalScanned,
                'pages_fetched'=> $page,
                'max_page'     => $maxPage,
            ]);
        } catch (\Exception $e) {
            Log::error('Worldfone callsForPhone: '.$e->getMessage());
            return response()->json(['calls' => [], 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Proxy URL ghi âm – trả về redirect đến Worldfone playback URL
     */
    public function playback(Request $request)
    {
        $calluuid = $request->get('calluuid', '');
        if (!$calluuid) {
            abort(400, 'Missing calluuid');
        }

        $url = $this->worldfone->getPlaybackUrl($calluuid);
        return redirect($url);
    }

    /**
     * Webhook – PBX gửi telephony events về đây (không cần auth)
     * URL ví dụ: POST|GET /worldfone/webhook
     */
    public function webhook(Request $request)
    {
        $secret = $request->get('secret', '');

        if (!$this->worldfone->verifySecret($secret)) {
            Log::warning('Worldfone webhook: invalid secret from '.$request->ip());
            return response('Unauthorized', 401);
        }

        $callstatus = strtoupper($request->get('callstatus', ''));
        $calluuid   = $request->get('calluuid', '');

        Log::info("Worldfone webhook [{$callstatus}] uuid={$calluuid}");

        switch ($callstatus) {
            case 'START':
                $this->handleStart($request);
                break;
            case 'DIALING':
                $this->handleDialing($request);
                break;
            case 'DIALANSWER':
                $this->handleDialAnswer($request);
                break;
            case 'HANGUP':
                $this->handleHangup($request);
                break;
            case 'CDR':
                $this->handleCdr($request);
                break;
            case 'TRIM':
                $this->handleTrim($request);
                break;
            case 'SYNCCURCALLS':
                $this->handleSyncCurCalls($request);
                break;
        }

        return response('OK', 200);
    }

    private function handleStart(Request $request): void
    {
        WorldfonePbxManager::updateOrCreate(
            ['calluuid' => $request->get('calluuid')],
            [
                'callstatus'  => 'Start',
                'workstatus'  => 'New',
                'direction'   => $request->get('direction'),
                'starttime'   => $this->parseDateTime($request->get('starttime')),
            ]
        );
    }

    private function handleDialing(Request $request): void
    {
        WorldfonePbxManager::updateOrCreate(
            ['calluuid' => $request->get('calluuid')],
            [
                'callstatus' => 'Dialing',
                'workstatus' => 'Ring',
                'direction'  => $request->get('direction'),
                'calltype'   => $request->get('calltype'),
                'starttime'  => $request->get('starttime')
                    ? $this->parseDateTime($request->get('starttime'))
                    : null,
            ]
        );
    }

    private function handleDialAnswer(Request $request): void
    {
        WorldfonePbxManager::where('calluuid', $request->get('calluuid'))
            ->update([
                'callstatus' => 'DialAnswer',
                'workstatus' => 'On-Call',
                'answertime' => now(),
            ]);
    }

    private function handleHangup(Request $request): void
    {
        WorldfonePbxManager::where('calluuid', $request->get('calluuid'))
            ->update([
                'callstatus' => 'HangUp',
                'workstatus' => 'Completed',
                'causetxt'   => $request->get('causetxt'),
            ]);
    }

    private function handleCdr(Request $request): void
    {
        WorldfonePbxManager::where('calluuid', $request->get('calluuid'))
            ->update([
                'starttime'     => $this->parseDateTime($request->get('starttime')),
                'answertime'    => $this->parseDateTime($request->get('answertime')),
                'endtime'       => $this->parseDateTime($request->get('endtime')),
                'billduration'  => $request->get('billduration'),
                'totalduration' => $request->get('totalduration'),
                'disposition'   => $request->get('disposition'),
                'workstatus'    => 'Completed',
            ]);
    }

    private function handleTrim(Request $request): void
    {
        WorldfonePbxManager::where('calluuid', $request->get('calluuid'))->delete();
    }

    private function handleSyncCurCalls(Request $request): void
    {
        $activeUuids = array_filter(explode(';', $request->get('calluuids', '')));

        if (empty($activeUuids)) {
            return;
        }

        WorldfonePbxManager::whereNotIn('calluuid', $activeUuids)
            ->whereIn('workstatus', ['New', 'Ring', 'On-Call'])
            ->update(['workstatus' => 'Completed', 'callstatus' => 'HangUp']);
    }

    /**
     * Parse datetime từ format Worldfone: YYYYMMDDThhmmss hoặc YYYYMMDDThhmmssZ
     */
    private function parseDateTime(?string $value): ?\Carbon\Carbon
    {
        if (!$value) {
            return null;
        }
        try {
            $clean = rtrim($value, 'Z');
            return \Carbon\Carbon::createFromFormat('YmdTHis', $clean);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * AJAX: Gọi điện qua Worldfone
     * POST admin/worldfone/make-call
     */
    public function makeCall(Request $request)
    {
        $this->authorize('view_worker');

        $destNum = preg_replace('/\D/', '', $request->get('destnum', ''));
        if (!$destNum) {
            return response()->json(['error' => 'Thiếu số điện thoại người nhận']);
        }

        $callerNum = auth()->user()->extension;
        if (!$callerNum) {
            return response()->json(['error' => 'Bạn chưa được gán extension (số máy lẻ). Vui lòng liên hệ quản trị viên.']);
        }

        $result = $this->worldfone->makeCall($callerNum, $destNum);

        if (isset($result['error'])) {
            return response()->json(['error' => $result['message'] ?? 'Lỗi gọi điện']);
        }

        return response()->json(['success' => true, 'response' => $result['response'] ?? 'OK']);
    }
}
