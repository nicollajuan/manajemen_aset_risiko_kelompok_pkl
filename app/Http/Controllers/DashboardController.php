<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Risk;
use App\Models\Knowledge; // Sesuaikan dengan nama model Knowledge Anda
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitungan KPI Card Ringkasan Terintegrasi (3 Modul)
        $totalAssets     = Asset::count();
        $highCriticality = Asset::where('kritikalitas', 'Tinggi')->count();
        $totalRisks      = class_exists(Risk::class) ? Risk::count() : 0;
        $totalKnowledge  = class_exists(Knowledge::class) ? Knowledge::count() : 0;

        // 2. Data Statistik untuk Chart.js 1: Proporsi Kritikalitas Aset (Doughnut Chart)
        $kritikalitasStats = Asset::select('kritikalitas', DB::raw('count(*) as total'))
            ->whereNotNull('kritikalitas')
            ->groupBy('kritikalitas')
            ->pluck('total', 'kritikalitas')
            ->toArray();

        // 3. Data Statistik untuk Chart.js 2: Sebaran Aset per Klasifikasi (Bar Chart)
        $klasifikasiStats = Asset::select('klasifikasi', DB::raw('count(*) as total'))
            ->whereNotNull('klasifikasi')
            ->groupBy('klasifikasi')
            ->pluck('total', 'klasifikasi')
            ->toArray();

        // 4. Data Tabel Rekapitulasi Sesuai Sheet 'Ringkasan' Excel 2026
        $summaryTable = [];
        $daftarKlasifikasi = [
            'Data & Informasi',
            'Perangkat Lunak',
            'Perangkat Keras',
            'Sarana Pendukung',
            'SDM & Pihak Ketiga'
        ];

        foreach ($daftarKlasifikasi as $klas) {
            $summaryTable[$klas] = [
                'total'  => Asset::where('klasifikasi', $klas)->count(),
                'tinggi' => Asset::where('klasifikasi', $klas)->where('kritikalitas', 'Tinggi')->count(),
                'sedang' => Asset::where('klasifikasi', $klas)->where('kritikalitas', 'Sedang')->count(),
                'rendah' => Asset::where('klasifikasi', $klas)->where('kritikalitas', 'Rendah')->count(),
            ];
        }

        // 5. Mengirimkan variabel ke resources/views/dashboard.blade.php
        return view('dashboard', compact(
            'totalAssets', 
            'highCriticality', 
            'totalRisks', 
            'totalKnowledge',
            'kritikalitasStats',
            'klasifikasiStats',
            'summaryTable'
        ));
    }
}