<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ExportController extends Controller
{
    /** Download the menu as a simple HTML-rendered PDF via browser print */
    public function menuPdf()
    {
        $items = MenuItem::with('category')
            ->where('is_available', true)
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->get()
            ->groupBy(fn ($i) => $i->category?->name ?? 'Other');

        $html = view('exports.menu-pdf', compact('items'))->render();

        return Response::make($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'inline; filename="fulala-menu.html"');
    }

    /** Export menu as CSV */
    public function menuCsv()
    {
        $items = MenuItem::with('category')->orderBy('category_id')->orderBy('sort_order')->get();

        $csv = fopen('php://temp', 'r+');
        fputcsv($csv, ['Category', 'Name', 'Name (CZ)', 'Price (CZK)', 'Available', 'Allergens', 'GF', 'Code']);

        foreach ($items as $item) {
            fputcsv($csv, [
                $item->category?->name ?? '',
                $item->name,
                $item->name_local ?? '',
                $item->price,
                $item->is_available ? 'Yes' : 'No',
                $item->allergen_codes ? implode(', ', $item->allergen_codes) : '',
                $item->is_gluten_free ? 'Yes' : 'No',
                $item->item_code ?? '',
            ]);
        }

        rewind($csv);
        $content = stream_get_contents($csv);
        fclose($csv);

        return Response::make($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="fulala-menu.csv"');
    }

    /** Export orders as CSV */
    public function ordersCsv(Request $request)
    {
        $orders = Order::with(['items', 'table'])
            ->when($request->from, fn ($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->to, fn ($q) => $q->whereDate('created_at', '<=', $request->to))
            ->orderBy('created_at', 'desc')
            ->get();

        $csv = fopen('php://temp', 'r+');
        fputcsv($csv, ['Order #', 'Status', 'Customer', 'Phone', 'Table', 'Items', 'Total (CZK)', 'Created']);

        foreach ($orders as $order) {
            fputcsv($csv, [
                $order->order_number,
                $order->status,
                $order->customer_name ?? '',
                $order->customer_phone ?? '',
                $order->table?->name ?? '',
                $order->items->sum('quantity'),
                $order->total,
                $order->created_at->format('Y-m-d H:i'),
            ]);
        }

        rewind($csv);
        $content = stream_get_contents($csv);
        fclose($csv);

        return Response::make($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="fulala-orders.csv"');
    }
}
