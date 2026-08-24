<x-app-layout>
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
                <span class="text-gray-400">Tambah Data Inventaris</span>
            </nav>
        </div>

        <div class="bg-white border border-gray-200/90 rounded-md p-6 shadow-2xs space-y-5">
            
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-[#20b2aa]">Form Registrasi Aset TIK Baru</h2>
                    <p class="text-[11px] text-gray-500 mt-0.5">Daftarkan aset TIK instansi dengan fitur pengisian & kalkulasi otomatis standar BSSN</p>
                </div>
                <button type="button" onclick="checkBack()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-3.5 rounded text-xs border border-gray-300 transition cursor-pointer">
                    Kembali
                </button>
            </div>

            <div id="draftNotice" class="hidden p-3 bg-gray-50 border border-gray-200 text-gray-700 text-xs rounded flex items-center justify-between">
                <span>Draf isian form sebelumnya telah dipulihkan otomatis dari memori lokal browser.</span>
                <button type="button" onclick="clearDraftData()" class="text-xs font-bold text-red-600 hover:underline cursor-pointer">Bersihkan Draf</button>
            </div>

            @if ($errors->any())
                <div class="p-3 bg-red-50 border border-red-200 text-red-900 text-xs rounded font-medium">
                    <p class="font-bold mb-1">Gagal menyimpan data. Silakan periksa kembali:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="createAssetForm" action="{{ route('assets.store') }}" method="POST" class="space-y-4 text-xs text-gray-700">
                @csrf
                
                <div>
                    <label for="klasifikasi" class="block font-bold mb-1 text-gray-700">Klasifikasi Aset: <span class="text-red-500">*</span></label>
                    <select name="klasifikasi" id="klasifikasi" onchange="pilihFormSpesifikasi(); toggleLokasiAset(); triggerDebouncedAutoSave();" required class="searchable-select w-full" placeholder="-- Pilih Klasifikasi Aset --">
                        <option value="">-- Pilih Klasifikasi Aset --</option>
                        <option value="Perangkat Keras">Perangkat Keras (Hardware)</option>
                        <option value="Perangkat Lunak">Perangkat Lunak (Software)</option>
                        <option value="Data & Informasi">Data & Informasi</option>
                        <option value="Sarana Pendukung">Sarana Pendukung</option>
                        <option value="SDM & Pihak Ketiga">SDM & Pihak Ketiga</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="kode_aset" class="block font-bold mb-1 text-gray-700">Kode Aset (Otomatis Sistem):</label>
                        <input type="text" name="kode_aset" id="kode_aset" placeholder="Pilih klasifikasi terlebih dahulu..." required readonly class="w-full rounded border border-gray-300 p-2 bg-gray-100 text-gray-500 font-mono font-bold focus:outline-none cursor-not-allowed">
                    </div>

                    <div>
                        <label for="sub_klasifikasi" class="block font-bold mb-1 text-gray-700">Sub-Klasifikasi Aset: <span class="text-red-500">*</span></label>
                        <select name="sub_klasifikasi" id="sub_klasifikasi" required class="searchable-select w-full" placeholder="-- Pilih Sub-Klasifikasi --">
                            <option value="">-- Pilih Sub-Klasifikasi --</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="nama_aset" id="label_nama_aset" class="block font-bold mb-1 text-gray-700">Nama Aset: <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_aset" id="nama_aset" placeholder="Masukkan nama aset atau personil..." required class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div id="wrapper_pemilik_aset">
                        <label for="pemilik_aset" class="block font-bold mb-1 text-gray-700">Pemilik Aset (OPD / Unit Kerja): <span class="text-red-500">*</span></label>
                        <input type="text" name="pemilik_aset" id="pemilik_aset" value="{{ old('pemilik_aset', auth()->user()->role === 'admin' ? 'Dinas Komunikasi dan Informatika' : auth()->user()->name) }}" placeholder="Contoh: Diskominfo" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                    </div>

                    <div id="container_lokasi_aset">
                        <label for="lokasi_aset" class="block font-bold mb-1 text-gray-700">Lokasi Keberadaan Aset: <span class="text-red-500">*</span></label>
                        <input type="text" name="lokasi_aset" id="lokasi_aset" value="{{ old('lokasi_aset') }}" placeholder="Contoh: Ruang Data Center Lt. 2" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                    </div>
                </div>

                <!-- ROW STATUS KONDISI, TAHUN PENGADAAN & TANGGAL MULAI DIGUNAKAN -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4" id="row_lifecycle_info">
                    <div id="wrapper_status_kondisi">
                        <label for="status_kondisi" class="block font-bold mb-1 text-gray-700">Status Kondisi: <span class="text-red-500">*</span></label>
                        <select name="status_kondisi" id="status_kondisi" onchange="triggerDebouncedAutoSave()" class="searchable-select w-full" placeholder="-- Pilih Status Kondisi --">
                            <option value="">-- Pilih Status Kondisi --</option>
                        </select>
                    </div>

                    <div id="wrapper_tahun">
                        <label for="tahun" class="block font-bold mb-1 text-gray-700">Tahun Pengadaan / Rilis: <span class="text-red-500">*</span></label>
                        <input type="number" name="tahun" id="tahun" value="{{ old('tahun', date('Y')) }}" placeholder="Contoh: 2026" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                    </div>

                    <div id="wrapper_tanggal_mulai">
                        <label for="tanggal_mulai_digunakan" class="block font-bold mb-1 text-gray-700">Tanggal Mulai Digunakan:</label>
                        <input type="date" name="tanggal_mulai_digunakan" id="tanggal_mulai_digunakan" value="{{ old('tanggal_mulai_digunakan') }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        <p class="text-[10px] text-gray-400 mt-0.5">Kosongkan jika masih di gudang / belum dipakai.</p>
                    </div>
                </div>

                <!-- 1. SPESIFIKASI PERANGKAT KERAS -->
                <div id="form_perangkat_keras" class="hidden border border-gray-200 rounded p-4 space-y-4 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#20b2aa]">Spesifikasi Teknis Perangkat Keras</h4>
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Kategori Keamanan Fisik (Excel 2026):</label>
                        <select name="param_kategori_fisik" id="param_kategori_fisik_hw" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                            <option value="Umum">Aset Umum / Non-Esensial (Kritikalitas: Rendah)</option>
                            <option value="Operasional">Aset Operasional Utama (Kritikalitas: Sedang)</option>
                            <option value="Strategis">Aset Strategis / Vital (Kritikalitas: Tinggi)</option>
                        </select>
                    </div>
                    <div>
                        <label for="spesifikasi_hardware" class="block font-bold mb-1 text-gray-700">Detail Hardware (Merk, Tipe, CPU/RAM/Storage):</label>
                        <textarea name="spesifikasi_hardware" id="spesifikasi_hardware" rows="2" placeholder="Tuliskan spesifikasi detail perangkat..." class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none"></textarea>
                    </div>
                </div>

                <!-- 2. SPESIFIKASI PERANGKAT LUNAK -->
                <div id="form_perangkat_lunak" class="hidden border border-gray-200 rounded p-4 space-y-4 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#20b2aa]">Atribut Aplikasi & Sistem Elektronik (BSSN No. 8/2020)</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Kategori Sistem Elektronik (BSSN):</label>
                            <select name="param_kategori_se" id="param_kategori_se" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                                <option value="Rendah">Sistem Elektronik Rendah / Publik (Kritikalitas: Rendah)</option>
                                <option value="Tinggi">Sistem Elektronik Tinggi (Kritikalitas: Sedang)</option>
                                <option value="Strategis">Sistem Elektronik Strategis (Kritikalitas: Tinggi)</option>
                            </select>
                        </div>
                        <div>
                            <label for="platform_aplikasi_se" class="block font-bold mb-1 text-gray-700">Akses Jaringan (Auto-detect):</label>
                            <select name="platform_aplikasi" id="platform_aplikasi_se" onchange="triggerDebouncedAutoSave()" class="searchable-select w-full">
                                <option value="Publik">Jaringan Publik (Internet Terbuka)</option>
                                <option value="Internal">Jaringan Internal (Intranet)</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="url_aplikasi" class="block font-bold mb-1 text-gray-700">URL / Domain Aplikasi:</label>
                            <input type="text" name="url_aplikasi" id="url_aplikasi" placeholder="Contoh: https://spbe.kedirikota.go.id" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                        <div>
                            <label for="ip_address" class="block font-bold mb-1 text-gray-700">IP Address Server:</label>
                            <input type="text" name="ip_address" id="ip_address" placeholder="Contoh: 103.25.10.12" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="platform_software_create" class="block font-bold mb-1 text-gray-700">Platform Arsitektur:</label>
                            <input type="text" name="platform_aplikasi" id="platform_software_create" placeholder="Contoh: Web Portal / Mobile App" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                        <div>
                            <label for="os_server_create" class="block font-bold mb-1 text-gray-700">Sistem Operasi Server:</label>
                            <input type="text" name="os_server" id="os_server_create" placeholder="Contoh: Ubuntu Server 22.04 LTS" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                        <div>
                            <label for="nomor_dokumen_dc_create" class="block font-bold mb-1 text-gray-700">Lokasi Data Center / Hosting:</label>
                            <input type="text" name="nomor_dokumen" id="nomor_dokumen_dc_create" value="Data Center Diskominfo" placeholder="Contoh: Data Center Diskominfo" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label for="format_penyimpanan_pic_create" class="block font-bold mb-1 text-gray-700">Kontak PIC Pengelola:</label>
                        <input type="text" name="format_penyimpanan" id="format_penyimpanan_pic_create" placeholder="Contoh: Tim TI Diskominfo (0812xxxx)" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                    </div>
                    <div>
                        <label for="uraian_aplikasi" class="block font-bold mb-1 text-gray-700">Deskripsi & Ruang Lingkup Aplikasi:</label>
                        <textarea name="spesifikasi_hardware" id="uraian_aplikasi" rows="2" placeholder="Jelaskan fungsionalitas utama aplikasi..." class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none"></textarea>
                    </div>
                </div>

                <!-- 3. PARAMETER DATA & INFORMASI -->
                <div id="form_data_informasi" class="hidden border border-gray-200 rounded p-4 space-y-4 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5 flex justify-between items-center">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#20b2aa]">Parameter Keamanan Data (CIA Triad: 3 - 9)</h4>
                        <span id="badge_total_cia" class="text-[11px] font-mono font-bold bg-white px-2 py-0.5 rounded border border-gray-300">Total Skor: 3</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Kerahasiaan (Confidentiality):</label>
                            <select name="param_c" id="param_kerahasiaan" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                                <option value="1">1 - Informasi Terbuka / Publik</option>
                                <option value="2">2 - Informasi Terbatas (Internal)</option>
                                <option value="3">3 - Informasi Strategis / Rahasia</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Integritas (Integrity):</label>
                            <select name="param_i" id="param_integritas" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                                <option value="1">1 - Data Penunjang Umum</option>
                                <option value="2">2 - Data Proses Administrasi</option>
                                <option value="3">3 - Data Vital Pengambilan Keputusan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Ketersediaan (Availability):</label>
                            <select name="param_a" id="param_ketersediaan" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                                <option value="1">1 - Akses Fleksibel / Non-Kritis</option>
                                <option value="2">2 - Akses Rutin Terjadwal</option>
                                <option value="3">3 - Akses Seketika (Real-time)</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="no_dokumen_data" class="block font-bold mb-1 text-gray-700">Nomor Dokumen / SK:</label>
                            <input type="text" name="nomor_dokumen" id="no_dokumen_data" placeholder="Contoh: SK/001/KOMINFO/2026" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                        <div>
                            <label for="format_penyimpanan_data" class="block font-bold mb-1 text-gray-700">Format Penyimpanan:</label>
                            <input type="text" name="format_penyimpanan" id="format_penyimpanan_data" placeholder="Contoh: Database Server (SQL/NoSQL)" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                        <div>
                            <label for="retensi_aset" class="block font-bold mb-1 text-gray-700">Masa Retensi Data:</label>
                            <input type="text" name="retensi_aset" id="retensi_aset" placeholder="Contoh: 5 Tahun" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- 4. SPESIFIKASI SARANA PENDUKUNG -->
                <div id="form_sarana_pendukung" class="hidden border border-gray-200 rounded p-4 space-y-4 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#20b2aa]">Spesifikasi Sarana Pendukung TIK</h4>
                    </div>
                    <div>
                        <label class="block font-bold mb-1 text-gray-700">Kategori Fasilitas (Excel 2026):</label>
                        <select name="param_kategori_sarana" id="param_kategori_fisik_sp" onchange="hitungKritikalitasAset(); triggerDebouncedAutoSave();" class="searchable-select w-full">
                            <option value="Umum">Fasilitas Pendukung Non-Esensial (Kritikalitas: Rendah)</option>
                            <option value="Operasional">Fasilitas Operasional Utama (Kritikalitas: Sedang)</option>
                            <option value="Strategis">Fasilitas Strategis / Vital (Kritikalitas: Tinggi)</option>
                        </select>
                    </div>
                    <div>
                        <label for="spesifikasi_sarana" class="block font-bold mb-1 text-gray-700">Detail Fasilitas (UPS, Genset, APAR, Sensor):</label>
                        <textarea name="spesifikasi_hardware" id="spesifikasi_sarana" rows="2" placeholder="Uraikan detail kapasitas dan merk fasilitas..." class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none"></textarea>
                    </div>
                </div>

                <!-- 5. PROFIL SDM / PIHAK KETIGA -->
                <div id="form_sdm_pihak_ketiga" class="hidden border border-gray-200 rounded p-4 space-y-4 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#20b2aa]">Profil SDM / Pihak Ketiga</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="kategori_sdm" class="block font-bold mb-1 text-gray-700">Status Personil:</label>
                            <select name="os_server" id="kategori_sdm" class="searchable-select w-full">
                                <option value="ASN">ASN / Pegawai Tetap Pemerintah</option>
                                <option value="PIHAK KETIGA">Pihak Ketiga (Vendor / Mitra Eksternal)</option>
                            </select>
                        </div>
                        <div>
                            <label for="nip_nib" class="block font-bold mb-1 text-gray-700">NIP / NIB Vendor:</label>
                            <input type="text" name="nomor_dokumen" id="nip_nib" placeholder="Masukkan NIP pegawai atau NIB perusahaan" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="unit_sdm" class="block font-bold mb-1 text-gray-700">Unit Kerja / Divisi:</label>
                            <input type="text" name="pemilik_aset" id="unit_sdm" value="Dinas Kominfo Kota Kediri" placeholder="Contoh: Dinas Kominfo / Tim Keamanan Informasi" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                        <div>
                            <label for="jabatan_sdm" class="block font-bold mb-1 text-gray-700">Jabatan / Peran Tanggung Jawab:</label>
                            <input type="text" name="format_penyimpanan" id="jabatan_sdm" placeholder="Contoh: Administrator Basis Data" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label for="tugas_sdm" class="block font-bold mb-1 text-gray-700">Tugas Utama Pengelolaan TIK:</label>
                        <input type="text" name="url_aplikasi" id="tugas_sdm" placeholder="Deskripsikan ruang lingkup tanggung jawab..." class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                    </div>
                </div>

                <!-- HASIL KALKULASI KRITIKALITAS OTOMATIS -->
                <div class="p-3.5 bg-gray-50 border border-gray-200 rounded">
                    <div class="flex justify-between items-center mb-1">
                        <label for="kritikalitas" class="block font-bold uppercase tracking-wide text-[10px] text-gray-700">Tingkat Kritikalitas Aset (Otomatis Terkalkulasi):</label>
                        <span id="badge_info_kalkulasi" class="text-[10px] text-gray-500 italic">Standar BSSN SPBE 2026</span>
                    </div>
                    <select name="kritikalitas" id="kritikalitas" required style="pointer-events: none;" tabindex="-1" class="w-full rounded border border-gray-300 p-2 font-bold text-gray-800 bg-white cursor-not-allowed">
                        <option value="Rendah">Rendah (Aset Umum)</option>
                        <option value="Sedang">Sedang (Aset Operasional Utama)</option>
                        <option value="Tinggi">Tinggi (Aset Strategis / Vital)</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                    <a href="{{ route('assets.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-4 rounded border border-gray-300 transition cursor-pointer">
                        Batal
                    </a>
                    <button type="button" onclick="openAssetSaveModal()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold py-1.5 px-4 rounded transition shadow-2xs cursor-pointer">
                        Simpan Registrasi Aset
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- MODAL SIMPAN -->
    <div id="assetSaveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">
                Konfirmasi Penyimpanan Aset
            </div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed">
                Apakah Anda yakin seluruh data registrasi aset TIK baru ini sudah diisi dengan benar dan siap disimpan?
            </div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeAssetSaveModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">
                    Batal
                </button>
                <button type="button" onclick="submitAssetForm()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold text-xs py-1.5 px-3 rounded transition cursor-pointer">
                    Ya, Simpan
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL BATAL -->
    <div id="assetBackModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">
                Konfirmasi Batal
            </div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed space-y-1">
                <p class="font-bold text-gray-900">Form registrasi telah diisi.</p>
                <p class="text-gray-500">Draf isian Anda telah disimpan otomatis. Yakin ingin kembali ke daftar aset?</p>
            </div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeBackModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">
                    Batal
                </button>
                <a href="{{ route('assets.index') }}" class="bg-slate-700 hover:bg-slate-800 text-white font-medium text-xs py-1.5 px-3 rounded text-center transition cursor-pointer">
                    Ya, Kembali
                </a>
            </div>
        </div>
    </div>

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
        $('.searchable-select').val(null).trigger('change');
        document.getElementById('draftNotice').classList.add('hidden');
        formDiisi = false;
        pilihFormSpesifikasi();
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
            triggerDebouncedAutoSave();
        });

        $('#sub_klasifikasi').on('change', function() {
            const sub = $(this).val();
            const kl = document.getElementById('klasifikasi').value;

            if (kl === 'Perangkat Keras') {
                if (sub === 'Server') {
                    $('#param_kategori_fisik_hw').val('Strategis').trigger('change');
                } else if (sub === 'PC/Laptop/Smartphone') {
                    $('#param_kategori_fisik_hw').val('Operasional').trigger('change');
                } else if (sub === 'Perangkat Jaringan (Network Device)' || sub === 'Perangkat Penyimpanan (Storage Device)') {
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
                } else if (sub === 'Formulir') {
                    $('#param_kerahasiaan').val('1').trigger('change');
                    $('#param_integritas').val('1').trigger('change');
                    $('#param_ketersediaan').val('1').trigger('change');
                    document.getElementById('format_penyimpanan_data').value = 'Formulir Digital/Fisik';
                    document.getElementById('retensi_aset').value = '2 Tahun';
                }
            } else if (kl === 'Perangkat Lunak') {
                if (sub === 'Aplikasi berbasis Website') {
                    document.getElementById('platform_software_create').value = 'Web Application (Laravel/PHP)';
                } else if (sub === 'Aplikasi berbasis Mobile') {
                    document.getElementById('platform_software_create').value = 'Mobile Application (Android/iOS)';
                } else if (sub === 'Sistem Operasi') {
                    document.getElementById('platform_software_create').value = 'OS Server Distribution';
                }
            } else if (kl === 'Sarana Pendukung') {
                if (sub === 'Support Appliance') {
                    $('#param_kategori_fisik_sp').val('Strategis').trigger('change');
                } else {
                    $('#param_kategori_fisik_sp').val('Operasional').trigger('change');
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
            
            if (badgeCIA) badgeCIA.innerText = `Total Skor CIA: ${score} / 9`;
            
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
            if (badgeInfo) badgeInfo.innerText = `Kategori SE: ${katSE} (Peraturan BSSN No.8/2020)`;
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
            labelNamaAset.innerText = (kl === 'SDM & Pihak Ketiga') ? 'Nama Personil / Vendor : *' : 'Nama Aset : *';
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
            inputKode.value = 'Sedang mengkalkulasi kode...';
            fetch(`/assets/generate-code/${encodeURIComponent(kl)}`)
                .then(response => response.json())
                .then(data => { if (data.kode_aset) inputKode.value = data.kode_aset; })
                .catch(error => { console.error('Gagal mengambil kode aset:', error); inputKode.value = ''; });
        } else {
            inputKode.value = '';
            inputKode.placeholder = 'Pilih klasifikasi terlebih dahulu...';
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

        if (dataSub[kl]) {
            dataSub[kl].forEach(s => { $(sub).append(new Option(s, s, false, false)); });
        }
        $(sub).trigger('change');

        $(stat).empty().append('<option value="">-- Pilih Status Kondisi --</option>');
        let options = ['Aktif / Layak', 'Kurang Layak', 'Rusak / Tidak Aktif'];
        if (kl === 'Data & Informasi') options = ['Draft', 'Sudah Disahkan'];
        else if (kl === 'Perangkat Lunak') options = ['Aktif', 'Tidak Aktif'];
        options.forEach(s => { $(stat).append(new Option(s, s, false, false)); });
        $(stat).trigger('change');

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