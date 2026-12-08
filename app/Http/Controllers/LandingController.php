<?php

namespace App\Http\Controllers;

use App\Models\LandingPageSetting;
use App\Models\Video;

class LandingController extends Controller
{
    public function index()
    {
        $settings = [
            'hero_title' => LandingPageSetting::getValue('hero_title', 'Portal Resmi Pengajuan Sensor Film Indonesia'),
            'hero_subtitle' => LandingPageSetting::getValue('hero_subtitle', 'Platform terintegrasi untuk pengajuan klasifikasi usia film dan materi audio-visual kepada Lembaga Sensor Film Republik Indonesia.'),
            'hero_cta_text' => LandingPageSetting::getValue('hero_cta_text', 'Ajukan Klasifikasi Film'),
            'about_text' => LandingPageSetting::getValue('about_text', 'Lembaga Sensor Film (LSF) Republik Indonesia bertugas menelaah dan mengklasifikasikan film berdasarkan UU No. 33 Tahun 2009 tentang Perfilman.'),
            'announcement' => LandingPageSetting::getValue('announcement', ''),
            'show_stats' => LandingPageSetting::getValue('show_stats', '1'),
        ];

        $stats = [
            'total_films' => Video::where('submission_status', 'completed')->count(),
            'total_su' => Video::where('submission_status', 'completed')->where('final_rating', 'SU')->count(),
            'total_13' => Video::where('submission_status', 'completed')->where('final_rating', '13+')->count(),
            'total_17' => Video::where('submission_status', 'completed')->where('final_rating', '17+')->count(),
        ];

        return view('landing', compact('settings', 'stats'));
    }
}
