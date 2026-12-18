<x-app-layout title="Manajemen Risiko TIK - SPBE">
    <style>
        /* Styling Khusus Fluent UI Windows 11 */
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

        /* Windows 11 Action Buttons Style */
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

        /* Table Header Teal Style (Konsisten SPBE) */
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

    <div class="max-w-7xl mx-auto space-y-4 px-2 sm:px-4">
        
        <!-- HEADER & BREADCRUMB -->
        <div>
            <h1 class="text-xl font-bold text-[#14b8a6] tracking-tight">
                Sistem Informasi Manajemen Risiko Keamanan Informasi
            </h1>
            <nav class="flex flex-wrap text-xs text-gray-500 gap-1.5 mt-2 bg-white px-3.5 py-2 rounded-[6px] border border-[#e5e5e5] shadow-2xs">
                <a href="{{ route('dashboard') }}" class="hover:text-[#005fb8] transition-colors font-medium">
                    PORTAL
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-500">Manajemen Risiko</span>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-semibold">Risk Register & Matrix</span>
            </nav>
        </div>

        <!-- FLASH MESSAGES -->
        @if(session('success'))
            <div id="risk-flash-box" class="p-3 bg-teal-50 border border-teal-300 text-teal-950 text-xs rounded-[4px] flex items-center justify-between font-medium transition-opacity duration-300">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="closeRiskFlash()" class="text-teal-700 hover:text-teal-950 font-bold px-2 py-0.5 text-xs transition active:scale-90 focus:outline-none cursor-pointer">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div id="risk-error-flash" class="p-3 bg-red-50 border border-red-300 text-red-950 text-xs rounded-[4px] font-medium">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- STATISTIK RINGKASAN (WIN11 CARDS) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            <div class="win11-card p-4 transition-all duration-200 hover:border-[#005fb8]">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Analisis Risiko</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalRisiko ?? 0 }}</p>
            </div>

            <div class="win11-card p-4 transition-all duration-200 hover:border-[#005fb8]">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Risiko Tinggi / Sangat Tinggi</p>
                <p class="text-2xl font-bold text-rose-600 mt-1">{{ $totalHigh ?? 0 }}</p>
            </div>

            <div class="win11-card p-4 sm:col-span-2 lg:col-span-1 transition-all duration-200 hover:border-[#005fb8]">
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Risiko Termitigasi (Acceptable)</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $totalMitigated ?? 0 }}</p>
            </div>
        </div>

        <!-- LOG AKTIVITAS TERBARU -->
        <div class="win11-card p-4 space-y-3">
            <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider">
                    Aktivitas Terbaru Manajemen Risiko
                </h3>
                <a href="{{ route('risks.logs') }}" class="text-[11px] font-bold text-[#005fb8] hover:underline transition-all">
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
                            @elseif($act->aksi === 'diarsipkan')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-800 rounded-[3px]">diarsipkan</span>
                            @elseif($act->aksi === 'dipulihkan')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-purple-100 text-purple-800 rounded-[3px]">dipulihkan</span>
                            @elseif($act->aksi === 'dimusnahkan')
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-red-100 text-red-800 rounded-[3px]">dimusnahkan</span>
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
                    <p class="text-xs text-gray-400 italic py-1">Belum ada riwayat aktivitas risiko.</p>
                @endforelse
            </div>
        </div>

        <!-- MAIN DATA TABLE CONTAINER -->
        <div class="win11-card p-5 space-y-4">
            
            <!-- WIN 11 TOOLBAR WITH WIN11 BUTTONS -->
            <div class="win11-toolbar flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                <h2 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#005fb8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    {{ isset($showArchived) && $showArchived ? 'Daftar Arsip Analisis Risiko TIK' : 'Daftar Identifikasi & Analisis Risiko' }}
                </h2>

                <div class="flex flex-wrap items-center gap-2 w-full md:w-auto justify-end">
                    @if(!isset($showArchived) || !$showArchived)
                        <button id="btnBulkDelete" type="button" onclick="openBulkDeleteModal()" class="hidden bg-red-600 hover:bg-red-700 text-white font-medium py-1 px-3 rounded-[4px] text-xs items-center transition cursor-pointer">
                            Hapus Terpilih (<span id="selectedCount">0</span>)
                        </button>

                        <!-- BUTTONS WIN11 STYLE -->
                        <a href="{{ Route::has('risks.export-excel') ? route('risks.export-excel', ['kategori' => request('kategori')]) : '#' }}" 
                           class="btn-win11-outline cursor-pointer" title="Export Excel">
                            📊 Export Excel
                        </a>

                        <!-- BUTTON EXPORT PDF DENGAN POPUP PREVIEW -->
                        <button type="button" 
                                onclick="openPdfPreviewModal('{{ route('risks.export-pdf', ['kategori' => request('kategori')]) }}')" 
                                class="btn-win11-outline cursor-pointer" 
                                title="Pratinjau / Cetak PDF">
                            📄 Export PDF
                        </button>

                        <a href="{{ route('risks.create') }}" class="btn-win11-primary cursor-pointer" title="Tambah Data Risiko Baru">
                            + Tambah Data
                        </a>
                    @endif
                </div>
            </div>

            @if(isset($showArchived) && $showArchived)
                <div class="p-3 bg-amber-50 border border-amber-300 text-amber-900 text-xs rounded-[4px]">
                    <strong>Mode Arsip Aktif:</strong> Menampilkan daftar analisis risiko yang telah diarsipkan/dihapus sementara. Anda dapat memulihkan kembali analisis ini atau memusnahkannya secara permanen.
                </div>
            @endif

            @if(auth()->user()->role !== 'admin' && isset($rejectedCount) && $rejectedCount > 0)
                <div class="p-3 bg-rose-50 border border-rose-200 text-rose-900 text-xs rounded-[4px] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 bg-rose-600 text-white font-bold rounded-full flex items-center justify-center text-[10px]">
                            {{ $rejectedCount }}
                        </span>
                        <span>
                            <strong>Pemberitahuan:</strong> Anda memiliki <strong>{{ $rejectedCount }} usulan analisis risiko</strong> yang ditolak oleh Admin. Silakan periksa tabel dan klik tombol <strong>Edit</strong> untuk memperbaiki data.
                        </span>
                    </div>
                </div>
            @endif

            @if(auth()->user()->role !== 'admin' && isset($approvedCount) && $approvedCount > 0)
                <div class="p-3 bg-teal-50 border border-teal-200 text-teal-900 text-xs rounded-[4px] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 bg-teal-600 text-white font-bold rounded-full flex items-center justify-center text-[10px]">✓</div>
                        <span>
                            Anda memiliki {{ $approvedCount }} usulan analisis risiko</strong> yang baru saja disetujui Admin dalam 24 jam terakhir.
                        </span>
                    </div>
                </div>
            @endif

            <!-- ANTREAN VALIDASI ADMIN -->
            @if(auth()->user()->role === 'admin' && (!isset($showArchived) || !$showArchived))
                @php
                    $pendingRisks = $risks->where('status_approval', 'Menunggu');
                @endphp

                @if($pendingRisks->count() > 0)
                    <div class="win11-card p-4 space-y-3 mb-4">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-800 font-bold text-xs">Antrean Usulan Analisis Risiko Baru (Perlu Validasi Admin)</span>
                            <span class="bg-rose-100 text-rose-800 font-bold px-2 py-0.5 rounded-[3px] text-[10px]">
                                {{ $pendingRisks->count() }} Usulan Menunggu
                            </span>
                        </div>

                        <div class="overflow-x-auto rounded-[6px] border border-gray-200 bg-white shadow-xs">
                            <table class="min-w-full text-left text-xs divide-y divide-gray-200 win11-table">
                                <thead>
                                    <tr>
                                        <th class="p-2.5 w-28 border-r border-teal-600">Kode Risiko</th>
                                        <th class="p-2.5 border-r border-teal-600">Aset Terkait</th>
                                        <th class="p-2.5 border-r border-teal-600">Ancaman / Kejadian</th>
                                        <th class="p-2.5 w-36 border-r border-teal-600">Pengusul / OPD</th>
                                        <th class="p-2.5 text-center w-36">Aksi Validasi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-gray-800">
                                    @foreach($pendingRisks as $pRsk)
                                        <tr>
                                            <td class="p-2.5 font-mono font-bold text-[#005fb8] border-r border-gray-200">{{ $pRsk->kode_risiko }}</td>
                                            <td class="p-2.5 font-semibold text-gray-900 border-r border-gray-200">{{ $pRsk->asset ? $pRsk->asset->nama_aset : '-' }}</td>
                                            <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $pRsk->ancaman }}</td>
                                            <td class="p-2.5 text-gray-700 border-r border-gray-200">{{ $pRsk->user->name ?? 'Unit Kerja' }}</td>
                                            <td class="p-2.5 text-center whitespace-nowrap">
                                                <div class="inline-flex gap-1 items-center">
                                                    <button type="button" onclick="openRiskDetailModal({{ json_encode($pRsk) }}, '{{ addslashes($pRsk->asset ? $pRsk->asset->nama_aset : '-') }}')" class="btn-win11-action cursor-pointer text-[10px] py-0.5 px-2">
                                                        Detail
                                                    </button>
                                                    <button type="button" onclick="openRiskApproveModal('{{ route('risks.approve', $pRsk->id) }}', '{{ $pRsk->kode_risiko }}', '{{ addslashes($pRsk->ancaman) }}')" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-2 py-0.5 rounded-[3px] text-[10px] cursor-pointer">
                                                        ✓ ACC
                                                    </button>
                                                    <button type="button" onclick="openRiskRejectModal('{{ route('risks.approve', $pRsk->id) }}', '{{ $pRsk->kode_risiko }}', '{{ addslashes($pRsk->ancaman) }}')" class="bg-rose-600 hover:bg-rose-700 text-white font-medium px-1.5 py-0.5 rounded-[3px] text-[10px] cursor-pointer">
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
                        <label class="block text-xs text-gray-700 font-medium mb-1">Kategori Keamanan Informasi</label>
                        <select id="kategoriFilter" class="searchable-select w-full text-xs">
                            <option value="">-- Semua Kategori Keamanan --</option>
                            @foreach([
                                "Penyalahgunaan Kontrol Akses", "Pencurian Data Pribadi", "Insiden Web Defacement", 
                                "Keamanan Cloud Service", "Keamanan Infrastruktur", "Ketidaksesuaian Pengelolaan Aplikasi", 
                                "Kesalahan Pengelolaan Data dan Informasi Terbatas", "Kesalahan Pengelolaan SDM", 
                                "Kesalahan Pengelolaan Aset", "Kesalahan Pengelolaan oleh Pihak Ketiga", 
                                "Terganggunya Keberlangsungan Layanan", "Insiden Serangan Malware"
                            ] as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 items-center w-full pt-1">
                    <div class="flex-1 min-w-[200px] flex items-center">
                        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search Risk Register (Ketik kata kunci)..." class="win11-input w-full px-3 py-1.5 rounded-l-[4px]">
                        <button type="button" onclick="searchTable()" title="Cari Data Analisis Risiko" class="btn-win11-action rounded-l-none border-l-0 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                        <button type="button" onclick="resetSearch()" title="Segarkan Pencarian" class="btn-win11-action rounded-l-none border-l-0 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>

                    <div class="flex items-center pl-1 sm:pl-2">
                        <label class="flex items-center gap-1.5 text-xs text-gray-600 cursor-pointer select-none">
                            <input type="checkbox" onchange="window.location.href = '{{ route('risks.index') }}' + (this.checked ? '?archived=1' : '')" {{ ($showArchived ?? false) ? 'checked' : '' }} class="rounded-[3px] border-gray-300 text-[#005fb8] focus:ring-[#005fb8]">
                            <span>Tampilkan Arsip</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- TABEL UTAMA MANAJEMEN RISIKO (WIN11 LIST VIEW WITH TEAL HEADER) -->
            <div class="overflow-x-auto rounded-[6px] border border-[#e5e5e5] w-full shadow-xs">
                <table class="min-w-full text-left text-xs border-collapse divide-y divide-gray-200 win11-table">
                    <thead>
                        <tr>
                            <th class="p-2.5 text-center w-8 border-r border-teal-600" rowspan="2">
                                <input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)" title="Pilih Semua Data" class="rounded-[3px] border-gray-300 text-[#005fb8] focus:ring-[#005fb8] cursor-pointer">
                            </th>
                            <th class="p-2.5 w-10 text-center border-r border-teal-600" rowspan="2">No.</th>
                            <th class="p-2.5 w-24 text-center border-r border-teal-600" rowspan="2">Kode Risiko</th>
                            <th class="p-2.5 w-16 text-center border-r border-teal-600" rowspan="2">Jenis</th>
                            <th class="p-2.5 w-40 border-r border-teal-600" rowspan="2">Aset Terkait</th>
                            <th class="p-2 text-center border-b border-r border-teal-600" colspan="3">Identifikasi Keamanan Informasi</th>
                            <th class="p-2 text-center border-b border-r border-teal-600" colspan="4">Evaluasi Inherent Risk</th> 
                            <th class="p-2.5 w-24 text-center border-r border-teal-600" rowspan="2">Status Residual</th>
                            <th class="p-2.5 w-28 text-center border-r border-teal-600" rowspan="2">Status Validasi</th>
                            <th class="p-2.5 text-center w-40" rowspan="2">Aksi</th> 
                        </tr>
                        <tr>
                            <th class="p-2 border-r border-teal-600 min-w-[140px]">Ancaman / Kejadian</th>
                            <th class="p-2 border-r border-teal-600 min-w-[140px]">Kerentanan / Penyebab</th>
                            <th class="p-2 border-r border-teal-600 min-w-[120px]">Kategori Risiko</th>
                            <th class="p-2 text-center border-r border-teal-600 w-8">D</th>
                            <th class="p-2 text-center border-r border-teal-600 w-8">K</th>
                            <th class="p-2 text-center border-r border-teal-600 w-10">Skor</th>
                            <th class="p-2 text-center border-r border-teal-600 min-w-[90px]">Tingkat Risiko</th>
                        </tr>
                    </thead>
                    <tbody id="assetTableBody" class="divide-y divide-gray-200 bg-white text-gray-800">
                        @forelse($risks as $index => $item)
                            <tr class="asset-row transition-colors">
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    <input type="checkbox" name="ids[]" value="{{ $item->id }}" onclick="updateBulkDeleteButton()" class="risk-checkbox rounded-[3px] border-gray-300 text-[#005fb8] focus:ring-[#005fb8] cursor-pointer">
                                </td>
                                
                                <td class="p-2.5 text-center text-gray-600 border-r border-gray-200">
                                    {{ method_exists($risks, 'firstItem') ? ($risks->firstItem() + $index) : ($loop->iteration) }}
                                </td>

                                <td class="p-2.5 font-mono text-center border-r border-gray-200">
                                    <button type="button" onclick="openRiskDetailModal({{ json_encode($item) }}, '{{ addslashes($item->asset ? $item->asset->nama_aset : ($item->nama_aset ?? '-')) }}')" class="hover:underline cursor-pointer font-bold text-[#005fb8]">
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
                                <td class="p-2.5 text-center border-r border-gray-200 font-medium">
                                    @php
                                        $lvl = $item->level_risiko ?? '-';
                                        $badgeColor = 'bg-gray-100 text-gray-800';
                                        if($lvl === 'Sangat Tinggi') $badgeColor = 'bg-red-100 text-red-800 border border-red-200';
                                        elseif($lvl === 'Tinggi') $badgeColor = 'bg-orange-100 text-orange-800 border border-orange-200';
                                        elseif($lvl === 'Sedang') $badgeColor = 'bg-yellow-100 text-yellow-800 border border-yellow-200';
                                        elseif($lvl === 'Rendah') $badgeColor = 'bg-emerald-100 text-emerald-800 border border-emerald-200';
                                        elseif($lvl === 'Sangat Rendah') $badgeColor = 'bg-sky-100 text-sky-800 border border-sky-200';
                                    @endphp
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-bold rounded-[3px] {{ $badgeColor }}">
                                        {{ $lvl }}
                                    </span>
                                </td>

                                <!-- Status Residual -->
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    @if($item->status_residual === 'Acceptable')
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold text-emerald-800 bg-emerald-100 rounded-[3px]">
                                            Acceptable
                                        </span>
                                    @elseif($item->status_residual === 'Not Acceptable')
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold text-rose-800 bg-rose-100 rounded-[3px]">
                                            Not Acceptable
                                        </span>
                                    @else
                                        <span class="text-gray-400 font-mono">-</span>
                                    @endif
                                </td>

                                <!-- Status Validasi -->
                                <td class="p-2.5 text-center border-r border-gray-200">
                                    @if(($item->status_approval ?? 'Disetujui') === 'Disetujui')
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-teal-100 text-teal-800 rounded-[3px]">Disetujui</span>
                                    @elseif(($item->status_approval ?? '') === 'Ditolak')
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="px-2 py-0.5 text-[10px] font-bold bg-rose-100 text-rose-800 rounded-[3px]">Ditolak</span>
                                            @if(!empty($item->alasan_penolakan))
                                                <div class="text-[9px] text-rose-700 bg-rose-50 p-1 rounded-[3px] border border-rose-200 text-left max-w-[140px] leading-tight font-mono">
                                                    <strong>Catatan:</strong> {{ $item->alasan_penolakan }}
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold bg-amber-100 text-amber-800 rounded-[3px]">Menunggu</span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="p-2.5 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" onclick="openRiskDetailModal({{ json_encode($item) }}, '{{ addslashes($item->asset ? $item->asset->nama_aset : ($item->nama_aset ?? '-')) }}')" title="Rencana Penanganan" class="btn-win11-action cursor-pointer text-[10px] py-0.5 px-2">
                                            Detail
                                        </button>

                                        @if(isset($showArchived) && $showArchived)
                                            @if(auth()->user()->role === 'admin')
                                                <form action="{{ route('risks.restore', $item->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-medium px-2 py-0.5 rounded-[3px] text-[10px] transition cursor-pointer" title="Pulihkan Analisis Risiko">
                                                        Pulihkan
                                                    </button>
                                                </form>

                                                <button type="button" onclick="openRiskForceDestroyModal('{{ route('risks.force-destroy', $item->id) }}', '{{ $item->kode_risiko }}', '{{ addslashes($item->ancaman) }}')" class="bg-red-700 hover:bg-red-800 text-white font-medium px-2 py-0.5 rounded-[3px] text-[10px] transition cursor-pointer" title="Musnahkan Risiko Permanen">
                                                    Musnahkan
                                                </button>
                                            @endif
                                        @else
                                            @if(auth()->user()->role === 'admin' || $item->user_id === auth()->id() || $item->status_approval === 'Ditolak')
                                                <button type="button" onclick="openQuickEditModal({{ json_encode($item) }})" title="Edit Status Residual" class="bg-teal-700 hover:bg-teal-800 text-white font-medium px-2 py-0.5 rounded-[3px] text-[10px] transition cursor-pointer">
                                                    Status
                                                </button>
                                                <a href="{{ route('risks.edit', $item->id) }}" title="Ubah Analisis Risiko" class="bg-[#ffc107] hover:bg-[#e0a800] text-slate-900 font-medium px-2 py-0.5 rounded-[3px] text-[10px] transition cursor-pointer">
                                                    Edit
                                                </a>
                                                <button type="button" onclick="openRiskDeleteModal('{{ route('risks.destroy', $item->id) }}', '{{ $item->kode_risiko }}', '{{ addslashes($item->ancaman) }}')" title="Hapus Analisis Risiko" class="bg-red-600 hover:bg-red-700 text-white font-medium px-2 py-0.5 rounded-[3px] text-[10px] transition cursor-pointer">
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
                                <td colspan="15" class="p-6 text-center text-gray-500 italic">
                                    {{ isset($showArchived) && $showArchived ? 'Tidak ada data analisis risiko di dalam arsip.' : 'Belum ada data analisis risiko.' }}
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noDataSearchRow" class="hidden">
                            <td colspan="15" class="py-8 text-center text-gray-500 italic">
                                Data tidak ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- PAGINASI DATA -->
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

    <!-- MODAL POPUP PREVIEW PDF (WIN11 STYLE) -->
    <div id="pdfPreviewModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 backdrop-blur-xs p-3 sm:p-5 transition-opacity duration-200">
        <div class="w-full max-w-5xl h-[88vh] bg-white border border-gray-200 rounded-[8px] shadow-2xl flex flex-col overflow-hidden animate-fade-in">
            <!-- Header Modal -->
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center shrink-0">
                <span class="text-sm flex items-center gap-2">
                    📄 Pratinjau Dokumen Risk Register (PDF)
                </span>
                <div class="flex items-center gap-2">
                    <a id="btnDownloadPdfModal" href="#" target="_blank" class="btn-win11-primary py-1 px-3 text-xs cursor-pointer" title="Buka / Unduh File PDF">
                        ⬇️ Unduh PDF
                    </a>
                    <button type="button" onclick="closePdfPreviewModal()" class="text-gray-400 hover:text-gray-600 font-bold text-base focus:outline-none cursor-pointer leading-none">&times;</button>
                </div>
            </div>
            
            <!-- Body Modal (Iframe PDF Viewer) -->
            <div class="flex-1 bg-gray-100 relative overflow-hidden">
                <div id="pdfLoadingSpinner" class="absolute inset-0 flex items-center justify-center bg-white/80 z-10">
                    <div class="flex items-center gap-2 text-xs font-semibold text-gray-600">
                        <svg class="animate-spin h-5 w-5 text-[#005fb8]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memuat Pratinjau PDF...
                    </div>
                </div>
                <iframe id="pdfFrame" class="w-full h-full border-none" src="" onload="hidePdfSpinner()"></iframe>
            </div>

            <!-- Footer Modal -->
            <div class="px-5 py-2.5 bg-[#f9f9f9] border-t border-gray-200 flex justify-between items-center text-xs text-gray-500 shrink-0">
                <button type="button" onclick="closePdfPreviewModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL ACC RISIKO (ADMIN) -->
    <div id="riskApproveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-emerald-600 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Konfirmasi Validasi Risiko (ACC)</span>
                <button type="button" onclick="closeRiskApproveModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <div class="p-5 text-gray-700 text-xs leading-relaxed space-y-3">
                <p>Apakah Anda yakin ingin menyetujui usulan analisis risiko berikut?</p>
                <div class="p-2.5 bg-emerald-50 border border-emerald-200 rounded-[4px] font-bold text-emerald-900" id="acc_risk_nama">-</div>
            </div>
            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                <form id="riskApproveForm" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="action" value="setujui">
                    <button type="submit" class="btn-win11-primary py-1 px-4 text-xs cursor-pointer">Ya, Disetujui</button>
                </form>
                <button type="button" onclick="closeRiskApproveModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
            </div>
        </div>
    </div>

    <!-- MODAL TOLAK RISIKO (ADMIN) -->
    <div id="riskRejectModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-rose-600 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Konfirmasi Penolakan Usulan Risiko</span>
                <button type="button" onclick="closeRiskRejectModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <form id="riskRejectForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="tolak">
                <div class="p-5 text-gray-700 text-xs leading-relaxed space-y-3">
                    <p>Apakah Anda yakin ingin menolak usulan analisis risiko berikut?</p>
                    <div class="p-2.5 bg-rose-50 border border-rose-200 rounded-[4px] font-bold text-rose-900" id="rej_risk_nama">-</div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Catatan / Alasan Penolakan <span class="text-rose-600">*</span></label>
                        <textarea name="alasan_penolakan" rows="3" required placeholder="Contoh: Evaluasi skor dampak/kemungkinan tidak sesuai atau mitigasi kurang memadai..." class="win11-input w-full p-2"></textarea>
                    </div>
                </div>
                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer">Kirim Penolakan</button>
                    <button type="button" onclick="closeRiskRejectModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL PEMUSNAHAN PERMANEN RISIKO -->
    <div id="riskForceDestroyModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-red-800 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Pemusnahan Risiko Permanen</span>
                <button type="button" onclick="closeRiskForceDestroyModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <div class="p-5 text-gray-700 text-xs leading-relaxed space-y-3">
                <p class="font-bold text-red-700">Peringatan: Tindakan ini tidak dapat dibatalkan!</p>
                <p>Data analisis risiko berikut akan <strong>dihapus total</strong> dari database:</p>
                <div class="p-2.5 bg-red-50 border border-red-300 rounded-[4px] font-bold text-red-900" id="destroy_risk_label">-</div>
            </div>
            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                <form id="riskForceDestroyForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-800 hover:bg-red-900 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer">Musnahkan Permanen</button>
                </form>
                <button type="button" onclick="closeRiskForceDestroyModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL RINCIAN RISIKO -->
    <div id="riskDetailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-xl bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center">
                <span class="tracking-wide text-sm">Rincian Rencana Penanganan Risiko</span>
                <button type="button" onclick="closeRiskDetailModal()" class="text-gray-400 hover:text-gray-600 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <div class="p-5 text-xs text-gray-700 space-y-4 max-h-[75vh] overflow-y-auto">
                <div class="border border-gray-200 rounded-[6px] p-3.5 bg-gray-50/50 space-y-2.5">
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

                <div class="border border-gray-200 rounded-[6px] p-3.5 bg-white space-y-2.5">
                    <div class="border-b border-gray-200 pb-1.5 mb-2">
                        <h4 class="text-[11px] font-bold uppercase tracking-wider text-[#005fb8]">Rencana Tindakan Mitigasi</h4>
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

            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end">
                <button type="button" onclick="closeRiskDetailModal()" class="btn-win11-primary py-1 px-5 text-xs cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL QUICK EDIT STATUS RESIDUAL -->
    <div id="quickEditModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center">
                <span class="text-sm">Perbarui Kelayakan Risiko (Residual)</span>
                <button type="button" onclick="closeQuickEditModal()" class="text-gray-400 hover:text-gray-600 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <form id="quickEditForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="p-5 text-xs space-y-3 text-gray-700">
                    <div class="bg-gray-50 p-2.5 rounded border border-gray-200 text-xs space-y-1">
                        <p class="font-bold text-gray-800" id="qe_kode_ancaman"></p>
                        <p class="text-gray-500" id="qe_aset_terkait"></p>
                    </div>
                    <div>
                        <label for="qe_status_residual" class="block text-gray-700 font-semibold mb-1 text-xs">Status Kelayakan Risiko (Residual Risk):</label>
                        <select name="status_residual" id="qe_status_residual" class="win11-input w-full p-2">
                            <option value="Acceptable">Acceptable (Dapat Diterima oleh Instansi)</option>
                            <option value="Not Acceptable">Not Acceptable (Perlu Penanganan Tambahan Segera)</option>
                            <option value="N/A">N/A (Belum Dinilai)</option>
                        </select>
                    </div>
                </div>
                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="btn-win11-primary py-1 px-4 text-xs cursor-pointer">Simpan Cepat</button>
                    <button type="button" onclick="closeQuickEditModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL HAPUS TUNGGAL (SOFT DELETE) -->
    <div id="riskDeleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-red-600 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Konfirmasi Hapus Analisis Risiko</span>
                <button type="button" onclick="closeRiskDeleteModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <form id="riskDeleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="p-5 text-xs text-gray-700 space-y-3">
                    <p>Apakah Anda yakin ingin memindahkan data analisis risiko berikut ke dalam <strong>Arsip</strong>?</p>
                    <div class="p-2.5 bg-red-50 border border-red-200 rounded-[4px] font-bold text-red-900" id="del_kode_risk">-</div>
                    <p class="text-gray-500">Data dapat dipulihkan kembali melalui menu Arsip.</p>
                </div>
                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer">Hapus ke Arsip</button>
                    <button type="button" onclick="closeRiskDeleteModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL HAPUS MASSAL -->
    <div id="bulkDeleteModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 transition-opacity duration-200">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-red-600 text-white px-5 py-3 font-bold text-xs flex justify-between items-center">
                <span class="text-sm">Konfirmasi Hapus Massal</span>
                <button type="button" onclick="closeBulkDeleteModal()" class="text-white hover:text-gray-200 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <form id="bulkDeleteForm" method="POST" action="{{ route('risks.bulk-delete') }}">
                @csrf
                @method('DELETE')
                <input type="hidden" name="selected_ids" id="bulk_selected_ids">
                <div class="p-5 text-xs text-gray-700 space-y-3">
                    <p>Apakah Anda yakin ingin mengarsipkan <strong id="modalSelectedCount">0</strong> data analisis risiko yang dipilih?</p>
                </div>
                <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold text-xs py-1 px-4 rounded-[4px] cursor-pointer">Hapus Terpilih</button>
                    <button type="button" onclick="closeBulkDeleteModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
    /* LOGIK POPUP PREVIEW PDF */
    function openPdfPreviewModal(pdfUrl) {
        const modal = document.getElementById('pdfPreviewModal');
        const frame = document.getElementById('pdfFrame');
        const downloadBtn = document.getElementById('btnDownloadPdfModal');
        const spinner = document.getElementById('pdfLoadingSpinner');

        if (modal && frame) {
            spinner.classList.remove('hidden');
            frame.src = pdfUrl;
            downloadBtn.href = pdfUrl;
            modal.classList.remove('hidden');
        }
    }

    function closePdfPreviewModal() {
        const modal = document.getElementById('pdfPreviewModal');
        const frame = document.getElementById('pdfFrame');
        if (modal) {
            modal.classList.add('hidden');
            if (frame) frame.src = '';
        }
    }

    function hidePdfSpinner() {
        const spinner = document.getElementById('pdfLoadingSpinner');
        if (spinner) spinner.classList.add('hidden');
    }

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

    function openRiskForceDestroyModal(actionUrl, kode, ancaman) {
        document.getElementById('riskForceDestroyForm').action = actionUrl;
        document.getElementById('destroy_risk_label').innerText = `${kode} - ${ancaman}`;
        document.getElementById('riskForceDestroyModal').classList.remove('hidden');
    }
    function closeRiskForceDestroyModal() { document.getElementById('riskForceDestroyModal').classList.add('hidden'); }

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

    $(document).ready(function() {$('#kategoriFilter').select2({
            width: '100%',
            placeholder: function(){
                return $(this).attr('placeholder') || "-- Semua Kategori Keamanan --";
            },
            allowClear: false
        }).on('change', function() {
            searchTable();
        });

        window.addEventListener('scroll', function() {
            if ($('.select2-container--open').length > 0) {$('#kategoriFilter').select2('close');
            }
        }, { passive: true });

        const flashBox = document.getElementById('risk-flash-box');
        if (flashBox) setTimeout(() => { closeRiskFlash(); }, 4000);

        const errorFlash = document.getElementById('risk-error-flash');
        if (errorFlash) setTimeout(() => { errorFlash.remove(); }, 4000);
    });

    window.onclick = function(e) {
        if (e.target == document.getElementById('pdfPreviewModal')) closePdfPreviewModal();
        if (e.target == document.getElementById('riskDeleteModal')) closeRiskDeleteModal();
        if (e.target == document.getElementById('quickEditModal')) closeQuickEditModal();
        if (e.target == document.getElementById('bulkDeleteModal')) closeBulkDeleteModal();
        if (e.target == document.getElementById('riskDetailModal')) closeRiskDetailModal();
        if (e.target == document.getElementById('riskApproveModal')) closeRiskApproveModal();
        if (e.target == document.getElementById('riskRejectModal')) closeRiskRejectModal();
        if (e.target == document.getElementById('riskForceDestroyModal')) closeRiskForceDestroyModal();
    }
    </script>
</x-app-layout>