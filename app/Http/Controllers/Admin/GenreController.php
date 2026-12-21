<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GenreController extends Controller
{
    public function index(): View
    {
        $genres = Genre::query()->withCount('games')->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.genres.index', compact('genres'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:300'],
        ]);

        $slug = Str::slug($validated['name']);
        if (Genre::query()->where('slug', $slug)->exists()) {
            return back()->withErrors(['name' => 'Genre dengan nama tersebut sudah ada.'])->withInput();
        }

        Genre::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'color' => $validated['color'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', "Genre \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Genre $genre): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('genres', 'name')->ignore($genre->id)],
            'color' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:300'],
        ]);

        $genre->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'color' => $validated['color'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', "Genre \"{$genre->name}\" berhasil diperbarui.");
    }

    public function destroy(Genre $genre): RedirectResponse
    {
        $name = $genre->name;
        $genre->delete();

        return back()->with('success', "Genre \"{$name}\" berhasil dihapus.");
    }
}
