<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id'    => $request->user()->id,
                    'name'  => $request->user()->name,
                    'email' => $request->user()->email,
                    'role'  => $request->user()->role,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error'   => fn () => $request->session()->get('error'),
            ],
            'convex' => [
                'enabled' => config('convex.enabled', false),
            ],
            'theme' => $this->themeVars(),
        ];
    }

    private function themeVars(): array
    {
        $s = \App\Models\Setting::all()->pluck('value', 'key');
        return [
            'primary'   => $s['brand_primary'] ?? '#EF4136',
            'primaryDark' => $s['brand_primary_dark'] ?? '#C62828',
            'bg'        => $s['brand_bg'] ?? '#FFF8F0',
            'text'      => $s['brand_text'] ?? '#5C3D2E',
            'textMuted' => '#A8A29E',
            'radius'    => $s['border_radius'] ?? '8px',
            'fontDisplay' => $s['font_display'] ?? 'Chewy, cursive',
            'fontBody'   => $s['font_body'] ?? 'Outfit, sans-serif',
        ];
    }
}
