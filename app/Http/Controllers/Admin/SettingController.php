<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\RawgApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(RawgApiService $rawg): View
    {
        $settings = [
            'site_name' => Setting::getValue('site_name', 'GameVault'),
            'site_tagline' => Setting::getValue('site_tagline', 'Katalog Game & Wishlist Terintegrasi RAWG API'),
            'rawg_api_key' => Setting::getValue('rawg_api_key', (string) config('services.rawg.key', '')),
            'items_per_page' => Setting::getValue('items_per_page', '12'),
        ];

        $hasApiKey = $rawg->hasApiKey();
        $dbConnection = config('database.default');
        $dbName = config("database.connections.{$dbConnection}.database");

        return view('admin.settings.index', compact('settings', 'hasApiKey', 'dbConnection', 'dbName'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'site_tagline' => ['nullable', 'string', 'max:180'],
            'rawg_api_key' => ['nullable', 'string', 'max:120'],
            'items_per_page' => ['required', 'integer', 'min:6', 'max:24'],
        ]);

        Setting::setValue('site_name', $validated['site_name']);
        Setting::setValue('site_tagline', $validated['site_tagline'] ?? '');
        Setting::setValue('rawg_api_key', trim((string) ($validated['rawg_api_key'] ?? '')));
        Setting::setValue('items_per_page', (string) $validated['items_per_page']);

        return back()->with('success', 'Pengaturan situs dan konfigurasi RAWG API berhasil disimpan.');
    }

    public function testRawg(Request $request, RawgApiService $rawg): RedirectResponse
    {
        $result = $rawg->testConnection($request->input('rawg_api_key'));

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
