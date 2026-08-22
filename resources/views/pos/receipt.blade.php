<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk #ORD-{{ sprintf('%04d', $order->id) }}</title>
    <style>
        body {
            font-family: 'Courier', monospace;
            font-size: 10px;
            margin: 0;
            padding: 5px;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .line { border-bottom: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 2px 0; }
    </style>
</head>
<body>

    <!-- Header Struk -->
    <div class="text-center">
        <h2 style="margin: 0; font-size: 14px;">DEWIZA PIZZA</h2>
        <p style="margin: 2px 0;">Jalan Teuku Muhammad Hasan 8 Blang Cut Aceh</p>
        <p style="margin: 0;">Telp: 0823 6119 3797</p>
    </div>

    <div class="line"></div>

    <!-- Informasi Transaksi -->
    <table>
        <tr>
            <td>No. Nota</td>
            <td class="text-right bold">#ORD-{{ sprintf('%04d', $order->id) }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td class="text-right">{{ $order->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td class="text-right bold">{{ $order->customer_name }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <!-- Detail Item Pesanan -->
    <table>
        @foreach($order->orderItems as $item)
            <tr>
                <td colspan="2" class="bold">{{ $item->menu->name ?? 'Menu Dihapus' }}</td>
            </tr>
            <tr>
                <td>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <!-- Total Pembayaran -->
    <table>
        <tr style="font-size: 11px;">
            <td class="bold">TOTAL</td>
            <td class="text-right bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    @if($order->note)
        <div class="line"></div>
        <p style="margin: 2px 0;"><strong>Catatan:</strong> {{ $order->note }}</p>
    @endif

    <div class="line"></div>

    <!-- Footer Struk -->
    <div class="text-center" style="margin-top: 10px;">
        <p style="margin: 0;">-- Terima Kasih --</p>
        <p style="margin: 2px 0;">Selamat Menikmati Pizza Kami!</p>
    </div>

</body>
</html>