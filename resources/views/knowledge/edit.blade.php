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
                <span class="text-gray-400">Edit Data Aset ({{ $asset->kode_aset_km }})</span>
            </nav>
        </div>

        <div class="bg-white border border-gray-200/90 rounded-md p-6 shadow-2xs space-y-5">
            
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-[#00bfa5]">Edit Formulir Pengetahuan ({{ $asset->kode_aset_km }})</h2>
                </div>
                <button type="button" onclick="checkKMEditBack()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-3.5 rounded text-xs border border-gray-300 transition">
                    Kembali
                </button>
            </div>
            
            <form id="editKMForm" action="{{ route('knowledge.update', $asset->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs text-gray-700">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="jenis_pengetahuan" class="block font-bold mb-1 text-gray-700">Jenis Pengetahuan: <span class="text-red-500">*</span></label>
                        <select name="jenis_pengetahuan" id="jenis_pengetahuan" required class="searchable-select w-full">
                            <option value="Explicit" {{ old('jenis_pengetahuan', $asset->jenis_pengetahuan) == 'Explicit' ? 'selected' : '' }}>Explicit (SOP / Dokumen / Pedoman / Source Code)</option>
                            <option value="Tacit" {{ old('jenis_pengetahuan', $asset->jenis_pengetahuan) == 'Tacit' ? 'selected' : '' }}>Tacit (Keahlian / Pengalaman / Mentoring / Skill)</option>
                        </select>
                    </div>

                    <div>
                        <label for="kode_aset_km" class="block font-bold mb-1 text-gray-700">Kode ID Aset KM (Otomatis Sistem): <span class="text-red-500">*</span></label>
                        <input type="text" name="kode_aset_km" id="kode_aset_km" value="{{ old('kode_aset_km', $asset->kode_aset_km) }}" required readonly class="w-full rounded border border-gray-300 p-2 bg-gray-100 text-gray-500 font-mono font-bold focus:outline-none cursor-not-allowed">
                    </div>
                </div>

                <div>
                    <label for="nama_aset_pengetahuan" class="block font-bold mb-1 text-gray-700">Nama Aset Pengetahuan: <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_aset_pengetahuan" id="nama_aset_pengetahuan" value="{{ old('nama_aset_pengetahuan', $asset->nama_aset_pengetahuan) }}" required class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5] outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="kategori_pengetahuan" class="block font-bold mb-1 text-gray-700">Kategori Pengetahuan: <span class="text-red-500">*</span></label>
                        <select name="kategori_pengetahuan" id="kategori_pengetahuan" required class="searchable-select w-full">
                            @foreach(['Keamanan Informasi', 'Pengembang Aplikasi', 'Infrastruktur Jaringan', 'Infrastruktur Server', 'Tata Kelola & Kebijakan SPBE'] as $kat)
                                <option value="{{ $kat }}" {{ old('kategori_pengetahuan', $asset->kategori_pengetahuan) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="unit_pemilik" class="block font-bold mb-1 text-gray-700">Unit Pemilik (Owner): <span class="text-red-500">*</span></label>
                        <input type="text" name="unit_pemilik" id="unit_pemilik" value="{{ old('unit_pemilik', $asset->unit_pemilik) }}" required class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5] outline-none">
                    </div>
                </div>

                <div>
                    <label for="deskripsi_ringkas" class="block font-bold mb-1 text-gray-700">Deskripsi Ringkas:</label>
                    <textarea name="deskripsi_ringkas" id="deskripsi_ringkas" rows="3" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5] outline-none">{{ old('deskripsi_ringkas', $asset->deskripsi_ringkas) }}</textarea>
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
                                @if(isset($tikAssets))
                                    @foreach($tikAssets as $ast)
                                        <option value="{{ $ast->id }}" {{ old('asset_id', $asset->asset_id) == $ast->id ? 'selected' : '' }}>Aset TIK: {{ $ast->nama_aset }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div>
                            <label for="risk_id" class="block font-bold mb-1 text-gray-700">Ditautkan ke Risiko TIK:</label>
                            <select name="risk_id" id="risk_id" class="searchable-select w-full">
                                <option value="">-- Tidak Ditautkan (Dokumen Umum) --</option>
                                @if(isset($risks))
                                    @foreach($risks as $rsk)
                                        <option value="{{ $rsk->id }}" {{ old('risk_id', $asset->risk_id) == $rsk->id ? 'selected' : '' }}>Risiko TIK: {{ $rsk->kode_risiko }} - {{ $rsk->ancaman }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="media_format" class="block font-bold mb-1 text-gray-700">Media / Format Berkas:</label>
                        <input type="text" name="media_format" id="media_format" value="{{ old('media_format', $asset->media_format) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5] outline-none">
                    </div>

                    <div>
                        <label for="tingkat_aksesibilitas" class="block font-bold mb-1 text-gray-700">Tingkat Aksesibilitas:</label>
                        <select name="tingkat_aksesibilitas" id="tingkat_aksesibilitas" class="searchable-select w-full">
                            <option value="Internal" {{ old('tingkat_aksesibilitas', $asset->tingkat_aksesibilitas) == 'Internal' ? 'selected' : '' }}>Internal (Seluruh Pegawai TIK)</option>
                            <option value="Terbatas (Developer)" {{ old('tingkat_aksesibilitas', $asset->tingkat_aksesibilitas) == 'Terbatas (Developer)' ? 'selected' : '' }}>Terbatas (Developer / Spesifik)</option>
                            <option value="Publik" {{ old('tingkat_aksesibilitas', $asset->tingkat_aksesibilitas) == 'Publik' ? 'selected' : '' }}>Publik (Terbuka Umum)</option>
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
                        <input type="text" name="lokasi_link_repositori" id="lokasi_link_repositori" value="{{ old('lokasi_link_repositori', $asset->lokasi_link_repositori) }}" class="w-full rounded border border-gray-300 p-2 focus:border-[#00bfa5] outline-none">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                    <button type="button" onclick="checkKMEditBack()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-4 rounded border border-gray-300 transition">
                        Batal
                    </button>
                    <button type="button" onclick="openKMEditSaveModal()" class="bg-[#00bfa5] hover:bg-[#00a892] text-white font-semibold py-1.5 px-4 rounded transition shadow-2xs">
                        Perbarui Data Pengetahuan
                    </button>
                </div>
            </form>

        </div>
    </div>

    <div id="kmEditSaveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">
                Konfirmasi Pembaruan Data
            </div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed">
                Apakah Anda yakin perubahan data aset pengetahuan <strong class="text-gray-900">{{ $asset->kode_aset_km }}</strong> ini sudah benar dan siap diperbarui?
            </div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeKMEditSaveModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">
                    Batal
                </button>
                <button type="button" onclick="submitKMEditForm()" class="bg-[#00bfa5] hover:bg-[#00a892] text-white font-semibold text-xs py-1.5 px-3 rounded transition cursor-pointer">
                    Ya, Perbarui
                </button>
            </div>
        </div>
    </div>

    <div id="kmEditBackModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">
                Konfirmasi Batal
            </div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed space-y-1">
                <p class="font-bold text-gray-900">Perubahan data belum disimpan.</p>
                <p class="text-gray-500">Apakah Anda yakin ingin keluar dari halaman edit tanpa menyimpan perubahan?</p>
            </div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeKMEditBackModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">
                    Batal
                </button>
                <a href="{{ route('knowledge.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-medium text-xs py-1.5 px-3 rounded text-center transition">
                    Ya, Batalkan
                </a>
            </div>
        </div>
    </div>

    <script>
    let kmEditDiubah = false;
    document.getElementById('editKMForm').addEventListener('input', () => kmEditDiubah = true);

    function checkKMEditBack() {
        if (kmEditDiubah) {
            document.getElementById('kmEditBackModal').classList.remove('hidden');
        } else {
            window.location.href = "{{ route('knowledge.index') }}";
        }
    }
    function closeKMEditBackModal() { document.getElementById('kmEditBackModal').classList.add('hidden'); }

    function openKMEditSaveModal() {
        const f = document.getElementById('editKMForm');
        if (f.checkValidity()) {
            document.getElementById('kmEditSaveModal').classList.remove('hidden');
        } else {
            f.reportValidity();
        }
    }
    function closeKMEditSaveModal() { document.getElementById('kmEditSaveModal').classList.add('hidden'); }
    function submitKMEditForm() { document.getElementById('editKMForm').submit(); }

    $(document).ready(function() {
        $('.searchable-select').select2({
            width: '100%',
            placeholder: function(){
                return $(this).attr('placeholder') || "-- Pilih Data --";
            },
            allowClear: false
        });

        const kodeAwalKM = "{{ $asset->kode_aset_km }}";
        const jenisAwalKM = "{{ $asset->jenis_pengetahuan }}";

        $('#jenis_pengetahuan').on('change', function() {
            kmEditDiubah = true;
            const jenisType = $(this).val();
            const inputKodeKM = $('#kode_aset_km');

            if (jenisType === jenisAwalKM) {
                inputKodeKM.val(kodeAwalKM);
                return;
            }

            if (jenisType) {
                inputKodeKM.val('Mengubah kode...');

                fetch(`/knowledge/generate-code/${jenisType}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.kode_aset_km) {
                            inputKodeKM.val(data.kode_aset_km);
                        }
                    })
                    .catch(error => {
                        console.error('Error Fetch API KM Edit:', error);
                        inputKodeKM.val(kodeAwalKM);
                    });
            }
        });

        $('.searchable-select').on('change', function() {
            kmEditDiubah = true;
        });

        window.addEventListener('scroll', function() {
            if ($('.select2-container--open').length > 0) {
                $('.searchable-select').select2('close');
            }
        }, { passive: true });
    });
    </script>
</x-app-layout>