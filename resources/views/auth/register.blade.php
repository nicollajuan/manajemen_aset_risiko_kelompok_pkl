<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#F4DCDA]">
        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-md overflow-hidden sm:rounded-lg text-center">
            
            {{-- Logo BSSN --}}
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/logo-bssn.png') }}" alt="Logo BSSN" class="h-32 w-auto">
            </div>

            {{-- Judul Form --}}
            <h2 class="text-2xl font-bold text-gray-900 mb-1">Login Ke Akun Anda</h2>
            <p class="text-sm text-gray-600 mb-6">Silakan masuk ke akun Anda yang sudah terdaftar</p>

            {{-- Session Status Toast / Alert --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Input Username / Email --}}
                <div class="mb-4">
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                        placeholder="Username atau Email"
                        class="block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs italic text-left mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input Password --}}
                <div class="mb-6">
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        placeholder="Password"
                        class="block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-red-500 text-xs italic text-left mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol Login --}}
                <div>
                    <button type="submit" class="w-full bg-[#4A72E6] hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-md shadow transition duration-150">
                        Login
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>