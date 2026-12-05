<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportRequest;
use App\Models\{PurchaseOrder, Sale};
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(ReportRequest $request)
    {
        return view('reports.sales', $this->build($request));
    }

    public function pdf(ReportRequest $request)
    {
        $data = $this->build($request);

        // Nama file dibentuk dari tanggal tervalidasi (Y-m-d) -> aman dari header injection
        return Pdf::loadView('reports.sales-pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download("laporan-penjualan_{$data['from']}_{$data['to']}.pdf");
    }

    private function build(ReportRequest $request): array
    {
        $from = $request->validated('from') ?? now()->startOfMonth()->toDateString();
        $to   = $request->validated('to')   ?? now()->toDateString();

        $sales = Sale::with('customer')
            ->where('status', 'selesai')                    // yang dibatalkan tidak dihitung
            ->whereBetween('sale_date', [$from, $to])
            ->orderBy('sale_date')->get();

        $orders = PurchaseOrder::with('customer')
            ->whereIn('status', ['disetujui', 'selesai'])
            ->whereBetween('order_date', [$from, $to])
            ->orderBy('order_date')->get();

        return [
            'from' => $from, 'to' => $to,
            'sales' => $sales, 'orders' => $orders,
            'totalSales'  => (float) $sales->sum('total'),
            'totalOrders' => (float) $orders->sum('total'),
            'grandTotal'  => (float) $sales->sum('total') + (float) $orders->sum('total'),
            'printedAt'   => Carbon::now()->format('d/m/Y H:i'),
            'printedBy'   => auth()->user()->name,
        ];
    }
}