<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Services\QrCodeService;
use Illuminate\Http\Response;

class StlsController extends Controller
{
    public function __construct(public QrCodeService $qrService)
    {
    }

    /**
     * Tampilkan e-STLS resmi untuk Tenaga Sensor / Admin.
     */
    public function show(int $id): Response
    {
        $video = Video::with('sceneReports')
            ->where('submission_status', 'completed')
            ->findOrFail($id);

        return $this->renderStlsResponse($video);
    }

    /**
     * Halaman publik verifikasi QR Code e-STLS (memastikan keaslian surat lulus sensor).
     */
    public function verifyPublic(string $ticketId)
    {
        $video = Video::where('ticket_id', $ticketId)
            ->where('submission_status', 'completed')
            ->first();

        return view('stls.verify', compact('video', 'ticketId'));
    }

    public function renderStlsResponse(Video $video): Response
    {
        if (! $video->stls_number || ! $video->registration_number) {
            $video->update([
                'stls_number' => $video->generateOfficialStlsNumber(),
                'registration_number' => $video->generateRegistrationNumber(),
            ]);
            $video->refresh();
        }

        $verifyUrl = route('stls.verify', $video->ticket_id);
        $qrSvg = $this->qrService->renderSvg($verifyUrl, 108);

        $html = view('pengunjung.stls-template', compact('video', 'qrSvg', 'verifyUrl'))->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'inline; filename="e-STLS-' . $video->ticket_id . '.html"',
        ]);
    }
}
