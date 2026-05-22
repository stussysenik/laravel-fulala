<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GalleryItem;
use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PublicController extends Controller
{
    public function home()
    {
        $featured = GalleryItem::with('media')->where('is_featured', true)->orderBy('sort_order')->get();
        $settings = $this->publicSettings();

        return Inertia::render('Home', compact('featured', 'settings'));
    }

    public function menu()
    {
        $categories = Category::with(['menuItems' => fn ($q) => $q->where('is_available', true)->orderBy('sort_order')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $layout = Setting::getVal('menu_layout', 'standard-list');

        return Inertia::render('Menu', compact('categories', 'layout'));
    }

    public function story()
    {
        $content = Setting::getVal('story', ['sections' => []]);

        return Inertia::render('Story', compact('content'));
    }

    public function contact()
    {
        return Inertia::render('Contact');
    }

    public function gallery()
    {
        $items = GalleryItem::with('media')->orderBy('sort_order')->get()->groupBy('category');

        return Inertia::render('Gallery', compact('items'));
    }

    public function reservations()
    {
        return Inertia::render('Reservations');
    }

    public function storeReservation(Request $request)
    {
        $validated = $request->validate([
            'guest_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email',
            'party_size' => 'required|integer|min:1|max:50',
            'date' => 'required|date|after:today',
            'time_slot' => 'required|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        \App\Models\Reservation::create($validated + ['status' => 'pending']);

        return back()->with('success', __('Reservation request sent!'));
    }

    private function publicSettings(): array
    {
        return [
            'hero_title' => Setting::getVal('hero_title', 'FULALA'),
            'hero_subtitle' => Setting::getVal('hero_subtitle', 'Old School New Soul'),
            'address' => Setting::getVal('address', 'Kostečná 121/3, Prague 1'),
            'hours' => Setting::getVal('hours', 'Mon–Sun 11:00–22:00'),
            'phone' => Setting::getVal('phone', '+420 123 456 789'),
            'email' => Setting::getVal('email', 'ahoj@fulala.cz'),
        ];
    }
}
