<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Dewiza Pizza</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        
        <!-- KOLOM KIRI: Daftar Menu -->
        <div class="w-2/3 p-6 overflow-y-auto flex flex-col justify-between">
            <div>
                <!-- Header / Navbar Utama POS (Logo Bulat) -->
                <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-200">
                    <div class="flex items-center gap-3">
                        <!-- Container Logo Bulat -->
                        <div class="h-12 w-12 rounded-full overflow-hidden border-2 border-red-500 shadow-sm flex items-center justify-center bg-white">
                            <img src="{{ asset('images/logodewizapizza.png') }}" alt="Dewiza Pizza Logo" class="h-full w-full object-cover">
                        </div>
                        <div>
                            <h1 class="text-2xl font-black text-red-600 tracking-tight leading-none">Dewiza Pizza POS</h1>
                            <p class="text-xs text-slate-500 font-medium mt-1">Sistem Kasir & Manajemen Pesanan</p>
                        </div>
                    </div>
                    <a href="{{ route('pos.history') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-lg text-sm shadow transition">
                        📊 Histori & Pemasukan
                    </a>
                </div>

                <!-- Notifikasi Pesan -->
                @if(session('success'))
                    <div class="mb-4 p-3 bg-emerald-100 border border-emerald-300 text-emerald-800 text-sm rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-800 text-sm rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Filter Kategori Button -->
                <div class="flex gap-2 mb-6">
                    <button onclick="filterCategory('all')" class="category-btn px-4 py-1.5 bg-red-600 text-white rounded-full text-xs font-semibold shadow-sm">
                        Semua
                    </button>
                    @foreach($categories as $cat)
                        <button onclick="filterCategory('{{ strtolower($cat->name) }}')" class="category-btn px-4 py-1.5 bg-white border border-slate-300 text-slate-600 hover:bg-slate-50 rounded-full text-xs font-semibold shadow-sm">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>

                <!-- Grid Menu Item -->
                <div class="grid grid-cols-3 gap-4">
                    @forelse($menus as $menu)
                        <div onclick="addToCart({{ $menu->id }}, '{{ $menu->name }}', {{ $menu->price }})" 
                             data-category="{{ strtolower($menu->category->name) }}"
                             class="menu-card bg-white p-4 rounded-xl shadow-sm border border-slate-200 hover:border-red-500 hover:shadow-md cursor-pointer transition flex flex-col justify-between">
                            <div>
                                @if($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="h-32 w-full object-cover rounded-lg mb-3">
                                @else
                                    <div class="h-32 w-full bg-slate-100 rounded-lg mb-3 flex items-center justify-center text-slate-400 text-xs italic">
                                        Tidak Ada Gambar
                                    </div>
                                @endif
                                <span class="text-[10px] uppercase tracking-wider bg-red-50 text-red-600 px-2 py-0.5 rounded-md font-bold">
                                    {{ $menu->category->name }}
                                </span>
                                <h3 class="font-bold text-sm text-slate-800 mt-2 line-clamp-1">{{ $menu->name }}</h3>
                            </div>
                            <p class="text-red-600 font-bold text-sm mt-2">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </p>
                        </div>
                    @empty
                        <div class="col-span-3 py-12 text-center text-slate-400 text-sm">
                            Belum ada menu. Silakan tambahkan menu baru di panel kanan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: Form Transaksi & Tambah Menu -->
        <div class="w-1/3 bg-white p-6 shadow-xl flex flex-col justify-between border-l border-slate-200 overflow-y-auto">
            <div>
                <h2 class="text-xl font-bold text-slate-800 mb-4 pb-2 border-b border-slate-100">Pesanan Baru</h2>
                
                <form action="{{ route('order.store') }}" method="POST" id="orderForm">
                    @csrf
                    <!-- Input Nama Pelanggan -->
                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Pelanggan <span class="text-red-500">*</span></label>
                        <input type="text" name="customer_name" required placeholder="Masukkan nama pelanggan" 
                               class="w-full p-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 focus:outline-none">
                    </div>

                    <!-- Ringkasan Cart Pesanan -->
                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Daftar Item Pesanan</label>
                        <div class="border border-slate-200 rounded-lg p-3 max-h-52 overflow-y-auto divide-y divide-slate-100 bg-slate-50" id="cartContainer">
                            <p class="text-xs text-slate-400 text-center py-6">Klik menu di sebelah kiri untuk memilih item.</p>
                        </div>
                    </div>

                    <!-- Input Catatan Pesanan -->
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea name="note" rows="2" placeholder="Contoh: Tanpa bawang, pedas sedang, takeaway" 
                                  class="w-full p-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-red-500 focus:outline-none"></textarea>
                    </div>

                    <input type="hidden" name="cart" id="cartInput">

                    <!-- Ringkasan Total Harga -->
                    <div class="flex justify-between items-center mb-4 p-3 bg-red-50 rounded-lg border border-red-100 font-bold">
                        <span class="text-sm text-slate-700">Total Pembayaran:</span>
                        <span id="totalText" class="text-red-600 text-lg">Rp 0</span>
                    </div>

                    <!-- Tombol Submit Pesanan -->
                    <button type="submit" id="btnSubmitOrder" disabled class="w-full py-3 bg-red-600 hover:bg-red-700 disabled:bg-slate-300 text-white font-bold rounded-lg text-sm transition shadow-md">
                        Proses Pesanan Sekarang
                    </button>
                </form>
            </div>

            <!-- Form Tambah Menu Baru & Tambah Kategori -->
            <div class="pt-4 border-t border-slate-200 mt-6">
                <h3 class="font-bold text-xs uppercase tracking-wider text-slate-500 mb-2">Form Tambah Menu Baru</h3>
                <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Menu (cth: Pizza Meat Lover)" required 
                           class="w-full p-2 border border-slate-300 rounded text-xs focus:outline-none focus:ring-1 focus:ring-slate-400">
                    
                    <div class="grid grid-cols-2 gap-2">
                        <!-- Dropdown Kategori -->
                        <select name="category_id" id="categorySelect" onchange="toggleNewCategoryInput(this.value)" required 
                                class="w-full p-2 border border-slate-300 rounded text-xs focus:outline-none focus:ring-1 focus:ring-slate-400">
                            <option value="" disabled selected>Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                            <option value="new" class="font-bold text-red-600">+ Tambah Kategori Baru</option>
                        </select>

                        <input type="number" name="price" placeholder="Harga (Rp)" required 
                               class="w-full p-2 border border-slate-300 rounded text-xs focus:outline-none focus:ring-1 focus:ring-slate-400">
                    </div>

                    <!-- Input Nama Kategori Baru (Muncul jika opsi 'new' dipilih) -->
                    <div id="newCategoryWrapper" class="hidden">
                        <input type="text" name="new_category" id="newCategoryInput" placeholder="Masukkan Nama Kategori Baru (cth: Snacking)" 
                               class="w-full p-2 border border-red-300 bg-red-50 rounded text-xs focus:outline-none focus:ring-1 focus:ring-red-400">
                    </div>

                    <div>
                        <label class="block text-[10px] text-slate-500 mb-1">Unggah Gambar Menu</label>
                        <input type="file" name="image" accept="image/*" 
                               class="w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    </div>

                    <button type="submit" class="w-full py-2 bg-slate-800 hover:bg-slate-900 text-white rounded text-xs font-semibold transition">
                        + Simpan Menu
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript Logic Keranjang Kasir & Filter -->
    <script>
        function toggleNewCategoryInput(val) {
            let wrapper = document.getElementById('newCategoryWrapper');
            let input = document.getElementById('newCategoryInput');
            if (val === 'new') {
                wrapper.classList.remove('hidden');
                input.required = true;
            } else {
                wrapper.classList.add('hidden');
                input.required = false;
            }   
        }

        let cart = [];

        function addToCart(id, name, price) {
            let existing = cart.find(item => item.id === id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({ id, name, price, qty: 1 });
            }
            renderCart();
        }

        function updateQty(id, change) {
            let item = cart.find(item => item.id === id);
            if (item) {
                item.qty += change;
                if (item.qty <= 0) {
                    cart = cart.filter(i => i.id !== id);
                }
            }
            renderCart();
        }

        function renderCart() {
            let container = document.getElementById('cartContainer');
            let btnSubmit = document.getElementById('btnSubmitOrder');
            let total = 0;
            
            if (cart.length === 0) {
                container.innerHTML = `<p class="text-xs text-slate-400 text-center py-6">Klik menu di sebelah kiri untuk memilih item.</p>`;
                btnSubmit.disabled = true;
            } else {
                container.innerHTML = '';
                btnSubmit.disabled = false;

                cart.forEach((item) => {
                    let subtotal = item.price * item.qty;
                    total += subtotal;
                    container.innerHTML += `
                        <div class="flex justify-between items-center py-2 text-xs">
                            <div class="flex-1 pr-2">
                                <p class="font-bold text-slate-700">${item.name}</p>
                                <p class="text-slate-400">Rp ${item.price.toLocaleString('id-ID')}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="updateQty(${item.id}, -1)" class="w-5 h-5 bg-slate-200 text-slate-700 font-bold rounded flex items-center justify-center hover:bg-slate-300">-</button>
                                <span class="font-semibold text-slate-800">${item.qty}</span>
                                <button type="button" onclick="updateQty(${item.id}, 1)" class="w-5 h-5 bg-slate-200 text-slate-700 font-bold rounded flex items-center justify-center hover:bg-slate-300">+</button>
                            </div>
                            <span class="font-bold text-slate-800 w-20 text-right">Rp ${subtotal.toLocaleString('id-ID')}</span>
                        </div>
                    `;
                });
            }

            document.getElementById('totalText').innerText = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('cartInput').value = JSON.stringify(cart);
        }

        function filterCategory(categoryName) {
            let cards = document.querySelectorAll('.menu-card');
            cards.forEach(card => {
                if (categoryName === 'all' || card.dataset.category === categoryName) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>