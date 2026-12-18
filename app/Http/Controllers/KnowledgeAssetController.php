<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KnowledgeAsset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KnowledgeAssetExport; // Sesuaikan dengan class export Excel Anda jika ada

class KnowledgeAssetController extends Controller
{
    /**
     * Menampilkan daftar Aset Pengetahuan beserta statistik & Log Aktivitas Terbaru
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $showArchived = $request->has('archived') && $request->archived == 'true';

        // 1. Inisialisasi Query Aset Pengetahuan dengan Eager Loading Relasi
        $query = KnowledgeAsset::with(['asset', 'risk']);

        // Mode Arsip
        if ($showArchived) {
            $query->onlyTrashed();
        }

        // ISOLASI DATA BERDASARKAN HAK AKSES ROLE (SPBE Guardrail)
        if ($user->role !== 'admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere(function ($sub) {
                      $sub->where('status_approval', 'Disetujui')
                          ->where('tingkat_aksesibilitas', 'Publik');
                  });
            });
        }

        // Ambil Data dengan Paginasi
        $assets = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Hitung Ringkasan Statistik
        $statQuery = KnowledgeAsset::query();
        if ($user->role !== 'admin') {
            $statQuery->where('user_id', $user->id);
        }

        $totalExplicit = (clone $statQuery)->where('jenis_pengetahuan', 'Explicit')->count();
        $totalTacit    = (clone $statQuery)->where('jenis_pengetahuan', 'Tacit')->count();

        // Query Riwayat Aktivitas Terbaru
        $activityQuery = DB::table('activity_logs')
            ->where('modul', 'Knowledge Management');

        if ($user->role !== 'admin') {
            $activityQuery->where('user_id', $user->id);
        }

        $recentActivities = $activityQuery->orderBy('created_at', 'desc')->limit(5)->get();

        // Hitung Notifikasi Khusus User / Admin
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
            'aksi'       => $aksi, // 'dibuat', 'diperbarui', 'divalidasi', 'ditolak', 'dihapus', 'dipulihkan', 'export'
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
        
        // TANGKAP ALASAN PENOLAKAN JIKA ACTION = TOLAK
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
     * Mengunduh berkas fisik repositori pengetahuan
     */
    public function downloadFile($id)
    {
        $asset = DB::table('knowledge_assets')->where('id', $id)->first();

        if (!$asset || empty($asset->lokasi_link_repositori)) {
            return back()->with('error', 'Tautan atau berkas repositori tidak ditemukan.');
        }

        $link = trim($asset->lokasi_link_repositori);

        // 1. Jika berupa URL Web / Tautan Eksternal (http, https, www)
        if (str_starts_with($link, 'http://') || str_starts_with($link, 'https://')) {
            return redirect()->away($link);
        }

        if (str_starts_with($link, 'www.')) {
            return redirect()->away('https://' . $link);
        }

        // 2. Jika berupa File Fisik Terunggah di Storage Lokal
        $filePath = str_replace('/storage/', '', $link);

        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->response($filePath);
        }

        return back()->with('error', 'Berkas fisik tidak ditemukan di server.');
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
     * Menampilkan form edit Aset Pengetahuan
     */
    public function edit($id)
    {
        $asset = DB::table('knowledge_assets')->where('id', $id)->first();
        
        if (!$asset) {
            return redirect()->route('knowledge.index')->with('error', 'Aset Pengetahuan tidak ditemukan.');
        }

        $isAdmin = auth()->user()->role === 'admin';
        $isRejected = ($asset->status_approval === 'Ditolak');

        // Proteksi Akses: Tolak jika BUKAN Admin DAN statusnya BUKAN Ditolak
        if (!$isAdmin && !$isRejected) {
            return redirect()->route('knowledge.index')->with('error', 'Akses ditolak! Anda hanya dapat mengedit usulan yang berstatus Ditolak.');
        }

        $tikAssets = DB::table('assets')->select('id', 'nama_aset')->get();
        $risks     = DB::table('risks')->select('id', 'kode_risiko', 'ancaman')->get();

        return view('knowledge.edit', compact('asset', 'tikAssets', 'risks'));
    }

    /**
     * Memproses pembaruan data Aset Pengetahuan
     */
    public function update(Request $request, $id)
    {
        $asset = DB::table('knowledge_assets')->where('id', $id)->first();

        if (!$asset) {
            return redirect()->route('knowledge.index')->with('error', 'Aset Pengetahuan tidak ditemukan.');
        }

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

        // LOGIKA PENGEMBALIAN STATUS & RESET CATATAN REVISI
        $statusApproval  = $isAdmin ? $asset->status_approval : 'Menunggu';
        $alasanPenolakan = $isAdmin ? $asset->alasan_penolakan : null;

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
     * Menampilkan halaman riwayat aktivitas (Log)
     */
    public function activityLogs()
    {
        $logs = DB::table('activity_logs')
            ->leftJoin('users', 'activity_logs.user_id', '=', 'users.id')
            ->select('activity_logs.*', 'users.name as nama_pengguna')
            ->where('activity_logs.modul', 'Knowledge Management')
            ->orderBy('activity_logs.created_at', 'desc')
            ->paginate(15);

        return view('knowledge.logs', compact('logs'));
    }

    /**
     * Memproses hapus sementara (Soft Delete) data Aset Pengetahuan
     */
    public function destroy($id)
    {
        $asset = KnowledgeAsset::findOrFail($id);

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

        $asset = KnowledgeAsset::onlyTrashed()->findOrFail($id);
        $asset->restore();

        $this->recordLog('dipulihkan', $asset->nama_aset_pengetahuan);

        return redirect()->route('knowledge.index')->with('success', 'Aset Pengetahuan ' . $asset->kode_aset_km . ' berhasil dipulihkan dari Arsip!');
    }

    /**
     * Menghapus aset pengetahuan secara permanen dari Database
     */
    public function forceDelete(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('knowledge.index')->with('error', 'Akses ditolak!');
        }

        $request->validate([
            'nomor_bap'          => 'required|string|max:255',
            'alasan_pemusnahan'  => 'required|string|max:1000',
        ]);

        $asset = KnowledgeAsset::onlyTrashed()->findOrFail($id);
        $nama = $asset->nama_aset_pengetahuan;
        $kode = $asset->kode_aset_km;

        // Hapus fisik file jika ada di storage
        if ($asset->lokasi_link_repositori && Storage::disk('public')->exists(str_replace('/storage/', '', $asset->lokasi_link_repositori))) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $asset->lokasi_link_repositori));
        }

        $asset->forceDelete();

        // Catat log lengkap beserta BAP
        $logDeskripsi = "Pemusnahan permanen aset [{$kode} - {$nama}] berdasarkan BAP: {$request->nomor_bap}. Alasan: {$request->alasan_pemusnahan}";
        $this->recordLog('dihapus_permanen', $logDeskripsi);

        return redirect()->route('knowledge.index', ['archived' => 'true'])->with('success', "Aset Pengetahuan {$kode} berhasil dimusnahkan secara permanen.");
    }

    /**
     * Mengunduh / Menampilkan Pratinjau Laporan Register Aset Pengetahuan (PDF)
     */
    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $jenisFilter = $request->input('jenis');

        $query = KnowledgeAsset::with(['asset', 'risk']);

        // Isolasi Akses Non-Admin
        if ($user->role !== 'admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere(function ($sub) {
                      $sub->where('status_approval', 'Disetujui')
                          ->where('tingkat_aksesibilitas', 'Publik');
                  });
            });
        }

        // Filter Jenis Pengetahuan jika dipilih
        if (!empty($jenisFilter)) {
            $query->where('jenis_pengetahuan', $jenisFilter);
        }

        $assets = $query->orderBy('created_at', 'desc')->get();

        // Catat Log Aktivitas Cetak Laporan
        $this->recordLog('export', 'Cetak Dokumen Register Aset Pengetahuan (PDF)');

        // Stream view PDF (resources/views/knowledge/pdf.blade.php)
        $pdf = Pdf::loadView('knowledge.pdf', [
            'assets' => $assets,
            'jenis'  => $jenisFilter
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Register_Aset_Pengetahuan_SPBE_' . date('Ymd_His') . '.pdf');
    }

    /**
     * Mengunduh Laporan Register Aset Pengetahuan (Excel)
     */
    public function exportExcel(Request $request)
    {
        $this->recordLog('export', 'Export File Excel Register Aset Pengetahuan');

        if (class_exists(KnowledgeAssetExport::class)) {
            return Excel::download(new KnowledgeAssetExport($request->input('jenis')), 'Register_Aset_Pengetahuan_SPBE_' . date('Ymd_His') . '.xlsx');
        }

        return back()->with('error', 'Class KnowledgeAssetExport belum dikonfigurasi.');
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