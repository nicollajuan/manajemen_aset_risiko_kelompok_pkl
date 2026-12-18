<?php

namespace App\Exports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AssetExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $klasifikasi;

    public function __construct($klasifikasi = null)
    {
        $this->klasifikasi = $klasifikasi;
    }

    public function collection()
    {
        $query = Asset::whereNull('deleted_at');

        if ($this->klasifikasi) {
            $query->where('klasifikasi', $this->klasifikasi);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Kode Aset',
            'Nama Aset',
            'Klasifikasi',
            'Sub Klasifikasi',
            'Pemilik Aset',
            'Lokasi Aset',
            'Status Kondisi',
            'Kritikalitas',
            'Tahun',
            'Status Approval',
        ];
    }

    public function map($asset): array
    {
        return [
            $asset->kode_aset,
            $asset->nama_aset,
            $asset->klasifikasi,
            $asset->sub_klasifikasi,
            $asset->pemilik_aset ?? '-',
            $asset->lokasi_aset ?? '-',
            $asset->status_kondisi ?? '-',
            $asset->kritikalitas,
            $asset->tahun ?? '-',
            $asset->status_approval,
        ];
    }
}