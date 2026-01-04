<x-app-layout>
    {{-- CUSTOM STYLE: APPLE PRO DARK (FIX LAYOUT) --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        /* 1. BACKGROUND GELAP */
        /* Kita targetkan area konten utama saja, jangan body global agar navbar aman */
        .main-content-wrapper { 
            background-color: #000000;
            font-family: 'Inter', sans-serif;
            /* Trik agar pas satu layar: Tinggi Layar - Tinggi Navbar (65px) */
            height: calc(100vh - 65px); 
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden; /* Mencegah scroll */
        }

        /* 2. KARTU MODAL (Sangat Compact) */
        .apple-card {
            background-color: #1c1c1e;
            border-radius: 18px;
            padding: 24px; /* Padding diperkecil */
            width: 100%;
            max-width: 500px; /* Lebar diperkecil agar lebih ramping */
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 40px 80px -20px rgba(0,0,0,0.8);
            color: #F5F5F7;
            position: relative;
            z-index: 10;
        }

        /* 3. INPUT FIELD */
        .form-label {
            font-size: 11px;
            font-weight: 600;
            color: #86868b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
            display: block;
        }
        .apple-input {
            width: 100%;
            background-color: #2c2c2e;
            border: 1px solid #3a3a3c;
            color: white;
            padding: 8px 12px; /* Lebih tipis */
            border-radius: 8px;
            font-size: 13px;
            transition: all 0.2s ease;
        }
        .apple-input:focus {
            outline: none;
            border-color: #0071e3;
            background-color: #1f1f21;
            box-shadow: 0 0 0 3px rgba(0, 113, 227, 0.25);
        }
        
        .input-group { position: relative; }
        .prefix {
            position: absolute; left: 10px; top: 50%; transform: translateY(-50%);
            color: #86868b; font-size: 13px; font-weight: 500;
        }
        .has-prefix { padding-left: 32px; }

        /* 4. TOMBOL ACTION */
        .btn-primary {
            background-color: #0071e3;
            color: white;
            font-weight: 600;
            font-size: 13px;
            padding: 10px 0;
            border-radius: 8px;
            width: 100%;
            transition: all 0.2s;
            margin-top: 8px;
        }
        .btn-primary:hover { background-color: #0077ed; transform: scale(1.02); }
        
        .btn-secondary {
            color: #6e6e73;
            font-size: 12px;
            font-weight: 500;
            margin-top: 10px;
            display: inline-block;
            transition: color 0.2s;
        }
        .btn-secondary:hover { color: #F5F5F7; }

        /* Ikon Animasi */
        .icon-bounce { animation: bounce 2s infinite; }
        @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-3px); } }
    </style>

    {{-- WRAPPER KONTEN UTAMA (Di bawah Navbar) --}}
    <div class="main-content-wrapper">
        
        <div class="apple-card">
            
            <div class="text-center mb-5">
                <div class="w-10 h-10 bg-[#2c2c2e] rounded-xl flex items-center justify-center mx-auto mb-3 border border-[#3a3a3c] shadow-inner">
                    <svg class="w-5 h-5 text-blue-500 icon-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </div>
                <h1 class="text-xl font-bold text-white tracking-tight">Edit Produk</h1>
                <p class="text-gray-500 text-xs mt-0.5">Memperbarui data <span class="text-gray-300">"{{ $product->name }}"</span></p>
            </div>

            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="apple-input" value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="form-label">Harga</label>
                        <div class="input-group">
                            <span class="prefix">Rp</span>
                            <input type="number" name="price" class="apple-input has-prefix" value="{{ old('price', $product->price) }}" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="apple-input" value="{{ old('stock', $product->stock) }}" required>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="flex justify-between items-center mb-1">
                        <label class="form-label mb-0">Kode SKU</label>
                        <span class="text-[9px] text-gray-500 border border-gray-700 px-1.5 rounded">UNIQUE</span>
                    </div>
                    <input type="text" name="sku" class="apple-input font-mono text-gray-400 uppercase" value="{{ old('sku', $product->sku) }}" required>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn-primary">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('products.index') }}" class="btn-secondary">
                        Batalkan
                    </a>
                </div>

            </form>
        </div>

    </div>
</x-app-layout>