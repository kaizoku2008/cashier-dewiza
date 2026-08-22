<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class OrdersExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithEvents
{
    protected int $totalRows = 0;
    protected $startDate;
    protected $endDate;

    // Terima parameter rentang tanggal dari Controller
    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection(): Collection
    {
        $query = Order::with('orderItems.menu')->latest();

        // Filter berdasarkan tanggal jika parameter tersedia
        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        $orders = $query->get();
        $this->totalRows = $orders->count();
        return $orders;
    }

    public function headings(): array
    {
        return [
            'ID Pesanan',
            'Tanggal & Waktu',
            'Nama Pelanggan',
            'Detail Items Pesanan',
            'Catatan',
            'Total Bayar (Rp)'
        ];
    }

    public function map($order): array
    {
        $itemsList = $order->orderItems->map(function ($item) {
            return ($item->menu->name ?? 'Menu Dihapus') . ' (x' . $item->quantity . ')';
        })->implode(', ');

        return [
            '#ORD-' . sprintf('%04d', $order->id),
            $order->created_at->format('d/m/Y H:i'),
            $order->customer_name,
            $itemsList,
            $order->note ?? '-',
            $order->total_amount
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'DC2626']
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $startRowData = 2;
                $endRowData = $this->totalRows + 1;

                if ($this->totalRows == 0) return;

                $sheet->getStyle('F2:F' . ($endRowData + 4))
                    ->getNumberFormat()
                    ->setFormatCode('"Rp"#,#0');

                $rowSum = $endRowData + 2;
                $rowAvg = $endRowData + 3;
                $rowCount = $endRowData + 4;

                // Rumus Excel
                $sheet->setCellValue('E' . $rowSum, 'TOTAL PEMASUKAN');
                $sheet->setCellValue('F' . $rowSum, "=SUM(F{$startRowData}:F{$endRowData})");

                $sheet->setCellValue('E' . $rowAvg, 'RATA-RATA PESANAN');
                $sheet->setCellValue('F' . $rowAvg, "=AVERAGE(F{$startRowData}:F{$endRowData})");

                $sheet->setCellValue('E' . $rowCount, 'JUMLAH TRANSAKSI');
                $sheet->setCellValue('F' . $rowCount, "=COUNT(F{$startRowData}:F{$endRowData})");

                $sheet->getStyle("E{$rowSum}:F{$rowCount}")->getFont()->setBold(true);
                $sheet->getStyle("E{$rowSum}:E{$rowCount}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle('A1:F' . $rowCount)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            },
        ];
    }
}