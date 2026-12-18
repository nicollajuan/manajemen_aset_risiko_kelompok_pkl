<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MasterKlasifikasi;
use App\Models\MasterSubKlasifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\AssetExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\IOFactory;

class AssetController extends Controller
{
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

    // ------------------------------------------------------------------------
    // HELPER PRIVATE UNTUK IMPOR EXCEL
    // ------------------------------------------------------------------------

    /**
     * Membaca nilai sel Excel dengan aman.
     * Mengatasi sel yang berisi formula/rumus agar mengembalikan hasil kalkulasi,
     * bukan string teks rumus mentah.
     */
    private function getVal($sheet, $cell)
    {
        $c = $sheet->getCell($cell);
        if (!$c) return null;

        $val = null;

        if ($c->isFormula()) {
            try {
                // Ambil nilai hasil kalkulasi rumus
                $val = $c->getCalculatedValue();
            } catch (\Throwable $e) {
                // Jika rumus terlalu kompleks (misal fungsi LET / IFS), ambil nilai tersimpan
                $val = $c->getOldCalculatedValue();
            }

            // Jika hasil getCalculatedValue masih berupa string rumus atau error (#N/A)
            if (is_string($val) && (str_starts_with($val, '=') || str_starts_with($val, '#') || empty($val))) {
                $val = $c->getOldCalculatedValue();
            }
        } else {
            $val = $c->getValue();
        }

        $val = trim((string) $val);

        // Jika hasilnya masih berupa formula atau error Excel, kembalikan null
        if (str_starts_with($val, '=') || str_starts_with($val, '#')) {
            return null;
        }

        return $val;
    }

    /**
     * Memastikan nilai kritikalitas yang disimpan hanya bernilai (Rendah, Sedang, Tinggi)
     */
    private function sanitizeKritikalitas(?string $val): string
    {
        if (empty($val)) return 'Rendah';

        $val = trim($val);
        if ($val === 'Strategis') return 'Tinggi';
        if (in_array($val, ['Rendah', 'Sedang', 'Tinggi'])) return $val;

        return 'Rendah';
    }

    // ------------------------------------------------------------------------
    // FITUR EXPORT & IMPORT LAPORAN
    // ------------------------------------------------------------------------

    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ], [
            'excel_file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'excel_file.mimes' => 'Format file harus berupa .xlsx, .xls, atau .csv',
            'excel_file.max' => 'Ukuran file maksimal adalah 10 MB.',
        ]);

        try {
            $file = $request->file('excel_file');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $importedCount = 0;

            foreach ($spreadsheet->getSheetNames() as $sheetName) {
                $lowerSheet = strtolower($sheetName);
                
                // Lewati sheet ringkasan/peta risiko/list referensi
                if (str_contains($lowerSheet, 'ringkasan') || 
                    str_contains($lowerSheet, 'peta') || 
                    str_contains($lowerSheet, 'definisi') || 
                    str_contains($lowerSheet, 'list') || 
                    str_contains($lowerSheet, 'kategori se')) {
                    continue;
                }

                // Tentukan Klasifikasi berdasarkan Nama Sheet Excel
                $klasifikasi = null;
                if (str_contains($lowerSheet, 'data')) {
                    $klasifikasi = 'Data & Informasi';
                } elseif (str_contains($lowerSheet, 'lunak')) {
                    $klasifikasi = 'Perangkat Lunak';
                } elseif (str_contains($lowerSheet, 'keras')) {
                    $klasifikasi = 'Perangkat Keras';
                } elseif (str_contains($lowerSheet, 'sarana')) {
                    $klasifikasi = 'Sarana Pendukung';
                } elseif (str_contains($lowerSheet, 'sdm') || str_contains($lowerSheet, 'pihak')) {
                    $klasifikasi = 'SDM & Pihak Ketiga';
                }
                

                if (!$klasifikasi) continue;

                $sheet = $spreadsheet->getSheetByName($sheetName);
                $highestRow = $sheet->getHighestRow();

                // Cek apakah ini File Risk Register atau File Daftar Inventaris Aset
                $headerTitle = $this->getVal($sheet, "D2");
                $isRiskRegister = str_contains(strtolower((string) $headerTitle), 'register risiko');

                // Mulai membaca dari baris ke-7
                for ($row = 7; $row <= $highestRow; $row++) {
                    $kodeAset = $this->getVal($sheet, "A{$row}");

                    // Abaikan jika kode aset kosong atau memuat rumus error #N/A
                    if (empty($kodeAset) || str_starts_with($kodeAset, '#')) continue;

                    // JIKA FILE ADALAH RISK REGISTER
                    if ($isRiskRegister) {
                        $namaAset = $this->getVal($sheet, "C{$row}");
                        if (empty($namaAset)) continue;

                        $data = [
                            'klasifikasi' => $klasifikasi,
                            'sub_klasifikasi' => '-',
                            'nama_aset' => $namaAset,
                            'spesifikasi_hardware' => $this->getVal($sheet, "D{$row}"), // Ancaman
                            'user_id' => auth()->id(),
                            'status_approval' => auth()->user()->role === 'admin' ? 'Disetujui' : 'Menunggu',
                            'kritikalitas' => $this->sanitizeKritikalitas($this->getVal($sheet, "M{$row}")),
                        ];
                    } 
                    // JIKA FILE ADALAH DAFTAR INVENTARIS ASET 2026
                    else {
                        $subKlasifikasi = $this->getVal($sheet, "B{$row}");
                        $namaAset = $this->getVal($sheet, "C{$row}");

                        if (empty($namaAset)) continue;

                        $tahunVal = $this->getVal($sheet, "E{$row}");
                        $tahunInt = is_numeric($tahunVal) ? intval($tahunVal) : date('Y');

                        $data = [
                            'klasifikasi' => $klasifikasi,
                            'sub_klasifikasi' => $subKlasifikasi ?: '-',
                            'nama_aset' => $namaAset,
                            'user_id' => auth()->id(),
                            'status_approval' => auth()->user()->role === 'admin' ? 'Disetujui' : 'Menunggu',
                        ];

                        if ($klasifikasi === 'Perangkat Keras') {
                            $data['spesifikasi_hardware'] = $this->getVal($sheet, "D{$row}");
                            $data['tahun'] = $tahunInt;
                            $data['lokasi_aset'] = $this->getVal($sheet, "F{$row}");
                            $data['pemilik_aset'] = $this->getVal($sheet, "G{$row}") ?: 'Diskominfo';
                            $data['status_kondisi'] = $this->getVal($sheet, "H{$row}") ?: 'Layak';
                            $data['param_kategori_fisik'] = $this->getVal($sheet, "I{$row}");
                            $data['kritikalitas'] = $this->sanitizeKritikalitas($this->getVal($sheet, "J{$row}"));
                        } elseif ($klasifikasi === 'Perangkat Lunak') {
                            $tahunPl = $this->getVal($sheet, "D{$row}");
                            $data['tahun'] = is_numeric($tahunPl) ? intval($tahunPl) : date('Y');
                            $data['spesifikasi_hardware'] = $this->getVal($sheet, "E{$row}");
                            $data['url_aplikasi'] = $this->getVal($sheet, "F{$row}");
                            $data['ip_address'] = $this->getVal($sheet, "G{$row}");
                            $data['platform_aplikasi'] = $this->getVal($sheet, "I{$row}");
                            $data['os_server'] = $this->getVal($sheet, "J{$row}");
                            $data['pemilik_aset'] = $this->getVal($sheet, "K{$row}") ?: 'Diskominfo';
                            $data['nomor_dokumen'] =$this->getVal($sheet, "L{$row}");
                            $data['format_penyimpanan'] =$this->getVal($sheet, "M{$row}");
                            $data['status_kondisi'] =$this->getVal($sheet, "N{$row}") ?: 'Aktif';
                            $data['param_kategori_se'] =$this->getVal($sheet, "O{$row}");
                            $data['kritikalitas'] = $this->sanitizeKritikalitas($this->getVal($sheet, "P{$row}"));
                        } elseif ($klasifikasi === 'Data & Informasi') {
                            $data['nomor_dokumen'] =$this->getVal($sheet, "D{$row}");
                            $data['tahun'] =$tahunInt;
                            $data['status_kondisi'] =$this->getVal($sheet, "F{$row}") ?: 'Draft';
                            $data['lokasi_aset'] =$this->getVal($sheet, "G{$row}");
                            $data['format_penyimpanan'] =$this->getVal($sheet, "H{$row}");
                            $data['pemilik_aset'] =$this->getVal($sheet, "I{$row}") ?: 'Diskominfo';
                            $data['retensi_aset'] =$this->getVal($sheet, "J{$row}");
                            $data['kritikalitas'] = $this->sanitizeKritikalitas($this->getVal($sheet, "N{$row}"));
                        } elseif ($klasifikasi === 'Sarana Pendukung') {
                            $data['spesifikasi_hardware'] =$this->getVal($sheet, "D{$row}");
                            $data['tahun'] =$tahunInt;
                            $data['lokasi_aset'] =$this->getVal($sheet, "F{$row}");
                            $data['pemilik_aset'] =$this->getVal($sheet, "G{$row}") ?: 'Diskominfo';
                            $data['status_kondisi'] =$this->getVal($sheet, "H{$row}") ?: 'Layak';
                            $data['param_kategori_sarana'] =$this->getVal($sheet, "I{$row}");
                            $data['kritikalitas'] = $this->sanitizeKritikalitas($this->getVal($sheet, "J{$row}"));
                        } elseif ($klasifikasi === 'SDM & Pihak Ketiga') {
                            $data['os_server'] =$this->getVal($sheet, "D{$row}");
                            $data['nomor_dokumen'] =$this->getVal($sheet, "E{$row}");
                            $data['url_aplikasi'] =$this->getVal($sheet, "F{$row}");
                            $data['pemilik_aset'] =$this->getVal($sheet, "G{$row}") ?: 'Diskominfo';
                            $data['format_penyimpanan'] =$this->getVal($sheet, "H{$row}");
                        }
                    }

                    // Simpan atau perbarui data ke database
                    // Cek juga data aset yang berada di dalam Soft Deletes (Arsip)
$asset = Asset::withTrashed()->where('kode_aset', $kodeAset)->first();

if ($asset) {
    // Jika data sebelumnya pernah dihapus (diarsip), pulihkan kembali dan perbarui isinya
    if ($asset->trashed()) {
        $asset->restore();
    }
    $asset->update($data);
} else {
    // Jika benar-benar data baru, buat data baru
    Asset::create(array_merge($data, ['kode_aset' => $kodeAset]));
}

                    $importedCount++;
                }
            }
            

            if ($importedCount > 0) {
            $this->recordLog('diimpor', "Mengimpor {$importedCount} data aset TIK dari file Excel");
        }

        return redirect()->route('assets.index')->with('success', "Berhasil mengimpor {$importedCount} data aset TIK dari file Excel.");
    } catch (\Exception $e) {
        return redirect()->route('assets.index')->with('error', "Gagal mengimpor file Excel: " . $e->getMessage());
    }
}

    public function exportExcel(Request $request)
    {
        $klasifikasi =$request->input('klasifikasi');
        return Excel::download(new AssetExport($klasifikasi), 'Laporan_Aset_TIK_' . date('Ymd_His') . '.xlsx');
    }

    /**
     * Menampilkan Pratinjau PDF langsung di browser (Stream)
     * Menggunakan view `assets.pdf` yang sudah kamu buat.
     */
    public function exportPdf(Request $request)
    {
        $klasifikasi = $request->input('klasifikasi');$query = Asset::whereNull('deleted_at');

        // Menyaring klasifikasi jika ada filter
        if ($klasifikasi) {
            $query->where('klasifikasi',$klasifikasi);
        }

        // Ambil data aset yang sudah disetujui atau milik user aktif
        if (auth()->user()->role !== 'admin') {
            $query->where(function ($q) {$q->where('user_id', auth()->id())
                  ->orWhere('status_approval', 'Disetujui');
            });
        }

        $assets =$query->orderBy('created_at', 'desc')->get();

        // Render langsung ke view `assets.pdf` dengan orientasi landscape
        $pdf = Pdf::loadView('assets.pdf', compact('assets', 'klasifikasi'))
                  ->setPaper('a4', 'landscape');

        // Menggunakan stream agar tampil di browser tanpa unduh otomatis
        return $pdf->stream('Laporan_Aset_TIK_' . date('Ymd_His') . '.pdf');
    }

    /**
     * Alternatif Preview jika dipanggil lewat Modal / iframe
     */
    public function previewPdf(Request $request)
    {
        return $this->exportPdf($request);
    }

    // ------------------------------------------------------------------------
    // CRUD & PENGELOLAAN DATA ASET
    // ------------------------------------------------------------------------

    public function index(Request $request)
    {
        $user = auth()->user();$showArchived = $request->has('archived') &&$request->archived == 1;

        $query = Asset::query();

        if ($showArchived) {$query->onlyTrashed();
        }

        // Non-Admin hanya melihat data miliknya ATAU data yang Disetujui
        if ($user->role !== 'admin') {$query->where(function ($q) use ($user) {
                $q->where('user_id',$user->id)
                  ->orWhere('status_approval', 'Disetujui');
            });
        }

        if ($request->filled('search')) {
            $search =$request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_aset', 'like', "\%{$search}%")
                  ->orWhere('kode_aset', 'like', "%{$search}%")
                  ->orWhere('pemilik_aset', 'like', "%{$search}%")
                  ->orWhere('klasifikasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('klasifikasi')) {
            $query->where('klasifikasi',$request->klasifikasi);
        }

        $assets =$query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Statistik Ringkasan
        $statQuery = Asset::query();
        if ($user->role !== 'admin') {
            $statQuery->where('user_id',$user->id);
        }
        $totalAset     = (clone$statQuery)->count();
        $totalHardware = (clone$statQuery)->where('klasifikasi', 'Perangkat Keras')->count();
        $totalSoftware = (clone$statQuery)->where('klasifikasi', 'Perangkat Lunak')->count();

        // Riwayat Aktivitas
        $activityQuery = DB::table('activity_logs')->where('modul', 'Asset Management');
        if ($user->role !== 'admin') {
            $activityQuery->where('user_id',$user->id);
        }
        $recentActivities =$activityQuery->orderBy('created_at', 'desc')->limit(5)->get();

        $rejectedCount = 0;
        $approvedCount = 0;
        if ($user->role !== 'admin') {
            $rejectedCount = Asset::where('user_id',$user->id)->where('status_approval', 'Ditolak')->count();
            $approvedCount = Asset::where('user_id',$user->id)->where('status_approval', 'Disetujui')->where('updated_at', '>=', now()->subHours(24))->count();
        }

        return view('assets.index', compact(
            'assets', 'totalAset', 'totalHardware', 'totalSoftware', 
            'recentActivities', 'showArchived', 'rejectedCount', 'approvedCount'
        ));
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated =$request->validate([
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
            
            // Field Spesifikasi
            'spesifikasi_hardware'    => 'nullable|string',
            'spesifikasi_sarana'      => 'nullable|string',
            'url_aplikasi'            => 'nullable|string',
            'ip_address'              => 'nullable|string',
            'os_server'               => 'nullable|string',
            'platform_aplikasi'       => 'nullable|string',
            'lokasi_hosting'          => 'nullable|string',
            'pic_pengelola'           => 'nullable|string',
            'deskripsi_aplikasi'      => 'nullable|string',
            'nomor_dokumen'           => 'nullable|string',
            'format_penyimpanan'      => 'nullable|string',
            'retensi_aset'            => 'nullable|string',
            
            // Field SDM & Pihak Ketiga
            'status_personil'         => 'nullable|string',
            'nip_nib'                 => 'nullable|string',
            'unit_kerja_sdm'          => 'nullable|string',
            'jabatan_sdm'             => 'nullable|string',
            'tugas_sdm'               => 'nullable|string',
        ]);

        $validated['pemilik_aset']   =$validated['pemilik_aset'] ?? '-';
        $validated['lokasi_aset']    =$validated['lokasi_aset'] ?? '-';
        $validated['status_kondisi'] =$validated['status_kondisi'] ?? '-';
        $validated['tahun']          =$validated['tahun'] ?? date('Y');
        $validated['user_id']        =$user->id;

        // Validasi Maker-Checker
        if ($user->role === 'admin') {
            $validated['status_approval'] = 'Disetujui';$pesan = 'Data Aset berhasil ditambahkan dan langsung aktif!';
        } else {
            $validated['status_approval'] = 'Menunggu';$pesan = 'Usulan Aset berhasil disimpan! Menunggu pemeriksaan dan validasi Tim SPBE.';
        }

        Asset::create($validated);
        $this->recordLog('dibuat',$validated['nama_aset']);

        return redirect()->route('assets.index')->with('success', $pesan);
    }

    public function edit(Asset $asset)
    {
        $user = auth()->user();
        $isAdmin =$user->role === 'admin';
        $isRejected = ($asset->status_approval === 'Ditolak');

        if (!$isAdmin && !$isRejected && $asset->user_id !==$user->id) {
            return redirect()->route('assets.index')->with('error', 'Akses ditolak! Anda hanya dapat merevisi data usulan yang ditolak.');
        }

        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, Asset$asset)
    {
        $user = auth()->user();
        $isAdmin =$user->role === 'admin';
        $isRejected = ($asset->status_approval === 'Ditolak');

        if (!$isAdmin && !$isRejected && $asset->user_id !==$user->id) {
            return redirect()->route('assets.index')->with('error', 'Tindakan ilegal! Anda tidak memiliki izin mengubah data ini.');
        }

        $validated =$request->validate([
            'kode_aset'               => 'required|string|max:255|unique:assets,kode_aset,' . $asset->id,
            'klasifikasi'             => 'required|string',
            'sub_klasifikasi'         => 'required|string',
            'nama_aset'               => 'required|string|max:255',
            'pemilik_aset'            => 'nullable|string',
            'status_kondisi'          => 'nullable|string',
            'lokasi_aset'             => 'nullable|string',
            'tahun'                   => 'nullable|integer',
            'tanggal_mulai_digunakan' => 'nullable|date',
            'kritikalitas'            => 'required|string',
            
            // Field Spesifikasi
            'spesifikasi_hardware'    => 'nullable|string',
            'spesifikasi_sarana'      => 'nullable|string',
            'url_aplikasi'            => 'nullable|string',
            'ip_address'              => 'nullable|string',
            'os_server'               => 'nullable|string',
            'platform_aplikasi'       => 'nullable|string',
            'lokasi_hosting'          => 'nullable|string',
            'pic_pengelola'           => 'nullable|string',
            'deskripsi_aplikasi'      => 'nullable|string',
            'nomor_dokumen'           => 'nullable|string',
            'format_penyimpanan'      => 'nullable|string',
            'retensi_aset'            => 'nullable|string',
            
            // Field SDM & Pihak Ketiga
            'status_personil'         => 'nullable|string',
            'nip_nib'                 => 'nullable|string',
            'unit_kerja_sdm'          => 'nullable|string',
            'jabatan_sdm'             => 'nullable|string',
            'tugas_sdm'               => 'nullable|string',
        ]);

        $validated['pemilik_aset']   =$validated['pemilik_aset'] ?? '-';
        $validated['lokasi_aset']    =$validated['lokasi_aset'] ?? '-';
        $validated['status_kondisi'] =$validated['status_kondisi'] ?? '-';
        $validated['tahun']          =$validated['tahun'] ?? date('Y');

        if ($isAdmin) {
            $validated['status_approval'] = 'Disetujui';$validated['alasan_penolakan'] = null;
            $pesan = 'Data Aset berhasil diperbarui!';
        } else {
            $validated['status_approval'] = 'Menunggu';$validated['alasan_penolakan'] = null;
            $pesan = 'Perbaikan usulan aset berhasil dikirim kembali ke antrean validasi Admin.';
        }

        $asset->update($validated);
        $this->recordLog('diperbarui',$validated['nama_aset']);

        return redirect()->route('assets.index')->with('success', $pesan);
    }

    public function approve(Request $request,$id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('assets.index')->with('error', 'Akses Ditolak! Hanya Tim Pengelola SPBE yang dapat memvalidasi.');
        }

        $asset = Asset::findOrFail($id);
        $action =$request->input('action', 'setujui');

        if ($action === 'setujui') {$asset->update([
                'status_approval'  => 'Disetujui',
                'alasan_penolakan' => null,
            ]);

            $this->recordLog('divalidasi', 'Aset TIK ' . $asset->kode_aset . ' (' .$asset->nama_aset . ')');

            return redirect()->route('assets.index')->with('success', 'Aset ' . $asset->kode_aset . ' (' .$asset->nama_aset . ') berhasil di-ACC dan disetujui!');
        } else {
            $request->validate([
                'alasan_penolakan' => 'required|string|max:500'
            ]);

            $asset->update([
                'status_approval'  => 'Ditolak',
                'alasan_penolakan' => $request->input('alasan_penolakan')
            ]);

            $this->recordLog('ditolak', 'Aset TIK ' . $asset->kode_aset . ' (' .$asset->nama_aset . ')');

            return redirect()->route('assets.index')->with('success', 'Aset ' . $asset->kode_aset . ' telah ditolak dengan catatan revisi.');
        }
    }

    public function generateAssetCode($classification)
    {
        $prefix = 'AST';
        switch ($classification) {
            case 'Perangkat Keras': $prefix = 'PK'; break;
            case 'Perangkat Lunak': $prefix = 'PL'; break;
            case 'Data & Informasi': $prefix = 'DI'; break;
            case 'Sarana Pendukung': $prefix = 'SP'; break;
            case 'SDM & Pihak Ketiga': $prefix = 'SDM'; break;
        }

        $lastAsset = Asset::withTrashed()
            ->where('kode_aset', 'LIKE', $prefix . '-%')
            ->orderByRaw("CAST(SUBSTRING_INDEX(kode_aset, '-', -1) AS UNSIGNED) DESC")
            ->first();

        $nextNumber = 1;
        if ($lastAsset) {
            $parts = explode('-',$lastAsset->kode_aset);
            $nextNumber = intval(end($parts)) + 1;
        }

        $generatedCode = $prefix . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        return response()->json(['kode_aset' => $generatedCode]);
    }

    public function destroy(Asset $asset)
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && $asset->user_id !==$user->id) {
            return redirect()->route('assets.index')->with('error', 'Akses ditolak!');
        }

        $namaAset =$asset->nama_aset;
        $asset->delete();
        $this->recordLog('diarsipkan',$namaAset);

        return redirect()->route('assets.index')->with('success', 'Aset ' . $asset->kode_aset . ' berhasil dipindahkan ke daftar arsip!');
    }

    public function bulkDelete(Request $request)
    {
        $ids = json_decode($request->ids ?? $request->selected_ids, true);

        if (!empty($ids)) {
            $query = Asset::whereIn('id',$ids);

            if (auth()->user()->role !== 'admin') {
                $query->where('user_id', auth()->id());
            }

            $deletedCount =$query->delete();
            $this->recordLog('dihapus',$deletedCount . ' Data Aset TIK Masal');

            return redirect()->route('assets.index')->with('success', $deletedCount . ' data aset berhasil dipindahkan ke arsip!');
        }

        return redirect()->route('assets.index')->with('error', 'Tidak ada data aset yang dipilih!');
    }

    public function forceDestroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('assets.index')->with('error', 'Akses Ditolak! Hanya Admin Tim SPBE yang berwenang memusnahkan aset secara permanen.');
        }

        $asset = Asset::onlyTrashed()->findOrFail($id);$namaAset = $asset->nama_aset . ' (' .$asset->kode_aset . ')';

        $asset->forceDelete();
        $this->recordLog('dimusnahkan', 'Pemusnahan permanen aset: ' .$namaAset);

        return redirect()->route('assets.index', ['archived' => 1])->with('success', 'Aset ' . $namaAset . ' telah dimusnahkan secara permanen dari sistem basis data!');
    }

    public function restore($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('assets.index')->with('error', 'Akses ditolak!');
        }

        $asset = Asset::onlyTrashed()->findOrFail($id);$asset->restore();
        $this->recordLog('dipulihkan',$asset->nama_aset);

        return redirect()->route('assets.index', ['archived' => 1])->with('success', 'Aset TIK ' . $asset->kode_aset . ' berhasil dipulihkan dari arsip!');
    }
    public function bulkForceDestroy(Request $request)
    {
        $ids = json_decode($request->ids, true);

        if (!empty($ids)) {
            // Ambil data dari daftar yang berada di dalam Soft Deletes (Arsip)
            $assets = Asset::onlyTrashed()->whereIn('id', $ids)->get();

            foreach ($assets as $asset) {
                // Catat log pemusnahan menggunakan helper recordLog
                $this->recordLog(
                    'dimusnahkan', 
                    "Pemusnahan permanen massal aset: '{$asset->nama_aset}' ({$asset->kode_aset})"
                );

                // Hapus permanen dari basis data
                $asset->forceDelete();
            }

            return redirect()->route('assets.index', ['archived' => 1])
                ->with('success', count($assets) . ' data aset berhasil dimusnahkan secara permanen.');
        }

        return redirect()->route('assets.index', ['archived' => 1])
            ->with('error', 'Tidak ada data aset yang dipilih untuk dimusnahkan.');
    }
}