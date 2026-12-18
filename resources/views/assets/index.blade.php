<x-app-layout title="Daftar Inventaris Aset TIK - SPBE">
    <style>
        /* Styling Khusus Fluent UI Windows 11 (Mica & Rounded Geometry) */
        .win11-card {
            background-color: #ffffff !important;
            border: 1px solid #e5e5e5 !important;
            border-radius: 8px !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02), 0 1px 2px rgba(0, 0, 0, 0.03) !important;
        }

        .win11-toolbar {
            background-color: rgba(251, 251, 251, 0.9) !important;
            backdrop-filter: blur(10px) !important;
            border: 1px solid #e5e5e5 !important;
            border-radius: 8px !important;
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
            border-radius: 8px !important;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1) !important;
            font-size: 0.8125rem !important;
        }

        /* Windows 11 Fluent Buttons Style */
        .btn-win11-outline {
            background-color: #ffffff !important;
            border: 1px solid #d1d1d1 !important;
            color: #1a1a1a !important;
            border-radius: 4px !important;
            padding: 5px 12px !important;
            font-size: 0.75rem !important;
            font-weight: 500 !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
            transition: all 0.12s ease-in-out !important;
        }

        .btn-win11-outline:hover {
            background-color: #f5f5f5 !important;
            border-color: #a6a6a6 !important;
            color: #000000 !important;
        }

        .btn-win11-primary {
            background-color: #005fb8 !important;
            border: 1px solid #005fb8 !important;
            color: #ffffff !important;
            border-radius: 4px !important;
            padding: 5px 14px !important;
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08) !important;
            transition: all 0.12s ease-in-out !important;
        }

        .btn-win11-primary:hover {
            background-color: #004e96 !important;
            border-color: #004e96 !important;
        }

        .btn-win11-action {
            background-color: #ffffff !important;
            border: 1px solid #d1d1d1 !important;
            color: #1a1a1a !important;
            border-radius: 4px !important;
            font-size: 0.8125rem !important;
            font-weight: 500 !important;
            padding: 4px 10px !important;
            transition: all 0.12s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }

        .btn-win11-action:hover {
            background-color: #f5f5f5 !important;
            border-color: #a6a6a6 !important;
        }

        /* Table Header Teal Style (Konsisten) */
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
                <span class="text-gray-500">Aset TIK</span>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-semibold">Daftar Inventaris</span>
            </nav>
        </div>

        <!-- FLASH MESSAGES -->
        @if(session('success'))
            <div id="asset-flash-box" class="p-3 bg-teal-50 border border-teal-300 text-teal-950 text-xs rounded-[6px] flex items-center justify-between font-medium transition-opacity duration-300 shadow-xs">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="closeAssetFlash()" class="text-teal-700 hover:text-teal-950 font-bold px-2 py-0.5 text-xs transition active:scale-90 focus:outline-none cursor-pointer">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div id="asset-error-flash" class="p-3 bg-rose-50 border border-rose-300 text-rose-950 text-xs rounded-[6px] font-medium shadow-xs">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- STATISTIK RINGKASAN (WIN11 CARDS) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            <div class="win11-card p-4 transition-all duration-200 hover:border-[#005fb8]">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Aset TIK Registrasi</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalAset ?? 0 }}</p>
            </div>

            <div class="win11-card p-4 transition-all duration-200 hover:border-[#005fb8]">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Perangkat Keras (Hardware)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalHardware ?? 0 }}</p>
            </div>

            <div class="win11-card p-4 sm:col-span-2 lg:col-span-1 transition-all duration-200 hover:border-[#005fb8]">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Perangkat Lunak (Aplikasi/SOP)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalSoftware ?? 0 }}</p>
            </div>
        </div>

        <!-- LOG AKTIVITAS TERBARU -->
        <div class="win11-card p-4 space-y-3">
            <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider">
                    Aktivitas Terbaru
                </h3>
                <a href="{{ route('assets.logs') }}" class="text-[11px] font-bold text-[#005fb8] hover:underline transition-all">
                    Lihat Semua Riwayat ↗
                </a>
            </div>

            <div class="space-y-1.5">
                @forelse($recentActivities ?? [] as $act)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs py-1 border-b border-gray-50 last:border-none gap-1 sm:gap-0">
                        <div class="flex items-center gap-2.5">
                            @if($act->aksi === 'dibuat')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-teal-100 text-teal-800 rounded-[4px]">dibuat</span>
                            @elseif($act->aksi === 'diimpor')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-teal-100 text-teal-800 rounded-[4px]">diimpor</span>
                            @elseif($act->aksi === 'diperbarui')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-sky-100 text-sky-800 rounded-[4px]">diperbarui</span>
                            @elseif($act->aksi === 'divalidasi')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-100 text-emerald-800 rounded-[4px]">divalidasi</span>
                            @elseif($act->aksi === 'ditolak')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-800 rounded-[4px]">ditolak</span>
                            @elseif($act->aksi === 'diarsipkan')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-800 rounded-[4px]">diarsipkan</span>
                            @elseif($act->aksi === 'dipulihkan')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-purple-100 text-purple-800 rounded-[4px]">dipulihkan</span>
                            @elseif($act->aksi === 'dimusnahkan')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-900 rounded-[4px]">dimusnahkan</span>
                            @else
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-gray-100 text-gray-800 rounded-[4px]">{{ $act->aksi }}</span>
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
        <svg class="w-4 h-4 text-[#005fb8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
        {{ isset($showArchived) && $showArchived ? 'Daftar Arsip Aset TIK' : 'Daftar Inventaris Aset TIK' }}
    </h2>
    <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto justify-end">
        
        <!-- Tombol Aksi Massal (Bisa Muncul di Mode Biasa maupun Mode Arsip) -->
        @if(isset($showArchived) && $showArchived)
            @if(auth()->user()->role === 'admin')
                <button id="btnBulkDelete" type="button" onclick="openBulkForceDestroyModal()" class="hidden bg-rose-800 hover:bg-rose-900 text-white font-medium py-1 px-3 rounded-[4px] text-xs items-center transition cursor-pointer shadow-xs">
                    💥 Musnahkan Terpilih (<span id="selectedCount">0</span>)
                </button>
            @endif
        @else
            <button id="btnBulkDelete" type="button" onclick="openBulkDeleteModal()" class="hidden bg-rose-600 hover:bg-rose-700 text-white font-medium py-1 px-3 rounded-[4px] text-xs items-center transition cursor-pointer shadow-xs">
                🗑️ Hapus Terpilih (<span id="selectedCount">0</span>)
            </button>

            <!-- Import Excel Button -->
            <button type="button" onclick="openAssetImportModal()" class="btn-win11-outline cursor-pointer" title="Import File Excel">
                📥 Import Excel
            </button>
            
            <!-- Export Excel -->
            <a href="{{ route('assets.export-excel', ['klasifikasi' => request('klasifikasi')]) }}" 
               class="btn-win11-outline cursor-pointer" title="Export File Excel">
                📊 Export Excel
            </a>

            <!-- Export PDF dengan Modal Popup Preview -->
            <button type="button" 
                    onclick="openAssetPdfPreviewModal('{{ route('assets.export-pdf', ['klasifikasi' => request('klasifikasi')]) }}')" 
                    class="btn-win11-outline cursor-pointer" 
                    title="Pratinjau / Cetak PDF">
                📄 Export PDF
            </button>

            <a href="{{ route('assets.create') }}" class="btn-win11-primary cursor-pointer flex items-center gap-1" title="Tambah Aset Baru">
                + Tambah Data
            </a>
        @endif

    </div>
</div>

            @if(isset($showArchived) && $showArchived)
                <div class="p-3 bg-amber-50 border border-amber-300 text-amber-900 text-xs rounded-[6px]">
                    <strong>Mode Arsip Aktif:</strong> Menampilkan daftar aset TIK yang telah diarsipkan/dihapus sementara. Anda dapat memulihkan kembali aset ini atau memusnahkannya secara permanen.
                </div>
            @endif

            @if(auth()->user()->role !== 'admin' && isset($rejectedCount) && $rejectedCount > 0)
                <div class="p-3 bg-rose-50 border border-rose-200 text-rose-900 text-xs rounded-[6px] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 bg-rose-600 text-white font-bold rounded-full flex items-center justify-center text-[10px]">
                            {{ $rejectedCount }}
                        </span>
                        <span>
                            <strong>Pemberitahuan:</strong> Anda memiliki <strong>{{ $rejectedCount }} usulan aset</strong> yang ditolak oleh Admin. Silakan periksa tabel dan klik tombol <strong>Edit</strong> untuk memperbaiki data.
                        </span>
                    </div>
                </div>
            @endif

            @if(auth()->user()->role !== 'admin' && isset($approvedCount) && $approvedCount > 0)
                <div class="p-3 bg-teal-50 border border-teal-200 text-teal-900 text-xs rounded-[6px] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 bg-teal-600 text-white font-bold rounded-full flex items-center justify-center text-[10px]">✓</div>
                        <span>
                            Anda memiliki {{ $approvedCount }} usulan aset</strong> yang baru saja disetujui Admin dalam 24 jam terakhir.
                        </span>
                    </div>
                </div>
            @endif

            <!-- ANTREAN VALIDASI USULAN BARU (KHUSUS ADMIN) -->
            @if(auth()->user()->role === 'admin' && (!isset($showArchived) || !$showArchived))
                @php
                    $pendingAssets = $assets->where('status_approval', 'Menunggu');
                @endphp

                @if($pendingAssets->count() > 0)
                    <div class="win11-card p-4 space-y-3 mb-4">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-800 font-bold text-xs">Antrean Usulan Aset TIK Baru (Perlu Validasi Admin)</span>
                            <span class="bg-rose-100 text-rose-800 font-bold px-2 py-0.5 rounded-[4px] text-[10px]">
                                {{ $pendingAssets->count() }} Usulan Menunggu
                            </span>
                        </div>

                        <div class="overflow-x-auto rounded-[6px] border border-gray-200 bg-white">
                            <table class="min-w-full text-left text-xs divide-y divide-gray-200 win11-table">
                                <thead>
                                    <tr>
                                        <th class="p-2.5 w-28 border-r border-teal-600">Kode Aset</th>
                                        <th class="p-2.5 border-r border-teal-600">Nama Aset</th>
                                        <th class="p-2.5 w-36 border-r border-teal-600">Klasifikasi</th>
                                        <th class="p-2.5 w-36 border-r border-teal-600">Pengusul / OPD</th>
                                        <th class="p-2.5 text-center w-36">Aksi Validasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-gray-800">
                                    @foreach($pendingAssets as $pAst)
                                        <tr>
                                            <td class="p-2.5 font-mono font-bold text-[#005fb8] border-r border-gray-200">{{ $pAst->kode_aset }}</td>
                                            <td class="p-2.5 font-semibold text-gray-900 border-r border-gray-200">{{ $pAst->nama_aset }}</td>
                                            <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $pAst->klasifikasi }}</td>
                                            <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $pAst->pemilik_aset ?? '-' }}</td>
                                            <td class="p-2.5 text-center whitespace-nowrap">
                                                <div class="inline-flex gap-1 items-center">
                                                    <button type="button" onclick='openAssetDetailModal(@json($pAst))' class="btn-win11-action cursor-pointer text-[10px] py-0.5 px-2">
                                                        Detail
                                                    </button>
                                                    <button type="button" 
                                                            onclick="openApproveModal('{{ route('assets.approve', $pAst->id) }}', '{{ $pAst->kode_aset }}', '{{ addslashes($pAst->nama_aset) }}')" 
                                                            class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-2 py-0.5 rounded-[4px] text-[10px] cursor-pointer shadow-xs">
                                                        ✓ ACC
                                                    </button>
                                                    <button type="button" 
                                                            onclick="openRejectModal('{{ route('assets.approve', $pAst->id) }}', '{{ $pAst->kode_aset }}', '{{ addslashes($pAst->nama_aset) }}')" 
                                                            class="bg-rose-600 hover:bg-rose-700 text-white font-medium px-1.5 py-0.5 rounded-[4px] text-[10px] cursor-pointer shadow-xs">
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

            <!-- FILTER & SEARCH BAR (WIN11 SEARCH BAR) -->
            <div class="space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-gray-700 font-medium mb-1">Klasifikasi Aset</label>
                        <select id="categoryFilter" class="searchable-select w-full text-xs">
                            <option value="">-- Semua Klasifikasi --</option>
                            <option value="Perangkat Keras">Perangkat Keras (PK)</option>
                            <option value="Perangkat Lunak">Perangkat Lunak (PL)</option>
                            <option value="Data & Informasi">Data & Informasi (DI)</option>
                            <option value="Sarana Pendukung">Sarana Pendukung (SP)</option>
                            <option value="SDM & Pihak Ketiga">SDM & Pihak Ketiga (SDM)</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 items-center w-full pt-1">
                    <div class="flex-1 min-w-[200px] flex items-center">
                        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search Inventory (Ketik kata kunci)..." class="win11-input w-full px-3 py-1.5 rounded-l-[4px]">
                        <button type="button" onclick="searchTable()" title="Cari Data Aset" class="btn-win11-action rounded-l-none border-l-0 cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-gray-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                        <button type="button" onclick="resetSearch()" title="Segarkan Pencarian" class="btn-win11-action rounded-l-none border-l-0 cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-gray-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>

                    <div class="flex items-center pl-1 sm:pl-2">
                        <label class="flex items-center gap-1.5 text-xs text-gray-600 cursor-pointer select-none">
                            <input type="checkbox" onchange="window.location.href = '{{ route('assets.index') }}' + (this.checked ? '?archived=1' : '')" {{ ($showArchived ?? false) ? 'checked' : '' }} class="rounded-[3px] border-gray-300 text-[#005fb8] focus:ring-[#005fb8]">
                            <span>Tampilkan Arsip</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- TABEL UTAMA ASET TIK -->
            <div class="overflow-x-auto rounded-[6px] border border-[#e5e5e5] w-full">
                <table class="min-w-full text-left text-xs border-collapse divide-y divide-gray-200 win11-table">
                    <thead>
                        <tr>
                            <th class="p-2.5 text-center w-8 border-r border-teal-600">
                                <input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)" class="rounded-[3px] border-gray-300 text-[#005fb8] focus:ring-[#005fb8] cursor-pointer">
                            </th>
                            <th class="p-2.5 w-10 text-center border-r border-teal-600">No.</th>
                            <th class="p-2.5 w-28 border-r border-teal-600">Kode Aset</th>
                            <th class="p-2.5 w-44 border-r border-teal-600">Klasifikasi</th>
                            <th class="p-2.5 border-r border-teal-600">Nama Aset</th>
                            <th class="p-2.5 w-16 text-center border-r border-teal-600">Tahun</th>
                            <th class="p-2.5 w-36 text-center border-r border-teal-600">Masa Pakai / Retensi</th>
                            <th class="p-2.5 w-24 text-center border-r border-teal-600">Kritikalitas</th>
                            <th class="p-2.5 w-40 border-r border-teal-600">Pemilik / Unit</th>
                            <th class="p-2.5 w-24 text-center border-r border-teal-600">Kondisi</th>
                            
                            @if(auth()->user()->role !== 'admin')
                                <th class="p-2.5 w-28 text-center border-r border-teal-600">Validasi</th>
                            @endif

                            <th class="p-2.5 text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="assetTableBody" class="divide-y divide-gray-200 bg-white text-gray-800">
                        @forelse($assets as $index => $asset)
                            <tr class="asset-row transition-colors" data-klasifikasi="{{ strtolower($asset->klasifikasi ?? '') }}">
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    <input type="checkbox" name="ids[]" value="{{ $asset->id }}" onclick="updateBulkDeleteButton()" class="asset-checkbox rounded-[3px] border-gray-300 text-[#005fb8] focus:ring-[#005fb8] cursor-pointer">
                                </td>
                                <td class="p-2.5 text-center text-gray-600 border-r border-gray-200">
                                    {{ method_exists($assets, 'firstItem') ? ($assets->firstItem() + $loop->index) : $loop->iteration }}
                                </td>
                                <td class="p-2.5 font-mono border-r border-gray-200">
                                    <button type="button" onclick='openAssetDetailModal(@json($asset))' class="hover:underline text-left cursor-pointer font-bold text-[#005fb8]" title="Klik untuk rincian">
                                        {{ $asset->kode_aset }}
                                    </button>
                                </td>
                                <td class="p-2.5 border-r border-gray-200">
                                    <div class="text-gray-900 font-medium">{{ $asset->klasifikasi }}</div>
                                    <div class="text-[11px] text-gray-500">{{ $asset->sub_klasifikasi ?? '-' }}</div>
                                </td>
                                <td class="p-2.5 text-gray-900 border-r border-gray-200 font-medium">
                                    <a href="javascript:void(0)" onclick='openAssetDetailModal(@json($asset))' class="hover:underline cursor-pointer">
                                        {{ $asset->nama_aset }}
                                    </a>
                                </td>
                                <td class="p-2.5 text-center text-gray-700 border-r border-gray-200">
                                    {{ $asset->klasifikasi === 'SDM & Pihak Ketiga' ? '-' : ($asset->tahun ?? '-') }}
                                </td>

                                <!-- RENDER MASA PAKAI / LIVE TIMER & COUNTDOWN RETENSI -->
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    @if($asset->klasifikasi === 'Data & Informasi')
                                        @php $ret = $asset->status_retensi_info; @endphp
                                        @if($ret)
                                            <span class="inline-block px-1.5 py-0.5 text-[10px] font-mono font-bold rounded-[4px] bg-blue-50 text-blue-800 border border-blue-200" title="Masa Retensi: {{ $asset->retensi_aset }}">
                                                {{ $ret['countdown'] }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    @elseif($asset->klasifikasi === 'SDM & Pihak Ketiga')
                                        <span class="text-gray-400">-</span>
                                    @else
                                        @if($asset->tanggal_mulai_digunakan)
                                            <div class="flex flex-col items-center gap-0.5">
                                                <span class="live-counter font-mono font-bold text-gray-800 bg-gray-100 px-2 py-0.5 rounded-[4px] border border-gray-300 text-[10px]" 
                                                      data-start="{{ \Carbon\Carbon::parse($asset->tanggal_mulai_digunakan)->toIso8601String() }}"
                                                      title="Mulai Digunakan: {{ $asset->tanggal_mulai_digunakan }}">
                                                    Menghitung...
                                                </span>
                                                <span class="text-[9px] text-gray-500 font-medium">(Masa Pakai)</span>
                                            </div>
                                        @else
                                            <div class="flex flex-col items-center gap-1">
                                                <span class="inline-block px-2 py-0.5 text-[10px] font-semibold text-slate-700 bg-slate-100 border border-slate-300 rounded-[4px]">
                                                    Stok (Gudang)
                                                </span>
                                                <span class="text-[10px] text-gray-500 font-mono leading-tight">
                                                    Umur: {{ $asset->umur_aset }}
                                                </span>
                                            </div>
                                        @endif
                                    @endif
                                </td>

                                <td class="p-2.5 text-center text-gray-800 border-r border-gray-200">
                                    {{ $asset->kritikalitas ?? '-' }}
                                </td>
                                <td class="p-2.5 text-gray-700 border-r border-gray-200">
                                    {{ $asset->klasifikasi === 'SDM & Pihak Ketiga' ? ($asset->format_penyimpanan ?? $asset->pemilik_aset ?? '-') : ($asset->pemilik_aset ?? '-') }}
                                </td>
                                <td class="p-2.5 text-center text-gray-700 border-r border-gray-200">
                                    {{ $asset->klasifikasi === 'SDM & Pihak Ketiga' ? '-' : ($asset->status_kondisi ?? '-') }}
                                </td>

                                @if(auth()->user()->role !== 'admin')
                                    <td class="p-2.5 text-center border-r border-gray-200">
                                        @if(($asset->status_approval ?? 'Disetujui') === 'Disetujui')
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-teal-100 text-teal-800 rounded-[4px]">Disetujui</span>
                                        @elseif(($asset->status_approval ?? '') === 'Ditolak')
                                            <div class="flex flex-col items-center gap-1">
                                                <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-800 rounded-[4px]">Ditolak</span>
                                                @if(!empty($asset->alasan_penolakan))
                                                    <div class="text-[9px] text-rose-700 bg-rose-50 p-1 rounded-[4px] border border-rose-200 text-left max-w-[140px] leading-tight">
                                                        <strong>Catatan:</strong> {{ $asset->alasan_penolakan }}
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-800 rounded-[4px]">Menunggu</span>
                                        @endif
                                    </td>
                                @endif

                                <td class="p-2.5 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" onclick='openAssetDetailModal(@json($asset))' class="btn-win11-action cursor-pointer text-[10px] py-0.5 px-2" title="Lihat Rincian">
                                            Detail
                                        </button>

                                        @if(isset($showArchived) && $showArchived)
                                            @if(auth()->user()->role === 'admin')
                                                <form action="{{ route('assets.restore', $asset->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-medium px-2 py-0.5 rounded-[4px] text-[10px] transition cursor-pointer shadow-xs" title="Pulihkan Aset dari Arsip">
                                                        Pulihkan
                                                    </button>
                                                </form>

                                                <button type="button" onclick="openForceDestroyModal('{{ route('assets.force-destroy', $asset->id) }}', '{{ $asset->kode_aset }}', '{{ addslashes($asset->nama_aset) }}')" class="bg-rose-700 hover:bg-rose-800 text-white font-medium px-2 py-0.5 rounded-[4px] text-[10px] transition cursor-pointer shadow-xs" title="Musnahkan Aset Secara Permanen">
    Musnahkan
</button>
                                            @endif
                                        @else
                                            @if(auth()->user()->role === 'admin' || $asset->user_id === auth()->id() || $asset->status_approval === 'Ditolak')
                                                <a href="{{ route('assets.edit', $asset->id) }}" class="bg-[#ffc107] hover:bg-[#e0a800] text-slate-900 font-medium px-2 py-0.5 rounded-[4px] text-[10px] transition shadow-xs" title="Ubah Data">
                                                    Edit
                                                </a>
                                                <button type="button" 
                                                        onclick="openAssetDeleteModal('{{ route('assets.destroy', $asset->id) }}', '{{ addslashes($asset->nama_aset) }}')" 
                                                        class="bg-rose-600 hover:bg-rose-700 text-white font-medium px-2 py-0.5 rounded-[4px] text-[10px] transition cursor-pointer shadow-xs" 
                                                        title="Hapus Data">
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
                                <td colspan="{{ auth()->user()->role !== 'admin' ? 12 : 11 }}" class="p-6 text-center text-gray-500 italic">
                                    {{ isset($showArchived) && $showArchived ? 'Tidak ada data aset TIK di dalam arsip.' : 'Tidak ada data aset TIK.' }}
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noDataSearchRow" class="hidden">
                            <td colspan="{{ auth()->user()->role !== 'admin' ? 12 : 11 }}" class="py-8 text-center text-gray-500 italic">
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
    <div id="assetPdfPreviewModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-3 sm:p-5 transition-opacity duration-200">
        <div class="w-full max-w-5xl h-[88vh] bg-white border border-gray-200 rounded-[8px] shadow-2xl flex flex-col overflow-hidden animate-fade-in">
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center shrink-0">
                <span class="text-sm flex items-center gap-2">
                    📄 Pratinjau Dokumen Laporan Aset TIK (PDF)
                </span>
                <div class="flex items-center gap-2">
                    <a id="btnDownloadAssetPdfModal" href="#" target="_blank" class="btn-win11-primary py-1 px-3 text-xs cursor-pointer" title="Buka / Unduh File PDF">
                        ⬇️ Unduh PDF
                    </a>
                    <button type="button" onclick="closeAssetPdfPreviewModal()" class="text-gray-400 hover:text-gray-600 font-bold text-base focus:outline-none cursor-pointer leading-none">&times;</button>
                </div>
            </div>
            
            <div class="flex-1 bg-gray-100 relative overflow-hidden">
                <div id="assetPdfLoadingSpinner" class="absolute inset-0 flex items-center justify-center bg-white/80 z-10">
                    <div class="flex items-center gap-2 text-xs font-semibold text-gray-600">
                        <svg class="animate-spin h-5 w-5 text-[#005fb8]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memuat Pratinjau Laporan Aset PDF...
                    </div>
                </div>
                <iframe id="assetPdfFrame" class="w-full h-full border-none" src="" onload="hideAssetPdfSpinner()"></iframe>
            </div>

            <div class="px-5 py-2.5 bg-[#f9f9f9] border-t border-gray-200 flex justify-between items-center text-xs text-gray-500 shrink-0">
                <button type="button" onclick="closeAssetPdfPreviewModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL RINCIAN DETAIL ASET TIK (WIN11 DIALOG) -->
    <div id="assetDetailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-xl bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center">
                <span class="tracking-wide text-sm">Rincian Informasi Aset TIK</span>
                <button type="button" onclick="closeAssetDetailModal()" class="text-gray-400 hover:text-gray-600 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>

            <div class="p-5 text-xs text-gray-700 space-y-4 max-h-[75vh] overflow-y-auto">
                <div id="modal_lifecycle_box" class="p-3 rounded-[6px] border text-xs flex items-center justify-between">
                    <div>
                        <p class="font-bold text-gray-800" id="lifecycle_title">Status Siklus Hidup Aset</p>
                        <p class="text-gray-600 mt-0.5" id="lifecycle_desc">-</p>
                    </div>
                    <span id="lifecycle_badge" class="px-2.5 py-1 text-[11px] font-bold rounded border">-</span>
                </div>

                <div class="border border-gray-200 rounded-[6px] p-3.5 bg-gray-50/50 space-y-2.5">
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-200 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600">Kode Aset</span>
                        <span class="col-span-8 font-mono font-bold text-gray-900" id="detail_kode_aset">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-200 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600" id="label_detail_nama">Nama Aset</span>
                        <span class="col-span-8 font-semibold text-gray-900" id="detail_nama_aset">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-200 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600">Klasifikasi / Sub</span>
                        <span class="col-span-8 text-gray-800" id="detail_klasifikasi_sub">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-200 pb-2">
                        <span class="col-span-4 font-semibold text-gray-600" id="label_detail_pemilik">Pemilik Aset (OPD)</span>
                        <span class="col-span-8 text-gray-800" id="detail_pemilik_aset">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-200 pb-2" id="row_detail_lokasi">
                        <span class="col-span-4 font-semibold text-gray-600">Lokasi Keberadaan</span>
                        <span class="col-span-8 text-gray-800" id="detail_lokasi_aset">-</span>
                    </div>
                    <div class="grid grid-cols-12 gap-2 items-start" id="row_detail_tahun_kondisi">
                        <span class="col-span-4 font-semibold text-gray-600">Tahun & Umur / Masa Pakai</span>
                        <span class="col-span-8 text-gray-800" id="detail_tahun_kondisi">-</span>
                    </div>
                </div>

                <div class="border border-gray-200 rounded-[6px] p-3.5 bg-white space-y-2.5">
                    <div class="border-b border-gray-200 pb-1.5 mb-2">
                        <h4 class="text-[11px] font-bold uppercase tracking-wider text-[#005fb8]" id="detail_spesifik_title">Spesifikasi Detail Aset</h4>
                    </div>
                    <div id="detail_spesifikasi_container" class="space-y-2"></div>
                </div>
            </div>

            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end">
                <button type="button" onclick="closeAssetDetailModal()" class="btn-win11-primary py-1 px-5 text-xs cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL PERSETUJUAN (APPROVE) USULAN -->
    <div id="approveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-emerald-600 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Setujui Usulan Aset TIK</span>
                <button type="button" onclick="closeApproveModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <form id="approveForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status_approval" value="Disetujui">
                <div class="p-5 text-xs text-gray-700 space-y-3">
                    <p>Apakah Anda yakin ingin menyetujui usulan aset TIK berikut?</p>
                    <div class="p-2.5 bg-emerald-50 border border-emerald-200 rounded-[4px] font-bold text-emerald-900" id="acc_nama_item">-</div>
                    <p class="text-gray-500">Aset yang disetujui akan resmi masuk ke dalam daftar inventaris aktif.</p>
                </div>
                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="btn-win11-primary py-1 px-4 text-xs cursor-pointer">Setujui Usulan</button>
                    <button type="button" onclick="closeApproveModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL PENOLAKAN (REJECT) USULAN -->
    <div id="rejectModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-rose-600 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Tolak Usulan Aset TIK</span>
                <button type="button" onclick="closeRejectModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <form id="rejectForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status_approval" value="Ditolak">
                <div class="p-5 text-xs text-gray-700 space-y-3">
                    <p>Berikan catatan atau alasan penolakan untuk usulan aset TIK berikut:</p>
                    <div class="p-2.5 bg-rose-50 border border-rose-200 rounded-[4px] font-bold text-rose-900" id="rej_nama_item">-</div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan / Alasan Penolakan <span class="text-rose-600">*</span></label>
                        <textarea name="alasan_penolakan" rows="3" required placeholder="Jelaskan alasan usulan ditolak..." class="win11-input w-full p-2"></textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer shadow-xs">Kirim Penolakan</button>
                    <button type="button" onclick="closeRejectModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL HAPUS TUNGGAL -->
    <div id="assetDeleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-rose-600 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Konfirmasi Hapus Aset</span>
                <button type="button" onclick="closeAssetDeleteModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <form id="assetDeleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="p-5 text-xs text-gray-700 space-y-3">
                    <p>Apakah Anda yakin ingin memindahkan data aset berikut ke dalam <strong>Arsip</strong>?</p>
                    <div class="p-2.5 bg-rose-50 border border-rose-200 rounded-[4px] font-bold text-rose-900" id="del_nama_asset">-</div>
                    <p class="text-gray-500">Data dapat dipulihkan kembali melalui menu Arsip.</p>
                </div>
                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer shadow-xs">Hapus ke Arsip</button>
                    <button type="button" onclick="closeAssetDeleteModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL HAPUS MASSAL -->
    <div id="bulkDeleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-rose-600 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Konfirmasi Hapus Terpilih</span>
                <button type="button" onclick="closeBulkDeleteModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <form id="bulkDeleteForm" method="POST" action="{{ route('assets.bulk-delete') }}">
                @csrf
                @method('DELETE')
                <input type="hidden" name="ids" id="bulk_selected_ids" value="">
                <div class="p-5 text-xs text-gray-700 space-y-3">
                    <p>Apakah Anda yakin ingin mengarsipkan <strong id="modalSelectedCount">0</strong> data aset TIK yang dipilih?</p>
                </div>
                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer shadow-xs">Hapus Terpilih</button>
                    <button type="button" onclick="closeBulkDeleteModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL PEMUSNAHAN PERMANEN -->
<div id="forceDestroyModal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-black/60 backdrop-blur-xs p-4 transition-opacity duration-200">
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
        <div class="bg-rose-800 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
            <span class="text-sm">Pemusnahan Permanen Aset</span>
            <button type="button" onclick="closeForceDestroyModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
        </div>
        <form id="forceDestroyForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="p-5 text-xs text-gray-700 space-y-3">
                <p class="font-bold text-rose-700">Peringatan: Tindakan ini tidak dapat dibatalkan!</p>
                <p>Apakah Anda yakin ingin memusnahkan data aset TIK berikut secara permanen dari database?</p>
                <div class="p-2.5 bg-rose-50 border border-rose-300 rounded-[4px] font-bold text-rose-900" id="destroy_asset_label">-</div>
            </div>
            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                <button type="submit" class="bg-rose-800 hover:bg-rose-900 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer shadow-xs">Musnahkan Permanen</button>
                <button type="button" onclick="closeForceDestroyModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
            </div>
        </form>
    </div>
</div>

    <!-- MODAL IMPORT EXCEL (WIN11 STYLE) -->
    <div id="assetImportModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden animate-fade-in">
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center">
                <span class="text-sm">Import Data Inventaris Aset (.xlsx)</span>
                <button type="button" onclick="closeAssetImportModal()" class="text-gray-400 hover:text-gray-600 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            
            <form action="{{ route('assets.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-5 text-xs text-gray-700 space-y-3">
                    <p>Pilih file template Excel (contoh: <em>Template Daftar Inventaris Aset 2026</em>) untuk mengimpor data secara otomatis ke sistem.</p>
                    
                    <div class="p-3 bg-sky-50 border border-sky-200 rounded-[6px] space-y-1 text-[11px] text-sky-900">
                        <p class="font-bold">📌 Ketentuan File Excel:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-sky-800">
                            <li>File format <strong>.xlsx</strong>, <strong>.xls</strong>, atau <strong>.csv</strong>.</li>
                            <li>Format sheet: <em>Data & Informasi, Perangkat Lunak, Perangkat Keras, Sarana Pendukung, SDM & Pihak Ketiga</em>.</li>
                        </ul>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Unggah File Excel <span class="text-red-500">*</span></label>
                        <input type="file" name="excel_file" accept=".xlsx, .xls, .csv" required class="win11-input w-full p-1.5 cursor-pointer">
                    </div>
                </div>

                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="btn-win11-primary py-1 px-5 text-xs cursor-pointer">
                        Mulai Import
                    </button>
                    <button type="button" onclick="closeAssetImportModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- MODAL PEMUSNAHAN MASSAL PERMANEN -->
<div id="bulkForceDestroyModal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-black/60 backdrop-blur-xs p-4 transition-opacity duration-200">
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
        <div class="bg-rose-800 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
            <span class="text-sm">Pemusnahan Massal Permanen</span>
            <button type="button" onclick="closeBulkForceDestroyModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
        </div>
        <form id="bulkForceDestroyForm" method="POST" action="{{ route('assets.bulk-force-destroy') }}">
            @csrf
            @method('DELETE')
            <input type="hidden" name="ids" id="bulk_force_selected_ids" value="">
            <div class="p-5 text-xs text-gray-700 space-y-3">
                <p class="font-bold text-rose-700">PERINGATAN PERMANEN!</p>
                <p>Apakah Anda yakin ingin memusnahkan secara permanen <strong id="modalForceSelectedCount">0</strong> data aset TIK yang dipilih dari basis data?</p>
            </div>
            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                <button type="submit" class="bg-rose-800 hover:bg-rose-900 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer shadow-xs">Musnahkan Permanen</button>
                <button type="button" onclick="closeBulkForceDestroyModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
            </div>
        </form>
    </div>
</div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
    /* LOGIK PREVIEW PDF ASET */
    function openAssetPdfPreviewModal(pdfUrl) {
        const modal = document.getElementById('assetPdfPreviewModal');
        const frame = document.getElementById('assetPdfFrame');
        const downloadBtn = document.getElementById('btnDownloadAssetPdfModal');
        const spinner = document.getElementById('assetPdfLoadingSpinner');

        if (modal && frame) {
            spinner.classList.remove('hidden');
            frame.src = pdfUrl;
            downloadBtn.href = pdfUrl;
            modal.classList.remove('hidden');
        }
    }
    function openBulkForceDestroyModal() {
    const selected = document.querySelectorAll('.asset-checkbox:checked');
    const ids = Array.from(selected).map(cb => cb.value);
    
    document.getElementById('modalForceSelectedCount').innerText = ids.length;
    document.getElementById('bulk_force_selected_ids').value = JSON.stringify(ids);
    document.getElementById('bulkForceDestroyModal').classList.remove('hidden');
}

function closeBulkForceDestroyModal() {
    document.getElementById('bulkForceDestroyModal').classList.add('hidden');
}

    function closeAssetPdfPreviewModal() {
        const modal = document.getElementById('assetPdfPreviewModal');
        const frame = document.getElementById('assetPdfFrame');
        if (modal) {
            modal.classList.add('hidden');
            if (frame) frame.src = '';
        }
    }

    function hideAssetPdfSpinner() {
        const spinner = document.getElementById('assetPdfLoadingSpinner');
        if (spinner) spinner.classList.add('hidden');
    }

    function openAssetImportModal() {
        document.getElementById('assetImportModal').classList.remove('hidden');
    }

    function closeAssetImportModal() {
        document.getElementById('assetImportModal').classList.add('hidden');
    }

    function updateLiveCounters() {
        document.querySelectorAll('.live-counter').forEach(el => {
            const startTimeStr = el.getAttribute('data-start');
            if (!startTimeStr) {
                el.innerText = '-';
                return;
            }

            const start = new Date(startTimeStr).getTime();
            const now = new Date().getTime();
            const diffSeconds = Math.max(0, Math.floor((now - start) / 1000));

            const days = Math.floor(diffSeconds / 86400);
            const hours = Math.floor((diffSeconds % 86400) / 3600);
            const minutes = Math.floor((diffSeconds % 3600) / 60);
            const seconds = diffSeconds % 60;

            const pad = (n) => String(n).padStart(2, '0');

            if (days > 0) {
                el.innerText = `${days}h ${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
            } else if (hours > 0) {
                el.innerText = `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
            } else if (minutes > 0) {
                el.innerText = `${minutes}m ${seconds}s`;
            } else {
                el.innerText = `${seconds} Detik`;
            }
        });
    }

    function searchTable() {
        const inputSearch = document.getElementById("searchInput").value.toLowerCase().trim();
        const selectedCategory = $('#categoryFilter').val() ? $('#categoryFilter').val().toLowerCase().trim() : '';
        const rows = document.querySelectorAll(".asset-row");
        const noDataRow = document.getElementById("noDataSearchRow");
        let visibleCount = 0;

        rows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            const rowCategory = row.getAttribute('data-klasifikasi') || '';

            const matchesSearch = !inputSearch || rowText.includes(inputSearch);
            const matchesCategory = !selectedCategory || rowCategory === selectedCategory;

            if (matchesSearch && matchesCategory) {
                row.style.display = "";
                visibleCount++;
            } else {
                row.style.display = "none";
            }
        });

        if (noDataRow) {
            if (visibleCount === 0) {
                noDataRow.classList.remove("hidden");
            } else {
                noDataRow.classList.add("hidden");
            }
        }
    }

    function resetSearch() {
        document.getElementById("searchInput").value = "";
        $('#categoryFilter').val(null).trigger('change');
        searchTable();
    }

    function openApproveModal(actionUrl, kode, nama) {
        document.getElementById('approveForm').action = actionUrl;
        document.getElementById('acc_nama_item').innerText = `${kode} - ${nama}`;
        document.getElementById('approveModal').classList.remove('hidden');
    }
    function closeApproveModal() { document.getElementById('approveModal').classList.add('hidden'); }

    function openRejectModal(actionUrl, kode, nama) {
        document.getElementById('rejectForm').action = actionUrl;
        document.getElementById('rej_nama_item').innerText = `${kode} - ${nama}`;
        document.getElementById('rejectModal').classList.remove('hidden');
    }
    function closeRejectModal() { document.getElementById('rejectModal').classList.add('hidden'); }

    function openForceDestroyModal(actionUrl, kode, nama) {
        document.getElementById('forceDestroyForm').action = actionUrl;
        document.getElementById('destroy_asset_label').innerText = `${kode} - ${nama}`;
        document.getElementById('forceDestroyModal').classList.remove('hidden');
    }
    function closeForceDestroyModal() { document.getElementById('forceDestroyModal').classList.add('hidden'); }

    function openAssetDetailModal(asset) {
        const kl = asset.klasifikasi || '';
        const isSDM = kl === 'SDM & Pihak Ketiga';
        const isSoftware = kl === 'Perangkat Lunak';

        document.getElementById('detail_kode_aset').innerText = asset.kode_aset || '-';
        document.getElementById('label_detail_nama').innerText = isSDM ? 'Nama Personil / Vendor' : 'Nama Aset';
        document.getElementById('detail_nama_aset').innerText = asset.nama_aset || '-';
        document.getElementById('detail_klasifikasi_sub').innerText = `${kl} (${asset.sub_klasifikasi || '-'})`;

        const lifeBox = document.getElementById('modal_lifecycle_box');
        const lifeTitle = document.getElementById('lifecycle_title');
        const lifeDesc = document.getElementById('lifecycle_desc');
        const lifeBadge = document.getElementById('lifecycle_badge');

        if (kl === 'Data & Informasi' && asset.status_retensi_info) {
            const ret = asset.status_retensi_info;
            lifeBox.className = `p-3 rounded-[6px] border text-xs flex items-center justify-between ${ret.badge_color}`;
            lifeTitle.innerText = "Masa Retensi Dokumen SPBE";
            lifeDesc.innerText = ret.siap_musnah 
                ? `Dokumen telah melampaui masa simpan wajib (${asset.retensi_aset}). Disarankan pemusnahan berkas.` 
                : `Masa simpan dokumen aktif (${asset.retensi_aset}).`;
            lifeBadge.innerText = ret.countdown;
            lifeBox.classList.remove('hidden');
        } else if (!isSDM && asset.rekomendasi_peremajaan) {
            const rec = asset.rekomendasi_peremajaan;
            lifeBox.className = `p-3 rounded-[6px] border text-xs flex items-center justify-between ${rec.badge}`;
            lifeTitle.innerText = "Evaluasi Usia & Siklus Hidup Aset";
            lifeDesc.innerText = `${rec.pesan} (Umur saat ini: ${asset.umur_aset})`;
            lifeBadge.innerText = rec.status;
            lifeBox.classList.remove('hidden');
        } else {
            lifeBox.classList.add('hidden');
        }

        const labelPemilik = document.getElementById('label_detail_pemilik');
        const txtPemilik = document.getElementById('detail_pemilik_aset');
        const rowLokasi = document.getElementById('row_detail_lokasi');
        const txtLokasi = document.getElementById('detail_lokasi_aset');

        if (isSDM) {
            labelPemilik.innerText = 'Unit Kerja / OPD';
            txtPemilik.innerText = asset.pemilik_aset || asset.format_penyimpanan || '-';
            rowLokasi.classList.add('hidden');
        } else if (isSoftware) {
            labelPemilik.innerText = 'Pemilik Aset (OPD)';
            txtPemilik.innerText = asset.pemilik_aset || '-';
            rowLokasi.classList.add('hidden');
        } else {
            labelPemilik.innerText = 'Pemilik Aset (OPD)';
            txtPemilik.innerText = asset.pemilik_aset || '-';
            rowLokasi.classList.remove('hidden');
            txtLokasi.innerText = asset.lokasi_aset || '-';
        }

        const rowTahunKondisi = document.getElementById('row_detail_tahun_kondisi');
        const txtTahunKondisi = document.getElementById('detail_tahun_kondisi');
        if (isSDM) {
            rowTahunKondisi.classList.add('hidden');
        } else {
            rowTahunKondisi.classList.remove('hidden');
            let infoPakai = asset.tanggal_mulai_digunakan ? ` | Mulai Digunakan: ${asset.tanggal_mulai_digunakan}` : ' | Status: Masih Disimpan di Gudang';
            txtTahunKondisi.innerText = `${asset.tahun || '-'} (Umur: ${asset.umur_aset}${infoPakai}) / Status: ${asset.status_kondisi || '-'}`;
        }

        const container = document.getElementById('detail_spesifikasi_container');
        const title = document.getElementById('detail_spesifik_title');
        container.innerHTML = '';

        if (kl.includes('Perangkat Lunak')) {
            title.innerText = 'Atribut Perangkat Lunak & Sistem Elektronik';
            let urlHtml = '-';
            if (asset.url_aplikasi && asset.url_aplikasi !== '-') {
                const cleanUrl = asset.url_aplikasi.trim();
                const validHref = cleanUrl.startsWith('http://') || cleanUrl.startsWith('https://') ? cleanUrl : `https://${cleanUrl}`;
                urlHtml = `<a href="${validHref}" target="_blank" rel="noopener noreferrer" class="text-[#005fb8] font-semibold hover:underline inline-flex items-center gap-1">${cleanUrl} ↗</a>`;
            }

            container.innerHTML = `
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">Alamat URL</span><span class="col-span-8">${urlHtml}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">IP Address Server</span><span class="col-span-8 font-mono text-gray-900">${asset.ip_address || '-'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">Akses Jaringan</span><span class="col-span-8 text-gray-800">${asset.platform_aplikasi || '-'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">OS Server / Hosting</span><span class="col-span-8 text-gray-800">${asset.os_server || '-'} / ${asset.nomor_dokumen || '-'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">Kontak PIC Pengelola</span><span class="col-span-8 text-gray-800">${asset.format_penyimpanan || '-'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start"><span class="col-span-4 font-semibold text-gray-600">Uraian Aplikasi</span><span class="col-span-8 text-gray-700 whitespace-pre-line">${asset.spesifikasi_hardware || '-'}</span></div>
            `;
        } else if (kl.includes('Data & Informasi')) {
            title.innerText = 'Dokumen Data & Informasi';
            container.innerHTML = `
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">Nomor Dokumen</span><span class="col-span-8 font-semibold text-gray-900">${asset.nomor_dokumen || '-'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">Format Simpan</span><span class="col-span-8 text-gray-800">${asset.format_penyimpanan || '-'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">Masa Retensi</span><span class="col-span-8 font-bold text-gray-900">${asset.retensi_aset || '-'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start"><span class="col-span-4 font-semibold text-gray-600">Tingkat Kritikalitas</span><span class="col-span-8 font-bold text-gray-900">${asset.kritikalitas || '-'}</span></div>
            `;
        } else if (kl.includes('Perangkat Keras')) {
            title.innerText = 'Spesifikasi Teknis Perangkat Keras';
            container.innerHTML = `
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">Kategori Fisik</span><span class="col-span-8 text-gray-800">${asset.param_kategori_fisik || 'Aset Operasional'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start"><span class="col-span-4 font-semibold text-gray-600">Rincian Hardware</span><span class="col-span-8 text-gray-800 whitespace-pre-line font-mono">${asset.spesifikasi_hardware || '-'}</span></div>
            `;
        } else if (kl.includes('Sarana Pendukung')) {
            title.innerText = 'Spesifikasi Sarana Pendukung';
            container.innerHTML = `
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">Kategori Sarana</span><span class="col-span-8 text-gray-800">${asset.param_kategori_sarana || '-'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start"><span class="col-span-4 font-semibold text-gray-600">Detail Fasilitas</span><span class="col-span-8 text-gray-800 whitespace-pre-line">${asset.spesifikasi_hardware || '-'}</span></div>
            `;
        } else if (kl.includes('SDM & Pihak Ketiga')) {
            title.innerText = 'Profil Personil / Pihak Ketiga';
            container.innerHTML = `
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">Status Personil</span><span class="col-span-8 font-semibold text-gray-900">${asset.os_server || '-'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">NIP / NIB</span><span class="col-span-8 font-mono text-gray-900">${asset.nomor_dokumen || '-'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start border-b border-gray-100 pb-1.5"><span class="col-span-4 font-semibold text-gray-600">Jabatan / Peran</span><span class="col-span-8 text-gray-800">${asset.format_penyimpanan || '-'}</span></div>
                <div class="grid grid-cols-12 gap-2 items-start"><span class="col-span-4 font-semibold text-gray-600">Tugas & Fungsi</span><span class="col-span-8 text-gray-800">${asset.url_aplikasi || '-'}</span></div>
            `;
        }

        document.getElementById('assetDetailModal').classList.remove('hidden');
    }

    function closeAssetDetailModal() {
        document.getElementById('assetDetailModal').classList.add('hidden');
    }

    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.asset-checkbox');
        checkboxes.forEach(cb => cb.checked = master.checked);
        updateBulkDeleteButton();
    }

    function updateBulkDeleteButton() {
        const selected = document.querySelectorAll('.asset-checkbox:checked');
        const btn = document.getElementById('btnBulkDelete');
        const countSpan = document.getElementById('selectedCount');

        if (selected.length > 0) {
            btn.classList.remove('hidden');
            btn.classList.add('flex');
            countSpan.innerText = selected.length;
        } else {
            btn.classList.add('hidden');
            btn.classList.remove('flex');
        }
    }

    function openBulkDeleteModal() {
        const selected = document.querySelectorAll('.asset-checkbox:checked');
        const ids = Array.from(selected).map(cb => cb.value);
        document.getElementById('modalSelectedCount').innerText = ids.length;
        document.getElementById('bulk_selected_ids').value = JSON.stringify(ids);
        document.getElementById('bulkDeleteModal').classList.remove('hidden');
    }

    function closeBulkDeleteModal() { 
        document.getElementById('bulkDeleteModal').classList.add('hidden'); 
    }

    function openAssetDeleteModal(deleteUrl, namaAset) {
        const form = document.getElementById('assetDeleteForm');
        const label = document.getElementById('del_nama_asset');
        const modal = document.getElementById('assetDeleteModal');

        if (form && label && modal) {
            form.action = deleteUrl;
            label.innerText = namaAset || '-';
            modal.classList.remove('hidden');
        }
    }

    function closeAssetDeleteModal() { 
        const modal = document.getElementById('assetDeleteModal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    function closeAssetFlash() {
        const flashBox = document.getElementById('asset-flash-box');
        if (flashBox) {
            flashBox.style.opacity = '0';
            setTimeout(() => { flashBox.remove(); }, 300);
        }
    }

    $(document).ready(function() {$('#categoryFilter').select2({
            width: '100%',
            placeholder: function(){
                return $(this).attr('placeholder') || "-- Semua Klasifikasi --";
            },
            allowClear: false
        }).on('change', function() {
            searchTable();
        });

        const flashBox = document.getElementById('asset-flash-box');
        if (flashBox) setTimeout(() => { closeAssetFlash(); }, 4000);

        const errorFlash = document.getElementById('asset-error-flash');
        if (errorFlash) setTimeout(() => { errorFlash.remove(); }, 4000);

        updateLiveCounters();
        setInterval(updateLiveCounters, 1000);
    });

    window.onclick = function(e) {
        if (e.target == document.getElementById('assetPdfPreviewModal')) closeAssetPdfPreviewModal();
        if (e.target == document.getElementById('assetImportModal')) closeAssetImportModal();
        if (e.target == document.getElementById('assetDeleteModal')) closeAssetDeleteModal();
        if (e.target == document.getElementById('bulkDeleteModal')) closeBulkDeleteModal();
        if (e.target == document.getElementById('assetDetailModal')) closeAssetDetailModal();
        if (e.target == document.getElementById('approveModal')) closeApproveModal();
        if (e.target == document.getElementById('rejectModal')) closeRejectModal();
        if (e.target == document.getElementById('forceDestroyModal')) closeForceDestroyModal();
    }
    </script>
</x-app-layout>