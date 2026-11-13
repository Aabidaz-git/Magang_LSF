<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PengunjungController extends Controller
{
    /**
     * Dashboard utama pengunjung.
     */
    public function dashboard()
    {
        $user = Auth::user();

        $submissions = Video::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total_diajukan'  => $submissions->count(),
            'sedang_ditelaah' => $submissions->where('submission_status', 'under_review')->count(),
            'selesai'         => $submissions->where('submission_status', 'completed')->count(),
            'ditolak'         => $submissions->where('submission_status', 'rejected')->count(),
        ];

        return view('pengunjung.dashboard', compact('submissions', 'stats'));
    }

    /**
     * Halaman form pengajuan film baru.
     */
    public function pengajuanCreate()
    {
        return view('pengunjung.pengajuan-create');
    }

    /**
     * Simpan pengajuan film baru dari pengunjung.
     */
    public function pengajuanStore(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'medium'       => 'required|in:Layar Lebar,Televisi,JTI',
            'genre'        => 'required|string|max:100',
            'duration'     => 'nullable|string|max:20',
            'format'       => 'required|in:MP4,MKV,MOV,AVI',
            'organization' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $ticketId = 'LSF-' . date('Y') . '-' . strtoupper(Str::random(6));

        Video::create([
            'user_id'                   => $user->id,
            'ticket_id'                 => $ticketId,
            'title'                     => $validated['title'],
            'filename'                  => $validated['title'] . '.mp4',
            'medium'                    => $validated['medium'],
            'genre'                     => $validated['genre'],
            'duration'                  => $validated['duration'] ?? '00:00:00',
            'format'                    => $validated['format'],
            'status'                    => 'validating',
            'submission_status'         => 'submitted',
            'submitted_by_name'         => $user->name,
            'submitted_by_organization' => $validated['organization'],
        ]);

        return redirect()->route('pengunjung.dashboard')
            ->with('success', 'Pengajuan film berhasil dikirim. ID Tiket: ' . $ticketId);
    }

    /**
     * Halaman riwayat pengajuan.
     */
    public function riwayat()
    {
        $submissions = Video::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pengunjung.riwayat', compact('submissions'));
    }

    /**
     * Detail pengajuan + progres administrasi.
     */
    public function detail(int $id)
    {
        $video = Video::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('pengunjung.detail', compact('video'));
    }

    /**
     * Download STLS (Surat Tanda Lulus Sensor) jika film sudah selesai.
     */
    public function downloadStls(int $id)
    {
        $video = Video::where('user_id', Auth::id())
            ->where('submission_status', 'completed')
            ->findOrFail($id);

        $html = view('pengunjung.stls-template', compact('video'))->render();

        return response($html, 200, [
            'Content-Type'        => 'text/html',
            'Content-Disposition' => 'inline; filename="STLS-' . $video->ticket_id . '.html"',
        ]);
    }
}

