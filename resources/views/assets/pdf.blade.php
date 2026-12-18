<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Aset TIK</title>
    <style>
        @page {
            margin: 1.5cm 1.5cm 1.5cm 1.5cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            color: #222;
            line-height: 1.3;
        }

        /* Styling Kop Surat */
        .kop-surat {
            width: 100%;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .kop-surat td {
            border: none !important;
            padding: 0 !important;
        }
        .kop-text {
            text-align: center;
        }
        .kop-text h3 {
            margin: 0;
            font-size: 11pt;
            font-weight: normal;
            text-transform: uppercase;
        }
        .kop-text h2 {
            margin: 2px 0;
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .kop-text p {
            margin: 0;
            font-size: 8.5pt;
            color: #444;
        }

        /* Title & Subtitle */
        .title-section {
            text-align: center;
            margin-bottom: 15px;
        }
        .title-section h2 {
            margin: 0;
            font-size: 12pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: underline;
        }
        .title-section p {
            margin: 3px 0 0 0;
            font-size: 9pt;
            color: #555;
        }

        /* Styling Tabel Utama */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data-table, table.data-table th, table.data-table td {
            border: 1px solid #444;
        }
        table.data-table th {
            background-color: #eaeaea;
            padding: 6px 4px;
            text-align: center;
            font-weight: bold;
            font-size: 9pt;
            text-transform: uppercase;
        }
        table.data-table td {
            padding: 5px;
            vertical-align: middle;
            font-size: 8.5pt;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }

        /* Styling Section Tanda Tangan */
        .ttd-container {
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .ttd-table {
            width: 100%;
            border: none !important;
        }
        .ttd-table td {
            border: none !important;
            padding: 0;
            vertical-align: top;
            text-align: center;
            font-size: 9pt;
        }
        .ttd-space {
            height: 60px;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT INSTANSI -->
    <table class="kop-surat">
        <tr>
            <td class="kop-text">
                <h3>PEMERINTAH KOTA KEDIRI</h3>
                <h2>DINAS KOMUNIKASI DAN INFORMATIKA</h2>
                <p>Jl. Jenderal Ahmad Yani No. 153, Kota Kediri, Jawa Timur 64129</p>
                <p>Telepon: (0354) 682142 | Website: diskominfo.kedirikota.go.id</p>
            </td>
        </tr>
    </table>

    <!-- JUDUL LAPORAN -->
    <div class="title-section">
        <h2>LAPORAN INVENTARIS ASET TIK</h2>
        <p>Kategori: {{ $klasifikasi ?? 'Semua Klasifikasi' }} | Tanggal Cetak: {{ date('d-m-Y H:i') }} WIB</p>
    </div>

    <!-- TABEL DATA ASET -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="10%">Kode Aset</th>
                <th width="22%">Nama Aset</th>
                <th width="14%">Klasifikasi</th>
                <th width="18%">Sub Klasifikasi</th>
                <th width="18%">Pemilik / Unit Kerja</th>
                <th width="6%">Tahun</th>
                <th width="8%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assets as $index => $asset)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center" style="font-family: monospace; font-weight: bold;">{{ $asset->kode_aset }}</td>
                    <td>{{ $asset->nama_aset }}</td>
                    <td>{{ $asset->klasifikasi }}</td>
                    <td>{{ $asset->sub_klasifikasi }}</td>
                    <td>{{ $asset->pemilik_aset }}</td>
                    <td class="text-center">{{ $asset->tahun }}</td>
                    <td class="text-center">{{ $asset->status_approval }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 15px;">Data aset TIK tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- SECTION TANDA TANGAN -->
    <div class="ttd-container">
        <table class="ttd-table">
            <tr>
                <td width="60%"></td>
                <td width="40%">
                    <p>Kediri, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p><strong>Pengelola SPBE / Tim Aset TIK</strong></p>
                    <div class="ttd-space"></div>
                    <p><u><strong>( .................................................... )</strong></u></p>
                    <p>NIP. ...............................................</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>