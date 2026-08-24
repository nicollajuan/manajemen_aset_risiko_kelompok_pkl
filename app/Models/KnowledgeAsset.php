<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KnowledgeAsset extends Model
{
    use SoftDeletes;
    use HasFactory;

    // Mengizinkan semua field diisi kecuali ID
    protected $guarded = ['id'];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Aset TIK (Opsional)
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    // Relasi ke Risiko TIK (Opsional)
    public function risk()
    {
        return $this->belongsTo(Risk::class, 'risk_id');
    }
}