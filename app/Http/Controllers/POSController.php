<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\OrdersExport;
use Maatwebsite\Excel\Facades\Excel;

class POSController extends Controller
{
    /**
     * Menampilkan halaman utama Kasir (POS)
     */
    public function index()
    {
        $categories = Category::all();
        $menus = Menu::with('category')->get();

        return view('pos.index', compact('categories', 'menus'));
    }

    /**
     * Menambah Menu Baru (bisa pilih kategori ada atau buat kategori baru)
     */
    public function storeMenu(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'category_id'  => 'nullable|string',
            'new_category' => 'required_if:category_id,new|nullable|string|max:255',
            'price'        => 'required|numeric|min:0',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if ($request->category_id === 'new' || !$request->category_id) {
            $category = Category::firstOrCreate([
                'name' => trim($request->new_category)
            ]);
            $categoryId = $category->id;
        } else {
            $categoryId = $request->category_id;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        Menu::create([
            'name'        => $request->name,
            'category_id' => $categoryId,
            'price'       => $request->price,
            'image'       => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Menu dan Kategori berhasil ditambahkan!');
    }

    /**
     * Memproses & Menyimpan Transaksi Pesanan Pelanggan
     */
    public function storeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'cart'          => 'required|json',
            'note'          => 'nullable|string'
        ]);

        $cart = json_decode($request->cart, true);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang pesanan tidak boleh kosong!');
        }

        DB::transaction(function () use ($request, $cart) {
            $totalAmount = array_reduce($cart, function ($carry, $item) {
                return $carry + ($item['price'] * $item['qty']);
            }, 0);

            $order = Order::create([
                'customer_name' => $request->customer_name,
                'total_amount'  => $totalAmount,
                'note'          => $request->note,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id'  => $item['id'],
                    'quantity' => $item['qty'],
                    'price'    => $item['price'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);
            }
        });

        return redirect()->back()->with('success', 'Pesanan berhasil diproses!');
    }

    /**
     * Menampilkan Histori Pembelian & Ringkasan Pemasukan (Support Filter Tanggal)
     */
    public function history(Request $request)
    {
        $startDate = $request->start_date;
        $endDate   = $request->end_date;

        $query = Order::with('orderItems.menu')->latest();

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $orders = $query->get();

        // Ringkasan Pemasukan & Jumlah Transaksi Harian, Mingguan, Bulanan
        $dailyOrders   = Order::whereDate('created_at', now())->get();
        $dailyIncome   = $dailyOrders->sum('total_amount');
        $dailyCount    = $dailyOrders->count();

        $weeklyOrders  = Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->get();
        $weeklyIncome  = $weeklyOrders->sum('total_amount');
        $weeklyCount   = $weeklyOrders->count();

        $monthlyOrders = Order::whereMonth('created_at', now()->month)
                              ->whereYear('created_at', now()->year)
                              ->get();
        $monthlyIncome = $monthlyOrders->sum('total_amount');
        $monthlyCount  = $monthlyOrders->count();

        return view('pos.history', compact(
            'orders', 'startDate', 'endDate',
            'dailyIncome', 'dailyCount',
            'weeklyIncome', 'weeklyCount',
            'monthlyIncome', 'monthlyCount'
        ));
    }

    /**
     * Cetak Struk Pembayaran PDF
     */
    public function printReceipt($id)
    {
        $order = Order::with('orderItems.menu')->findOrFail($id);

        $pdf = Pdf::loadView('pos.receipt', compact('order'))
                  ->setPaper([0, 0, 226.77, 500], 'portrait');

        return $pdf->stream('Struk-DewizaPizza-ORD-' . sprintf('%04d', $order->id) . '.pdf');
    }

    /**
     * Export Histori Pesanan ke File Excel (Berdasarkan Filter Tanggal)
     */
    public function exportExcel(Request $request)
    {
        $startDate = $request->start_date;
        $endDate   = $request->end_date;

        $fileName = 'Laporan-DewizaPizza';
        if ($startDate && $endDate) {
            // Perbaikan penulisan variabel disini: $startDate dan $endDate
            $fileName .= "-({$startDate}_sd_{$endDate})";
        } else {
            $fileName .= '-' . date('Y-m-d');
        }

        return Excel::download(new OrdersExport($startDate, $endDate), $fileName . '.xlsx');
    }
}