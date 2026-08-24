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
            <h1 class="text-xl font-bold text-[#159a48] tracking-tight">Sistem Informasi Manajemen Risiko Keamanan Informasi</h1>
            <nav class="flex flex-wrap text-xs text-gray-500 gap-1.5 mt-2 bg-white px-4 py-2.5 rounded border border-gray-200 shadow-2xs">
                <a href="{{ route('dashboard') }}" class="hover:text-[#159a48] transition-colors font-medium">
                    PORTAL
                </a>
                <span class="text-gray-300">/</span>
                <a href="{{ route('risks.index') }}" class="hover:text-[#159a48] transition-colors text-gray-500">Manajemen Risiko</a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-semibold">Edit Analisis Risiko ({{ $risk->kode_risiko }})</span>
            </nav>
        </div>

        <div class="bg-white border border-gray-200 rounded p-6 shadow-2xs space-y-5">
            
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-base font-semibold text-[#20b2aa]">Edit Form Risiko ({{ $risk->kode_risiko }})</h2>
                </div>
                <button type="button" onclick="checkBackRisk()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-3.5 rounded text-xs border border-gray-300 transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-xs active:scale-95 cursor-pointer">
                    Kembali
                </button>
            </div>

            <form id="editRiskForm" action="{{ route('risks.update', $risk->id) }}" method="POST" class="space-y-4 text-xs text-gray-700">
                @csrf
                @method('PUT')

                <div>
                    <label for="kode_risiko" class="block font-bold mb-1 text-gray-700">Kode Risiko (Otomatis Sistem):</label>
                    <input type="text" name="kode_risiko" id="kode_risiko" value="{{ $risk->kode_risiko }}" readonly class="w-full rounded border border-gray-300 p-2 bg-gray-100 text-gray-500 font-mono font-bold focus:outline-none cursor-not-allowed">
                </div>

                <div>
                    <label for="asset_id" class="block font-bold mb-1 text-gray-700">Aset Terkait: <span class="text-red-500">*</span></label>
                    <select name="asset_id" id="asset_id" required class="searchable-select w-full" placeholder="-- Pilih Aset Terkait --">
                        <option value="">-- Pilih Aset Terkait --</option>
                        @foreach($assets as $asset)
                            <option value="{{ $asset->id }}" {{ old('asset_id', $risk->asset_id ?? '') == $asset->id ? 'selected' : '' }}>
                                {{ $asset->nama_aset }} ({{ $asset->klasifikasi ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="jenis_risiko" class="block font-bold mb-1 text-gray-700">Jenis Risiko: <span class="text-red-500">*</span></label>
                        <select name="jenis_risiko" id="jenis_risiko" required class="w-full rounded border border-gray-300 p-2 bg-white focus:border-[#20b2aa]">
                            <option value="Negatif" {{ old('jenis_risiko', $risk->jenis_risiko) == 'Negatif' ? 'selected' : '' }}>Negatif</option>
                            <option value="Positif" {{ old('jenis_risiko', $risk->jenis_risiko) == 'Positif' ? 'selected' : '' }}>Positif</option>
                        </select>
                    </div>
                    <div>
                        <label for="kategori_keamanan" class="block font-bold mb-1 text-gray-700">Kategori Keamanan: <span class="text-red-500">*</span></label>
                        <select name="kategori_keamanan" id="kategori_keamanan" required class="searchable-select w-full" placeholder="-- Pilih Kategori Keamanan --">
                            @foreach(["Penyalahgunaan Kontrol Akses", "Pencurian Data Pribadi", "Insiden Web Defacement", "Keamanan Cloud Service", "Keamanan Infrastruktur", "Ketidaksesuaian Pengelolaan Aplikasi", "Kesalahan Pengelolaan Data dan Informasi Terbatas", "Kesalahan Pengelolaan SDM", "Kesalahan Pengelolaan Aset", "Kesalahan Pengelolaan oleh Pihak Ketiga", "Terganggunya Keberlangsungkan Layanan", "Insiden Serangan Malware"] as $opt)
                                <option value="{{ $opt }}" {{ old('kategori_keamanan', $risk->kategori_keamanan) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="ancaman" class="block font-bold mb-1 text-gray-700">Ancaman / Kejadian: <span class="text-red-500">*</span></label>
                    <input type="text" name="ancaman" id="ancaman" value="{{ old('ancaman', $risk->ancaman) }}" required class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa]">
                </div>

                <div>
                    <label for="kerawanan" class="block font-bold mb-1 text-gray-700">Kerawanan / Kelemahan / Penyebab: <span class="text-red-500">*</span></label>
                    <textarea name="kerawanan" id="kerawanan" rows="2" required class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa]">{{ old('kerawanan', $risk->kerawanan) }}</textarea>
                </div>

                <div>
                    <label for="kontrol_teknis" class="block font-bold mb-1 text-gray-700">Kontrol Teknis / Tindakan Mitigasi:</label>
                    <textarea name="kontrol_teknis" id="kontrol_teknis" rows="2" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa]">{{ old('kontrol_teknis', $risk->kontrol_teknis) }}</textarea>
                </div>

                <!-- Peta Risiko Live Matrix -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 bg-gray-50/80 p-4 border border-gray-200 rounded">
                    <div class="lg:col-span-5 flex flex-col justify-center space-y-4">
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Dampak (D): <span class="text-red-500">*</span></label>
                            <select name="skor_dampak" onchange="hitungLiveMatriks()" class="w-full rounded border border-gray-300 p-2 bg-white focus:border-[#20b2aa]">
                                @for($i=1; $i<=5; $i++) <option value="{{ $i }}" {{ old('skor_dampak', $risk->skor_dampak) == $i ? 'selected' : '' }}>{{ $i }}</option> @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Kemungkinan (K): <span class="text-red-500">*</span></label>
                            <select name="skor_kemungkinan" onchange="hitungLiveMatriks()" class="w-full rounded border border-gray-300 p-2 bg-white focus:border-[#20b2aa]">
                                @for($i=1; $i<=5; $i++) <option value="{{ $i }}" {{ old('skor_kemungkinan', $risk->skor_kemungkinan) == $i ? 'selected' : '' }}>{{ $i }}</option> @endfor
                            </select>
                        </div>
                        <div class="p-3 bg-white border border-gray-200 rounded shadow-2xs">
                            <div class="text-xs font-semibold text-gray-600">Skor Inherent: <span id="txt_skor" class="font-extrabold text-gray-900">{{ $risk->nilai_inherent_risk }}</span></div>
                            <div class="text-xs font-semibold text-gray-600">Level Risiko: <span id="txt_level" class="font-extrabold">{{ $risk->level_risiko }}</span></div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 overflow-x-auto flex flex-col items-center justify-center">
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
                                        <td id="cell-{{$r}}-{{$c}}" class="p-1.5 transition-all duration-200 border-l border-gray-200" style="background-color: {{ $warna[$r][$c] }}; color: {{ $nilai[$r][$c] >= 21 ? '#fff' : '#000' }}">
                                            {{ $nilai[$r][$c] }}
                                        </td> 
                                    @endfor
                                </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Rencana Penanganan Risiko -->
                <div class="border border-gray-200 rounded p-4 space-y-4 bg-gray-50/50">
                    <div class="border-b border-gray-200 pb-1.5"><h4 class="text-xs font-bold uppercase tracking-wider text-[#20b2aa]">Rencana Penanganan Risiko</h4></div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="area_dampak" class="block font-bold mb-1 text-gray-700">Area Dampak Risiko: <span class="text-red-500">*</span></label>
                            <select name="area_dampak" id="area_dampak" required class="w-full rounded border border-gray-300 p-2 bg-white focus:border-[#20b2aa]">
                                @foreach(['Finansial', 'Reputasi', 'Kinerja', 'Layanan Organisasi', 'Operasional dan Aset TIK', 'Hukum dan Regulasi', 'SDM'] as $dmp)
                                    <option value="{{ $dmp }}" {{ old('area_dampak', $risk->area_dampak) == $dmp ? 'selected' : '' }}>{{ $dmp }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="opsi_penanganan" class="block font-bold mb-1 text-gray-700">Opsi Penanganan:</label>
                            <select name="opsi_penanganan" id="opsi_penanganan" class="w-full rounded border border-gray-300 p-2 bg-white focus:border-[#20b2aa]">
                                <option value="Mitigasi Risiko" {{ old('opsi_penanganan', $risk->opsi_penanganan) == 'Mitigasi Risiko' ? 'selected' : '' }}>Mitigasi Risiko (Risk Reduction)</option>
                                <option value="Menghindari Risiko" {{ old('opsi_penanganan', $risk->opsi_penanganan) == 'Menghindari Risiko' ? 'selected' : '' }}>Menghindari Risiko (Risk Avoidance)</option>
                                <option value="Mentransfer Risiko" {{ old('opsi_penanganan', $risk->opsi_penanganan) == 'Mentransfer Risiko' ? 'selected' : '' }}>Mentransfer Risiko (Risk Sharing/Transfer)</option>
                                <option value="Menerima Risiko" {{ old('opsi_penanganan', $risk->opsi_penanganan) == 'Menerima Risiko' ? 'selected' : '' }}>Menerima Risiko (Risk Acceptance)</option>
                            </select>
                        </div>
                        <div>
                            <label for="residual_risk" class="block font-bold mb-1 text-gray-700">Apakah Terdapat Residual Risk?</label>
                            <select name="residual_risk" id="residual_risk" class="w-full rounded border border-gray-300 p-2 bg-white focus:border-[#20b2aa]">
                                <option value="Ya" {{ old('residual_risk', $risk->residual_risk) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                <option value="Tidak" {{ old('residual_risk', $risk->residual_risk) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="keluaran" class="block font-bold mb-1 text-gray-700">Keluaran (Output):</label>
                            <input type="text" name="keluaran" id="keluaran" value="{{ old('keluaran', $risk->keluaran) }}" placeholder="Contoh: Dokumen Kebijakan SOP" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa]">
                        </div>
                        <div>
                            <label for="target_implementasi" class="block font-bold mb-1 text-gray-700">Target / Jadwal Implementasi:</label>
                            <input type="text" name="target_implementasi" id="target_implementasi" value="{{ old('target_implementasi', $risk->target_implementasi) }}" placeholder="Contoh: Agustus 2026" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa]">
                        </div>
                        <div>
                            <label for="penanggung_jawab" class="block font-bold mb-1 text-gray-700">Penanggung Jawab:</label>
                            <input type="text" name="penanggung_jawab" id="penanggung_jawab" value="{{ old('penanggung_jawab', $risk->penanggung_jawab) }}" placeholder="Contoh: Kepala Bidang TIK" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa]">
                        </div>
                    </div>

                    <div>
                        <label for="rencana_aksi" class="block font-bold mb-1 text-gray-700">Rencana Aksi Penanganan Risiko:</label>
                        <textarea name="rencana_aksi" id="rencana_aksi" rows="2" placeholder="Deskripsikan rencana langkah mitigasi detail..." class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa]">{{ old('rencana_aksi', $risk->rencana_aksi) }}</textarea>
                    </div>
                </div>

                <div class="p-3.5 bg-gray-50 border border-gray-200 rounded">
                    <label for="status_residual" class="block font-bold mb-1 uppercase tracking-wide text-[10px] text-gray-700">Status Kelayakan Risiko (Residual Risk): <span class="text-red-500">*</span></label>
                    <select name="status_residual" id="status_residual" required class="w-full rounded border border-gray-300 p-2 font-semibold bg-white focus:border-[#20b2aa]">
                        <option value="Acceptable" {{ old('status_residual', $risk->status_residual) == 'Acceptable' ? 'selected' : '' }}>Acceptable (Dapat Diterima oleh Instansi)</option>
                        <option value="Not Acceptable" {{ old('status_residual', $risk->status_residual) == 'Not Acceptable' ? 'selected' : '' }}>Not Acceptable (Perlu Penanganan Tambahan Segera)</option>
                        <option value="N/A" {{ old('status_residual', $risk->status_residual) == 'N/A' ? 'selected' : '' }}>N/A (Belum Dinilai)</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                    <button type="button" onclick="checkBackRisk()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-4 rounded border border-gray-300 transition cursor-pointer">Batal</button>
                    <button type="button" onclick="openConfirmModal()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold py-1.5 px-4 rounded transition shadow-2xs cursor-pointer">
                        Perbarui Analisis Risiko
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Pop-up Konfirmasi Simpan -->
    <div id="updateConfirmModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">Konfirmasi Pembaruan</div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed">Yakin ingin memperbarui data analisis risiko <span class="font-bold text-black">{{ $risk->kode_risiko }}</span> ini?</div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeConfirmModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">Batal</button>
                <button type="button" onclick="submitEditForm()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold text-xs py-1.5 px-3 rounded transition cursor-pointer">Ya, Perbarui</button>
            </div>
        </div>
    </div>

    <!-- Modal Pop-up Konfirmasi Kembali -->
    <div id="riskBackModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4 transition-opacity duration-200">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">Konfirmasi Batal</div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed space-y-1">
                <p class="font-bold text-gray-900">Perubahan data belum disimpan.</p>
                <p class="text-gray-500">Apakah Anda yakin ingin keluar tanpa menyimpan perubahan?</p>
            </div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeBackModalRisk()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">Batal</button>
                <a href="{{ route('risks.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-medium text-xs py-1.5 px-3 rounded text-center transition cursor-pointer">Ya, Batalkan</a>
            </div>
        </div>
    </div>

    <script>
        let formDiubah = false;
        document.getElementById('editRiskForm').addEventListener('input', () => formDiubah = true);

        function checkBackRisk() {
            if (formDiubah) document.getElementById('riskBackModal').classList.remove('hidden');
            else window.location.href = "{{ route('risks.index') }}";
        }
        function closeBackModalRisk() { document.getElementById('riskBackModal').classList.add('hidden'); }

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

        $(document).ready(function() {
            $('.searchable-select').select2({
                width: '100%',
                placeholder: function(){
                    return $(this).attr('placeholder') || "-- Pilih Data --";
                },
                allowClear: false
            });

            window.addEventListener('scroll', function() {
                if ($('.select2-container--open').length > 0) {
                    $('.searchable-select').select2('close');
                }
            }, { passive: true });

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