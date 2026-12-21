<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Platform;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlatformController extends Controller
{
    public function index(): View
    {
        $platforms = Platform::query()->withCount('games')->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.platforms.index', compact('platforms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'manufacturer' => ['nullable', 'string', 'max:100'],
        ]);

        $slug = Str::slug($validated['name']);
        if (Platform::query()->where('slug', $slug)->exists()) {
            return back()->withErrors(['name' => 'Platform dengan nama tersebut sudah ada.'])->withInput();
        }

        Platform::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'manufacturer' => $validated['manufacturer'] ?? null,
        ]);

        return back()->with('success', "Platform \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Platform $platform): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('platforms', 'name')->ignore($platform->id)],
            'manufacturer' => ['nullable', 'string', 'max:100'],
        ]);

        $platform->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'manufacturer' => $validated['manufacturer'] ?? null,
        ]);

        return back()->with('success', "Platform \"{$platform->name}\" berhasil diperbarui.");
    }

    public function destroy(Platform $platform): RedirectResponse
    {
        $name = $platform->name;
        $platform->delete();

        return back()->with('success', "Platform \"{$name}\" berhasil dihapus.");
    }
}
