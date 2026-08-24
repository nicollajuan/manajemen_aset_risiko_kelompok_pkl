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
        'user_id',             // 🌟 Ditambahkan agar kepemilikan data tercatat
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
        'residual_risk',       // 🌟 Ditambahkan
        'status_residual',  
        
        // 🌟 Kolom Workflow Persetujuan BPMN
        'status_approval',
        'catatan_koreksi_admin',
    ];

    // Relasi ke Aset TIK Induk
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}