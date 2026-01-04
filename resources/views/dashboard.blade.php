<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Dashboard - ProductAPI Console</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Palet Warna Resmi Apple UI
                        'apple-gray': '#F5F5F7',      // Background umum
                        'apple-dark': '#1D1D1F',      // Teks utama
                        'apple-blue': '#0071E3',      // Aksen tautan/tombol
                        'apple-blue-hover': '#0077ED',
                        'card-white': '#FFFFFF',      // Background kartu
                        'border-light': '#D2D2D7',    // Border halus
                        'text-secondary': '#86868B',  // Teks sekunder
                    },
                    fontFamily: {
                        sans: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'San Francisco', 'Helvetica Neue', 'sans-serif'],
                    },
                    boxShadow: {
                        'apple-card': '0 4px 24px rgba(0, 0, 0, 0.04)', // Bayangan super halus
                        'apple-hover': '0 8px 30px rgba(0, 0, 0, 0.08)',
                    }
                }
            }
        }
    </script>

    <style>
        /* --- ESTETIKA KHAS APPLE --- */
        
        body {
            background-color: #F5F5F7; /* Latar belakang abu-abu terang khas Apple */
            color: #1D1D1F;            /* Hitam tidak pekat (easier on eyes) */
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased; /* Teks tajam di layar Retina */
            -moz-osx-font-smoothing: grayscale;
        }

        /* 1. Sidebar Kaca (Frosted Glass macOS) */
        .glass-sidebar {
            background-color: rgba(255, 255, 255, 0.8);
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border-right: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* 2. Kartu (iOS Widgets Style) */
        .apple-card {
            background-color: #FFFFFF;
            border-radius: 20px; /* Sudut membulat besar */
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); /* Kurva animasi Apple */
            border: 1px solid rgba(0,0,0,0.02);
        }
        
        .apple-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
        }

        /* 3. Tipografi Header */
        h1, h2, h3 {
            letter-spacing: -0.02em; /* Kerning rapat ala SF Pro */
        }

        /* 4. Tombol Premium */
        .btn-apple {
            background-color: #0071E3;
            color: white;
            font-weight: 500;
            border-radius: 9999px; /* Pill shape */
            transition: all 0.2s ease;
        }
        .btn-apple:hover {
            background-color: #0077ED;
            transform: scale(1.02);
        }

        /* 5. Custom Scrollbar (Tersembunyi tapi fungsional) */
        ::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }

        /* Animasi Fade In Halaman */
        .fade-enter {
            animation: fadeIn 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(10px);
        }
        @keyframes fadeIn {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body x-data="{ sidebarOpen: false, profileOpen: false }" class="h-screen flex overflow-hidden selection:bg-apple-blue selection:text-white">

    <div x-show="sidebarOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false" 
         class="fixed inset-0 z-40 bg-black/20 backdrop-blur-sm md:hidden">
    </div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
           class="glass-sidebar fixed inset-y-0 left-0 z-50 w-72 transition-transform duration-300 md:relative md:translate-x-0 flex flex-col justify-between py-6">
        
        <div class="px-6">
            <div class="flex items-center gap-3 mb-10 pl-2">
                <div class="w-8 h-8 bg-black text-white rounded-lg flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="font-semibold text-xl tracking-tight text-apple-dark">ProductAPI</span>
            </div>

            <nav class="space-y-1">
                <div class="px-3 mb-2 mt-2">
                    <span class="text-[11px] font-semibold text-text-secondary uppercase tracking-wider">Ikhtisar</span>
                </div>

                <a href="#" class="group flex items-center gap-3 px-3 py-2.5 text-sm font-medium bg-black/5 text-apple-dark rounded-xl transition-colors">
                    <svg class="w-5 h-5 text-apple-blue" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('products.index') }}" class="group flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-text-secondary hover:bg-black/5 hover:text-apple-dark rounded-xl transition-colors">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-apple-dark transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    Inventaris
                </a>

                <a href="#" class="group flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-text-secondary hover:bg-black/5 hover:text-apple-dark rounded-xl transition-colors">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-apple-dark transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Analitik
                </a>

                <div class="px-3 mb-2 mt-8">
                    <span class="text-[11px] font-semibold text-text-secondary uppercase tracking-wider">Pengaturan</span>
                </div>

                <a href="#" class="group flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-text-secondary hover:bg-black/5 hover:text-apple-dark rounded-xl transition-colors">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-apple-dark transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11.543 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    API Keys
                </a>

                <a href="#" class="group flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-text-secondary hover:bg-black/5 hover:text-apple-dark rounded-xl transition-colors">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-apple-dark transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Konfigurasi
                </a>
            </nav>
        </div>

        <div class="px-6 relative">
            <div @click="profileOpen = !profileOpen" class="flex items-center gap-3 p-3 rounded-2xl cursor-pointer hover:bg-black/5 transition-colors">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gray-200 to-gray-400 p-[1px]">
                    <div class="w-full h-full rounded-full bg-white flex items-center justify-center text-sm font-bold text-apple-dark">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-apple-dark truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-text-secondary truncate">{{ ucfirst(Auth::user()->role) }}</p>
                </div>
                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="profileOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>

            <div x-show="profileOpen" 
                 @click.away="profileOpen = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                 class="absolute bottom-full left-6 right-6 mb-2 bg-white/90 backdrop-blur-xl rounded-2xl shadow-apple-card border border-gray-100 p-2 overflow-hidden">
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 font-medium rounded-xl transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
        
        <div class="md:hidden h-16 flex items-center justify-between px-4 bg-white/80 backdrop-blur-md border-b border-gray-200 sticky top-0 z-30">
            <span class="font-semibold text-lg">ProductAPI</span>
            <button @click="sidebarOpen = true" class="p-2 text-gray-600 rounded-lg hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto">
            <div class="max-w-[1200px] mx-auto p-6 md:p-10 fade-enter">
                
                <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4">
                    <div>
                        <h2 class="text-sm font-semibold text-apple-blue uppercase tracking-wide mb-1">Selamat Datang, {{ Auth::user()->name }}</h2>
                        <h1 class="text-4xl font-bold text-apple-dark tracking-tight leading-tight">Pantauan Sistem</h1>
                        <p class="text-text-secondary mt-2 text-lg">Berikut adalah performa API dan inventaris Anda hari ini.</p>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <button class="px-5 py-2.5 bg-white border border-gray-200 text-sm font-medium text-apple-dark rounded-full hover:bg-gray-50 transition shadow-sm">
                            Unduh Laporan
                        </button>
                        
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('products.create') }}" class="btn-apple px-6 py-2.5 text-sm shadow-lg shadow-blue-500/20 flex items-center gap-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Produk
                            </a>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    
                    <div class="apple-card p-6 flex flex-col justify-between h-40">
                        <div class="flex justify-between items-start">
                            <div class="p-2 bg-blue-50 rounded-full">
                                <svg class="w-6 h-6 text-apple-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                +12.5%
                            </span>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-apple-dark tracking-tight">Rp 45.2Jt</p>
                            <p class="text-sm text-text-secondary mt-1">Total Pendapatan</p>
                        </div>
                    </div>

                    <div class="apple-card p-6 flex flex-col justify-between h-40">
                        <div class="flex justify-between items-start">
                            <div class="p-2 bg-orange-50 rounded-full">
                                <svg class="w-6 h-6 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-apple-dark tracking-tight">1,248</p>
                            <p class="text-sm text-text-secondary mt-1">Produk Aktif</p>
                        </div>
                    </div>

                    <div class="apple-card p-6 flex flex-col justify-between h-40">
                        <div class="flex justify-between items-start">
                            <div class="p-2 bg-purple-50 rounded-full">
                                <svg class="w-6 h-6 text-purple-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                +5.2%
                            </span>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-apple-dark tracking-tight">84.5k</p>
                            <p class="text-sm text-text-secondary mt-1">Request API (24h)</p>
                        </div>
                    </div>

                    <div class="apple-card p-6 flex flex-col justify-between h-40">
                        <div class="flex justify-between items-start">
                            <div class="p-2 bg-teal-50 rounded-full">
                                <svg class="w-6 h-6 text-teal-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-50 text-green-600 border border-green-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                Stabil
                            </span>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-apple-dark tracking-tight">24ms</p>
                            <p class="text-sm text-text-secondary mt-1">Rata-rata Latensi</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2 apple-card p-8">
                        <div class="flex justify-between items-center mb-8">
                            <div>
                                <h3 class="text-lg font-bold text-apple-dark">Lalu Lintas API</h3>
                                <p class="text-sm text-text-secondary mt-1">Jumlah request masuk dalam 7 hari terakhir.</p>
                            </div>
                            <div class="flex bg-gray-100 p-1 rounded-lg">
                                <button class="px-3 py-1 text-xs font-semibold bg-white text-apple-dark rounded shadow-sm">7H</button>
                                <button class="px-3 py-1 text-xs font-medium text-text-secondary hover:text-apple-dark transition">30H</button>
                                <button class="px-3 py-1 text-xs font-medium text-text-secondary hover:text-apple-dark transition">90H</button>
                            </div>
                        </div>
                        <div id="trafficChart" class="w-full h-[320px]"></div>
                    </div>

                    <div class="apple-card flex flex-col overflow-hidden">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="font-bold text-apple-dark">Log Terbaru</h3>
                        </div>
                        <div class="flex-1 overflow-y-auto">
                            <ul class="divide-y divide-gray-100">
                                <li class="p-4 hover:bg-gray-50 transition cursor-default">
                                    <div class="flex items-center gap-3">
                                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-apple-dark truncate">Produk Baru Ditambahkan</p>
                                            <p class="text-xs text-text-secondary">iPhone 15 Pro Max</p>
                                        </div>
                                        <span class="text-xs font-medium text-gray-400">2m</span>
                                    </div>
                                </li>
                                <li class="p-4 hover:bg-gray-50 transition cursor-default">
                                    <div class="flex items-center gap-3">
                                        <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-apple-dark truncate">API Key Generated</p>
                                            <p class="text-xs text-text-secondary">Oleh Admin</p>
                                        </div>
                                        <span class="text-xs font-medium text-gray-400">15m</span>
                                    </div>
                                </li>
                                <li class="p-4 hover:bg-gray-50 transition cursor-default">
                                    <div class="flex items-center gap-3">
                                        <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-apple-dark truncate">Peringatan Stok Rendah</p>
                                            <p class="text-xs text-text-secondary">AirPods Pro (Sisa: 2)</p>
                                        </div>
                                        <span class="text-xs font-medium text-gray-400">1j</span>
                                    </div>
                                </li>
                                <li class="p-4 hover:bg-gray-50 transition cursor-default">
                                    <div class="flex items-center gap-3">
                                        <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-apple-dark truncate">Gagal Login (401)</p>
                                            <p class="text-xs text-text-secondary">IP: 192.168.1.5</p>
                                        </div>
                                        <span class="text-xs font-medium text-gray-400">3j</span>
                                    </div>
                                </li>
                                <li class="p-4 hover:bg-gray-50 transition cursor-default">
                                    <div class="flex items-center gap-3">
                                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-apple-dark truncate">Backup Selesai</p>
                                            <p class="text-xs text-text-secondary">Database Utama</p>
                                        </div>
                                        <span class="text-xs font-medium text-gray-400">5j</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="p-4 bg-gray-50 text-center border-t border-gray-100">
                            <a href="#" class="text-xs font-semibold text-apple-blue hover:underline">Lihat Semua Aktivitas</a>
                        </div>
                    </div>
                </div>

                <div class="mt-12 pt-8 border-t border-gray-200 flex flex-col md:flex-row justify-between items-center text-xs text-text-secondary">
                    <p>&copy; 2026 ProductAPI Inc. Seluruh hak cipta dilindungi.</p>
                    <div class="flex gap-4 mt-2 md:mt-0">
                        <a href="#" class="hover:text-apple-dark">Kebijakan Privasi</a>
                        <a href="#" class="hover:text-apple-dark">Syarat & Ketentuan</a>
                        <span class="flex items-center gap-1">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                            Semua Sistem Operasional
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var options = {
                series: [{
                    name: 'Request',
                    data: [120, 240, 180, 350, 280, 420, 390]
                }, {
                    name: 'Error',
                    data: [10, 5, 15, 8, 12, 5, 2]
                }],
                chart: {
                    type: 'area',
                    height: 320,
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false },
                    zoom: { enabled: false }
                },
                colors: ['#0071E3', '#FF3B30'], // Apple Blue & Apple Red
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.1, // Sangat transparan (Modern Look)
                        opacityTo: 0.0,
                        stops: [0, 100]
                    }
                },
                dataLabels: { enabled: false },
                stroke: {
                    curve: 'smooth', // Kurva halus (Bézier curve)
                    width: 3
                },
                xaxis: {
                    categories: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: {
                        style: {
                            colors: '#86868B', // Text Secondary
                            fontSize: '12px',
                            fontWeight: 500
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#86868B',
                            fontSize: '12px',
                            fontWeight: 500
                        },
                        formatter: (value) => { return value >= 1000 ? (value / 1000) + 'k' : value }
                    }
                },
                grid: {
                    borderColor: '#E5E5EA', // Garis grid sangat halus
                    strokeDashArray: 4,
                    yaxis: { lines: { show: true } },
                    xaxis: { lines: { show: false } },
                    padding: { top: 0, right: 0, bottom: 0, left: 10 }
                },
                tooltip: {
                    theme: 'light',
                    style: { fontSize: '12px' },
                    x: { show: false },
                    marker: { show: false }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    markers: { radius: 12 },
                    itemMargin: { horizontal: 10 }
                }
            };

            var chart = new ApexCharts(document.querySelector("#trafficChart"), options);
            chart.render();
        });
    </script>
</body>
</html>