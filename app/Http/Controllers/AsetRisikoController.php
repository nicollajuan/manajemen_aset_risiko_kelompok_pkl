namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AsetRisiko;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AsetRisikoExport;
use Barryvdh\DomPDF\Facade\Pdf;

class AsetRisikoController extends Controller
{
    // Export Data Risiko Pengetahuan ke Excel
    public function exportExcel(Request $request)
    {
        $kategori = $request->input('kategori');
        return Excel::download(new AsetRisikoExport($kategori), 'laporan-risiko-pengetahuan.xlsx');
    }

    // Export Dokumen/Laporan Risiko ke PDF
    public function exportPdf(Request $request)
    {
        $kategori = $request->input('kategori');
        
        $query = AsetRisiko::query();
        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $dataAset = $query->get();

        $pdf = Pdf::loadView('aset_risiko.pdf', compact('dataAset', 'kategori'));
        return $pdf->download('matriks-risiko-pengetahuan-' . date('Y-m-d') . '.pdf');
    }
}