<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun - ProductAPI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Base Settings */
        body { font-family: 'Inter', sans-serif; overflow: hidden; height: 100vh; background: #000; }
        
        /* --- 3D FLIP ENGINE --- */
        .perspective-container { perspective: 2500px; } /* Perspektif lebih dalam agar rotasi terlihat elegan */
        
        .flipper {
            position: relative; width: 100%; height: 100%;
            transform-style: preserve-3d;
            transition: transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1); /* Apple-like easing */
        }
        
        /* State ketika dibalik */
        .flipper.flipped { transform: rotateY(180deg); }

        /* Sisi Depan & Belakang */
        .flipper-front, .flipper-back {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            backface-visibility: hidden; -webkit-backface-visibility: hidden;
            display: flex;
            background-color: white; /* Pastikan base background putih agar blend sempurna */
        }
        
        /* Sisi belakang diputar duluan */
        .flipper-back { transform: rotateY(180deg); }

        /* --- APPLE UI COMPONENTS --- */
        .form-input {
            width: 100%; padding: 14px 18px; border-radius: 12px;
            border: 1px solid #d2d2d7; background-color: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px); /* Efek kaca halus */
            font-size: 15px; color: #1d1d1f; outline: none; transition: all 0.2s ease;
        }
        .form-input:focus {
            border-color: #0071e3; background-color: #fff; box-shadow: 0 0 0 4px rgba(0, 113, 227, 0.1);
        }

        /* Buttons */
        .btn-apple {
            width: 100%; padding: 14px; border-radius: 12px;
            font-weight: 600; font-size: 15px; transition: all 0.2s;
        }
        .btn-login { background-color: #0071e3; color: white; }
        .btn-login:hover { background-color: #0077ed; }
        
        .btn-register { 
            background: linear-gradient(135deg, #FF2D55, #FF375F); /* Apple Pink/Red Gradient */
            color: white; 
        }
        .btn-register:hover { opacity: 0.9; scale: 1.01; }
    </style>
</head>

<body class="flex w-full h-screen items-center justify-center perspective-container" x-data="{ isFlipped: true }">

    <div class="flipper w-full h-full shadow-2xl" :class="{ 'flipped': isFlipped }">

        <div class="flipper-front" :class="{ 'pointer-events-none': isFlipped }">
            
            <div class="w-full lg:w-[480px] flex flex-col justify-center px-8 md:px-16 bg-white z-20 relative">
                <div class="flex items-center gap-2 mb-10 text-[#1d1d1f]">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.42 2.87 8.17 6.84 9.5.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.89 1.52 2.34 1.08 2.91.83.1-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.92 0-1.09.39-1.98 1.02-2.68-.1-.25-.45-1.27.1-2.64 0 0 .84-.27 2.75 1.02.79-.22 1.65-.33 2.5-.33.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.37.2 2.39.1 2.64.63.7 1.02 1.59 1.02 2.68 0 3.83-2.33 4.66-4.55 4.92.36.31.68.92.68 1.85v2.74c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0012 2z"/></svg>
                    <span class="font-bold text-xl tracking-tight">ProductAPI</span>
                </div>
                <h1 class="text-3xl font-bold text-[#1d1d1f] mb-2">Selamat Datang.</h1>
                <p class="text-[#86868b] mb-8 text-sm leading-relaxed">Masuk untuk melanjutkan sesi Anda.</p>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <input class="form-input" type="email" name="email" placeholder="Email" required>
                    <input class="form-input" type="password" name="password" placeholder="Kata Sandi" required>
                    <button type="submit" class="btn-apple btn-login">Masuk</button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-[#86868b]">Belum punya akun?</p>
                    <button type="button" @click="isFlipped = true" class="mt-2 text-[#0071e3] font-medium hover:underline relative z-30 cursor-pointer">
                        Buat Akun Baru &rarr;
                    </button>
                </div>
            </div>

            <div class="hidden lg:block flex-1 relative overflow-hidden bg-black z-10">
                <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2864&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover scale-105 opacity-90">
                
                <div class="absolute inset-0 bg-gradient-to-r from-white via-transparent to-transparent"></div>
                
                <div class="absolute bottom-16 left-16 max-w-md text-white p-8">
                    <h2 class="text-4xl font-bold mb-4 leading-tight drop-shadow-lg">Keamanan Data Terjamin.</h2>
                    <p class="text-white/90 text-sm leading-relaxed drop-shadow-md">Platform yang dirancang untuk stabilitas dan kecepatan tingkat enterprise.</p>
                </div>
            </div>
        </div>


        <div class="flipper-back" :class="{ 'pointer-events-none': !isFlipped }">
            
            <div class="hidden lg:block flex-1 relative overflow-hidden bg-black z-10 order-2 lg:order-1">
                <img src="https://images.unsplash.com/photo-1620641788421-7a1c342ea42e?q=80&w=2874&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover scale-105 opacity-90">
                
                <div class="absolute inset-0 bg-gradient-to-l from-white via-transparent to-transparent"></div>

                <div class="absolute bottom-16 right-16 max-w-md text-white text-right p-8">
                    <h2 class="text-4xl font-bold mb-4 leading-tight drop-shadow-lg">Mulai Perjalanan Anda.</h2>
                    <p class="text-white/90 text-sm leading-relaxed drop-shadow-md">Bergabunglah dengan ribuan pengembang yang menggunakan ProductAPI.</p>
                </div>
            </div>

            <div class="w-full lg:w-[480px] flex flex-col justify-center px-8 md:px-16 bg-white z-20 relative order-1 lg:order-2">
                <div class="flex items-center gap-2 mb-10 text-[#FF2D55]">
                    <span class="font-bold text-xl tracking-tight">Buat Akun Baru</span>
                </div>
                <h1 class="text-3xl font-bold text-[#1d1d1f] mb-2">Bergabung Sekarang.</h1>
                <p class="text-[#86868b] mb-8 text-sm leading-relaxed">Isi detail di bawah untuk mendapatkan akses.</p>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    <input class="form-input" type="text" name="name" placeholder="Nama Lengkap" required>
                    <input class="form-input" type="email" name="email" placeholder="Alamat Email" required>
                    <input class="form-input" type="password" name="password" placeholder="Kata Sandi (Min. 8)" required>
                    <input class="form-input" type="password" name="password_confirmation" placeholder="Ulangi Kata Sandi" required>
                    <button type="submit" class="btn-apple btn-register">Daftar Sekarang</button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-[#86868b]">Sudah punya akun?</p>
                    <button type="button" @click="isFlipped = false" class="mt-2 text-[#FF2D55] font-medium hover:underline relative z-30 cursor-pointer">
                        &larr; Kembali ke Login
                    </button>
                </div>
            </div>

        </div>
    </div>
</body>
</html>