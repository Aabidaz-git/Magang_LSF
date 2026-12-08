<?php

namespace App\Services;

use App\Models\Video;
use Illuminate\Support\Facades\Http;

class EsiasSyncService
{
    /**
     * Ambil status dan data sinkronisasi e-SIAS (https://sensor.kemenbud.go.id/info/).
     * Jika API resmi e-SIAS belum dikonfigurasi pada .env, sistem melaporkan status
     * secara transparan dan menggunakan data real-time database lokal.
     *
     * @return array<string, mixed>
     */
    public function fetchSyncStatus(): array
    {
        $apiUrl = (string) config('services.esias.api_url', '');
        $apiToken = (string) config('services.esias.api_token', '');
        $portalUrl = 'https://sensor.kemenbud.go.id/info/';

        $localTotal = Video::count();
        $localCompleted = Video::where('submission_status', 'completed')->count();

        if ($apiUrl !== '' && $apiToken !== '') {
            try {
                $response = Http::timeout(6)
                    ->acceptJson()
                    ->withToken($apiToken)
                    ->get($apiUrl);

                if ($response->successful()) {
                    $payload = $response->json();

                    return [
                        'mode' => 'esias_live',
                        'connected' => true,
                        'portal_url' => $portalUrl,
                        'endpoint' => $apiUrl,
                        'status_label' => 'Terhubung Real-Time ke API e-SIAS',
                        'message' => 'Data laporan berhasil disinkronkan langsung dari endpoint resmi e-SIAS LSF RI.',
                        'checked_at' => now()->format('d M Y, H:i:s') . ' WIB',
                        'remote_summary' => is_array($payload) ? $payload : [],
                        'local_total' => $localTotal,
                        'local_completed' => $localCompleted,
                    ];
                }

                return [
                    'mode' => 'local_realtime',
                    'connected' => false,
                    'portal_url' => $portalUrl,
                    'endpoint' => $apiUrl,
                    'status_label' => 'Endpoint e-SIAS Merespons HTTP ' . $response->status(),
                    'message' => 'Gagal mengambil data dari endpoint e-SIAS (HTTP ' . $response->status() . '). Menampilkan data real-time dari database lokal.',
                    'checked_at' => now()->format('d M Y, H:i:s') . ' WIB',
                    'remote_summary' => null,
                    'local_total' => $localTotal,
                    'local_completed' => $localCompleted,
                ];
            } catch (\Throwable $e) {
                return [
                    'mode' => 'local_realtime',
                    'connected' => false,
                    'portal_url' => $portalUrl,
                    'endpoint' => $apiUrl,
                    'status_label' => 'Koneksi e-SIAS Tidak Terjangkau',
                    'message' => 'Tidak dapat menjangkau server API e-SIAS saat ini. Menampilkan data real-time dari database lokal.',
                    'checked_at' => now()->format('d M Y, H:i:s') . ' WIB',
                    'remote_summary' => null,
                    'local_total' => $localTotal,
                    'local_completed' => $localCompleted,
                ];
            }
        }

        return [
            'mode' => 'local_realtime',
            'connected' => false,
            'portal_url' => $portalUrl,
            'endpoint' => null,
            'status_label' => 'Database Lokal Real-Time (Menunggu Kredensial API e-SIAS)',
            'message' => 'Portal e-SIAS LSF RI (sensor.kemenbud.go.id) tidak menyediakan API publik terbuka tanpa otorisasi resmi (esias@kemenbud.go.id). Seluruh metrik laporan saat ini dihitung 100% real-time dari database CMS LSF.',
            'checked_at' => now()->format('d M Y, H:i:s') . ' WIB',
            'remote_summary' => null,
            'local_total' => $localTotal,
            'local_completed' => $localCompleted,
        ];
    }
}
