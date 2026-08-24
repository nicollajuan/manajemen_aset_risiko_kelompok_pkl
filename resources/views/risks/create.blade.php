<x-app-layout>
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
                <span class="text-gray-700 font-semibold">Tambah Analisis Baru</span>
            </nav>
        </div>

        <div class="bg-white border border-gray-200 rounded p-6 shadow-2xs space-y-5">
            
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <div>
                    <h2 class="text-base font-semibold text-[#20b2aa]">Form Analisis Risiko TIK Baru</h2>
                    <p class="text-[11px] text-gray-500 mt-0.5">Pemetaan otomatis ancaman & kerentanan berdasarkan standar SPBE dan BSSN 2026</p>
                </div>
                <button type="button" onclick="checkBack()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-3.5 rounded text-xs border border-gray-300 transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-xs active:scale-95 cursor-pointer">
                    Kembali
                </button>
            </div>

            <form id="createRiskForm" action="{{ route('risks.store') }}" method="POST" class="space-y-4 text-xs text-gray-700">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="asset_id" class="block font-bold mb-1 text-gray-700">Aset Terkait: <span class="text-red-500">*</span></label>
                        <select name="asset_id" id="asset_id" required class="searchable-select w-full" placeholder="-- Pilih Aset Terkait --">
                            <option value="">-- Pilih Aset Terkait --</option>
                            @foreach($assets as $asset)
                                <option value="{{ $asset->id }}" data-klasifikasi="{{ $asset->klasifikasi }}" {{ old('asset_id') == $asset->id ? 'selected' : '' }}>
                                    [{{ $asset->kode_aset }}] {{ $asset->nama_aset }} ({{ $asset->klasifikasi }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="kode_risiko" class="block font-bold mb-1 text-gray-700">Kode Risiko (Otomatis Sistem):</label>
                        <input type="text" name="kode_risiko" id="kode_risiko" placeholder="Pilih aset terlebih dahulu..." readonly class="w-full rounded border border-gray-300 p-2 bg-gray-100 text-gray-500 font-mono font-bold focus:outline-none cursor-not-allowed">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="jenis_risiko" class="block font-bold mb-1 text-gray-700">Jenis Risiko: <span class="text-red-500">*</span></label>
                        <select name="jenis_risiko" id="jenis_risiko" required class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] bg-white">
                            <option value="Negatif" selected>Negatif (Ancaman / Kerugian)</option>
                            <option value="Positif">Positif (Peluang / Opportunity)</option>
                        </select>
                    </div>

                    <div>
                        <label for="kategori_keamanan" class="block font-bold mb-1 text-gray-700">Kategori Keamanan SPBE: <span class="text-red-500">*</span></label>
                        <select name="kategori_keamanan" id="kategori_keamanan" required class="searchable-select w-full" placeholder="-- Pilih Kategori Keamanan --">
                            <option value="">-- Pilih Kategori Keamanan --</option>
                            @foreach([
                                "Penyalahgunaan Kontrol Akses", "Pencurian Data Pribadi", "Insiden Web Defacement", 
                                "Keamanan Cloud Service", "Keamanan Infrastruktur", "Ketidaksesuaian Pengelolaan Aplikasi", 
                                "Kesalahan Pengelolaan Data dan Informasi Terbatas", "Kesalahan Pengelolaan SDM", 
                                "Kesalahan Pengelolaan Aset", "Kesalahan Pengelolaan oleh Pihak Ketiga", 
                                "Terganggunya Keberlangsungan Layanan", "Insiden Serangan Malware"
                            ] as $opt)
                                <option value="{{ $opt }}" {{ old('kategori_keamanan') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Ancaman & Kerentanan Terintegrasi Smart Autocomplete -->
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label for="ancaman" class="block font-bold text-gray-700">Ancaman / Kejadian Risiko: <span class="text-red-500">*</span></label>
                        <span class="text-[10px] text-gray-500 italic">Pilih dari rekomendasi bank ancaman BSSN atau ketik manual</span>
                    </div>
                    <select id="select_ancaman_preset" class="searchable-select w-full mb-1.5" placeholder="-- Rekomendasi Ancaman BSSN --">
                        <option value="">-- Pilih Rekomendasi Ancaman Standar BSSN --</option>
                    </select>
                    <input type="text" name="ancaman" id="ancaman" value="{{ old('ancaman') }}" placeholder="Deskripsikan ancaman..." required class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label for="kerawanan" class="block font-bold text-gray-700">Kerawanan / Kelemahan / Penyebab: <span class="text-red-500">*</span></label>
                        <span class="text-[10px] text-gray-500 italic">Dapat memilih rekomendasi kerentanan otomatis</span>
                    </div>
                    <select id="select_kerawanan_preset" class="searchable-select w-full mb-1.5" placeholder="-- Rekomendasi Kerentanan BSSN --">
                        <option value="">-- Pilih Rekomendasi Kerentanan BSSN --</option>
                    </select>
                    <textarea name="kerawanan" id="kerawanan" rows="2" placeholder="Celah kelemahan yang ada..." required class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">{{ old('kerawanan') }}</textarea>
                </div>

                <div>
                    <label for="kontrol_teknis" class="block font-bold mb-1 text-gray-700">Kontrol Saat Ini (Existing Control):</label>
                    <textarea name="kontrol_teknis" id="kontrol_teknis" rows="2" placeholder="Kontrol atau SOP pengamanan yang saat ini sudah berjalan..." class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">{{ old('kontrol_teknis') }}</textarea>
                </div>

                <!-- Peta Risiko Live Matrix 5x5 -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 bg-gray-50/80 p-4 border border-gray-200 rounded">
                    <div class="lg:col-span-5 flex flex-col justify-center space-y-4">
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Tingkat Dampak (D): <span class="text-red-500">*</span></label>
                            <select name="skor_dampak" onchange="hitungLiveMatriks()" class="w-full rounded border border-gray-300 p-2 font-semibold bg-white focus:border-[#20b2aa]">
                                <option value="1">1 - Tidak Signifikan</option>
                                <option value="2">2 - Kurang Signifikan</option>
                                <option value="3" selected>3 - Cukup Signifikan</option>
                                <option value="4">4 - Signifikan</option>
                                <option value="5">5 - Sangat Signifikan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold mb-1 text-gray-700">Tingkat Kemungkinan (K): <span class="text-red-500">*</span></label>
                            <select name="skor_kemungkinan" onchange="hitungLiveMatriks()" class="w-full rounded border border-gray-300 p-2 font-semibold bg-white focus:border-[#20b2aa]">
                                <option value="1">1 - Hampir Tidak Terjadi</option>
                                <option value="2">2 - Jarang Terjadi</option>
                                <option value="3" selected>3 - Kadang-Kadang Terjadi</option>
                                <option value="4">4 - Sering Terjadi</option>
                                <option value="5">5 - Hampir Pasti Terjadi</option>
                            </select>
                        </div>

                        <div class="p-3 bg-white border border-gray-200 rounded space-y-1 shadow-2xs">
                            <div class="text-xs font-semibold text-gray-600">Nilai Inherent Risk: <span id="txt_skor" class="font-extrabold text-gray-900">14</span></div>
                            <div class="text-xs font-semibold text-gray-600">Level Inherent: <span id="txt_level" class="font-extrabold text-yellow-600">Sedang</span></div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 overflow-x-auto flex flex-col items-center justify-center">
                        <span class="text-[10px] font-bold text-gray-500 mb-2 uppercase tracking-wide">Peta Risiko Matriks Analisis 5x5 (Standar SPBE)</span>
                        <table class="border-collapse text-[10px] font-bold text-center select-none bg-white border border-gray-300 rounded overflow-hidden">
                            <thead>
                                <tr class="bg-gray-100 text-gray-700 border-b border-gray-300">
                                    <th class="p-1.5 w-12 h-8" rowspan="2">K \ D</th>
                                    <th class="p-1.5 w-10">1</th>
                                    <th class="p-1.5 w-10">2</th>
                                    <th class="p-1.5 w-10">3</th>
                                    <th class="p-1.5 w-10">4</th>
                                    <th class="p-1.5 w-10">5</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @php
                                    $matrixValues = [
                                        5 => [1=>9, 2=>15, 3=>18, 4=>23, 5=>25], 4 => [1=>6, 2=>12, 3=>16, 4=>19, 5=>24],
                                        3 => [1=>4, 2=>10, 3=>14, 4=>17, 5=>22], 2 => [1=>2, 2=>7, 3=>11, 4=>13, 5=>21],
                                        1 => [1=>1, 2=>3, 3=>5, 4=>8, 5=>20]
                                    ];
                                    $matrixColors = [
                                        5 => [1=>'#C6E0B4', 2=>'#FFF2CC', 3=>'#FCE4D6', 4=>'#FF0000', 5=>'#FF0000'],
                                        4 => [1=>'#C6E0B4', 2=>'#FFF2CC', 3=>'#FCE4D6', 4=>'#FCE4D6', 5=>'#FF0000'],
                                        3 => [1=>'#BDD7EE', 2=>'#C6E0B4', 3=>'#FFF2CC', 4=>'#FCE4D6', 5=>'#FF0000'],
                                        2 => [1=>'#BDD7EE', 2=>'#C6E0B4', 3=>'#FFF2CC', 4=>'#FFF2CC', 5=>'#FF0000'],
                                        1 => [1=>'#BDD7EE', 2=>'#BDD7EE', 3=>'#BDD7EE', 4=>'#C6E0B4', 5=>'#FCE4D6']
                                    ];
                                @endphp
                                @for($r=5; $r>=1; $r--)
                                <tr>
                                    <td class="bg-gray-100 text-gray-700 p-1.5 font-bold">{{ $r }}</td>
                                    @for($c=1; $c<=5; $c++)
                                        <td id="cell-{{$r}}-{{$c}}" class="p-1.5 transition-all duration-200 border-l border-gray-200" style="background-color: {{ $matrixColors[$r][$c] }}; color: {{ $matrixValues[$r][$c] >= 21 ? '#fff' : '#000' }}">
                                            {{ $matrixValues[$r][$c] }}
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
                    <div class="border-b border-gray-200 pb-1.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#20b2aa]">Rencana Penanganan & Perlakuan Risiko</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="area_dampak" class="block font-bold mb-1 text-gray-700">Area Dampak Risiko: <span class="text-red-500">*</span></label>
                            <select name="area_dampak" id="area_dampak" required class="w-full rounded border border-gray-300 p-2 bg-white focus:border-[#20b2aa]">
                                <option value="">-- Pilih Area Dampak --</option>
                                @foreach(['Operasional dan Aset TIK', 'Finansial', 'Reputasi', 'Kinerja', 'Layanan Organisasi', 'Hukum dan Regulasi', 'SDM'] as $dmp)
                                    <option value="{{ $dmp }}" {{ old('area_dampak') == $dmp ? 'selected' : '' }}>{{ $dmp }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="opsi_penanganan" class="block font-bold mb-1 text-gray-700">Opsi Penanganan:</label>
                            <select name="opsi_penanganan" id="opsi_penanganan" class="w-full rounded border border-gray-300 p-2 bg-white focus:border-[#20b2aa]">
                                <option value="Mitigasi Risiko">Mitigasi Risiko (Risk Reduction)</option>
                                <option value="Menghindari Risiko">Menghindari Risiko (Risk Avoidance)</option>
                                <option value="Mentransfer Risiko">Mentransfer Risiko (Risk Sharing/Transfer)</option>
                                <option value="Menerima Risiko">Menerima Risiko (Risk Acceptance)</option>
                            </select>
                        </div>
                        <div>
                            <label for="residual_risk" class="block font-bold mb-1 text-gray-700">Apakah Terdapat Residual Risk?</label>
                            <select name="residual_risk" id="residual_risk" class="w-full rounded border border-gray-300 p-2 bg-white focus:border-[#20b2aa]">
                                <option value="Ya" selected>Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="keluaran" class="block font-bold mb-1 text-gray-700">Keluaran (Output):</label>
                            <input type="text" name="keluaran" id="keluaran" placeholder="Contoh: Terpasangnya sistem keamanan / Dokumen SOP" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                        <div>
                            <label for="target_implementasi" class="block font-bold mb-1 text-gray-700">Target / Jadwal Implementasi:</label>
                            <input type="text" name="target_implementasi" id="target_implementasi" value="Triwulan I Tahun 2026" placeholder="Contoh: Triwulan I Tahun 2026" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                        <div>
                            <label for="penanggung_jawab" class="block font-bold mb-1 text-gray-700">Penanggung Jawab (Risk Owner):</label>
                            <input type="text" name="penanggung_jawab" id="penanggung_jawab" value="Kepala Bidang TIK" placeholder="Contoh: Kepala Bidang TIK" class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label for="rencana_aksi" class="block font-bold mb-1 text-gray-700">Rencana Aksi Penanganan Risiko:</label>
                        <textarea name="rencana_aksi" id="rencana_aksi" rows="2" placeholder="Deskripsikan rencana aksi mitigasi detail..." class="w-full rounded border border-gray-300 p-2 focus:border-[#20b2aa] focus:outline-none">{{ old('rencana_aksi') }}</textarea>
                    </div>
                </div>

                <div class="p-3.5 bg-gray-50 border border-gray-200 rounded">
                    <label for="status_residual" class="block font-bold mb-1 uppercase tracking-wide text-[10px] text-gray-700">Status Kelayakan Risiko: <span class="text-red-500">*</span></label>
                    <select name="status_residual" id="status_residual" required class="w-full rounded border border-gray-300 p-2 font-semibold bg-white focus:border-[#20b2aa]">
                        <option value="Acceptable">Acceptable (Dapat Diterima oleh Instansi)</option>
                        <option value="Not Acceptable" selected>Not Acceptable (Perlu Penanganan Tambahan Segera)</option>
                        <option value="N/A">N/A (Belum Dinilai)</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                    <button type="button" onclick="checkBack()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-1.5 px-4 rounded border border-gray-300 transition cursor-pointer">Batal</button>
                    <button type="button" onclick="openSaveModal()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold py-1.5 px-4 rounded transition shadow-2xs cursor-pointer">
                        Simpan Analisis Baru
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Modal Konfirmasi Simpan -->
    <div id="saveConfirmModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">Konfirmasi Penyimpanan</div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed">Apakah Anda yakin seluruh data analisis risiko baru ini sudah diisi dengan benar dan siap disimpan?</div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeSaveModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">Batal</button>
                <button type="button" onclick="submitCreateForm()" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-semibold text-xs py-1.5 px-3 rounded transition cursor-pointer">Ya, Simpan</button>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Batal -->
    <div id="riskBackModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-sm bg-white border border-gray-300 rounded shadow-md overflow-hidden animate-fade-in">
            <div class="bg-gray-100 text-gray-900 px-4 py-2 font-bold border-b border-gray-300 text-sm">Konfirmasi Batal</div>
            <div class="p-4 text-gray-700 text-xs leading-relaxed space-y-1">
                <p class="font-bold text-gray-900">Form analisis telah diisi.</p>
                <p class="text-gray-500">Yakin ingin kembali ke daftar risiko tanpa menyimpan?</p>
            </div>
            <div class="px-4 pb-3 flex justify-end gap-2">
                <button type="button" onclick="closeBackModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium text-xs py-1.5 px-3 rounded border border-gray-300 transition cursor-pointer">Batal</button>
                <a href="{{ route('risks.index') }}" class="bg-slate-700 hover:bg-slate-800 text-white font-medium text-xs py-1.5 px-3 rounded text-center transition cursor-pointer">Ya, Kembali</a>
            </div>
        </div>
    </div>

    <script>
    let formDiisi = false;
    document.getElementById('createRiskForm').addEventListener('input', () => formDiisi = true);

    function checkBack() {
        if (formDiisi) document.getElementById('riskBackModal').classList.remove('hidden');
        else window.location.href = "{{ route('risks.index') }}";
    }
    function closeBackModal() { document.getElementById('riskBackModal').classList.add('hidden'); }

    function submitCreateForm() { hapusDraftForm(); document.getElementById('createRiskForm').submit(); }
    function openSaveModal() { 
        const f = document.getElementById('createRiskForm');
        if (f.checkValidity()) document.getElementById('saveConfirmModal').classList.remove('hidden'); 
        else f.reportValidity();
    }
    function closeSaveModal() { document.getElementById('saveConfirmModal').classList.add('hidden'); }

    // 🌟 BANK DATA ANCAMAN & KERENTANAN SESUAI SHEET EXCEL 2026 DISKOMINFO KOTA KEDIRI
    const BANK_RISIKO_BSSN = {
        'Perangkat Keras': [
            {
                ancaman: 'Server secara logikal dapat diakses oleh pihak yang tidak berwenang',
                kategori: 'Penyalahgunaan Kontrol Akses',
                kerentanan: [
                    'Tidak adanya prosedur yang mengatur pengaksesan server secara logikal sesuai dengan wewenang dan privilege personil',
                    'Password tidak pernah diganti secara berkala',
                    'Tidak menerapkan sistem keamanan pada server',
                    'Belum ada penerapan segmentasi jaringan',
                    'VPN belum terintegrasi dengan active directory'
                ]
            },
            {
                ancaman: 'Server secara fisikal dapat diakses oleh pihak yang tidak berwenang',
                kategori: 'Keamanan Infrastruktur',
                kerentanan: [
                    'Tidak adanya prosedur yang mengatur pengaksesan server secara fisikal sesuai dengan wewenang dan privilege personil',
                    'Tidak menerapkan sistem keamanan fisik pada server',
                    'Pengawasan akses fisik oleh pihak berwenang kurang optimal',
                    'Akses keluar masuk ruang server tidak terkendali dan terdokumentasikan dengan baik',
                    'Rak server tidak dikunci'
                ]
            },
            {
                ancaman: 'Terjadi peretasan pada server',
                kategori: 'Insiden Serangan Malware',
                kerentanan: [
                    'Server dapat disusupi backdoor',
                    'Kurangnya security awareness pengguna server',
                    'Manajemen password yang buruk',
                    'Tidak ada anti malware atau antivirus',
                    'OS server tidak up-to-date',
                    'Pelaksanaan Vulnerability Assessment tidak dilakukan secara berkala'
                ]
            },
            {
                ancaman: 'Kerusakan pada server / Hardware Failure',
                kategori: 'Terganggunya Keberlangsungan Layanan',
                kerentanan: [
                    'Kurangnya mekanisme pemeliharaan terhadap server',
                    'Listrik tidak stabil / sering mengalami pemadaman listrik',
                    'Kapasitas server melebihi batas'
                ]
            },
            {
                ancaman: 'PC/ Laptop digunakan oleh pihak yang tidak berwenang',
                kategori: 'Penyalahgunaan Kontrol Akses',
                kerentanan: [
                    'Kurangnya security awareness pengguna PC/laptop',
                    'Tidak ada pengaturan pembatasan penggunaan PC / laptop',
                    'Pengelolaan pengguna dan password PC & laptop belum dilakukan secara terpadu'
                ]
            }
        ],
        'Perangkat Lunak': [
            {
                ancaman: 'Penyalahgunaan aplikasi oleh pihak yang tidak berwenang',
                kategori: 'Penyalahgunaan Kontrol Akses',
                kerentanan: [
                    'Tidak ada dan/atau tidak dilaksanakan kebijakan akses kontrol pengelola IT pada proses otentikasi',
                    'Username dan password tersimpan secara otomatis',
                    'Masih ditemukan bug pada aplikasi',
                    'Tidak ada pembatasan pada mekanisme login (brute-force)',
                    'Kurangnya mekanisme pemantauan hak akses'
                ]
            },
            {
                ancaman: 'Terjadi peretasan pada aplikasi / Web Defacement',
                kategori: 'Insiden Web Defacement',
                kerentanan: [
                    'Tidak melakukan pengujian keamanan secara berkala',
                    'Lemahnya mekanisme kriptografi aplikasi',
                    'Data sensitif/password tertulis pada sistem log',
                    'Kurangnya mekanisme otentikasi (Two Factor Authentication)'
                ]
            },
            {
                ancaman: 'OS terkena serangan siber / malware',
                kategori: 'Insiden Serangan Malware',
                kerentanan: [
                    'Belum ada atau belum diupdate antivirus',
                    'OS tidak up-to-date',
                    'Penggunaan patch pada OS yang tidak terverifikasi'
                ]
            },
            {
                ancaman: 'Database penuh / melebihi kapasitas',
                kategori: 'Terganggunya Keberlangsungan Layanan',
                kerentanan: [
                    'Kurangnya monitoring terhadap kapasitas penggunaan database',
                    'Kurang optimalnya sistem back up pada aplikasi'
                ]
            }
        ],
        'Data & Informasi': [
            {
                ancaman: 'Kebocoran data/informasi diakses oleh pihak yang tidak berwenang',
                kategori: 'Pencurian Data Pribadi',
                kerentanan: [
                    'Kurangnya prosedur mengenai penetapan hak akses terhadap informasi',
                    'Belum adanya kebijakan yang mengatur tentang pengelolaan data/informasi',
                    'Belum diterapkannya algoritma kriptografi terhadap informasi/data',
                    'Kurangnya Awareness mengenai klasifikasi informasi (informasi rahasia/internal/publik)'
                ]
            },
            {
                ancaman: 'Informasi hilang atau corrupt',
                kategori: 'Kesalahan Pengelolaan Data dan Informasi Terbatas',
                kerentanan: [
                    'Kurang optimalnya prosedur back up data',
                    'Kelalaian personil dalam mengelola informasi / data',
                    'Dokumentasi tidak terpelihara secara memadai'
                ]
            }
        ],
        'Sarana Pendukung': [
            {
                ancaman: 'Kehilangan / Kerusakan pada support appliance (UPS, Genset, AC DC)',
                kategori: 'Keamanan Infrastruktur',
                kerentanan: [
                    'Kurangnya pemeliharaan rutin sarana pendukung data center',
                    'Akses ruangan tidak dibatasi',
                    'Listrik tidak stabil / sering mengalami pemadaman listrik'
                ]
            }
        ],
        'SDM & Pihak Ketiga': [
            {
                ancaman: 'Personil melakukan pembocoran informasi',
                kategori: 'Kesalahan Pengelolaan SDM',
                kerentanan: [
                    'Kurangnya security awareness dari personil',
                    'Prosedur rekruitmen tidak melingkupi aspek keamanan informasi',
                    'Social Engineering'
                ]
            },
            {
                ancaman: 'Pihak ketiga membocorkan informasi instansi',
                kategori: 'Kesalahan Pengelolaan oleh Pihak Ketiga',
                kerentanan: [
                    'Kurang jelasnya kebijakan dan perjanjian Non-Disclosure Agreement (NDA)',
                    'Kurang tepatnya cara screening dalam pemilihan vendor pihak ketiga'
                ]
            }
        ]
    };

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
        
        let lvl = 'Sedang'; let color = 'text-yellow-600';
        if(skor >= 21) { 
            lvl = 'Sangat Tinggi'; color = 'text-red-600'; 
            document.getElementById('status_residual').value = 'Not Acceptable';
        }
        else if(skor >= 17) { 
            lvl = 'Tinggi'; color = 'text-orange-500'; 
            document.getElementById('status_residual').value = 'Not Acceptable';
        }
        else if(skor >= 11) { 
            lvl = 'Sedang'; color = 'text-yellow-600'; 
            document.getElementById('status_residual').value = 'Acceptable';
        }
        else if(skor >= 3) { 
            lvl = 'Rendah'; color = 'text-green-600'; 
            document.getElementById('status_residual').value = 'Acceptable';
        } else {
            lvl = 'Sangat Rendah'; color = 'text-blue-500';
            document.getElementById('status_residual').value = 'Acceptable';
        }
        
        const lt = document.getElementById('txt_level');
        lt.className = 'font-extrabold ' + color; lt.innerText = lvl;

        for (let r = 1; r <= 5; r++) {
            for (let c = 1; c <= 5; c++) {
                const cell = document.getElementById(`cell-${r}-${c}`);
                if (cell) { cell.style.outline = 'none'; cell.style.boxShadow = 'none'; }
            }
        }
        const activeCell = document.getElementById(`cell-${k}-${d}`);
        if (activeCell) { activeCell.style.outline = '2px solid #000'; activeCell.style.boxShadow = '0 4px 6px -1px rgba(0,0,0,0.1)'; }
    }

    const STORAGE_KEY = 'autosave_create_risk_form';
    function simpanDraftForm() {
        const obj = {
            asset_id: $('#asset_id').val() || '',
            jenis_risiko: document.getElementById('jenis_risiko')?.value || '',
            kategori_keamanan: $('#kategori_keamanan').val() || '',
            ancaman: document.getElementById('ancaman')?.value || '',
            kerawanan: document.getElementById('kerawanan')?.value || '',
            area_dampak: document.getElementById('area_dampak')?.value || '',
            kontrol_teknis: document.getElementById('kontrol_teknis')?.value || '',
            skor_dampak: document.getElementsByName('skor_dampak')[0]?.value || '3',
            skor_kemungkinan: document.getElementsByName('skor_kemungkinan')[0]?.value || '3',
            status_residual: document.getElementById('status_residual')?.value || ''
        };
        localStorage.setItem(STORAGE_KEY, JSON.stringify(obj));
    }

    function muatDraftForm() {
        const raw = localStorage.getItem(STORAGE_KEY); if (!raw) return;
        const d = JSON.parse(raw);
        if(d.asset_id) $('#asset_id').val(d.asset_id).trigger('change');
        if(document.getElementById('ancaman')) document.getElementById('ancaman').value = d.ancaman;
        if(document.getElementById('kerawanan')) document.getElementById('kerawanan').value = d.kerawanan;
        if(document.getElementsByName('skor_dampak')[0]) document.getElementsByName('skor_dampak')[0].value = d.skor_dampak;
        if(document.getElementsByName('skor_kemungkinan')[0]) document.getElementsByName('skor_kemungkinan')[0].value = d.skor_kemungkinan;
        hitungLiveMatriks();
    }
    function hapusDraftForm() { localStorage.removeItem(STORAGE_KEY); }

    $(document).ready(function() {
        $('.searchable-select').select2({
            width: '100%',
            placeholder: function(){
                return $(this).attr('placeholder') || "-- Pilih Data --";
            },
            allowClear: false
        });

        muatDraftForm(); 
        hitungLiveMatriks();

        const form = document.getElementById('createRiskForm');
        if (form) { 
            form.addEventListener('input', simpanDraftForm); 
            form.addEventListener('change', simpanDraftForm); 
        }

        // 🌟 LISTENER OTOMATISASI ASET -> ANCAMAN -> KERENTANAN
        $('#asset_id').on('change', function() {
            const assetId = $(this).val();
            const selectedOpt = $(this).find('option:selected');
            const klasifikasi = selectedOpt.data('klasifikasi') || '';
            const inputKodeRisiko = document.getElementById('kode_risiko');
            const selAncaman = $('#select_ancaman_preset');
            const selKerawanan = $('#select_kerawanan_preset');

            // 1. Generate Kode Otomatis
            if (assetId) {
                inputKodeRisiko.value = 'Mengkalkulasi kode risiko...';
                fetch(`/risks/generate-code/${assetId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.kode_risiko) inputKodeRisiko.value = data.kode_risiko;
                    })
                    .catch(error => { inputKodeRisiko.value = 'RSK-001'; });
            } else {
                inputKodeRisiko.value = '';
            }

            // 2. Filter Rekomendasi Ancaman Sesuai Klasifikasi Aset
            selAncaman.empty().append('<option value="">-- Pilih Rekomendasi Ancaman Standar BSSN --</option>');
            selKerawanan.empty().append('<option value="">-- Pilih Rekomendasi Kerentanan BSSN --</option>');

            if (klasifikasi && BANK_RISIKO_BSSN[klasifikasi]) {
                BANK_RISIKO_BSSN[klasifikasi].forEach((item, idx) => {
                    selAncaman.append(new Option(item.ancaman, idx));
                });
            }
            selAncaman.trigger('change');
            selKerawanan.trigger('change');

            // 3. Auto-Set Area Dampak Default
            if (klasifikasi === 'Perangkat Keras' || klasifikasi === 'Perangkat Lunak') {
                $('#area_dampak').val('Operasional dan Aset TIK');
            } else if (klasifikasi === 'Data & Informasi') {
                $('#area_dampak').val('Layanan Organisasi');
            } else if (klasifikasi === 'SDM & Pihak Ketiga') {
                $('#area_dampak').val('SDM');
            }
        });

        // 🌟 LISTENER SAAT ANCAMAN DIPILIH -> AUTO FILL & KERENTANAN
        $('#select_ancaman_preset').on('change', function() {
            const idx = $(this).val();
            const selectedOpt = $('#asset_id').find('option:selected');
            const klasifikasi = selectedOpt.data('klasifikasi') || '';
            const selKerawanan = $('#select_kerawanan_preset');

            if (idx !== '' && BANK_RISIKO_BSSN[klasifikasi] && BANK_RISIKO_BSSN[klasifikasi][idx]) {
                const dataAncaman = BANK_RISIKO_BSSN[klasifikasi][idx];
                
                // Isi input text ancaman
                document.getElementById('ancaman').value = dataAncaman.ancaman;

                // Auto set kategori keamanan
                if (dataAncaman.kategori) {
                    $('#kategori_keamanan').val(dataAncaman.kategori).trigger('change');
                }

                // Isi dropdown rekomendasi kerentanan
                selKerawanan.empty().append('<option value="">-- Pilih Rekomendasi Kerentanan BSSN --</option>');
                dataAncaman.kerentanan.forEach(k => {
                    selKerawanan.append(new Option(k, k));
                });
                selKerawanan.trigger('change');
            }
            simpanDraftForm();
        });

        // 🌟 LISTENER SAAT KERENTANAN PRESET DIPILIH -> AUTO ISI TEXTAREA
        $('#select_kerawanan_preset').on('change', function() {
            const val = $(this).val();
            if (val) {
                document.getElementById('kerawanan').value = val;
            }
            simpanDraftForm();
        });
    });
    </script>
</x-app-layout>