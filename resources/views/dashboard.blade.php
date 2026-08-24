<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-5 px-2 sm:px-4">
        
        <!-- Header Judul Hijau Polinema & Breadcrumb SIMMAGANG -->
        <div>
            <h1 class="text-xl font-bold text-[#159a48] tracking-tight">
                Sistem Informasi Manajemen Aset TIK, Risiko & Pengetahuan SPBE
            </h1>
            <nav class="flex flex-wrap text-xs text-gray-500 gap-1.5 mt-2 bg-white px-4 py-2.5 rounded border border-gray-200 shadow-2xs">
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l1.293 1.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg> 
                    PORTAL
                </span>
                <span class="text-gray-300">/</span>
                <span class="text-gray-700 font-semibold">Beranda Dashboard</span>
            </nav>
        </div>

        <!-- 1. BANNER UCAPAN SELAMAT DATANG -->
        <div class="bg-[#1e2f4d] text-white p-6 rounded border-l-4 border-[#20b2aa] shadow-2xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-base font-bold text-white">Selamat Datang di SIM-Aset & Risiko TIK</h2>
                <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                    Portal tata kelola inventarisasi 5 klasifikasi aset TIK, penilaian inherent risk, dan manajemen pengetahuan terintegrasi.
                </p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('assets.create') }}" class="bg-[#20b2aa] hover:bg-[#1a9a92] text-white font-medium text-xs py-2 px-3.5 rounded transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 shadow-2xs inline-flex items-center gap-1 cursor-pointer">
                    <span>+ Tambah Aset</span>
                </a>
                <a href="{{ route('assets.index') }}" class="bg-slate-700 hover:bg-slate-600 text-white font-medium text-xs py-2 px-3.5 rounded transition-all duration-200 ease-in-out hover:-translate-y-0.5 hover:shadow-md active:scale-95 shadow-2xs inline-flex items-center gap-1 cursor-pointer">
                    <span>Kelola Inventaris</span>
                </a>
            </div>
        </div>

        <!-- 2. KARTU RINGKASAN STATISTIK INTEGRASI 3 MODUL -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            
            <!-- Total Aset TIK -->
            <a href="{{ route('assets.index') }}" class="bg-white p-4 rounded border border-gray-200 shadow-2xs flex items-center justify-between hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 group cursor-pointer">
                <div>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-[#20b2aa] transition-colors">Total Aset TIK</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalAssets ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-emerald-50 text-[#20b2aa] rounded flex items-center justify-center text-lg font-bold">
                    📁
                </div>
            </a>

            <!-- Aset Kritikalitas Tinggi -->
            <a href="{{ route('assets.index') }}" class="bg-white p-4 rounded border border-gray-200 shadow-2xs flex items-center justify-between hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 group cursor-pointer">
                <div>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-rose-600 transition-colors">Kritikalitas Tinggi</p>
                    <p class="text-2xl font-bold text-rose-600 mt-1">{{ $highCriticality ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-rose-50 text-rose-600 rounded flex items-center justify-center text-lg font-bold">
                    ⚠️
                </div>
            </a>

            <!-- Total Pemetaan Risiko -->
            <a href="{{ route('risks.index') }}" class="bg-white p-4 rounded border border-gray-200 shadow-2xs flex items-center justify-between hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 group cursor-pointer">
                <div>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-[#20b2aa] transition-colors">Register Risiko</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalRisks ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-sky-50 text-[#20b2aa] rounded flex items-center justify-center text-lg font-bold">
                    🛡️
                </div>
            </a>

            <!-- Knowledge Management Base -->
            <a href="{{ route('knowledge.index') }}" class="bg-white p-4 rounded border border-gray-200 shadow-2xs flex items-center justify-between hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 group cursor-pointer">
                <div>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-[#159a48] transition-colors">Knowledge Base</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalKnowledge ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-teal-50 text-[#159a48] rounded flex items-center justify-center text-lg font-bold">
                    📚
                </div>
            </a>
        </div>

        <!-- 3. TABEL REKAPITULASI RESMI SESUAI SHEET 'RINGKASAN' EXCEL 2026 -->
        <div class="bg-white border border-gray-200 rounded p-5 space-y-3 shadow-2xs">
            <div class="flex justify-between items-center border-b border-gray-100 pb-2.5">
                <div>
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider">
                        Rekapitulasi Inventaris Aset TIK
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-0.5">5 Klasifikasi</p>
                </div>
                <a href="{{ route('assets.index') }}" class="text-[11px] font-bold text-[#159a48] hover:underline">
                    Lihat Seluruh Aset ↗
                </a>
            </div>

            <div class="overflow-x-auto rounded border border-gray-300 w-full">
                <table class="min-w-full text-left text-xs border-collapse divide-y divide-gray-300">
                    <thead class="bg-white text-gray-900 font-bold border-b border-gray-300">
                        <tr>
                            <th class="p-2.5 border-r border-gray-300" rowspan="2">Klasifikasi Aset</th>
                            <th class="p-2.5 w-32 text-center border-r border-gray-300" rowspan="2">Jumlah Aset</th>
                            <th class="p-2 text-center border-b border-gray-300" colspan="3">Nilai Kritikalitas Aset</th>
                        </tr>
                        <tr class="bg-gray-50/70 text-gray-800 font-bold border-b border-gray-300 text-center">
                            <th class="p-2 w-28 border-r border-gray-300 text-rose-700">Tinggi</th>
                            <th class="p-2 w-28 border-r border-gray-300 text-amber-700">Sedang</th>
                            <th class="p-2 w-28 text-emerald-700">Rendah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white text-gray-800">
                        @php
                            $klasList = [
                                'Data & Informasi'   => 'Data & Informasi',
                                'Perangkat Lunak'    => 'Perangkat Lunak',
                                'Perangkat Keras'    => 'Perangkat Keras',
                                'Sarana Pendukung'   => 'Sarana Pendukung',
                                'SDM & Pihak Ketiga' => 'SDM & Pihak Ketiga',
                            ];
                        @endphp

                        @foreach($klasList as $key => $label)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="p-2.5 font-semibold text-gray-900 border-r border-gray-200">{{ $label }}</td>
                                <td class="p-2.5 text-center font-bold text-gray-800 border-r border-gray-200">
                                    {{ $summaryTable[$key]['total'] ?? 0 }}
                                </td>
                                <td class="p-2.5 text-center font-mono border-r border-gray-200">
                                    {{ $key === 'SDM & Pihak Ketiga' ? '-' : ($summaryTable[$key]['tinggi'] ?? 0) }}
                                </td>
                                <td class="p-2.5 text-center font-mono border-r border-gray-200">
                                    {{ $key === 'SDM & Pihak Ketiga' ? '-' : ($summaryTable[$key]['sedang'] ?? 0) }}
                                </td>
                                <td class="p-2.5 text-center font-mono">
                                    {{ $key === 'SDM & Pihak Ketiga' ? '-' : ($summaryTable[$key]['rendah'] ?? 0) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 4. SECTION STATISTIK GRAFIK VISUAL (CHART.JS) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            
            <!-- Chart 1: Proporsi Kritikalitas -->
            <div class="bg-white p-5 rounded border border-gray-200 shadow-2xs space-y-3">
                <div class="border-b border-gray-100 pb-2">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider flex items-center gap-1.5">
                        <span>Kritikalitas Aset TIK</span>
                    </h3>
                </div>
                <div class="relative max-w-[240px] mx-auto py-2">
                    <canvas id="kritikalitasChart"></canvas>
                </div>
            </div>

            <!-- Chart 2: Sebaran per Klasifikasi -->
            <div class="bg-white p-5 rounded border border-gray-200 shadow-2xs space-y-3">
                <div class="border-b border-gray-100 pb-2">
                    <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider flex items-center gap-1.5">
                        <span>Sebaran Jumlah Aset per Klasifikasi</span>
                    </h3>
                </div>
                <div class="relative w-full h-[230px] flex items-center">
                    <canvas id="klasifikasiChart"></canvas>
                </div>
            </div>

        </div>

        <!-- 5. PANEL AKSES CEPAT KE 3 MODUL UTAMA -->
        <div class="bg-white border border-gray-200 rounded p-5 shadow-2xs space-y-3">
            <h3 class="text-base font-semibold text-[#20b2aa] border-b border-gray-100 pb-2">Akses Cepat Modul Portal</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                <div class="p-4 border border-gray-200 rounded bg-gray-50/50 hover:bg-gray-50/90 transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-xs text-gray-800 uppercase tracking-wide mb-1 flex items-center gap-1">
                            <span>📁</span> Manajemen Aset TIK
                        </h4>
                        <p class="text-xs text-gray-600 leading-relaxed mb-3">
                            Inventarisasi 5 klasifikasi aset TIK dan kalkulasi nilai CIA Triad & BSSN.
                        </p>
                    </div>
                    <a href="{{ route('assets.index') }}" class="text-xs font-bold text-[#20b2aa] hover:underline inline-flex items-center gap-1">
                        <span>Buka Inventaris Aset</span> &rarr;
                    </a>
                </div>

                <div class="p-4 border border-gray-200 rounded bg-gray-50/50 hover:bg-gray-50/90 transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-xs text-gray-800 uppercase tracking-wide mb-1 flex items-center gap-1">
                            <span>🛡️</span> Manajemen Risiko
                        </h4>
                        <p class="text-xs text-gray-600 leading-relaxed mb-3">
                            Identifikasi ancaman, evaluasi inherent risk 5x5, dan mitigasi penanganan.
                        </p>
                    </div>
                    <a href="{{ route('risks.index') }}" class="text-xs font-bold text-[#20b2aa] hover:underline inline-flex items-center gap-1">
                        <span>Buka Register Risiko</span> &rarr;
                    </a>
                </div>

                <div class="p-4 border border-gray-200 rounded bg-gray-50/50 hover:bg-gray-50/90 transition flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-xs text-gray-800 uppercase tracking-wide mb-1 flex items-center gap-1">
                            <span>📚</span> Knowledge Management
                        </h4>
                        <p class="text-xs text-gray-600 leading-relaxed mb-3">
                            Dokumentasi pengetahuan Tacit & Explicit (SOP, Pedoman) terpusat instansi.
                        </p>
                    </div>
                    <a href="{{ route('knowledge.index') }}" class="text-xs font-bold text-[#20b2aa] hover:underline inline-flex items-center gap-1">
                        <span>Buka Knowledge Base</span> &rarr;
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- SCRIPT RENDER GRAFIK CHART.JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        // Chart Kritikalitas
        const kritikalitasData = @json($kritikalitasStats ?? []);
        const kritLabels = ['Tinggi', 'Sedang', 'Rendah'];
        const kritValues = [
            kritikalitasData['Tinggi'] || 0,
            kritikalitasData['Sedang'] || 0,
            kritikalitasData['Rendah'] || 0
        ];

        new Chart(document.getElementById('kritikalitasChart'), {
            type: 'doughnut',
            data: {
                labels: kritLabels,
                datasets: [{
                    data: kritValues,
                    backgroundColor: ['#e11d48', '#f59e0b', '#10b981'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { size: 11 }, boxWidth: 12 }
                    }
                }
            }
        });

        // Chart Klasifikasi
        const klasifikasiData = @json($klasifikasiStats ?? []);
        const klasLabels = ['Data & Info', 'Perangkat Lunak', 'Perangkat Keras', 'Sarana Pendukung', 'SDM'];
        const klasValues = [
            klasifikasiData['Data & Informasi'] || 0,
            klasifikasiData['Perangkat Lunak'] || 0,
            klasifikasiData['Perangkat Keras'] || 0,
            klasifikasiData['Sarana Pendukung'] || 0,
            klasifikasiData['SDM & Pihak Ketiga'] || 0
        ];

        new Chart(document.getElementById('klasifikasiChart'), {
            type: 'bar',
            data: {
                labels: klasLabels,
                datasets: [{
                    label: 'Jumlah Aset',
                    data: klasValues,
                    backgroundColor: '#20b2aa',
                    borderRadius: 3,
                    hoverBackgroundColor: '#1a9a92'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: { size: 10 } }
                    },
                    x: {
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    });
    </script>
</x-app-layout>