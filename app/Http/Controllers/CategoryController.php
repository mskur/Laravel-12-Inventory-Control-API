<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // LIST
    public function index()
    {
        $categories = Category::orderBy('name_category')->get();
        return view('categories.index', compact('categories'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('categories.create');
    }

    // SIMPAN
    public function store(Request $request)
    {
        $request->validate([
            'name_category' => 'required|string|max:100',
            'desc_category' => 'nullable|string',
        ]);

        // generate ID otomatis CAT0001
        $last = Category::orderBy('id_category', 'desc')->first();

        if (!$last) {
            $newId = 'CAT0001';
        } else {
            $num = (int) substr($last->id_category, 3);
            $newId = 'CAT' . str_pad($num + 1, 4, '0', STR_PAD_LEFT);
        }

        Category::create([
            'id_category'   => $newId,
            'name_category' => $request->name_category,
            'desc_category' => $request->desc_category,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // UPDATE
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name_category' => 'required|string|max:100',
            'desc_category' => 'nullable|string',
        ]);

        $category->update([
            'name_category' => $request->name_category,
            'desc_category' => $request->desc_category,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // DELETE
    public function destroy(Category $category)
    {
        // Karena products.id_category nullable + nullOnDelete → aman
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
