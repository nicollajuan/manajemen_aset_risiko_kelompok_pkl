<x-app-layout>
    <style>
        .select2-container--default .select2-selection--single {
            height: 34px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 4px !important;
            background: #fdfdfd linear-gradient(to bottom, #ffffff 0%, #f3f4f6 100%) !important;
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
            border: 1px solid #9ca3af !important;
            border-radius: 4px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
            font-size: 12px !important;
            z-index: 9999 !important;
        }
        .select2-search--dropdown {
            padding: 5px 6px !important;
            background-color: #f9fafb !important;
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
            -webkit-overflow-scrolling: touch !important;
        }
        .select2-results__option {
            padding: 5px 10px !important;
            font-size: 12px !important;
            color: #1f2937 !important;
        }
        .select2-container--default .select2-results__option--highlighted[aria-selected],
        .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: #2563eb !important;
            color: #ffffff !important;
        }
    </style>

    <div class="max-w-7xl mx-auto space-y-5 px-2 sm:px-4">
        
        <div>
            <h1 class="text-xl font-bold text-[#159a48] tracking-tight">Sistem Informasi Manajemen Aset TIK</h1>
            <nav class="flex text-xs text-gray-500 gap-2 mt-2 bg-white px-4 py-2.5 rounded-md border border-gray-200/80 shadow-2xs">
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l1.293 1.293a1 1 0 001.414-1.414l-7-7z"/></svg> 
                    PORTAL
                </span>
                <span>/</span>
                <a href="{{ route('assets.index') }}" class="hover:underline">Manajemen Aset TIK</a>
                <span>/</span>
                <span class="text-gray-400">Edit Data Aset ({{ $asset->kode_aset }})</span>
            </nav>
        </div>

        <div class="bg-white border border-gray-200/90 rounded-md p-6 shadow-2xs space-y-5">
            
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-[#00bfa5]">Edit Formulir Aset ({{ $asset->kode_aset }})</h2>
                </div>
                <button type="button" onclick="checkBackEdit()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-3.5 rounded text-xs border border-gray-300 transition">
                    Kembali
                </button>
            </div>
            
            <form id="editAssetForm" action="{{ route('assets.update', $asset->id) }}" method="POST" class="space-y-4 text-xs text-gray-700">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="kode_aset" class="block font-bold mb-1 text-gray-700">Kode Aset (Otomatis Sistem):</label>
                        <input type="text" name="kode_aset" id="kode_aset" value="{{ old('kode_aset', $asset->kode_aset) }}" required readonly class="w-full rounded border border-gray-300 p-2 bg-gray-100 text-gray-500 font-mono font-bold focus:outline-none cursor-not-allowed">
                    </div>

                    <div>
                        <label for="klasifikasi" class="block font-bold mb-1 text-gray-700">Klasifikasi Aset: <span class="text-red-500">*</span></label>
                        <select name="klasifikasi" id="klasifikasi" onchange="pilihFormSpesifikasi(); toggleLokasiAset();" required class="searchable-select w-full">
                            <option value="">-- Pilih Klasifikasi --</option>
                            <option value="Perangkat Keras" {{ old('klasifikasi', $asset->klasifikasi) == 'Perangkat Keras' ? 'selected' : '' }}>Perangkat Keras (Hardware)</option>
                            <option value="Perangkat Lunak" {{ old('klasifikasi', $asset->klasifikasi) == 'Perangkat Lunak' ? 'selected' : '' }}>Perangkat Lunak (Software)</option>
                            <option value="Data & Informasi" {{ old('klasifikasi', $asset->klasifikasi) == 'Data & Informasi' ? 'selected' : '' }}>Data & Informasi</option>
                            <option value="Sarana Pendukung" {{ old('klasifikasi', $asset->klasifikasi) == 'Sarana Pendukung' ? 'selected' : '' }}>Sarana Pendukung</option>
                            <option value="SDM & Pihak Ketiga" {{ old('klasifikasi', $asset->klasifikasi) == 'SDM & Pihak Ketiga' ? 'selected' : '' }}>SDM & Pihak Ketiga</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="sub_klasifikasi" class="block font-bold mb-1 text-gray-700">Sub-Klasifikasi Aset: <span class="text-red-500">*</span></label>
                    <select name="sub_klasifikasi" id="sub_klasifikasi" required class="searchable-select w-full">
                    </select>
                </div>

                <div>
                    <label for="nama_aset" id="label_nama_aset" class="block font-bold mb-1 text-gray-700">Nama Aset: <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_aset" id="nama_aset" value="{{ old('nama_aset', $asset->nama_aset) }}" required class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div id="wrapper_pemilik_aset">
                        <label for="pemilik_aset" class="block font-bold mb-1 text-gray-700">Pemilik Aset (OPD / Unit Kerja): <span class="text-red-500">*</span></label>
                        <input type="text" name="pemilik_aset" id="pemilik_aset" value="{{ old('pemilik_aset', $asset->pemilik_aset) }}" placeholder="Contoh: Diskominfo" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                    </div>

                    <div id="container_lokasi_aset">
                        <label for="lokasi_aset" class="block font-bold mb-1 text-gray-700">Lokasi Keberadaan Aset: <span class="text-red-500">*</span></label>
                        <input type="text" name="lokasi_aset" id="lokasi_aset" value="{{ old('lokasi_aset', $asset->lokasi_aset) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                    </div>
                </div>

                <!-- ROW STATUS KONDISI, TAHUN PENGADAAN & TANGGAL MULAI DIGUNAKAN -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4" id="row_lifecycle_info">
                    <div id="wrapper_status_kondisi">
                        <label for="status_kondisi" class="block font-bold mb-1 text-gray-700">Status Kondisi: <span class="text-red-500">*</span></label>
                        <select name="status_kondisi" id="status_kondisi" class="searchable-select w-full">
                            <option value="">-- Pilih Status Kondisi --</option>
                        </select>
                    </div>

                    <div id="wrapper_tahun">
                        <label for="tahun" class="block font-bold mb-1 text-gray-700">Tahun Pengadaan / Rilis: <span class="text-red-500">*</span></label>
                        <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $asset->tahun) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                    </div>

                    <div id="wrapper_tanggal_mulai">
                        <label for="tanggal_mulai_digunakan" class="block font-bold mb-1 text-gray-700">Tanggal Mulai Digunakan:</label>
                        <input type="date" name="tanggal_mulai_digunakan" id="tanggal_mulai_digunakan" value="{{ old('tanggal_mulai_digunakan', $asset->tanggal_mulai_digunakan ? \Carbon\Carbon::parse($asset->tanggal_mulai_digunakan)->format('Y-m-d') : '') }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        <p class="text-[10px] text-gray-400 mt-0.5">Kosongkan jika masih di gudang / belum dipakai.</p>
                    </div>
                </div>

                <div id="form_perangkat_keras" class="hidden border border-gray-200 rounded-md p-4 space-y-4 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#00bfa5]">Spesifikasi Teknis Perangkat Keras</h4>
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Peruntukan Fisik Aset:</label>
                        <select name="param_kategori_fisik" id="param_kategori_fisik_hw" onchange="hitungKritikalitasAset()" class="searchable-select w-full">
                            <option value="Umum" {{ old('param_kategori_fisik', $asset->param_kategori_fisik) == 'Umum' ? 'selected' : '' }}>Aset Umum / Non-Esensial</option>
                            <option value="Operasional" {{ old('param_kategori_fisik', $asset->param_kategori_fisik) == 'Operasional' ? 'selected' : '' }}>Aset Operasional Utama</option>
                            <option value="Strategis" {{ old('param_kategori_fisik', $asset->param_kategori_fisik) == 'Strategis' ? 'selected' : '' }}>Aset Strategis</option>
                        </select>
                    </div>
                    <div>
                        <label for="spesifikasi_hardware" class="block font-bold mb-1 text-gray-700">Detail Hardware :</label>
                        <textarea name="spesifikasi_hardware" id="spesifikasi_hardware" rows="2" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">{{ old('spesifikasi_hardware', $asset->spesifikasi_hardware) }}</textarea>
                    </div>
                </div>

                <div id="form_perangkat_lunak" class="hidden border border-gray-200 rounded-md p-4 space-y-4 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#00bfa5]">Atribut Aplikasi & Sistem Elektronik</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Kategori Sistem Elektronik (BSSN):</label>
                            <select name="param_kategori_se" id="param_kategori_se" onchange="hitungKritikalitasAset()" class="searchable-select w-full">
                                <option value="Rendah" {{ old('param_kategori_se', $asset->param_kategori_se) == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                                <option value="Tinggi" {{ old('param_kategori_se', $asset->param_kategori_se) == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                                <option value="Strategis" {{ old('param_kategori_se', $asset->param_kategori_se) == 'Strategis' ? 'selected' : '' }}>Strategis</option>
                            </select>
                        </div>
                        <div>
                            <label for="platform_aplikasi" class="block font-bold mb-1 text-gray-700">Aplikasi IP:</label>
                            <select name="platform_aplikasi" id="platform_aplikasi" class="searchable-select w-full">
                                <option value="Publik" {{ old('platform_aplikasi', $asset->platform_aplikasi) == 'Publik' ? 'selected' : '' }}>Publik</option>
                                <option value="Internal" {{ old('platform_aplikasi', $asset->platform_aplikasi) == 'Internal' ? 'selected' : '' }}>Internal</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="url_aplikasi" class="block font-bold mb-1 text-gray-700">URL Aplikasi:</label>
                            <input type="text" name="url_aplikasi" id="url_aplikasi" value="{{ old('url_aplikasi', $asset->url_aplikasi) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        </div>
                        <div>
                            <label for="ip_address" class="block font-bold mb-1 text-gray-700">IP Server:</label>
                            <input type="text" name="ip_address" id="ip_address" value="{{ old('ip_address', $asset->ip_address) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="platform_software" class="block font-bold mb-1 text-gray-700">Platform Software:</label>
                            <input type="text" name="platform_aplikasi" id="platform_software" value="{{ old('platform_aplikasi', $asset->platform_aplikasi) }}" placeholder="Contoh: Website / Mobile" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        </div>
                        <div>
                            <label for="os_server" class="block font-bold mb-1 text-gray-700">OS Server:</label>
                            <input type="text" name="os_server" id="os_server" value="{{ old('os_server', $asset->os_server) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        </div>
                        <div>
                            <label for="nomor_dokumen_dc" class="block font-bold mb-1 text-gray-700">Lokasi Data Center:</label>
                            <input type="text" name="nomor_dokumen" id="nomor_dokumen_dc" value="{{ old('nomor_dokumen', $asset->nomor_dokumen) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        </div>
                    </div>
                    <div>
                        <label for="format_penyimpanan_pic" class="block font-bold mb-1 text-gray-700">PIC Pengelola:</label>
                        <input type="text" name="format_penyimpanan" id="format_penyimpanan_pic" value="{{ old('format_penyimpanan', $asset->format_penyimpanan) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                    </div>
                    <div>
                        <label for="uraian_aplikasi" class="block font-bold mb-1 text-gray-700">Deskripsi Aplikasi:</label>
                        <textarea name="spesifikasi_hardware" id="uraian_aplikasi" rows="2" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">{{ old('spesifikasi_hardware', $asset->spesifikasi_hardware) }}</textarea>
                    </div>
                </div>

                <div id="form_data_informasi" class="hidden border border-gray-200 rounded-md p-4 space-y-4 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#00bfa5]">Atribut CIA Triad Dokumen Data</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Kerahasiaan (C):</label>
                            <select name="param_c" id="param_kerahasiaan" onchange="hitungKritikalitasAset()" class="searchable-select w-full">
                                <option value="1" {{ old('param_c', $asset->param_c) == 1 ? 'selected' : '' }}>1 - Terbuka / Publik</option>
                                <option value="2" {{ old('param_c', $asset->param_c) == 2 ? 'selected' : '' }}>2 - Terbatas / Internal</option>
                                <option value="3" {{ old('param_c', $asset->param_c) == 3 ? 'selected' : '' }}>3 - Rahasia / Strategis</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Integritas (I):</label>
                            <select name="param_i" id="param_integritas" onchange="hitungKritikalitasAset()" class="searchable-select w-full">
                                <option value="1" {{ old('param_i', $asset->param_i) == 1 ? 'selected' : '' }}>1 - Penunjang Umum</option>
                                <option value="2" {{ old('param_i', $asset->param_i) == 2 ? 'selected' : '' }}>2 - Administrasi Operasional</option>
                                <option value="3" {{ old('param_i', $asset->param_i) == 3 ? 'selected' : '' }}>3 - Vital / Pengambilan Keputusan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Ketersediaan (A):</label>
                            <select name="param_a" id="param_ketersediaan" onchange="hitungKritikalitasAset()" class="searchable-select w-full">
                                <option value="1" {{ old('param_a', $asset->param_a) == 1 ? 'selected' : '' }}>1 - Fleksibel / Non Kritis</option>
                                <option value="2" {{ old('param_a', $asset->param_a) == 2 ? 'selected' : '' }}>2 - Rutin Berkala</option>
                                <option value="3" {{ old('param_a', $asset->param_a) == 3 ? 'selected' : '' }}>3 - Real-Time Seketika</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="nomor_dokumen_data" class="block font-bold mb-1 text-gray-700">Nomor Dokumen:</label>
                            <input type="text" name="nomor_dokumen" id="nomor_dokumen_data" value="{{ old('nomor_dokumen', $asset->nomor_dokumen) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        </div>
                        <div>
                            <label for="format_penyimpanan_data" class="block font-bold mb-1 text-gray-700">Format Simpan:</label>
                            <input type="text" name="format_penyimpanan" id="format_penyimpanan_data" value="{{ old('format_penyimpanan', $asset->format_penyimpanan) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        </div>
                        <div>
                            <label for="retensi_aset" class="block font-bold mb-1 text-gray-700">Masa Retensi:</label>
                            <input type="text" name="retensi_aset" id="retensi_aset" value="{{ old('retensi_aset', $asset->retensi_aset) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        </div>
                    </div>
                </div>

                <div id="form_sarana_pendukung" class="hidden border border-gray-200 rounded-md p-4 space-y-4 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#00bfa5]">Spesifikasi Sarana Pendukung</h4>
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Kategori Sarana:</label>
                        <select name="param_kategori_sarana" id="param_kategori_fisik_sp" onchange="hitungKritikalitasAset()" class="searchable-select w-full">
                            <option value="Umum" {{ old('param_kategori_sarana', $asset->param_kategori_sarana) == 'Umum' ? 'selected' : '' }}>Aset Umum</option>
                            <option value="Operasional" {{ old('param_kategori_sarana', $asset->param_kategori_sarana) == 'Operasional' ? 'selected' : '' }}>Aset Operasional Utama</option>
                            <option value="Strategis" {{ old('param_kategori_sarana', $asset->param_kategori_sarana) == 'Strategis' ? 'selected' : '' }}>Aset Strategis</option>
                        </select>
                    </div>
                    <div>
                        <label for="spesifikasi_sarana" class="block font-bold mb-1 text-gray-700">Detail Fasilitas:</label>
                        <textarea name="spesifikasi_hardware" id="spesifikasi_sarana" rows="2" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">{{ old('spesifikasi_hardware', $asset->spesifikasi_hardware) }}</textarea>
                    </div>
                </div>

                <div id="form_sdm_pihak_ketiga" class="hidden border border-gray-200 rounded-md p-4 space-y-4 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#00bfa5]">Atribut Personil / Pihak Ketiga</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="kategori_sdm" class="block font-bold mb-1 text-gray-700">Kategori Personil:</label>
                            <select name="os_server" id="kategori_sdm" class="searchable-select w-full">
                                <option value="ASN" {{ old('os_server', $asset->os_server) == 'ASN' ? 'selected' : '' }}>ASN / Pegawai Tetap</option>
                                <option value="PIHAK KETIGA" {{ old('os_server', $asset->os_server) == 'PIHAK KETIGA' ? 'selected' : '' }}>PIHAK KETIGA (Vendor / Swasta)</option>
                            </select>
                        </div>
                        <div>
                            <label for="nip_nib" class="block font-bold mb-1 text-gray-700">NIP / NIB:</label>
                            <input type="text" name="nomor_dokumen" id="nip_nib" value="{{ old('nomor_dokumen', $asset->nomor_dokumen) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="unit_sdm" class="block font-bold mb-1 text-gray-700">Unit Kerja / OPD:</label>
                            <input type="text" name="pemilik_aset" id="unit_sdm" value="{{ old('pemilik_aset', $asset->pemilik_aset) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        </div>
                        <div>
                            <label for="jabatan_sdm" class="block font-bold mb-1 text-gray-700">Jabatan / Peran:</label>
                            <input type="text" name="format_penyimpanan" id="jabatan_sdm" value="{{ old('format_penyimpanan', $asset->format_penyimpanan) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                        </div>
                    </div>
                    <div>
                        <label for="tugas_sdm" class="block font-bold mb-1 text-gray-700">Tugas Utama:</label>
                        <input type="text" name="url_aplikasi" id="tugas_sdm" value="{{ old('url_aplikasi', $asset->url_aplikasi) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5]">
                    </div>
                </div>

                <div class="p-3.5 bg-gray-50 border border-gray-200 rounded-md">
                    <label for="kritikalitas" class="block font-bold mb-1 uppercase tracking-wide text-[10px] text-gray-700">Tingkat Kritikalitas Aset (Otomatis Terkalkulasi):</label>
                    <select name="kritikalitas" id="kritikalitas" required style="pointer-events: none;" tabindex="-1" class="w-full rounded border border-gray-300 p-2 font-bold text-gray-800 bg-white cursor-not-allowed">
                        <option value="Rendah" {{ $asset->kritikalitas == 'Rendah' ? 'selected' : '' }}>Rendah (Aset Umum)</option>
                        <option value="Sedang" {{ $asset->kritikalitas == 'Sedang' ? 'selected' : '' }}>Sedang (Aset Operasional Utama)</option>
                        <option value="Tinggi" {{ $asset->kritikalitas == 'Tinggi' ? 'selected' : '' }}>Tinggi (Aset Strategis / Vital)</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                    <button type="button" onclick="checkBackEdit()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-4 rounded border border-gray-300 transition">
                        Batal
                    </button>
                    <button type="button" onclick="openAssetUpdateModal()" class="bg-[#00bfa5] hover:bg-[#00a892] text-white font-semibold py-1.5 px-4 rounded transition shadow-2xs">
                        Perbarui Data Aset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="assetUpdateModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">
                Konfirmasi Perubahan Data
            </div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed">
                Yakin ingin memperbarui data inventaris aset TIK <span class="font-bold text-black">{{ $asset->kode_aset }}</span> ini?
            </div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeAssetUpdateModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition">
                    Batal
                </button>
                <button type="button" onclick="submitAssetUpdateForm()" class="bg-[#00bfa5] hover:bg-[#00a892] text-white font-semibold text-xs py-1.5 px-3 rounded transition">
                    Ya, Perbarui
                </button>
            </div>
        </div>
    </div>

    <div id="assetBackEditModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">
                Konfirmasi Batal
            </div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed space-y-1">
                <p class="font-bold text-gray-900">Perubahan data belum disimpan.</p>
                <p class="text-gray-500">Apakah Anda yakin ingin keluar dari halaman edit tanpa menyimpan perubahan?</p>
            </div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeBackEditModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition">
                    Batal
                </button>
                <a href="{{ route('assets.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-medium text-xs py-1.5 px-3 rounded text-center transition">
                    Ya, Batalkan
                </a>
            </div>
        </div>
    </div>

    <script>
    let editFormDiisi = false;
    document.getElementById('editAssetForm').addEventListener('input', () => editFormDiisi = true);

    function checkBackEdit() {
        if (editFormDiisi) {
            document.getElementById('assetBackEditModal').classList.remove('hidden');
        } else {
            window.location.href = "{{ route('assets.index') }}";
        }
    }

    function closeBackEditModal() {
        document.getElementById('assetBackEditModal').classList.add('hidden');
    }

    function openAssetUpdateModal() {
        const form = document.getElementById('editAssetForm');
        if (form.checkValidity()) {
            document.getElementById('assetUpdateModal').classList.remove('hidden');
        } else {
            form.reportValidity();
        }
    }

    function closeAssetUpdateModal() {
        document.getElementById('assetUpdateModal').classList.add('hidden');
    }

    function submitAssetUpdateForm() {
        document.getElementById('editAssetForm').submit();
    }

    const nilaiSubLama = "{{ $asset->sub_klasifikasi ?? '' }}";
    const nilaiStatusLama = "{{ $asset->status_kondisi ?? '' }}";

    function hitungKritikalitasAset() {
        const kl = document.getElementById('klasifikasi').value;
        const sel = document.getElementById('kritikalitas');
        if (kl === 'Data & Informasi') {
            const score = parseInt(document.getElementById('param_kerahasiaan').value || 1) + parseInt(document.getElementById('param_integritas').value || 1) + parseInt(document.getElementById('param_ketersediaan').value || 1);
            sel.value = score >= 7 ? 'Tinggi' : (score >= 4 ? 'Sedang' : 'Rendah');
        } else if (kl === 'Perangkat Lunak') {
            sel.value = document.getElementById('param_kategori_se').value === 'Strategis' ? 'Tinggi' : (document.getElementById('param_kategori_se').value === 'Tinggi' ? 'Sedang' : 'Rendah');
        } else if (kl === 'Perangkat Keras') {
            sel.value = document.getElementById('param_kategori_fisik_hw').value === 'Strategis' ? 'Tinggi' : (document.getElementById('param_kategori_fisik_hw').value === 'Operasional' ? 'Sedang' : 'Rendah');
        } else if (kl === 'Sarana Pendukung') {
            sel.value = document.getElementById('param_kategori_fisik_sp').value === 'Strategis' ? 'Tinggi' : (document.getElementById('param_kategori_fisik_sp').value === 'Operasional' ? 'Sedang' : 'Rendah');
        } else { sel.value = 'Rendah'; }
    }

    function toggleLokasiAset() {
        const kl = document.getElementById('klasifikasi').value;
        const wrapperPemilik = document.getElementById('wrapper_pemilik_aset');
        const inputPemilik = document.getElementById('pemilik_aset');

        if (['Perangkat Lunak', 'SDM & Pihak Ketiga'].includes(kl)) document.getElementById('container_lokasi_aset').classList.add('hidden');
        else document.getElementById('container_lokasi_aset').classList.remove('hidden');

        if (kl === 'SDM & Pihak Ketiga') {
            if (wrapperPemilik) wrapperPemilik.classList.add('hidden');
            if (inputPemilik) inputPemilik.removeAttribute('required');
        } else {
            if (wrapperPemilik) wrapperPemilik.classList.remove('hidden');
            if (inputPemilik) inputPemilik.setAttribute('required', 'required');
        }
    }

    function pilihFormSpesifikasi() {
        const kl = document.getElementById('klasifikasi').value;
        const sub = document.getElementById('sub_klasifikasi');
        const stat = document.getElementById('status_kondisi');
        
        const rowLifecycle = document.getElementById('row_lifecycle_info');
        const labelNamaAset = document.getElementById('label_nama_aset');

        if (labelNamaAset) {
            labelNamaAset.innerText = (kl === 'SDM & Pihak Ketiga') ? 'Nama Personil / Vendor : *' : 'Nama Aset : *';
        }

        if (kl === 'SDM & Pihak Ketiga' || kl === '') {
            if (rowLifecycle) rowLifecycle.classList.add('hidden');
            if (stat) { stat.removeAttribute('required'); stat.value = ''; }
            if (document.getElementById('tahun')) document.getElementById('tahun').removeAttribute('required');
        } else {
            if (rowLifecycle) rowLifecycle.classList.remove('hidden');
            if (stat) stat.setAttribute('required', 'required');
            if (document.getElementById('tahun')) document.getElementById('tahun').setAttribute('required', 'required');
        }

        $(sub).empty().append('<option value="">-- Pilih Sub-Klasifikasi --</option>');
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
        let keyData = Object.keys(dataSub).find(k => kl.includes(k)) || kl;
        if (dataSub[keyData]) {
            dataSub[keyData].forEach(s => { 
                const selected = (s === nilaiSubLama);
                $(sub).append(new Option(s, s, selected, selected)); 
            });
        }
        $(sub).trigger('change');

        $(stat).empty().append('<option value="">-- Pilih Status Kondisi --</option>');
        let options = ['Aktif / Layak', 'Kurang Layak', 'Rusak / Tidak Aktif'];
        if (kl.includes('Data & Informasi')) options = ['Draft', 'Sudah Disahkan'];
        else if (kl.includes('Perangkat Lunak')) options = ['Aktif', 'Tidak Aktif'];
        
        options.forEach(s => { 
            const selected = (s === nilaiStatusLama);
            $(stat).append(new Option(s, s, selected, selected)); 
        });
        $(stat).trigger('change');

        const forms = ['form_perangkat_keras', 'form_perangkat_lunak', 'form_data_informasi', 'form_sarana_pendukung', 'form_sdm_pihak_ketiga'];
        forms.forEach(f => {
            const targetForm = document.getElementById(f);
            targetForm.classList.add('hidden');
            targetForm.querySelectorAll('input, select, textarea').forEach(input => { input.disabled = true; });
        });
        
        let activeFormId = '';
        if (kl.includes('Perangkat Keras')) activeFormId = 'form_perangkat_keras';
        else if (kl.includes('Perangkat Lunak')) activeFormId = 'form_perangkat_lunak';
        else if (kl.includes('Data & Informasi')) activeFormId = 'form_data_informasi';
        else if (kl.includes('Sarana Pendukung')) activeFormId = 'form_sarana_pendukung';
        else if (kl.includes('SDM & Pihak Ketiga')) activeFormId = 'form_sdm_pihak_ketiga';
        
        if (activeFormId) {
            const activeForm = document.getElementById(activeFormId);
            activeForm.classList.remove('hidden');
            activeForm.querySelectorAll('input, select, textarea').forEach(input => { input.disabled = false; });
        }
        hitungKritikalitasAset();
    }

    $(document).ready(function() {
        $('.searchable-select').select2({
            width: '100%',
            placeholder: function(){
                return $(this).attr('placeholder') || "-- Pilih Data --";
            },
            allowClear: false
        });

        $('.searchable-select').on('select2:select', function() {
            editFormDiisi = true;
        });

        window.addEventListener('scroll', function() {
            if ($('.select2-container--open').length > 0) {
                $('.searchable-select').select2('close');
            }
        }, { passive: true });

        pilihFormSpesifikasi(); 
        toggleLokasiAset();
    });
    </script>
</x-app-layout>