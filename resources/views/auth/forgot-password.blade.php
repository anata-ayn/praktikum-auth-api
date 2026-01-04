<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - ProductAPI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* BASE APPLE STYLE */
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #F2F2F7; /* Apple System Grey 6 */
            height: 100vh;
            overflow: hidden; /* Mencegah scroll */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* APPLE CARD */
        .apple-card {
            background-color: #FFFFFF;
            border-radius: 24px; /* Sudut membulat besar */
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08); /* Bayangan lembut */
            padding: 40px;
            width: 100%;
            max-width: 480px; /* Lebar maksimal agar tidak melar */
        }

        /* INPUT FIELD */
        .form-input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid #D1D1D6;
            background-color: #FFFFFF;
            font-size: 16px; /* Ukuran font terbaca jelas */
            color: #1D1D1F;
            outline: none;
            transition: all 0.2s;
        }
        
        .form-input:focus {
            border-color: #0071E3; /* Apple Blue */
            box-shadow: 0 0 0 4px rgba(0, 113, 227, 0.15);
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            color: #86868B;
            margin-bottom: 8px;
            letter-spacing: 0.05em;
        }

        /* TOMBOL UTAMA */
        .btn-primary {
            width: 100%;
            background-color: #0071E3;
            color: white;
            font-weight: 600;
            font-size: 15px;
            padding: 14px;
            border-radius: 12px;
            transition: all 0.2s;
            margin-top: 10px;
        }
        
        .btn-primary:hover {
            background-color: #0077ED;
            transform: scale(1.01);
        }
        
        .btn-primary:active {
            transform: scale(0.98);
        }

        /* LINK KEMBALI */
        .link-back {
            color: #0071E3;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.2s;
        }
        .link-back:hover { opacity: 0.8; text-decoration: underline; }

        /* ANIMASI */
        .fade-in { animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="w-full px-4 fade-in">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-black text-white rounded-xl shadow-lg mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h1 class="text-2xl font-bold text-[#1D1D1F]">Lupa Kata Sandi?</h1>
            <p class="text-[#86868B] text-sm mt-2 max-w-xs mx-auto">
                Masukkan email Apple ID / ProductAPI Anda untuk menerima instruksi pemulihan.
            </p>
        </div>

        <div class="apple-card mx-auto">
            
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-6">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input id="email" class="form-input" type="email" name="email" :value="old('email')" placeholder="name@example.com" required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-500" />
                </div>

                <button type="submit" class="btn-primary">
                    Kirim Link Reset
                </button>

                <div class="mt-6 text-center pt-6 border-t border-gray-100">
                    <a href="{{ route('login') }}" class="link-back">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Halaman Login
                    </a>
                </div>
            </form>
        </div>

        <div class="text-center mt-8 text-[#86868B] text-xs">
            &copy; 2026 ProductAPI Inc. Aman & Terenkripsi.
        </div>

    </div>

</body>
</html>