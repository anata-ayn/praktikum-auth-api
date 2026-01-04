<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body { background-color: #000000 !important; font-family: 'Inter', sans-serif; }
        .min-h-screen { background-color: #000000 !important; }

        ::-webkit-scrollbar { width: 12px; height: 12px; }
        ::-webkit-scrollbar-track { background: #000000; }
        ::-webkit-scrollbar-thumb { background-color: #333333; border-radius: 10px; border: 3px solid #000000; }
        ::-webkit-scrollbar-thumb:hover { background-color: #555555; }
        ::-webkit-scrollbar-corner { background: #000000; }

        .apple-card {
            background-color: #1c1c1e;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 20px 40px -10px rgba(0,0,0,0.5);
            overflow: hidden;
        }

        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        
        thead th {
            background-color: #1c1c1e;
            color: #86868b;
            font-size: 11px; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.05em; padding: 16px 24px;
            border-bottom: 1px solid #2c2c2e; text-align: left; white-space: nowrap;
        }

        tbody td {
            padding: 20px 24px; border-bottom: 1px solid #2c2c2e;
            color: #F5F5F7; font-size: 14px; vertical-align: middle;
            transition: background 0.2s;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background-color: rgba(255, 255, 255, 0.03); }

        .status-badge { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 99px; font-size: 11px; font-weight: 600; }
        .status-success { background: rgba(50, 215, 75, 0.15); color: #32d74b; border: 1px solid rgba(50, 215, 75, 0.2); }
        .status-warning { background: rgba(255, 214, 10, 0.15); color: #ffd60a; border: 1px solid rgba(255, 214, 10, 0.2); }
        .status-danger  { background: rgba(255, 69, 58, 0.15);  color: #ff453a;  border: 1px solid rgba(255, 69, 58, 0.2); }

        .btn-add {
            background-color: #0071e3; color: white; padding: 10px 20px;
            border-radius: 99px; font-size: 13px; font-weight: 500;
            transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-add:hover { background-color: #0077ed; box-shadow: 0 0 15px rgba(0, 113, 227, 0.4); }

        .btn-icon { color: #86868b; transition: all 0.2s; }
        .btn-icon:hover { color: white; transform: scale(1.1); }
        .btn-icon.edit:hover { color: #0a84ff; }
        .btn-icon.delete:hover { color: #ff453a; }

        .fade-in { animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
    </style>

    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto fade-in">
            
            {{-- Tombol Kembali yang diminta laporan --}}
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-[#86868b] hover:text-white text-xs font-medium mb-6 transition-colors group">
                <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dashboard
            </a>

            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-white tracking-tight">Database Inventaris</h2>
                    <p class="text-[#86868b] mt-1 text-sm">Sistem manajemen stok real-time.</p>
                </div>

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('products.create') }}" class="btn-add">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Produk Baru
                    </a>
                @endif
            </div>

            @if(session('success'))
                <div class="mb-6 px-4 py-3 rounded-xl bg-[#1c1c1e] border border-[#32d74b] text-[#32d74b] flex items-center shadow-lg animate-pulse">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Alert Mode Penampil untuk User Biasa (Tambahan visual untuk laporan) --}}
            @if(Auth::user()->role !== 'admin')
                <div class="mb-6 p-4 rounded-xl bg-[#2c2c2e]/50 border border-orange-500/30 flex items-center gap-3 text-orange-400 text-sm">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <span><strong>Mode Penampil:</strong> Anda login sebagai User. Akses edit & tambah dibatasi.</span>
                </div>
            @endif

            <div class="apple-card">
                <div class="overflow-x-auto">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Harga (IDR)</th>
                                <th>Status Stok</th>
                                <th>Kode SKU</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td class="font-medium text-white">
                                        {{ $product->name }}
                                    </td>
                                    
                                    <td class="text-[#0a84ff] font-mono">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    
                                    <td>
                                        @if($product->stock > 5)
                                            <span class="status-badge status-success">Tersedia ({{ $product->stock }})</span>
                                        @elseif($product->stock > 0)
                                            <span class="status-badge status-warning">Menipis ({{ $product->stock }})</span>
                                        @else
                                            <span class="status-badge status-danger">Habis</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="font-mono text-xs text-[#86868b] border border-[#3a3a3c] px-2 py-1 rounded">
                                            {{ $product->sku }}
                                        </span>
                                    </td>

                                    <td class="text-right">
                                        <div class="flex justify-end items-center gap-4">
                                            @if(Auth::user()->role === 'admin')
                                                <a href="{{ route('products.edit', $product->id) }}" class="btn-icon edit" title="Edit Data">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </a>

                                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $product->name }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-icon delete" title="Hapus Data">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-[#86868b] italic">Read Only</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-[#86868b]">
                                            <div class="w-16 h-16 bg-[#2c2c2e] rounded-full flex items-center justify-center mb-4">
                                                <svg class="w-8 h-8 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                            </div>
                                            <p class="font-medium text-lg text-gray-400">Database Kosong</p>
                                            <p class="text-sm">Belum ada produk yang ditambahkan.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-8 text-center text-[#86868b] text-xs">
                &copy; 2026 ProductAPI System. Login sebagai: <span class="text-[#0a84ff] font-bold uppercase">{{ Auth::user()->role }}</span>
            </div>

        </div>
    </div>
</x-app-layout>