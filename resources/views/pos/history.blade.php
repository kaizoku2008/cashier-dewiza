<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Transaksi - Dewiza Pizza</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 font-sans p-8 antialiased">
    <div class="max-w-6xl mx-auto">
        
        <!-- Header & Navigasi Utama (Logo Bulat) -->
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-200">
            <div class="flex items-center gap-3">
                <!-- Container Logo Bulat -->
                <div class="h-12 w-12 rounded-full overflow-hidden border-2 border-red-500 shadow-sm flex items-center justify-center bg-white">
                    <img src="{{ asset('images/logodewizapizza.png') }}" alt="Dewiza Pizza Logo" class="h-full w-full object-cover">
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 tracking-tight leading-none">Dewiza Pizza</h1>
                    <p class="text-xs text-slate-500 font-medium mt-1">Histori Transaksi & Laporan Pemasukan</p>
                </div>
            </div>
            <div class="flex gap-2">
                <!-- Tombol Export Excel -->
                <a href="{{ route('pos.export', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" 
                   class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg text-sm transition shadow flex items-center gap-2">
                    📊 Export Excel
                </a>
                <a href="{{ route('pos.index') }}" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg text-sm transition shadow">
                    ← Kembali ke Kasir
                </a>
            </div>
        </div>

        <!-- Ringkasan Pemasukan & Jumlah Transaksi (Harian, Mingguan, Bulanan) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            
            <!-- Hari Ini -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Hari Ini</span>
                    <span class="text-xs font-semibold bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">
                        {{ $dailyCount }} Transaksi
                    </span>
                </div>
                <p class="text-2xl font-extrabold text-blue-600">
                    Rp {{ number_format($dailyIncome, 0, ',', '.') }}
                </p>
            </div>

            <!-- Minggu Ini -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Minggu Ini</span>
                    <span class="text-xs font-semibold bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full">
                        {{ $weeklyCount }} Transaksi
                    </span>
                </div>
                <p class="text-2xl font-extrabold text-indigo-600">
                    Rp {{ number_format($weeklyIncome, 0, ',', '.') }}
                </p>
            </div>

            <!-- Bulan Ini -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Bulan Ini</span>
                    <span class="text-xs font-semibold bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full">
                        {{ $monthlyCount }} Transaksi
                    </span>
                </div>
                <p class="text-2xl font-extrabold text-emerald-600">
                    Rp {{ number_format($monthlyIncome, 0, ',', '.') }}
                </p>
            </div>

        </div>

        <!-- FORM FILTER RENTANG TANGGAL -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-6">
            <form action="{{ route('pos.history') }}" method="GET" class="flex flex-wrap items-end gap-3 text-xs">
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Dari Tanggal:</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="p-2 border border-slate-300 rounded-lg focus:ring-1 focus:ring-red-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Sampai Tanggal:</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="p-2 border border-slate-300 rounded-lg focus:ring-1 focus:ring-red-500 focus:outline-none">
                </div>

                <!-- Tombol Aksi Filter -->
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-lg transition">
                    🔍 Filter
                </button>
                <a href="{{ route('pos.history') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold rounded-lg transition">
                    Reset
                </a>

                <!-- Preset Tanggal Cepat -->
                <div class="ml-auto flex gap-1 items-center">
                    <span class="text-slate-400 mr-1 text-[11px]">Pilih Cepat:</span>
                    <a href="{{ route('pos.history', ['start_date' => now()->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}" 
                       class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-semibold transition">
                        Hari Ini
                    </a>
                    <a href="{{ route('pos.history', ['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->endOfMonth()->format('Y-m-d')]) }}" 
                       class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-semibold transition">
                        Bulan Ini
                    </a>
                    <a href="{{ route('pos.history', ['start_date' => now()->startOfYear()->format('Y-m-d'), 'end_date' => now()->endOfYear()->format('Y-m-d')]) }}" 
                       class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded font-semibold transition">
                        1 Tahun Ini
                    </a>
                </div>
            </form>
        </div>

        <!-- Tabel Transaksi -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">ID & Waktu Transaksi</th>
                        <th class="p-4">Nama Pelanggan</th>
                        <th class="p-4">Detail Menu & Jumlah</th>
                        <th class="p-4">Catatan</th>
                        <th class="p-4 text-right">Total Bayar</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50 transition">
                            <!-- ID Transaksi & Tanggal/Jam Otomatis -->
                            <td class="p-4 align-top">
                                <span class="font-bold text-slate-800">#ORD-{{ sprintf('%04d', $order->id) }}</span>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB
                                </p>
                            </td>

                            <!-- Nama Pelanggan -->
                            <td class="p-4 align-top font-semibold text-slate-700">
                                {{ $order->customer_name }}
                            </td>

                            <!-- Rincian Item Pesanan -->
                            <td class="p-4 align-top">
                                <ul class="space-y-1 text-xs">
                                    @foreach($order->orderItems as $item)
                                        <li class="text-slate-600 flex justify-between max-w-xs">
                                            <span>
                                                <strong class="text-slate-800">{{ $item->menu->name ?? 'Menu Dihapus' }}</strong> 
                                                <span class="text-slate-400">x{{ $item->quantity }}</span>
                                            </span>
                                            <span class="text-slate-500">
                                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>

                            <!-- Catatan Pesanan -->
                            <td class="p-4 align-top text-xs text-slate-500 italic">
                                {{ $order->note ? '"' . $order->note . '"' : '-' }}
                            </td>

                            <!-- Total Pembayaran -->
                            <td class="p-4 align-top text-right font-bold text-emerald-600 text-base">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>

                            <!-- Tombol Cetak Struk PDF -->
                            <td class="p-4 align-top text-center">
                                <a href="{{ route('order.receipt', $order->id) }}" target="_blank" 
                                   class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                                    🖨️ Cetak Struk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-slate-400 text-sm">
                                Tidak ada data transaksi yang ditemukan pada rentang waktu ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>