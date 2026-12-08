<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Video;
use App\Services\AiCensorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class LsfFase6Test extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $verifikator;

    private User $pengunjung;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@lsf.go.id',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->verifikator = User::factory()->create([
            'email' => 'verifikator@lsf.go.id',
            'role' => 'tenaga_sensor',
            'is_active' => true,
        ]);

        $this->pengunjung = User::factory()->create([
            'email' => 'pengunjung@example.com',
            'role' => 'pengunjung',
            'organization' => 'PT. Film Nusantara',
            'is_active' => true,
        ]);
    }

    public function test_unauthenticated_users_cannot_access_dashboard_or_export_endpoints(): void
    {
        // TC-AUTH-11
        $this->get('/home')->assertRedirect('/login');
        $this->get('/klasifikasi')->assertRedirect('/login');
        $this->get('/riwayat')->assertRedirect('/login');
        $this->get('/laporan')->assertRedirect('/login');
        $this->get('/perbandingan-ai')->assertRedirect('/login');

        // TC-AUTH-13
        $this->get('/riwayat/export/master-json')->assertRedirect('/login');
        $this->get('/riwayat/export/batch-csv')->assertRedirect('/login');
        $this->getJson('/api/reports/master-json')->assertStatus(401);
        $this->getJson('/api/reports/batch-csv')->assertStatus(401);
        $this->postJson('/api/upload/chunk')->assertStatus(401);
    }

    public function test_pengunjung_cannot_access_staff_routes_or_api_reports(): void
    {
        $this->actingAs($this->pengunjung);

        $this->get('/home')->assertRedirect('/pengunjung');
        $this->get('/klasifikasi')->assertRedirect('/pengunjung');
        $this->getJson('/api/reports/master-json')->assertRedirect('/pengunjung');
    }

    public function test_non_video_and_executable_uploads_are_rejected(): void
    {
        $this->actingAs($this->verifikator);

        // TC-KLS-07: .exe extension ditolak
        $exeFile = UploadedFile::fake()->create('virus.exe', 100);
        $this->postJson('/api/upload/chunk', [
            'chunk_index' => 0,
            'total_chunks' => 1,
            'file_name' => 'virus.exe',
            'file_id' => 'test_exe_01',
            'total_size' => Video::MIN_UPLOAD_BYTES,
            'chunk_data' => $exeFile,
        ])->assertStatus(422);

        // .exe yang di-rename jadi .mp4 (magic bytes MZ) tetap ditolak
        $disguisedExe = UploadedFile::fake()->createWithContent('fake.mp4', "MZ\x90\x00\x03\x00\x00\x00fake-pe-binary");
        $this->postJson('/api/upload/chunk', [
            'chunk_index' => 0,
            'total_chunks' => 1,
            'file_name' => 'fake.mp4',
            'file_id' => 'test_exe_02',
            'total_size' => Video::MIN_UPLOAD_BYTES,
            'chunk_data' => $disguisedExe,
        ])->assertStatus(422);

        // completeUpload dengan ekstensi non-video ditolak
        $this->postJson('/api/upload/complete', [
            'file_id' => 'test_exe_03',
            'file_name' => 'malware.exe',
            'total_size' => Video::MIN_UPLOAD_BYTES,
            'total_chunks' => 1,
        ])->assertStatus(422);
    }

    public function test_upload_size_enforces_10kb_to_25gb_and_duration_up_to_3_hours(): void
    {
        $this->actingAs($this->verifikator);

        // Di bawah 10 KB (mis. 5 KB) ditolak
        $this->postJson('/api/upload/complete', [
            'file_id' => 'too_small',
            'file_name' => 'kecil.mp4',
            'total_size' => 5 * 1024,
            'total_chunks' => 1,
        ])->assertStatus(422);

        // Tepat 10 KB diterima
        $resSmall = $this->postJson('/api/upload/complete', [
            'file_id' => 'min_10kb',
            'file_name' => 'cuplikan_pendek.mp4',
            'total_size' => Video::MIN_UPLOAD_BYTES,
            'total_chunks' => 1,
            'duration' => '00:00:30',
            'ai_model' => 'qwen-vl',
        ]);
        $resSmall->assertStatus(200)->assertJson(['status' => 'success']);
        $smallVideo = Video::where('file_size_bytes', Video::MIN_UPLOAD_BYTES)->firstOrFail();
        $this->assertSame('10.0 KB', $smallVideo->file_size_formatted);

        // Di atas 25 GB ditolak
        $this->postJson('/api/upload/complete', [
            'file_id' => 'too_big',
            'file_name' => 'besar.mp4',
            'total_size' => Video::MAX_UPLOAD_BYTES + 1,
            'total_chunks' => 1,
        ])->assertStatus(422);

        // Durasi di atas 3 jam (03:00:01) ditolak
        $this->postJson('/api/upload/complete', [
            'file_id' => 'too_long',
            'file_name' => 'panjang.mp4',
            'total_size' => Video::MIN_UPLOAD_BYTES,
            'total_chunks' => 1,
            'duration' => '03:00:01',
        ])->assertStatus(422);

        // Upload valid 15 GB (metadata) dan durasi tepat 3 jam (03:00:00) menggunakan Gemini 2.5 Pro
        $res = $this->postJson('/api/upload/complete', [
            'file_id' => 'valid_3h_15gb',
            'file_name' => 'epik_nusantara_4k.mkv',
            'total_size' => 15 * 1024 * 1024 * 1024,
            'total_chunks' => 1536,
            'title' => 'Epik Nusantara 3 Jam',
            'duration' => '03:00:00',
            'medium' => 'Layar Lebar',
            'genre' => 'Action',
            'ai_model' => 'gemini-2.5-pro',
        ]);

        $res->assertStatus(200)->assertJson(['status' => 'success']);

        $video = Video::where('title', 'Epik Nusantara 3 Jam')->firstOrFail();
        $this->assertSame(10800, $video->duration_seconds);
        $this->assertSame('03:00:00', $video->duration);
        $this->assertSame('gemini-2.5-pro', $video->ai_model);
        $this->assertSame('15.00 GB', $video->file_size_formatted);
        $this->assertGreaterThanOrEqual(8, $video->sceneReports()->count());
        $this->assertNotEmpty($video->ai_comparison_results);
    }

    public function test_history_combined_filters_and_realtime_metrics_work_accurately(): void
    {
        $this->actingAs($this->verifikator);

        Video::create([
            'ticket_id' => 'LSF-2026-A1',
            'title' => 'Batavia Romansa',
            'filename' => 'batavia.mov',
            'recommended_rating' => '13+',
            'final_rating' => '13+',
            'status' => 'completed',
            'submission_status' => 'completed',
            'confidence_rate' => 96.0,
            'medium' => 'Televisi',
            'genre' => 'Romance',
        ]);

        Video::create([
            'ticket_id' => 'LSF-2026-A2',
            'title' => 'Malam Mencekam',
            'filename' => 'malam.mkv',
            'recommended_rating' => '17+',
            'final_rating' => null,
            'status' => 'processing',
            'submission_status' => 'under_review',
            'confidence_rate' => 88.0,
            'medium' => 'JTI',
            'genre' => 'Horror',
        ]);

        Video::create([
            'ticket_id' => 'LSF-2026-A3',
            'title' => 'Aksi Jalanan',
            'filename' => 'aksi.mp4',
            'recommended_rating' => '17+',
            'final_rating' => '17+',
            'status' => 'completed',
            'submission_status' => 'completed',
            'confidence_rate' => 92.0,
            'medium' => 'Layar Lebar',
            'genre' => 'Action',
        ]);

        // TC-RWT-07: Kombinasi rating=17+ dan status=processing hanya tampilkan 1 (Malam Mencekam)
        $res1 = $this->get('/riwayat?rating=17%2B&status=processing');
        $res1->assertStatus(200);
        $res1->assertSee('Malam Mencekam');
        $res1->assertDontSee('Aksi Jalanan');
        $res1->assertDontSee('Batavia Romansa');

        // TC-RWT-08: Kombinasi search=Batavia dan rating=17+ harus 0 hasil
        $res2 = $this->get('/riwayat?search=Batavia&rating=17%2B');
        $res2->assertStatus(200);
        $res2->assertDontSee('Batavia Romansa');
        $res2->assertDontSee('Aksi Jalanan');
        $res2->assertSee('Tidak ditemukan riwayat analisis video yang sesuai.');

        // TC-RWT-14: Kartu metrik harus real-time sesuai DB (3 total, bukan 142)
        $resAll = $this->get('/riwayat');
        $resAll->assertStatus(200);
        $resAll->assertViewHas('metrics', function (array $metrics): bool {
            return $metrics['total_videos'] === 3
                && $metrics['completed'] === 2
                && $metrics['processing'] === 1
                && $metrics['flagged'] === 0;
        });
    }

    public function test_invalid_rating_shows_validation_errors_on_klasifikasi(): void
    {
        $this->actingAs($this->verifikator);

        $video = Video::create([
            'ticket_id' => 'LSF-2026-VAL1',
            'title' => 'Uji Validasi',
            'filename' => 'uji.mp4',
            'recommended_rating' => '13+',
            'status' => 'completed',
            'submission_status' => 'under_review',
        ]);

        // TC-KLS-04
        $res = $this->from('/klasifikasi/' . $video->id)
            ->followingRedirects()
            ->post('/klasifikasi/' . $video->id . '/verify', [
                'final_rating' => '99+',
            ]);

        $res->assertStatus(200);
        $res->assertSee('Validasi Gagal');
        $this->assertNull($video->fresh()->final_rating);
    }

    public function test_realtime_reports_ai_comparison_and_official_estls_with_qr_work(): void
    {
        $this->actingAs($this->verifikator);

        $video = Video::create([
            'user_id' => $this->pengunjung->id,
            'ticket_id' => 'LSF-2026-STLS1',
            'title' => 'Layar Nusantara',
            'filename' => 'layar_nusantara.mp4',
            'file_size_bytes' => 1073741824,
            'file_size_formatted' => '1.00 GB',
            'format' => 'MP4',
            'duration' => '02:15:30',
            'duration_seconds' => 8130,
            'resolution' => '3840x2160 4K UHD',
            'sha256_hash' => str_repeat('a', 64),
            'recommended_rating' => '13+',
            'confidence_rate' => 96.4,
            'ai_model' => 'gemini-2.5-pro',
            'status' => 'completed',
            'submission_status' => 'under_review',
            'submitted_by_name' => 'Budi Santoso',
            'submitted_by_organization' => 'PT. Film Nusantara',
            'medium' => 'Layar Lebar',
            'genre' => 'Drama',
        ]);

        $analysis = app(AiCensorService::class)->analyzeVideo($video, 'lsf-ensemble');
        foreach ($analysis['scenes'] as $scene) {
            $video->sceneReports()->create($scene);
        }

        // Verifikasi resmi menerbitkan nomor e-STLS
        $this->post('/tenaga-sensor/verifikasi/' . $video->id, [
            'final_rating' => '13+',
            'submission_status' => 'completed',
            'reviewer_notes' => 'Lulus sensor untuk 13+.',
        ])->assertRedirect('/tenaga-sensor/telaah/' . $video->id);

        $video->refresh();
        $this->assertNotNull($video->stls_number);
        $this->assertStringContainsString('/STLS-BIOSKOP/LSF/', $video->stls_number);

        // Halaman Perbandingan Model AI Penyensoran
        $this->get('/perbandingan-ai')
            ->assertStatus(200)
            ->assertSee('Qwen2.5-VL-72B')
            ->assertSee('Gemini 2.5 Pro Vision')
            ->assertSee('InternVL-2.5-78B')
            ->assertSee('LSF Ensemble Fusion');

        // Halaman Laporan Real-time (tidak menampilkan dummy 1.248)
        $this->get('/laporan')
            ->assertStatus(200)
            ->assertSee('Total sampel film: 1')
            ->assertDontSee('1.248');

        // Halaman Home Real-time (tidak menampilkan dummy 47.840)
        $this->get('/home')
            ->assertStatus(200)
            ->assertDontSee('47.840');

        // e-STLS dengan QR SVG dan Verifikasi Publik
        $this->get('/stls/' . $video->id)
            ->assertStatus(200)
            ->assertSee('Kementerian Kebudayaan Republik Indonesia')
            ->assertSee($video->stls_number)
            ->assertSee('<svg', false);

        $this->get('/verifikasi-stls/' . $video->ticket_id)
            ->assertStatus(200)
            ->assertSee('DOKUMEN e-STLS SAH')
            ->assertSee($video->title);
    }
}
