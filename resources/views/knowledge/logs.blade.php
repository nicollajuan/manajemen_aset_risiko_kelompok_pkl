<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-5">
        
        <!-- Header Judul & Breadcrumb -->
        <div>
            <h1 class="text-xl font-bold text-[#159a48] tracking-tight">Riwayat Aktivitas Aset Pengetahuan</h1>
            <nav class="flex text-xs text-gray-500 gap-2 mt-2 bg-white px-4 py-2.5 rounded-md border border-gray-200/80 shadow-2xs">
                <a href="{{ route('knowledge.index') }}" class="hover:text-[#159a48] font-bold">Register Aset Pengetahuan</a>
                <span>/</span>
                <span class="text-gray-400">Audit Trail / Log Aktivitas</span>
            </nav>
        </div>

        <div class="bg-white border border-gray-200/90 rounded-md p-6 shadow-2xs space-y-4">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <h2 class="text-base font-bold text-[#2082cd]">📋 Log Riwayat Lengkap Aktivitas Pengguna</h2>
                <a href="{{ route('knowledge.index') }}" class="bg-slate-600 hover:bg-slate-700 text-white font-medium px-3 py-1.5 rounded text-xs transition-all">
                    Kembali ke Register
                </a>
            </div>

            <!-- Tabel Riwayat Lengkap -->
            <div class="overflow-x-auto rounded border border-gray-200/80">
                <table class="min-w-full text-left text-xs">
                    <thead>
                        <tr class="bg-gray-100/70 text-gray-800 font-bold border-b border-gray-200">
                            <th class="p-3 w-12 text-center">No.</th>
                            <th class="p-3 w-32">Waktu / Tanggal</th>
                            <th class="p-3 w-36">Pengguna</th>
                            <th class="p-3 w-28 text-center">Aksi</th>
                            <th class="p-3">Deskripsi Aset / Kegiatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white text-gray-700">
                        @forelse($logs as $index => $log)
                            <tr class="hover:bg-gray-50">
                                <td class="p-3 text-center text-gray-500 font-medium">{{ $logs->firstItem() + $index }}</td>
                                <td class="p-3 text-gray-500 font-mono text-[11px]">
                                    {{ \Carbon\Carbon::parse($log->created_at)->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y H:i') }} WIB
                                </td>
                                <td class="p-3 font-semibold text-gray-800">
                                    {{ $log->nama_pengguna ?? 'Sistem' }}
                                </td>
                                <td class="p-3 text-center">Kembali ke Register
                                    @if($log->aksi === 'dibuat')
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-100 text-emerald-800 rounded">dibuat</span>
                                    @elseif($log->aksi === 'diperbarui')
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-sky-100 text-sky-800 rounded">diperbarui</span>
                                    @elseif($log->aksi === 'divalidasi')
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-teal-100 text-teal-800 rounded">divalidasi</span>
                                    @elseif($log->aksi === 'ditolak')
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-800 rounded">ditolak</span>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-gray-100 text-gray-800 rounded">{{ $log->aksi }}</span>
                                    @endif
                                </td>
                                <td class="p-3 font-medium text-gray-800">
                                    {{ $log->deskripsi }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400 italic">Belum ada riwayat log aktivitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Link Pagination Laravel -->
            <div class="pt-2">
                {{ $logs->links() }}
            </div>
        </div>

    </div>
</x-app-layout>