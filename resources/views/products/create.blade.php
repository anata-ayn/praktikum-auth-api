<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        /* RESET & BACKGROUND */
        body { background-color: #000000 !important; font-family: 'Inter', sans-serif; }
        .min-h-screen { background-color: #000000 !important; }

        /* APPLE CARD STYLE */
        .apple-card {
            background-color: #1c1c1e;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 20px 40px -10px rgba(0,0,0,0.5);
            padding: 32px;
        }

        /* INPUT STYLING */
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #86868b;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            background-color: #2c2c2e;
            border: 1px solid transparent;
            border-radius: 10px;
            color: #ffffff;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-input:focus {
            background-color: #3a3a3c;
            border-color: #0071e3;
            outline: none;
            box-shadow: 0 0 0 4px rgba(0, 113, 227, 0.15);
        }

        /* BUTTONS */
        .btn-submit {
            background-color: #0071e3;
            color: white;
            font-weight: 600;
            font-size: 14px;
            padding: 10px 24px;
            border-radius: 99px;
            transition: all 0.2s;
            width: 100%;
            text-align: center;
        }
        .btn-submit:hover { background-color: #0077ed; transform: scale(1.02); }

        .btn-cancel {
            color: #86868b;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }
        .btn-cancel:hover { color: #ffffff; }

        /* ANIMATION */
        .fade-in { animation: fadeIn 0.5s ease-out forwards; opacity: 0; transform: translateY(10px); }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
    </style>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 fade-in">
            
            {{-- HEADER --}}
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-bold text-white tracking-tight">Produk Baru</h1>
                <p class="text-[#86868b] mt-2 text-sm">Tambahkan item ke inventaris sistem.</p>
            </div>

            {{-- FORM CARD --}}
            <div class="apple-card">
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 rounded-lg text-red-400 text-sm">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="space-y-6">
                        {{-- Nama & SKU --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="form-label">Nama Produk</label>
                                <input type="text" name="name" id="name" class="form-input" placeholder="MacBook Pro" value="{{ old('name') }}" required autofocus>
                            </div>
                            <div>
                                <label for="sku" class="form-label">Kode SKU</label>
                                <input type="text" name="sku" id="sku" class="form-input font-mono" placeholder="PROD-001" value="{{ old('sku') }}" required>
                            </div>
                        </div>

                        {{-- Harga & Stok --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="price" class="form-label">Harga (IDR)</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm">Rp</span>
                                    <input type="number" name="price" id="price" class="form-input pl-10" placeholder="0" value="{{ old('price') }}" required>
                                </div>
                            </div>
                            <div>
                                <label for="stock" class="form-label">Stok Awal</label>
                                <input type="number" name="stock" id="stock" class="form-input" placeholder="0" value="{{ old('stock') }}" required>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="pt-6 flex items-center justify-between border-t border-white/5 mt-4">
                            <a href="{{ route('products.index') }}" class="btn-cancel">Batalkan</a>
                            <div class="w-1/2 md:w-auto">
                                <button type="submit" class="btn-submit">Simpan</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</x-app-layout>