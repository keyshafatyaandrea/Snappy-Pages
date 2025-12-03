<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all(); // kalau mau termasuk soft deleted bisa pakai withTrashed()
        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->description = $request->description;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $category->image = $path;
        }

        $category->save();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $category->name = $request->name;
        $category->description = $request->description;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $category->image = $path;
        }

        $category->save();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(Category $category)
    {
        $category->delete(); // soft delete
        return back()->with('success', 'Kategori berhasil dihapus!');
    }

    // --- ADMIN (Trash Kategori) ---
public function trash()
{
    $categories = Category::onlyTrashed()->get();
    return view('admin.categories.trash', compact('categories'));
}

// --- ADMIN (Restore Kategori) ---
public function restore($id)
{
    $category = Category::onlyTrashed()->findOrFail($id);
    $category->restore();

    return redirect()->route('admin.categories.trash')->with('success', 'Kategori berhasil dikembalikan!');
}

// --- ADMIN (Force Delete Kategori) ---
public function forceDelete($id)
{
    $category = Category::onlyTrashed()->findOrFail($id);
    $category->forceDelete();

    return redirect()->route('admin.categories.trash')->with('success', 'Kategori dihapus permanen!');
}
}