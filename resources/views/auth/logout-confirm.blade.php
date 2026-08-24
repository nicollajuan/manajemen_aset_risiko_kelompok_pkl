<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Logout - Sistem Manajemen Aset & Risiko</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col items-center justify-center bg-[#2c3747] font-sans text-gray-800 antialiased p-4">

    <!-- KARTU KONFIRMASI CENTER (SESUAI DESAIN FIGMA) -->
    <div class="w-full max-w-[400px] overflow-hidden rounded-lg bg-white shadow-2xl border border-gray-300/40 text-center">
        
        <!-- CONTENT UTAMA -->
        <div class="px-8 pt-8 pb-10 flex flex-col items-center">
            
            <!-- Logo BSSN Center -->
            <div class="mb-6 flex justify-center">
                <img src="{{ asset('images/logo-bssn.png') }}" alt="Logo BSSN" class="h-28 w-auto object-contain drop-shadow-sm">
            </div>

            <!-- Pertanyaan Konfirmasi -->
            <h3 class="text-lg font-bold text-gray-900 mb-8 max-w-[260px] leading-snug">
                Apakah Anda Yakin Untuk Logout?
            </h3>

            <!-- TOMBOL AKSI (TIDAK & YA) DENGAN EFEK INTERAKTIF -->
            <div class="flex items-center justify-center gap-4 w-full px-2">
                
                {{-- Tombol Tidak --}}
                <a href="{{ url()->previous() }}" class="flex justify-center w-28 rounded-md bg-[#4A72E6] hover:bg-[#395bbd] text-white font-bold py-2.5 px-4 text-xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-lg active:scale-95 shadow-md">
                    Tidak
                </a>

                {{-- Tombol Ya --}}
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="w-28 rounded-md bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 text-xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-lg active:scale-95 shadow-md cursor-pointer">
                        Ya
                    </button>
                </form>

            </div>

        </div>

        <!-- FOOTER KARTU GELAP -->
        <div class="bg-[#333333] py-3.5 px-4 text-center text-[11px] font-semibold text-white tracking-wide border-t border-gray-700/50">
            Dinas Komunikasi dan Informatika Kota Kediri © 2026
        </div>

    </div>

    <!-- FOOTER HALAMAN -->
    <div class="mt-4 text-center text-xs text-gray-400">
        Dinas Komunikasi dan Informatika Kota Kediri © 2026
    </div>

</body>
</html>