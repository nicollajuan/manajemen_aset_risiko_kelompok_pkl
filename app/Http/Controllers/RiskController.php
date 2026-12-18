<?php

namespace App\Http\Controllers;

use App\Models\Risk;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel; // Untuk Export Excel
use Barryvdh\DomPDF\Facade\Pdf;      // Untuk Export PDF/Cetak Form

class RiskController extends Controller
{
    private function recordLog($aksi, $deskripsi)
    {
        DB::table('activity_logs')->insert([
            'user_id'    => auth()->id(),
            'modul'      => 'Risk Management',
            'aksi'       => $aksi,
            'deskripsi'  => $deskripsi,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $showArchived = $request->has('archived') && $request->archived == 1;

        $query = Risk::with(['asset', 'user']);

        if ($showArchived) {
            $query->onlyTrashed();
        }

        if ($user->role !== 'admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('status_approval', 'Disetujui');
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_risiko', 'like', "%{$search}%")
                  ->orWhere('ancaman', 'like', "%{$search}%")
                  ->orWhere('kategori_keamanan', 'like', "%{$search}%")
                  ->orWhereHas('asset', function($a) use ($search) {
                      $a->where('nama_aset', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_keamanan', $request->kategori);
        }

        $risks = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $assets = Asset::select('id', 'kode_aset', 'nama_aset', 'klasifikasi')->get();

        $statQuery = Risk::query();
        if ($user->role !== 'admin') {
            $statQuery->where('user_id', $user->id);
        }
        $totalRisiko    = (clone $statQuery)->count();
        $totalHigh      = (clone $statQuery)->whereIn('level_risiko', ['Tinggi', 'Sangat Tinggi'])->count();
        $totalMitigated = (clone $statQuery)->where('status_residual', 'Acceptable')->count();

        $activityQuery = DB::table('activity_logs')->where('modul', 'Risk Management');
        if ($user->role !== 'admin') {
            $activityQuery->where('user_id', $user->id);
        }
        $recentActivities = $activityQuery->orderBy('created_at', 'desc')->limit(5)->get();

        $rejectedCount = 0;
        $approvedCount = 0;
        if ($user->role !== 'admin') {
            $rejectedCount = Risk::where('user_id', $user->id)->where('status_approval', 'Ditolak')->count();
            $approvedCount = Risk::where('user_id', $user->id)->where('status_approval', 'Disetujui')->where('updated_at', '>=', now()->subHours(24))->count();
        }

        return view('risks.index', compact(
            'risks', 'assets', 'totalRisiko', 'totalHigh', 'totalMitigated',
            'recentActivities', 'showArchived', 'rejectedCount', 'approvedCount'
        ));
    }

    // Method untuk Export Excel Register Risiko
    public function exportExcel(Request $request)
    {
        $user = auth()->user();
        $query = Risk::with(['asset', 'user']);

        if ($user->role !== 'admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('status_approval', 'Disetujui');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_keamanan', $request->kategori);
        }

        $risks = $query->orderBy('created_at', 'desc')->get();

        $this->recordLog('export', 'Export Data Register Risiko (Excel)');

        // Menggunakan Anonymous Class Export jika tidak membuat file App\Exports\RiskExport terpisah
        return Excel::download(new class($risks) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithMapping {
            protected $risks;

            public function __construct($risks) {
                $this->risks = $risks;
            }

            public function collection() {
                return $this->risks;
            }

            public function headings(): array {
                return [
                    'Kode Risiko',
                    'Jenis Risiko',
                    'Nama Aset Terkait',
                    'Ancaman / Kejadian',
                    'Kerentanan / Kelemahan',
                    'Kategori Keamanan',
                    'Area Dampak',
                    'Skor Dampak',
                    'Skor Kemungkinan',
                    'Nilai Inherent Risk',
                    'Level Risiko',
                    'Opsi Penanganan',
                    'Status Residual',
                    'Status Approval'
                ];
            }

            public function map($risk): array {
                return [
                    $risk->kode_risiko,
                    $risk->jenis_risiko ?? 'Negatif',
                    $risk->asset ? $risk->asset->nama_aset : '-',
                    $risk->ancaman,
                    $risk->kerawanan ?? '-',
                    $risk->kategori_keamanan,
                    $risk->area_dampak ?? '-',
                    $risk->skor_dampak,
                    $risk->skor_kemungkinan,
                    $risk->nilai_inherent_risk,
                    $risk->level_risiko,
                    $risk->opsi_penanganan ?? '-',
                    $risk->status_residual ?? 'N/A',
                    $risk->status_approval ?? 'Disetujui'
                ];
            }
        }, 'Risk_Register_SPBE_' . date('Y-m-d') . '.xlsx');
    }

    // Method untuk Export / Cetak PDF Register Risiko
    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $query = Risk::with(['asset', 'user']);

        if ($user->role !== 'admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('status_approval', 'Disetujui');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_keamanan', $request->kategori);
        }

        $risks = $query->orderBy('created_at', 'desc')->get();

        $this->recordLog('export', 'Cetak Document Risk Register (PDF)');

        // Jika file view pdf belum ada, dapat dipasang stream landscape dasar
        $pdf = Pdf::loadView('risks.pdf', compact('risks'))
                  ->setPaper('a4', 'landscape');

        return $pdf->stream('Risk_Register_SPBE_' . date('Y-m-d') . '.pdf');
    }

    public function activityLogs()
    {
        $logs = DB::table('activity_logs')
            ->leftJoin('users', 'activity_logs.user_id', '=', 'users.id')
            ->select('activity_logs.*', 'users.name as nama_pengguna')
            ->where('activity_logs.modul', 'Risk Management')
            ->orderBy('activity_logs.created_at', 'desc')
            ->paginate(15);

        return view('risks.logs', compact('logs'));
    }

    public function create()
    {
        $assets = Asset::select('id', 'kode_aset', 'nama_aset', 'klasifikasi')->get();
        return view('risks.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'asset_id'            => 'required|exists:assets,id',
            'jenis_risiko'        => 'required|string',
            'ancaman'             => 'required|string|max:255',
            'kerawanan'           => 'required|string',
            'kategori_keamanan'   => 'required|string',
            'area_dampak'         => 'required|string',
            'kontrol_teknis'      => 'nullable|string',
            'skor_dampak'         => 'required|integer|min:1|max:5',
            'skor_kemungkinan'    => 'required|integer|min:1|max:5',
            'opsi_penanganan'     => 'nullable|string',
            'rencana_aksi'        => 'nullable|string',
            'keluaran'            => 'nullable|string',
            'target_implementasi' => 'nullable|string',
            'penanggung_jawab'    => 'nullable|string',
            'residual_risk'       => 'nullable|string',   
            'status_residual'     => 'required|string',    
        ]);
        
        $asset = Asset::find($validated['asset_id']);
        if ($asset && !empty($asset->kode_aset)) {
            $lastRisk = Risk::withTrashed()
                ->where('asset_id', $asset->id)
                ->orderByRaw("CAST(SUBSTRING_INDEX(kode_risiko, '-R', -1) AS UNSIGNED) DESC")
                ->first();
            
            $nextIdx = 1;
            if ($lastRisk && str_contains($lastRisk->kode_risiko, '-R')) {
                $parts = explode('-R', $lastRisk->kode_risiko);
                $nextIdx = intval(end($parts)) + 1;
            }
            $kodeRisiko = $asset->kode_aset . '-R' . $nextIdx;
        } else {
            $lastRisk = Risk::withTrashed()->orderBy('id', 'desc')->first();
            $nextNumber = $lastRisk ? $lastRisk->id + 1 : 1;
            $kodeRisiko = 'RSK-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        }

        $matriksSkor = [
            1 => [1 => 1, 2 => 3, 3 => 5, 4 => 8, 5 => 20],
            2 => [1 => 2, 2 => 7, 3 => 11, 4 => 13, 5 => 21],
            3 => [1 => 4, 2 => 10, 3 => 14, 4 => 17, 5 => 22],
            4 => [1 => 6, 2 => 12, 3 => 16, 4 => 19, 5 => 24],
            5 => [1 => 9, 2 => 15, 3 => 18, 4 => 23, 5 => 25],
        ];

        $d = intval($validated['skor_dampak']);
        $k = intval($validated['skor_kemungkinan']);
        $skor = $matriksSkor[$k][$d] ?? ($d * $k);

        if ($skor >= 21) { $level = 'Sangat Tinggi'; }
        elseif ($skor >= 17) { $level = 'Tinggi'; }
        elseif ($skor >= 11) { $level = 'Sedang'; }
        elseif ($skor >= 3) { $level = 'Rendah'; }
        else { $level = 'Sangat Rendah'; }

        if ($user->role === 'admin') {
            $statusApproval = 'Disetujui';
            $pesan = 'Analisis Risiko ' . $kodeRisiko . ' berhasil ditambahkan dan langsung aktif!';
        } else {
            $statusApproval = 'Menunggu';
            $pesan = 'Usulan Analisis Risiko ' . $kodeRisiko . ' berhasil diajukan! Menunggu validasi Admin.';
        }

        Risk::create([
            'user_id'             => $user->id,
            'asset_id'            => $validated['asset_id'],
            'kode_risiko'         => $kodeRisiko,
            'jenis_risiko'        => $validated['jenis_risiko'],
            'ancaman'             => $validated['ancaman'],
            'kerawanan'           => $validated['kerawanan'],
            'kategori_keamanan'   => $validated['kategori_keamanan'],
            'area_dampak'         => $validated['area_dampak'],
            'kontrol_teknis'      => $validated['kontrol_teknis'],
            'skor_dampak'         => $d,
            'skor_kemungkinan'    => $k,
            'nilai_inherent_risk' => $skor,
            'level_risiko'        => $level,
            'opsi_penanganan'     => $validated['opsi_penanganan'],
            'rencana_aksi'        => $validated['rencana_aksi'],
            'keluaran'            => $validated['keluaran'],
            'target_implementasi' => $validated['target_implementasi'],
            'penanggung_jawab'    => $validated['penanggung_jawab'],
            'residual_risk'       => $validated['residual_risk'],
            'status_residual'     => $validated['status_residual'], 
            'status_approval'     => $statusApproval,
        ]);

        $this->recordLog('dibuat', 'Analisis Risiko ' . $kodeRisiko . ' (' . $validated['ancaman'] . ')');

        return redirect()->route('risks.index')->with('success', $pesan);
    }

    public function edit($id)
    {
        $risk = Risk::find($id);

        if (!$risk) {
            return redirect()->route('risks.index')->with('error', 'Data risiko tidak ditemukan.');
        }

        $user = auth()->user();
        $isAdmin = $user->role === 'admin';
        $isRejected = ($risk->status_approval === 'Ditolak');

        if (!$isAdmin && !$isRejected && $risk->user_id !== $user->id) {
            return redirect()->route('risks.index')->with('error', 'Akses ditolak! Anda hanya dapat merevisi usulan yang ditolak.');
        }

        $assets = Asset::select('id', 'kode_aset', 'nama_aset', 'klasifikasi')->get();

        return view('risks.edit', compact('risk', 'assets'));
    }

    public function update(Request $request, Risk $risk)
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';
        $isRejected = ($risk->status_approval === 'Ditolak');

        if (!$isAdmin && !$isRejected && $risk->user_id !== $user->id) {
            return redirect()->route('risks.index')->with('error', 'Tindakan ilegal! Anda tidak memiliki izin mengubah data analisis ini.');
        }

        $validated = $request->validate([
            'asset_id'            => 'required|exists:assets,id',
            'jenis_risiko'        => 'required|string',
            'ancaman'             => 'required|string|max:255',
            'kerawanan'           => 'required|string',
            'kategori_keamanan'   => 'required|string',
            'area_dampak'         => 'required|string',
            'kontrol_teknis'      => 'nullable|string',
            'skor_dampak'         => 'required|integer|min:1|max:5',
            'skor_kemungkinan'    => 'required|integer|min:1|max:5',
            'opsi_penanganan'     => 'nullable|string',
            'rencana_aksi'        => 'nullable|string',
            'keluaran'            => 'nullable|string',
            'target_implementasi' => 'nullable|string',
            'penanggung_jawab'    => 'nullable|string',
            'residual_risk'       => 'nullable|string',    
            'status_residual'     => 'required|string',    
        ]);

        $kodeRisiko = $risk->kode_risiko;
        if ($risk->asset_id != $validated['asset_id']) {
            $asset = Asset::find($validated['asset_id']);
            if ($asset && !empty($asset->kode_aset)) {
                $lastRisk = Risk::withTrashed()
                    ->where('asset_id', $asset->id)
                    ->where('id', '!=', $risk->id)
                    ->orderByRaw("CAST(SUBSTRING_INDEX(kode_risiko, '-R', -1) AS UNSIGNED) DESC")
                    ->first();
                $nextIdx = 1;
                if ($lastRisk && str_contains($lastRisk->kode_risiko, '-R')) {
                    $parts = explode('-R', $lastRisk->kode_risiko);
                    $nextIdx = intval(end($parts)) + 1;
                }
                $kodeRisiko = $asset->kode_aset . '-R' . $nextIdx;
            }
        }

        $matriksSkor = [
            1 => [1 => 1, 2 => 3, 3 => 5, 4 => 8, 5 => 20],
            2 => [1 => 2, 2 => 7, 3 => 11, 4 => 13, 5 => 21],
            3 => [1 => 4, 2 => 10, 3 => 14, 4 => 17, 5 => 22],
            4 => [1 => 6, 2 => 12, 3 => 16, 4 => 19, 5 => 24],
            5 => [1 => 9, 2 => 15, 3 => 18, 4 => 23, 5 => 25],
        ];

        $d = intval($validated['skor_dampak']);
        $k = intval($validated['skor_kemungkinan']);
        $skor = $matriksSkor[$k][$d] ?? ($d * $k);

        if ($skor >= 21) { $level = 'Sangat Tinggi'; }
        elseif ($skor >= 17) { $level = 'Tinggi'; }
        elseif ($skor >= 11) { $level = 'Sedang'; }
        elseif ($skor >= 3) { $level = 'Rendah'; }
        else { $level = 'Sangat Rendah'; }

        if ($isAdmin) {
            $statusApproval = 'Disetujui';
            $alasanPenolakan = null;
            $pesan = 'Analisis Risiko ' . $kodeRisiko . ' berhasil diperbarui!';
        } else {
            $statusApproval = 'Menunggu';
            $alasanPenolakan = null;
            $pesan = 'Perbaikan Analisis Risiko ' . $kodeRisiko . ' berhasil dikirim ke antrean validasi Admin.';
        }

        $risk->update([
            'asset_id'            => $validated['asset_id'],
            'kode_risiko'         => $kodeRisiko,
            'jenis_risiko'        => $validated['jenis_risiko'],
            'ancaman'             => $validated['ancaman'],
            'kerawanan'           => $validated['kerawanan'],
            'kategori_keamanan'   => $validated['kategori_keamanan'],
            'area_dampak'         => $validated['area_dampak'],
            'kontrol_teknis'      => $validated['kontrol_teknis'],
            'skor_dampak'         => $d,
            'skor_kemungkinan'    => $k,
            'nilai_inherent_risk' => $skor,
            'level_risiko'        => $level,
            'opsi_penanganan'     => $validated['opsi_penanganan'],
            'rencana_aksi'        => $validated['rencana_aksi'],
            'keluaran'            => $validated['keluaran'],
            'target_implementasi' => $validated['target_implementasi'],
            'penanggung_jawab'    => $validated['penanggung_jawab'],
            'residual_risk'       => $validated['residual_risk'],
            'status_residual'     => $validated['status_residual'], 
            'status_approval'     => $statusApproval,
            'alasan_penolakan'    => $alasanPenolakan,
        ]);

        $this->recordLog('diperbarui', 'Analisis Risiko ' . $kodeRisiko);

        return redirect()->route('risks.index')->with('success', $pesan);
    }

    public function approve(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('risks.index')->with('error', 'Akses Ditolak! Hanya Admin yang berhak memvalidasi.');
        }

        $risk = Risk::findOrFail($id);
        $action = $request->input('action', 'setujui');

        if ($action === 'setujui') {
            $risk->update([
                'status_approval'  => 'Disetujui',
                'alasan_penolakan' => null,
            ]);

            $this->recordLog('divalidasi', 'Analisis Risiko ' . $risk->kode_risiko);

            return redirect()->route('risks.index')->with('success', 'Analisis Risiko ' . $risk->kode_risiko . ' Berhasil Di-ACC!');
        } else {
            $request->validate([
                'alasan_penolakan' => 'required|string|max:500'
            ]);

            $risk->update([
                'status_approval'  => 'Ditolak',
                'alasan_penolakan' => $request->input('alasan_penolakan')
            ]);

            $this->recordLog('ditolak', 'Analisis Risiko ' . $risk->kode_risiko);

            return redirect()->route('risks.index')->with('success', 'Analisis Risiko ' . $risk->kode_risiko . ' telah ditolak dengan catatan revisi.');
        }
    }

    public function quickUpdate(Request $request, Risk $risk)
    {
        if (auth()->user()->role !== 'admin' && $risk->user_id !== auth()->id()) {
            return redirect()->route('risks.index')->with('error', 'Anda tidak memiliki hak akses untuk mengubah status ini!');
        }

        $validated = $request->validate([
            'status_residual' => 'required|string',
        ]);

        $risk->status_residual = $validated['status_residual'];
        $risk->save();

        $this->recordLog('diperbarui', 'Status Residual Risiko ' . $risk->kode_risiko);

        return redirect()->route('risks.index')->with('success', 'Status kelayakan risiko berhasil diperbarui secara cepat!');
    }

    public function bulkDelete(Request $request)
    {
        $ids = json_decode($request->ids ?? $request->selected_ids, true);

        if (!empty($ids)) {
            $query = Risk::whereIn('id', $ids);

            if (auth()->user()->role !== 'admin') {
                $query->where('user_id', auth()->id());
            }

            $deletedCount = $query->delete();

            $this->recordLog('dihapus', $deletedCount . ' Data Analisis Risiko Masal');

            return redirect()->route('risks.index')->with('success', $deletedCount . ' Data analisis risiko berhasil dipindahkan ke arsip!');
        }

        return redirect()->route('risks.index')->with('error', 'Tidak ada data analisis risiko yang dipilih!');
    }

    public function destroy(Risk $risk)
    {
        if (auth()->user()->role !== 'admin' && $risk->user_id !== auth()->id()) {
            return redirect()->route('risks.index')->with('error', 'Anda tidak memiliki izin menghapus data analisis risiko ini.');
        }

        $kode = $risk->kode_risiko;
        $risk->delete();

        $this->recordLog('diarsipkan', 'Analisis Risiko ' . $kode);

        return redirect()->route('risks.index')->with('success', 'Analisis Risiko ' . $kode . ' berhasil dipindahkan ke Arsip!');
    }

    public function forceDestroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('risks.index')->with('error', 'Akses Ditolak! Hanya Admin yang berhak memusnahkan risiko permanen.');
        }

        $risk = Risk::onlyTrashed()->findOrFail($id);
        $kode = $risk->kode_risiko;

        $risk->forceDelete();
        $this->recordLog('dimusnahkan', 'Pemusnahan permanen analisis risiko ' . $kode);

        return redirect()->route('risks.index', ['archived' => 1])->with('success', 'Analisis Risiko ' . $kode . ' telah dimusnahkan secara permanen!');
    }

    public function restore($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('risks.index')->with('error', 'Akses ditolak!');
        }

        $risk = Risk::onlyTrashed()->findOrFail($id);
        $risk->restore();

        $this->recordLog('dipulihkan', 'Analisis Risiko ' . $risk->kode_risiko);

        return redirect()->route('risks.index', ['archived' => 1])->with('success', 'Analisis Risiko ' . $risk->kode_risiko . ' berhasil dipulihkan dari Arsip!');
    }

    public function generateRiskCode($asset_id)
    {
        $asset = Asset::find($asset_id);
        if ($asset && !empty($asset->kode_aset)) {
            $lastRisk = Risk::withTrashed()
                ->where('asset_id', $asset->id)
                ->orderByRaw("CAST(SUBSTRING_INDEX(kode_risiko, '-R', -1) AS UNSIGNED) DESC")
                ->first();
            $nextIdx = 1;
            if ($lastRisk && str_contains($lastRisk->kode_risiko, '-R')) {
                $parts = explode('-R', $lastRisk->kode_risiko);
                $nextIdx = intval(end($parts)) + 1;
            }
            return response()->json(['kode_risiko' => $asset->kode_aset . '-R' . $nextIdx]);
        }

        return response()->json(['kode_risiko' => 'RSK-001']);
    }
}