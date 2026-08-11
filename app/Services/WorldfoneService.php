<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WorldfoneService
{
    protected string $baseUrl;
    protected string $secret;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.worldfone.base_url', 'https://apps.worldfone.vn/externalcrm'), '/');
        $this->secret  = config('services.worldfone.secret', '');
    }

    public function verifySecret(string $incoming): bool
    {
        return hash_equals($this->secret, $incoming);
    }

    /**
     * Lấy CDR theo khoảng thời gian
     * GET <base>/getcdrs.php?secret={}&startdate={Y-m-d}&enddate={Y-m-d}&pageSize={}&page={}
     * Có thể thêm dst hoặc src để filter theo số điện thoại
     */
    public function getCdrs(string $startdate, string $enddate, int $pageSize = 50, int $page = 1, ?string $dst = null, ?string $src = null): array
    {
        try {
            $params = [
                'secret'    => $this->secret,
                'startdate' => $startdate,
                'enddate'   => $enddate,
                'pageSize'  => $pageSize,
                'page'      => $page,
            ];
            if ($dst) $params['dst'] = $dst;
            if ($src) $params['src'] = $src;

            $response = Http::withoutVerifying()->timeout(60)->get("{$this->baseUrl}/getcdrs.php", $params);

            if ($response->successful()) {
                return $response->json() ?? [];
            }

            Log::error('Worldfone getCdrs failed: '.$response->body());
            return ['error' => $response->status(), 'message' => $response->body()];
        } catch (\Exception $e) {
            Log::error('Worldfone getCdrs exception: '.$e->getMessage());
            return ['error' => 500, 'message' => $e->getMessage()];
        }
    }

    /**
     * Lấy CDR của 1 cuộc gọi theo calluuid
     * GET <base>/getcdr2.php?calluuid={}&secrect={}&version=4
     */
    public function getCdr(string $calluuid): array
    {
        try {
            $response = Http::withoutVerifying()->get("{$this->baseUrl}/getcdr2.php", [
                'calluuid' => $calluuid,
                'secrect'  => $this->secret,
                'version'  => 4,
            ]);

            if ($response->successful()) {
                return $response->json() ?? [];
            }

            Log::error("Worldfone getCdr({$calluuid}) failed: ".$response->body());
            return ['status' => $response->status(), 'error' => [$response->body()]];
        } catch (\Exception $e) {
            Log::error('Worldfone getCdr exception: '.$e->getMessage());
            return ['status' => 500, 'error' => [$e->getMessage()]];
        }
    }

    /**
     * Lấy URL file ghi âm
     * GET <base>/playback2.php?calluuid={}&secrect={}&version=3
     */
    public function getPlaybackUrl(string $calluuid): string
    {
        return "{$this->baseUrl}/playback2.php?calluuid={$calluuid}&secrect={$this->secret}&version=3";
    }

    /**
     * Click-to-call
     * GET <base>/makecall2.php?callernum={}&destnum={}&secrect={}&version=3
     */
    public function makeCall(string $callernum, string $destnum): array
    {
        try {
            $response = Http::withoutVerifying()->get("{$this->baseUrl}/makecall2.php", [
                'callernum' => $callernum,
                'destnum'   => $destnum,
                'secrect'   => $this->secret,
                'version'   => 3,
            ]);

            $body = $response->body();
            // API trả về plain text "200" khi thành công
            if ($response->successful() && $body === '200') {
                return ['success' => true, 'response' => $body];
            }

            Log::error('Worldfone makeCall failed: '.$body);
            return ['error' => $response->status(), 'message' => $body];
        } catch (\Exception $e) {
            Log::error('Worldfone makeCall exception: '.$e->getMessage());
            return ['error' => 500, 'message' => $e->getMessage()];
        }
    }

    /**
     * Hangup cuộc gọi
     */
    public function hangupCall(string $calluuid): array
    {
        try {
            $response = Http::withoutVerifying()->get("{$this->baseUrl}/hangupcall2.php", [
                'calluuid' => $calluuid,
                'secrect'  => $this->secret,
                'version'  => 4,
            ]);

            return $response->json() ?? ['status' => $response->status()];
        } catch (\Exception $e) {
            Log::error('Worldfone hangupCall exception: '.$e->getMessage());
            return ['status' => 500, 'error' => [$e->getMessage()]];
        }
    }
}
