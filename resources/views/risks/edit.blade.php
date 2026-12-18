<x-app-layout title="Edit Analisis Risiko TIK - SPBE Kediri">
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
                <h1 class="text-xl font-bold text-[#14b8a6] tracking-tight">Sistem Informasi Manajemen Risiko TIK</h1>
                <nav class="flex text-xs text-gray-500 gap-1.5 mt-1.5 items-center bg-white px-3 py-1.5 rounded border border-[#e5e5e5] w-fit">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#005fb8] transition">PORTAL</a>
                    <span class="text-gray-300">&gt;</span>
                    <a href="{{ route('risks.index') }}" class="hover:text-[#005fb8] transition">Manajemen Risiko</a>
                    <span class="text-gray-300">&gt;</span>
                    <span class="text-gray-700 font-semibold">Edit Analisis Risiko ({{ $risk->kode_risiko }})</span>
                </nav>
            </div>
            <button type="button" onclick="checkBackRisk()" class="btn-win11-action cursor-pointer">
                ← Kembali
            </button>
        </div>

        <!-- MAIN FORM CARD (VERTIKAL FULL-WIDTH) -->
        <div class="win11-card p-6 space-y-6">
            
            <div class="border-b border-gray-100 pb-3 flex justify-between items-center">
                <div>
                    <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                        <span>✏️</span> Edit Formulir Risiko ({{ $risk->kode_risiko }})
                    </h2>
                    <p class="text-[11px] text-gray-500 mt-0.5">Perbarui parameter penilaian inherent risk atau sesuaikan rencana aksi mitigasi secara vertikal.</p>
                </div>
            </div>

            <form id="editRiskForm" action="{{ route('risks.update', $risk->id) }}" method="POST" class="space-y-6 text-xs text-gray-800">
                @csrf
                @method('PUT')

                <!-- SECTION 1: IDENTIFIKASI & ASOSIASI ASET (VERTIKAL) -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-gray-100 pb-2 flex items-center gap-2">
                        <span class="w-5 h-5 bg-[#005fb8] text-white rounded-full inline-flex items-center justify-center text-[10px]">1</span>
                        Identifikasi & Asosiasi Aset TIK
                    </h3>

                    <!-- Field 1: Kode Risiko -->
                    <div>
                        <label for="kode_risiko" class="block font-bold mb-1 text-gray-800">Kode Risiko (Otomatis Sistem)</label>
                        <input type="text" name="kode_risiko" id="kode_risiko" value="{{ $risk->kode_risiko }}" readonly class="win11-input w-full p-2 bg-gray-100 text-gray-600 font-mono font-bold cursor-not-allowed">
                    </div>

                    <!-- Field 2: Aset Terkait -->
                    <div>
                        <label for="asset_id" class="block font-bold mb-1 text-gray-800">Aset Terkait <span class="text-red-500">*</span></label>
                        <select name="asset_id" id="asset_id" required class="searchable-select w-full">
                            <option value="">-- Pilih Aset Terkait --</option>
                            @foreach($assets as $asset)
                                <option value="{{ $asset->id }}" {{ old('asset_id', $risk->asset_id ?? '') == $asset->id ? 'selected' : '' }}>
                                    [{{ $asset->kode_aset }}] {{ $asset->nama_aset }} ({{ $asset->klasifikasi ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Field 3: Jenis Risiko -->
                    <div>
                        <label for="jenis_risiko" class="block font-bold mb-1 text-gray-800">Jenis Risiko <span class="text-red-500">*</span></label>
                        <select name="jenis_risiko" id="jenis_risiko" required class="searchable-select w-full">
                            <option value="Negatif" {{ old('jenis_risiko', $risk->jenis_risiko) == 'Negatif' ? 'selected' : '' }}>Negatif</option>
                            <option value="Positif" {{ old('jenis_risiko', $risk->jenis_risiko) == 'Positif' ? 'selected' : '' }}>Positif</option>
                        </select>
                    </div>

                    <!-- Field 4: Kategori Keamanan -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label for="kategori_keamanan" class="block font-bold text-gray-800">Kategori Keamanan SPBE <span class="text-red-500">*</span></label>
                            <span class="text-[11px] text-[#005fb8] italic">Pilih atau ketik baru</span>
                        </div>
                        <select name="kategori_keamanan" id="kategori_keamanan" required class="taggable-select w-full">
                            @php
                                $kategoriBawaan = [
                                    "Penyalahgunaan Kontrol Akses", "Pencurian Data Pribadi", "Insiden Web Defacement", 
                                    "Keamanan Cloud Service", "Keamanan Infrastruktur", "Ketidaksesuaian Pengelolaan Aplikasi", 
                                    "Kesalahan Pengelolaan Data dan Informasi Terbatas", "Kesalahan Pengelolaan SDM", 
                                    "Kesalahan Pengelolaan Aset", "Kesalahan Pengelolaan oleh Pihak Ketiga", 
                                    "Terganggunya Keberlangsungkan Layanan", "Insiden Serangan Malware"
                                ];
                                $currentKat = old('kategori_keamanan', $risk->kategori_keamanan);
                            @endphp
                            @foreach($kategoriBawaan as $opt)
                                <option value="{{ $opt }}" {{ $currentKat == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                            @if(!in_array($currentKat, $kategoriBawaan) && !empty($currentKat))
                                <option value="{{ $currentKat }}" selected>{{ $currentKat }} (Kustom)</option>
                            @endif
                        </select>
                    </div>
                </div>

                <!-- SECTION 2: ANALISIS ANCAMAN & KERENTANAN (VERTIKAL) -->
                <div class="space-y-4 pt-2">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-gray-100 pb-2 flex items-center gap-2">
                        <span class="w-5 h-5 bg-[#005fb8] text-white rounded-full inline-flex items-center justify-center text-[10px]">2</span>
                        Analisis Ancaman, Kerentanan, & Kontrol
                    </h3>

                    <div>
                        <label for="ancaman" class="block font-bold mb-1 text-gray-800">Ancaman / Kejadian <span class="text-red-500">*</span></label>
                        <input type="text" name="ancaman" id="ancaman" value="{{ old('ancaman', $risk->ancaman) }}" required class="win11-input w-full p-2">
                    </div>

                    <div>
                        <label for="kerawanan" class="block font-bold mb-1 text-gray-800">Kerawanan / Kelemahan / Penyebab <span class="text-red-500">*</span></label>
                        <textarea name="kerawanan" id="kerawanan" rows="2" required class="win11-input w-full p-2">{{ old('kerawanan', $risk->kerawanan) }}</textarea>
                    </div>

                    <div>
                        <label for="kontrol_teknis" class="block font-bold mb-1 text-gray-800">Kontrol Teknis / Tindakan Mitigasi Saat Ini</label>
                        <textarea name="kontrol_teknis" id="kontrol_teknis" rows="2" class="win11-input w-full p-2">{{ old('kontrol_teknis', $risk->kontrol_teknis) }}</textarea>
                    </div>
                </div>

                <!-- SECTION 3: EVALUASI MATRIKS RISIKO 5x5 (VERTIKAL) -->
                <div class="space-y-4 pt-2">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-gray-100 pb-2 flex items-center gap-2">
                        <span class="w-5 h-5 bg-[#005fb8] text-white rounded-full inline-flex items-center justify-center text-[10px]">3</span>
                        Evaluasi Matriks Risiko 5x5 (Standar SPBE)
                    </h3>

                    <div class="p-4 bg-gray-50 border border-gray-200 rounded-[6px] space-y-4">
                        <div>
                            <label class="block font-bold mb-1 text-gray-800">Dampak (D) <span class="text-red-500">*</span></label>
                            <select name="skor_dampak" onchange="hitungLiveMatriks()" class="searchable-select w-full">
                                @for($i=1; $i<=5; $i++) 
                                    <option value="{{ $i }}" {{ old('skor_dampak', $risk->skor_dampak) == $i ? 'selected' : '' }}>{{ $i }}</option> 
                                @endfor
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold mb-1 text-gray-800">Kemungkinan (K) <span class="text-red-500">*</span></label>
                            <select name="skor_kemungkinan" onchange="hitungLiveMatriks()" class="searchable-select w-full">
                                @for($i=1; $i<=5; $i++) 
                                    <option value="{{ $i }}" {{ old('skor_kemungkinan', $risk->skor_kemungkinan) == $i ? 'selected' : '' }}>{{ $i }}</option> 
                                @endfor
                            </select>
                        </div>

                        <div class="p-3 bg-white border border-gray-200 rounded-[4px] shadow-2xs">
                            <div class="text-xs font-semibold text-gray-600">Skor Inherent: <span id="txt_skor" class="font-extrabold text-gray-900">{{ $risk->nilai_inherent_risk }}</span></div>
                            <div class="text-xs font-semibold text-gray-600">Level Risiko: <span id="txt_level" class="font-extrabold">{{ $risk->level_risiko }}</span></div>
                        </div>

                        <!-- LIVE MATRIX TABLE -->
                        <div class="overflow-x-auto flex flex-col items-center justify-center pt-2">
                            <span class="text-[10px] font-bold text-gray-500 mb-2 uppercase tracking-wide">Peta Risiko Matriks Analisis 5x5</span>
                            <table class="border-collapse text-[10px] font-bold text-center bg-white border border-gray-300 rounded overflow-hidden">
                                <thead>
                                    <tr class="bg-gray-100 text-gray-700 border-b border-gray-300">
                                        <th class="p-1.5 w-12 h-8">K \ D</th>
                                        <th class="p-1.5 w-10">1</th>
                                        <th class="p-1.5 w-10">2</th>
                                        <th class="p-1.5 w-10">3</th>
                                        <th class="p-1.5 w-10">4</th>
                                        <th class="p-1.5 w-10">5</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $warna = [
                                        5 => [1=>'#C6E0B4', 2=>'#FFF2CC', 3=>'#FCE4D6', 4=>'#FF0000', 5=>'#FF0000'],
                                        4 => [1=>'#C6E0B4', 2=>'#FFF2CC', 3=>'#FCE4D6', 4=>'#FCE4D6', 5=>'#FF0000'],
                                        3 => [1=>'#BDD7EE', 2=>'#C6E0B4', 3=>'#FFF2CC', 4=>'#FCE4D6', 5=>'#FF0000'],
                                        2 => [1=>'#BDD7EE', 2=>'#C6E0B4', 3=>'#FFF2CC', 4=>'#FFF2CC', 5=>'#FF0000'],
                                        1 => [1=>'#BDD7EE', 2=>'#BDD7EE', 3=>'#BDD7EE', 4=>'#C6E0B4', 5=>'#FCE4D6'],
                                    ];
                                    $nilai = [
                                        5 => [1=>9, 2=>15, 3=>18, 4=>23, 5=>25], 4 => [1=>6, 2=>12, 3=>16, 4=>19, 5=>24],
                                        3 => [1=>4, 2=>10, 3=>14, 4=>17, 5=>22], 2 => [1=>2, 2=>7, 3=>11, 4=>13, 5=>21],
                                        1 => [1=>1, 2=>3, 3=>5, 4=>8, 5=>20],
                                    ];
                                    @endphp
                                    @for($r=5; $r>=1; $r--)
                                    <tr>
                                        <td class="bg-gray-100 p-1.5 font-bold">{{ $r }}</td>
                                        @for($c=1; $c<=5; $c++) 
                                            <td id="cell-{{$r}}-{{$c}}" class="p-1.5 transition-all duration-200 border-l border-gray-200" style="background-color: {{ $warna[$r][$c] }}; color: {{$nilai[$r][$c] >= 21 ? '#fff' : '#000' }}">
                                                {{ $nilai[$r][$c] }}
                                            </td> 
                                        @endfor
                                    </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- SECTION 4: RENCANA PENANGANAN & MITIGASI (VERTIKAL) -->
                <div class="space-y-4 pt-2">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-gray-100 pb-2 flex items-center gap-2">
                        <span class="w-5 h-5 bg-[#005fb8] text-white rounded-full inline-flex items-center justify-center text-[10px]">4</span>
                        Rencana Penanganan Risiko
                    </h3>

                    <div class="p-4 bg-gray-50 border border-gray-200 rounded-[6px] space-y-4">
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label for="area_dampak" class="block font-bold text-gray-800">Area Dampak Risiko <span class="text-red-500">*</span></label>
                                <span class="text-[11px] text-[#005fb8] italic">Pilih atau ketik baru</span>
                            </div>
                            <select name="area_dampak" id="area_dampak" required class="taggable-select w-full">
                                @php
                                    $dampakBawaan = ['Finansial', 'Reputasi', 'Kinerja', 'Layanan Organisasi', 'Operasional dan Aset TIK', 'Hukum dan Regulasi', 'SDM'];
                                    $currentDmp = old('area_dampak',$risk->area_dampak);
                                @endphp
                                @foreach($dampakBawaan as $dmp)
                                    <option value="{{ $dmp }}" {{ $currentDmp == $dmp ? 'selected' : '' }}>{{ $dmp }}</option>
                                @endforeach
                                @if(!in_array($currentDmp, $dampakBawaan) && !empty($currentDmp))
                                    <option value="{{ $currentDmp }}" selected>{{ $currentDmp }} (Kustom)</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label for="opsi_penanganan" class="block font-bold mb-1 text-gray-800">Opsi Penanganan</label>
                            <select name="opsi_penanganan" id="opsi_penanganan" class="searchable-select w-full">
                                <option value="Mitigasi Risiko" {{ old('opsi_penanganan', $risk->opsi_penanganan) == 'Mitigasi Risiko' ? 'selected' : '' }}>Mitigasi Risiko (Risk Reduction)</option>
                                <option value="Menghindari Risiko" {{ old('opsi_penanganan', $risk->opsi_penanganan) == 'Menghindari Risiko' ? 'selected' : '' }}>Menghindari Risiko (Risk Avoidance)</option>
                                <option value="Mentransfer Risiko" {{ old('opsi_penanganan', $risk->opsi_penanganan) == 'Mentransfer Risiko' ? 'selected' : '' }}>Mentransfer Risiko (Risk Sharing/Transfer)</option>
                                <option value="Menerima Risiko" {{ old('opsi_penanganan', $risk->opsi_penanganan) == 'Menerima Risiko' ? 'selected' : '' }}>Menerima Risiko (Risk Acceptance)</option>
                            </select>
                        </div>

                        <div>
                            <label for="residual_risk" class="block font-bold mb-1 text-gray-800">Apakah Terdapat Residual Risk?</label>
                            <select name="residual_risk" id="residual_risk" class="searchable-select w-full">
                                <option value="Ya" {{ old('residual_risk', $risk->residual_risk) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                <option value="Tidak" {{ old('residual_risk', $risk->residual_risk) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>

                        <div>
                            <label for="keluaran" class="block font-bold mb-1 text-gray-800">Keluaran (Output)</label>
                            <input type="text" name="keluaran" id="keluaran" value="{{ old('keluaran', $risk->keluaran) }}" placeholder="Contoh: Dokumen Kebijakan SOP" class="win11-input w-full p-2">
                        </div>

                        <div>
                            <label for="target_implementasi" class="block font-bold mb-1 text-gray-800">Target / Jadwal Implementasi</label>
                            <input type="text" name="target_implementasi" id="target_implementasi" value="{{ old('target_implementasi', $risk->target_implementasi) }}" placeholder="Contoh: Agustus 2026" class="win11-input w-full p-2">
                        </div>

                        <div>
                            <label for="penanggung_jawab" class="block font-bold mb-1 text-gray-800">Penanggung Jawab</label>
                            <input type="text" name="penanggung_jawab" id="penanggung_jawab" value="{{ old('penanggung_jawab', $risk->penanggung_jawab) }}" placeholder="Contoh: Kepala Bidang TIK" class="win11-input w-full p-2">
                        </div>

                        <div>
                            <label for="rencana_aksi" class="block font-bold mb-1 text-gray-800">Rencana Aksi Penanganan Risiko</label>
                            <textarea name="rencana_aksi" id="rencana_aksi" rows="2" placeholder="Deskripsikan rencana langkah mitigasi detail..." class="win11-input w-full p-2">{{ old('rencana_aksi', $risk->rencana_aksi) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- SECTION 5: KELAYAKAN RISIKO (VERTIKAL) -->
                <div class="space-y-4 pt-2">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider border-b border-gray-100 pb-2 flex items-center gap-2">
                        <span class="w-5 h-5 bg-[#005fb8] text-white rounded-full inline-flex items-center justify-center text-[10px]">5</span>
                        Status Kelayakan Risiko
                    </h3>

                    <div>
                        <label for="status_residual" class="block font-bold mb-1 text-gray-800">Status Kelayakan Risiko (Residual Risk) <span class="text-red-500">*</span></label>
                        <select name="status_residual" id="status_residual" required class="searchable-select w-full">
                            <option value="Acceptable" {{ old('status_residual', $risk->status_residual) == 'Acceptable' ? 'selected' : '' }}>Acceptable (Dapat Diterima oleh Instansi)</option>
                            <option value="Not Acceptable" {{ old('status_residual', $risk->status_residual) == 'Not Acceptable' ? 'selected' : '' }}>Not Acceptable (Perlu Penanganan Tambahan Segera)</option>
                            <option value="N/A" {{ old('status_residual', $risk->status_residual) == 'N/A' ? 'selected' : '' }}>N/A (Belum Dinilai)</option>
                        </select>
                    </div>
                </div>

                <!-- FOOTER ACTIONS -->
                <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                    <button type="button" onclick="checkBackRisk()" class="btn-win11-action cursor-pointer">
                        Batal
                    </button>
                    <button type="button" onclick="openConfirmModal()" class="btn-win11-primary cursor-pointer">
                        Perbarui Analisis Risiko
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL POP-UP KONFIRMASI SIMPAN (WIN11 STYLE) -->
    <div id="updateConfirmModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 backdrop-blur-xs p-4">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-[8px] shadow-2xl overflow-hidden">
            <div class="bg-[#f9f9f9] text-gray-900 px-5 py-3 font-bold border-b border-gray-200 text-xs flex justify-between items-center">
                <span>Konfirmasi Pembaruan</span>
                <button type="button" onclick="closeConfirmModal()" class="text-gray-400 hover:text-gray-600 font-bold text-sm focus:outline-none cursor-pointer">&times;</button>
            </div>
            <div class="p-5 text-xs text-gray-700 leading-relaxed">
                Yakin ingin memperbarui data analisis risiko <strong class="text-gray-900">{{ $risk->kode_risiko }}</strong> ini?
            </div>
            <div class="px-5 py-3 bg-[#f9f9f9] border-t border-gray-200 flex justify-end gap-2">
                <button type="button" onclick="closeConfirmModal()" class="btn-win11-action cursor-pointer">Periksa Kembali</button>
                <button type="button" onclick="submitEditForm()" class="btn-win11-primary cursor-pointer">Ya, Perbarui</button>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        let formDiubah = false;
        document.getElementById('editRiskForm').addEventListener('input', () => formDiubah = true);

        function checkBackRisk() {
            if (formDiubah) {
                if (confirm("Perubahan data belum disimpan. Yakin ingin keluar dari halaman edit tanpa menyimpan?")) {
                    window.location.href = "{{ route('risks.index') }}";
                }
            } else {
                window.location.href = "{{ route('risks.index') }}";
            }
        }

        function submitEditForm() { 
            document.getElementById('editRiskForm').submit(); 
        }
        
        function openConfirmModal() {
            const f = document.getElementById('editRiskForm');
            if(f.checkValidity()) document.getElementById('updateConfirmModal').classList.remove('hidden');
            else f.reportValidity();
        }
        function closeConfirmModal() { document.getElementById('updateConfirmModal').classList.add('hidden'); }

        function hitungLiveMatriks() {
            const d = parseInt(document.getElementsByName('skor_dampak')[0].value);
            const k = parseInt(document.getElementsByName('skor_kemungkinan')[0].value);
            const matriks = {
                1: {1:1, 2:3, 3:5, 4:8, 5:20}, 2: {1:2, 2:7, 3:11, 4:13, 5:21},
                3: {1:4, 2:10, 3:14, 4:17, 5:22}, 4: {1:6, 2:12, 3:16, 4:19, 5:24},
                5: {1:9, 2:15, 3:18, 4:23, 5:25}
            };
            const skor = matriks[k][d];
            document.getElementById('txt_skor').innerText = skor;
            
            let lvl = 'Sangat Rendah';
            let colorClass = 'text-blue-500';
            if(skor >= 21) { lvl = 'Sangat Tinggi'; colorClass = 'text-red-600'; }
            else if(skor >= 17) { lvl = 'Tinggi'; colorClass = 'text-orange-500'; }
            else if(skor >= 11) { lvl = 'Sedang'; colorClass = 'text-yellow-600'; }
            else if(skor >= 3) { lvl = 'Rendah'; colorClass = 'text-green-600'; }
            
            const lvlTxt = document.getElementById('txt_level');
            lvlTxt.className = 'font-extrabold ' + colorClass; 
            lvlTxt.innerText = lvl;

            for (let r = 1; r <= 5; r++) {
                for (let c = 1; c <= 5; c++) {
                    const cell = document.getElementById(`cell-${r}-${c}`);
                    if (cell) {
                        cell.style.outline = 'none';
                        cell.style.boxShadow = 'none';
                    }
                }
            }
            const activeCell = document.getElementById(`cell-${k}-${d}`);
            if (activeCell) { 
                activeCell.style.outline = '2px solid #000'; 
                activeCell.style.boxShadow = '0 4px 6px -1px rgba(0,0,0,0.1)';
            }
        }

        $(document).ready(function() {$('.searchable-select').select2({
                width: '100%',
                placeholder: function(){
                    return $(this).attr('placeholder') || "-- Pilih Data --";
                },
                allowClear: false
            });

            $('.taggable-select').select2({
                width: '100%',
                tags: true,
                placeholder: "-- Pilih atau Ketik Baru --",
                allowClear: false
            });

            hitungLiveMatriks();

            const kodeAwal = "{{ $risk->kode_risiko }}";
            const assetIdAwal = "{{ $risk->asset_id }}";

            $('#asset_id').on('change', function() {
                const assetId = $(this).val();
                const inputKodeRisiko = document.getElementById('kode_risiko');

                if (assetId == assetIdAwal) {
                    inputKodeRisiko.value = kodeAwal;
                    return;
                }

                if (assetId) {
                    inputKodeRisiko.value = 'Mengubah kode risiko...';

                    fetch(`/risks/generate-code/${assetId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.kode_risiko) {
                                inputKodeRisiko.value = data.kode_risiko;
                                formDiubah = true;
                            }
                        })
                        .catch(error => {
                            console.error('Error API:', error);
                            inputKodeRisiko.value = kodeAwal;
                        });
                }
            });
        });
    </script>
</x-app-layout>