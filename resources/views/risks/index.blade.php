<x-app-layout>
    <style>
        .select2-container--default .select2-selection--single {
            height: 34px !important;
            border: 1px solid #c5c5c5 !important;
            border-radius: 2px !important;
            background: #fdfdfd linear-gradient(to bottom, #ffffff 0%, #eeeeee 100%) !important;
            display: flex !important;
            align-items: center !important;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.2) !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px !important;
            color: #333333 !important;
            padding-left: 8px !important;
            font-size: 13px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px !important;
            right: 4px !important;
        }
        .select2-dropdown {
            border: 1px solid #4a90e2 !important;
            border-top: none !important;
            border-radius: 0 0 2px 2px !important;
            box-shadow: 0 4px 5px rgba(0, 0, 0, 0.15) !important;
            font-size: 13px !important;
            z-index: 9999 !important;
        }
        .select2-search--dropdown {
            padding: 4px 6px !important;
            background-color: #ffffff !important;
        }
        .select2-search--dropdown .select2-search__field {
            border: 1px solid #aaa !important;
            border-radius: 0 !important;
            padding: 4px 24px 4px 6px !important;
            font-size: 13px !important;
            outline: none !important;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="%23999999" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>') no-repeat right 6px center !important;
            background-size: 14px !important;
        }
        .select2-results__options {
            max-height: 220px !important;
            overflow-y: auto !important;
            padding-top: 2px !important;
        }
        .select2-results__option {
            padding: 5px 8px !important;
            font-size: 13px !important;
            color: #222222 !important;
        }
        .select2-container--default .select2-results__option--highlighted[aria-selected],
        .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: #2b72d6 !important;
            color: #ffffff !important;
        }
    </style>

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
                <span class="text-gray-500">Manajemen Risiko</span>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-semibold">Risk Register & Matrix</span>
            </nav>
        </div>

        {{-- Flash Message Success --}}
        @if(session('success'))
            <div id="risk-flash-box" class="p-3 bg-emerald-50 border border-emerald-300 text-emerald-950 text-xs rounded flex items-center justify-between font-medium transition-opacity duration-300">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="closeRiskFlash()" class="text-emerald-700 hover:text-emerald-950 font-bold px-2 py-0.5 text-xs transition active:scale-90 focus:outline-none cursor-pointer">✕</button>
            </div>
        @endif

        {{-- Flash Message Error --}}
        @if(session('error'))
            <div id="risk-error-flash" class="p-3 bg-red-50 border border-red-300 text-red-950 text-xs rounded font-medium">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Widget Statistik Ringkasan Risiko -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Analisis Risiko</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalRisiko ?? 0 }}</p>
            </div>

            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Risiko Tinggi / Sangat Tinggi</p>
                <p class="text-2xl font-bold text-rose-600 mt-1">{{ $totalHigh ?? 0 }}</p>
            </div>

            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs sm:col-span-2 lg:col-span-1 transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Risiko Termitigasi (Acceptable)</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $totalMitigated ?? 0 }}</p>
            </div>
        </div>

        <!-- Widget Riwayat Log Aktivitas -->
        <div class="bg-white border border-gray-200 rounded p-4 shadow-2xs space-y-3">
            <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider">
                    Aktivitas Terbaru Manajemen Risiko
                </h3>
                
                <a href="{{ route('risks.logs') }}" class="text-[11px] font-bold text-[#159a48] hover:underline transition-all">
                    Lihat Semua Riwayat ↗
                </a>
            </div>

            <div class="space-y-2">
                @forelse($recentActivities ?? [] as $act)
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
                    <p class="text-xs text-gray-400 italic py-1">Belum ada riwayat aktivitas risiko.</p>
                @endforelse
            </div>
        </div>

        <!-- Card Container Utama -->
        <div class="bg-white border border-gray-200 rounded p-5 space-y-4 shadow-2xs">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-100 pb-3 gap-2">
                <h2 class="text-base font-semibold text-[#20b2aa]">
                    {{ isset($showArchived) && $showArchived ? 'Daftar Arsip Analisis Risiko TIK' : 'Daftar Identifikasi & Analisis Risiko' }}
                </h2>
                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    @if(!isset($showArchived) || !$showArchived)
                        <button id="btnBulkDelete" type="button" onclick="openBulkDeleteModal()" class="hidden bg-red-600 hover:bg-red-700 text-white font-medium py-1.5 px-3 rounded text-xs items-center transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                            Hapus Terpilih (<span id="selectedCount">0</span>)
                        </button>
                        <a href="{{ route('risks.create') }}" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium px-3.5 py-1.5 rounded text-xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 shadow-xs cursor-pointer">
                            + Tambah Data
                        </a>
                    @endif
                </div>
            </div>

            @if(isset($showArchived) && $showArchived)
                <div class="p-3 bg-amber-50 border border-amber-300 text-amber-900 text-xs rounded">
                    <strong>Mode Arsip Aktif:</strong> Menampilkan daftar analisis risiko yang telah diarsipkan/dihapus sementara.
                </div>
            @endif

            {{-- NOTIFIKASI USER JIKA ADA USULAN RISIKO DITOLAK / DISETUJUI --}}
            @if(auth()->user()->role !== 'admin' && isset($rejectedCount) && $rejectedCount > 0)
                <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-900 text-xs rounded flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 bg-rose-600 text-white font-bold rounded-full flex items-center justify-center text-[10px]">
                            {{ $rejectedCount }}
                        </span>
                        <span>
                            <strong>Pemberitahuan:</strong> Anda memiliki <strong>{{ $rejectedCount }} usulan analisis risiko</strong> yang ditolak oleh Admin. Silakan klik tombol <strong>Edit</strong> untuk memperbaiki data.
                        </span>
                    </div>
                </div>
            @endif

            @if(auth()->user()->role !== 'admin' && isset($approvedCount) && $approvedCount > 0)
                <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs rounded flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 bg-emerald-600 text-white font-bold rounded-full flex items-center justify-center text-[10px]">✓</div>
                        <span>
                            <strong>Kabar Baik!</strong> Anda memiliki <strong>{{ $approvedCount }} usulan analisis risiko</strong> yang baru saja disetujui Admin dalam 24 jam terakhir.
                        </span>
                    </div>
                </div>
            @endif

            {{-- ANTREAN VALIDASI KHUSUS ADMIN (DESAIN SAMA DENGAN ASET) --}}
            @if(auth()->user()->role === 'admin' && (!isset($showArchived) || !$showArchived))
                @php
                    $pendingRisks = $risks->where('status_approval', 'Menunggu');
                @endphp

                @if($pendingRisks->count() > 0)
                    <div class="bg-white border border-gray-200 rounded p-4 space-y-3 shadow-2xs mb-4">
    <div class="flex items-center justify-between border-b border-gray-100 pb-2">
        <span class="text-gray-800 font-bold text-xs">Antrean Usulan Analisis Risiko Baru (Perlu Validasi Admin)</span>
        <span class="bg-rose-100 text-rose-800 font-bold px-2 py-0.5 rounded text-[10px]">
            {{ $pendingRisks->count() }} Usulan Menunggu
        </span>
    </div>

    <div class="overflow-x-auto rounded border border-gray-200 bg-white">
        <table class="min-w-full text-left text-xs divide-y divide-gray-200">
            <thead class="bg-gray-50 text-gray-800 font-bold">
                <tr>
                    <th class="p-2.5 w-28 border-r border-gray-200">Kode Risiko</th>
                    <th class="p-2.5 border-r border-gray-200">Aset Terkait</th>
                    <th class="p-2.5 border-r border-gray-200">Ancaman / Kejadian</th>
                    <th class="p-2.5 w-36 border-r border-gray-200">Pengusul / OPD</th>
                    <th class="p-2.5 text-center w-36">Aksi Validasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-800">
                                    @foreach($pendingRisks as $pRsk)
                                        <tr class="hover:bg-amber-50/50 transition-colors">
                                            <td class="p-2.5 font-mono font-bold text-[#20b2aa] border-r border-amber-100">{{ $pRsk->kode_risiko }}</td>
                                            <td class="p-2.5 font-semibold text-gray-900 border-r border-amber-100">{{ $pRsk->asset ? $pRsk->asset->nama_aset : '-' }}</td>
                                            <td class="p-2.5 text-gray-700 border-r border-amber-100">{{ $pRsk->ancaman }}</td>
                                            <td class="p-2.5 text-gray-700 border-r border-amber-100">{{ $pRsk->user->name ?? 'Unit Kerja' }}</td>
                                            <td class="p-2.5 text-center whitespace-nowrap">
                                                <div class="inline-flex gap-1 items-center">
                                                    <button type="button" onclick="openRiskDetailModal({{ json_encode($pRsk) }}, '{{ addslashes($pRsk->asset ? $pRsk->asset->nama_aset : '-') }}')" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium px-2 py-0.5 rounded text-[10px] transition-all hover:-translate-y-0.5 active:scale-95 cursor-pointer">
                                                        Detail
                                                    </button>
                                                    <button type="button" onclick="openRiskApproveModal('{{ route('risks.approve', $pRsk->id) }}', '{{ $pRsk->kode_risiko }}', '{{ addslashes($pRsk->ancaman) }}')" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-2 py-0.5 rounded text-[10px] transition-all hover:-translate-y-0.5 active:scale-95 cursor-pointer">
                                                        ✓ ACC
                                                    </button>
                                                    <button type="button" onclick="openRiskRejectModal('{{ route('risks.approve', $pRsk->id) }}', '{{ $pRsk->kode_risiko }}', '{{ addslashes($pRsk->ancaman) }}')" class="bg-rose-600 hover:bg-rose-700 text-white font-medium px-1.5 py-0.5 rounded text-[10px] transition-all hover:-translate-y-0.5 active:scale-95 cursor-pointer">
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

            <!-- Area Filter Dropdown Kategori & Input Pencarian -->
            <div class="space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-gray-700 font-medium mb-1">Kategori Keamanan Informasi</label>
                        <select id="kategoriFilter" class="searchable-select w-full text-xs">
                            <option value="">-- Semua Kategori Keamanan --</option>
                            @foreach([
                                "Penyalahgunaan Kontrol Akses", 
                                "Pencurian Data Pribadi", 
                                "Insiden Web Defacement", 
                                "Keamanan Cloud Service", 
                                "Keamanan Infrastruktur", 
                                "Ketidaksesuaian Pengelolaan Aplikasi", 
                                "Kesalahan Pengelolaan Data dan Informasi Terbatas", 
                                "Kesalahan Pengelolaan SDM", 
                                "Kesalahan Pengelolaan Aset", 
                                "Kesalahan Pengelolaan oleh Pihak Ketiga", 
                                "Terganggunya Keberlangsungkan Layanan", 
                                "Insiden Serangan Malware"
                            ] as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 items-center w-full pt-1">
                    <div class="flex-1 min-w-[200px] flex items-center">
                        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Ketik Data Yang Anda Cari" class="w-full text-xs rounded-l border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] focus:outline-none transition">
                        <button type="button" onclick="searchTable()" title="Cari Data Analisis Risiko" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white px-3.5 py-2 text-xs font-semibold flex items-center justify-center transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                        <button type="button" onclick="resetSearch()" title="Segarkan Pencarian" class="bg-[#f59e0b] hover:bg-[#d97706] text-white px-3.5 py-2 rounded-r text-xs font-semibold flex items-center justify-center transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>

                    <div class="flex items-center pl-1 sm:pl-2">
                        <label class="flex items-center gap-1.5 text-xs text-gray-600 cursor-pointer select-none">
                            <input type="checkbox" onchange="window.location.href = '{{ route('risks.index') }}' + (this.checked ? '?archived=1' : '')" {{ ($showArchived ?? false) ? 'checked' : '' }} class="rounded border-gray-300 text-[#20b2aa] focus:ring-[#20b2aa]">
                            <span>Tampilkan Arsip</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- TABEL RESMI MANAJEMEN RISIKO -->
            <div class="overflow-x-auto rounded border border-gray-300 w-full">
                <table class="min-w-full text-left text-xs border-collapse divide-y divide-gray-300">
                    <thead class="bg-white text-gray-900 font-bold border-b border-gray-300">
                        <tr>
                            <th class="p-2.5 text-center w-8 border-r border-gray-300" rowspan="2">
                                <input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)" title="Pilih Semua Data" class="rounded border-gray-300 text-[#20b2aa] focus:ring-[#20b2aa] cursor-pointer">
                            </th>
                            <th class="p-2.5 w-10 text-center border-r border-gray-300" rowspan="2">No.</th>
                            <th class="p-2.5 w-24 text-center border-r border-gray-300" rowspan="2">Kode Risiko</th>
                            <th class="p-2.5 w-16 text-center border-r border-gray-300" rowspan="2">Jenis</th>
                            <th class="p-2.5 w-40 border-r border-gray-300" rowspan="2">Aset Terkait</th>
                            <th class="p-2 text-center border-b border-r border-gray-300" colspan="3">Identifikasi Keamanan Informasi</th>
                            <th class="p-2 text-center border-b border-r border-gray-300" colspan="4">Evaluasi Inherent Risk</th> 
                            <th class="p-2.5 w-24 text-center border-r border-gray-300" rowspan="2">Status Residual</th>
                            <th class="p-2.5 w-28 text-center border-r border-gray-300" rowspan="2">Status Validasi</th>
                            <th class="p-2.5 text-center w-40" rowspan="2">Aksi</th> 
                        </tr>
                        <tr class="bg-gray-50/70 text-gray-800 font-bold border-b border-gray-300">
                            <th class="p-2 border-r border-gray-300 min-w-[140px]">Ancaman / Kejadian</th>
                            <th class="p-2 border-r border-gray-300 min-w-[140px]">Kerentanan / Penyebab</th>
                            <th class="p-2 border-r border-gray-300 min-w-[120px]">Kategori Risiko</th>
                            <th class="p-2 text-center border-r border-gray-300 w-8">D</th>
                            <th class="p-2 text-center border-r border-gray-300 w-8">K</th>
                            <th class="p-2 text-center border-r border-gray-300 w-10">Skor</th>
                            <th class="p-2 text-center border-r border-gray-300 min-w-[90px]">Tingkat Risiko</th>
                        </tr>
                    </thead>
                    <tbody id="assetTableBody" class="divide-y divide-gray-200 bg-white text-gray-800">
                        @forelse($risks as $index => $item)
                            <tr class="asset-row hover:bg-gray-50/80 transition-colors">
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    <input type="checkbox" name="ids[]" value="{{ $item->id }}" onclick="updateBulkDeleteButton()" class="risk-checkbox rounded border-gray-300 text-[#20b2aa] focus:ring-[#20b2aa] cursor-pointer">
                                </td>
                                <td class="p-2.5 text-center text-gray-600 border-r border-gray-200">{{ $loop->iteration }}</td>
                                <td class="p-2.5 font-mono text-center text-[#20b2aa] font-medium border-r border-gray-200">
                                    <button type="button" onclick="openRiskDetailModal({{ json_encode($item) }}, '{{ addslashes($item->asset ? $item->asset->nama_aset : ($item->nama_aset ?? '-')) }}')" class="hover:underline cursor-pointer">
                                        {{ $item->kode_risiko }}
                                    </button>
                                </td>
                                <td class="p-2.5 text-center text-gray-700 border-r border-gray-200">{{ $item->jenis_risiko ?? 'Negatif' }}</td>
                                <td class="p-2.5 text-gray-900 border-r border-gray-200 font-medium">{{ $item->asset ? $item->asset->nama_aset : ($item->nama_aset ?? '-') }}</td>
                                
                                <!-- Identifikasi -->
                                <td class="p-2.5 text-gray-800 border-r border-gray-200">{{ $item->ancaman }}</td>
                                <td class="p-2.5 text-gray-600 border-r border-gray-200">{{ $item->kerawanan ?? '-' }}</td>
                                <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $item->kategori_keamanan }}</td>

                                <!-- Inherent Risk -->
                                <td class="p-2.5 text-center font-mono text-gray-700 border-r border-gray-200">{{ $item->skor_dampak }}</td>
                                <td class="p-2.5 text-center font-mono text-gray-700 border-r border-gray-200">{{ $item->skor_kemungkinan }}</td>
                                <td class="p-2.5 text-center font-mono font-bold text-gray-900 border-r border-gray-200">{{ $item->nilai_inherent_risk }}</td>
                                <td class="p-2.5 text-center border-r border-gray-200 font-medium text-gray-800">
                                    <span>{{ $item->level_risiko ?? '-' }}</span>
                                </td>

                                <!-- Status Residual -->
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    <span>{{ $item->status_residual ?? 'N/A' }}</span>
                                </td>

                                <!-- Status Validasi (Seragam dengan Aset) -->
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    @if(($item->status_approval ?? 'Disetujui') === 'Disetujui')
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-100 text-emerald-800 rounded">Disetujui</span>
                                    @elseif(($item->status_approval ?? '') === 'Ditolak')
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-800 rounded" title="Usulan risiko ditolak.">Ditolak</span>
                                            @if(!empty($item->alasan_penolakan))
                                                <div class="text-[9px] text-rose-700 bg-rose-50 p-1 rounded border border-rose-200 text-left max-w-[140px] leading-tight">
                                                    <strong>Catatan:</strong> {{ $item->alasan_penolakan }}
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-800 rounded">Menunggu</span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="p-2.5 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" onclick="openRiskDetailModal({{ json_encode($item) }}, '{{ addslashes($item->asset ? $item->asset->nama_aset : ($item->nama_aset ?? '-')) }}')" title="Rencana Penanganan" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                                            Detail
                                        </button>

                                        @if(isset($showArchived) && $showArchived)
                                            <form action="{{ route('risks.restore', $item->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-2.5 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer" title="Pulihkan Analisis Risiko">
                                                    Pulihkan
                                                </button>
                                            </form>
                                        @else
                                            @if(auth()->user()->role === 'admin' || $item->user_id === auth()->id() || $item->status_approval === 'Ditolak')
                                                <button type="button" onclick="openQuickEditModal({{ json_encode($item) }})" title="Edit Status Residual" class="bg-teal-700 hover:bg-teal-800 text-white font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                                                    Status
                                                </button>
                                                <a href="{{ route('risks.edit', $item->id) }}" title="Ubah Analisis Risiko" class="bg-[#ffc107] hover:bg-[#e0a800] text-slate-900 font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                                                    Edit
                                                </a>
                                                <button type="button" onclick="openRiskDeleteModal('{{ route('risks.destroy', $item->id) }}', '{{ $item->kode_risiko }}', '{{ addslashes($item->ancaman) }}')" title="Hapus Analisis Risiko" class="bg-red-600 hover:bg-red-700 text-white font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                                                    Hapus
                                                </button>
                                            @else
                                                <span class="text-[11px] text-gray-400 italic">Read Only</span>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="p-6 text-center text-gray-500 italic">
                                    {{ isset($showArchived) && $showArchived ? 'Tidak ada data analisis risiko di dalam arsip.' : 'Belum ada data analisis risiko.' }}
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noDataSearchRow" class="hidden">
                            <td colspan="11" class="py-8 text-center text-gray-500 italic">
                                Data tidak ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer Info Data -->
            <div class="pt-2 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-500 gap-2">
                <div>
                    @if(method_exists($risks, 'firstItem'))
                        Menampilkan {{ $risks->firstItem() ?? 0 }} sampai {{ $risks->lastItem() ?? 0 }} dari {{ $risks->total() }} data
                    @else
                        Total Menampilkan {{ $risks->count() }} data
                    @endif
                </div>
                <div>
                    @if(method_exists($risks, 'links'))
                        {{ $risks->links() }}
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL ACC RISIKO (ADMIN) -->
    <div id="riskApproveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white rounded shadow-md overflow-hidden border border-gray-200">
            <div class="bg-emerald-600 text-white px-4 py-2.5 flex justify-between items-center font-bold text-xs">
                <span>Konfirmasi Validasi Risiko (ACC)</span>
                <button type="button" onclick="closeRiskApproveModal()" class="text-white hover:text-gray-200 font-bold focus:outline-none cursor-pointer">✕</button>
            </div>
            <div class="p-5 text-gray-700 text-xs leading-relaxed border-b border-gray-100">
                Apakah Anda yakin ingin menyetujui usulan analisis risiko <span id="acc_risk_nama" class="font-bold text-gray-900"></span>?
            </div>
            <div class="px-4 py-2.5 bg-gray-50 flex justify-end gap-2">
                <button type="button" onclick="closeRiskApproveModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">Batal</button>
                <form id="riskApproveForm" method="POST" action="">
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

    <!-- MODAL TOLAK RISIKO DENGAN CATATAN (ADMIN) -->
    <div id="riskRejectModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white rounded shadow-md overflow-hidden border border-gray-200">
            <div class="bg-rose-600 text-white px-4 py-2.5 flex justify-between items-center font-bold text-xs">
                <span>Konfirmasi Penolakan Usulan Risiko</span>
                <button type="button" onclick="closeRiskRejectModal()" class="text-white hover:text-gray-200 font-bold focus:outline-none cursor-pointer">✕</button>
            </div>
            <form id="riskRejectForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="tolak">
                <div class="p-5 text-gray-700 text-xs leading-relaxed space-y-3">
                    <p>Apakah Anda yakin ingin menolak usulan analisis risiko <span id="rej_risk_nama" class="font-bold text-gray-900"></span>?</p>
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Catatan / Alasan Penolakan (Wajib):</label>
                        <textarea name="alasan_penolakan" rows="3" required placeholder="Contoh: Evaluasi skor dampak/kemungkinan tidak sesuai atau mitigasi kurang memadai..." class="w-full text-xs rounded border border-gray-300 p-2 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 outline-none"></textarea>
                    </div>
                </div>
                <div class="px-4 py-2.5 bg-gray-50 flex justify-end gap-2 border-t border-gray-100">
                    <button type="button" onclick="closeRiskRejectModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs transition cursor-pointer">Batal</button>
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-medium py-1 px-3 rounded text-xs transition cursor-pointer">Ya, Tolak Usulan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL DETAIL RINCIAN RISIKO & PENANGANAN -->
    <div id="riskDetailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-xl bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2.5 font-bold border-b border-gray-300 text-xs flex justify-between items-center">
                <span class="tracking-wide">Rincian Rencana Penanganan Risiko</span>
                <button onclick="closeRiskDetailModal()" class="text-gray-500 hover:text-gray-800 font-bold text-sm focus:outline-none cursor-pointer">✕</button>
            </div>
            <div class="p-5 text-xs text-gray-700 space-y-4 max-h-[75vh] overflow-y-auto">
                <div class="border border-gray-200 rounded p-3.5 bg-gray-50/50 space-y-2.5">
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-200 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600">Kode & Aset Terkait</span>
                        <span class="col-span-8 font-semibold text-gray-900" id="det_kode_aset">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-200 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600">Ancaman / Kejadian</span>
                        <span class="col-span-8 text-gray-800" id="det_ancaman">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-200 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600">Kerentanan / Kelemahan</span>
                        <span class="col-span-8 text-gray-800" id="det_kerawanan">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start">
                        <span class="col-span-4 font-semibold text-gray-600">Evaluasi Inherent</span>
                        <span class="col-span-8 font-mono text-gray-900" id="det_inherent_eval">-</span>
                    </div>
                </div>

                <div class="border border-gray-200 rounded p-3.5 bg-white space-y-2.5">
                    <div class="border-b border-gray-200 pb-1.5 mb-2">
                        <h4 class="text-[11px] font-bold uppercase tracking-wider text-[#20b2aa]">Rencana Tindakan Mitigasi</h4>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600">Area Dampak</span>
                        <span class="col-span-8 text-gray-800" id="det_area_dampak">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600">Opsi Penanganan</span>
                        <span class="col-span-8 text-gray-800" id="det_opsi">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600">Kontrol Saat Ini</span>
                        <span class="col-span-8 text-gray-700 whitespace-pre-line" id="det_mitigasi">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600">Rencana Aksi</span>
                        <span class="col-span-8 text-gray-700 whitespace-pre-line" id="det_aksi">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600">Keluaran (Output)</span>
                        <span class="col-span-8 text-gray-800" id="det_output">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600">Target Implementasi</span>
                        <span class="col-span-8 text-gray-800" id="det_jadwal">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start">
                        <span class="col-span-4 font-semibold text-gray-600">Penanggung Jawab</span>
                        <span class="col-span-8 font-semibold text-gray-900" id="det_pic">-</span>
                    </div>
                </div>
            </div>

            <div class="px-4 py-2.5 bg-gray-50 border-t border-gray-200 flex justify-end">
                <button type="button" onclick="closeRiskDetailModal()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold text-xs py-1.5 px-4 rounded transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Quick Edit Status Residual -->
    <div id="quickEditModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-300 rounded shadow-md overflow-hidden">
            <div class="bg-gray-100 text-gray-900 px-4 py-2.5 font-bold border-b border-gray-300 text-xs flex justify-between items-center">
                <span>Perbarui Kelayakan Risiko (Residual)</span>
                <button onclick="closeQuickEditModal()" class="text-gray-500 hover:text-gray-800 font-bold text-sm focus:outline-none cursor-pointer">✕</button>
            </div>
            <form id="quickEditForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="p-4 text-xs space-y-3 text-gray-700">
                    <div class="bg-gray-50 p-2.5 rounded border border-gray-200 text-xs space-y-1">
                        <p class="font-bold text-gray-800" id="qe_kode_ancaman"></p>
                        <p class="text-gray-500" id="qe_aset_terkait"></p>
                    </div>
                    <div>
                        <label for="qe_status_residual" class="block text-gray-700 font-bold mb-1 text-xs">Status Kelayakan Risiko (Residual Risk):</label>
                        <select name="status_residual" id="qe_status_residual" class="w-full rounded border border-gray-300 p-2 text-xs focus:border-[#20b2aa] bg-white">
                            <option value="Acceptable">Acceptable (Dapat Diterima oleh Instansi)</option>
                            <option value="Not Acceptable">Not Acceptable (Perlu Penanganan Tambahan Segera)</option>
                            <option value="N/A">N/A (Belum Dinilai)</option>
                        </select>
                    </div>
                </div>
                <div class="px-4 pb-3 flex justify-end gap-2">
                    <button type="button" onclick="closeQuickEditModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">Batal</button>
                    <button type="submit" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">Simpan Cepat</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Risiko -->
    <div id="riskDeleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white rounded shadow-md overflow-hidden border border-gray-200">
            <div class="bg-red-600 text-white px-4 py-2.5 flex justify-between items-center font-bold text-xs">
                <span>Konfirmasi Hapus</span>
                <button type="button" onclick="closeRiskDeleteModal()" class="text-white hover:text-gray-200 font-bold focus:outline-none cursor-pointer">✕</button>
            </div>
            
            <div class="p-5 text-gray-700 text-xs leading-relaxed border-b border-gray-100">
                Yakin untuk memindahkan analisis risiko <span id="del_kode_risk" class="font-bold text-gray-900"></span> ke Arsip?
            </div>
            
            <div class="px-4 py-2.5 bg-gray-50 flex justify-end gap-2">
                <button type="button" onclick="closeRiskDeleteModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">Batal</button>
                <form id="riskDeleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">Ya, Arsipkan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Bulk Delete Masal -->
    <div id="bulkDeleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white rounded shadow-md overflow-hidden border border-gray-200">
            <div class="bg-red-600 text-white px-4 py-2.5 flex justify-between items-center font-bold text-xs">
                <span>Konfirmasi Hapus Massal</span>
                <button type="button" onclick="closeBulkDeleteModal()" class="text-white hover:text-gray-200 font-bold focus:outline-none cursor-pointer">✕</button>
            </div>
            <div class="p-5 text-gray-700 text-xs leading-relaxed border-b border-gray-100">
                Apakah Anda yakin ingin memindahkan <strong id="modalSelectedCount">0</strong> data analisis risiko yang ditandai ke Arsip?
            </div>
            <div class="px-4 py-2.5 bg-gray-50 flex justify-end gap-2">
                <button type="button" onclick="closeBulkDeleteModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">Batal</button>
                <form id="bulkDeleteForm" method="POST" action="{{ route('risks.bulk-delete') }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="selected_ids" id="bulk_selected_ids">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">Ya, Hapus Semua</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function searchTable() {
        const input = document.getElementById("searchInput").value.toLowerCase().trim();
        const selectedKategori = $('#kategoriFilter').val() ? $('#kategoriFilter').val().toLowerCase().trim() : '';
        const rows = document.querySelectorAll(".asset-row");
        const noDataRow = document.getElementById("noDataSearchRow");
        let visibleCount = 0;

        rows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            const matchesSearch = !input || rowText.includes(input);
            const matchesKategori = !selectedKategori || rowText.includes(selectedKategori);

            if (matchesSearch && matchesKategori) {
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

    function resetSearch() {
        document.getElementById("searchInput").value = "";
        $('#kategoriFilter').val(null).trigger('change');
        searchTable(); 
    }

    function openRiskApproveModal(actionUrl, kode, ancaman) {
        document.getElementById('riskApproveForm').action = actionUrl;
        document.getElementById('acc_risk_nama').innerText = `${kode} - ${ancaman}`;
        document.getElementById('riskApproveModal').classList.remove('hidden');
    }
    function closeRiskApproveModal() { document.getElementById('riskApproveModal').classList.add('hidden'); }

    function openRiskRejectModal(actionUrl, kode, ancaman) {
        document.getElementById('riskRejectForm').action = actionUrl;
        document.getElementById('rej_risk_nama').innerText = `${kode} - ${ancaman}`;
        document.getElementById('riskRejectModal').classList.remove('hidden');
    }
    function closeRiskRejectModal() { document.getElementById('riskRejectModal').classList.add('hidden'); }

    function openRiskDetailModal(risk, assetName) {
        document.getElementById('det_kode_aset').innerText = `${risk.kode_risiko} - ${assetName}`;
        document.getElementById('det_ancaman').innerText = risk.ancaman || '-';
        document.getElementById('det_kerawanan').innerText = risk.kerawanan || '-';
        document.getElementById('det_inherent_eval').innerText = `D: ${risk.skor_dampak || '-'} | K: ${risk.skor_kemungkinan || '-'} | Skor: ${risk.nilai_inherent_risk || '-'} (${risk.level_risiko || '-'})`;
        document.getElementById('det_area_dampak').innerText = risk.area_dampak || '-';
        document.getElementById('det_opsi').innerText = risk.opsi_penanganan || '-';
        document.getElementById('det_mitigasi').innerText = risk.kontrol_teknis || '-';
        document.getElementById('det_aksi').innerText = risk.rencana_aksi || '-';
        document.getElementById('det_output').innerText = risk.keluaran || '-';
        document.getElementById('det_jadwal').innerText = risk.target_implementasi || '-';
        document.getElementById('det_pic').innerText = risk.penanggung_jawab || '-';
        document.getElementById('riskDetailModal').classList.remove('hidden');
    }
    function closeRiskDetailModal() { document.getElementById('riskDetailModal').classList.add('hidden'); }

    function openQuickEditModal(risk) {
        document.getElementById('qe_kode_ancaman').innerText = `${risk.kode_risiko} - ${risk.ancaman}`;
        document.getElementById('qe_aset_terkait').innerText = `Aset: ${risk.asset ? risk.asset.nama_aset : '-'}`;
        document.getElementById('quickEditForm').action = `/risks/${risk.id}/quick-update`;
        document.getElementById('qe_status_residual').value = risk.status_residual || 'N/A';
        document.getElementById('quickEditModal').classList.remove('hidden');
    }
    function closeQuickEditModal() { document.getElementById('quickEditModal').classList.add('hidden'); }

    function toggleSelectAll(master) {
        document.querySelectorAll('.risk-checkbox').forEach(cb => cb.checked = master.checked);
        updateBulkDeleteButton();
    }
    function updateBulkDeleteButton() {
        const selected = document.querySelectorAll('.risk-checkbox:checked');
        const btn = document.getElementById('btnBulkDelete');
        document.getElementById('selectedCount').innerText = selected.length;
        if (selected.length > 0) { btn.classList.remove('hidden'); btn.classList.add('flex'); }
        else { btn.classList.add('hidden'); btn.classList.remove('flex'); }
    }
    function openBulkDeleteModal() {
        const ids = Array.from(document.querySelectorAll('.risk-checkbox:checked')).map(cb => cb.value);
        document.getElementById('modalSelectedCount').innerText = ids.length;
        document.getElementById('bulk_selected_ids').value = JSON.stringify(ids);
        document.getElementById('bulkDeleteModal').classList.remove('hidden');
    }
    function closeBulkDeleteModal() { document.getElementById('bulkDeleteModal').classList.add('hidden'); }

    function openRiskDeleteModal(deleteUrl, kodeRisiko, ancamanRisiko) {
        document.getElementById('riskDeleteForm').action = deleteUrl;
        document.getElementById('del_kode_risk').innerText = `${kodeRisiko} (${ancamanRisiko})`;
        document.getElementById('riskDeleteModal').classList.remove('hidden');
    }
    function closeRiskDeleteModal() { document.getElementById('riskDeleteModal').classList.add('hidden'); }

    function closeRiskFlash() {
        const flashBox = document.getElementById('risk-flash-box');
        if (flashBox) {
            flashBox.style.opacity = '0';
            setTimeout(() => { flashBox.remove(); }, 300);
        }
    }

    $(document).ready(function() {
        $('#kategoriFilter').select2({
            width: '100%',
            placeholder: function(){
                return $(this).attr('placeholder') || "-- Semua Kategori Keamanan --";
            },
            allowClear: false
        }).on('change', function() {
            searchTable();
        });

        window.addEventListener('scroll', function() {
            if ($('.select2-container--open').length > 0) {
                $('#kategoriFilter').select2('close');
            }
        }, { passive: true });

        const flashBox = document.getElementById('risk-flash-box');
        if (flashBox) setTimeout(() => { closeRiskFlash(); }, 4000);

        const errorFlash = document.getElementById('risk-error-flash');
        if (errorFlash) setTimeout(() => { errorFlash.remove(); }, 4000);
    });

    window.onclick = function(e) {
        if (e.target == document.getElementById('riskDeleteModal')) closeRiskDeleteModal();
        if (e.target == document.getElementById('quickEditModal')) closeQuickEditModal();
        if (e.target == document.getElementById('bulkDeleteModal')) closeBulkDeleteModal();
        if (e.target == document.getElementById('riskDetailModal')) closeRiskDetailModal();
        if (e.target == document.getElementById('riskApproveModal')) closeRiskApproveModal();
        if (e.target == document.getElementById('riskRejectModal')) closeRiskRejectModal();
    }
    </script>
</x-app-layout>