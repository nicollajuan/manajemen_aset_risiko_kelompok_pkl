<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KnowledgeAsset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KnowledgeAssetController extends Controller
{
    /**
     * Menampilkan daftar Aset Pengetahuan beserta statistik & Log Aktivitas Terbaru
     */
    /**
     * Menampilkan daftar Aset Pengetahuan beserta statistik & Log Aktivitas Terbaru
     */
    public function index(Request $request)
{
    $user = auth()->user();
    $showArchived = $request->has('archived') && $request->archived == 'true';

    // 1. Inisialisasi Query Aset Pengetahuan
    $query = KnowledgeAsset::query();

    // Mode Arsip
    if ($showArchived) {
        $query->onlyTrashed();
    }

    // 🔒 ISOLASI DATA BERDASARKAN HAK AKSES ROLE (SPBE/BSSN GUARDRAIL)
    if ($user->role !== 'admin') {
        // Jika akun 'user' (Unit Kerja / Coco):
        // Hanya tampilkan data yang dibuat oleh dirinya sendiri ATAU data publik yang sudah Divalidasi Admin
        $query->where(function ($q) use ($user) {
            $q->where('user_id', $user->id) // Data miliknya sendiri
              ->orWhere(function ($sub) {    // ATAU data user lain yang sudah resmi divalidasi publik
                  $sub->where('status_approval', 'Disetujui')
                      ->where('tingkat_aksesibilitas', 'Publik');
              });
        });
    }

    // Ambil Data dengan Paginasi
    $assets = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

    // 📊 Hitung Ringkasan Statistik (Disesuaikan dengan Hak Akses User)
    $statQuery = KnowledgeAsset::query();
    if ($user->role !== 'admin') {
        $statQuery->where('user_id', $user->id);
    }

    $totalExplicit = (clone $statQuery)->where('jenis_pengetahuan', 'Explicit')->count();
    $totalTacit    = (clone $statQuery)->where('jenis_pengetahuan', 'Tacit')->count();

    // 🕒 Query Riwayat Aktivitas Terbaru (Khusus Milik User Sendiri jika bukan Admin)
    $activityQuery = \Illuminate\Support\Facades\DB::table('activity_logs')
        ->where('modul', 'Knowledge Management');

    if ($user->role !== 'admin') {
        $activityQuery->where('user_id', $user->id);
    }

    $recentActivities = $activityQuery->orderBy('created_at', 'desc')->limit(5)->get();

    // Hitung Notifikasi Khusus User
    $rejectedCount = 0;
    $approvedCount = 0;

    if ($user->role !== 'admin') {
        $rejectedCount = KnowledgeAsset::where('user_id', $user->id)
            ->where('status_approval', 'Ditolak')
            ->count();

        $approvedCount = KnowledgeAsset::where('user_id', $user->id)
            ->where('status_approval', 'Disetujui')
            ->where('updated_at', '>=', now()->subHours(24))
            ->count();
    } else {
        // Khusus Admin: Hitung antrean usulan yang pending
        $pendingKmCount = KnowledgeAsset::where('status_approval', 'Menunggu')->count();
    }

    return view('knowledge.index', compact(
        'assets', 
        'totalExplicit', 
        'totalTacit', 
        'recentActivities', 
        'showArchived',
        'rejectedCount',
        'approvedCount'
    ));
}

    /**
     * Helper internal untuk mencatat aktivitas ke tabel activity_logs
     */
    private function recordLog($aksi, $deskripsi)
    {
        DB::table('activity_logs')->insert([
            'user_id'    => auth()->id(),
            'modul'      => 'Knowledge Management',
            'aksi'       => $aksi, // 'dibuat', 'diperbarui', 'divalidasi', 'ditolak', 'dihapus', 'dipulihkan'
            'deskripsi'  => $deskripsi,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Memproses Validasi (ACC / Tolak) Usulan oleh Admin (Tim Koordinasi SPBE)
     */
    public function approve(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('knowledge.index')->with('error', 'Akses Ditolak!');
        }

        $item = DB::table('knowledge_assets')->where('id', $id)->first();

        if (!$item) {
            return redirect()->route('knowledge.index')->with('error', 'Data Aset Pengetahuan tidak ditemukan.');
        }

        $action = $request->input('action');
        $statusApproval = ($action === 'tolak') ? 'Ditolak' : 'Disetujui';
        $statusAksiLog  = ($action === 'tolak') ? 'ditolak' : 'divalidasi';
        
        // 🌟 TANGKAP ALASAN PENOLAKAN JIKA ACTION = TOLAK
        $alasanPenolakan = ($action === 'tolak') ? $request->input('alasan_penolakan') : null;

        $pesanFlash = ($action === 'tolak') 
            ? 'Usulan Aset Pengetahuan ' . $item->kode_aset_km . ' telah ditolak dengan catatan revisi.' 
            : 'Aset Pengetahuan ' . $item->kode_aset_km . ' Berhasil Di-ACC!';

        DB::table('knowledge_assets')->where('id', $id)->update([
            'status_approval'  => $statusApproval,
            'alasan_penolakan' => $alasanPenolakan,
            'updated_at'       => now()
        ]);

        $this->recordLog($statusAksiLog, $item->nama_aset_pengetahuan);

        return redirect()->route('knowledge.index')->with('success', $pesanFlash);
    }

    /**
     * Menampilkan form tambah Aset Pengetahuan
     */
    public function create()
    {
        $tikAssets = DB::table('assets')->select('id', 'nama_aset')->get();
        $risks     = DB::table('risks')->select('id', 'kode_risiko', 'ancaman')->get();

        return view('knowledge.create', compact('tikAssets', 'risks'));
    }

    /**
     * Memproses penyimpanan Usulan / Data Aset Pengetahuan Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_aset_km'          => 'required|unique:knowledge_assets,kode_aset_km',
            'nama_aset_pengetahuan' => 'required|string|max:255',
            'jenis_pengetahuan'     => 'required|in:Tacit,Explicit',
            'kategori_pengetahuan'  => 'required|string',
            'unit_pemilik'          => 'required|string',
            'asset_id'              => 'nullable|exists:assets,id',
            'risk_id'               => 'nullable|exists:risks,id',
            'file_pengetahuan'      => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:10240', 
        ]);

        $repositoriLink = $request->lokasi_link_repositori;
        $mediaFormat    = $request->media_format;

        if ($request->hasFile('file_pengetahuan')) {
            $file           = $request->file('file_pengetahuan');
            $path           = $file->store('dokumen_knowledge', 'public'); 
            $repositoriLink = Storage::url($path); 
            
            if (empty($mediaFormat)) {
                $mediaFormat = strtoupper($file->getClientOriginalExtension()); 
            }
        }

        // Status approval otomatis Disetujui untuk Admin, Menunggu untuk Unit Kerja
        $statusApproval = (auth()->user()->role === 'admin') ? 'Disetujui' : 'Menunggu';
        $pesanFlash = (auth()->user()->role === 'admin') 
    ? 'Aset Pengetahuan baru berhasil ditambahkan dan langsung divalidasi!' 
    : 'Usulan Aset Pengetahuan berhasil dikirim! Menunggu pemeriksaan dan validasi Admin.';

        DB::table('knowledge_assets')->insert([
            'user_id'               => auth()->id(), 
            'asset_id'              => $request->asset_id,
            'risk_id'               => $request->risk_id,
            'kode_aset_km'          => $request->kode_aset_km,
            'nama_aset_pengetahuan' => $request->nama_aset_pengetahuan,
            'jenis_pengetahuan'     => $request->jenis_pengetahuan,
            'kategori_pengetahuan'  => $request->kategori_pengetahuan,
            'deskripsi_ringkas'     => $request->deskripsi_ringkas,
            'unit_pemilik'          => $request->unit_pemilik,
            'media_format'          => $mediaFormat,
            'lokasi_link_repositori' => $repositoriLink,
            'tingkat_aksesibilitas' => $request->tingkat_aksesibilitas ?? 'Internal',
            'status_approval'       => $statusApproval,
            'tanggal_pembaruan'     => $request->tanggal_pembaruan ?? now()->toDateString(),
            'created_at'            => now(),
            'updated_at'            => now(),
        ]);

        // CATAT LOG AKTIVITAS (dibuat)
        $this->recordLog('dibuat', $request->nama_aset_pengetahuan);

        return redirect()->route('knowledge.index')->with('success', $pesanFlash);
    }

    /**
     * Menampilkan form edit Aset Pengetahuan (Khusus Admin / Tim Koordinasi SPBE)
     */
    public function edit($id)
    {
        $asset = DB::table('knowledge_assets')->where('id', $id)->first();
        
        if (!$asset) {
            return redirect()->route('knowledge.index')->with('error', 'Aset Pengetahuan tidak ditemukan.');
        }

        $isAdmin = auth()->user()->role === 'admin';
        $isRejected = ($asset->status_approval === 'Ditolak');

        // 🌟 PERBAIKAN HAK AKSES: Tolak akses jika BUKAN Admin DAN statusnya BUKAN Ditolak
        if (!$isAdmin && !$isRejected) {
            return redirect()->route('knowledge.index')->with('error', 'Akses ditolak! Anda hanya dapat mengedit usulan yang berstatus Ditolak.');
        }

        $tikAssets = DB::table('assets')->select('id', 'nama_aset')->get();
        $risks     = DB::table('risks')->select('id', 'kode_risiko', 'ancaman')->get();

        return view('knowledge.edit', compact('asset', 'tikAssets', 'risks'));
    }

    /**
     * Memproses pembaruan data Aset Pengetahuan (Khusus Admin / Tim Koordinasi SPBE)
     */
    /**
     * Memproses pembaruan data Aset Pengetahuan
     */
    public function update(Request $request, $id)
    {
        $asset = DB::table('knowledge_assets')->where('id', $id)->first();

        if (!$asset) {
            return redirect()->route('knowledge.index')->with('error', 'Aset Pengetahuan tidak ditemukan.');
        }

        // 🌟 DEKLARASIKAN $isAdmin SEBELUM DIGUNAKAN
        $isAdmin = auth()->user()->role === 'admin';
        $isRejected = ($asset->status_approval === 'Ditolak');

        // Proteksi Hak Akses
        if (!$isAdmin && !$isRejected) {
            return redirect()->route('knowledge.index')->with('error', 'Tindakan ilegal! Anda tidak memiliki izin mengubah data ini.');
        }

        $request->validate([
            'kode_aset_km'          => 'required|string|max:255',
            'nama_aset_pengetahuan' => 'required|string|max:255',
            'jenis_pengetahuan'     => 'required|in:Tacit,Explicit',
            'kategori_pengetahuan'  => 'required|string',
            'unit_pemilik'          => 'required|string',
            'asset_id'              => 'nullable|exists:assets,id',
            'risk_id'               => 'nullable|exists:risks,id',
            'file_pengetahuan'      => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:10240',
        ]);

        $repositoriLink = $request->lokasi_link_repositori;
        $mediaFormat    = $request->media_format;

        if ($request->hasFile('file_pengetahuan')) {
            $file           = $request->file('file_pengetahuan');
            $path           = $file->store('dokumen_knowledge', 'public');
            $repositoriLink = Storage::url($path);
            
            if (empty($mediaFormat)) {
                $mediaFormat = strtoupper($file->getClientOriginalExtension());
            }
        }

        // 🌟 LOGIKA PENGEMBALIAN STATUS & RESET CATATAN REVISI
        $statusApproval  = $isAdmin ? $asset->status_approval : 'Menunggu';
        $alasanPenolakan = $isAdmin ? $asset->alasan_penolakan : null; // Reset alasan jika user yang edit

        DB::table('knowledge_assets')->where('id', $id)->update([
            'asset_id'              => $request->asset_id,
            'risk_id'               => $request->risk_id,
            'kode_aset_km'          => $request->kode_aset_km,
            'nama_aset_pengetahuan' => $request->nama_aset_pengetahuan,
            'jenis_pengetahuan'     => $request->jenis_pengetahuan,
            'kategori_pengetahuan'  => $request->kategori_pengetahuan,
            'deskripsi_ringkas'     => $request->deskripsi_ringkas,
            'unit_pemilik'          => $request->unit_pemilik,
            'media_format'          => $mediaFormat,
            'lokasi_link_repositori' => $repositoriLink,
            'tingkat_aksesibilitas' => $request->tingkat_aksesibilitas ?? 'Internal',
            'status_approval'       => $statusApproval,
            'alasan_penolakan'      => $alasanPenolakan,
            'tanggal_pembaruan'     => $request->tanggal_pembaruan ?? now()->toDateString(),
            'updated_at'            => now(),
        ]);

        // CATAT LOG AKTIVITAS
        $this->recordLog('diperbarui', $request->nama_aset_pengetahuan);

        $pesanFlash = $isAdmin 
            ? 'Aset Pengetahuan berhasil diperbarui!' 
            : 'Usulan Aset Pengetahuan berhasil diperbaiki dan dikirim kembali untuk validasi Admin!';

        return redirect()->route('knowledge.index')->with('success', $pesanFlash);
    }

    /**
     * Menampilkan seluruh halaman riwayat aktivitas dengan sistem Pagination
     */
    public function activityLogs()
    {
        $logs = DB::table('activity_logs')
            ->leftJoin('users', 'activity_logs.user_id', '=', 'users.id')
            ->select('activity_logs.*', 'users.name as nama_pengguna')
            ->where('activity_logs.modul', 'Knowledge Management')
            ->orderBy('activity_logs.created_at', 'desc')
            ->paginate(15); // Menampilkan 15 data per halaman

        return view('knowledge.logs', compact('logs'));
    }

    /**
     * Memproses hapus data Aset Pengetahuan (Khusus Admin / Tim Koordinasi SPBE)
     */
    public function destroy($id)
    {
        $asset = \App\Models\KnowledgeAsset::findOrFail($id);

        if (auth()->user()->role !== 'admin') {
            return redirect()->route('knowledge.index')->with('error', 'Akses ditolak! Unit Kerja tidak memiliki izin menghapus berkas dokumen repositori.');
        }

        $namaPengetahuan = $asset->nama_aset_pengetahuan;
        $asset->delete(); // Soft Delete

        // CATAT LOG AKTIVITAS (dihapus)
        $this->recordLog('dihapus', $namaPengetahuan);

        return redirect()->route('knowledge.index')->with('success', 'Aset Pengetahuan berhasil dipindahkan ke Arsip!');
    }

    /**
     * Memulihkan aset pengetahuan dari Arsip (Restore)
     */
    public function restore($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('knowledge.index')->with('error', 'Akses ditolak!');
        }

        $asset = \App\Models\KnowledgeAsset::onlyTrashed()->findOrFail($id);
        $asset->restore();

        // Catat Log
        $this->recordLog('dipulihkan', $asset->nama_aset_pengetahuan);

        return redirect()->route('knowledge.index')->with('success', 'Aset Pengetahuan ' . $asset->kode_aset_km . ' berhasil dipulihkan dari Arsip!');
    }

    /**
     * Menghapus aset pengetahuan secara permanen dari Database
     */
    public function forceDelete($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('knowledge.index')->with('error', 'Akses ditolak!');
        }

        $asset = \App\Models\KnowledgeAsset::onlyTrashed()->findOrFail($id);
        $nama = $asset->nama_aset_pengetahuan;
        $asset->forceDelete();

        // Catat Log
        $this->recordLog('dihapus_permanen', $nama);

        return redirect()->route('knowledge.index')->with('success', 'Aset Pengetahuan berhasil dihapus permanen.');
    }

    /**
     * Menghasilkan Kode Aset KM Otomatis (EXP-001 / TAC-001) via AJAX
     */
    public function generateKMCode($type)
    {
        $prefix    = ($type === 'Explicit') ? 'EXP' : 'TAC';
        $lastAsset = DB::table('knowledge_assets')
                        ->where('kode_aset_km', 'LIKE', $prefix . '-%')
                        ->orderBy('id', 'desc')
                        ->first();
                                    
        $nextNumber    = $lastAsset ? intval(substr($lastAsset->kode_aset_km, -3)) + 1 : 1;
        $generatedCode = $prefix . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return response()->json(['kode_aset_km' => $generatedCode]);
    }
}