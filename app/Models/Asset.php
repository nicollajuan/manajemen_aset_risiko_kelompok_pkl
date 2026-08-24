<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kode_aset',
        'klasifikasi',
        'sub_klasifikasi',
        'nama_aset',
        'pemilik_aset',
        'status_kondisi',
        'lokasi_aset',
        'tahun',
        'tanggal_mulai_digunakan',
        'kritikalitas',
        'spesifikasi_hardware',
        'url_aplikasi',
        'ip_address',
        'os_server',
        'platform_aplikasi',
        'nomor_dokumen',
        'format_penyimpanan',
        'retensi_aset',
        'status_approval',
        'catatan_admin',
        'alasan_penolakan',
        'alasan_penghapusan',
    ];

    // Otomatis lampirkan atribut dinamis saat model dikonversi ke JSON/Array
    protected $appends = [
        'umur_aset', 
        'status_retensi_info', 
        'rekomendasi_peremajaan'
    ];

    // ==========================================
    // 🔗 RELASI ELOQUENT ANTAR-MODEL
    // ==========================================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function risks()
    {
        return $this->hasMany(Risk::class, 'asset_id');
    }

    public function knowledgeAssets()
    {
        return $this->hasMany(KnowledgeAsset::class, 'asset_id');
    }

    // ==========================================
    // ⚙️ LOGIKA SIKLUS HIDUP & COUNTDOWN RETENSI
    // ==========================================

    /**
     * 1. Hitung Umur Pakai Aset (Tahun Berjalan - Tahun Perolehan)
     */
    public function getUmurAsetAttribute()
    {
        if (!$this->tahun || $this->klasifikasi === 'SDM & Pihak Ketiga') {
            return '-';
        }

        $tahunSekarang = (int) date('Y');
        $umur = $tahunSekarang - (int) $this->tahun;

        if ($umur < 0) {
            return '0 Tahun (Baru)';
        } elseif ($umur === 0) {
            return 'Tahun Pertama (< 1 Thn)';
        }

        return $umur . ' Tahun';
    }

    /**
     * 2. Evaluasi Batas Masa Pakai & Rekomendasi Peremajaan
     * Standar Teknis:
     * - Hardware / Server: Maks. 5 Tahun
     * - Software: Maks. 4 Tahun (evaluasi lisensi & versi)
     * - Sarana Pendukung (Genset, UPS, AC): Maks. 8 Tahun
     */
    public function getRekomendasiPeremajaanAttribute()
    {
        if (!$this->tahun || in_array($this->klasifikasi, ['Data & Informasi', 'SDM & Pihak Ketiga'])) {
            return null;
        }

        $tahunSekarang = (int) date('Y');
        $umur = $tahunSekarang - (int) $this->tahun;
        $batasPakai = 5; // Default standar 5 tahun

        if ($this->klasifikasi === 'Sarana Pendukung') {
            $batasPakai = 8;
        } elseif ($this->klasifikasi === 'Perangkat Lunak') {
            $batasPakai = 4;
        }

        if ($umur > $batasPakai) {
            return [
                'status' => 'Lewat Batas Masa Pakai',
                'badge'  => 'bg-rose-100 text-rose-800 border-rose-200',
                'pesan'  => 'Telah melampaui batas standar (' . $batasPakai . ' Thn). Disarankan evaluasi/peremajaan.'
            ];
        } elseif ($umur === $batasPakai) {
            return [
                'status' => 'Mendekati Batas Akhir',
                'badge'  => 'bg-amber-100 text-amber-800 border-amber-200',
                'pesan'  => 'Mencapai batas usia pakai (' . $batasPakai . ' Thn).'
            ];
        }

        return [
            'status' => 'Masa Pakai Optimal',
            'badge'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'pesan'  => 'Kondisi umur operasional masih dalam batas wajar.'
        ];
    }

    /**
     * 3. Countdown Masa Retensi Visual (Khusus Data & Informasi)
     */
    public function getStatusRetensiInfoAttribute()
    {
        if ($this->klasifikasi !== 'Data & Informasi' || empty($this->retensi_aset)) {
            return null;
        }

        // Ekstrak angka durasi tahun (contoh: "5 Tahun", "3 Thn", "Permanen", dll.)
        preg_match('/\d+/', $this->retensi_aset, $matches);
        $durasiRetensi = isset($matches[0]) ? (int) $matches[0] : 0;

        if ($durasiRetensi === 0) {
            return [
                'countdown'   => 'Permanen',
                'sisa_tahun'  => 999,
                'status'      => 'Tidak Terbatas',
                'badge_color' => 'bg-sky-100 text-sky-800 border-sky-200',
                'siap_musnah' => false,
            ];
        }

        $tahunPerolehan = (int) ($this->tahun ?? date('Y'));
        $tahunKedaluwarsa = $tahunPerolehan + $durasiRetensi;
        $tahunSekarang = (int) date('Y');
        $sisaTahun = $tahunKedaluwarsa - $tahunSekarang;

        if ($sisaTahun < 0) {
            return [
                'countdown'   => 'Lewat ' . abs($sisaTahun) . ' Thn',
                'sisa_tahun'  => $sisaTahun,
                'status'      => 'Kedaluwarsa',
                'badge_color' => 'bg-rose-100 text-rose-800 border-rose-300 font-bold',
                'siap_musnah' => true,
            ];
        } elseif ($sisaTahun === 0) {
            return [
                'countdown'   => 'Habis Thn Ini (' . date('Y') . ')',
                'sisa_tahun'  => 0,
                'status'      => 'Jatuh Tempo',
                'badge_color' => 'bg-amber-100 text-amber-900 border-amber-300 font-bold',
                'siap_musnah' => true,
            ];
        } elseif ($sisaTahun === 1) {
            return [
                'countdown'   => 'Sisa 1 Tahun',
                'sisa_tahun'  => 1,
                'status'      => 'Mendekati Retensi',
                'badge_color' => 'bg-amber-50 text-amber-800 border-amber-200',
                'siap_musnah' => false,
            ];
        }

        return [
            'countdown'   => 'Sisa ' . $sisaTahun . ' Tahun',
            'sisa_tahun'  => $sisaTahun,
            'status'      => 'Aktif',
            'badge_color' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'siap_musnah' => false,
        ];
    }
}