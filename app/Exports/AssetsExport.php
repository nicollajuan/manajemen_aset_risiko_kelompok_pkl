namespace App\Exports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AssetsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Mengambil data aset yang belum di-soft delete
        return Asset::whereNull('deleted_at')->get();
    }

    public function headings(): array
    {
        return [
            'Kode Aset',
            'Klasifikasi',
            'Sub-Klasifikasi',
            'Nama Aset / SDM',
            'Pemilik (OPD/Unit)',
            'Lokasi Aset',
            'Kondisi/Status',
            'Kritikalitas (BSSN)',
            'Tahun Pengadaan'
        ];
    }

    public function map($asset): array
    {
        return [
            $asset->kode_aset,
            $asset->klasifikasi,
            $asset->sub_klasifikasi,
            $asset->nama_aset,
            $asset->pemilik_aset ?? '-',
            $asset->lokasi_aset ?? '-',
            $asset->status_kondisi,
            $asset->kritikalitas,
            $asset->tahun
        ];
    }
}