<?php

namespace App\Http\Controllers;

use App\Events\OrderUpdated;
use App\Models\Category;
use App\Models\DisplayLayout;
use App\Models\MenuItem;
use App\Models\Order;
use App\Events\MenuUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LiveMenuController extends Controller
{
    // ── Main menu display (web + mobile) ──
    public function show()
    {
        $categories = Category::with(['menuItems' => fn ($q) => $q->where('is_available', true)->orderBy('sort_order')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $layout = DisplayLayout::where('page_type', 'display')->where('is_active', true)->first();

        return view('live-menu.display', compact('categories', 'layout'));
    }

    // ── TV portrait displays ──
    public function tvDumplings()
    {
        $items = MenuItem::whereHas('category', fn ($q) => $q->where('slug', 'like', '%dumpling%'))
            ->where('is_available', true)
            ->orderBy('sort_order')
            ->get();

        return view('live-menu.tv-dumplings', compact('items'));
    }

    public function tvNoodles()
    {
        $items = MenuItem::whereHas('category', fn ($q) => $q->where('slug', 'like', '%noodle%'))
            ->where('is_available', true)
            ->orderBy('sort_order')
            ->get();

        return view('live-menu.tv-noodles', compact('items'));
    }

    public function tvInfo()
    {
        $featured = MenuItem::where('is_featured', true)->where('is_available', true)->get();
        return view('live-menu.tv-info', compact('featured'));
    }

    // ── Customer ordering ──
    public function order(Request $request)
    {
        $sessionId = $request->cookie('fulala_session', Str::uuid()->toString());
        $categories = Category::with(['menuItems' => fn ($q) => $q->where('is_available', true)->orderBy('sort_order')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $cart = Order::where('session_id', $sessionId)->where('status', 'active')->first();
        $layout = DisplayLayout::where('page_type', 'order')->where('is_active', true)->first();

        return response(view('live-menu.order', compact('categories', 'cart', 'layout')))
            ->cookie('fulala_session', $sessionId, 1440);
    }

    public function addToCart(Request $request)
    {
        $sessionId = $request->cookie('fulala_session', Str::uuid()->toString());
        $item = MenuItem::findOrFail($request->menu_item_id);

        $cart = Order::firstOrCreate(
            ['session_id' => $sessionId, 'status' => 'active'],
            ['order_number' => 'ORD-'.strtoupper(substr(uniqid(), -6)), 'subtotal' => 0, 'tax' => 0, 'total' => 0]
        );

        $cart->items()->create([
            'menu_item_id' => $item->id,
            'name' => $item->name,
            'quantity' => $request->quantity ?? 1,
            'unit_price' => $item->price,
            'selected_modifiers' => $request->modifiers,
            'notes' => $request->notes,
        ]);

        $this->recalculateCart($cart);

        return response()->json(['ok' => true, 'count' => $cart->items->sum('quantity')])
            ->cookie('fulala_session', $sessionId, 1440);
    }

    public function submitOrder(Request $request)
    {
        $sessionId = $request->cookie('fulala_session');
        $cart = Order::where('session_id', $sessionId)->where('status', 'active')->firstOrFail();

        $cart->update([
            'status' => 'pending',
            'table_id' => $request->table_id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'notes' => $request->notes,
        ]);

        OrderUpdated::dispatch([
            'i' => $cart->id,
            'n' => $cart->order_number,
            's' => 'pending',
            't' => $cart->table_id,
        ]);

        return redirect()->route('live-menu.order')->with('success', 'Order placed!');
    }

    // ── API: Full menu JSON for polling fallback ──
    public function apiMenu()
    {
        $categories = Category::with(['menuItems' => fn ($q) => $q->orderBy('sort_order')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($c) => [
                'i' => $c->id,
                'n' => $c->name,
                'l' => $c->name_local,
                'items' => $c->menuItems->map(fn ($m) => $m->broadcastPayload()),
            ]);

        return response()->json(['categories' => $categories]);
    }

    // ── Internal ──
    private function recalculateCart(Order $cart): void
    {
        $subtotal = $cart->items->sum(fn ($i) => $i->unit_price * $i->quantity);
        $cart->update([
            'subtotal' => $subtotal,
            'total' => $subtotal,
        ]);
    }
}
