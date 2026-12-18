<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Risk extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'user_id',
        'asset_id',
        'kode_risiko',
        'jenis_risiko',      
        'area_dampak',       
        'kontrol_teknis',    
        'ancaman',
        'kerawanan',
        'kategori_keamanan',
        'skor_dampak',
        'skor_kemungkinan',
        'nilai_inherent_risk',
        'level_risiko',
        'opsi_penanganan',
        'rencana_aksi',
        'keluaran',
        'target_implementasi',
        'penanggung_jawab',
        'residual_risk',
        'status_residual',  
        
        // Kolom Workflow Validasi Maker-Checker
        'status_approval',
        'alasan_penolakan',
        'catatan_koreksi_admin',
    ];

    // ==========================================
    // 🔗 RELASI ELOQUENT
    // ==========================================

    // Relasi ke Aset TIK Induk
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    // Relasi ke User Pengusul
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Repositori Pengetahuan (SOP/Mitigasi yang merujuk risiko ini)
    public function knowledgeAssets()
    {
        return $this->hasMany(KnowledgeAsset::class, 'risk_id');
    }

    // ==========================================
    // 🔍 QUERY SCOPES
    // ==========================================

    public function scopeApproved($query)
    {
        return $query->where('status_approval', 'Disetujui');
    }

    public function scopePending($query)
    {
        return $query->where('status_approval', 'Menunggu');
    }

    public function scopeHighRisk($query)
    {
        return $query->whereIn('level_risiko', ['Tinggi', 'Sangat Tinggi']);
    }
}