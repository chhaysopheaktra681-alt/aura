<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Display store system configuration settings directly from database.
     */
    public function index(): View
    {
        $settings = [
            'store_name' => Setting::get('store_name', 'AURA Haute Parfumerie Paris'),
            'support_email' => Setting::get('support_email', 'concierge@aura-parfum.com'),
            'phone' => Setting::get('phone', '+33 1 42 68 00 00'),
            'flagship_address' => Setting::get('flagship_address', '18 Place Vendôme, 75001 Paris, France'),
            'base_currency' => Setting::get('base_currency', 'USD ($)'),
            'free_shipping_threshold' => Setting::get('free_shipping_threshold', 150.00),
            'complimentary_samples_count' => Setting::get('complimentary_samples_count', 2),
            'default_tax_rate' => Setting::get('default_tax_rate', 0.00),
            'maintenance_mode' => Setting::get('maintenance_mode', false),
            'enable_reviews' => Setting::get('enable_reviews', true),
        ];

        return view('admin.system.setting', compact('settings'));
    }

    /**
     * Update settings in database.
     */
    public function update(Request $request): RedirectResponse
    {
        $inputs = $request->except(['_token', '_method']);

        foreach ($inputs as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Atelier settings saved in database.');
    }
}
