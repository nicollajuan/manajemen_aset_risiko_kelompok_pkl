<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Aset & Risiko + Pengetahuan SPBE</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col items-center justify-center bg-[#2c3747] font-sans text-gray-800 antialiased p-4">

    <!-- KONTAINER UTAMA (KARTU CENTER BERGAYA SIMMAGANG POLINEMA) -->
    <div class="w-full max-w-[420px] overflow-hidden rounded-md bg-[#eef1f5] shadow-2xl border border-gray-400/30">
        
        <!-- BAGIAN ATAS & LOGO BSSN -->
        <div class="flex flex-col items-center justify-center pt-8 pb-4 px-6 text-center">
            <img src="{{ asset('images/logo-bssn.png') }}" alt="Logo BSSN" class="h-28 w-auto object-contain drop-shadow-md mb-2">
        </div>

        <!-- FORM INPUT LOGIN -->
        <div class="px-8 pb-6">
            
            {{-- Alert Informasi / Validation Error (Dinamis dari Controller) --}}
            @if ($errors->any())
                <div class="mb-4 rounded bg-[#f8d7da] border border-[#f5c6cb] p-2.5 text-center text-xs text-[#721c24] font-medium shadow-2xs">
                    {{ $errors->first() }}
                </div>
            @else
                <div class="mb-4 rounded bg-[#f8d7da] border border-[#f5c6cb] p-2.5 text-center text-xs text-[#721c24] font-medium shadow-2xs">
                    Masukkan Email/Username dan Password
                </div>
            @endif

            <!-- MENAMBAHKAN ONSUBMIT UNTUK MEMICU JAVASCRIPT LOADING -->
            <form method="POST" action="{{ route('login') }}" onsubmit="return handleLoginSubmit(this)" class="space-y-3.5">
                @csrf

                {{-- Input Email / Username --}}
                <div>
                    <input id="email" type="text" name="email" value="{{ old('email') }}" required autofocus 
                        placeholder="Email"
                        class="w-full rounded border border-gray-300 bg-[#e8f0fe] px-3.5 py-2.5 text-xs text-gray-900 placeholder-gray-500 focus:border-[#20b2aa] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#20b2aa] transition">
                </div>

                {{-- Input Password --}}
                <div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        placeholder="Password"
                        class="w-full rounded border border-gray-300 bg-[#e8f0fe] px-3.5 py-2.5 text-xs text-gray-900 placeholder-gray-500 focus:border-[#20b2aa] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#20b2aa] transition">
                </div>

                {{-- Checkbox Tampilkan Password --}}
                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="showPassword" onclick="togglePasswordVisibility()" class="rounded border-gray-300 text-[#20b2aa] focus:ring-[#20b2aa] cursor-pointer hover:scale-110 transition-transform">
                    <label for="showPassword" class="text-xs text-gray-700 cursor-pointer select-none">Tampilkan Password</label>
                </div>

                {{-- Tombol Login Tosca SIMMAGANG (Ditambah Efek Interaktif) --}}
                <div class="pt-2">
                    <button id="btnLogin" type="submit" class="w-full rounded bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-bold py-2.5 px-4 shadow-md transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-lg active:scale-95 text-xs tracking-wider uppercase disabled:opacity-70 disabled:cursor-not-allowed">
                        LOGIN
                    </button>
                </div>
            </form>
        </div>

        <!-- FOOTER KARTU -->
        <div class="bg-[#1e2733] py-3 text-center text-[11px] font-medium text-gray-300 border-t border-gray-700/50">
            2026 © Sistem Informasi Manajemen Aset & Risiko
        </div>

    </div>

    <!-- FOOTER HALAMAN -->
    <div class="mt-4 text-center text-xs text-gray-400">
        Dinas Komunikasi dan Informatika Kota Kediri © 2026
    </div>

    <!-- SCRIPT TOGGLE PASSWORD & LOADING SUBMIT -->
    <script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
        } else {
            passwordInput.type = 'password';
        }
    }

    // FUNGSI UNTUK MENANGGANI EFEK "MEMPROSES..."
    function handleLoginSubmit(form) {
        const btnLogin = document.getElementById('btnLogin');
        
        // Ubah teks tombol menjadi Memproses...
        btnLogin.innerText = 'MEMPROSES...';
        
        // Nonaktifkan tombol agar tidak bisa diklik dua kali
        btnLogin.disabled = true;
        
        // Hilangkan efek hover/active agar tampak mati saat proses loading
        btnLogin.classList.remove('hover:-translate-y-0.5', 'active:scale-95');
        
        return true;
    }
    </script>

</body>
</html>