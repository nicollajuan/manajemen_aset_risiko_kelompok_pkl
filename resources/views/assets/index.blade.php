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
            font-family: inherit !important;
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
            -webkit-overflow-scrolling: touch !important;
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
                Sistem Informasi Manajemen Aset TIK
            </h1>
            <nav class="flex flex-wrap text-xs text-gray-500 gap-1.5 mt-2 bg-white px-4 py-2.5 rounded border border-gray-200 shadow-2xs">
                <a href="{{ route('dashboard') }}" class="hover:text-[#159a48] transition-colors font-medium">
                    PORTAL
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-500">Aset TIK</span>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-semibold">Daftar Inventaris</span>
            </nav>
        </div>

        {{-- Flash Message Success --}}
        @if(session('success'))
            <div id="asset-flash-box" class="p-3 bg-emerald-50 border border-emerald-300 text-emerald-950 text-xs rounded flex items-center justify-between font-medium transition-opacity duration-300">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="closeAssetFlash()" class="text-emerald-700 hover:text-emerald-950 font-bold px-2 py-0.5 text-xs transition active:scale-90 focus:outline-none cursor-pointer">✕</button>
            </div>
        @endif

        {{-- Flash Message Error --}}
        @if(session('error'))
            <div id="asset-error-flash" class="p-3 bg-red-50 border border-red-300 text-red-950 text-xs rounded font-medium">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Aset TIK Registrasi</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalAset ?? 0 }}</p>
            </div>

            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Perangkat Keras (Hardware)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalHardware ?? 0 }}</p>
            </div>

            <div class="bg-white p-4 rounded border border-gray-200 shadow-2xs sm:col-span-2 lg:col-span-1 transition-all duration-200 hover:shadow-md">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Perangkat Lunak (Aplikasi/SOP)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalSoftware ?? 0 }}</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded p-4 shadow-2xs space-y-3">
            <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider">
                    Aktivitas Terbaru
                </h3>
                
                <a href="{{ route('assets.logs') }}" class="text-[11px] font-bold text-[#159a48] hover:underline transition-all">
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
                    <p class="text-xs text-gray-400 italic py-1">Belum ada riwayat aktivitas.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded p-5 space-y-4 shadow-2xs">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-100 pb-3 gap-2">
                <h2 class="text-base font-semibold text-[#20b2aa]">
                    {{ isset($showArchived) && $showArchived ? 'Daftar Arsip Aset TIK' : 'Daftar Inventaris Aset TIK' }}
                </h2>
                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    @if(!isset($showArchived) || !$showArchived)
                        <button id="btnBulkDelete" type="button" onclick="openBulkDeleteModal()" class="hidden bg-red-600 hover:bg-red-700 text-white font-medium py-1.5 px-3 rounded text-xs items-center transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                            Hapus Terpilih (<span id="selectedCount">0</span>)
                        </button>
                        <a href="{{ route('assets.create') }}" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium px-3.5 py-1.5 rounded text-xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 shadow-xs cursor-pointer">
                            + Tambah Data
                        </a>
                    @endif
                </div>
            </div>

            @if(isset($showArchived) && $showArchived)
                <div class="p-3 bg-amber-50 border border-amber-300 text-amber-900 text-xs rounded">
                    <strong>Mode Arsip Aktif:</strong> Menampilkan daftar aset TIK yang telah diarsipkan/dihapus sementara. Anda dapat memulihkan kembali aset ini ke register inventaris aktif.
                </div>
            @endif

            {{-- NOTIFIKASI USER JIKA ADA USULAN DITOLAK / DISETUJUI --}}
            @if(auth()->user()->role !== 'admin' && isset($rejectedCount) && $rejectedCount > 0)
                <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-900 text-xs rounded flex items-center justify-between shadow-2xs">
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
                <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs rounded flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 bg-emerald-600 text-white font-bold rounded-full flex items-center justify-center text-[10px]">✓</div>
                        <span>
                            <strong>Kabar Baik!</strong> Anda memiliki <strong>{{ $approvedCount }} usulan aset</strong> yang baru saja disetujui Admin dalam 24 jam terakhir.
                        </span>
                    </div>
                </div>
            @endif

            {{-- ANTREAN KHUSUS VALIDASI USULAN BARU (KHUSUS TAMPILAN ADMIN) --}}
            @if(auth()->user()->role === 'admin' && (!isset($showArchived) || !$showArchived))
                @php
                    $pendingAssets = $assets->where('status_approval', 'Menunggu');
                @endphp

                @if($pendingAssets->count() > 0)
                    <div class="bg-white border border-gray-200 rounded p-4 space-y-3 shadow-2xs mb-4">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-800 font-bold text-xs">Antrean Usulan Aset TIK Baru (Perlu Validasi Admin)</span>
                            <span class="bg-rose-100 text-rose-800 font-bold px-2 py-0.5 rounded text-[10px]">
                                {{ $pendingAssets->count() }} Usulan Menunggu
                            </span>
                        </div>

                        <div class="overflow-x-auto rounded border border-gray-200 bg-white">
                            <table class="min-w-full text-left text-xs divide-y divide-gray-200">
                                <thead class="bg-gray-50 text-gray-800 font-bold">
                                    <tr>
                                        <th class="p-2.5 w-28 border-r border-gray-200">Kode Aset</th>
                                        <th class="p-2.5 border-r border-gray-200">Nama Aset</th>
                                        <th class="p-2.5 w-36 border-r border-gray-200">Klasifikasi</th>
                                        <th class="p-2.5 w-36 border-r border-gray-200">Pengusul / OPD</th>
                                        <th class="p-2.5 text-center w-36">Aksi Validasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-gray-800">
                                    @foreach($pendingAssets as $pAst)
                                        <tr class="hover:bg-amber-50/50 transition-colors">
                                            <td class="p-2.5 font-mono font-bold text-[#20b2aa] border-r border-amber-100">{{ $pAst->kode_aset }}</td>
                                            <td class="p-2.5 font-semibold text-gray-900 border-r border-amber-100">{{ $pAst->nama_aset }}</td>
                                            <td class="p-2.5 text-gray-700 border-r border-amber-100">{{ $pAst->klasifikasi }}</td>
                                            <td class="p-2.5 text-gray-700 border-r border-amber-100">{{ $pAst->pemilik_aset ?? '-' }}</td>
                                            <td class="p-2.5 text-center whitespace-nowrap">
                                                <div class="inline-flex gap-1 items-center">
                                                    <button type="button" onclick='openAssetDetailModal(@json($pAst))' class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium px-2 py-0.5 rounded text-[10px] cursor-pointer">
                                                        Detail
                                                    </button>
                                                    <button type="button" onclick="openApproveModal('{{ route('assets.approve', $pAst->id) }}', '{{ $pAst->kode_aset }}', '{{ addslashes($pAst->nama_aset) }}')" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-2 py-0.5 rounded text-[10px] cursor-pointer">
                                                        ✓ ACC
                                                    </button>
                                                    <button type="button" onclick="openRejectModal('{{ route('assets.approve', $pAst->id) }}', '{{ $pAst->kode_aset }}', '{{ addslashes($pAst->nama_aset) }}')" class="bg-rose-600 hover:bg-rose-700 text-white font-medium px-1.5 py-0.5 rounded text-[10px] cursor-pointer">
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
                        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Ketik Data Yang Anda Cari" class="w-full text-xs rounded-l border border-gray-300 px-3 py-2 focus:border-[#20b2aa] focus:ring-1 focus:ring-[#20b2aa] focus:outline-none transition">
                        <button type="button" onclick="searchTable()" title="Cari Data Aset" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white px-3.5 py-2 text-xs font-semibold flex items-center justify-center transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                        <button type="button" onclick="resetSearch()" title="Segarkan Pencarian" class="bg-[#f59e0b] hover:bg-[#d97706] text-white px-3.5 py-2 rounded-r text-xs font-semibold flex items-center justify-center transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>

                    <div class="flex items-center pl-1 sm:pl-2">
                        <label class="flex items-center gap-1.5 text-xs text-gray-600 cursor-pointer select-none">
                            <input type="checkbox" onchange="window.location.href = '{{ route('assets.index') }}' + (this.checked ? '?archived=1' : '')" {{ ($showArchived ?? false) ? 'checked' : '' }} class="rounded border-gray-300 text-[#20b2aa] focus:ring-[#20b2aa]">
                            <span>Tampilkan Arsip</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto rounded border border-gray-300 w-full">
                <table class="min-w-full text-left text-xs border-collapse divide-y divide-gray-300">
                    <thead class="bg-white text-gray-900 font-bold border-b border-gray-300">
                        <tr>
                            <th class="p-2.5 text-center w-8 border-r border-gray-300">
                                <input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)" class="rounded border-gray-300 text-[#20b2aa] focus:ring-[#20b2aa] cursor-pointer">
                            </th>
                            <th class="p-2.5 w-10 text-center border-r border-gray-300">No.</th>
                            <th class="p-2.5 w-28 border-r border-gray-300">Kode Aset</th>
                            <th class="p-2.5 w-44 border-r border-gray-300">Klasifikasi</th>
                            <th class="p-2.5 border-r border-gray-300">Nama Aset</th>
                            <th class="p-2.5 w-16 text-center border-r border-gray-300">Tahun</th>
                            
                            {{-- KOLOM MASA PAKAI / LIVE RETENSI --}}
                            <th class="p-2.5 w-36 text-center border-r border-gray-300 bg-slate-50/70">Masa Pakai / Retensi</th>
                            
                            <th class="p-2.5 w-24 text-center border-r border-gray-300">Kritikalitas</th>
                            <th class="p-2.5 w-40 border-r border-gray-300">Pemilik / Unit</th>
                            <th class="p-2.5 w-24 text-center border-r border-gray-300">Kondisi</th>
                            
                            @if(auth()->user()->role !== 'admin')
                                <th class="p-2.5 w-28 text-center border-r border-gray-300">Validasi</th>
                            @endif

                            <th class="p-2.5 text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="assetTableBody" class="divide-y divide-gray-200 bg-white text-gray-800">
                        @forelse($assets as $index => $asset)
                            <tr class="asset-row hover:bg-gray-50/80 transition-colors">
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    <input type="checkbox" name="ids[]" value="{{ $asset->id }}" onclick="updateBulkDeleteButton()" class="asset-checkbox rounded border-gray-300 text-[#20b2aa] focus:ring-[#20b2aa] cursor-pointer">
                                </td>
                                <td class="p-2.5 text-center text-gray-600 border-r border-gray-200">{{ $loop->iteration }}</td>
                                <td class="p-2.5 font-mono text-gray-900 border-r border-gray-200">
                                    <button type="button" onclick='openAssetDetailModal(@json($asset))' class="hover:underline text-left cursor-pointer font-medium text-[#20b2aa]" title="Klik untuk rincian">
                                        {{ $asset->kode_aset }}
                                    </button>
                                </td>
                                <td class="p-2.5 border-r border-gray-200">
                                    <div class="text-gray-900">{{ $asset->klasifikasi }}</div>
                                    <div class="text-[11px] text-gray-500">{{ $asset->sub_klasifikasi ?? '-' }}</div>
                                </td>
                                <td class="p-2.5 text-gray-900 border-r border-gray-200">
                                    <a href="javascript:void(0)" onclick='openAssetDetailModal(@json($asset))' class="hover:underline cursor-pointer">
                                        {{ $asset->nama_aset }}
                                    </a>
                                </td>
                                <td class="p-2.5 text-center text-gray-700 border-r border-gray-200">
                                    {{ $asset->klasifikasi === 'SDM & Pihak Ketiga' ? '-' : ($asset->tahun ?? '-') }}
                                </td>

                                {{-- RENDER VISUAL MASA PAKAI / LIVE TIMER & COUNTDOWN RETENSI --}}
                                <td class="p-2.5 text-center border-r border-gray-200 bg-slate-50/40">
                                    @if($asset->klasifikasi === 'Data & Informasi')
                                        @php $ret = $asset->status_retensi_info; @endphp
                                        @if($ret)
                                            <span class="inline-block px-2 py-0.5 text-[10px] rounded border {{ $ret['badge_color'] }}" title="Masa Retensi: {{ $asset->retensi_aset }}">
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
                                                <span class="live-counter font-mono font-bold text-teal-700 text-[11px]" 
                                                      data-start="{{ \Carbon\Carbon::parse($asset->tanggal_mulai_digunakan)->toIso8601String() }}"
                                                      title="Mulai Digunakan: {{ $asset->tanggal_mulai_digunakan }}">
                                                    Menghitung...
                                                </span>
                                                <span class="text-[9px] text-gray-400 font-medium">(Masa Pakai)</span>
                                            </div>
                                        @else
                                            <div class="flex flex-col items-center">
                                                <span class="text-[10px] text-gray-500 italic bg-gray-100 px-1.5 py-0.5 rounded border border-gray-200">Di Gudang (Stok)</span>
                                                <span class="text-[9px] text-gray-400 mt-0.5">Umur: {{ $asset->umur_aset }}</span>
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
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-100 text-emerald-800 rounded">Disetujui</span>
                                        @elseif(($asset->status_approval ?? '') === 'Ditolak')
                                            <div class="flex flex-col items-center gap-1">
                                                <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-800 rounded" title="Usulan ditolak oleh Admin.">Ditolak</span>
                                                @if(!empty($asset->alasan_penolakan))
                                                    <div class="text-[9px] text-rose-700 bg-rose-50 p-1 rounded border border-rose-200 text-left max-w-[140px] leading-tight">
                                                        <strong>Catatan:</strong> {{ $asset->alasan_penolakan }}
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-800 rounded">Menunggu</span>
                                        @endif
                                    </td>
                                @endif

                                <td class="p-2.5 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" onclick='openAssetDetailModal(@json($asset))' class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 cursor-pointer" title="Lihat Rincian">
                                            Detail
                                        </button>

                                        @if(isset($showArchived) && $showArchived)
                                            @if(auth()->user()->role === 'admin')
                                                <form action="{{ route('assets.restore', $asset->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-2.5 py-0.5 rounded text-[11px] shadow-2xs transition cursor-pointer" title="Pulihkan Aset dari Arsip">
                                                        Pulihkan
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            @if(auth()->user()->role === 'admin' || $asset->user_id === auth()->id() || $asset->status_approval === 'Ditolak')
                                                <a href="{{ route('assets.edit', $asset->id) }}" class="bg-[#ffc107] hover:bg-[#e0a800] text-slate-900 font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition" title="Ubah Data">
                                                    Edit
                                                </a>
                                                <button type="button" onclick="openAssetDeleteModal('{{ route('assets.destroy', $asset->id) }}', '{{ $asset->nama_aset }}')" class="bg-red-600 hover:bg-red-700 text-white font-medium px-2 py-0.5 rounded text-[11px] shadow-2xs transition cursor-pointer" title="Hapus Data">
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
                                <td colspan="{{ auth()->user()->role !== 'admin' ? 11 : 10 }}" class="p-6 text-center text-gray-500 italic">
                                    {{ isset($showArchived) && $showArchived ? 'Tidak ada data aset TIK di dalam arsip.' : 'Tidak ada data aset TIK.' }}
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noDataSearchRow" class="hidden">
                            <td colspan="{{ auth()->user()->role !== 'admin' ? 11 : 10 }}" class="py-8 text-center text-gray-500 italic">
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

    <!-- MODAL KONFIRMASI HAPUS ASET -->
    <div id="assetDeleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white rounded shadow-md overflow-hidden border border-gray-200">
            <div class="bg-red-600 text-white px-4 py-2.5 flex justify-between items-center font-bold text-xs">
                <span>Konfirmasi Hapus</span>
                <button type="button" onclick="closeAssetDeleteModal()" class="text-white hover:text-gray-200 font-bold focus:outline-none cursor-pointer">✕</button>
            </div>
            <div class="p-5 text-gray-700 text-xs leading-relaxed border-b border-gray-100">
                Yakin untuk memindahkan aset TIK <span id="del_nama_asset" class="font-bold text-gray-900"></span> ke Arsip?
            </div>
            <div class="px-4 py-2.5 bg-gray-50 flex justify-end gap-2">
                <button type="button" onclick="closeAssetDeleteModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">Batal</button>
                <form id="assetDeleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">Ya, Arsipkan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL BULK DELETE MASAL -->
    <div id="bulkDeleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white rounded shadow-md overflow-hidden border border-gray-200">
            <div class="bg-red-600 text-white px-4 py-2.5 flex justify-between items-center font-bold text-xs">
                <span>Konfirmasi Hapus Massal</span>
                <button type="button" onclick="closeBulkDeleteModal()" class="text-white hover:text-gray-200 font-bold focus:outline-none cursor-pointer">✕</button>
            </div>
            <div class="p-5 text-gray-700 text-xs leading-relaxed border-b border-gray-100">
                Yakin ingin mengarsipkan <strong id="modalSelectedCount">0</strong> aset yang dipilih sekaligus?
            </div>
            <div class="px-4 py-2.5 bg-gray-50 flex justify-end gap-2">
                <button type="button" onclick="closeBulkDeleteModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">Batal</button>
                <form id="bulkDeleteForm" method="POST" action="{{ route('assets.bulk-delete') }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="ids" id="bulk_selected_ids">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">Ya, Hapus Semua</button>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL VALIDASI ACC ASET (ADMIN) -->
    <div id="approveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white rounded shadow-md overflow-hidden border border-gray-200">
            <div class="bg-emerald-600 text-white px-4 py-2.5 flex justify-between items-center font-bold text-xs">
                <span>Konfirmasi Validasi (ACC)</span>
                <button type="button" onclick="closeApproveModal()" class="text-white hover:text-gray-200 font-bold focus:outline-none cursor-pointer">✕</button>
            </div>
            <div class="p-5 text-gray-700 text-xs leading-relaxed border-b border-gray-100">
                Apakah Anda yakin ingin menyetujui / memvalidasi usulan aset <span id="acc_nama_item" class="font-bold text-gray-900"></span>?
            </div>
            <div class="px-4 py-2.5 bg-gray-50 flex justify-end gap-2">
                <button type="button" onclick="closeApproveModal()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-1 px-3 rounded text-xs transition active:scale-95 cursor-pointer">
                    Batal
                </button>
                <form id="approveForm" method="POST" action="">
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

    <!-- MODAL PENOLAKAN DENGAN CATATAN (ADMIN) -->
    <div id="rejectModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white rounded shadow-md overflow-hidden border border-gray-200">
            <div class="bg-rose-600 text-white px-4 py-2.5 flex justify-between items-center font-bold text-xs">
                <span>Konfirmasi Penolakan Usulan</span>
                <button type="button" onclick="closeRejectModal()" class="text-white hover:text-gray-200 font-bold focus:outline-none cursor-pointer">✕</button>
            </div>
            <form id="rejectForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="tolak">

                <div class="p-5 text-gray-700 text-xs leading-relaxed space-y-3">
                    <p>Apakah Anda yakin ingin menolak usulan aset <span id="rej_nama_item" class="font-bold text-gray-900"></span>?</p>
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Catatan / Alasan Penolakan (Wajib):</label>
                        <textarea name="alasan_penolakan" rows="3" required placeholder="Contoh: Klasifikasi atau spesifikasi teknis tidak sesuai..." class="w-full text-xs rounded border border-gray-300 p-2 focus:border-rose-500 focus:ring-1 focus:ring-rose-500 outline-none"></textarea>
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

    <!-- MODAL RINCIAN DETAIL SPESIFIKASI ASET TIK -->
    <div id="assetDetailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-xl bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2.5 font-bold border-b border-gray-300 text-xs flex justify-between items-center">
                <span class="tracking-wide">Rincian Informasi Aset TIK</span>
                <button type="button" onclick="closeAssetDetailModal()" class="text-gray-500 hover:text-gray-800 font-bold text-sm focus:outline-none cursor-pointer">✕</button>
            </div>

            <div class="p-5 text-xs text-gray-700 space-y-4 max-h-[75vh] overflow-y-auto">
                
                {{-- Banner Siklus Hidup / Countdown Retensi --}}
                <div id="modal_lifecycle_box" class="p-3 rounded border text-xs flex items-center justify-between">
                    <div>
                        <p class="font-bold text-gray-800" id="lifecycle_title">Status Siklus Hidup Aset</p>
                        <p class="text-gray-600 mt-0.5" id="lifecycle_desc">-</p>
                    </div>
                    <span id="lifecycle_badge" class="px-2.5 py-1 text-[11px] font-bold rounded border">-</span>
                </div>

                <div class="border border-gray-200 rounded p-3.5 bg-gray-50/50 space-y-2.5">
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

                <div class="border border-gray-200 rounded p-3.5 bg-white space-y-2.5">
                    <div class="border-b border-gray-200 pb-1.5 mb-2">
                        <h4 class="text-[11px] font-bold uppercase tracking-wider text-[#20b2aa]" id="detail_spesifik_title">Spesifikasi Detail Aset</h4>
                    </div>
                    <div id="detail_spesifikasi_container" class="space-y-2"></div>
                </div>
            </div>

            <div class="px-4 py-2.5 bg-gray-50 border-t border-gray-200 flex justify-end">
                <button type="button" onclick="closeAssetDetailModal()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold text-xs py-1.5 px-4 rounded transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
    // ⏱️ FUNGSI LIVE TIMER REAL-TIME (PER DETIK)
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

    function openAssetDetailModal(asset) {
        const kl = asset.klasifikasi || '';
        const isSDM = kl === 'SDM & Pihak Ketiga';
        const isSoftware = kl === 'Perangkat Lunak';

        // 1. Data Identitas Utama
        document.getElementById('detail_kode_aset').innerText = asset.kode_aset || '-';
        document.getElementById('label_detail_nama').innerText = isSDM ? 'Nama Personil / Vendor' : 'Nama Aset';
        document.getElementById('detail_nama_aset').innerText = asset.nama_aset || '-';
        document.getElementById('detail_klasifikasi_sub').innerText = `${kl} (${asset.sub_klasifikasi || '-'})`;

        // 2. Lifecycle & Countdown Banner
        const lifeBox = document.getElementById('modal_lifecycle_box');
        const lifeTitle = document.getElementById('lifecycle_title');
        const lifeDesc = document.getElementById('lifecycle_desc');
        const lifeBadge = document.getElementById('lifecycle_badge');

        if (kl === 'Data & Informasi' && asset.status_retensi_info) {
            const ret = asset.status_retensi_info;
            lifeBox.className = `p-3 rounded border text-xs flex items-center justify-between ${ret.badge_color}`;
            lifeTitle.innerText = "Masa Retensi Dokumen SPBE";
            lifeDesc.innerText = ret.siap_musnah 
                ? `Dokumen telah melampaui masa simpan wajib (${asset.retensi_aset}). Disarankan pemusnahan berkas.` 
                : `Masa simpan dokumen aktif (${asset.retensi_aset}).`;
            lifeBadge.innerText = ret.countdown;
            lifeBox.classList.remove('hidden');
        } else if (!isSDM && asset.rekomendasi_peremajaan) {
            const rec = asset.rekomendasi_peremajaan;
            lifeBox.className = `p-3 rounded border text-xs flex items-center justify-between ${rec.badge}`;
            lifeTitle.innerText = "Evaluasi Usia & Siklus Hidup Aset";
            lifeDesc.innerText = `${rec.pesan} (Umur saat ini: ${asset.umur_aset})`;
            lifeBadge.innerText = rec.status;
            lifeBox.classList.remove('hidden');
        } else {
            lifeBox.classList.add('hidden');
        }

        // 3. Pemilik & Lokasi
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

        // 4. Tahun & Umur
        const rowTahunKondisi = document.getElementById('row_detail_tahun_kondisi');
        const txtTahunKondisi = document.getElementById('detail_tahun_kondisi');
        if (isSDM) {
            rowTahunKondisi.classList.add('hidden');
        } else {
            rowTahunKondisi.classList.remove('hidden');
            let infoPakai = asset.tanggal_mulai_digunakan ? ` | Mulai Digunakan: ${asset.tanggal_mulai_digunakan}` : ' | Status: Masih Disimpan di Gudang';
            txtTahunKondisi.innerText = `${asset.tahun || '-'} (Umur: ${asset.umur_aset}${infoPakai}) / Status: ${asset.status_kondisi || '-'}`;
        }

        // 5. Render Spesifikasi Atribut Khusus
        const container = document.getElementById('detail_spesifikasi_container');
        const title = document.getElementById('detail_spesifik_title');
        container.innerHTML = '';

        if (kl.includes('Perangkat Lunak')) {
            title.innerText = 'Atribut Perangkat Lunak & Sistem Elektronik';
            let urlHtml = '-';
            if (asset.url_aplikasi && asset.url_aplikasi !== '-') {
                const cleanUrl = asset.url_aplikasi.trim();
                const validHref = cleanUrl.startsWith('http://') || cleanUrl.startsWith('https://') ? cleanUrl : `https://${cleanUrl}`;
                urlHtml = `<a href="${validHref}" target="_blank" rel="noopener noreferrer" class="text-[#20b2aa] font-semibold hover:underline inline-flex items-center gap-1">${cleanUrl} ↗</a>`;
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
        document.getElementById('assetDeleteForm').action = deleteUrl;
        document.getElementById('del_nama_asset').innerText = namaAset;
        document.getElementById('assetDeleteModal').classList.remove('hidden');
    }

    function closeAssetDeleteModal() { 
        document.getElementById('assetDeleteModal').classList.add('hidden'); 
    }

    function closeAssetFlash() {
        const flashBox = document.getElementById('asset-flash-box');
        if (flashBox) {
            flashBox.style.opacity = '0';
            setTimeout(() => { flashBox.remove(); }, 300);
        }
    }

    $(document).ready(function() {
        $('#categoryFilter').select2({
            width: '100%',
            placeholder: function(){
                return $(this).attr('placeholder') || "-- Semua Klasifikasi --";
            },
            allowClear: false
        }).on('change', function() {
            searchTable();
        });

        window.addEventListener('scroll', function() {
            if ($('.select2-container--open').length > 0) {
                $('#categoryFilter').select2('close');
            }
        }, { passive: true });

        const flashBox = document.getElementById('asset-flash-box');
        if (flashBox) setTimeout(() => { closeAssetFlash(); }, 4000);

        const errorFlash = document.getElementById('asset-error-flash');
        if (errorFlash) setTimeout(() => { errorFlash.remove(); }, 4000);

        // ⏱️ Mulai timer per detik
        updateLiveCounters();
        setInterval(updateLiveCounters, 1000);
    });

    window.onclick = function(e) {
        if (e.target == document.getElementById('assetDeleteModal')) closeAssetDeleteModal();
        if (e.target == document.getElementById('bulkDeleteModal')) closeBulkDeleteModal();
        if (e.target == document.getElementById('assetDetailModal')) closeAssetDetailModal();
        if (e.target == document.getElementById('approveModal')) closeApproveModal();
        if (e.target == document.getElementById('rejectModal')) closeRejectModal();
    }
    </script>
</x-app-layout>