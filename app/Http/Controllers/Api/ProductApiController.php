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
     */
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->where('is_active', true);

        if ($search = $request->q) {
            $query->where(function ($q) use ($search) {
                $q->where('name_product', 'like', "%{$search}%")
                  ->orWhere('id_product', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('name_product')->paginate(10);

        return new ProductResource(true, 'List Data Produk', $products);
    }

    /**
     * POST /api/products
     * Tambah produk baru (+ upload foto)
     */
    public function store(Request $request)
    {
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
            // sama seperti contoh, balikin error 422
            return response()->json($validator->errors(), 422);
        }

        // kalau di Model Product kamu SUDAH ada boot() yang generate id_product,
        // bagian ini boleh dihapus dan cukup Product::create([...]) tanpa id_product.
        $last = Product::orderBy('id_product', 'desc')->first();
        if (!$last) {
            $newId = 'PRD0001';
        } else {
            $num   = (int) substr($last->id_product, 3);
            $newId = 'PRD' . str_pad($num + 1, 4, '0', STR_PAD_LEFT);
        }

        $photoPath = null;
        if ($request->hasFile('photo_product')) {
            // Simpan ke storage/app/public/products
            $photoPath = $request->file('photo_product')->store('products', 'public');
        }

        $product = Product::create([
            'id_product'    => $newId,
            'id_user'       => null, // nanti bisa diisi kalau mau dihubungkan ke user
            'id_category'   => $request->id_category,
            'name_product'  => $request->name_product,
            'purchase_price'=> $request->purchase_price,
            'selling_price' => $request->selling_price,
            'stock_product' => $request->stock_product,
            'unit_product'  => $request->unit_product,
            'photo_product' => $photoPath,
            'desc_product'  => $request->desc_product,
            'is_active'     => true,
        ]);

        return new ProductResource(true, 'Produk berhasil ditambahkan', $product);
    }

    /**
     * GET /api/products/{id}
     * Detail produk (PRD0001 dst)
     */
    public function show($id)
    {
        $product = Product::with('category')->find($id);

        if (! $product) {
            return new ProductResource(false, 'Produk tidak ditemukan', null);
        }

        return new ProductResource(true, 'Detail produk', $product);
    }

    /**
     * PUT /api/products/{id}
     * Update produk (+ bisa ganti foto)
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (! $product) {
            return new ProductResource(false, 'Produk tidak ditemukan', null);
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

        // handle foto baru
        if ($request->hasFile('photo_product')) {
            if ($product->photo_product && Storage::disk('public')->exists($product->photo_product)) {
                Storage::disk('public')->delete($product->photo_product);
            }

            $product->photo_product = $request->file('photo_product')->store('products', 'public');
        }

        $product->id_category    = $request->id_category;
        $product->name_product   = $request->name_product;
        $product->purchase_price = $request->purchase_price;
        $product->selling_price  = $request->selling_price;
        $product->stock_product  = $request->stock_product;
        $product->unit_product   = $request->unit_product;
        $product->desc_product   = $request->desc_product;

        // Kalau is_active dikirim, update. Kalau tidak, biarkan nilai lama
        if ($request->has('is_active')) {
            $product->is_active = (bool) $request->is_active;
        }

        $product->save();

        return new ProductResource(true, 'Produk berhasil diubah', $product);
    }

    /**
     * DELETE /api/products/{id}
     * Nonaktifkan produk (bukan delete)
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (! $product) {
            return new ProductResource(false, 'Produk tidak ditemukan', null);
        }

        // ❌ jangan di-delete
        // ✅ cukup nonaktifkan
        $product->is_active = false;
        $product->save();

        return new ProductResource(true, 'Produk berhasil dinonaktifkan', $product);
    }
}
