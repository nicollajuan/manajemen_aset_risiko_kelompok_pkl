<x-app-layout>
    <style>
        /* CSS Overrides untuk Gaya Windows 11 Fluent Design */
        .win11-field {
            border: 1px solid #8a8a8a !important;
            border-bottom: 1px solid #646464 !important;
            border-radius: 4px !important;
            background-color: #ffffff !important;
            color: #1a1a1a !important;
            font-size: 0.875rem !important;
            transition: all 0.15s ease-in-out !important;
            box-shadow: inset 0 -1px 0 rgba(0, 0, 0, 0.05) !important;
        }

        .win11-field:hover {
            background-color: #fcfcfc !important;
            border-color: #005fb8 !important;
        }

        .win11-field:focus, .win11-field:focus-within {
            border: 2px solid #005fb8 !important;
            outline: none !important;
            padding-left: calc(0.75rem - 1px) !important;
        }

        /* Select2 Styling ala Windows 11 Dropdown */
        .select2-container--default .select2-selection--single {
            height: 36px !important;
            border: 1px solid #8a8a8a !important;
            border-radius: 4px !important;
            background: #ffffff !important;
            display: flex !important;
            align-items: center !important;
            box-shadow: none !important;
            transition: all 0.15s ease-in-out !important;
        }

        .select2-container--default:hover .select2-selection--single {
            border-color: #005fb8 !important;
        }

        .select2-container--default.select2-container--open .select2-selection--single {
            border: 2px solid #005fb8 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 34px !important;
            color: #1a1a1a !important;
            padding-left: 10px !important;
            font-size: 0.875rem !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #555 transparent transparent transparent !important;
        }

        .select2-dropdown {
            border: 1px solid #d1d1d1 !important;
            border-radius: 6px !important;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12) !important;
            font-size: 0.875rem !important;
            z-index: 9999 !important;
            padding: 4px !important;
        }

        .select2-results__option {
            border-radius: 3px !important;
            padding: 6px 10px !important;
            margin-bottom: 2px !important;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #005fb8 !important;
            color: #ffffff !important;
        }

        /* Button Styling Win 11 */
        .btn-win11-primary {
            background-color: #ffffff !important;
            border: 1px solid #005fb8 !important;
            color: #005fb8 !important;
            border-radius: 4px !important;
            font-weight: 600 !important;
            transition: all 0.15s ease !important;
        }

        .btn-win11-primary:hover {
            background-color: #005fb8 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
        }

        .btn-win11-secondary {
            background-color: #ffffff !important;
            border: 1px solid #8a8a8a !important;
            color: #1a1a1a !important;
            border-radius: 4px !important;
            font-weight: 500 !important;
            transition: all 0.15s ease !important;
        }

        .btn-win11-secondary:hover {
            background-color: #f5f5f5 !important;
            border-color: #646464 !important;
        }
    </style>

    <div class="max-w-4xl mx-auto space-y-6 px-4 py-4 sm:px-6">
        
        <!-- HEADER & BREADCRUMB -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#159a48] tracking-tight">Manajemen Aset TIK</h1>
                <nav class="flex text-sm text-gray-500 gap-2 mt-1 items-center">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#005fb8] flex items-center gap-1 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l1.293 1.293a1 1 0 001.414-1.414l-7-7z"/></svg> 
                        Portal
                    </a>
                    <span>/</span>
                    <a href="{{ route('assets.index') }}" class="hover:text-[#005fb8] transition">Inventaris</a>
                    <span>/</span>
                    <span class="text-gray-400 font-medium">Tambah Data</span>
                </nav>
            </div>
            <button type="button" onclick="checkBack()" class="btn-win11-secondary py-1.5 px-4 text-sm inline-flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </button>
        </div>

        <!-- MAIN FORM CARD -->
        <div class="bg-white border border-[#e5e5e5] rounded-[8px] shadow-sm overflow-hidden border-t-4 border-t-[#20b2aa]">
            
            <div class="px-6 py-4 border-b border-gray-100 bg-[#fbfbfb] flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-bold text-gray-800">Form Registrasi Aset TIK Baru</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Lengkapi formulir di bawah ini secara vertikal dengan gaya antarmuka Windows 11.</p>
                </div>
            </div>

            <div class="p-6">
                <div id="draftNotice" class="hidden mb-5 p-3.5 bg-sky-50 border border-sky-200 text-sky-800 text-sm rounded-[4px] flex items-center justify-between shadow-sm">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Draf isian form sebelumnya telah dipulihkan secara otomatis.
                    </span>
                    <button type="button" onclick="clearDraftData()" class="text-sm font-bold text-sky-700 hover:text-sky-900 underline cursor-pointer">Bersihkan Draf</button>
                </div>

                @if ($errors->any())
                    <div class="mb-5 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-[4px] shadow-sm">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan dalam pengisian form:</h3>
                                <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form id="createAssetForm" action="{{ route('assets.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- SECTION 1: INFORMASI UMUM -->
                    <div class="space-y-4">
                        <h3 class="text-base font-semibold text-gray-900 border-b border-gray-200 pb-2 flex items-center gap-2">
                            <span class="bg-[#20b2aa] text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs">1</span>
                            Informasi Umum Aset
                        </h3>

                        <div class="space-y-4">
                            <div>
                                <label for="klasifikasi" class="block text-sm font-bold text-gray-700 mb-1">Klasifikasi Aset <span class="text-red-500">*</span></label>
                                <select name="klasifikasi" id="klasifikasi" onchange="pilihFormSpesifikasi(); toggleLokasiAset(); triggerDebouncedAutoSave();" required class="searchable-select w-full">
                                    <option value="">-- Pilih Klasifikasi Aset --</option>
                                    <option value="Perangkat Keras">Perangkat Keras (Hardware)</option>
                                    <option value="Perangkat Lunak">Perangkat Lunak (Software)</option>
                                    <option value="Data & Informasi">Data & Informasi</option>
                                    <option value="Sarana Pendukung">Sarana Pendukung</option>
                                    <option value="SDM & Pihak Ketiga">SDM & Pihak Ketiga</option>
                                </select>
                            </div>

                            <div>
                                <label for="kode_aset" class="block text-sm font-bold text-gray-700 mb-1">Kode Aset (Otomatis Sistem)</label>
                                <input type="text" name="kode_aset" id="kode_aset" placeholder="Pilih klasifikasi terlebih dahulu..." required readonly class="win11-field w-full bg-gray-100 text-gray-600 font-mono font-bold cursor-not-allowed sm:text-sm py-1.5 px-3">
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <label for="sub_klasifikasi" class="block text-sm font-bold text-gray-700">Sub-Klasifikasi <span class="text-red-500">*</span></label>
                                    <span class="text-xs text-[#005fb8] italic">Bisa pilih/ketik kustom</span>
                                </div>
                                <select name="sub_klasifikasi" id="sub_klasifikasi" required class="w-full">
                                    <option value="">-- Pilih Sub-Klasifikasi --</option>
                                </select>
                            </div>

                            <div>
                                <label for="nama_aset" id="label_nama_aset" class="block text-sm font-bold text-gray-700 mb-1">Nama Aset / Personil <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_aset" id="nama_aset" placeholder="Masukkan nama identitas aset..." required class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>

                            <div id="wrapper_pemilik_aset">
                                <label for="pemilik_aset" class="block text-sm font-bold text-gray-700 mb-1">Pemilik Aset (Unit Kerja) <span class="text-red-500">*</span></label>
                                <input type="text" name="pemilik_aset" id="pemilik_aset" value="{{ old('pemilik_aset', auth()->user()->role === 'admin' ? 'Dinas Komunikasi dan Informatika' : auth()->user()->name) }}" placeholder="Contoh: Diskominfo" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>

                            <div id="container_lokasi_aset">
                                <label for="lokasi_aset" class="block text-sm font-bold text-gray-700 mb-1">Lokasi Keberadaan <span class="text-red-500">*</span></label>
                                <input type="text" name="lokasi_aset" id="lokasi_aset" value="{{ old('lokasi_aset') }}" placeholder="Contoh: Ruang Data Center Lt. 2" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: SIKLUS HIDUP & KONDISI -->
                    <div id="row_lifecycle_info" class="space-y-4 pt-2">
                        <h3 class="text-base font-semibold text-gray-900 border-b border-gray-200 pb-2 flex items-center gap-2">
                            <span class="bg-[#20b2aa] text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs">2</span>
                            Siklus Hidup & Kondisi
                        </h3>

                        <div class="space-y-4">
                            <div id="wrapper_status_kondisi">
                                <label for="status_kondisi" class="block text-sm font-bold text-gray-700 mb-1">Status Kondisi <span class="text-red-500">*</span></label>
                                <select name="status_kondisi" id="status_kondisi" onchange="triggerDebouncedAutoSave()" class="searchable-select w-full">
                                    <option value="">-- Pilih Status --</option>
                                </select>
                            </div>

                            <div id="wrapper_tahun">
                                <label for="tahun" class="block text-sm font-bold text-gray-700 mb-1">Tahun Pengadaan/Rilis <span class="text-red-500">*</span></label>
                                <input type="number" name="tahun" id="tahun" value="{{ old('tahun', date('Y')) }}" placeholder="Contoh: 2026" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>

                            <div id="wrapper_tanggal_mulai">
                                <label for="tanggal_mulai_digunakan" class="block text-sm font-bold text-gray-700 mb-1">Tanggal Mulai Digunakan</label>
                                <input type="date" name="tanggal_mulai_digunakan" id="tanggal_mulai_digunakan" value="{{ old('tanggal_mulai_digunakan') }}" class="win11-field w-full sm:text-sm py-1.5 px-3">
                                <p class="text-xs text-gray-400 mt-1 italic">Kosongkan jika masih di gudang.</p>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: SPESIFIKASI DETAIL (DYNAMIC) -->
                    <div class="space-y-4 pt-2">
                        <h3 class="text-base font-semibold text-gray-900 border-b border-gray-200 pb-2 flex items-center gap-2">
                            <span class="bg-[#20b2aa] text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs">3</span>
                            Spesifikasi & Atribut Detail
                        </h3>

                        <!-- 1. SPESIFIKASI PERANGKAT KERAS -->
                        <div id="form_perangkat_keras" class="hidden border border-[#e5e5e5] rounded-[6px] bg-[#fcfcfc] p-4 space-y-4 shadow-sm">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Kategori Keamanan Fisik (Standar BSSN)</label>
                                <select name="param_kategori_fisik" id="param_kategori_fisik_hw" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                                    <option value="Umum">Aset Umum / Non-Esensial (Kritikalitas: Rendah)</option>
                                    <option value="Operasional">Aset Operasional Utama (Kritikalitas: Sedang)</option>
                                    <option value="Strategis">Aset Strategis / Vital (Kritikalitas: Tinggi)</option>
                                </select>
                            </div>
                            <div>
                                <label for="spesifikasi_hardware" class="block text-sm font-bold text-gray-700 mb-1">Detail Hardware (Merk, Tipe, Spesifikasi)</label>
                                <textarea name="spesifikasi_hardware" id="spesifikasi_hardware" rows="3" placeholder="Tuliskan detail CPU, RAM, Storage, dll..." class="win11-field w-full sm:text-sm py-1.5 px-3"></textarea>
                            </div>
                        </div>

                        <!-- 2. SPESIFIKASI PERANGKAT LUNAK -->
                        <div id="form_perangkat_lunak" class="hidden border border-[#e5e5e5] rounded-[6px] bg-[#fcfcfc] p-4 space-y-4 shadow-sm">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Kategori Sistem Elektronik (BSSN)</label>
                                <select name="param_kategori_se" id="param_kategori_se" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                                    <option value="Rendah">Sistem Elektronik Rendah / Publik (Kritikalitas: Rendah)</option>
                                    <option value="Tinggi">Sistem Elektronik Tinggi (Kritikalitas: Sedang)</option>
                                    <option value="Strategis">Sistem Elektronik Strategis (Kritikalitas: Tinggi)</option>
                                </select>
                            </div>
                            <div>
                                <label for="platform_aplikasi_se" class="block text-sm font-bold text-gray-700 mb-1">Akses Jaringan (Auto-detect)</label>
                                <select name="platform_aplikasi" id="platform_aplikasi_se" onchange="triggerDebouncedAutoSave()" class="searchable-select w-full">
                                    <option value="Publik">Jaringan Publik (Internet Terbuka)</option>
                                    <option value="Internal">Jaringan Internal (Intranet)</option>
                                </select>
                            </div>
                            <div>
                                <label for="url_aplikasi" class="block text-sm font-bold text-gray-700 mb-1">URL / Domain Aplikasi</label>
                                <input type="text" name="url_aplikasi" id="url_aplikasi" placeholder="Contoh: https://spbe.kedirikota.go.id" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                            <div>
                                <label for="ip_address" class="block text-sm font-bold text-gray-700 mb-1">IP Address Server</label>
                                <input type="text" name="ip_address" id="ip_address" placeholder="Contoh: 103.25.10.12" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                            <div>
                                <label for="platform_software_create" class="block text-sm font-bold text-gray-700 mb-1">Platform Arsitektur</label>
                                <input type="text" name="platform_aplikasi" id="platform_software_create" placeholder="Contoh: Web Portal / Mobile App" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                            <div>
                                <label for="os_server_create" class="block text-sm font-bold text-gray-700 mb-1">Sistem Operasi Server</label>
                                <input type="text" name="os_server" id="os_server_create" placeholder="Contoh: Ubuntu Server 22.04" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                            <div>
                                <label for="nomor_dokumen_dc_create" class="block text-sm font-bold text-gray-700 mb-1">Lokasi Data Center</label>
                                <input type="text" name="nomor_dokumen" id="nomor_dokumen_dc_create" value="Data Center Diskominfo" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                            <div>
                                <label for="format_penyimpanan_pic_create" class="block text-sm font-bold text-gray-700 mb-1">Kontak PIC Pengelola</label>
                                <input type="text" name="format_penyimpanan" id="format_penyimpanan_pic_create" placeholder="Contoh: Tim TI (0812xxxx)" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                            <div>
                                <label for="uraian_aplikasi" class="block text-sm font-bold text-gray-700 mb-1">Deskripsi & Ruang Lingkup Aplikasi</label>
                                <textarea name="spesifikasi_hardware" id="uraian_aplikasi" rows="2" placeholder="Jelaskan fungsionalitas utama..." class="win11-field w-full sm:text-sm py-1.5 px-3"></textarea>
                            </div>
                        </div>

                        <!-- 3. PARAMETER DATA & INFORMASI -->
                        <div id="form_data_informasi" class="hidden border border-[#e5e5e5] rounded-[6px] bg-[#fcfcfc] p-4 space-y-4 shadow-sm">
                            <div class="flex justify-between items-center border-b border-gray-200 pb-2 mb-2">
                                <h4 class="text-sm font-bold text-gray-800">Parameter Keamanan Data (CIA Triad)</h4>
                                <span id="badge_total_cia" class="text-xs font-mono font-bold bg-white px-2.5 py-1 rounded border border-gray-300 shadow-sm">Skor: 3</span>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Kerahasiaan (Confidentiality)</label>
                                <select name="param_c" id="param_kerahasiaan" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                                    <option value="1">1 - Terbuka / Publik</option>
                                    <option value="2">2 - Terbatas (Internal)</option>
                                    <option value="3">3 - Strategis / Rahasia</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Integritas (Integrity)</label>
                                <select name="param_i" id="param_integritas" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                                    <option value="1">1 - Penunjang Umum</option>
                                    <option value="2">2 - Proses Administrasi</option>
                                    <option value="3">3 - Vital Keputusan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Ketersediaan (Availability)</label>
                                <select name="param_a" id="param_ketersediaan" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                                    <option value="1">1 - Fleksibel / Non-Kritis</option>
                                    <option value="2">2 - Rutin Terjadwal</option>
                                    <option value="3">3 - Seketika (Real-time)</option>
                                </select>
                            </div>
                            <div>
                                <label for="no_dokumen_data" class="block text-sm font-bold text-gray-700 mb-1">Nomor Dokumen / SK</label>
                                <input type="text" name="nomor_dokumen" id="no_dokumen_data" placeholder="Contoh: SK/001/2026" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                            <div>
                                <label for="format_penyimpanan_data" class="block text-sm font-bold text-gray-700 mb-1">Format Penyimpanan</label>
                                <input type="text" name="format_penyimpanan" id="format_penyimpanan_data" placeholder="Contoh: Database SQL" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                            <div>
                                <label for="retensi_aset" class="block text-sm font-bold text-gray-700 mb-1">Masa Retensi Data</label>
                                <input type="text" name="retensi_aset" id="retensi_aset" placeholder="Contoh: 5 Tahun" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                        </div>

                        <!-- 4. SPESIFIKASI SARANA PENDUKUNG -->
                        <div id="form_sarana_pendukung" class="hidden border border-[#e5e5e5] rounded-[6px] bg-[#fcfcfc] p-4 space-y-4 shadow-sm">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Kategori Fasilitas</label>
                                <select name="param_kategori_sarana" id="param_kategori_fisik_sp" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                                    <option value="Umum">Fasilitas Umum (Kritikalitas: Rendah)</option>
                                    <option value="Operasional">Fasilitas Operasional (Kritikalitas: Sedang)</option>
                                    <option value="Strategis">Fasilitas Vital (Kritikalitas: Tinggi)</option>
                                </select>
                            </div>
                            <div>
                                <label for="spesifikasi_sarana" class="block text-sm font-bold text-gray-700 mb-1">Detail Fasilitas (UPS, Genset, APAR)</label>
                                <textarea name="spesifikasi_hardware" id="spesifikasi_sarana" rows="3" placeholder="Uraikan detail kapasitas dan merk..." class="win11-field w-full sm:text-sm py-1.5 px-3"></textarea>
                            </div>
                        </div>

                        <!-- 5. PROFIL SDM / PIHAK KETIGA -->
                        <div id="form_sdm_pihak_ketiga" class="hidden border border-[#e5e5e5] rounded-[6px] bg-[#fcfcfc] p-4 space-y-4 shadow-sm">
                            <div>
                                <label for="kategori_sdm" class="block text-sm font-bold text-gray-700 mb-1">Status Personil</label>
                                <select name="os_server" id="kategori_sdm" class="searchable-select w-full">
                                    <option value="ASN">ASN / Pegawai Tetap</option>
                                    <option value="PIHAK KETIGA">Pihak Ketiga (Vendor / Mitra)</option>
                                </select>
                            </div>
                            <div>
                                <label for="nip_nib" class="block text-sm font-bold text-gray-700 mb-1">NIP / NIB Vendor</label>
                                <input type="text" name="nomor_dokumen" id="nip_nib" placeholder="Masukkan NIP / NIB" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                            <div>
                                <label for="unit_sdm" class="block text-sm font-bold text-gray-700 mb-1">Unit Kerja / Divisi</label>
                                <input type="text" name="pemilik_aset" id="unit_sdm" value="Dinas Kominfo Kota Kediri" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                            <div>
                                <label for="jabatan_sdm" class="block text-sm font-bold text-gray-700 mb-1">Jabatan / Peran</label>
                                <input type="text" name="format_penyimpanan" id="jabatan_sdm" placeholder="Contoh: Administrator Database" class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                            <div>
                                <label for="tugas_sdm" class="block text-sm font-bold text-gray-700 mb-1">Tugas Utama Pengelolaan</label>
                                <input type="text" name="url_aplikasi" id="tugas_sdm" placeholder="Deskripsikan ruang lingkup tanggung jawab..." class="win11-field w-full sm:text-sm py-1.5 px-3">
                            </div>
                        </div>

                        <!-- HASIL KALKULASI KRITIKALITAS -->
                        <div class="mt-4 p-4 bg-teal-50/60 border border-teal-200 rounded-[6px] shadow-sm">
                            <div class="flex justify-between items-center mb-2">
                                <label for="kritikalitas" class="block text-sm font-bold text-teal-900">Tingkat Kritikalitas Aset (Auto-kalkulasi)</label>
                                <span id="badge_info_kalkulasi" class="text-xs text-teal-800 bg-teal-100/80 px-2.5 py-0.5 rounded font-medium">Standar BSSN 2026</span>
                            </div>
                            <select name="kritikalitas" id="kritikalitas" required style="pointer-events: none;" tabindex="-1" class="win11-field w-full bg-white font-bold text-teal-900 py-2 px-3 cursor-not-allowed sm:text-sm">
                                <option value="Rendah">RENDAH (Aset Umum / Non-Kritis)</option>
                                <option value="Sedang">SEDANG (Aset Operasional Utama)</option>
                                <option value="Tinggi">TINGGI (Aset Strategis / Vital)</option>
                            </select>
                        </div>
                    </div>

                    <!-- FOOTER ACTIONS (WIN11 DIALOG BUTTONS) -->
                    <div class="flex justify-end gap-2.5 pt-5 border-t border-gray-200">
                        <button type="button" onclick="openAssetSaveModal()" class="btn-win11-primary py-1.5 px-6 text-sm cursor-pointer">
                            Save
                        </button>
                        <a href="{{ route('assets.index') }}" class="btn-win11-secondary py-1.5 px-6 text-sm cursor-pointer inline-block text-center">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL SIMPAN (WIN11 STYLE) -->
    <div id="assetSaveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4">
        <div class="w-full max-w-md bg-white rounded-[8px] shadow-2xl border border-gray-200 overflow-hidden animate-fade-in">
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-sm flex justify-between items-center">
                Konfirmasi Penyimpanan
                <button type="button" onclick="closeAssetSaveModal()" class="text-gray-400 hover:text-gray-600 focus:outline-none">&times;</button>
            </div>
            <div class="p-5 text-gray-700 text-sm leading-relaxed">
                Apakah Anda yakin seluruh data registrasi aset TIK baru ini sudah diisi dengan benar dan siap disimpan ke dalam sistem?
            </div>
            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                <button type="button" onclick="submitAssetForm()" class="btn-win11-primary py-1 px-5 text-sm cursor-pointer">
                    Save
                </button>
                <button type="button" onclick="closeAssetSaveModal()" class="btn-win11-secondary py-1 px-5 text-sm cursor-pointer">
                    Cancel
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL BATAL -->
    <div id="assetBackModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4">
        <div class="w-full max-w-md bg-white rounded-[8px] shadow-2xl border border-gray-200 overflow-hidden animate-fade-in">
            <div class="bg-red-50 text-red-800 px-5 py-3 font-bold border-b border-red-100 text-sm flex justify-between items-center">
                Konfirmasi Pembatalan
                <button type="button" onclick="closeBackModal()" class="text-red-400 hover:text-red-600 focus:outline-none">&times;</button>
            </div>
            <div class="p-5 text-gray-700 text-sm leading-relaxed space-y-1">
                <p class="font-bold text-gray-900">Form registrasi telah diisi.</p>
                <p class="text-gray-600">Draf isian Anda telah disimpan otomatis. Yakin ingin keluar dari halaman ini?</p>
            </div>
            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                <a href="{{ route('assets.index') }}" class="btn-win11-primary py-1 px-5 text-sm cursor-pointer inline-block text-center">
                    Ya, Keluar
                </a>
                <button type="button" onclick="closeBackModal()" class="btn-win11-secondary py-1 px-5 text-sm cursor-pointer">
                    Cancel
                </button>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
    let formDiisi = false;
    const DRAFT_KEY = 'draft_create_asset_form';
    let autoSaveTimeout = null;

    function triggerDebouncedAutoSave() {
        formDiisi = true;
        clearTimeout(autoSaveTimeout);
        autoSaveTimeout = setTimeout(() => {
            autoSaveForm();
        }, 400);
    }

    document.getElementById('createAssetForm').addEventListener('input', triggerDebouncedAutoSave);

    function checkBack() {
        if (formDiisi) {
            document.getElementById('assetBackModal').classList.remove('hidden');
        } else {
            window.location.href = "{{ route('assets.index') }}";
        }
    }

    function closeBackModal() {
        document.getElementById('assetBackModal').classList.add('hidden');
    }

    function openAssetSaveModal() {
        const form = document.getElementById('createAssetForm');
        if (form.checkValidity()) {
            document.getElementById('assetSaveModal').classList.remove('hidden');
        } else {
            form.reportValidity();
        }
    }

    function closeAssetSaveModal() {
        document.getElementById('assetSaveModal').classList.add('hidden');
    }

    function submitAssetForm() {
        localStorage.removeItem(DRAFT_KEY);
        document.getElementById('createAssetForm').submit();
    }

    function autoSaveForm() {
        const form = document.getElementById('createAssetForm');
        const formData = new FormData(form);
        const data = {};

        formData.forEach((value, key) => {
            if (key !== '_token') data[key] = value;
        });

        localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
    }

    function restoreDraftForm() {
        const savedData = localStorage.getItem(DRAFT_KEY);
        if (!savedData) return;

        try {
            const data = JSON.parse(savedData);
            let hasContent = false;

            Object.keys(data).forEach(key => {
                const element = document.getElementsByName(key)[0];
                if (element && data[key]) {
                    element.value = data[key];
                    hasContent = true;
                }
            });

            if (hasContent) {
                formDiisi = true;
                document.getElementById('draftNotice').classList.remove('hidden');

                const klasifikasiSelect = document.getElementById('klasifikasi');
                if (klasifikasiSelect && klasifikasiSelect.value) {
                    pilihFormSpesifikasi();
                    toggleLokasiAset();

                    if (data['sub_klasifikasi']) {
                        setTimeout(() => {
                            if (!$('#sub_klasifikasi').find(`option[value="${data['sub_klasifikasi']}"]`).length) {
                                var newOption = new Option(data['sub_klasifikasi'], data['sub_klasifikasi'], true, true);
                                $('#sub_klasifikasi').append(newOption);
                            }
                            $('#sub_klasifikasi').val(data['sub_klasifikasi']).trigger('change');
                        }, 150);
                    }
                }
            }
        } catch (e) {
            console.error('Gagal memulihkan draf form:', e);
        }
    }

    function clearDraftData() {
        localStorage.removeItem(DRAFT_KEY);
        document.getElementById('createAssetForm').reset();
        $('.searchable-select').val(null).trigger('change');$('#sub_klasifikasi').val(null).trigger('change');
        document.getElementById('draftNotice').classList.add('hidden');
        formDiisi = false;
        pilihFormSpesifikasi();
    }

    $(document).ready(function() {$('.searchable-select').select2({
            width: '100%',
            placeholder: function(){
                return $(this).attr('placeholder') || "-- Pilih Data --";
            },
            allowClear: false
        });

        $('#sub_klasifikasi').select2({
            width: '100%',
            tags: true,
            placeholder: "-- Pilih atau Ketik Sub-Klasifikasi Baru --",
            allowClear: false,
            createTag: function (params) {
                var term = $.trim(params.term);
                if (term === '') return null;
                return {
                    id: term,
                    text: term + ' (Baru)',
                    newTag: true
                };
            }
        });

        $('.searchable-select, #sub_klasifikasi').on('select2:select', function() {
            triggerDebouncedAutoSave();
        });

        $('#sub_klasifikasi').on('change', function() {
            const sub = $(this).val();
            const kl = document.getElementById('klasifikasi').value;

            if (kl === 'Perangkat Keras') {
                if (sub === 'Server') {
                    $('#param_kategori_fisik_hw').val('Strategis').trigger('change');
                } else if (sub === 'PC/Laptop/Smartphone' || sub === 'Perangkat Jaringan (Network Device)' || sub === 'Perangkat Penyimpanan (Storage Device)') {
                    $('#param_kategori_fisik_hw').val('Operasional').trigger('change');
                }
            } else if (kl === 'Data & Informasi') {
                if (sub === 'Database dan data files') {
                    $('#param_kerahasiaan').val('2').trigger('change');
                    $('#param_integritas').val('3').trigger('change');
                    $('#param_ketersediaan').val('3').trigger('change');
                    document.getElementById('format_penyimpanan_data').value = 'Database Server (SQL/NoSQL)';
                    document.getElementById('retensi_aset').value = '5 Tahun';
                } else if (sub === 'Data Log dan Audit') {
                    $('#param_kerahasiaan').val('2').trigger('change');
                    $('#param_integritas').val('3').trigger('change');
                    $('#param_ketersediaan').val('2').trigger('change');
                    document.getElementById('format_penyimpanan_data').value = 'Server Log Files Encrypted';
                    document.getElementById('retensi_aset').value = '3 Tahun';
                } else if (sub === 'Dokumen Kontrak dan Legal' || sub === 'Business Process/Prosedur') {
                    $('#param_kerahasiaan').val('1').trigger('change');
                    $('#param_integritas').val('2').trigger('change');
                    $('#param_ketersediaan').val('1').trigger('change');
                    document.getElementById('format_penyimpanan_data').value = 'Dokumen Digital (PDF/Arsip)';
                    document.getElementById('retensi_aset').value = '10 Tahun';
                }
            } else if (kl === 'Perangkat Lunak') {
                if (sub === 'Aplikasi berbasis Website') {
                    document.getElementById('platform_software_create').value = 'Web Application (Laravel/PHP)';
                } else if (sub === 'Aplikasi berbasis Mobile') {
                    document.getElementById('platform_software_create').value = 'Mobile Application (Android/iOS)';
                } else if (sub === 'Sistem Operasi') {
                    document.getElementById('platform_software_create').value = 'OS Server Distribution';
                }
            }
            
            hitungKritikalitasAset();
            triggerDebouncedAutoSave();
        });

        const urlInput = document.getElementById('url_aplikasi');
        if (urlInput) {
            urlInput.addEventListener('input', function(e) {
                const val = e.target.value.trim().toLowerCase();
                if (val.includes('192.168.') || val.includes('10.') || val.includes('172.16.') || val.includes('localhost')) {
                    $('#platform_aplikasi_se').val('Internal').trigger('change');
                } else if (val.startsWith('http://') || val.startsWith('https://') || val.includes('.go.id') || val.includes('.id')) {
                    $('#platform_aplikasi_se').val('Publik').trigger('change');
                }
            });
        }

        restoreDraftForm();
    });

    function toggleLokasiAset() {
        const kl = document.getElementById('klasifikasi').value;
        const c = document.getElementById('container_lokasi_aset');
        const i = document.getElementById('lokasi_aset');
        const wrapperPemilik = document.getElementById('wrapper_pemilik_aset');
        const inputPemilik = document.getElementById('pemilik_aset');

        if (['Perangkat Lunak', 'SDM & Pihak Ketiga'].includes(kl)) { 
            if (c) c.classList.add('hidden'); 
            if (i) i.removeAttribute('required'); 
        } else { 
            if (c) c.classList.remove('hidden'); 
            if (i) i.setAttribute('required', 'required'); 
        }

        if (kl === 'SDM & Pihak Ketiga') {
            if (wrapperPemilik) wrapperPemilik.classList.add('hidden');
            if (inputPemilik) inputPemilik.removeAttribute('required');
        } else {
            if (wrapperPemilik) wrapperPemilik.classList.remove('hidden');
            if (inputPemilik) inputPemilik.setAttribute('required', 'required');
        }
    }

    function hitungKritikalitasAset() {
        const kl = document.getElementById('klasifikasi').value;
        const sel = document.getElementById('kritikalitas');
        const badgeCIA = document.getElementById('badge_total_cia');
        const badgeInfo = document.getElementById('badge_info_kalkulasi');

        if (kl === 'Data & Informasi') {
            const c = parseInt(document.getElementById('param_kerahasiaan').value || 1);
            const i = parseInt(document.getElementById('param_integritas').value || 1);
            const a = parseInt(document.getElementById('param_ketersediaan').value || 1);
            const score = c + i + a;
            
            if (badgeCIA) badgeCIA.innerText = `Skor CIA: ${score}/9`;
            
            if (score >= 7) {
                sel.value = 'Tinggi';
                if (badgeInfo) badgeInfo.innerText = 'Kritikalitas Tinggi (Perlu Tindakan Mitigasi Terukur)';
            } else if (score >= 4) {
                sel.value = 'Sedang';
                if (badgeInfo) badgeInfo.innerText = 'Kritikalitas Sedang (Perlu Evaluasi Berkala)';
            } else {
                sel.value = 'Rendah';
                if (badgeInfo) badgeInfo.innerText = 'Kritikalitas Rendah (Prioritas Non-Kritis)';
            }
        } else if (kl === 'Perangkat Lunak') {
            const katSE = document.getElementById('param_kategori_se').value;
            sel.value = katSE === 'Strategis' ? 'Tinggi' : (katSE === 'Tinggi' ? 'Sedang' : 'Rendah');
            if (badgeInfo) badgeInfo.innerText = `Kategori SE: ${katSE} (Peraturan BSSN)`;
        } else if (kl === 'Perangkat Keras') {
            const katHW = document.getElementById('param_kategori_fisik_hw').value;
            sel.value = katHW === 'Strategis' ? 'Tinggi' : (katHW === 'Operasional' ? 'Sedang' : 'Rendah');
            if (badgeInfo) badgeInfo.innerText = `Klasifikasi Fisik: ${katHW}`;
        } else if (kl === 'Sarana Pendukung') {
            const katSP = document.getElementById('param_kategori_fisik_sp').value;
            sel.value = katSP === 'Strategis' ? 'Tinggi' : (katSP === 'Operasional' ? 'Sedang' : 'Rendah');
            if (badgeInfo) badgeInfo.innerText = `Klasifikasi Fasilitas: ${katSP}`;
        } else {
            sel.value = 'Rendah';
            if (badgeInfo) badgeInfo.innerText = 'SDM & Pihak Ketiga';
        }
    }

    function pilihFormSpesifikasi() {
        const kl = document.getElementById('klasifikasi').value;
        const sub = document.getElementById('sub_klasifikasi');
        const stat = document.getElementById('status_kondisi');
        const inputKode = document.getElementById('kode_aset');
        
        const rowLifecycle = document.getElementById('row_lifecycle_info');
        const labelNamaAset = document.getElementById('label_nama_aset');

        if (labelNamaAset) {
            labelNamaAset.innerHTML = (kl === 'SDM & Pihak Ketiga') ? 'Nama Personil / Vendor <span class="text-red-500">*</span>' : 'Nama Aset <span class="text-red-500">*</span>';
        }

        if (kl === 'SDM & Pihak Ketiga' || kl === '') {
            if (rowLifecycle) rowLifecycle.classList.add('hidden');
            if (stat) stat.removeAttribute('required');
            if (document.getElementById('tahun')) document.getElementById('tahun').removeAttribute('required');
        } else {
            if (rowLifecycle) rowLifecycle.classList.remove('hidden');
            if (stat) stat.setAttribute('required', 'required');
            if (document.getElementById('tahun')) document.getElementById('tahun').setAttribute('required', 'required');
        }

        if (kl) {
            inputKode.value = 'Mengkalkulasi kode...';
            fetch(`/assets/generate-code/${encodeURIComponent(kl)}`)
                .then(response => response.json())
                .then(data => { if (data.kode_aset) inputKode.value = data.kode_aset; })
                .catch(error => { console.error('Gagal mengambil kode:', error); inputKode.value = ''; });
        } else {
            inputKode.value = '';
            inputKode.placeholder = 'Pilih klasifikasi terlebih dahulu...';
        }

        $(sub).empty().append('<option value="">-- Pilih atau Ketik Sub-Klasifikasi --</option>');
        
        const dataSub = {
            'Perangkat Keras': [
                'PC/Laptop/Smartphone',
                'Server',
                'Perangkat Jaringan (Network Device)',
                'Perangkat Penyimpanan (Storage Device)'
            ],
            'Perangkat Lunak': [
                'Sistem Operasi',
                'Sistem Utility',
                'Aplikasi berbasis Website',
                'Aplikasi berbasis Mobile'
            ],
            'Data & Informasi': [
                'Business Process/Prosedur',
                'Formulir',
                'Data Log dan Audit',
                'Database dan data files',
                'Dokumen Kontrak dan Legal'
            ],
            'Sarana Pendukung': [
                'Support Appliance',
                'Support Facility'
            ],
            'SDM & Pihak Ketiga': [
                'Management',
                'Technical'
            ]
        };

        if (dataSub[kl]) {
            dataSub[kl].forEach(s => { $(sub).append(new Option(s, s, false, false)); });
        }
        $(sub).trigger('change');

        $(stat).empty().append('<option value="">-- Pilih Status --</option>');
        let options = ['Aktif / Layak', 'Kurang Layak', 'Rusak / Tidak Aktif'];
        if (kl === 'Data & Informasi') options = ['Draft', 'Sudah Disahkan'];
        else if (kl === 'Perangkat Lunak') options = ['Aktif', 'Tidak Aktif'];
        options.forEach(s => { $(stat).append(new Option(s, s, false, false)); });$(stat).trigger('change');

        const forms = ['form_perangkat_keras', 'form_perangkat_lunak', 'form_data_informasi', 'form_sarana_pendukung', 'form_sdm_pihak_ketiga'];
        forms.forEach(f => {
            const targetForm = document.getElementById(f);
            if (targetForm) {
                targetForm.classList.add('hidden');
                targetForm.querySelectorAll('input, select, textarea').forEach(input => { input.disabled = true; });
            }
        });
        
        let activeFormId = '';
        if (kl === 'Perangkat Keras') activeFormId = 'form_perangkat_keras';
        else if (kl === 'Perangkat Lunak') activeFormId = 'form_perangkat_lunak';
        else if (kl === 'Data & Informasi') activeFormId = 'form_data_informasi';
        else if (kl === 'Sarana Pendukung') activeFormId = 'form_sarana_pendukung';
        else if (kl === 'SDM & Pihak Ketiga') activeFormId = 'form_sdm_pihak_ketiga';
        
        if (activeFormId) {
            const activeForm = document.getElementById(activeFormId);
            if (activeForm) {
                activeForm.classList.remove('hidden');
                activeForm.querySelectorAll('input, select, textarea').forEach(input => { input.disabled = false; });
            }
        }
        hitungKritikalitasAset();
    }
    </script>
</x-app-layout>