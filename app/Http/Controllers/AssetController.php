<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssetController extends Controller
{
    /**
     * Helper internal untuk mencatat aktivitas ke tabel activity_logs
     */
    private function recordLog($aksi, $deskripsi)
    {
        DB::table('activity_logs')->insert([
            'user_id'    => auth()->id(),
            'modul'      => 'Asset Management',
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

        $query = Asset::query();

        if ($showArchived) {
            $query->onlyTrashed();
        }

        // Isolasi Data: Non-Admin hanya melihat data miliknya ATAU data publik yang Disetujui
        if ($user->role !== 'admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('status_approval', 'Disetujui');
            });
        }

        // Filter Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_aset', 'like', "%{$search}%")
                  ->orWhere('kode_aset', 'like', "%{$search}%")
                  ->orWhere('pemilik_aset', 'like', "%{$search}%")
                  ->orWhere('klasifikasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('klasifikasi')) {
            $query->where('klasifikasi', $request->klasifikasi);
        }

        $assets = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Hitung statistik ringkasan
        $statQuery = Asset::query();
        if ($user->role !== 'admin') {
            $statQuery->where('user_id', $user->id);
        }
        $totalAset     = (clone $statQuery)->count();
        $totalHardware = (clone $statQuery)->where('klasifikasi', 'Perangkat Keras')->count();
        $totalSoftware = (clone $statQuery)->where('klasifikasi', 'Perangkat Lunak')->count();

        // Riwayat Aktivitas
        $activityQuery = DB::table('activity_logs')
            ->where('modul', 'Asset Management');

        if ($user->role !== 'admin') {
            $activityQuery->where('user_id', $user->id);
        }

        $recentActivities = $activityQuery->orderBy('created_at', 'desc')->limit(5)->get();

        // Notifikasi Khusus User
        $rejectedCount = 0;
        $approvedCount = 0;

        if ($user->role !== 'admin') {
            $rejectedCount = Asset::where('user_id', $user->id)
                ->where('status_approval', 'Ditolak')
                ->count();

            $approvedCount = Asset::where('user_id', $user->id)
                ->where('status_approval', 'Disetujui')
                ->where('updated_at', '>=', now()->subHours(24))
                ->count();
        }

        return view('assets.index', compact(
            'assets', 
            'totalAset', 
            'totalHardware', 
            'totalSoftware', 
            'recentActivities', 
            'showArchived',
            'rejectedCount',
            'approvedCount'
        ));
    }

    public function activityLogs()
    {
        $logs = DB::table('activity_logs')
            ->leftJoin('users', 'activity_logs.user_id', '=', 'users.id')
            ->select('activity_logs.*', 'users.name as nama_pengguna')
            ->where('activity_logs.modul', 'Asset Management')
            ->orderBy('activity_logs.created_at', 'desc')
            ->paginate(15);

        return view('assets.logs', compact('logs'));
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'kode_aset'               => 'required|string|max:255|unique:assets,kode_aset',
            'klasifikasi'             => 'required|string',
            'sub_klasifikasi'         => 'required|string',
            'nama_aset'               => 'required|string|max:255',
            'pemilik_aset'            => 'nullable|string',
            'status_kondisi'          => 'nullable|string',
            'lokasi_aset'             => 'nullable|string',
            'tahun'                   => 'nullable|integer',
            'tanggal_mulai_digunakan' => 'nullable|date',
            'kritikalitas'            => 'required|string',
            
            'spesifikasi_hardware'    => 'nullable|string',
            'url_aplikasi'            => 'nullable|string',
            'ip_address'              => 'nullable|string',
            'os_server'               => 'nullable|string',
            'platform_aplikasi'       => 'nullable|string',
            'nomor_dokumen'           => 'nullable|string',
            'format_penyimpanan'      => 'nullable|string',
            'retensi_aset'            => 'nullable|string',
        ]);

        $validated['pemilik_aset']   = $validated['pemilik_aset'] ?? '-';
        $validated['lokasi_aset']    = $validated['lokasi_aset'] ?? '-';
        $validated['status_kondisi'] = $validated['status_kondisi'] ?? '-';
        $validated['tahun']          = $validated['tahun'] ?? date('Y');
        $validated['user_id']        = $user->id;

        if ($user->role === 'admin') {
            $validated['status_approval'] = 'Disetujui';
            $pesan = 'Data Aset berhasil ditambahkan dan langsung di-ACC!';
        } else {
            $validated['status_approval'] = 'Menunggu';
            $pesan = 'Usulan Aset berhasil disimpan! Menunggu pemeriksaan dan validasi Admin.';
        }

        Asset::create($validated);

        $this->recordLog('dibuat', $validated['nama_aset']);

        return redirect()->route('assets.index')->with('success', $pesan);
    }

    public function show(Asset $asset) 
    {
        return view('assets.show', compact('asset'));
    }

    public function quickUpdate(Request $request, Asset $asset)
    {
        $user = auth()->user();

        if ($user->role !== 'admin' && $asset->user_id !== $user->id) {
            return redirect()->route('assets.index')->with('error', 'Anda tidak memiliki hak akses untuk mengubah data ini!');
        }

        $validated = $request->validate([
            'status_kondisi' => 'nullable|string',
            'lokasi_aset'    => 'nullable|string',
        ]);

        if (array_key_exists('lokasi_aset', $validated)) {
            $asset->lokasi_aset = $validated['lokasi_aset'] ?? '-';
        }
        if (array_key_exists('status_kondisi', $validated)) {
            $asset->status_kondisi = $validated['status_kondisi'] ?? '-';
        }

        $asset->save();

        $this->recordLog('diperbarui', $asset->nama_aset . ' (Quick Update)');

        return redirect()->route('assets.index')->with('success', 'Status dan lokasi aset ' . $asset->kode_aset . ' berhasil diperbarui secara cepat!');
    }

    public function edit(Asset $asset)
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';
        $isRejected = ($asset->status_approval === 'Ditolak');

        if (!$isAdmin && !$isRejected && $asset->user_id !== $user->id) {
            return redirect()->route('assets.index')->with('error', 'Akses ditolak! Anda hanya dapat mengedit data milik sendiri yang berstatus Ditolak.');
        }

        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, Asset $asset)
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';
        $isRejected = ($asset->status_approval === 'Ditolak');

        if (!$isAdmin && !$isRejected && $asset->user_id !== $user->id) {
            return redirect()->route('assets.index')->with('error', 'Tindakan ilegal! Anda tidak memiliki izin mengubah data ini.');
        }

        $validated = $request->validate([
            'kode_aset'               => 'required|max:255|unique:assets,kode_aset,' . $asset->id,
            'klasifikasi'             => 'required|string',
            'sub_klasifikasi'         => 'required|string',
            'nama_aset'               => 'required|string|max:255',
            'pemilik_aset'            => 'nullable|string',
            'status_kondisi'          => 'nullable|string',
            'lokasi_aset'             => 'nullable|string',
            'tahun'                   => 'nullable|integer',
            'tanggal_mulai_digunakan' => 'nullable|date',
            'kritikalitas'            => 'required|string',
            
            'spesifikasi_hardware'    => 'nullable|string',
            'url_aplikasi'            => 'nullable|string',
            'ip_address'              => 'nullable|string',
            'os_server'               => 'nullable|string',
            'platform_aplikasi'       => 'nullable|string',
            'nomor_dokumen'           => 'nullable|string',
            'format_penyimpanan'      => 'nullable|string',
            'retensi_aset'            => 'nullable|string',
        ]);

        $validated['pemilik_aset']   = $validated['pemilik_aset'] ?? '-';
        $validated['lokasi_aset']    = $validated['lokasi_aset'] ?? '-';
        $validated['status_kondisi'] = $validated['status_kondisi'] ?? '-';
        $validated['tahun']          = $validated['tahun'] ?? date('Y');

        if ($isAdmin) {
            $validated['status_approval'] = 'Disetujui';
            $validated['alasan_penolakan'] = null;
            $pesan = 'Data Aset berhasil dikoreksi dan langsung di-ACC!';
        } else {
            $validated['status_approval'] = 'Menunggu';
            $validated['alasan_penolakan'] = null;
            $pesan = 'Perbaikan Data Aset berhasil dikirim! Menunggu pemeriksaan ulang Admin.';
        }

        $asset->update($validated);

        $this->recordLog('diperbarui', $validated['nama_aset']);

        return redirect()->route('assets.index')->with('success', $pesan);
    }

    public function approve(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('assets.index')->with('error', 'Akses Ditolak! Hanya Admin yang berwenang memvalidasi data.');
        }

        $asset = Asset::findOrFail($id);
        $action = $request->input('action', 'setujui');

        if ($action === 'setujui') {
            $asset->update([
                'status_approval'  => 'Disetujui',
                'alasan_penolakan' => null,
            ]);

            $namaDeskripsi = $asset->nama_aset ?? $asset->kode_aset ?? 'Aset ID ' . $id;
            $this->recordLog('divalidasi', $namaDeskripsi);

            return redirect()->route('assets.index')->with('success', 'Data Aset ' . $asset->kode_aset . ' Berhasil Di-ACC!');
        } else {
            $request->validate([
                'alasan_penolakan' => 'required|string|max:500'
            ]);

            $asset->update([
                'status_approval'  => 'Ditolak',
                'alasan_penolakan' => $request->input('alasan_penolakan')
            ]);

            $namaDeskripsi = $asset->nama_aset ?? $asset->kode_aset ?? 'Aset ID ' . $id;
            $this->recordLog('ditolak', $namaDeskripsi);

            return redirect()->route('assets.index')->with('success', 'Usulan Aset ' . $asset->kode_aset . ' telah ditolak dengan catatan.');
        }
    }

    public function bulkDelete(Request $request)
    {
        $ids = json_decode($request->ids ?? $request->selected_ids, true);

        if (!empty($ids)) {
            $query = Asset::whereIn('id', $ids);

            if (auth()->user()->role !== 'admin') {
                $query->where('user_id', auth()->id());
            }

            $deletedCount = $query->delete();

            $this->recordLog('dihapus', $deletedCount . ' Data Aset Masal');

            return redirect()->route('assets.index')->with('success', $deletedCount . ' Data aset berhasil dipindahkan ke arsip!');
        }

        return redirect()->route('assets.index')->with('error', 'Tidak ada aset yang dipilih!');
    }

    public function generateAssetCode($classification)
    {
        $prefix = 'AST';
        switch ($classification) {
            case 'Perangkat Keras': $prefix = 'PK'; break;
            case 'Perangkat Lunak': $prefix = 'PL'; break;
            case 'Data & Informasi': $prefix = 'DI'; break;
            case 'Sarana Pendukung': $prefix = 'SP'; break;
            case 'SDM & Pihak Ketiga': $prefix = 'PS'; break;
        }

        $lastAsset = Asset::withTrashed()
            ->where('kode_aset', 'LIKE', $prefix . '-%')
            ->orderByRaw("CAST(SUBSTRING_INDEX(kode_aset, '-', -1) AS UNSIGNED) DESC")
            ->first();

        $nextNumber = 1;
        if ($lastAsset) {
            $parts = explode('-', $lastAsset->kode_aset);
            $lastNum = end($parts);
            $nextNumber = intval($lastNum) + 1;
        }

        $generatedCode = $prefix . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return response()->json(['kode_aset' => $generatedCode]);
    }

    public function destroy(Asset $asset)
    {
        $user = auth()->user();

        if ($user->role !== 'admin' && $asset->user_id !== $user->id) {
            return redirect()->route('assets.index')->with('error', 'Anda tidak memiliki izin menghapus data aset ini.');
        }

        $namaAset = $asset->nama_aset;
        $asset->delete();

        $this->recordLog('dihapus', $namaAset);

        return redirect()->route('assets.index')->with('success', 'Data Aset ' . $asset->kode_aset . ' berhasil dipindahkan ke Arsip!');
    }

    public function restore($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('assets.index')->with('error', 'Akses ditolak!');
        }

        $asset = Asset::onlyTrashed()->findOrFail($id);
        $asset->restore();

        $this->recordLog('dipulihkan', $asset->nama_aset);

        return redirect()->route('assets.index', ['archived' => 1])->with('success', 'Aset TIK ' . $asset->kode_aset . ' berhasil dipulihkan dari Arsip!');
    }
}