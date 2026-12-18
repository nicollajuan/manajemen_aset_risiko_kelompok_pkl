<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Risk Register SPBE - Manajemen Risiko TIK</title>
    <style>
        @page {
            margin: 15px 20px;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #111;
            line-height: 1.2;
        }
        .header {
            text-align: center;
            margin-bottom: 12px;
            padding-bottom: 8px;
        }
        .header h2 {
            margin: 0;
            font-size: 14px;
            text-transform: uppercase;
            color: #1D2A44;
        }
        .header p {
            margin: 2px 0 0 0;
            font-size: 10px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        th, td {
            border: 1px solid #b0bec5;
            padding: 5px 4px;
            vertical-align: top;
        }
        th {
            background-color: #1D2A44;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
        }
        .text-center { text-align: center; }
        .font-mono { font-family: monospace; }
        .font-bold { font-weight: bold; }
        
        .badge {
            display: inline-block;
            padding: 2px 4px;
            font-size: 7.5px;
            font-weight: bold;
            border-radius: 2px;
            text-align: center;
        }
        .badge-sangat-tinggi { background-color: #ffebee; color: #c62828; }
        .badge-tinggi { background-color: #fff3e0; color: #ef6c00; }
        .badge-sedang { background-color: #fffde7; color: #f57f17; }
        .badge-rendah { background-color: #e8f5e9; color: #2e7d32; }
        .badge-sangat-rendah { background-color: #e1f5fe; color: #0277bd; }
        
        .footer {
            margin-top: 15px;
            width: 100%;
            font-size: 8px;
        }
        .footer-table {
            border: none;
        }
        .footer-table td {
            border: none;
            padding: 0;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>FORMULIR REGISTER RISIKO KEAMANAN INFORMASI SPBE</h2>
        <p>Sistem Informasi Manajemen Risiko TIK — Dicetak pada: {{ date('d-m-Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%" rowspan="2">No.</th>
                <th width="8%" rowspan="2">Kode Risiko</th>
                <th width="12%" rowspan="2">Aset Terkait</th>
                <th colspan="3">Identifikasi Keamanan Informasi</th>
                <th colspan="4">Evaluasi Inherent Risk</th>
                <th width="10%" rowspan="2">Opsi Penanganan</th>
                <th width="8%" rowspan="2">Status Residual</th>
            </tr>
            <tr>
                <th width="12%">Ancaman / Kejadian</th>
                <th width="12%">Kerentanan / Penyebab</th>
                <th width="10%">Kategori Risiko</th>
                <th width="3%">D</th>
                <th width="3%">K</th>
                <th width="4%">Skor</th>
                <th width="9%">Level</th>
            </tr>
        </thead>
        <tbody>
            @forelse($risks as $index => $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center font-mono font-bold">{{ $item->kode_risiko }}</td>
                    <td>{{ $item->asset ? $item->asset->nama_aset : ($item->nama_aset ?? '-') }}</td>
                    <td>{{ $item->ancaman }}</td>
                    <td>{{ $item->kerawanan ?? '-' }}</td>
                    <td>{{ $item->kategori_keamanan }}</td>
                    <td class="text-center font-mono">{{ $item->skor_dampak }}</td>
                    <td class="text-center font-mono">{{ $item->skor_kemungkinan }}</td>
                    <td class="text-center font-mono font-bold">{{ $item->nilai_inherent_risk }}</td>
                    <td class="text-center">
                        @php
                            $lvl = $item->level_risiko ?? '-';
                            $class = 'badge-rendah';
                            if($lvl === 'Sangat Tinggi') $class = 'badge-sangat-tinggi';
                            elseif($lvl === 'Tinggi') $class = 'badge-tinggi';
                            elseif($lvl === 'Sedang') $class = 'badge-sedang';
                            elseif($lvl === 'Sangat Rendah') $class = 'badge-sangat-rendah';
                        @endphp
                        <span class="badge {{ $class }}">{{ $lvl }}</span>
                    </td>
                    <td>{{ $item->opsi_penanganan ?? '-' }}</td>
                    <td class="text-center font-bold">
                        {{ $item->status_residual ?? 'N/A' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="text-center" style="padding: 15px; italic;">Tidak ada data analisis risiko untuk ditampilkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td width="70%">
                    <p><em>* Dokumen ini dibuat secara otomatis oleh Sistem Informasi Manajemen Risiko SPBE.</em></p>
                </td>
                <td width="30%" class="text-center">
                    <p>Penanggung Jawab Keamanan TIK</p>
                    <br><br><br>
                    <p><strong>( _______________________ )</strong></p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>