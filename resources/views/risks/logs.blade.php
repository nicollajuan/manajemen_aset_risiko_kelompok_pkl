<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-4 px-2 sm:px-4">
        
        <div>
            <h1 class="text-xl font-bold text-[#159a48] tracking-tight">
                Sistem Informasi Manajemen Risiko Keamanan Informasi
            </h1>
            <nav class="flex flex-wrap text-xs text-gray-500 gap-1.5 mt-2 bg-white px-4 py-2.5 rounded border border-gray-200 shadow-2xs">
                <a href="{{ route('dashboard') }}" class="hover:text-[#159a48] transition-colors font-medium">
                    PORTAL
                </a>
                <span class="text-gray-300">/</span>
                <a href="{{ route('risks.index') }}" class="hover:text-[#159a48] transition-colors text-gray-500">
                    Manajemen Risiko
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-semibold">Riwayat Log Aktivitas</span>
            </nav>
        </div>

        <div class="bg-white border border-gray-200 rounded p-5 space-y-4 shadow-2xs">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-100 pb-3 gap-2">
                <div>
                    <h2 class="text-base font-semibold text-[#20b2aa]">
                        Daftar Audit Log Aktivitas Manajemen Risiko
                    </h2>
                    <p class="text-[11px] text-gray-500 mt-0.5">Catatan jejak aktivitas identifikasi ancaman, evaluasi matriks, validasi, dan penanganan risiko</p>
                </div>
                <a href="{{ route('risks.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-3.5 rounded text-xs border border-gray-300 transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95">
                    Kembali
                </a>
            </div>

            <div class="overflow-x-auto rounded border border-gray-300 w-full">
                <table class="min-w-full text-left text-xs border-collapse divide-y divide-gray-300">
                    <thead class="bg-white text-gray-900 font-bold border-b border-gray-300">
                        <tr>
                            <th class="p-2.5 w-12 text-center border-r border-gray-300">No.</th>
                            <th class="p-2.5 w-28 text-center uppercase tracking-wider border-r border-gray-300">Aksi</th>
                            <th class="p-2.5 text-left uppercase tracking-wider border-r border-gray-300">Deskripsi Aktivitas</th>
                            <th class="p-2.5 w-48 text-left uppercase tracking-wider border-r border-gray-300">Pengguna</th>
                            <th class="p-2.5 w-36 text-center uppercase tracking-wider">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white text-gray-800">
                        @forelse($logs as $index => $log)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="p-2.5 text-center text-gray-600 border-r border-gray-200">
                                    {{ $logs->firstItem() + $index }}
                                </td>
                                <td class="p-2.5 text-center font-medium capitalize border-r border-gray-200 text-gray-800">
                                    {{ $log->aksi }}
                                </td>
                                <td class="p-2.5 font-medium text-gray-900 border-r border-gray-200">
                                    {{ $log->deskripsi }}
                                </td>
                                <td class="p-2.5 text-gray-700 border-r border-gray-200">
                                    {{ $log->nama_pengguna ?? 'Sistem' }}
                                </td>
                                <td class="p-2.5 text-center text-gray-500 text-[11px]">
                                    {{ \Carbon\Carbon::parse($log->created_at)->locale('id')->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400 italic">Belum ada riwayat aktivitas risiko yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-2 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-500 gap-2">
                <div>
                    Menampilkan {{ $logs->firstItem() ?? 0 }} sampai {{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} data
                </div>
                <div>
                    {{ $logs->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>