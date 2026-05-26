<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FloorPlan;
use App\Models\GalleryItem;
use App\Models\Media;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\QrCode;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\Setting;
use App\Models\User;
use App\Events\MenuUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class AdminController extends Controller
{
    // ── Auth ──
    public function showLogin() { return Inertia::render('Admin/Login'); }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // ── Dashboard ──
    public function dashboard()
    {
        $stats = $this->getStats();

        return Inertia::render('Admin/Dashboard', compact('stats'));
    }

    public function apiStats()
    {
        return response()->json($this->getStats());
    }

    private function getStats(): array
    {
        return [
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'reservations_today' => Reservation::whereDate('date', today())->count(),
            'active_tables' => RestaurantTable::where('status', 'occupied')->count(),
            'menu_items' => MenuItem::count(),
        ];
    }

    // ── Menu CRUD ──
    public function menuIndex()
    {
        $categories = Category::with('menuItems')->orderBy('sort_order')->get();
        return Inertia::render('Admin/Menu', compact('categories'));
    }

    public function menuStore(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'name_local' => 'nullable|string|max:255',
            'name_chinese' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'item_code' => 'nullable|string|max:10',
            'quantity' => 'nullable|string|max:50',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'is_sweet' => 'boolean',
            'is_gluten_free' => 'boolean',
            'sort_order' => 'integer',
            'image' => 'nullable|image|max:10240',
            'allergen_codes' => 'nullable|string',
            'dietary_tags' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $data['image_url'] = Storage::disk('public')->url(
                $request->file('image')->store('menu-items', 'public')
            );
        }
        unset($data['image']);

        if (isset($data['allergen_codes'])) {
            $data['allergen_codes'] = array_map('trim', explode(',', $data['allergen_codes']));
        }
        if (isset($data['dietary_tags'])) {
            $data['dietary_tags'] = array_map('trim', explode(',', $data['dietary_tags']));
        }

        $item = MenuItem::create($data + [
            'last_modified_at' => now(),
            'modification_count' => 1,
        ]);

        MenuUpdated::dispatch('created', $item->broadcastPayload());

        return back()->with('success', 'Item added');
    }

    public function menuUpdate(Request $request, MenuItem $menuItem)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'name_local' => 'nullable|string|max:255',
            'name_chinese' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'item_code' => 'nullable|string|max:10',
            'quantity' => 'nullable|string|max:50',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'is_sweet' => 'boolean',
            'is_gluten_free' => 'boolean',
            'sort_order' => 'integer',
            'image' => 'nullable|image|max:10240',
            'allergen_codes' => 'nullable|string',
            'dietary_tags' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            if ($menuItem->image_url) {
                $oldPath = str_replace(Storage::disk('public')->url(''), '', $menuItem->image_url);
                Storage::disk('public')->delete($oldPath);
            }
            $data['image_url'] = Storage::disk('public')->url(
                $request->file('image')->store('menu-items', 'public')
            );
        }
        unset($data['image']);

        if (isset($data['allergen_codes'])) {
            $data['allergen_codes'] = array_map('trim', explode(',', $data['allergen_codes']));
        }
        if (isset($data['dietary_tags'])) {
            $data['dietary_tags'] = array_map('trim', explode(',', $data['dietary_tags']));
        }

        $menuItem->update($data + [
            'last_modified_at' => now(),
            'modification_count' => $menuItem->modification_count + 1,
        ]);

        MenuUpdated::dispatch('updated', $menuItem->fresh()->broadcastPayload());

        return back()->with('success', 'Item updated');
    }

    public function menuDestroy(MenuItem $menuItem)
    {
        $id = $menuItem->id;
        $menuItem->delete();
        MenuUpdated::dispatch('deleted', ['i' => $id]);
        return back()->with('success', 'Item removed');
    }

    public function menuToggle(MenuItem $menuItem)
    {
        $menuItem->update(['is_available' => !$menuItem->is_available]);
        MenuUpdated::dispatch('updated', $menuItem->fresh()->broadcastPayload());
        return back();
    }

    // ── Categories ──
    public function categoryStore(Request $request)
    {
        Category::create($request->validate([
            'name' => 'required|string|max:255',
            'name_local' => 'nullable|string|max:255',
            'slug' => 'required|string|unique:categories',
            'sort_order' => 'integer',
        ]));

        return back()->with('success', 'Category added');
    }

    public function categoryUpdate(Request $request, Category $category)
    {
        $category->update($request->only(['name', 'name_local', 'name_chinese', 'slug', 'sort_order']));
        return back()->with('success', 'Category updated');
    }

    public function categoryDestroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Category removed');
    }

    // ── Orders ──
    public function ordersIndex()
    {
        $orders = Order::with(['items.menuItem', 'table'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return Inertia::render('Admin/Orders', compact('orders'));
    }

    public function orderUpdateStatus(Request $request, Order $order)
    {
        $validStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'served', 'completed', 'cancelled'];
        $status = $request->validate(['status' => 'required|in:'.implode(',', $validStatuses)])['status'];

        $order->update(['status' => $status]);
        if ($status === 'completed') {
            $order->update(['completed_at' => now()]);
        }

        return back()->with('success', 'Order updated');
    }

    // ── Reservations ──
    public function reservationsIndex()
    {
        $reservations = Reservation::with('table')
            ->orderBy('date', 'desc')
            ->orderBy('time_slot')
            ->paginate(20);

        return Inertia::render('Admin/Reservations', compact('reservations'));
    }

    public function reservationUpdate(Request $request, Reservation $reservation)
    {
        $reservation->update($request->only([
            'table_id', 'status', 'party_size', 'time_slot', 'notes', 'guest_name', 'phone',
        ]));

        if ($request->status === 'confirmed') {
            $reservation->update(['confirmed_at' => now()]);
        }

        return back()->with('success', 'Reservation updated');
    }

    // ── Tables ──
    public function tablesIndex()
    {
        $tables = RestaurantTable::with('floorPlan')->orderBy('name')->get();
        $floorPlans = FloorPlan::where('is_active', true)->get();

        return Inertia::render('Admin/Tables', compact('tables', 'floorPlans'));
    }

    public function tableStore(Request $request)
    {
        RestaurantTable::create($request->validate([
            'name' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1|max:50',
            'shape' => 'required|in:round,square,rectangle',
            'floor_plan_id' => 'nullable|exists:floor_plans,id',
        ]));

        return back()->with('success', 'Table added');
    }

    public function tableUpdate(Request $request, RestaurantTable $table)
    {
        $table->update($request->only(['name', 'capacity', 'shape', 'status', 'position', 'floor_plan_id']));
        return back()->with('success', 'Table updated');
    }

    // ── Floor Plans ──
    public function floorPlansIndex()
    {
        $floorPlans = FloorPlan::with('tables')->get();
        return Inertia::render('Admin/FloorPlans', compact('floorPlans'));
    }

    public function floorPlanStore(Request $request)
    {
        FloorPlan::create($request->validate([
            'name' => 'required|string|max:100',
            'width' => 'integer|min:400|max:4000',
            'height' => 'integer|min:400|max:4000',
        ]));

        return back()->with('success', 'Floor plan created');
    }

    // ── QR Codes ──
    public function qrCodesIndex()
    {
        $qrCodes = QrCode::with('table')->orderBy('created_at', 'desc')->get();
        $tables = RestaurantTable::where('is_active', true)->get();

        return Inertia::render('Admin/QrCodes', compact('qrCodes', 'tables'));
    }

    public function qrCodeStore(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:table_order,menu_view,reservation',
            'table_id' => 'nullable|exists:restaurant_tables,id',
        ]);

        $data['code'] = 'TBL-'.strtoupper(substr(uniqid(), -4));
        $data['url'] = url('/order/'.$data['code']);

        QrCode::create($data);

        return back()->with('success', 'QR code generated');
    }

    // ── Gallery ──
    public function galleryIndex()
    {
        $items = GalleryItem::with('media')->orderBy('sort_order')->get();
        return Inertia::render('Admin/Gallery', compact('items'));
    }

    public function galleryStore(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:10240',
            'category' => 'required|string',
            'title' => 'nullable|string|max:255',
        ]);

        $path = $request->file('image')->store('gallery', 'public');
        $media = Media::create([
            'filename' => $request->file('image')->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $request->file('image')->getMimeType(),
            'size' => $request->file('image')->getSize(),
        ]);

        GalleryItem::create([
            'media_id' => $media->id,
            'category' => $request->category,
            'title' => $request->title,
            'sort_order' => GalleryItem::max('sort_order') + 1,
        ]);

        return back()->with('success', 'Image uploaded');
    }

    public function galleryDestroy(GalleryItem $galleryItem)
    {
        Storage::disk('public')->delete($galleryItem->media->path);
        $galleryItem->media->delete();
        $galleryItem->delete();

        return back()->with('success', 'Image removed');
    }

    // ── Settings ──
    public function settingsIndex()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return Inertia::render('Admin/Settings', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        foreach ($request->except('_token', '_method') as $key => $value) {
            Setting::setVal($key, $value);
        }

        return back()->with('success', 'Settings saved');
    }

    // ── Users ──
    public function usersIndex()
    {
        $users = User::orderBy('name')->get();
        return Inertia::render('Admin/Users', compact('users'));
    }

    public function userStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:owner,manager,staff',
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return back()->with('success', 'User created');
    }

    public function userUpdate(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role' => 'required|in:owner,manager,staff',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'User updated');
    }

    public function userDestroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Cannot delete yourself');
        }

        $user->delete();

        return back()->with('success', 'User removed');
    }
}
