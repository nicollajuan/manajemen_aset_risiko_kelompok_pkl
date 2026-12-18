<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pratinjau Ekspor PDF</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        
        /* Sembunyikan tombol saat dicetak */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 8px 16px; cursor: pointer;">Cetak / Simpan PDF</button>
        <button onclick="window.history.back()" style="padding: 8px 16px; cursor: pointer;">Kembali</button>
    </div>

    <h2>Laporan Asset</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Asset</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $index => $asset)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $asset->nama }}</td>
                <td>{{ $asset->kategori }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>