<x-app-layout title="Knowledge Management - SPBE">
    <style>
        /* Styling Khusus Fluent UI Windows 11 untuk Halaman Index Knowledge */
        .win11-card {
            background-color: #ffffff !important;
            border: 1px solid #e5e5e5 !important;
            border-radius: 8px !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03) !important;
        }

        .win11-toolbar {
            background-color: #fbfbfb !important;
            border: 1px solid #e5e5e5 !important;
            border-radius: 6px !important;
            padding: 8px 14px !important;
        }

        .win11-input {
            border: 1px solid #8a8a8a !important;
            border-bottom: 1px solid #646464 !important;
            border-radius: 4px !important;
            background-color: #ffffff !important;
            color: #1a1a1a !important;
            font-size: 0.8125rem !important;
            transition: all 0.15s ease-in-out !important;
        }

        .win11-input:focus {
            border: 2px solid #005fb8 !important;
            outline: none !important;
        }

        /* Select2 Style Win11 */
        .select2-container--default .select2-selection--single {
            height: 32px !important;
            border: 1px solid #8a8a8a !important;
            border-radius: 4px !important;
            background: #ffffff !important;
            display: flex !important;
            align-items: center !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 30px !important;
            font-size: 0.8125rem !important;
            color: #1a1a1a !important;
        }

        .select2-dropdown {
            border: 1px solid #d1d1d1 !important;
            border-radius: 6px !important;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1) !important;
            font-size: 0.8125rem !important;
            z-index: 9999 !important;
        }

        /* Windows 11 Action Buttons Style (Konsisten SPBE) */
        .btn-win11-outline {
            background-color: #ffffff !important;
            border: 1px solid #d1d1d1 !important;
            color: #1f2937 !important;
            border-radius: 4px !important;
            padding: 5px 12px !important;
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
            transition: all 0.15s ease-in-out !important;
        }

        .btn-win11-outline:hover {
            background-color: #f3f4f6 !important;
            border-color: #9ca3af !important;
            color: #111827 !important;
        }

        .btn-win11-primary {
            background-color: #ffffff !important;
            border: 1px solid #0284c7 !important;
            color: #0284c7 !important;
            border-radius: 4px !important;
            padding: 5px 14px !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
            transition: all 0.15s ease-in-out !important;
        }

        .btn-win11-primary:hover {
            background-color: #f0f9ff !important;
            border-color: #0369a1 !important;
            color: #0369a1 !important;
        }

        .btn-win11-action {
            background-color: #ffffff !important;
            border: 1px solid #d1d1d1 !important;
            color: #1a1a1a !important;
            border-radius: 4px !important;
            font-size: 0.8125rem !important;
            font-weight: 500 !important;
            padding: 4px 10px !important;
            transition: all 0.15s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }

        .btn-win11-action:hover {
            background-color: #f5f5f5 !important;
            border-color: #a6a6a6 !important;
        }

        /* Table Header Teal Style (Konsisten tanpa border vertikal) */
        .win11-table th {
            background-color: #0f766e !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border: none !important;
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
                Sistem Informasi Manajemen Pengetahuan (Knowledge Management)
            </h1>
            <nav class="flex flex-wrap text-xs text-gray-500 gap-1.5 mt-2 bg-white px-3.5 py-2 rounded-[6px] border border-[#e5e5e5] shadow-2xs">
                <a href="{{ route('dashboard') }}" class="hover:text-[#005fb8] transition-colors font-medium">
                    PORTAL
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-500">Manajemen TIK</span>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-semibold">Register Aset Pengetahuan</span>
            </nav>
        </div>

        <!-- FLASH MESSAGES -->
        @if(session('success'))
            <div id="km-flash-box" class="p-3 bg-teal-50 border border-teal-300 text-teal-950 text-xs rounded-[4px] flex items-center justify-between font-medium transition-opacity duration-300">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="closeKMFlash()" class="text-teal-700 hover:text-teal-950 font-bold px-2 py-0.5 text-xs transition active:scale-90 focus:outline-none cursor-pointer">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div id="km-error-flash" class="p-3 bg-red-50 border border-red-300 text-red-950 text-xs rounded-[4px] font-medium">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- STATISTIK RINGKASAN (WIN11 CARDS) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            <div class="win11-card p-4 transition-all duration-200 hover:border-[#005fb8]">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Aset Pengetahuan</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ method_exists($assets, 'total') ? $assets->total() : $assets->count() }}</p>
            </div>

            <div class="win11-card p-4 transition-all duration-200 hover:border-[#005fb8]">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Explicit (Dokumen/SOP)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalExplicit ?? 0 }}</p>
            </div>

            <div class="win11-card p-4 sm:col-span-2 lg:col-span-1 transition-all duration-200 hover:border-[#005fb8]">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Tacit (Keahlian/SME)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalTacit ?? 0 }}</p>
            </div>
        </div>

        <!-- LOG AKTIVITAS TERBARU -->
        <div class="win11-card p-4 space-y-3">
            <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider">
                    Aktivitas Terbaru
                </h3>
                <a href="{{ route('knowledge.logs') }}" class="text-[11px] font-bold text-[#005fb8] hover:underline transition-all">
                    Lihat Semua Riwayat ↗
                </a>
            </div>

            <div class="space-y-1.5">
                @forelse($recentActivities ?? [] as $act)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs py-1 border-b border-gray-50 last:border-none gap-1 sm:gap-0">
                        <div class="flex items-center gap-2.5">
                            @if($act->aksi === 'dibuat')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-teal-100 text-teal-800 rounded-[3px]">dibuat</span>
                            @elseif($act->aksi === 'diperbarui')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-sky-100 text-sky-800 rounded-[3px]">diperbarui</span>
                            @elseif($act->aksi === 'divalidasi')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-100 text-emerald-800 rounded-[3px]">divalidasi</span>
                            @elseif($act->aksi === 'ditolak')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-800 rounded-[3px]">ditolak</span>
                            @elseif($act->aksi === 'dipulihkan')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-purple-100 text-purple-800 rounded-[3px]">dipulihkan</span>
                            @else
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-gray-100 text-gray-800 rounded-[3px]">{{ $act->aksi }}</span>
                            @endif

                            <span class="font-medium text-gray-800 truncate max-w-[200px] sm:max-w-[400px]">{{ $act->deskripsi }}</span>
                        </div>

                        <span class="text-[10px] text-gray-400">
                            {{ \Carbon\Carbon::parse($act->created_at)->locale('id')->diffForHumans() }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 italic py-1">Belum ada riwayat aktivitas.</p>
                @endforelse
            </div>
        </div>

        <!-- MAIN DATA TABLE CONTAINER -->
        <div class="win11-card p-5 space-y-4">
            
            <!-- WIN 11 TOOLBAR / COMMAND BAR -->
            <div class="win11-toolbar flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <h2 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#005fb8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    {{ isset($showArchived) && $showArchived ? 'Daftar Arsip Aset Pengetahuan (KM SPBE)' : 'Register Aset Pengetahuan (KM SPBE)' }}
                </h2>
                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto justify-end">
                    @if(!isset($showArchived) || !$showArchived)
                        <!-- Export Excel Button -->
                        <a href="{{ route('knowledge.export-excel', ['jenis' => request('jenis')]) }}" 
                           class="btn-win11-outline cursor-pointer" title="Export File Excel">
                            📊 Export Excel
                        </a>

                        <!-- Export PDF dengan Modal Popup Preview -->
                        <button type="button" 
                                onclick="openKMPdfPreviewModal('{{ route('knowledge.export-pdf', ['jenis' => request('jenis')]) }}')" 
                                class="btn-win11-outline cursor-pointer" 
                                title="Pratinjau / Cetak PDF">
                            📄 Export PDF
                        </button>

                        <a href="{{ route('knowledge.create') }}" class="btn-win11-primary cursor-pointer flex items-center gap-1" title="Tambah Pengetahuan">
                            + Tambah Data
                        </a>
                    @endif
                </div>
            </div>

            @if(isset($showArchived) && $showArchived)
                <div class="p-3 bg-amber-50 border border-amber-300 text-amber-900 text-xs rounded-[4px]">
                    <strong>Mode Arsip Aktif:</strong> Menampilkan daftar aset pengetahuan yang telah diarsipkan/dihapus sementara.
                </div>
            @endif

            @if(auth()->user()->role !== 'admin' && isset($rejectedCount) && $rejectedCount > 0)
                <div class="p-3 bg-rose-50 border border-rose-200 text-rose-900 text-xs rounded-[4px] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 bg-rose-600 text-white font-bold rounded-full flex items-center justify-center text-[10px]">
                            {{ $rejectedCount }}
                        </span>
                        <span>
                            <strong>Pemberitahuan:</strong> Anda memiliki <strong>{{ $rejectedCount }} usulan</strong> yang ditolak oleh Admin. Silakan periksa tabel dan klik tombol <strong>Edit</strong> untuk memperbaiki data.
                        </span>
                    </div>
                </div>
            @endif

            @if(auth()->user()->role !== 'admin' && isset($approvedCount) && $approvedCount > 0)
                <div id="km-approved-banner" class="p-3 bg-teal-50 border border-teal-200 text-teal-900 text-xs rounded-[4px] flex items-center justify-between transition-all duration-300">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 bg-teal-600 text-white font-bold rounded-full flex items-center justify-center text-[10px]">✓</div>
                        <span>
                            Anda memiliki{{ $approvedCount }} usulan aset pengetahuan</strong> yang baru saja disetujui Admin dalam 24 jam terakhir.
                        </span>
                    </div>
                    <button type="button" onclick="dismissApprovedNotification()" title="Tutup Notifikasi" class="text-teal-700 hover:text-teal-950 font-bold px-2 py-0.5 text-xs focus:outline-none cursor-pointer">
                        ✕
                    </button>
                </div>
            @endif

            <!-- ANTREAN VALIDASI USULAN BARU (KHUSUS ADMIN) -->
            @if(auth()->user()->role === 'admin' && (!isset($showArchived) || !$showArchived))
                @php
                    $pendingKM = $assets->where('status_approval', 'Menunggu');
                @endphp

                @if($pendingKM->count() > 0)
                    <div class="win11-card p-4 space-y-3 mb-4">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-800 font-bold text-xs">Antrean Usulan Aset Pengetahuan Baru (Perlu Validasi Admin)</span>
                            <span class="bg-rose-100 text-rose-800 font-bold px-2 py-0.5 rounded-[3px] text-[10px]">
                                {{ $pendingKM->count() }} Usulan Menunggu
                            </span>
                        </div>

                        <div class="overflow-x-auto rounded-[6px] border border-gray-200 bg-white">
                            <table class="min-w-full text-left text-xs divide-y divide-gray-200 win11-table">
                                <thead>
                                    <tr>
                                        <th class="p-2.5 w-28">Kode ID</th>
                                        <th class="p-2.5">Nama Aset Pengetahuan</th>
                                        <th class="p-2.5 w-24 text-center">Jenis</th>
                                        <th class="p-2.5 w-36">Unit Pemilik</th>
                                        <th class="p-2.5 text-center w-36">Aksi Validasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-gray-800">
                                    @foreach($pendingKM as $pKm)
                                        <tr>
                                            <td class="p-2.5 font-mono font-bold text-[#005fb8] border-r border-gray-200">{{ $pKm->kode_aset_km }}</td>
                                            <td class="p-2.5 font-semibold text-gray-900 border-r border-gray-200">{{ $pKm->nama_aset_pengetahuan }}</td>
                                            <td class="p-2.5 text-center border-r border-gray-200">{{ $pKm->jenis_pengetahuan }}</td>
                                            <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $pKm->unit_pemilik }}</td>
                                            <td class="p-2.5 text-center whitespace-nowrap">
                                                <div class="inline-flex gap-1 items-center">
                                                    <button type="button" 
                                                            onclick="openDetailModal('{{ $pKm->kode_aset_km }}', '{{ addslashes($pKm->nama_aset_pengetahuan) }}', '{{ $pKm->jenis_pengetahuan }}', '{{ $pKm->kategori_pengetahuan }}', '{{ addslashes($pKm->deskripsi_ringkas ?? '-') }}', '{{ $pKm->unit_pemilik }}', '{{ $pKm->lokasi_link_repositori }}')" 
                                                            class="btn-win11-action cursor-pointer text-[10px] py-0.5 px-2">
                                                        Detail
                                                    </button>
                                                    <button type="button" onclick="openApproveModal('{{ route('knowledge.approve', $pKm->id) }}', '{{ $pKm->kode_aset_km }}', '{{ addslashes($pKm->nama_aset_pengetahuan) }}')" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-2 py-0.5 rounded-[3px] text-[10px] cursor-pointer">
                                                        ✓ ACC
                                                    </button>
                                                    <button type="button" onclick="openRejectModal('{{ route('knowledge.approve', $pKm->id) }}', '{{ $pKm->kode_aset_km }}', '{{ addslashes($pKm->nama_aset_pengetahuan) }}')" class="bg-rose-600 hover:bg-rose-700 text-white font-medium px-1.5 py-0.5 rounded-[3px] text-[10px] cursor-pointer">
                                                        ✕ Tolak
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @endif

            <!-- FILTER & SEARCH BAR -->
            <div class="space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-gray-700 font-medium mb-1">Jenis Pengetahuan</label>
                        <select id="kmCategoryFilter" class="searchable-select w-full text-xs">
                            <option value="">-- Semua Jenis Pengetahuan --</option>
                            <option value="Explicit">Explicit (Dokumen/SOP)</option>
                            <option value="Tacit">Tacit (Keahlian/SME)</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 items-center w-full pt-1">
                    <div class="flex-1 min-w-[200px] flex items-center">
                        <input type="text" id="searchInput" onkeyup="searchKMTable()" placeholder="Ketik kata kunci pencarian..." class="win11-input w-full px-3 py-1.5 rounded-l-[4px]">
                        <button type="button" onclick="searchKMTable()" title="Cari Pengetahuan" class="btn-win11-action rounded-l-none border-l-0 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                        <button type="button" onclick="resetKMFilter()" title="Segarkan Pencarian" class="btn-win11-action rounded-l-none border-l-0 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>

                    <div class="flex items-center pl-1 sm:pl-2">
                        <label class="flex items-center gap-1.5 text-xs text-gray-600 cursor-pointer select-none">
                            <input type="checkbox" id="archiveToggle" onchange="toggleArchiveView(this)" {{ isset($showArchived) && $showArchived ? 'checked' : '' }} class="rounded-[3px] border-gray-300 text-[#005fb8] focus:ring-[#005fb8]">
                            <span>Tampilkan Arsip</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- TABEL UTAMA ASET PENGETAHUAN (WIN11 LIST VIEW WITH TEAL HEADER) -->
            <div class="overflow-x-auto rounded-[6px] border border-[#e5e5e5] w-full">
                <table class="min-w-full text-left text-xs border-collapse divide-y divide-gray-200 win11-table">
                    <thead>
                        <tr>
                            <th class="p-2.5 w-10 text-center">No.</th>
                            <th class="p-2.5 w-28">Kode ID</th>
                            <th class="p-2.5">Nama Aset Pengetahuan</th>
                            <th class="p-2.5 w-20 text-center">Jenis</th>
                            <th class="p-2.5 w-36">Kategori</th>
                            <th class="p-2.5 w-36">Korelasi Terkait</th>
                            <th class="p-2.5 w-36">Unit Pemilik</th>
                            <th class="p-2.5 w-24 text-center">Akses</th>
                            <th class="p-2.5 w-20 text-center">Repositori</th>

                            @if(auth()->user()->role !== 'admin')
                                <th class="p-2.5 w-28 text-center">Validasi</th>
                            @endif

                            @if(auth()->user()->role === 'admin')
                                <th class="p-2.5 text-center w-40">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody id="kmTableBody" class="divide-y divide-gray-200 bg-white text-gray-800">
                        @forelse($assets as $index => $item)
                            <tr class="km-row transition-colors">
                                <td class="p-2.5 text-center text-gray-600 border-r border-gray-200">
                                    {{ method_exists($assets, 'firstItem') ? ($assets->firstItem() + $index) : ($loop->iteration) }}
                                </td>
                                
                                <td class="p-2.5 font-mono border-r border-gray-200">
                                    <button type="button" 
                                            onclick="openDetailModal('{{ $item->kode_aset_km }}', '{{ addslashes($item->nama_aset_pengetahuan) }}', '{{ $item->jenis_pengetahuan }}', '{{ $item->kategori_pengetahuan }}', '{{ addslashes($item->deskripsi_ringkas ?? '-') }}', '{{ $item->unit_pemilik }}', '{{ $item->lokasi_link_repositori }}')" 
                                            class="hover:underline text-left cursor-pointer font-bold text-[#005fb8]" 
                                            title="Klik untuk rincian">
                                        {{ $item->kode_aset_km }}
                                    </button>
                                </td>
                                <td class="p-2.5 border-r border-gray-200">
                                    <div class="font-medium text-gray-900">{{ $item->nama_aset_pengetahuan }}</div>
                                    <div class="text-[11px] text-gray-500 truncate max-w-xs">{{ $item->deskripsi_ringkas ?? '-' }}</div>
                                </td>
                                
                                <td class="p-2.5 text-center text-gray-800 border-r border-gray-200">
                                    {{ $item->jenis_pengetahuan }}
                                </td>

                                <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $item->kategori_pengetahuan }}</td>
                                
                                <td class="p-2.5 border-r border-gray-200 space-y-0.5">
                                    @if(!empty($item->asset?->nama_aset))
                                        <div class="text-gray-800 text-[11px]">
                                            <span class="font-medium text-gray-500">Aset:</span> {{ $item->asset->nama_aset }}
                                        </div>
                                    @endif

                                    @if(!empty($item->risk?->kode_risiko))
                                        <div class="text-gray-800 text-[11px]">
                                            <span class="font-medium text-gray-500">Risiko:</span> {{ $item->risk->kode_risiko }}
                                        </div>
                                    @endif

                                    @if(empty($item->asset?->nama_aset) && empty($item->risk?->kode_risiko))
                                        <span class="text-gray-400 text-[11px]">Umum</span>
                                    @endif
                                </td>

                                <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $item->unit_pemilik }}</td>
                                <td class="p-2.5 text-center text-[11px] text-gray-700 border-r border-gray-200">
                                    {{ $item->tingkat_aksesibilitas }}
                                </td>
                                <td class="p-2.5 text-center border-r border-gray-200">
    @if($item->lokasi_link_repositori)
        @php
            $rawLink = trim($item->lokasi_link_repositori);
            $isExternalUrl = str_starts_with($rawLink, 'http://') || str_starts_with($rawLink, 'https://') || str_starts_with($rawLink, 'www.');
            $targetUrl = $isExternalUrl ? (str_starts_with($rawLink, 'http') ? $rawLink : 'https://' . $rawLink) : route('knowledge.download', $item->id);
        @endphp
        <a href="{{ $targetUrl }}" target="_blank" rel="noopener noreferrer" title="Buka Tautan Repositori" class="text-[#005fb8] hover:underline font-semibold text-[11px] inline-flex items-center gap-0.5">
            Lihat ↗
        </a>
    @else
        <span class="text-gray-400">-</span>
    @endif
</td>

                                @if(auth()->user()->role !== 'admin')
                                    <td class="p-2.5 text-center border-r border-gray-200">
                                        @if(($item->status_approval ?? 'Disetujui') === 'Disetujui')
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-teal-100 text-teal-800 rounded-[3px]">Disetujui</span>
                                        @elseif(($item->status_approval ?? '') === 'Ditolak')
                                            <div class="flex flex-col items-center gap-1">
                                                <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-800 rounded-[3px]">Ditolak</span>
                                                @if(!empty($item->alasan_penolakan))
                                                    <div class="text-[9px] text-rose-700 bg-rose-50 p-1 rounded-[3px] border border-rose-200 text-left max-w-[140px] leading-tight">
                                                        <strong>Catatan:</strong> {{ $item->alasan_penolakan }}
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-800 rounded-[3px]">Menunggu</span>
                                        @endif
                                    </td>
                                @endif

                                @if(auth()->user()->role === 'admin')
                                    <td class="p-2.5 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1">
                                            @if(isset($showArchived) && $showArchived)
                                                <form action="{{ route('knowledge.restore', $item->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" title="Pulihkan Data dari Arsip" class="bg-teal-600 hover:bg-teal-700 text-white font-medium px-2 py-0.5 rounded-[3px] text-[10px] transition cursor-pointer">
                                                        Pulihkan
                                                    </button>
                                                </form>

                                                <button type="button" 
                                                        onclick="openKMForceDeleteModal('{{ route('knowledge.force-destroy', $item->id) }}', '{{ $item->kode_aset_km }} - {{ addslashes($item->nama_aset_pengetahuan) }}')" 
                                                        class="bg-red-800 hover:bg-red-900 text-white font-medium px-2 py-0.5 rounded-[3px] text-[10px] transition cursor-pointer" 
                                                        title="Musnahkan Berkas Permanen">
                                                    Musnahkan
                                                </button>
                                            @else
                                                @if(($item->status_approval ?? '') === 'Menunggu')
                                                    <div class="inline-flex items-center gap-1">
                                                        <button type="button" onclick="openApproveModal('{{ route('knowledge.approve', $item->id) }}', '{{ $item->kode_aset_km }}', '{{ addslashes($item->nama_aset_pengetahuan) }}')" title="ACC Usulan" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-2 py-0.5 rounded-[3px] text-[10px] cursor-pointer">
                                                            ✓ ACC
                                                        </button>
                                                        <button type="button" onclick="openRejectModal('{{ route('knowledge.approve', $item->id) }}', '{{ $item->kode_aset_km }}', '{{ addslashes($item->nama_aset_pengetahuan) }}')" title="Tolak Usulan" class="bg-rose-600 hover:bg-rose-700 text-white font-medium px-1.5 py-0.5 rounded-[3px] text-[10px] cursor-pointer">
                                                            ✕
                                                        </button>
                                                    </div>
                                                @else
                                                    <button type="button" 
                                                            onclick="openDetailModal('{{ $item->kode_aset_km }}', '{{ addslashes($item->nama_aset_pengetahuan) }}', '{{ $item->jenis_pengetahuan }}', '{{ $item->kategori_pengetahuan }}', '{{ addslashes($item->deskripsi_ringkas ?? '-') }}', '{{ $item->unit_pemilik }}', '{{ $item->lokasi_link_repositori }}')" 
                                                            class="btn-win11-action cursor-pointer text-[10px] py-0.5 px-2" 
                                                            title="Lihat Rincian">
                                                        Detail
                                                    </button>
                                                    <a href="{{ route('knowledge.edit', $item->id) }}" 
                                                       title="Ubah Data Pengetahuan" 
                                                       class="btn-win11-action cursor-pointer text-[10px] py-0.5 px-2">
                                                        Edit
                                                    </a>
                                                    <button type="button" onclick="openKMDeleteModal('{{ route('knowledge.destroy', $item->id) }}', '{{ addslashes($item->nama_aset_pengetahuan) }}')" title="Hapus Aset" class="bg-red-600 hover:bg-red-700 text-white font-medium px-2 py-0.5 rounded-[3px] text-[10px] transition cursor-pointer">
                                                        Hapus
                                                    </button>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="p-6 text-center text-gray-500 italic">
                                    {{ isset($showArchived) && $showArchived ? 'Tidak ada data aset di dalam arsip.' : 'Belum ada data aset pengetahuan.' }}
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noDataSearchRow" class="hidden">
                            <td colspan="10" class="py-8 text-center text-gray-500 italic">
                                Data tidak ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- PAGINASI DATA -->
            <div class="pt-2 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-500 gap-2">
                <div>
                    @if(method_exists($assets, 'firstItem'))
                        Menampilkan {{ $assets->firstItem() ?? 0 }} sampai {{ $assets->lastItem() ?? 0 }} dari {{ $assets->total() }} data
                    @else
                        Total Menampilkan {{ $assets->count() }} data
                    @endif
                </div>
                <div>
                    @if(method_exists($assets, 'links'))
                        {{ $assets->links() }}
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL POPUP PREVIEW PDF (WIN11 STYLE) -->
    <div id="kmPdfPreviewModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 backdrop-blur-xs p-3 sm:p-5 transition-opacity duration-200">
        <div class="w-full max-w-5xl h-[88vh] bg-white border border-gray-200 rounded-[8px] shadow-2xl flex flex-col overflow-hidden animate-fade-in">
            <!-- Header Modal -->
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center shrink-0">
                <span class="text-sm flex items-center gap-2">
                    📄 Pratinjau Register Aset Pengetahuan SPBE (PDF)
                </span>
                <div class="flex items-center gap-2">
                    <a id="btnDownloadKmPdfModal" href="#" target="_blank" class="btn-win11-primary py-1 px-3 text-xs cursor-pointer" title="Buka / Unduh File PDF">
                        ⬇️ Unduh PDF
                    </a>
                    <button type="button" onclick="closeKMPdfPreviewModal()" class="text-gray-400 hover:text-gray-600 font-bold text-base focus:outline-none cursor-pointer leading-none">&times;</button>
                </div>
            </div>
            
            <!-- Body Modal (Iframe PDF Viewer) -->
            <div class="flex-1 bg-gray-100 relative overflow-hidden">
                <div id="kmPdfLoadingSpinner" class="absolute inset-0 flex items-center justify-center bg-white/80 z-10">
                    <div class="flex items-center gap-2 text-xs font-semibold text-gray-600">
                        <svg class="animate-spin h-5 w-5 text-[#005fb8]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memuat Pratinjau Laporan KM PDF...
                    </div>
                </div>
                <iframe id="kmPdfFrame" class="w-full h-full border-none" src="" onload="hideKMPdfSpinner()"></iframe>
            </div>

            <!-- Footer Modal -->
            <div class="px-5 py-2.5 bg-[#f9f9f9] border-t border-gray-200 flex justify-between items-center text-xs text-gray-500 shrink-0">
                <button type="button" onclick="closeKMPdfPreviewModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL RINCIAN DETAIL (WIN11 DIALOG) -->
    <div id="kmDetailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center">
                <span class="tracking-wide text-sm">Rincian Aset Pengetahuan</span>
                <button type="button" onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>

            <div class="p-5 text-xs space-y-2.5 text-gray-700">
                <div class="grid grid-cols-3 gap-1 border-b border-gray-100 pb-2">
                    <span class="font-semibold text-gray-500">Kode ID</span>
                    <span id="dt_kode" class="col-span-2 font-mono font-bold text-[#005fb8]"></span>
                </div>

                <div class="grid grid-cols-3 gap-1 border-b border-gray-100 pb-2">
                    <span class="font-semibold text-gray-500">Nama Pengetahuan</span>
                    <span id="dt_nama" class="col-span-2 font-semibold text-gray-900"></span>
                </div>

                <div class="grid grid-cols-3 gap-1 border-b border-gray-100 pb-2">
                    <span class="font-semibold text-gray-500">Jenis & Kategori</span>
                    <span id="dt_jenis_kategori" class="col-span-2"></span>
                </div>

                <div class="grid grid-cols-3 gap-1 border-b border-gray-100 pb-2">
                    <span class="font-semibold text-gray-500">Unit Pemilik</span>
                    <span id="dt_unit" class="col-span-2"></span>
                </div>

                <div class="grid grid-cols-3 gap-1 border-b border-gray-100 pb-2">
                    <span class="font-semibold text-gray-500">Deskripsi</span>
                    <span id="dt_deskripsi" class="col-span-2 text-gray-600"></span>
                </div>
                
                <div class="bg-gray-50 p-3 rounded-[6px] border border-gray-200 flex items-center justify-between mt-2">
                    <span class="font-semibold text-gray-700">Berkas / Repositori:</span>
                    <div id="dt_repo_container"></div>
                </div>
            </div>

            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end">
                <button type="button" onclick="closeDetailModal()" class="btn-win11-primary py-1 px-5 text-xs cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL PERSETUJUAN (APPROVE) -->
    <div id="kmApproveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-emerald-600 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Konfirmasi Validasi (ACC)</span>
                <button type="button" onclick="closeApproveModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <form id="kmApproveForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="setujui">
                <div class="p-5 text-xs text-gray-700 space-y-3">
                    <p>Apakah Anda yakin ingin menyetujui / memvalidasi usulan aset pengetahuan berikut?</p>
                    <div class="p-2.5 bg-emerald-50 border border-emerald-200 rounded-[4px] font-bold text-emerald-900" id="acc_nama_km">-</div>
                </div>
                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="btn-win11-primary py-1 px-4 text-xs cursor-pointer">Ya, Disetujui</button>
                    <button type="button" onclick="closeApproveModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL PENOLAKAN (REJECT) -->
    <div id="kmRejectModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-rose-600 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Konfirmasi Penolakan Usulan</span>
                <button type="button" onclick="closeRejectModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            
            <form id="kmRejectForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="tolak">

                <div class="p-5 text-xs text-gray-700 space-y-3">
                    <p>Apakah Anda yakin ingin menolak usulan aset pengetahuan berikut?</p>
                    <div class="p-2.5 bg-rose-50 border border-rose-200 rounded-[4px] font-bold text-rose-900" id="rej_nama_km">-</div>
                    
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Catatan / Alasan Penolakan <span class="text-rose-600">*</span></label>
                        <textarea name="alasan_penolakan" rows="3" required placeholder="Contoh: Tautan repositori dokumen tidak bisa dibuka/akses terbatas..." class="win11-input w-full p-2"></textarea>
                    </div>
                </div>

                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer">Ya, Tolak Usulan</button>
                    <button type="button" onclick="closeRejectModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL HAPUS SEMENTARA (ARSIP) -->
    <div id="kmDeleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-red-600 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Konfirmasi Hapus Aset</span>
                <button type="button" onclick="closeKMDeleteModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <form id="kmDeleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="p-5 text-xs text-gray-700 space-y-3">
                    <p>Apakah Anda yakin ingin memindahkan data aset pengetahuan berikut ke dalam <strong>Arsip</strong>?</p>
                    <div class="p-2.5 bg-red-50 border border-red-200 rounded-[4px] font-bold text-red-900" id="del_nama_km">-</div>
                </div>
                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer">Ya, Arsipkan</button>
                    <button type="button" onclick="closeKMDeleteModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL PEMUSNAHAN PERMANEN -->
    <div id="kmForceDeleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-red-800 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Pemusnahan Permanen Aset</span>
                <button type="button" onclick="closeKMForceDeleteModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>

            <form id="kmForceDeleteForm" method="POST" action="">
                @csrf
                @method('DELETE')

                <div class="p-5 text-xs text-gray-700 space-y-3">
                    <div class="p-2.5 bg-red-50 border border-red-200 text-red-900 rounded-[4px]">
                        <p class="font-bold">PERINGATAN SISTEM SPBE:</p>
                        <p class="mt-0.5">Tindakan ini akan <strong>menghapus data dan berkas fisik secara permanen</strong> dari basis data dan media penyimpanan server.</p>
                    </div>

                    <div>
                        <p class="text-gray-600">Aset yang akan dimusnahkan: <strong id="force_del_nama_km" class="text-gray-900 block font-mono mt-0.5"></strong></p>
                    </div>

                    <div>
                        <label for="nomor_bap" class="block font-semibold text-gray-800 mb-1">Nomor Berita Acara Pemusnahan (BAP) <span class="text-rose-600">*</span></label>
                        <input type="text" name="nomor_bap" id="nomor_bap" required placeholder="Contoh: BAP/045/DISKOMINFO/2026" class="win11-input w-full p-2">
                    </div>

                    <div>
                        <label for="alasan_pemusnahan" class="block font-semibold text-gray-800 mb-1">Alasan Pemusnahan Berkas <span class="text-rose-600">*</span></label>
                        <textarea name="alasan_pemusnahan" id="alasan_pemusnahan" rows="2" required placeholder="Contoh: Masa retensi dokumen telah habis..." class="win11-input w-full p-2"></textarea>
                    </div>
                </div>

                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="bg-red-800 hover:bg-red-900 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer">Ya, Musnahkan Berkas</button>
                    <button type="button" onclick="closeKMForceDeleteModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
    /* LOGIK PREVIEW PDF KM */
    function openKMPdfPreviewModal(pdfUrl) {
        const modal = document.getElementById('kmPdfPreviewModal');
        const frame = document.getElementById('kmPdfFrame');
        const downloadBtn = document.getElementById('btnDownloadKmPdfModal');
        const spinner = document.getElementById('kmPdfLoadingSpinner');

        if (modal && frame) {
            spinner.classList.remove('hidden');
            frame.src = pdfUrl;
            downloadBtn.href = pdfUrl;
            modal.classList.remove('hidden');
        }
    }

    function closeKMPdfPreviewModal() {
        const modal = document.getElementById('kmPdfPreviewModal');
        const frame = document.getElementById('kmPdfFrame');
        if (modal) {
            modal.classList.add('hidden');
            if (frame) frame.src = '';
        }
    }

    function hideKMPdfSpinner() {
        const spinner = document.getElementById('kmPdfLoadingSpinner');
        if (spinner) spinner.classList.add('hidden');
    }

    function dismissApprovedNotification() {
        const banner = document.getElementById('km-approved-banner');
        if (banner) {
            banner.style.opacity = '0';
            setTimeout(() => { banner.remove(); }, 300);
        }

        const userId = "{{ auth()->id() }}";
        localStorage.setItem('km_approved_read_' + userId, 'true');

        const sidebarBadges = document.querySelectorAll('.approved-sidebar-badge');
        sidebarBadges.forEach(badge => {
            badge.style.display = 'none';
        });
    }

    function toggleArchiveView(element) {
        if (element.checked) {
            window.location.href = "{{ route('knowledge.index') }}?archived=true";
        } else {
            window.location.href = "{{ route('knowledge.index') }}";
        }
    }

    function openDetailModal(kode, nama, jenis, kategori, deskripsi, unit, downloadUrl) {
    document.getElementById('dt_kode').innerText = kode;
    document.getElementById('dt_nama').innerText = nama;
    document.getElementById('dt_jenis_kategori').innerText = `${jenis} (${kategori})`;
    document.getElementById('dt_unit').innerText = unit;
    document.getElementById('dt_deskripsi').innerText = deskripsi;

    const repoContainer = document.getElementById('dt_repo_container');
    if (downloadUrl && downloadUrl !== 'null' && downloadUrl !== '') {
        let cleanUrl = downloadUrl.trim();
        let validHref = cleanUrl;
        
        if (cleanUrl.startsWith('http://') || cleanUrl.startsWith('https://')) {
            validHref = cleanUrl;
        } else if (cleanUrl.startsWith('www.')) {
            validHref = 'https://' + cleanUrl;
        } else if (!cleanUrl.startsWith('/storage/')) {
            validHref = 'https://' + cleanUrl;
        }

        repoContainer.innerHTML = `<a href="${validHref}" target="_blank" rel="noopener noreferrer" class="btn-win11-primary text-[11px] py-1 px-3"><span>Buka Berkas</span> ↗</a>`;
    } else {
        repoContainer.innerHTML = `<span class="text-gray-400">Tidak ada berkas/tautan</span>`;
    }

    document.getElementById('kmDetailModal').classList.remove('hidden');
}

    function closeDetailModal() {
        document.getElementById('kmDetailModal').classList.add('hidden');
    }

    function searchKMTable() {
        const inputSearch = document.getElementById("searchInput").value.toLowerCase().trim();
        const selectedCategory = $('#kmCategoryFilter').val() ? $('#kmCategoryFilter').val().toLowerCase().trim() : '';
        const rows = document.querySelectorAll(".km-row");
        const noDataRow = document.getElementById("noDataSearchRow");
        let visibleCount = 0;

        rows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            const matchesSearch = !inputSearch || rowText.includes(inputSearch);
            const matchesCategory = !selectedCategory || rowText.includes(selectedCategory);

            if (matchesSearch && matchesCategory) {
                row.style.display = "";
                visibleCount++;
            } else {
                row.style.display = "none";
            }
        });

        if (visibleCount === 0) {
            if (noDataRow) noDataRow.classList.remove("hidden");
        } else {
            if (noDataRow) noDataRow.classList.add("hidden");
        }
    }

    function resetKMFilter() {
        document.getElementById("searchInput").value = "";
        $('#kmCategoryFilter').val(null).trigger('change');
        searchKMTable();
    }

    function openApproveModal(actionUrl, kodeKm, namaKm) {
        document.getElementById('kmApproveForm').action = actionUrl;
        document.getElementById('acc_nama_km').innerText = `${kodeKm} - ${namaKm}`;
        document.getElementById('kmApproveModal').classList.remove('hidden');
    }
    function closeApproveModal() {
        document.getElementById('kmApproveModal').classList.add('hidden');
    }

    function openRejectModal(actionUrl, kodeKm, namaKm) {
        document.getElementById('kmRejectForm').action = actionUrl;
        document.getElementById('rej_nama_km').innerText = `${kodeKm} - ${namaKm}`;
        document.getElementById('kmRejectModal').classList.remove('hidden');
    }
    function closeRejectModal() {
        document.getElementById('kmRejectModal').classList.add('hidden');
    }

    function openKMDeleteModal(deleteUrl, namaKm) {
        document.getElementById('kmDeleteForm').action = deleteUrl;
        document.getElementById('del_nama_km').innerText = namaKm;
        document.getElementById('kmDeleteModal').classList.remove('hidden');
    }
    function closeKMDeleteModal() {
        document.getElementById('kmDeleteModal').classList.add('hidden');
    }

    function openKMForceDeleteModal(actionUrl, labelAset) {
        document.getElementById('kmForceDeleteForm').action = actionUrl;
        document.getElementById('force_del_nama_km').innerText = labelAset;
        document.getElementById('nomor_bap').value = '';
        document.getElementById('alasan_pemusnahan').value = '';
        document.getElementById('kmForceDeleteModal').classList.remove('hidden');
    }

    function closeKMForceDeleteModal() {
        document.getElementById('kmForceDeleteModal').classList.add('hidden');
    }

    function closeKMFlash() {
        const flashBox = document.getElementById('km-flash-box');
        if (flashBox) {
            flashBox.style.opacity = '0';
            setTimeout(() => { flashBox.remove(); }, 300);
        }
    }

    $(document).ready(function() {$('#kmCategoryFilter').select2({
            width: '100%',
            placeholder: function(){
                return $(this).attr('placeholder') || "-- Semua Jenis Pengetahuan --";
            },
            allowClear: false
        }).on('change', function() {
            searchKMTable();
        });

        const userId = "{{ auth()->id() }}";
        const currentApprovedCount = "{{ $approvedCount ?? 0 }}";
        const lastSeenCount = localStorage.getItem('km_approved_count_' + userId);

        if (lastSeenCount !== currentApprovedCount) {
            localStorage.removeItem('km_approved_read_' + userId);
            localStorage.setItem('km_approved_count_' + userId, currentApprovedCount);
        }

        const isRead = localStorage.getItem('km_approved_read_' + userId) === 'true';
        if (isRead) {
            const banner = document.getElementById('km-approved-banner');
            if (banner) banner.style.display = 'none';

            const sidebarBadges = document.querySelectorAll('.approved-sidebar-badge');
            sidebarBadges.forEach(badge => {
                badge.style.display = 'none';
            });
        }

        const flashBox = document.getElementById('km-flash-box');
        if (flashBox) setTimeout(() => { closeKMFlash(); }, 4000);

        const errorFlash = document.getElementById('km-error-flash');
        if (errorFlash) setTimeout(() => { errorFlash.remove(); }, 4000);
    });

    window.onclick = function(e) {
        if (e.target == document.getElementById('kmPdfPreviewModal')) closeKMPdfPreviewModal();
        if (e.target == document.getElementById('kmDeleteModal')) closeKMDeleteModal();
        if (e.target == document.getElementById('kmDetailModal')) closeDetailModal();
        if (e.target == document.getElementById('kmApproveModal')) closeApproveModal();
        if (e.target == document.getElementById('kmRejectModal')) closeRejectModal();
        if (e.target == document.getElementById('kmForceDeleteModal')) closeKMForceDeleteModal();
    }
    </script>
</x-app-layout>