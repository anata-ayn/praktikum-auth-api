<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>ProductAPI - Corporate Enterprise</title>
        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Anton&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
        
        <script src="https://cdn.tailwindcss.com"></script>

        <style>
            /* 1. BASE SETTINGS */
            body {
                background-color: #F5F5F7;
                color: #1d1d1f;
                font-family: 'Inter', sans-serif;
                overflow-x: hidden;
            }

            /* 2. PREMIUM SCROLLBAR */
            ::-webkit-scrollbar { width: 8px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb {
                background: #c1c1c1;
                border-radius: 10px;
                border: 2px solid #F5F5F7;
            }
            ::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }

            /* 3. MIMCO MASSIVE TEXT */
            .mega-brand {
                font-family: 'Anton', sans-serif;
                font-size: clamp(4rem, 15vw, 12rem); 
                line-height: 0.8;
                letter-spacing: -0.02em;
                color: #FFFFFF;
                text-transform: uppercase;
                white-space: nowrap;
                position: absolute;
                bottom: -1%;
                left: -2%;
                z-index: 10;
                pointer-events: none;
                mix-blend-mode: difference;
            }

            /* 4. APPLE ROUNDED UI */
            .apple-card {
                border-radius: 32px;
                background: white;
                box-shadow: 0 4px 20px rgba(0,0,0,0.05);
                transition: transform 0.4s cubic-bezier(0.25, 1, 0.5, 1);
            }
            .apple-card:hover { transform: scale(1.02); }

            /* 5. ANIMATED BUTTON */
            .circle-btn {
                width: 60px; height: 60px;
                border-radius: 50%;
                background: #0071e3;
                color: white;
                display: flex; align-items: center; justify-content: center;
                transition: transform 0.3s ease, width 0.3s ease;
                cursor: pointer;
            }
            .circle-btn:hover { transform: rotate(45deg); background: #000; }

            /* 6. PARALLAX HERO */
            .hero-wrapper {
                height: 100vh; width: 100%; position: relative; overflow: hidden; background: #000;
            }
            .hero-img {
                width: 100%; height: 100%; object-fit: cover; opacity: 0.8; transition: transform 0.5s ease-out;
            }

            /* 7. GLASS NAV */
            .nav-pill {
                background: rgba(29, 29, 31, 0.8);
                backdrop-filter: blur(20px);
                border-radius: 16px;
                color: white;
                padding: 12px 24px;
                display: inline-flex;
                align-items: center;
                gap: 10px;
            }

            .reveal-up {
                opacity: 0; transform: translateY(60px);
                transition: all 1s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .reveal-up.visible { opacity: 1; transform: translateY(0); }
        </style>
    </head>
    <body class="antialiased">

        <nav class="fixed top-0 w-full z-50 p-6 flex justify-between items-start pointer-events-none">
            <div class="pointer-events-auto">
                <div class="nav-pill group cursor-pointer hover:bg-black transition">
                    <div class="h-2 w-2 rounded-full bg-green-400 animate-pulse"></div>
                    <span class="font-bold tracking-wide text-sm">PRODUCT.API</span>
                    <svg class="w-4 h-4 ml-2 opacity-50 group-hover:opacity-100 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>

            <div class="pointer-events-auto flex gap-6 text-xs font-semibold uppercase tracking-widest text-white mix-blend-difference">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="hover:underline">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:underline">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hover:underline">Daftar</a>
                        @endif
                    @endauth
                @endif
                <a href="#features" class="hover:underline hidden md:block">Menu</a>
            </div>
        </nav>

        <header class="hero-wrapper flex flex-col justify-center relative">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2670&auto=format&fit=crop" 
                 class="hero-img absolute inset-0" id="hero-bg">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/30"></div>

            <div class="relative z-20 px-6 md:px-12 w-full max-w-7xl mx-auto h-full flex flex-col justify-center">
                <div class="reveal-up delay-100 max-w-xl">
                    <p class="text-white/80 text-xs font-bold uppercase tracking-[0.2em] mb-4 border-l-2 border-blue-500 pl-4">
                        Modul Praktikum V2.4
                    </p>
                    
                    <h2 class="text-4xl md:text-6xl text-white font-light leading-tight mb-8">
                        Laravel Auth. <br>
                        <strong class="font-semibold text-blue-400">REST API & Git.</strong>
                    </h2>
                    
                    <p class="text-gray-300 text-sm leading-relaxed max-w-sm mb-10">
                        Implementasi sistem manajemen inventaris modern. Menggabungkan keamanan otentikasi, standar API, dan version control.
                    </p>
                    
                    <div class="flex items-center gap-4 group cursor-pointer">
                        <a href="{{ route('register') }}" class="circle-btn">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <span class="text-white text-xs font-bold uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity transform translate-x-[-10px] group-hover:translate-x-0 duration-300">
                            Mulai Sekarang
                        </span>
                    </div>
                </div>
            </div>

            <div class="mega-brand reveal-up delay-300">
                PRODUCT API
            </div>

            <div class="absolute bottom-8 right-8 z-20 flex flex-col items-center gap-2">
                <div class="h-16 w-[1px] bg-white/30">
                    <div class="h-1/2 w-full bg-white animate-bounce"></div>
                </div>
                <span class="text-white text-[10px] uppercase tracking-widest rotate-90 origin-center translate-y-4">Scroll</span>
            </div>
        </header>

        <section id="features" class="bg-[#F5F5F7] py-32 px-6 md:px-12 relative z-20 rounded-t-[60px] -mt-10 border-t border-white/50">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-end mb-20 reveal-up">
                    <h3 class="text-4xl md:text-6xl font-bold tracking-tight text-[#1d1d1f]">
                        Fitur Utama.
                    </h3>
                    <p class="text-gray-500 max-w-xs text-right text-sm hidden md:block">
                        Dirancang untuk skala global dengan perhatian pada detail terkecil.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 h-auto">
                    
                    <div class="md:col-span-8 h-[500px] rounded-[32px] relative overflow-hidden group reveal-up shadow-sm">
                        <img src="https://images.unsplash.com/photo-1551703599-6b3e8379aa8c?q=80&w=2670&auto=format&fit=crop" 
                             class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-105">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent"></div>
                        
                        <div class="absolute bottom-0 left-0 p-10 relative z-10">
                            <h4 class="text-3xl font-bold text-white mb-2">Analitik Gudang.</h4>
                            <p class="text-gray-300 text-sm">Monitoring stok real-time.</p>
                        </div>
                    </div>

                    <div class="md:col-span-4 h-[500px] rounded-[32px] bg-[#0a0a0a] text-white p-10 flex flex-col justify-between reveal-up delay-100 group shadow-xl">
                        <div class="w-14 h-14 bg-white/10 rounded-full flex items-center justify-center backdrop-blur-md border border-white/5">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-3xl font-bold mb-4 text-white">Enkripsi <br>AES-256.</h4>
                            <p class="text-gray-400 text-sm leading-relaxed mb-6">
                                Data Anda dilindungi dengan standar keamanan tertinggi. Privasi adalah prioritas.
                            </p>
                            <span class="inline-block px-5 py-2.5 border border-white/20 rounded-full text-xs font-medium hover:bg-white hover:text-black transition cursor-pointer">Pelajari Security</span>
                        </div>
                    </div>

                    <div class="md:col-span-4 h-[400px] apple-card bg-white p-10 flex flex-col justify-center reveal-up">
                        <h4 class="text-6xl font-bold text-blue-600 mb-2">99.9%</h4>
                        <p class="text-gray-500 font-bold uppercase tracking-widest text-xs">Uptime Guarantee</p>
                    </div>

                    <div class="md:col-span-8 h-[400px] rounded-[32px] bg-[#0a0a0a] border border-white/5 p-10 relative overflow-hidden group reveal-up delay-100 shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/10 to-purple-900/10 pointer-events-none"></div>
                        
                        <div class="relative z-10 flex flex-col h-full justify-between">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="text-3xl font-bold text-white mb-2">Developer API.</h4>
                                    <p class="text-gray-400 text-sm">Integrasi tanpa batas.</p>
                                </div>
                                <div class="flex gap-2">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                </div>
                            </div>
                            <div class="font-mono text-sm text-green-400 bg-black/50 p-6 rounded-xl border border-white/10 mt-6 backdrop-blur-sm">
                                <p><span class="text-purple-400">GET</span> /v1/inventory</p>
                                <p class="ml-4 text-gray-300">"status": "success"</p>
                                <p class="ml-4 text-gray-300">"items": 1,248</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <footer class="bg-white py-20 px-6 border-t border-gray-200">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="flex items-center gap-4">
                    <div class="h-10 w-10 bg-black rounded-full flex items-center justify-center text-white font-bold">P</div>
                    <span class="text-2xl font-bold tracking-tight">ProductAPI</span>
                </div>
                <div class="flex gap-8 text-sm font-medium text-gray-500">
                    <a href="#" class="hover:text-black">Privacy</a>
                    <a href="#" class="hover:text-black">Terms</a>
                    <a href="#" class="hover:text-black">Contact</a>
                </div>
                <p class="text-xs text-gray-400">© 2026 Jakarta, ID.</p>
            </div>
        </footer>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const heroImg = document.getElementById('hero-bg');
                window.addEventListener('scroll', () => {
                    const scroll = window.scrollY;
                    if (scroll < 800) {
                        heroImg.style.transform = `translateY(${scroll * 0.5}px)`;
                    }
                });

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                        }
                    });
                }, { threshold: 0.1 });

                document.querySelectorAll('.reveal-up').forEach(el => observer.observe(el));
            });
        </script>
    </body>
</html>