<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // LIST PRODUK + SEARCH
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Product::with(['category', 'user'])
            ->visibleFor($user)
            ->where('is_active', true);

        if ($search = $request->q) {
            $query->where(function ($q) use ($search) {
                $q->where('name_product', 'like', "%{$search}%")
                  ->orWhere('id_product', 'like', "%{$search}%");
            });
        }

        $products = $query
            ->orderBy('name_product')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products', 'search'));
    }

    // FORM TAMBAH
    public function create()
    {
        $categories = Category::orderBy('name_category')->get();
        return view('products.create', compact('categories'));
    }

    // SIMPAN PRODUK
    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name_product'   => 'required|string|max:150',
            'id_category'    => 'nullable|exists:categories,id_category',
            'purchase_price' => 'nullable|integer|min:0',
            'selling_price'  => 'nullable|integer|min:0',
            'stock_product'  => 'required|integer|min:0',
            'unit_product'   => 'required|string|max:50',
            'photo_product'  => 'nullable|image|max:2048',
            'desc_product'   => 'nullable|string',
            'is_active'      => 'nullable|boolean',
        ]);

        // generate ID produk
        $last = Product::orderBy('id_product', 'desc')->first();
        if (!$last) {
            $newId = 'PRD0001';
        } else {
            $num = (int) substr($last->id_product, 3);
            $newId = 'PRD' . str_pad($num + 1, 4, '0', STR_PAD_LEFT);
        }

        // handle foto
        $photoPath = null;
        if ($request->hasFile('photo_product')) {
            $photoPath = $request->file('photo_product')->store('products', 'public');
        }

        Product::create([
            'id_product'    => $newId,
            'id_user'       => $user->id_user,
            'id_category'   => $request->id_category,
            'name_product'  => $request->name_product,
            'purchase_price'=> $request->purchase_price,
            'selling_price' => $request->selling_price,
            'stock_product' => $request->stock_product,
            'unit_product'  => $request->unit_product,
            'photo_product' => $photoPath,
            'desc_product'  => $request->desc_product,
            'is_active'     => $request->boolean('is_active', true),
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit(Product $product)
    {
        $user = auth()->user();

        // user biasa hanya boleh edit miliknya
        if ($user->role_user !== 'superadmin' && $product->id_user !== $user->id_user) {
            abort(403, 'Anda tidak berhak mengedit produk ini.');
        }

        $categories = Category::orderBy('name_category')->get();

        return view('products.edit', compact('product', 'categories', 'user'));
    }

    // UPDATE
    public function update(Request $request, Product $product)
    {
        $user = auth()->user();

        if ($user->role_user !== 'superadmin' && $product->id_user !== $user->id_user) {
            abort(403, 'Anda tidak berhak mengedit produk ini.');
        }

        $request->validate([
            'name_product'   => 'required|string|max:150',
            'id_category'    => 'nullable|exists:categories,id_category',
            'purchase_price' => 'nullable|integer|min:0',
            'selling_price'  => 'nullable|integer|min:0',
            'stock_product'  => 'required|integer|min:0',
            'unit_product'   => 'required|string|max:50',
            'photo_product'  => 'nullable|image|max:2048',
            'desc_product'   => 'nullable|string',
            'is_active'      => 'nullable|boolean',
        ]);

        // foto baru?
        if ($request->hasFile('photo_product')) {
            // hapus foto lama jika ada
            if ($product->photo_product && Storage::disk('public')->exists($product->photo_product)) {
                Storage::disk('public')->delete($product->photo_product);
            }
            $product->photo_product = $request->file('photo_product')->store('products', 'public');
        }

        $product->id_category   = $request->id_category;
        $product->name_product  = $request->name_product;
        $product->purchase_price= $request->purchase_price;
        $product->selling_price = $request->selling_price;
        $product->stock_product = $request->stock_product;
        $product->unit_product  = $request->unit_product;
        $product->desc_product  = $request->desc_product;
        $product->is_active     = $request->boolean('is_active', true);

        $product->save();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // HAPUS
    public function destroy(Product $product)
    {
        $user = auth()->user();

        if ($user->role_user !== 'superadmin' && $product->id_user !== $user->id_user) {
            abort(403, 'Anda tidak berhak mengubah produk ini.');
        }

        // ❌ Jangan hapus file & row
        // ✅ Cuma nonaktifkan
        $product->is_active = false;
        $product->save();

        return redirect()->route('products.index')
            ->with('success', 'Produk dinonaktifkan (tidak dihapus permanen).');
    }

}