<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class AdminMenuController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::orderBy('id', 'desc')->get();

        return Inertia::render('Admin/Menus', [
            'menuItems' => $menuItems
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/MenuCreate');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rating' => 'required|numeric|between:1,5',
            'is_available' => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu_images', 'public');
            $validated['image_url'] = '/storage/' . $imagePath;
        } else {
            $validated['image_url'] = null; // Or keep default
        }
        unset($validated['image']);

        $validated['slug'] = Str::slug($validated['name']) . '-' . time();

        MenuItem::create($validated);

        return redirect()->route('admin.menus')->with('success', 'Menu baru berhasil ditambahkan.');
    }

    public function update(Request $request, MenuItem $menu)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rating' => 'required|numeric|between:1,5',
            'is_available' => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu_images', 'public');
            $validated['image_url'] = '/storage/' . $imagePath;
        }
        unset($validated['image']);

        // Regenerate slug if name changed
        if ($menu->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . time();
        }

        $menu->update($validated);

        return redirect()->back()->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(MenuItem $menu)
    {
        $menu->delete();

        return redirect()->back()->with('success', 'Menu berhasil dihapus.');
    }
}
