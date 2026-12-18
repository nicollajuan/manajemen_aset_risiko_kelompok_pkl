@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title . ' - ' . config('app.name', 'SPBE Kominfo Kota Kediri') : config('app.name', 'SPBE Kominfo Kota Kediri') }}</title>

    <!-- 1. SCRIPT INSTAN SEBELUM RENDER (Cegah FOUC Glitch) -->
    <script>
        (function() {
            if (window.innerWidth >= 768 && localStorage.getItem('sidebar_closed') === 'true') {
                document.documentElement.classList.add('sidebar-is-closed');
            }
        })();
    </script>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- CDN JQUERY & SELECT2 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- CDN SWEETALERT2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- TURBO SPA ENGINE -->
    <script type="module" src="https://cdn.jsdelivr.net/npm/@hotwired/turbo@7.3.0/dist/turbo.es2017-esm.js"></script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        [x-cloak] { display: none !important; }

        /* 1. CUSTOM SCROLLBAR MINIMALIS SLIM */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Kunci lebar sidebar secara instan via CSS jika ditutup */
        @media (min-width: 768px) {
            html.sidebar-is-closed aside#sidebar {
                width: 4rem !important; /* 64px (w-16) */
                overflow: visible !important;
            }
            html.sidebar-is-closed .sidebar-hide-on-mini {
                display: none !important;
            }
            html.sidebar-is-closed .sidebar-center-on-mini {
                justify-content: center !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
        }

        /* 2. PROGRESS BAR TURBO (HALUS & ELEGAN) */
        .turbo-progress-bar {
            height: 3px !important;
            background: linear-gradient(90deg, #20b2aa, #10b981) !important;
            box-shadow: 0 0 10px rgba(32, 178, 170, 0.6) !important;
            z-index: 9999999 !important;
        }

        /* 3. SMOOTH PAGE FADE TRANSITION */
        .page-fade-in {
            animation: fastFadeIn 0.12s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes fastFadeIn {
            from { opacity: 0.88; transform: translateY(1px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* 4. KONSISTENSI FEEDBACK TOMBOL SAAT DITEKAN */
        button, a[href], .cursor-pointer {
            -webkit-tap-highlight-color: transparent;
        }
        button:active, a[href]:active {
            transform: scale(0.985);
            transition: transform 0.05s ease;
        }

        .sidebar-no-scrollbar::-webkit-scrollbar {
            display: none !important;
            width: 0px !important;
            background: transparent !important;
        }

        .sidebar-no-scrollbar {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }

        /* Toast Copy Minimalis */
        #global-copy-toast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            opacity: 0;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 999999;
            pointer-events: none;
        }
        #global-copy-toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        /* Styling Select2 */
        .select2-container--default .select2-selection--single {
            background-image: linear-gradient(to bottom, #ffffff 0%, #eeeeee 100%) !important;
            border: 1px solid #c5c5c5 !important;
            border-radius: 2px !important;
            height: 34px !important;
            display: flex !important;
            align-items: center !important;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.2) !important;
            cursor: pointer !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #333333 !important;
            font-size: 13px !important;
            padding-left: 8px !important;
            line-height: 32px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px !important;
            width: 20px !important;
            background: linear-gradient(to bottom, #eeeeee 0%, #cccccc 100%) !important;
            border-left: 1px solid #adadad !important;
            top: 0 !important;
            right: 0 !important;
        }

        .select2-dropdown {
            border: 1px solid #4a90e2 !important;
            border-top: none !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15) !important;
            border-radius: 0 0 2px 2px !important;
            z-index: 999999 !important;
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
            padding: 6px 8px !important;
            font-size: 13px !important;
            color: #222222 !important;
            cursor: pointer !important;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected],
        .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: #2b72d6 !important;
            color: #ffffff !important;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-[#f4f6f9] h-screen overflow-hidden">
    
    @php
    $userRejectedCount = 0;
    $userRejectedAssetCount = 0;
    $userRejectedRiskCount = 0;
    $userApprovedCount24h = 0;

    if (auth()->check() && auth()->user()->role !== 'admin') {
        if (\Illuminate\Support\Facades\Schema::hasTable('knowledge_assets')) {
            $userRejectedCount = \Illuminate\Support\Facades\DB::table('knowledge_assets')
                ->whereNull('deleted_at')
                ->where('user_id', auth()->id())
                ->where('status_approval', 'Ditolak')
                ->count();

            $userApprovedCount24h = \Illuminate\Support\Facades\DB::table('knowledge_assets')
                ->whereNull('deleted_at')
                ->where('user_id', auth()->id())
                ->where('status_approval', 'Disetujui')
                ->where('updated_at', '>=', now()->subHours(24))
                ->count();
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('assets')) {
            $userRejectedAssetCount = \Illuminate\Support\Facades\DB::table('assets')
                ->whereNull('deleted_at')
                ->where('user_id', auth()->id())
                ->where('status_approval', 'Ditolak')
                ->count();
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('risks')) {
            $userRejectedRiskCount = \Illuminate\Support\Facades\DB::table('risks')
                ->whereNull('deleted_at')
                ->where('user_id', auth()->id())
                ->where('status_approval', 'Ditolak')
                ->count();
        }
    }

    $totalPendingAdmin = ($pendingAssetsCount ?? 0) + ($pendingRisksCount ?? 0) + ($pendingKmCount ?? 0);
    $totalRejectedUser = $userRejectedAssetCount + $userRejectedRiskCount + $userRejectedCount;
    @endphp

    <!-- ROOT CONTAINER -->
    <div class="flex h-screen w-screen relative" 
         x-data="{ 
            isSidebarClosed: localStorage.getItem('sidebar_closed') === 'true',
            mobileMenuOpen: false,
            toggleSidebarDesktop() {
                this.isSidebarClosed = !this.isSidebarClosed;
                localStorage.setItem('sidebar_closed', this.isSidebarClosed ? 'true' : 'false');
                document.documentElement.classList.toggle('sidebar-is-closed', this.isSidebarClosed);
            }
         }">
        
        <!-- BACKDROP OVERLAY MOBILE -->
        <div x-show="mobileMenuOpen" 
             x-cloak
             @click="mobileMenuOpen = false"
             x-transition:enter="transition-opacity ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/60 z-40 md:hidden">
        </div>

        <!-- SIDEBAR -->
        <aside id="sidebar" 
               @click.stop
               :class="{
                   'translate-x-0': mobileMenuOpen,
                   '-translate-x-full md:translate-x-0': !mobileMenuOpen,
                   'md:w-16 md:overflow-visible': isSidebarClosed,
                   'md:w-64 md:overflow-hidden': !isSidebarClosed
               }"
               class="fixed inset-y-0 left-0 z-50 md:static md:inset-auto md:z-auto bg-[#1e2f4d] text-white flex flex-col flex-shrink-0 transition-[width,transform] duration-300 ease-in-out w-64 shadow-2xl md:shadow-lg h-full max-h-screen select-none overflow-visible">
            
            <div class="bg-[#2082cd] p-4 flex items-center justify-between h-[60px] flex-shrink-0 px-5 relative z-20">
                <span x-show="!isSidebarClosed || mobileMenuOpen" class="font-bold text-lg tracking-wider text-white uppercase whitespace-nowrap sidebar-hide-on-mini">PORTAL</span>
                
                <!-- Tombol Toggle Desktop -->
                <button type="button" @click.stop="toggleSidebarDesktop()" title="Perkecil / Perbesar Menu" class="hidden md:block text-white hover:text-gray-200 focus:outline-none cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Tombol Close Mobile -->
                <button type="button" @click.stop="mobileMenuOpen = false" title="Tutup Menu" class="md:hidden text-white hover:text-gray-200 focus:outline-none cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- HEADER BRANDING -->
            <div x-show="!isSidebarClosed || mobileMenuOpen" class="p-4 flex flex-col items-center border-b border-slate-700/60 bg-[#1e2f4d] flex-shrink-0 sidebar-hide-on-mini">
                <img src="{{ asset('images/logo-bssn.png') }}" alt="Logo BSSN" class="w-14 h-14 object-contain mb-2 drop-shadow-md">
                <h2 class="font-bold text-xs tracking-wide text-white text-center uppercase whitespace-nowrap">SIM-TIK TERINTEGRASI</h2>
                <p class="text-[10px] text-slate-300 mt-0.5 whitespace-nowrap">ASET • RISIKO • PENGETAHUAN</p>
            </div>

            <!-- NAVIGASI MENU -->
            <nav class="flex-1 py-2 space-y-1 overflow-y-auto overflow-x-visible sidebar-no-scrollbar">
                
                <!-- BERANDA -->
                <div class="relative group">
                    <a href="{{ route('dashboard') }}" 
                       :class="{ 'md:justify-center md:px-0': isSidebarClosed, 'px-6': !isSidebarClosed }"
                       class="sidebar-center-on-mini flex items-center gap-3.5 py-2.5 text-xs font-semibold transition duration-150 {{ request()->routeIs('dashboard') ? 'bg-[#15233c] text-white border-l-4 border-[#2082cd]' : 'text-slate-300 hover:bg-[#15233c] hover:text-white' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span x-show="!isSidebarClosed || mobileMenuOpen" class="whitespace-nowrap sidebar-hide-on-mini">Beranda</span>
                    </a>
                </div>

                <!-- MANAJEMEN TIK DENGAN HOVER BRIDGE STABIL -->
                <div class="relative group" 
                     x-data="{ 
                         open: {{ request()->routeIs('assets.*', 'risks.*', 'knowledge.*') ? 'true' : 'false' }},
                         isHovered: false,
                         hoverTimeout: null,
                         setHover(state) {
                             clearTimeout(this.hoverTimeout);
                             if (state) {
                                 this.isHovered = true;
                             } else {
                                 this.hoverTimeout = setTimeout(() => {
                                     this.isHovered = false;
                                 }, 150);
                             }
                         }
                     }"
                     @mouseenter="setHover(true)"
                     @mouseleave="setHover(false)">
                    
                    <button type="button" 
                            @click="if(!isSidebarClosed || mobileMenuOpen) open = !open" 
                            :class="{ 'md:justify-center md:px-0': isSidebarClosed, 'px-6': !isSidebarClosed }"
                            class="sidebar-center-on-mini w-full flex items-center justify-between py-2.5 text-xs font-semibold transition duration-150 focus:outline-none cursor-pointer {{ request()->routeIs('assets.*', 'risks.*', 'knowledge.*') ? 'bg-[#15233c] text-white' : 'text-slate-300 hover:bg-[#15233c] hover:text-white' }}">
                        <div class="flex items-center gap-3.5">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            <span x-show="!isSidebarClosed || mobileMenuOpen" class="whitespace-nowrap sidebar-hide-on-mini">Manajemen TIK</span>
                        </div>

                        <div class="flex items-center gap-1.5 sidebar-hide-on-mini" x-show="!isSidebarClosed || mobileMenuOpen">
                            @if(auth()->user()->role === 'admin' && $totalPendingAdmin > 0)
                                <span class="px-1.5 py-0.5 text-[9px] font-bold text-white bg-rose-600 rounded-full" title="Total usulan baru">
                                    {{ $totalPendingAdmin }}
                                </span>
                            @elseif(auth()->user()->role !== 'admin' && $totalRejectedUser > 0)
                                <span class="px-1.5 py-0.5 text-[9px] font-bold text-white bg-rose-600 rounded-full" title="Ada usulan ditolak">
                                    {{ $totalRejectedUser }}
                                </span>
                            @endif
                            <svg class="w-3 h-3 text-slate-400 transition-transform duration-200" :class="{ 'rotate-90 text-[#2082cd]': open }" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </button>

                    <!-- DROPDOWN SIDEBAR (Saat Sidebar Terbuka Normal) -->
                    <div x-show="open && (!isSidebarClosed || mobileMenuOpen)" x-cloak class="bg-[#141f33] border-l-2 border-[#2082cd]/40 space-y-0.5 sidebar-hide-on-mini">
                        <a href="{{ route('assets.index') }}" class="flex items-center justify-between px-9 py-2 text-[11px] font-medium transition duration-150 {{ request()->routeIs('assets.*') ? 'text-[#2082cd] font-bold bg-[#111a2b]' : 'text-slate-300 hover:text-white hover:bg-[#15233c]' }}">
                            <span class="flex items-center gap-2 whitespace-nowrap">
                                <span class="inline-block w-1.5 h-1.5 bg-slate-400 rounded-2xs"></span>
                                <span>Manajemen Aset TIK</span>
                            </span>
                            @if(auth()->user()->role === 'admin' && isset($pendingAssetsCount) &&$pendingAssetsCount > 0)
                                <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full">
                                    {{ $pendingAssetsCount }}
                                </span>
                            @elseif(auth()->user()->role !== 'admin' && $userRejectedAssetCount > 0)
                                <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full" title="Usulan Aset Ditolak">
                                    {{ $userRejectedAssetCount }}
                                </span>
                            @endif
                        </a>
                        
                        <a href="{{ route('risks.index') }}" class="flex items-center justify-between px-9 py-2 text-[11px] font-medium transition duration-150 {{ request()->routeIs('risks.*') ? 'text-[#2082cd] font-bold bg-[#111a2b]' : 'text-slate-300 hover:text-white hover:bg-[#15233c]' }}">
                            <span class="flex items-center gap-2 whitespace-nowrap">
                                <span class="inline-block w-1.5 h-1.5 bg-slate-400 rounded-2xs"></span>
                                <span>Risiko & Matrix</span>
                            </span>
                            @if(auth()->user()->role === 'admin' && isset($pendingRisksCount) &&$pendingRisksCount > 0)
                                <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full">
                                    {{ $pendingRisksCount }}
                                </span>
                            @elseif(auth()->user()->role !== 'admin' && $userRejectedRiskCount > 0)
                                <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full" title="Usulan Risiko Ditolak">
                                    {{ $userRejectedRiskCount }}
                                </span>
                            @endif
                        </a>
                        
                        <a href="{{ route('knowledge.index') }}" class="flex items-center justify-between px-9 py-2 text-[11px] font-medium transition duration-150 {{ request()->routeIs('knowledge.*') ? 'text-[#2082cd] font-bold bg-[#111a2b]' : 'text-slate-400 hover:text-white hover:bg-[#15233c]' }}">
                            <span class="flex items-center gap-2 whitespace-nowrap">
                                <span class="inline-block w-1.5 h-1.5 bg-slate-400 rounded-2xs"></span>
                                <span>Manajemen Pengetahuan</span>
                            </span>
                            @if(auth()->user()->role === 'admin' && isset($pendingKmCount) &&$pendingKmCount > 0)
                                <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full">
                                    {{ $pendingKmCount }}
                                </span>
                            @elseif(auth()->user()->role !== 'admin' && $userRejectedCount > 0)
                                <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full">
                                    {{ $userRejectedCount }}
                                </span>
                            @elseif(auth()->user()->role !== 'admin' && $userApprovedCount24h > 0)
                                <span class="approved-sidebar-badge inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-emerald-600 rounded-full">
                                    ✓ {{ $userApprovedCount24h }}
                                </span>
                            @endif
                        </a>
                    </div>

                    <!-- POP-UP FLYOUT DENGAN INVISIBLE BRIDGE -->
                    <div x-show="isSidebarClosed && !mobileMenuOpen && isHovered" 
                         x-cloak
                         @mouseenter="setHover(true)"
                         @mouseleave="setHover(false)"
                         class="fixed left-16 top-24 w-64 pl-1 z-[99999]">
                        
                        <div class="bg-[#1e2f4d] shadow-2xl border border-slate-700/90 rounded-r-md overflow-hidden">
                            <div class="bg-[#15233c] px-4 py-2.5 text-xs font-bold text-white border-b border-slate-700/80 flex items-center justify-between shadow-sm">
                                <span>Manajemen TIK</span>
                                @if(auth()->user()->role === 'admin' && $totalPendingAdmin > 0)
                                    <span class="px-1.5 py-0.2 text-[9px] font-bold text-white bg-rose-600 rounded-full">{{ $totalPendingAdmin }}</span>
                                @endif
                            </div>
                            <div class="py-1 bg-[#141f33] divide-y divide-slate-800/50">
                                <a href="{{ route('assets.index') }}" @click="isHovered = false" class="flex items-center justify-between px-4 py-2.5 text-xs font-medium transition duration-150 {{ request()->routeIs('assets.*') ? 'text-[#2082cd] font-bold bg-[#111a2b]' : 'text-slate-300 hover:text-white hover:bg-[#15233c]' }}">
                                    <span>Manajemen Aset TIK</span>
                                    @if(auth()->user()->role === 'admin' && isset($pendingAssetsCount) &&$pendingAssetsCount > 0)
                                        <span class="px-1.5 py-0.2 text-[9px] font-bold text-white bg-rose-600 rounded-full">{{ $pendingAssetsCount }}</span>
                                    @endif
                                </a>
                                <a href="{{ route('risks.index') }}" @click="isHovered = false" class="flex items-center justify-between px-4 py-2.5 text-xs font-medium transition duration-150 {{ request()->routeIs('risks.*') ? 'text-[#2082cd] font-bold bg-[#111a2b]' : 'text-slate-300 hover:text-white hover:bg-[#15233c]' }}">
                                    <span>Risiko & Matrix</span>
                                    @if(auth()->user()->role === 'admin' && isset($pendingRisksCount) &&$pendingRisksCount > 0)
                                        <span class="px-1.5 py-0.2 text-[9px] font-bold text-white bg-rose-600 rounded-full">{{ $pendingRisksCount }}</span>
                                    @endif
                                </a>
                                <a href="{{ route('knowledge.index') }}" @click="isHovered = false" class="flex items-center justify-between px-4 py-2.5 text-xs font-medium transition duration-150 {{ request()->routeIs('knowledge.*') ? 'text-[#2082cd] font-bold bg-[#111a2b]' : 'text-slate-300 hover:text-white hover:bg-[#15233c]' }}">
                                    <span>Manajemen Pengetahuan</span>
                                    @if(auth()->user()->role === 'admin' && isset($pendingKmCount) &&$pendingKmCount > 0)
                                        <span class="px-1.5 py-0.2 text-[9px] font-bold text-white bg-rose-600 rounded-full">{{ $pendingKmCount }}</span>
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- PENGATURAN PENGGUNA (KHUSUS ADMIN) -->
                @if(auth()->user()->role === 'admin')
                    <div class="relative group">
                        <a href="{{ route('users.index') }}" 
                           :class="{ 'md:justify-center md:px-0': isSidebarClosed, 'px-6': !isSidebarClosed }"
                           class="sidebar-center-on-mini flex items-center gap-3.5 py-2.5 text-xs font-semibold transition duration-150 {{ request()->routeIs('users.*') ? 'bg-[#15233c] text-white border-l-4 border-[#2082cd]' : 'text-slate-300 hover:bg-[#15233c] hover:text-white' }}">
                            <svg class="w-4 h-4 flex-shrink-0 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span x-show="!isSidebarClosed || mobileMenuOpen" class="whitespace-nowrap sidebar-hide-on-mini">Pengaturan Pengguna</span>
                        </a>
                    </div>
                @endif

            </nav>

            <div x-show="!isSidebarClosed || mobileMenuOpen" class="p-3.5 border-t border-slate-700/60 bg-[#17243e] flex-shrink-0 text-xs text-slate-300 sidebar-hide-on-mini">
                <div class="truncate">
                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">LOGIN SEBAGAI:</p>
                    <p class="font-bold text-white truncate mt-0.5">{{ Auth::user()->role === 'admin' ? 'Tim Koordinasi SPBE' : 'Unit Kerja' }}</p>
                </div>
            </div>
        </aside>

        <!-- KONTEN UTAMA KANAN -->
        <div id="main-content-scroll" class="flex-1 flex flex-col min-w-0 h-full overflow-y-auto">
            
            <header class="bg-white border-b border-gray-200 flex-shrink-0 flex items-center justify-between px-4 sm:px-8 h-[60px] sticky top-0 z-30">
                <div class="flex items-center gap-2">
                    <button type="button" @click.stop="mobileMenuOpen = true" class="md:hidden p-1.5 text-gray-600 hover:text-gray-900 rounded focus:outline-none hover:bg-gray-100 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>

                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" @click.outside="open = false" title="Menu Profil" class="flex items-center gap-2 text-slate-700 hover:text-gray-900 text-xs font-semibold focus:outline-none p-1.5 rounded-lg hover:bg-gray-100 transition cursor-pointer">
                        <div class="w-8 h-8 bg-slate-200 rounded-full flex items-center justify-center text-slate-600 font-bold border border-slate-300 flex-shrink-0 overflow-hidden">
                            <svg class="w-5 h-5 flex-shrink-0 text-slate-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>

                        <span class="hidden sm:inline-block truncate max-w-[200px]">{{ Auth::user()->name }}</span>

                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200 flex-shrink-0" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-52 bg-white rounded-md shadow-lg py-1.5 border border-gray-200 z-50">
                        
                        <div class="px-4 py-2 border-b border-gray-100">
                            <p class="text-[10px] uppercase font-bold text-gray-400">Status Akun</p>
                            <p class="text-xs font-bold text-gray-800 truncate">{{ Auth::user()->role === 'admin' ? 'Tim Koordinasi SPBE' : 'Unit Kerja' }}</p>
                        </div>

                        <a href="{{ route('logout.confirm') }}" data-turbo="false" class="flex items-center gap-2 px-4 py-2 text-xs text-red-600 hover:bg-red-50 font-semibold transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar Aplikasi</span>
                        </a>
                    </div>
                </div>
            </header>

            <div class="p-4 sm:p-8 flex-1 flex flex-col justify-between page-fade-in">
                
                <main class="flex-1">
                    {{ $slot }}
                </main>

                <footer class="bg-white text-gray-600 py-4 px-6 border border-gray-200/80 rounded-md text-xs w-full flex-shrink-0 mt-8 shadow-2xs">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-2">
                        <div>
                            <p class="font-bold text-gray-800 uppercase tracking-wide">Dinas Komunikasi dan Informatika Kota Kediri</p>
                            <p class="text-gray-500 text-[11px]">Jl. Himalaya No.4, Sukorame, Kec. Mojoroto, Kota Kediri, Jawa Timur 64114</p>
                        </div>
                        <div class="text-left md:text-right text-gray-400 text-[11px]">
                            <p>&copy; 2026 Dinas Komunikasi dan Informatika Kota Kediri</p>
                        </div>
                    </div>
                </footer>

            </div>
        </div>
    </div>

    <!-- GLOBAL COPY TOAST NOTIFICATION -->
    <div id="global-copy-toast" class="bg-slate-900/90 backdrop-blur-md text-white text-xs font-semibold px-4 py-2 rounded-full shadow-2xl flex items-center gap-2 border border-slate-700">
        <span class="text-teal-400 font-bold">✓</span>
        <span id="global-copy-text">Tersalin ke clipboard!</span>
    </div>

    <!-- FLOATING BUTTON GOOGLE FORM -->
    <a href="https://forms.gle/XaGkEbghD8B2CVFz5" 
       target="_blank" 
       rel="noopener noreferrer" 
       title="Isi Form Penilaian / Evaluasi SPBE"
       class="fixed bottom-6 right-6 z-40 bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold px-4 py-2.5 rounded-full shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-1 active:scale-95 flex items-center gap-2 border border-amber-200 group">
        <div class="w-6 h-6 bg-slate-900 text-amber-400 rounded-full flex items-center justify-center text-xs font-bold shadow-2xs group-hover:rotate-12 transition-transform">
            📝
        </div>
        <span class="text-xs font-bold tracking-tight hidden sm:inline">Form Evaluasi SPBE</span>
        <span class="text-xs font-extrabold text-slate-700 hidden sm:inline">↗</span>
    </a>

    <!-- SCRIPT INITIALIZER & SWEETALERT2 HANDLER -->
    <script>
    function triggerAlerts() {
        @if(session('success'))
            Swal.fire({
                title: 'Berhasil!',
                html: "{!! session('success') !!}",
                icon: 'success',
                confirmButtonColor: '#20b2aa',
                confirmButtonText: 'OK'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                title: 'Oops...',
                html: "{!! session('error') !!}",
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        @endif

        @if($errors->any())
            Swal.fire({
                title: 'Oops...',
                text: "{{ $errors->first() }}",
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        @endif
    }

    function initializeComponents() {
        if (window.jQuery && $.fn.select2) {
            $('.searchable-select').each(function() {
                if (!$(this).data('select2')) {$(this).select2({
                        width: '100%',
                        placeholder: function() {
                            return $(this).attr('placeholder') || "-- Pilih Data --";
                        },
                        allowClear: false
                    });
                }
            });
        }
        triggerAlerts();
    }

    // 1. GLOBAL HELPER: COPY TO CLIPBOARD
    window.copyToClipboard = function(text, label = 'Teks') {
        if (!text) return;
        navigator.clipboard.writeText(text).then(() => {
            const toast = document.getElementById('global-copy-toast');
            const toastText = document.getElementById('global-copy-text');
            if (toast && toastText) {
                toastText.innerText = `${label} tersalin!`;
                toast.classList.add('show');
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 2000);
            }
        }).catch(err => {
            console.error('Gagal menyalin:', err);
        });
    };

    // Delegasi klik elemen ber-class .copyable-text
    document.addEventListener('click', function(e) {
        const copyTarget = e.target.closest('.copyable-text');
        if (copyTarget) {
            const textToCopy = copyTarget.dataset.copy || copyTarget.innerText.trim();
            const label = copyTarget.dataset.label || 'Teks';
            window.copyToClipboard(textToCopy, label);
        }
    });

    // 2. GLOBAL KEYBOARD SHORTCUT ('/' atau 'Ctrl + K' untuk fokus search)
    window.addEventListener('keydown', function(e) {
        if ((e.key === '/' || ((e.ctrlKey || e.metaKey) && e.key === 'k')) && 
            document.activeElement.tagName !== 'INPUT' && 
            document.activeElement.tagName !== 'TEXTAREA' &&
            document.activeElement.tagName !== 'SELECT') {
            
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                e.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        }
    });

    // 3. GLOBAL AUTO-SPINNER PADA TOMBOL SUBMIT FORM
    document.addEventListener('submit', function(e) {
        const submitBtn = e.target.querySelector('button[type="submit"]');
        if (submitBtn && !submitBtn.disabled) {
            submitBtn.style.opacity = '0.8';
            submitBtn.style.pointerEvents = 'none';
        }
    });

    // 4. CLEANUP TURBO CACHE AGAR TIDAK TERJADI DUPLIKASI ATAU FLICKER
    document.addEventListener("turbo:before-cache", function() {
        if (window.jQuery && $.fn.select2) {
            $('select.select2-hidden-accessible').select2('destroy');
        }
        const toast = document.getElementById('global-copy-toast');
        if (toast) toast.classList.remove('show');
    });

    document.addEventListener("turbo:load", function() {
        if (window.innerWidth >= 768 && localStorage.getItem('sidebar_closed') === 'true') {
            document.documentElement.classList.add('sidebar-is-closed');
        }
        initializeComponents();
    });

    document.addEventListener("DOMContentLoaded", function() {
        initializeComponents();

        const scrollContainer = document.getElementById('main-content-scroll');
        if (scrollContainer) {
            scrollContainer.addEventListener('scroll', function() {
                if ($('.select2-container--open').length > 0) {$('select.select2-hidden-accessible').select2('close');
                }
            }, { passive: true });
        }
    });
    </script>
</body>
</html>