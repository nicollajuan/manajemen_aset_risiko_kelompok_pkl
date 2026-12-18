<x-app-layout title="Dashboard Utama - SPBE">
    <style>
        /* Styling Khusus Fluent UI Windows 11 untuk Dashboard */
        .win11-card {
            background-color: #ffffff !important;
            border: 1px solid #e5e5e5 !important;
            border-radius: 8px !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02), 0 1px 2px rgba(0, 0, 0, 0.03) !important;
            transition: all 0.15s cubic-bezier(0, 0, 0, 1) !important;
        }

        .win11-card-hover:hover {
            border-color: #005fb8 !important;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.06) !important;
            transform: translateY(-1px);
        }

        .win11-command-bar {
            background-color: #fbfbfb !important;
            border: 1px solid #e5e5e5 !important;
            border-radius: 6px !important;
            padding: 8px 14px !important;
        }

        .btn-win11-action {
            background-color: #ffffff !important;
            border: 1px solid #d1d1d1 !important;
            color: #1a1a1a !important;
            border-radius: 4px !important;
            font-size: 0.8125rem !important;
            font-weight: 500 !important;
            padding: 6px 14px !important;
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
            padding: 6px 14px !important;
            transition: all 0.15s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }

        .btn-win11-primary:hover {
            background-color: #004e96 !important;
            border-color: #004e96 !important;
        }

        /* Table Win11 Style */
        .win11-table th {
            background-color: #f9f9f9 !important;
            color: #262626 !important;
            font-weight: 600 !important;
            border-bottom: 1px solid #e5e5e5 !important;
        }

        .win11-table tr:hover {
            background-color: #f0f6ff !important;
        }
    </style>

    <div class="max-w-7xl mx-auto space-y-4 px-2 sm:px-4 py-2">
        
        <!-- HEADER & BREADCRUMB (Windows 11 Address Bar Style) -->
        <div>
            <h1 class="text-xl font-bold text-[#14b8a6] tracking-tight">
                Sistem Informasi Manajemen Aset TIK, Risiko & Pengetahuan SPBE
            </h1>
            <nav class="flex flex-wrap items-center text-xs text-gray-500 gap-1.5 mt-2 bg-white px-3.5 py-2 rounded-[6px] border border-[#e5e5e5] shadow-2xs">
                <span class="flex items-center gap-1.5 font-medium text-gray-700">
                    <svg class="w-3.5 h-3.5 text-[#005fb8]" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l1.293 1.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg> 
                    Portal
                </span>
                <span class="text-gray-300">&gt;</span>
                <span class="text-gray-800 font-semibold">Beranda Dashboard</span>
            </nav>
        </div>

        <!-- 1. BANNER UCAPAN SELAMAT DATANG (Windows 11 Fluent Banner) -->
        <div class="win11-card p-5 border-l-4 border-l-[#005fb8] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 text-[10px] font-bold bg-blue-100 text-[#005fb8] rounded-[3px]">SPBE & BSSN</span>
                    <h2 class="text-base font-bold text-gray-900">Selamat Datang di SIM-Aset, Risiko & Knowledge Base TIK</h2>
                </div>
                <p class="text-xs text-gray-600 mt-1 leading-relaxed max-w-3xl">
                    Portal terpadu tata kelola inventarisasi 5 klasifikasi aset TIK, analisis inherent risk 5x5, dan dokumentasi pengetahuan terintegrasi instansi.
                </p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('assets.create') }}" class="btn-win11-primary cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Aset</span>
                </a>
                <a href="{{ route('assets.index') }}" class="btn-win11-action cursor-pointer">
                    <span>Kelola Inventaris</span>
                </a>
            </div>
        </div>

        <!-- 2. KARTU RINGKASAN STATISTIK (Win11 Quick Cards) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            
            <!-- Total Aset TIK -->
            <a href="{{ route('assets.index') }}" class="win11-card win11-card-hover p-4 block group cursor-pointer">
                <div class="flex justify-between items-start">
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-[#005fb8] transition-colors">Total Aset TIK</p>
                    <span class="text-xs text-gray-400 group-hover:text-[#005fb8]">📁</span>
                </div>
                <p class="text-2xl font-bold text-gray-900 mt-2">{{ $totalAssets ?? 0 }}</p>
            </a>

            <!-- Aset Kritikalitas Tinggi -->
            <a href="{{ route('assets.index') }}" class="win11-card win11-card-hover p-4 block group cursor-pointer">
                <div class="flex justify-between items-start">
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-rose-600 transition-colors">Kritikalitas Tinggi</p>
                    <span class="text-xs text-rose-400">⚠️</span>
                </div>
                <p class="text-2xl font-bold text-rose-600 mt-2">{{ $highCriticality ?? 0 }}</p>
            </a>

            <!-- Total Pemetaan Risiko -->
            <a href="{{ route('risks.index') }}" class="win11-card win11-card-hover p-4 block group cursor-pointer">
                <div class="flex justify-between items-start">
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-[#005fb8] transition-colors">Register Risiko</p>
                    <span class="text-xs text-gray-400 group-hover:text-[#005fb8]">🛡️</span>
                </div>
                <p class="text-2xl font-bold text-gray-900 mt-2">{{ $totalRisks ?? 0 }}</p>
            </a>

            <!-- Knowledge Base -->
            <a href="{{ route('knowledge.index') }}" class="win11-card win11-card-hover p-4 block group cursor-pointer">
                <div class="flex justify-between items-start">
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-[#005fb8] transition-colors">Knowledge Base</p>
                    <span class="text-xs text-gray-400 group-hover:text-[#005fb8]">📚</span>
                </div>
                <p class="text-2xl font-bold text-gray-900 mt-2">{{ $totalKnowledge ?? 0 }}</p>
            </a>
        </div>

        <!-- 3. TABEL REKAPITULASI INVENTARIS ASET (Win11 Table View) -->
        <div class="win11-card p-5 space-y-3">
            <div class="flex justify-between items-center border-b border-gray-100 pb-2.5">
                <div>
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#005fb8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                        Rekapitulasi Inventaris Aset TIK
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-0.5">Distribusi data berdasarkan 5 klasifikasi aset utama SPBE</p>
                </div>
                <a href="{{ route('assets.index') }}" class="text-xs font-bold text-[#005fb8] hover:underline transition-all">
                    Lihat Seluruh Aset ↗
                </a>
            </div>

            <div class="overflow-x-auto rounded-[6px] border border-gray-200 w-full">
                <table class="min-w-full text-left text-xs border-collapse divide-y divide-gray-200 win11-table">
                    <thead>
                        <tr>
                            <th class="p-2.5" rowspan="2">Klasifikasi Aset</th>
                            <th class="p-2.5 w-32 text-center border-l border-gray-200" rowspan="2">Jumlah Aset</th>
                            <th class="p-2 text-center border-l border-gray-200" colspan="3">Nilai Kritikalitas Aset</th>
                        </tr>
                        <tr class="bg-gray-50 border-t border-gray-200 text-center font-bold">
                            <th class="p-1.5 w-28 border-l border-gray-200 text-rose-700 bg-rose-50/60">Tinggi</th>
                            <th class="p-1.5 w-28 border-l border-gray-200 text-amber-700 bg-amber-50/60">Sedang</th>
                            <th class="p-1.5 w-28 border-l border-gray-200 text-emerald-700 bg-emerald-50/60">Rendah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white text-gray-800">
                        @php
                            $klasList = [
                                'Data & Informasi'   => 'Data & Informasi',
                                'Perangkat Lunak'    => 'Perangkat Lunak',
                                'Perangkat Keras'    => 'Perangkat Keras',
                                'Sarana Pendukung'   => 'Sarana Pendukung',
                                'SDM & Pihak Ketiga' => 'SDM & Pihak Ketiga',
                            ];
                        @endphp

                        @foreach($klasList as $key =>$label)
                            <tr class="transition-colors">
                                <td class="p-2.5 font-medium text-gray-900">{{ $label }}</td>
                                <td class="p-2.5 text-center font-bold text-gray-900 border-l border-gray-200">
                                    {{ $summaryTable[$key]['total'] ?? 0 }}
                                </td>
                                <td class="p-2.5 text-center font-mono font-bold text-rose-600 border-l border-gray-200">
                                    {{ $key === 'SDM & Pihak Ketiga' ? '-' : ($summaryTable[$key]['tinggi'] ?? 0) }}
                                </td>
                                <td class="p-2.5 text-center font-mono font-bold text-amber-600 border-l border-gray-200">
                                    {{ $key === 'SDM & Pihak Ketiga' ? '-' : ($summaryTable[$key]['sedang'] ?? 0) }}
                                </td>
                                <td class="p-2.5 text-center font-mono font-bold text-emerald-600 border-l border-gray-200">
                                    {{ $key === 'SDM & Pihak Ketiga' ? '-' : ($summaryTable[$key]['rendah'] ?? 0) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 4. SECTION STATISTIK GRAFIK VISUAL (Fluent Visual Panels) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            
            <!-- Chart 1: Proporsi Kritikalitas -->
            <div class="win11-card p-4 space-y-3">
                <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider">
                        Proporsi Kritikalitas Aset TIK
                    </h3>
                    <span class="text-[10px] text-gray-400 italic">*Klik chart untuk rincian</span>
                </div>
                <div class="relative max-w-[210px] mx-auto py-1">
                    <canvas id="kritikalitasChart" class="cursor-pointer"></canvas>
                </div>
            </div>

            <!-- Chart 2: Sebaran per Klasifikasi -->
            <div class="win11-card p-4 space-y-3">
                <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider">
                        Sebaran Aset per Klasifikasi
                    </h3>
                    <span class="text-[10px] text-gray-400 italic">*Klik batang untuk rincian</span>
                </div>
                <div class="relative w-full h-[210px] flex items-center">
                    <canvas id="klasifikasiChart" class="cursor-pointer"></canvas>
                </div>
            </div>

        </div>

        <!-- 5. PANEL AKSES CEPAT MODUL (Windows 11 Folder Access) -->
        <div class="win11-card p-5 space-y-3">
            <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider border-b border-gray-100 pb-2">
                Akses Cepat Modul Sistem
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="p-3.5 border border-gray-200 rounded-[6px] bg-gray-50/50 hover:bg-gray-100/60 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-sm">💻</span>
                            <h4 class="font-bold text-xs text-gray-800 uppercase tracking-wide">
                                Manajemen Aset TIK
                            </h4>
                        </div>
                        <p class="text-xs text-gray-500 leading-relaxed mb-3">
                            Inventarisasi 5 klasifikasi aset TIK dan kalkulasi nilai CIA Triad & standar BSSN.
                        </p>
                    </div>
                    <a href="{{ route('assets.index') }}" class="text-xs font-bold text-[#005fb8] hover:underline inline-flex items-center gap-1">
                        <span>Buka Inventaris Aset</span> &rarr;
                    </a>
                </div>

                <div class="p-3.5 border border-gray-200 rounded-[6px] bg-gray-50/50 hover:bg-gray-100/60 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-sm">🛡️</span>
                            <h4 class="font-bold text-xs text-gray-800 uppercase tracking-wide">
                                Manajemen Risiko
                            </h4>
                        </div>
                        <p class="text-xs text-gray-500 leading-relaxed mb-3">
                            Identifikasi ancaman, evaluasi inherent risk 5x5, dan penanganan mitigasi.
                        </p>
                    </div>
                    <a href="{{ route('risks.index') }}" class="text-xs font-bold text-[#005fb8] hover:underline inline-flex items-center gap-1">
                        <span>Buka Register Risiko</span> &rarr;
                    </a>
                </div>

                <div class="p-3.5 border border-gray-200 rounded-[6px] bg-gray-50/50 hover:bg-gray-100/60 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-sm">📘</span>
                            <h4 class="font-bold text-xs text-gray-800 uppercase tracking-wide">
                                Knowledge Base
                            </h4>
                        </div>
                        <p class="text-xs text-gray-500 leading-relaxed mb-3">
                            Dokumentasi pengetahuan Tacit & Explicit (SOP & Pedoman) terpusat instansi.
                        </p>
                    </div>
                    <a href="{{ route('knowledge.index') }}" class="text-xs font-bold text-[#005fb8] hover:underline inline-flex items-center gap-1">
                        <span>Buka Knowledge Base</span> &rarr;
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- MODAL DETAIL POPUP INTERAKTIF (Win11 Dialog Style) -->
    <div id="chartDetailModal" class="fixed inset-0 z-50 hidden bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 transition-opacity duration-200">
        <div class="bg-white rounded-[8px] border border-gray-200 shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            
            <div id="modalHeaderBg" class="bg-[#f9f9f9] px-5 py-3 border-b border-gray-200 flex justify-between items-center text-gray-900">
                <h3 id="modalHeaderTitle" class="font-bold text-xs uppercase tracking-wider text-gray-800">Rincian Data Aset</h3>
                <button onclick="closeChartModal()" class="text-gray-400 hover:text-gray-600 text-base font-bold leading-none cursor-pointer focus:outline-none">&times;</button>
            </div>

            <div class="p-5 text-center space-y-2">
                <p id="modalCount" class="text-3xl font-extrabold text-[#005fb8]">0</p>
                <p id="modalCategory" class="text-xs font-bold text-gray-500 tracking-wider uppercase mb-3"></p>
                
                <div class="border-t border-gray-100 pt-3">
                    <div id="modalItemList" class="max-h-52 overflow-y-auto space-y-1.5 text-left pr-1">
                    </div>
                </div>
            </div>

            <div class="px-5 py-2.5 bg-[#f9f9f9] border-t border-gray-200 flex justify-end">
                <button type="button" onclick="closeChartModal()" class="btn-win11-primary cursor-pointer text-xs py-1 px-4">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- SCRIPT RENDER GRAFIK & EVENT KLIK MODAL -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const kritikalitasData = @json($kritikalitasStats ?? []);
        const klasifikasiData = @json($klasifikasiStats ?? []);
        const detailPerKlasifikasi = @json($detailPerKlasifikasi ?? []);
        const detailPerKritikalitas = @json($detailPerKritikalitas ?? []);

        // 1. Chart Kritikalitas
        const kritLabels = ['Tinggi', 'Sedang', 'Rendah'];
        const kritValues = [
            kritikalitasData['Tinggi'] || 0,
            kritikalitasData['Sedang'] || 0,
            kritikalitasData['Rendah'] || 0
        ];

        const ctxKrit = document.getElementById('kritikalitasChart');
        new Chart(ctxKrit, {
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
                        labels: { font: { size: 10, family: 'sans-serif' }, boxWidth: 10 }
                    }
                },
                onClick: (event, elements) => {
                    if (elements.length > 0) {
                        const index = elements[0].index;
                        const label = kritLabels[index];
                        const count = kritValues[index];
                        const items = detailPerKritikalitas[label] || [];
                        openChartModal(`Kritikalitas: ${label}`, count, items);
                    }
                }
            }
        });

        // 2. Chart Klasifikasi
        const klasKeys = ['Data & Informasi', 'Perangkat Lunak', 'Perangkat Keras', 'Sarana Pendukung', 'SDM & Pihak Ketiga'];
        const klasDisplayLabels = ['Data & Info', 'Perangkat Lunak', 'Perangkat Keras', 'Sarana Pendukung', 'SDM'];
        const klasValues = [
            klasifikasiData['Data & Informasi'] || 0,
            klasifikasiData['Perangkat Lunak'] || 0,
            klasifikasiData['Perangkat Keras'] || 0,
            klasifikasiData['Sarana Pendukung'] || 0,
            klasifikasiData['SDM & Pihak Ketiga'] || 0
        ];

        const ctxKlas = document.getElementById('klasifikasiChart');
        new Chart(ctxKlas, {
            type: 'bar',
            data: {
                labels: klasDisplayLabels,
                datasets: [{
                    label: 'Jumlah Aset',
                    data: klasValues,
                    backgroundColor: '#005fb8',
                    borderRadius: 4,
                    hoverBackgroundColor: '#004e96'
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
                        ticks: { precision: 0, font: { size: 9 } },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        ticks: { font: { size: 9, weight: '600' } },
                        grid: { display: false }
                    }
                },
                onClick: (event, elements) => {
                    if (elements.length > 0) {
                        const index = elements[0].index;
                        const fullKey = klasKeys[index];
                        const count = klasValues[index];
                        const items = detailPerKlasifikasi[fullKey] || [];
                        openChartModal(`Klasifikasi: ${fullKey}`, count, items);
                    }
                }
            }
        });
    });

    function openChartModal(categoryTitle, count, items) {
        const modal = document.getElementById('chartDetailModal');
        document.getElementById('modalCategory').innerText = categoryTitle;
        document.getElementById('modalCount').innerText = count;

        const listContainer = document.getElementById('modalItemList');
        listContainer.innerHTML = '';

        if (!items || items.length === 0) {
            listContainer.innerHTML = '<p class="text-xs text-gray-400 italic text-center py-3">Belum ada rincian data aset pada kategori ini.</p>';
        } else {
            items.forEach(name => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'flex items-center gap-2 p-2 rounded bg-gray-50 text-xs text-gray-700 border border-gray-200 transition-colors';
                itemDiv.innerHTML = `
                    <span class="w-4 h-4 rounded-full bg-blue-100 text-[#005fb8] flex items-center justify-center text-[9px] font-bold flex-shrink-0">✓</span>
                    <span class="font-semibold text-gray-800 truncate">${name}</span>
                `;
                listContainer.appendChild(itemDiv);
            });
        }

        modal.classList.remove('hidden');
    }

    function closeChartModal() {
        document.getElementById('chartDetailModal').classList.add('hidden');
    }

    window.addEventListener('click', function(e) {
        const modal = document.getElementById('chartDetailModal');
        if (e.target === modal) closeChartModal();
    });
    </script>
</x-app-layout>