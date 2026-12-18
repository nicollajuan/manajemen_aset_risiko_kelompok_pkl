<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Register Aset Pengetahuan SPBE</title>
    <style>
        @page {
            margin: 1.2cm 1.5cm 1.2cm 1.5cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9pt;
            color: #111111;
            line-height: 1.3;
        }

        /* Styling Kop Surat Official */
        .kop-surat {
            width: 100%;
            border-bottom: 3px double #000000;
            padding-bottom: 8px;
            margin-bottom: 12px;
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
            color: #333333;
        }

        /* Section Judul Laporan */
        .title-section {
            text-align: center;
            margin-bottom: 14px;
        }
        .title-section h2 {
            margin: 0;
            font-size: 12pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f766e;
        }
        .title-section p {
            margin: 3px 0 0 0;
            font-size: 8.5pt;
            color: #555555;
        }

        /* Styling Tabel Laporan DomPDF */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        table.data-table, table.data-table th, table.data-table td {
            border: 1px solid #b0bec5;
        }
        table.data-table th {
            background-color: #0f766e;
            color: #ffffff;
            padding: 6px 4px;
            text-align: center;
            font-weight: bold;
            font-size: 8pt;
            text-transform: uppercase;
        }
        table.data-table td {
            padding: 5px 4px;
            vertical-align: top;
            font-size: 8pt;
        }
        .text-center { text-align: center; }
        .font-mono { font-family: monospace; }
        .font-bold { font-weight: bold; }

        /* Badge Status */
        .badge {
            display: inline-block;
            padding: 2px 4px;
            font-size: 7.5pt;
            font-weight: bold;
            border-radius: 2px;
        }
        .badge-explicit { background-color: #e0f2fe; color: #0369a1; }
        .badge-tacit { background-color: #fef3c7; color: #b45309; }

        /* Tanda Tangan */
        .ttd-container {
            width: 100%;
            margin-top: 25px;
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
            font-size: 8.5pt;
        }
        .ttd-space {
            height: 55px;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT PEMKOT KEDIRI -->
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
        <h2>REGISTER ASET PENGETAHUAN (KNOWLEDGE MANAGEMENT) SPBE</h2>
        <p>Filter Jenis: {{ $jenis ?? 'Semua Jenis Pengetahuan' }} | Dicetak pada: {{ date('d-m-Y H:i') }} WIB</p>
    </div>

    <!-- TABEL DATA -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No.</th>
                <th width="12%">Kode ID</th>
                <th width="24%">Nama Aset Pengetahuan</th>
                <th width="10%">Jenis</th>
                <th width="16%">Kategori</th>
                <th width="18%">Unit Pemilik</th>
                <th width="10%">Akses</th>
                <th width="6%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assets as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center font-mono font-bold">{{ $item->kode_aset_km }}</td>
                    <td>
                        <strong>{{ $item->nama_aset_pengetahuan }}</strong>
                        @if($item->deskripsi_ringkas)
                            <br><span style="color: #666; font-size: 7.5pt;">{{ $item->deskripsi_ringkas }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $item->jenis_pengetahuan === 'Explicit' ? 'badge-explicit' : 'badge-tacit' }}">
                            {{ $item->jenis_pengetahuan }}
                        </span>
                    </td>
                    <td>{{ $item->kategori_pengetahuan }}</td>
                    <td>{{ $item->unit_pemilik }}</td>
                    <td class="text-center">{{ $item->tingkat_aksesibilitas }}</td>
                    <td class="text-center font-bold">{{ $item->status_approval ?? 'Disetujui' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 15px; italic;">Data aset pengetahuan tidak ditemukan.</td>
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
                    <p><strong>Pengelola Knowledge Management SPBE</strong></p>
                    <div class="ttd-space"></div>
                    <p><u><strong>( .................................................... )</strong></u></p>
                    <p>NIP. ...............................................</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>