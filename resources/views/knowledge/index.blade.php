<x-app-layout>
    <style>
        .select2-container--default .select2-selection--single {
            height: 34px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 4px !important;
            background: #ffffff !important;
            display: flex !important;
            align-items: center !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px !important;
            color: #374151 !important;
            padding-left: 10px !important;
            font-size: 12px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px !important;
            right: 6px !important;
        }
        .select2-dropdown {
            border: 1px solid #d1d5db !important;
            border-radius: 4px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
            font-size: 12px !important;
            z-index: 9999 !important;
        }
        .select2-search--dropdown {
            padding: 5px 6px !important;
        }
        .select2-search--dropdown .select2-search__field {
            border: 1px solid #d1d5db !important;
            border-radius: 3px !important;
            padding: 4px 8px !important;
            font-size: 12px !important;
            outline: none !important;
        }
        .select2-results__options {
            max-height: 200px !important;
            overflow-y: auto !important;
        }
        .select2-results__option {
            padding: 6px 10px !important;
            font-size: 12px !important;
            color: #1f2937 !important;
        }
        .select2-container--default .select2-results__option--highlighted[aria-selected],
        .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: #2563eb !important;
            color: #ffffff !important;
        }
    </style>

    <div class="max-w-7xl mx-auto space-y-4 px-2 sm:px-4">
        
        <div>
            <h1 class="text-xl font-bold text-[#159a48] tracking-tight">
                Sistem Informasi Manajemen Pengetahuan (Knowledge Management)
            </h1>
            <nav class="flex flex-wrap text-xs text-gray-500 gap-1.5 mt-2 bg-white px-4 py-2.5 rounded border border-gray-200 shadow-2xs">
                <a href="{{ route('dashboard') }}" class="hover:text-[#159a48] transition-colors font-medium">
                    PORTAL
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-500">Manajemen TIK</span>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-semibold">Register Aset Pengetahuan</span>
            </nav>
        </div>

        {{-- Flash Message Success --}}
        @if(session('success'))
            <div id="km-flash-box" class="p-3 bg-emerald-50 border border-emerald-300 text-emerald-950 text-xs rounded flex items-center justify-between font-medium transition-opacity duration-300">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="closeKMFlash()" class="text-emerald-700 hover:text-emerald-950 font-bold px-2 py-0.5 text-xs transition active:scale-90 focus:outline-none cursor-pointer">✕</button>
            </div>
        @endif

        {{-- Flash Message Error --}}
        @if(session('error'))
            <div id="km-error-flash" class="p-3 bg-red-50 border border-red-300 text-red-950 text-xs rounded font-medium">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Aset Pengetahuan</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ method_exists($assets, 'total') ? $assets->total() : $assets->count() }}</p>
            </div>

            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Explicit (Dokumen/SOP)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalExplicit ?? 0 }}</p>
            </div>

            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs sm:col-span-2 lg:col-span-1 transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Tacit (Keahlian/SME)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalTacit ?? 0 }}</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded p-4 shadow-2xs space-y-3">
            <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider">
                    Aktivitas Terbaru
                </h3>
                
                <a href="{{ route('knowledge.logs') }}" class="text-[11px] font-bold text-[#159a48] hover:underline transition-all">
                    Lihat Semua Riwayat ↗
                </a>
            </div>

            <div class="space-y-2">
                @forelse($recentActivities as $act)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs py-1 border-b border-gray-50 last:border-none gap-1 sm:gap-0">
                        <div class="flex items-center gap-2.5">
                            @if($act->aksi === 'dibuat')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-100 text-emerald-800 rounded">dibuat</span>
                            @elseif($act->aksi === 'diperbarui')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-sky-100 text-sky-800 rounded">diperbarui</span>
                            @elseif($act->aksi === 'divalidasi')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-teal-100 text-teal-800 rounded">divalidasi</span>
                            @elseif($act->aksi === 'ditolak')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-800 rounded">ditolak</span>
                            @elseif($act->aksi === 'dipulihkan')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-purple-100 text-purple-800 rounded">dipulihkan</span>
                            @else
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-gray-100 text-gray-800 rounded">{{ $act->aksi }}</span>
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

        <div class="bg-white border border-gray-200 rounded p-5 space-y-4 shadow-2xs">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-100 pb-3 gap-2">
                <h2 class="text-base font-semibold text-[#20b2aa]">
                    {{ isset($showArchived) && $showArchived ? 'Daftar Arsip Aset Pengetahuan (KM SPBE)' : 'Register Aset Pengetahuan (KM SPBE)' }}
                </h2>
                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    <a href="{{ route('knowledge.create') }}" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium px-3.5 py-1.5 rounded text-xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 shadow-xs cursor-pointer">
                        + Tambah Aset KM
                    </a>
                </div>
            </div>

            @if(isset($showArchived) && $showArchived)
                <div class="p-3 bg-amber-50 border border-amber-300 text-amber-900 text-xs rounded">
                    <strong>Mode Arsip Aktif:</strong> Menampilkan daftar aset pengetahuan yang telah diarsipkan/dihapus sementara.
                </div>
            @endif

            @if(auth()->user()->role !== 'admin' && isset($rejectedCount) && $rejectedCount > 0)
                <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-900 text-xs rounded flex items-center justify-between shadow-2xs">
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
                <div id="km-approved-banner" class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs rounded flex items-center justify-between shadow-2xs transition-all duration-300">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 bg-emerald-600 text-white font-bold rounded-full flex items-center justify-center text-[10px]">
                            ✓
                        </div>
                        <span>
                            <strong>Kabar Baik!</strong> Anda memiliki <strong>{{ $approvedCount }} usulan aset pengetahuan</strong> yang baru saja disetujui/divalidasi oleh Admin dalam 24 jam terakhir.
                        </span>
                    </div>
                    <button type="button" onclick="dismissApprovedNotification()" title="Tutup Notifikasi" class="text-emerald-700 hover:text-emerald-950 font-bold px-2 py-0.5 text-xs focus:outline-none cursor-pointer">
                        ✕
                    </button>
                </div>
            @endif

            @if(auth()->user()->role === 'admin' && (!isset($showArchived) || !$showArchived))
                @php
                    $pendingKM = $assets->where('status_approval', 'Menunggu');
                @endphp

                @if($pendingKM->count() > 0)
                    <div class="bg-amber-50/70 border border-amber-200 rounded p-4 space-y-3 shadow-2xs">
                        <div class="flex items-center justify-between border-b border-amber-200 pb-2">
                            <span class="text-amber-900 font-bold text-xs">Antrean Usulan Aset Pengetahuan Baru (Perlu Validasi Admin)</span>
                            <span class="bg-amber-200 text-amber-900 font-bold px-2 py-0.5 rounded text-[10px]">
                                {{ $pendingKM->count() }} Usulan Menunggu
                            </span>
                        </div>

                        <div class="overflow-x-auto rounded border border-amber-200 bg-white">
                            <table class="min-w-full text-left text-xs divide-y divide-amber-200">
                                <thead class="bg-amber-100/60 text-amber-900 font-bold">
                                    <tr>
                                        <th class="p-2.5 w-28 border-r border-amber-200">Kode ID</th>
                                        <th class="p-2.5 border-r border-amber-200">Nama Aset Pengetahuan</th>
                                        <th class="p-2.5 w-24 text-center border-r border-amber-200">Jenis</th>
                                        <th class="p-2.5 w-36 border-r border-amber-200">Unit Pemilik</th>
                                        <th class="p-2.5 text-center w-36">Aksi Validasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-amber-100 text-gray-800">
                                    @foreach($pendingKM as $pKm)
                                        <tr class="hover:bg-amber-50/50 transition-colors">
                                            <td class="p-2.5 font-mono font-bold text-[#20b2aa] border-r border-amber-100">{{ $pKm->kode_aset_km }}</td>
                                            <td class="p-2.5 font-semibold text-gray-900 border-r border-amber-100">{{ $pKm->nama_aset_pengetahuan }}</td>
                                            <td class="p-2.5 text-center border-r border-amber-100">{{ $pKm->jenis_pengetahuan }}</td>
                                            <td class="p-2.5 text-gray-700 border-r border-amber-100">{{ $pKm->unit_pemilik }}</td>
                                            <td class="p-2.5 text-center whitespace-nowrap">
                                                <div class="inline-flex gap-1 items-center">
                                                    <button type="button" 
                                                            onclick="openDetailModal('{{ $pKm->kode_aset_km }}', '{{ addslashes($pKm->nama_aset_pengetahuan) }}', '{{ $pKm->jenis_pengetahuan }}', '{{ $pKm->kategori_pengetahuan }}', '{{ addslashes($pKm->deskripsi_ringkas ?? '-') }}', '{{ $pKm->unit_pemilik }}', '{{ $pKm->lokasi_link_repositori }}')" 
                                                            class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium px-2 py-0.5 rounded text-[10px] transition-all hover:-translate-y-0.5 active:scale-95 cursor-pointer">
                                                        Detail
                                                    </button>
                                                    <button type="button" onclick="openApproveModal('{{ route('knowledge.approve', $pKm->id) }}', '{{ $pKm->kode_aset_km }}', '{{ addslashes($pKm->nama_aset_pengetahuan) }}')" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-2 py-0.5 rounded text-[10px] transition-all hover:-translate-y-0.5 active:scale-95 cursor-pointer">
                                                        ✓ ACC
                                                    </button>
                                                    <button type="button" onclick="openRejectModal('{{ route('knowledge.approve', $pKm->id) }}', '{{ $pKm->kode_aset_km }}', '{{ addslashes($pKm->nama_aset_pengetahuan) }}')" class="bg-rose-600 hover:bg-rose-700 text-white font-medium px-1.5 py-0.5 rounded text-[10px] transition-all hover:-translate-y-0.5 active:scale-95 cursor-pointer">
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
                        <input type="text" id="searchInput" onkeyup="searchKMTable()" placeholder="Ketik Data Yang Anda Cari..." class="w-full text-xs rounded-l border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] focus:outline-none transition">
                        <button type="button" onclick="searchKMTable()" title="Cari Pengetahuan" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white px-3.5 py-2 text-xs font-semibold flex items-center justify-center transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                        <button type="button" onclick="resetKMFilter()" title="Segarkan Pencarian" class="bg-[#f59e0b] hover:bg-[#d97706] text-white px-3.5 py-2 rounded-r text-xs font-semibold flex items-center justify-center transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>

                    <div class="flex items-center pl-1 sm:pl-2">
                        <label class="flex items-center gap-1.5 text-xs text-gray-600 cursor-pointer select-none">
                            <input type="checkbox" id="archiveToggle" onchange="toggleArchiveView(this)" {{ isset($showArchived) && $showArchived ? 'checked' : '' }} class="rounded border-gray-300 text-[#20b2aa] focus:ring-[#20b2aa]">
                            <span>Tampilkan Arsip</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto rounded border border-gray-300 w-full">
                <table class="min-w-full text-left text-xs border-collapse divide-y divide-gray-300">
                    <thead class="bg-white text-gray-900 font-bold border-b border-gray-300">
                        <tr>
                            <th class="p-2.5 w-10 text-center border-r border-gray-300">No.</th>
                            <th class="p-2.5 w-28 border-r border-gray-300">Kode ID</th>
                            <th class="p-2.5 border-r border-gray-300">Nama Aset Pengetahuan</th>
                            <th class="p-2.5 w-20 text-center border-r border-gray-300">Jenis</th>
                            <th class="p-2.5 w-36 border-r border-gray-300">Kategori</th>
                            <th class="p-2.5 w-36 border-r border-gray-300">Korelasi Terkait</th>
                            <th class="p-2.5 w-36 border-r border-gray-300">Unit Pemilik</th>
                            <th class="p-2.5 w-24 text-center border-r border-gray-300">Akses</th>
                            <th class="p-2.5 w-20 text-center border-r border-gray-300">Repositori</th>

                            @if(auth()->user()->role !== 'admin')
                                <th class="p-2.5 w-28 text-center border-r border-gray-300">Validasi</th>
                            @endif

                            @if(auth()->user()->role === 'admin')
                                <th class="p-2.5 text-center w-36">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody id="kmTableBody" class="divide-y divide-gray-200 bg-white text-gray-800">
                        @forelse($assets as $index => $item)
                            <tr class="km-row hover:bg-gray-50/80 transition-colors">
                                <td class="p-2.5 text-center text-gray-600 border-r border-gray-200">{{ $loop->iteration }}</td>
                                <td class="p-2.5 font-mono text-gray-900 border-r border-gray-200">
                                    <button type="button" 
                                            onclick="openDetailModal('{{ $item->kode_aset_km }}', '{{ addslashes($item->nama_aset_pengetahuan) }}', '{{ $item->jenis_pengetahuan }}', '{{ $item->kategori_pengetahuan }}', '{{ addslashes($item->deskripsi_ringkas ?? '-') }}', '{{ $item->unit_pemilik }}', '{{ $item->lokasi_link_repositori }}')" 
                                            class="hover:underline text-left cursor-pointer font-medium text-[#20b2aa]" 
                                            title="Klik untuk rincian">
                                        {{ $item->kode_aset_km }}
                                    </button>
                                </td>
                                <td class="p-2.5 border-r border-gray-200">
                                    <div class="font-medium text-gray-900">{{ $item->nama_aset_pengetahuan }}</div>
                                    <div class="text-[11px] text-gray-500">{{ $item->deskripsi_ringkas ?? '-' }}</div>
                                </td>
                                
                                <td class="p-2.5 text-center text-gray-800 border-r border-gray-200">
                                    {{ $item->jenis_pengetahuan }}
                                </td>

                                <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $item->kategori_pengetahuan }}</td>
                                
                                <td class="p-2.5 border-r border-gray-200 space-y-0.5">
                                    @if(!empty($item->nama_aset_tik))
                                        <div class="text-gray-800 text-xs">
                                            <span class="font-medium text-gray-600">Aset:</span> {{ $item->nama_aset_tik }}
                                        </div>
                                    @endif

                                    @if(!empty($item->kode_risiko))
                                        <div class="text-gray-800 text-xs">
                                            <span class="font-medium text-gray-600">Risiko:</span> {{ $item->kode_risiko }}
                                        </div>
                                    @endif

                                    @if(empty($item->nama_aset_tik) && empty($item->kode_risiko))
                                        <span class="text-gray-400 text-xs">Umum</span>
                                    @endif
                                </td>

                                <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $item->unit_pemilik }}</td>
                                <td class="p-2.5 text-center text-xs text-gray-700 border-r border-gray-200">
                                    {{ $item->tingkat_aksesibilitas }}
                                </td>
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    @if($item->lokasi_link_repositori)
                                        <a href="{{ $item->lokasi_link_repositori }}" target="_blank" title="Buka Tautan Repositori" class="text-[#20b2aa] hover:underline font-medium text-[11px]">
                                            Link ↗
                                        </a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                @if(auth()->user()->role !== 'admin')
                                    <td class="p-2.5 text-center border-r border-gray-200">
                                        @if(($item->status_approval ?? 'Disetujui') === 'Disetujui')
                                            <span>Disetujui</span>
                                        @elseif(($item->status_approval ?? '') === 'Ditolak')
                                            <div class="flex flex-col items-center gap-1">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <span class="text-red-600 font-medium" title="Usulan ditolak oleh Admin. Silakan perbaiki data.">
                                                        Ditolak
                                                    </span>
                                                    <a href="{{ route('knowledge.edit', $item->id) }}" title="Perbaiki Usulan yang Ditolak" class="bg-[#ffc107] hover:bg-[#e0a800] text-slate-900 font-medium px-2 py-0.5 rounded text-[10px] transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95">
                                                        Edit
                                                    </a>
                                                </div>

                                                @if(!empty($item->alasan_penolakan))
                                                    <div class="text-[10px] text-red-700 bg-red-50 p-1.5 rounded border border-red-200 text-left mt-1 w-full max-w-[180px] leading-tight">
                                                        <strong class="block text-red-800 font-bold">Catatan:</strong> {{ $item->alasan_penolakan }}
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-gray-500">Menunggu</span>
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
                                                    <button type="submit" title="Pulihkan Data dari Arsip" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                                                        Pulihkan
                                                    </button>
                                                </form>
                                            @else
                                                @if(($item->status_approval ?? '') === 'Menunggu')
                                                    <div class="inline-flex items-center gap-1">
                                                        <button type="button" onclick="openApproveModal('{{ route('knowledge.approve', $item->id) }}', '{{ $item->kode_aset_km }}', '{{ addslashes($item->nama_aset_pengetahuan) }}')" title="ACC Usulan" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                                                            ✓ ACC
                                                        </button>
                                                        <button type="button" onclick="openRejectModal('{{ route('knowledge.approve', $item->id) }}', '{{ $item->kode_aset_km }}', '{{ addslashes($item->nama_aset_pengetahuan) }}')" title="Tolak Usulan" class="bg-rose-600 hover:bg-rose-700 text-white font-medium px-1.5 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                                                            ✕
                                                        </button>
                                                    </div>
                                                @else
                                                    <button type="button" 
                                                            onclick="openDetailModal('{{ $item->kode_aset_km }}', '{{ addslashes($item->nama_aset_pengetahuan) }}', '{{ $item->jenis_pengetahuan }}', '{{ $item->kategori_pengetahuan }}', '{{ addslashes($item->deskripsi_ringkas ?? '-') }}', '{{ $item->unit_pemilik }}', '{{ $item->lokasi_link_repositori }}')" 
                                                            class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer" 
                                                            title="Lihat Rincian">
                                                        Detail
                                                    </button>
                                                    <a href="{{ route('knowledge.edit', $item->id) }}" title="Ubah Data Pengetahuan" class="bg-[#ffc107] hover:bg-[#e0a800] text-slate-900 font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 inline-block">
                                                        Edit
                                                    </a>
                                                    <button type="button" onclick="openKMDeleteModal('{{ route('knowledge.destroy', $item->id) }}', '{{ addslashes($item->nama_aset_pengetahuan) }}')" title="Hapus Aset" class="bg-red-600 hover:bg-red-700 text-white font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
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
                                <td colspan="{{ auth()->user()->role === 'admin' ? 10 : 10 }}" class="p-6 text-center text-gray-500 italic">
                                    {{ isset($showArchived) && $showArchived ? 'Tidak ada data aset di dalam arsip.' : 'Belum ada data aset pengetahuan.' }}
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noDataSearchRow" class="hidden">
                            <td colspan="{{ auth()->user()->role === 'admin' ? 10 : 10 }}" class="py-8 text-center text-gray-500 italic">
                                Data tidak ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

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

    <div id="kmDetailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-300 rounded shadow-md overflow-hidden">
            <div class="bg-gray-100 text-gray-900 px-4 py-2.5 font-bold border-b border-gray-300 text-xs flex justify-between items-center">
                <span>Rincian Aset Pengetahuan</span>
                <button onclick="closeDetailModal()" class="text-gray-500 hover:text-gray-800 font-bold text-sm focus:outline-none cursor-pointer">✕</button>
            </div>

            <div class="p-4 text-xs space-y-2.5 text-gray-700">
                <div class="grid grid-cols-3 gap-1 border-b pb-1.5">
                    <span class="font-bold text-gray-500">Kode ID</span>
                    <span id="dt_kode" class="col-span-2 font-mono font-semibold text-gray-900"></span>
                </div>

                <div class="grid grid-cols-3 gap-1 border-b pb-1.5">
                    <span class="font-bold text-gray-500">Nama Pengetahuan</span>
                    <span id="dt_nama" class="col-span-2 font-semibold text-gray-900"></span>
                </div>

                <div class="grid grid-cols-3 gap-1 border-b pb-1.5">
                    <span class="font-bold text-gray-500">Jenis & Kategori</span>
                    <span id="dt_jenis_kategori" class="col-span-2"></span>
                </div>

                <div class="grid grid-cols-3 gap-1 border-b pb-1.5">
                    <span class="font-bold text-gray-500">Unit Pemilik</span>
                    <span id="dt_unit" class="col-span-2"></span>
                </div>

                <div class="grid grid-cols-3 gap-1 border-b pb-1.5">
                    <span class="font-bold text-gray-500">Deskripsi</span>
                    <span id="dt_deskripsi" class="col-span-2 text-gray-600"></span>
                </div>
                
                <div class="bg-gray-50 p-2.5 rounded border border-gray-200 flex items-center justify-between mt-2">
                    <span class="font-semibold text-gray-700">Berkas / Repositori:</span>
                    <div id="dt_repo_container"></div>
                </div>
            </div>

            <div class="px-4 pb-3 flex justify-end">
                <button type="button" onclick="closeDetailModal()" class="bg-gray-800 hover:bg-gray-900 text-white font-medium text-xs py-1 px-3.5 rounded transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <div id="kmApproveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white rounded shadow-md overflow-hidden border border-gray-200">
            <div class="bg-emerald-600 text-white px-4 py-2.5 flex justify-between items-center font-bold text-xs">
                <span>Konfirmasi Validasi (ACC)</span>
                <button type="button" onclick="closeApproveModal()" class="text-white hover:text-gray-200 font-bold focus:outline-none cursor-pointer">✕</button>
            </div>
            <div class="p-5 text-gray-700 text-xs leading-relaxed border-b border-gray-100">
                Apakah Anda yakin ingin menyetujui / memvalidasi usulan aset pengetahuan <span id="acc_nama_km" class="font-bold text-gray-900"></span>?
            </div>
            <div class="px-4 py-2.5 bg-gray-50 flex justify-end gap-2">
                <button type="button" onclick="closeApproveModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">
                    Batal
                </button>
                <form id="kmApproveForm" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="action" value="setujui">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">
                        Ya, Disetujui
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div id="kmRejectModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white rounded shadow-md overflow-hidden border border-gray-200">
            <div class="bg-rose-600 text-white px-4 py-2.5 flex justify-between items-center font-bold text-xs">
                <span>Konfirmasi Penolakan Usulan</span>
                <button type="button" onclick="closeRejectModal()" class="text-white hover:text-gray-200 font-bold focus:outline-none cursor-pointer">✕</button>
            </div>
            
            <form id="kmRejectForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="tolak">

                <div class="p-5 text-gray-700 text-xs leading-relaxed space-y-3">
                    <p>Apakah Anda yakin ingin menolak usulan aset pengetahuan <span id="rej_nama_km" class="font-bold text-gray-900"></span>?</p>
                    
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Catatan / Alasan Penolakan (Wajib):</label>
                        <textarea name="alasan_penolakan" rows="3" required placeholder="Contoh: Tautan repositori dokumen tidak bisa dibuka/akses terbatas. Mohon perbaiki link Google Drive..." class="w-full text-xs rounded border border-gray-300 p-2 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 outline-none"></textarea>
                    </div>
                </div>

                <div class="px-4 py-2.5 bg-gray-50 flex justify-end gap-2 border-t border-gray-100">
                    <button type="button" onclick="closeRejectModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-medium py-1 px-3 rounded text-xs transition cursor-pointer">
                        Ya, Tolak Usulan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="kmDeleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white rounded shadow-md overflow-hidden border border-gray-200">
            <div class="bg-red-600 text-white px-4 py-2.5 flex justify-between items-center font-bold text-xs">
                <span>Konfirmasi Hapus</span>
                <button type="button" onclick="closeKMDeleteModal()" class="text-white hover:text-gray-200 font-bold focus:outline-none cursor-pointer">✕</button>
            </div>
            <div class="p-5 text-gray-700 text-xs leading-relaxed border-b border-gray-100">
                Yakin untuk memindahkan aset pengetahuan <span id="del_nama_km" class="font-bold text-gray-900"></span> ke Arsip?
            </div>
            <div class="px-4 py-2.5 bg-gray-50 flex justify-end gap-2">
                <button type="button" onclick="closeKMDeleteModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">
                    Batal
                </button>
                <form id="kmDeleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">
                        Ya, Arsipkan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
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

    function openDetailModal(kode, nama, jenis, kategori, deskripsi, unit, repoUrl) {
        document.getElementById('dt_kode').innerText = kode;
        document.getElementById('dt_nama').innerText = nama;
        document.getElementById('dt_jenis_kategori').innerText = `${jenis} (${kategori})`;
        document.getElementById('dt_unit').innerText = unit;
        document.getElementById('dt_deskripsi').innerText = deskripsi;

        const repoContainer = document.getElementById('dt_repo_container');
        if (repoUrl && repoUrl !== 'null' && repoUrl !== '') {
            repoContainer.innerHTML = `<a href="${repoUrl}" target="_blank" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium px-2.5 py-1 rounded text-xs inline-flex items-center gap-1 transition"><span>Buka Tautan</span> ↗</a>`;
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

    function closeKMFlash() {
        const flashBox = document.getElementById('km-flash-box');
        if (flashBox) {
            flashBox.style.opacity = '0';
            setTimeout(() => { flashBox.remove(); }, 300);
        }
    }

    $(document).ready(function() {
        $('#kmCategoryFilter').select2({
            width: '100%',
            placeholder: "-- Semua Jenis Pengetahuan --",
            allowClear: true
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
        if (flashBox) {
            setTimeout(() => { closeKMFlash(); }, 4000);
        }

        const errorFlash = document.getElementById('km-error-flash');
        if (errorFlash) {
            setTimeout(() => { errorFlash.remove(); }, 4000);
        }
    });

    window.onclick = function(e) {
        if (e.target == document.getElementById('kmDeleteModal')) closeKMDeleteModal();
        if (e.target == document.getElementById('kmDetailModal')) closeDetailModal();
        if (e.target == document.getElementById('kmApproveModal')) closeApproveModal();
        if (e.target == document.getElementById('kmRejectModal')) closeRejectModal();
    }
    </script>
</x-app-layout>