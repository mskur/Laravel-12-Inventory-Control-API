<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductApiController extends Controller
{
    /**
     * GET /api/products
     * List produk aktif + paginate
     * - superadmin : semua
     * - user biasa : miliknya sendiri
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Product::with('category')
            ->where('is_active', true);

        // 🔒 ROLE FILTER
        if ($user->role_user !== 'superadmin') {
            $query->where('id_user', $user->id_user);
        }

        // 🔍 SEARCH
        if ($search = $request->q) {
            $query->where(function ($q) use ($search) {
                $q->where('name_product', 'like', "%{$search}%")
                  ->orWhere('id_product', 'like', "%{$search}%");
            });
        }

        $products = $query
            ->orderBy('name_product')
            ->paginate(10);

        return new ProductResource(true, 'List Data Produk', $products);
    }

public function search(Request $request)
{
    $user = $request->user();
    $q    = trim($request->q);

    if (strlen($q) < 2) {
        return response()->json([
            'success' => true,
            'data' => [],
        ]);
    }

    $query = Product::where('is_active', true);

    // 🔒 ROLE FILTER
    if ($user->role_user !== 'superadmin') {
        $query->where(function ($x) use ($user) {
            $x->where('id_user', $user->id_user)
              ->orWhereNull('id_user'); // optional
        });
    }

    $products = $query
        ->where(function ($x) use ($q) {
            $x->where('name_product', 'like', "%{$q}%")
              ->orWhere('id_product', 'like', "%{$q}%");
        })
        ->orderBy('name_product')
        ->limit(5)
        ->get([
            'id_product',
            'name_product',
            'stock_product',
            'unit_product',
        ]);

    return response()->json([
        'success' => true,
        'data' => $products,
    ]);
}


    /**
     * POST /api/products
     * Tambah produk baru (+ upload foto)
     * - id_user otomatis dari token
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name_product'   => 'required',
            'id_category'    => 'nullable|exists:categories,id_category',
            'purchase_price' => 'nullable|integer|min:0',
            'selling_price'  => 'nullable|integer|min:0',
            'stock_product'  => 'required|integer|min:0',
            'unit_product'   => 'required',
            'photo_product'  => 'nullable|image|max:2048',
            'desc_product'   => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 🔢 GENERATE ID PRODUK
        $last = Product::orderBy('id_product', 'desc')->first();
        if (! $last) {
            $newId = 'PRD0001';
        } else {
            $num   = (int) substr($last->id_product, 3);
            $newId = 'PRD' . str_pad($num + 1, 4, '0', STR_PAD_LEFT);
        }

        // 🖼️ UPLOAD FOTO
        $photoPath = null;
        if ($request->hasFile('photo_product')) {
            $photoPath = $request->file('photo_product')->store('products', 'public');
        }

        $product = Product::create([
            'id_product'     => $newId,
            'id_user'        => $user->id_user, // 🔥 PENTING
            'id_category'    => $request->id_category,
            'name_product'   => $request->name_product,
            'purchase_price' => $request->purchase_price,
            'selling_price'  => $request->selling_price,
            'stock_product'  => $request->stock_product,
            'unit_product'   => $request->unit_product,
            'photo_product'  => $photoPath,
            'desc_product'   => $request->desc_product,
            'is_active'      => true,
        ]);

        return new ProductResource(true, 'Produk berhasil ditambahkan', $product);
    }

    /**
     * GET /api/products/{id}
     * Detail produk
     * - user biasa TIDAK boleh lihat produk orang lain
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $product = Product::with('category')->find($id);

        if (! $product) {
            return new ProductResource(false, 'Produk tidak ditemukan', null);
        }

        // 🔒 CEK KEPEMILIKAN
        if ($user->role_user !== 'superadmin' &&
            $product->id_user !== $user->id_user) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak',
            ], 403);
        }

        return new ProductResource(true, 'Detail produk', $product);
    }

    /**
     * PUT /api/products/{id}
     * Update produk
     * - user biasa hanya boleh update miliknya sendiri
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();

        $product = Product::find($id);

        if (! $product) {
            return new ProductResource(false, 'Produk tidak ditemukan', null);
        }

        // 🔒 CEK KEPEMILIKAN
        if ($user->role_user !== 'superadmin' &&
            $product->id_user !== $user->id_user) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name_product'   => 'required',
            'id_category'    => 'nullable|exists:categories,id_category',
            'purchase_price' => 'nullable|integer|min:0',
            'selling_price'  => 'nullable|integer|min:0',
            'stock_product'  => 'required|integer|min:0',
            'unit_product'   => 'required',
            'photo_product'  => 'nullable|image|max:2048',
            'desc_product'   => 'nullable',
            'is_active'      => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 🖼️ FOTO BARU
        if ($request->hasFile('photo_product')) {
            if ($product->photo_product &&
                Storage::disk('public')->exists($product->photo_product)) {
                Storage::disk('public')->delete($product->photo_product);
            }

            $product->photo_product =
                $request->file('photo_product')->store('products', 'public');
        }

        $product->update([
            'id_category'    => $request->id_category,
            'name_product'   => $request->name_product,
            'purchase_price' => $request->purchase_price,
            'selling_price'  => $request->selling_price,
            'stock_product'  => $request->stock_product,
            'unit_product'   => $request->unit_product,
            'desc_product'   => $request->desc_product,
            'is_active'      => $request->has('is_active')
                                ? (bool) $request->is_active
                                : $product->is_active,
        ]);

        return new ProductResource(true, 'Produk berhasil diubah', $product);
    }

    /**
     * DELETE /api/products/{id}
     * Nonaktifkan produk
     * - user biasa hanya boleh hapus miliknya sendiri
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        $product = Product::find($id);

        if (! $product) {
            return new ProductResource(false, 'Produk tidak ditemukan', null);
        }

        // 🔒 CEK KEPEMILIKAN
        if ($user->role_user !== 'superadmin' &&
            $product->id_user !== $user->id_user) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak',
            ], 403);
        }

        $product->is_active = false;
        $product->save();

        return new ProductResource(true, 'Produk berhasil dinonaktifkan', $product);
    }
}
