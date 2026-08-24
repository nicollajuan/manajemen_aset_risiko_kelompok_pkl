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
            <h1 class="text-xl font-bold text-[#159a48] tracking-tight">Sistem Informasi Manajemen Pengetahuan</h1>
            <nav class="flex text-xs text-gray-500 gap-2 mt-2 bg-white px-4 py-2.5 rounded-md border border-gray-200/80 shadow-2xs">
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l1.293 1.293a1 1 0 001.414-1.414l-7-7z"/></svg> 
                    PORTAL
                </span>
                <span>/</span>
                <a href="{{ route('knowledge.index') }}" class="hover:underline">Manajemen Pengetahuan</a>
                <span>/</span>
                <span class="text-gray-400">Entri Aset Pengetahuan Baru</span>
            </nav>
        </div>

        <div class="bg-white border border-gray-200/90 rounded-md p-6 shadow-2xs space-y-5">
            
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-[#00bfa5]">Form Entri Aset Pengetahuan Baru</h2>
                    <p class="text-[11px] text-gray-500 mt-0.5">Dokumentasikan pengetahuan Tacit atau Explicit untuk mendukung keberlanjutan SPBE</p>
                </div>
                <button type="button" onclick="checkKMBack()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-3.5 rounded text-xs border border-gray-300 transition">
                    Kembali
                </button>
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

            <form id="createKMForm" action="{{ route('knowledge.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs text-gray-700">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="jenis_pengetahuan" class="block font-bold mb-1 text-gray-700">Jenis Pengetahuan: <span class="text-red-500">*</span></label>
                        <select name="jenis_pengetahuan" id="jenis_pengetahuan" required class="searchable-select w-full" placeholder="-- Pilih Jenis Pengetahuan --">
                            <option value="">-- Pilih Jenis Pengetahuan --</option>
                            <option value="Explicit">Explicit (SOP / Dokumen / Pedoman / Source Code)</option>
                            <option value="Tacit">Tacit (Keahlian / Pengalaman / Mentoring / Skill)</option>
                        </select>
                    </div>

                    <div>
                        <label for="kode_aset_km" class="block font-bold mb-1 text-gray-700">Kode ID Aset KM (Otomatis Sistem): <span class="text-red-500">*</span></label>
                        <input type="text" name="kode_aset_km" id="kode_aset_km" placeholder="Pilih jenis pengetahuan terlebih dahulu..." required readonly class="w-full rounded border border-gray-300 p-2 bg-gray-100 text-gray-500 font-mono font-bold focus:outline-none cursor-not-allowed">
                    </div>
                </div>

                <div>
                    <label for="nama_aset_pengetahuan" class="block font-bold mb-1 text-gray-700">Nama Aset Pengetahuan: <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_aset_pengetahuan" id="nama_aset_pengetahuan" placeholder="Masukkan judul/nama pengetahuan..." required class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5] outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="kategori_pengetahuan" class="block font-bold mb-1 text-gray-700">Kategori Pengetahuan: <span class="text-red-500">*</span></label>
                        <select name="kategori_pengetahuan" id="kategori_pengetahuan" required class="searchable-select w-full">
                            <option value="Keamanan Informasi">Keamanan Informasi</option>
                            <option value="Pengembang Aplikasi">Pengembang Aplikasi</option>
                            <option value="Infrastruktur Jaringan">Infrastruktur Jaringan</option>
                            <option value="Infrastruktur Server">Infrastruktur Server</option>
                            <option value="Tata Kelola & Kebijakan SPBE">Tata Kelola & Kebijakan SPBE</option>
                        </select>
                    </div>

                    <div>
                        <label for="unit_pemilik" class="block font-bold mb-1 text-gray-700">Unit Pemilik (Owner): <span class="text-red-500">*</span></label>
                        <input type="text" name="unit_pemilik" id="unit_pemilik" placeholder="Contoh: Subbagian TIK / Seksi Aplikasi" required class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5] outline-none">
                    </div>
                </div>

                <div>
                    <label for="deskripsi_ringkas" class="block font-bold mb-1 text-gray-700">Deskripsi Ringkas:</label>
                    <textarea name="deskripsi_ringkas" id="deskripsi_ringkas" rows="3" placeholder="Uraian singkat isi pengetahuan..." class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5] outline-none"></textarea>
                </div>

                <div class="border border-gray-200 rounded-md p-4 space-y-3 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#00bfa5]">Korelasi Integrasi Sistem SPBE</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="asset_id" class="block font-bold mb-1 text-gray-700">Ditautkan ke Aset TIK:</label>
                            <select name="asset_id" id="asset_id" class="searchable-select w-full">
                                <option value="">-- Tidak Ditautkan (Dokumen Umum) --</option>
                                @foreach($tikAssets as $ast)
                                    <option value="{{ $ast->id }}">Aset TIK: {{ $ast->nama_aset }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="risk_id" class="block font-bold mb-1 text-gray-700">Ditautkan ke Risiko TIK:</label>
                            <select name="risk_id" id="risk_id" class="searchable-select w-full">
                                <option value="">-- Tidak Ditautkan (Dokumen Umum) --</option>
                                @foreach($risks as $rsk)
                                    <option value="{{ $rsk->id }}">Risiko TIK: {{ $rsk->kode_risiko }} - {{ $rsk->ancaman }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="media_format" class="block font-bold mb-1 text-gray-700">Media / Format Berkas:</label>
                        <input type="text" name="media_format" id="media_format" placeholder="Contoh: PDF / Video Mentoring / Wiki" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5] outline-none">
                    </div>

                    <div>
                        <label for="tingkat_aksesibilitas" class="block font-bold mb-1 text-gray-700">Tingkat Aksesibilitas:</label>
                        <select name="tingkat_aksesibilitas" id="tingkat_aksesibilitas" class="searchable-select w-full">
                            <option value="Internal">Internal (Seluruh Pegawai TIK)</option>
                            <option value="Terbatas (Developer)">Terbatas (Developer / Spesifik)</option>
                            <option value="Publik">Publik (Terbuka Umum)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="file_pengetahuan" class="block font-bold mb-1 text-gray-700">Unggah Berkas Dokumen:</label>
                        <input type="file" name="file_pengetahuan" id="file_pengetahuan" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" class="w-full text-xs text-gray-600 border border-gray-300 rounded p-1.5 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-xs file:bg-[#00bfa5] file:text-white hover:file:bg-[#00a892] cursor-pointer">
                    </div>

                    <div>
                        <label for="lokasi_link_repositori" class="block font-bold mb-1 text-gray-700">Link Repositori / Drive:</label>
                        <input type="text" name="lokasi_link_repositori" id="lokasi_link_repositori" placeholder="https://drive.google.com/..." class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5] outline-none">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                    <a href="{{ route('knowledge.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-4 rounded border border-gray-300 transition">
                        Batal
                    </a>
                    <button type="button" onclick="openKMSaveModal()" class="bg-[#00bfa5] hover:bg-[#00a892] text-white font-semibold py-1.5 px-4 rounded transition shadow-2xs">
                        Simpan Aset Pengetahuan
                    </button>
                </div>
            </form>

        </div>
    </div>

    <div id="kmSaveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">
                Konfirmasi Penyimpanan
            </div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed">
                Apakah Anda yakin data aset pengetahuan baru ini sudah diisi dengan benar dan siap disimpan?
            </div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeKMSaveModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">
                    Batal
                </button>
                <button type="button" onclick="submitKMForm()" class="bg-[#00bfa5] hover:bg-[#00a892] text-white font-semibold text-xs py-1.5 px-3 rounded transition cursor-pointer">
                    Ya, Simpan
                </button>
            </div>
        </div>
    </div>

    <div id="kmBackModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">
                Konfirmasi Batal
            </div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed space-y-1">
                <p class="font-bold text-gray-900">Formulir telah diisi.</p>
                <p class="text-gray-500">Apakah Anda yakin ingin kembali tanpa menyimpan perubahan?</p>
            </div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeKMBackModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">
                    Batal
                </button>
                <a href="{{ route('knowledge.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-medium text-xs py-1.5 px-3 rounded text-center transition">
                    Ya, Kembali
                </a>
            </div>
        </div>
    </div>

    <script>
    let kmFormDiisi = false;
    document.getElementById('createKMForm').addEventListener('input', () => kmFormDiisi = true);

    function checkKMBack() {
        if (kmFormDiisi) {
            document.getElementById('kmBackModal').classList.remove('hidden');
        } else {
            window.location.href = "{{ route('knowledge.index') }}";
        }
    }
    function closeKMBackModal() { document.getElementById('kmBackModal').classList.add('hidden'); }

    function openKMSaveModal() {
        const f = document.getElementById('createKMForm');
        if (f.checkValidity()) {
            document.getElementById('kmSaveModal').classList.remove('hidden');
        } else {
            f.reportValidity();
        }
    }
    function closeKMSaveModal() { document.getElementById('kmSaveModal').classList.add('hidden'); }
    function submitKMForm() { document.getElementById('createKMForm').submit(); }

    $(document).ready(function() {
        $('.searchable-select').select2({
            width: '100%',
            placeholder: function(){
                return $(this).attr('placeholder') || "-- Pilih Data --";
            },
            allowClear: false
        });

        $('#jenis_pengetahuan').on('change', function() {
            kmFormDiisi = true;
            const jenisType = $(this).val();
            const inputKodeKM = $('#kode_aset_km');

            if (jenisType) {
                inputKodeKM.val('Mengkalkulasi kode...');

                fetch(`/knowledge/generate-code/${jenisType}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.kode_aset_km) {
                            inputKodeKM.val(data.kode_aset_km);
                        }
                    })
                    .catch(error => {
                        console.error('Error Fetch API KM:', error);
                        inputKodeKM.val('');
                        inputKodeKM.attr('placeholder', 'Gagal memuat kode otomatis');
                    });
            } else {
                inputKodeKM.val('');
                inputKodeKM.placeholder = 'Pilih jenis pengetahuan terlebih dahulu...';
            }
        });

        window.addEventListener('scroll', function() {
            if ($('.select2-container--open').length > 0) {
                $('.searchable-select').select2('close');
            }
        }, { passive: true });
    });
    </script>
</x-app-layout>