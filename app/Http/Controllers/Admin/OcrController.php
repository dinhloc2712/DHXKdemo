<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OcrController extends Controller
{
    /**
     * Quét mặt trước CCCD qua API FPT.AI
     */
    public function scanIDCard(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:10240', // Tối đa 10MB
        ]);

        $file = $request->file('image');
        $apiKey = config('services.fpt_ai.key');

        if (! $apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa cấu hình API Key của FPT.AI trong hệ thống.',
            ], 500);
        }

        try {
            $curl = curl_init();

            // Xây dựng curl_file
            $cFile = curl_file_create(
                $file->getRealPath(),
                $file->getMimeType(),
                $file->getClientOriginalName()
            );

            $data = ['image' => $cFile];

            curl_setopt_array($curl, [
                CURLOPT_URL => 'https://api.fpt.ai/vision/idr/vnm',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_RESOLVE => ['api.fpt.ai:443:109.237.67.62'],
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $data,
                CURLOPT_HTTPHEADER => [
                    'api-key: '.$apiKey,
                ],
            ]);

            $response = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            if ($err) {
                return response()->json([
                    'success' => false,
                    'message' => 'cURL Error #:'.$err,
                ], 500);
            }

            $result = json_decode($response, true);

            if (isset($result['errorCode']) && $result['errorCode'] === 0) {
                if (! empty($result['data'])) {
                    $cardData = $result['data'][0];

                    return response()->json([
                        'success' => true,
                        'data' => [
                            'id_card' => $cardData['id'] ?? '',
                            'name' => $cardData['name'] ?? '',
                            'dob' => $cardData['dob'] ?? '',
                            'gender' => mb_strtolower($cardData['sex'] ?? '', 'UTF-8'),
                            'address' => $cardData['address'] ?? ($cardData['home'] ?? ''),
                        ],
                    ]);
                }
            }

            return response()->json([
                'success' => false,
                'message' => $result['errorMessage'] ?? 'Không thể nhận diện được thông tin từ ảnh.',
                'raw' => $result,
            ], 400);

        } catch (\Exception $e) {
            Log::error('FPT AI OCR Error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Lỗi kết nối đến máy chủ AI: '.$e->getMessage(),
            ], 500);
        }
    }
}
