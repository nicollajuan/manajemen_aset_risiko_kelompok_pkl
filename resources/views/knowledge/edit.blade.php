<x-app-layout>
    <style>
        .win11-card {
            background-color: #ffffff !important;
            border: 1px solid #e5e5e5 !important;
            border-radius: 8px !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02), 0 1px 2px rgba(0, 0, 0, 0.03) !important;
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

        .btn-win11-action {
            background-color: #ffffff !important;
            border: 1px solid #d1d1d1 !important;
            color: #1a1a1a !important;
            border-radius: 4px !important;
            font-size: 0.8125rem !important;
            font-weight: 500 !important;
            padding: 5px 14px !important;
            transition: all 0.15s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }

        .btn-win11-action:hover {
            background-color: #f5f5f5 !important;
            border-color: #a6a6a6 !important;
        }

        .btn-win11-primary {
            background-color: #005fb8 !important;
            border: 1px solid #005fb8 !important;
            color: #ffffff !important;
            border-radius: 4px !important;
            font-size: 0.8125rem !important;
            font-weight: 600 !important;
            padding: 5px 16px !important;
            transition: all 0.15s ease !important;
        }

        .btn-win11-primary:hover {
            background-color: #004e96 !important;
        }

        .select2-container--default .select2-selection--single {
            height: 34px !important;
            border: 1px solid #8a8a8a !important;
            border-bottom: 1px solid #646464 !important;
            border-radius: 4px !important;
            background: #ffffff !important;
            display: flex !important;
            align-items: center !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px !important;
            font-size: 0.8125rem !important;
            color: #1a1a1a !important;
            padding-left: 10px !important;
        }

        .select2-dropdown {
            border: 1px solid #d1d1d1 !important;
            border-radius: 6px !important;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1) !important;
            font-size: 0.8125rem !important;
            z-index: 9999 !important;
        }
    </style>

    <div class="max-w-7xl mx-auto space-y-4 px-2 sm:px-4 py-2">
        
        <!-- HEADER & BREADCRUMB -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-[#14b8a6] tracking-tight">Manajemen Pengetahuan</h1>
                <nav class="flex text-xs text-gray-500 gap-1.5 mt-1.5 items-center bg-white px-3 py-1.5 rounded border border-[#e5e5e5] w-fit">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#005fb8] transition">Portal</a>
                    <span class="text-gray-300">&gt;</span>
                    <a href="{{ route('knowledge.index') }}" class="hover:text-[#005fb8] transition">Knowledge Base</a>
                    <span class="text-gray-300">&gt;</span>
                    <span class="text-gray-700 font-semibold">Edit ({{ $asset->kode_aset_km }})</span>
                </nav>
            </div>
            <button type="button" onclick="checkKMEditBack()" class="btn-win11-action cursor-pointer">
                ← Kembali
            </button>
        </div>

        <!-- MAIN FORM CARD (VERTIKAL LAYOUT) -->
        <div class="win11-card p-6 space-y-6">
            
            <div class="border-b border-gray-100 pb-3 flex justify-between items-center">
                <div>
                    <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                        <span>✏️</span> Edit Formulir Pengetahuan ({{ $asset->kode_aset_km }})
                    </h2>
                    <p class="text-[11px] text-gray-500 mt-0.5">Perbarui data pengetahuan di bawah ini secara vertikal.</p>
                </div>
            </div>
            
            <form id="editKMForm" action="{{ route('knowledge.update', $asset->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- SECTION 1: INFORMASI UMUM PENGETAHUAN (VERTIKAL FULL-WIDTH) -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-gray-100 pb-2 flex items-center gap-2">
                        <span class="w-5 h-5 bg-[#005fb8] text-white rounded-full inline-flex items-center justify-center text-[10px]">1</span>
                        Informasi Umum Pengetahuan
                    </h3>

                    <!-- Field 1: Jenis Pengetahuan -->
                    <div>
                        <label for="jenis_pengetahuan" class="block text-xs font-bold text-gray-800 mb-1">Jenis Pengetahuan <span class="text-red-500">*</span></label>
                        <select name="jenis_pengetahuan" id="jenis_pengetahuan" required class="searchable-select w-full">
                            <option value="Explicit" {{ old('jenis_pengetahuan', $asset->jenis_pengetahuan) == 'Explicit' ? 'selected' : '' }}>Explicit (SOP / Dokumen / Pedoman / Source Code / Panduan)</option>
                            <option value="Tacit" {{ old('jenis_pengetahuan', $asset->jenis_pengetahuan) == 'Tacit' ? 'selected' : '' }}>Tacit (Keahlian / Pengalaman / Mentoring / Skill)</option>
                        </select>
                    </div>

                    <!-- Field 2: Kode ID Aset -->
                    <div>
                        <label for="kode_aset_km" class="block text-xs font-bold text-gray-800 mb-1">Kode ID Aset (Otomatis Sistem) <span class="text-red-500">*</span></label>
                        <input type="text" name="kode_aset_km" id="kode_aset_km" value="{{ old('kode_aset_km', $asset->kode_aset_km) }}" required readonly class="win11-input w-full p-2 bg-gray-100 font-mono font-bold text-gray-700 cursor-not-allowed">
                    </div>

                    <!-- Field 3: Nama / Judul -->
                    <div>
                        <label for="nama_aset_pengetahuan" class="block text-xs font-bold text-gray-800 mb-1">Nama / Judul Aset Pengetahuan <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_aset_pengetahuan" id="nama_aset_pengetahuan" value="{{ old('nama_aset_pengetahuan', $asset->nama_aset_pengetahuan) }}" required class="win11-input w-full p-2">
                    </div>

                    <!-- Field 4: Kategori Pengetahuan -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label for="kategori_pengetahuan" class="block text-xs font-bold text-gray-800">Kategori Pengetahuan <span class="text-red-500">*</span></label>
                            <span class="text-[11px] text-[#005fb8] italic">Bisa pilih/ketik kustom</span>
                        </div>
                        <select name="kategori_pengetahuan" id="kategori_pengetahuan" required class="taggable-select w-full">
                            @php
                                $categories = [
                                    'Keamanan Informasi', 'Pengembang Aplikasi', 'Infrastruktur Jaringan',
                                    'Infrastruktur Server', 'Tata Kelola & Kebijakan SPBE', 'Literasi & Security Awareness',
                                    'Modul Pelatihan & Workshop', 'Troubleshooting & Maintenance'
                                ];
                                if (!in_array($asset->kategori_pengetahuan, $categories) && !empty($asset->kategori_pengetahuan)) {
                                    $categories[] =$asset->kategori_pengetahuan;
                                }
                            @endphp
                            @foreach($categories as $kat)
                                <option value="{{ $kat }}" {{ old('kategori_pengetahuan', $asset->kategori_pengetahuan) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Field 5: Tipe / Format Literasi -->
                    <div>
                        <label for="tipe_literasi" class="block text-xs font-bold text-gray-800 mb-1">Tipe / Format Literasi</label>
                        <select name="tipe_literasi" id="tipe_literasi" class="searchable-select w-full">
                            @php
                                $tipeList = [
                                    'Standar Operasional (SOP)' => 'Standar Operasional Prosedur (SOP)',
                                    'Panduan Teknis (Manual Guide)' => 'Panduan Teknis (Manual Guide)',
                                    'Materi Literasi & Awareness' => 'Materi Literasi & Awareness Pegawai',
                                    'Video Rekaman Pembelajaran' => 'Video Rekaman Pembelajaran / Mentoring',
                                    'Dokumen Regulasi / Kebijakan' => 'Dokumen Regulasi / Kebijakan SPBE',
                                    'Catatan Solusi Insiden' => 'Catatan Solusi Insiden (Knowledge Base)'
                                ];
                            @endphp
                            @foreach($tipeList as $val =>$text)
                                <option value="{{ $val }}" {{ old('tipe_literasi', $asset->tipe_literasi ?? '') == $val ? 'selected' : '' }}>{{ $text }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Field 6: Unit Pemilik -->
                    <div>
                        <label for="unit_pemilik" class="block text-xs font-bold text-gray-800 mb-1">Unit Pemilik (Owner) <span class="text-red-500">*</span></label>
                        <input type="text" name="unit_pemilik" id="unit_pemilik" value="{{ old('unit_pemilik', $asset->unit_pemilik) }}" required class="win11-input w-full p-2">
                    </div>

                    <!-- Field 7: Deskripsi / Uraian -->
                    <div>
                        <label for="deskripsi_ringkas" class="block text-xs font-bold text-gray-800 mb-1">Deskripsi / Uraian Pokok Bahasan</label>
                        <textarea name="deskripsi_ringkas" id="deskripsi_ringkas" rows="3" class="win11-input w-full p-2">{{ old('deskripsi_ringkas', $asset->deskripsi_ringkas) }}</textarea>
                    </div>
                </div>

                <!-- SECTION 2: INTEGRASI & KORELASI SPBE (VERTIKAL FULL-WIDTH) -->
                <div class="space-y-4 pt-2">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-gray-100 pb-2 flex items-center gap-2">
                        <span class="w-5 h-5 bg-[#005fb8] text-white rounded-full inline-flex items-center justify-center text-[10px]">2</span>
                        Korelasi Integrasi Sistem SPBE
                    </h3>

                    <div class="p-4 bg-gray-50 border border-gray-200 rounded-[6px] space-y-4">
                        <div>
                            <label for="asset_id" class="block text-xs font-bold text-gray-800 mb-1">Ditautkan ke Aset TIK</label>
                            <select name="asset_id" id="asset_id" class="searchable-select w-full">
                                <option value="">-- Tidak Ditautkan (Dokumen/Literasi Umum) --</option>
                                @if(isset($tikAssets))
                                    @foreach($tikAssets as $ast)
                                        <option value="{{ $ast->id }}" {{ old('asset_id', $asset->asset_id) ==$ast->id ? 'selected' : '' }}>Aset TIK: [{{ $ast->kode_aset ?? 'AST' }}] {{ $ast->nama_aset }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div>
                            <label for="risk_id" class="block text-xs font-bold text-gray-800 mb-1">Ditautkan ke Penanganan Risiko</label>
                            <select name="risk_id" id="risk_id" class="searchable-select w-full">
                                <option value="">-- Tidak Ditautkan (Dokumen/Literasi Umum) --</option>
                                @if(isset($risks))
                                    @foreach($risks as $rsk)
                                        <option value="{{ $rsk->id }}" {{ old('risk_id', $asset->risk_id) ==$rsk->id ? 'selected' : '' }}>Risiko TIK: {{ $rsk->kode_risiko }} - {{$rsk->ancaman }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: SIKLUS HIDUP & RETENSI (VERTIKAL FULL-WIDTH) -->
                <div class="space-y-4 pt-2">
                    <h3 class="text-xs font-bold text-amber-800 uppercase tracking-wider border-b border-amber-100 pb-2 flex items-center gap-2">
                        <span class="w-5 h-5 bg-amber-500 text-white rounded-full inline-flex items-center justify-center text-[10px]">3</span>
                        Siklus Hidup & Kebijakan Pemusnahan
                    </h3>
                    
                    <div class="p-4 bg-amber-50/50 border border-amber-200 rounded-[6px] space-y-4">
                        <div>
                            <label for="masa_retensi_km" class="block text-xs font-bold text-gray-800 mb-1">Masa Berlaku / Retensi Dokumen</label>
                            <input type="text" name="masa_retensi_km" id="masa_retensi_km" value="{{ old('masa_retensi_km', $asset->masa_retensi_km ?? '3 Tahun') }}" placeholder="Contoh: 1 Tahun / 3 Tahun / Permanen" class="win11-input w-full p-2">
                        </div>

                        <div>
                            <label for="tindakan_akhir_retensi" class="block text-xs font-bold text-gray-800 mb-1">Tindakan Akhir Masa Retensi</label>
                            <select name="tindakan_akhir_retensi" id="tindakan_akhir_retensi" class="searchable-select w-full">
                                @php
                                    $retensiList = [
                                        'Kaji Ulang & Perbarui Versi' => 'Kaji Ulang & Perbarui Versi (Review berkala)',
                                        'Diarsipkan Permanen' => 'Diarsipkan Permanen (Arsip Statis)',
                                        'Dimusnahkan / Dihancurkan' => 'Pemusnahan Berkas Permanen (Hard Delete)'
                                    ];
                                @endphp
                                @foreach($retensiList as $val =>$text)
                                    <option value="{{ $val }}" {{ old('tindakan_akhir_retensi', $asset->tindakan_akhir_retensi ?? '') == $val ? 'selected' : '' }}>{{ $text }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- SECTION 4: BERKAS MEDIA & AKSESIBILITAS (VERTIKAL FULL-WIDTH) -->
                <div class="space-y-4 pt-2">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-gray-100 pb-2 flex items-center gap-2">
                        <span class="w-5 h-5 bg-[#005fb8] text-white rounded-full inline-flex items-center justify-center text-[10px]">4</span>
                        Berkas Media & Aksesibilitas
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label for="media_format" class="block text-xs font-bold text-gray-800">Media / Format Berkas</label>
                                <span class="text-[11px] text-[#005fb8] italic">Bisa pilih/ketik kustom</span>
                            </div>
                            <select name="media_format" id="media_format" class="taggable-select w-full">
                                @php
                                    $formats = [
                                        'PDF Document', 'Dokumen Word / Office', 'Video Mentoring / MP4',
                                        'Wiki / Artikel Online', 'Source Code / Script Git', 'Slide Presentasi'
                                    ];
                                    if (!in_array($asset->media_format, $formats) && !empty($asset->media_format)) {
                                        $formats[] =$asset->media_format;
                                    }
                                @endphp
                                @foreach($formats as $fmt)
                                    <option value="{{ $fmt }}" {{ old('media_format', $asset->media_format) == $fmt ? 'selected' : '' }}>{{ $fmt }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="tingkat_aksesibilitas" class="block text-xs font-bold text-gray-800 mb-1">Tingkat Aksesibilitas</label>
                            <select name="tingkat_aksesibilitas" id="tingkat_aksesibilitas" class="searchable-select w-full">
                                <option value="Internal" {{ old('tingkat_aksesibilitas', $asset->tingkat_aksesibilitas) == 'Internal' ? 'selected' : '' }}>Internal (Seluruh Pegawai Instansi)</option>
                                <option value="Terbatas (Developer / Tim IT)" {{ old('tingkat_aksesibilitas', $asset->tingkat_aksesibilitas) == 'Terbatas (Developer / Tim IT)' ? 'selected' : '' }}>Terbatas (Developer / Tim IT)</option>
                                <option value="Publik" {{ old('tingkat_aksesibilitas', $asset->tingkat_aksesibilitas) == 'Publik' ? 'selected' : '' }}>Publik (Terbuka Umum / OPD Lain)</option>
                            </select>
                        </div>

                        <div>
                            <label for="file_pengetahuan" class="block text-xs font-bold text-gray-800 mb-1">Unggah Berkas (Ganti Berkas Baru)</label>
                            <input type="file" name="file_pengetahuan" id="file_pengetahuan" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.mp4,.zip" class="win11-input w-full p-1.5 cursor-pointer text-xs">
                        </div>

                        <div>
                            <label for="lokasi_link_repositori" class="block text-xs font-bold text-gray-800 mb-1">Link Repositori / Drive</label>
                            <input type="text" name="lokasi_link_repositori" id="lokasi_link_repositori" value="{{ old('lokasi_link_repositori', $asset->lokasi_link_repositori) }}" class="win11-input w-full p-2">
                        </div>
                    </div>
                </div>

                <!-- FOOTER ACTIONS -->
                <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                    <button type="button" onclick="checkKMEditBack()" class="btn-win11-action cursor-pointer">
                        Batal
                    </button>
                    <button type="button" onclick="openKMEditSaveModal()" class="btn-win11-primary cursor-pointer">
                        Perbarui Data Pengetahuan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI PEMBATALAN EDIT (FLUENT UI WIN11) -->
    <div id="kmEditCancelModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden animate-fade-in">
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center">
                <span class="text-rose-700 font-bold">Konfirmasi Pembatalan</span>
                <button type="button" onclick="closeKMEditCancelModal()" class="text-gray-400 hover:text-gray-600 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <div class="p-5 text-xs text-gray-700 space-y-2">
                <p class="font-bold text-gray-900">Perubahan data belum disimpan.</p>
                <p class="text-gray-600">Yakin ingin keluar dari halaman edit tanpa menyimpan?</p>
            </div>
            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                <a href="{{ route('knowledge.index') }}" class="btn-win11-primary py-1 px-4 text-xs cursor-pointer">
                    Ya, Keluar
                </a>
                <button type="button" onclick="closeKMEditCancelModal()" class="btn-win11-action py-1 px-4 text-xs cursor-pointer">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI EDIT -->
    <div id="kmEditSaveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center">
                <span>Konfirmasi Pembaruan</span>
                <button type="button" onclick="closeKMEditSaveModal()" class="text-gray-400 hover:text-gray-600 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <div class="p-5 text-xs text-gray-700 leading-relaxed">
                Apakah Anda yakin perubahan data aset pengetahuan <strong class="text-gray-900">{{ $asset->kode_aset_km }}</strong> ini sudah benar dan siap diperbarui?
            </div>
            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                <button type="button" onclick="closeKMEditSaveModal()" class="btn-win11-action cursor-pointer">Periksa Kembali</button>
                <button type="button" onclick="submitKMEditForm()" class="btn-win11-primary cursor-pointer">Ya, Perbarui</button>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
    let kmEditDiubah = false;
    document.getElementById('editKMForm').addEventListener('input', () => kmEditDiubah = true);

    function checkKMEditBack() {
        if (kmEditDiubah) {
            document.getElementById('kmEditCancelModal').classList.remove('hidden');
        } else {
            window.location.href = "{{ route('knowledge.index') }}";
        }
    }

    function closeKMEditCancelModal() {
        document.getElementById('kmEditCancelModal').classList.add('hidden');
    }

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

    $(document).ready(function() {$('.searchable-select').select2({
            width: '100%',
            placeholder: "-- Pilih Data --",
            allowClear: false
        });

        $('.taggable-select').select2({
            width: '100%',
            tags: true,
            placeholder: "-- Pilih atau Ketik Baru --",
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
                        inputKodeKM.val(kodeAwalKM);
                    });
            }
        });
    });

    window.onclick = function(e) {
        if (e.target == document.getElementById('kmEditCancelModal')) closeKMEditCancelModal();
        if (e.target == document.getElementById('kmEditSaveModal')) closeKMEditSaveModal();
    }
    </script>
</x-app-layout>