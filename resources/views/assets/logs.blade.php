<x-app-layout title="Audit Log Aktivitas Aset TIK - SPBE">
    <style>
        /* Styling Khusus Fluent UI Windows 11 untuk Halaman Log */
        .win11-card {
            background-color: #ffffff !important;
            border: 1px solid #e5e5e5 !important;
            border-radius: 8px !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02), 0 1px 2px rgba(0, 0, 0, 0.03) !important;
        }

        .btn-win11-action {
            background-color: #ffffff !important;
            border: 1px solid #d1d1d1 !important;
            color: #1a1a1a !important;
            border-radius: 4px !important;
            font-size: 0.8125rem !important;
            font-weight: 500 !important;
            padding: 5px 14px !important;
            transition: all 0.12s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
        }

        .btn-win11-action:hover {
            background-color: #f5f5f5 !important;
            border-color: #a6a6a6 !important;
            color: #000000 !important;
        }

        /* Table Header Konsisten dengan Index Aset (Dark Navy #1D2A44) */
        .win11-table th {
            background-color: #1D2A44 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border-bottom: none !important;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.025em;
        }

        .win11-table tr:hover {
            background-color: #f0f6ff !important;
        }
    </style>

    <div class="max-w-7xl mx-auto space-y-4 px-2 sm:px-4 py-2">
        
        <!-- HEADER & BREADCRUMB -->
        <div>
            <h1 class="text-xl font-bold text-[#14b8a6] tracking-tight">
                Sistem Informasi Manajemen Aset TIK
            </h1>
            <nav class="flex flex-wrap text-xs text-gray-500 gap-1.5 mt-2 bg-white px-3.5 py-2 rounded-[6px] border border-[#e5e5e5] shadow-2xs">
                <a href="{{ route('dashboard') }}" class="hover:text-[#005fb8] transition-colors font-medium">
                    PORTAL
                </a>
                <span class="text-gray-300">/</span>
                <a href="{{ route('assets.index') }}" class="hover:text-[#005fb8] transition-colors font-medium">
                    Aset TIK
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-semibold">Riwayat Audit Log</span>
            </nav>
        </div>

        <!-- MAIN LOG CONTAINER CARD -->
        <div class="win11-card p-5 space-y-4">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-100 pb-3 gap-2">
                <div>
                    <h2 class="text-sm font-bold text-gray-800 flex items-center gap-2 uppercase tracking-wider">
                        <span>📜</span> Audit Log Aktivitas Aset TIK
                    </h2>
                    <p class="text-[11px] text-gray-500 mt-0.5">Catatan jejak rekam aktivitas penambahan, pembaruan, validasi, arsip, dan pemusnahan aset TIK.</p>
                </div>
                <a href="{{ route('assets.index') }}" class="btn-win11-action cursor-pointer">
                    ← Kembali
                </a>
            </div>

            <!-- TABEL AUDIT LOG -->
            <div class="overflow-x-auto rounded-[6px] border border-[#e5e5e5] w-full">
                <table class="min-w-full text-left text-xs border-collapse divide-y divide-gray-200 win11-table">
                    <thead>
                        <tr>
                            <th class="p-2.5 w-12 text-center border-r border-teal-600">No.</th>
                            <th class="p-2.5 w-28 text-center border-r border-teal-600">Aksi</th>
                            <th class="p-2.5 text-left border-r border-teal-600">Deskripsi Aktivitas</th>
                            <th class="p-2.5 w-48 text-left border-r border-teal-600">Pengguna / Eksekutor</th>
                            <th class="p-2.5 w-36 text-center">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white text-gray-800">
                        @forelse($logs as $index => $log)
                            <tr class="transition-colors">
                                <td class="p-2.5 text-center text-gray-600 border-r border-gray-200">
                                    {{ $logs->firstItem() + $index }}
                                </td>
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    @php
                                        $badgeColor = match(strtolower($log->aksi)) {
                                            'dibuat'     => 'bg-teal-100 text-teal-800',
                                            'diimpor'    => 'bg-teal-100 text-teal-800',
                                            'diperbarui' => 'bg-sky-100 text-sky-800',
                                            'divalidasi' => 'bg-emerald-100 text-emerald-800',
                                            'ditolak'    => 'bg-rose-100 text-rose-800',
                                            'diarsipkan' => 'bg-amber-100 text-amber-800',
                                            'dipulihkan' => 'bg-purple-100 text-purple-800',
                                            'dimusnahkan'=> 'bg-rose-100 text-rose-900 font-extrabold',
                                            default      => 'bg-gray-100 text-gray-800',
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-[4px] capitalize {{ $badgeColor }}">
                                        {{ $log->aksi }}
                                    </span>
                                </td>
                                <td class="p-2.5 font-medium text-gray-900 border-r border-gray-200">
                                    {{ $log->deskripsi }}
                                </td>
                                <td class="p-2.5 text-gray-700 border-r border-gray-200 font-semibold">
                                    {{ $log->nama_pengguna ?? 'Sistem' }}
                                </td>
                                <td class="p-2.5 text-center text-gray-500 text-[11px]">
                                    {{ \Carbon\Carbon::parse($log->created_at)->locale('id')->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-400 italic">Belum ada riwayat aktivitas yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PAGINASI DATA -->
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