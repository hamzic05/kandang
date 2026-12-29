<?php

namespace App\Http\Controllers\Admin\Lamp;

use App\Http\Controllers\Controller;
use App\Models\LampControl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LampController extends Controller
{

    private function espUrl(string $path): string
    {
        return rtrim(env('ESP_URL'), '/') . $path;
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $config = LampControl::firstOrCreate(
            ['id' => 1],
            [
                'mode' => 'manual',
                'zone' => 'in',
                'lamp' => 'a',
            ]
        );

        $lamps = [
            'in' => [
                'title' => 'Dalam',
                'lamps' => [
                    'a' => ['label' => 'Lampu A'],
                    'b' => ['label' => 'Lampu B'],
                    'c' => ['label' => 'Lampu C'],
                ],
            ],
            'out' => [
                'title' => 'Luar',
                'lamps' => [
                    'a' => ['label' => 'Lampu A'],
                ],
            ],
        ];

        return view('admin.lamp.lamp', compact('config', 'lamps'));
    }

    public function status(): JsonResponse
    {
        try {
            $response = Http::timeout(5)->get($this->espUrl('/status'));

            if ($response->failed()) {
                return response()->json([
                    'succes' => false,
                    'message' => 'Gagal mengambil status ESP32'
                ], 502);
            }

            return response()->json($response->json());
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'ESP32 tidak terjangkau'
            ], 503);
        }
    }

    public function toggle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'state' => ['required', 'in:on,off']
        ]);

        try {
            $response = Http::timeout(5)->get($this->espUrl('/lamp'), [
                'state' => $validated['state'],
            ]);

            if ($response->failed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Perintah lampu gagal dijalankan'
                ], 502);
            }

            return response()->json($response->json());
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim perintah ke ESP32',
            ], 503);
        }
    }


    public function updateConfig(Request $request): JsonResponse
    {
        $config = LampControl::firstOrCreate(
            ['id' => 1],
            [
                'mode' => 'manual',
                'zone' => 'in',
                'lamp' => 'a',
            ]
        );

        $validated = $request->validate([
            'mode' => ['sometimes', 'required', 'in:manual,auto'],
            'zone' => ['sometimes', 'required', 'in:in,out'],
            'lamp' => ['sometimes', 'required', 'in:a,b,c'],
        ]);

        // Gabungkan konfigurasi lama dengan perubahan baru
        $finalZone = $validated['zone'] ?? $config->zone;
        $finalLamp = $validated['lamp'] ?? $config->lamp;

        // Validasi kombinasi zona dan lampu
        if ($finalZone === 'out' && $finalLamp !== 'a') {
            return response()->json([
                'success' => false,
                'message' => 'Zona luar hanya memiliki lampu A',
            ], 422);
        }

        $config->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Konfigurasi berhasil disimpan',
            'data' => $config->fresh(),
        ]);
    }
}
