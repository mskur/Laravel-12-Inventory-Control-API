<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    // LIST PERGERAKAN + FILTER
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = StockMovement::with(['product', 'user'])
            ->visibleFor($user);

        if ($type = $request->type) {
            $query->where('type_movement', $type);
        }

        if ($search = $request->q) {
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name_product', 'like', "%{$search}%")
                  ->orWhere('id_product', 'like', "%{$search}%");
            });
        }

        $movements = $query
            ->orderBy('date_movement', 'desc')
            ->orderBy('id_stock_movement', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('stock_movements.index', compact('movements'));
    }

    // FORM TAMBAH
    public function create(Request $request)
    {
        $user = auth()->user();

        $productQuery = Product::orderBy('name_product');

        if ($user->role_user !== 'superadmin') {
            $productQuery->where('id_user', $user->id_user);
        }

        $products = $productQuery->get();

        // kalau form dibuka dari tombol di halaman produk: ?product=PRD0001
        $selectedProductId = $request->product;

        return view('stock_movements.create', compact('products', 'selectedProductId'));
    }

    // SIMPAN PERGERAKAN
    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'id_product'    => 'required|exists:products,id_product',
            'type_movement' => 'required|in:in,out',
            'qty_movement'  => 'required|integer|min:1',
            'ref_movement'  => 'nullable|string|max:150',
            'date_movement' => 'nullable|date',
        ]);

        $product = Product::findOrFail($request->id_product);

        // user biasa hanya boleh mengubah produk miliknya
        if ($user->role_user !== 'superadmin' && $product->id_user !== $user->id_user) {
            abort(403, 'Anda tidak berhak mengubah stok produk ini.');
        }

        // generate ID movement
        $last = StockMovement::orderBy('id_stock_movement', 'desc')->first();
        if (!$last) {
            $newId = 'STM0001';
        } else {
            $num = (int) substr($last->id_stock_movement, 3);
            $newId = 'STM' . str_pad($num + 1, 4, '0', STR_PAD_LEFT);
        }

        $date = $request->date_movement ?: now()->toDateString();

        // terapkan efek stok baru
        if ($request->type_movement === 'in') {
            $product->stock_product += $request->qty_movement;
        } else {
            if ($product->stock_product < $request->qty_movement) {
                return back()
                    ->withInput()
                    ->withErrors(['qty_movement' => 'Stok tidak mencukupi untuk pengeluaran ini.']);
            }
            $product->stock_product -= $request->qty_movement;
        }
        $product->save();

        StockMovement::create([
            'id_stock_movement' => $newId,
            'id_product'        => $product->id_product,
            'id_user'           => $user->id_user,
            'type_movement'     => $request->type_movement,
            'qty_movement'      => $request->qty_movement,
            'ref_movement'      => $request->ref_movement,
            'date_movement'     => $date,
        ]);

        return redirect()->route('stock-movements.index')
            ->with('success', 'Pergerakan stok berhasil dicatat.');
    }

    // FORM EDIT (tidak boleh ganti produk)
    public function edit(StockMovement $movement)
    {
        $user = auth()->user();

        if ($user->role_user !== 'superadmin' && $movement->id_user !== $user->id_user) {
            abort(403, 'Anda tidak berhak mengedit data ini.');
        }

        return view('stock_movements.edit', compact('movement'));
    }

    // UPDATE PERGERAKAN (revisi stok)
    public function update(Request $request, StockMovement $movement)
    {
        $user = auth()->user();

        if ($user->role_user !== 'superadmin' && $movement->id_user !== $user->id_user) {
            abort(403, 'Anda tidak berhak mengedit data ini.');
        }

        $request->validate([
            'type_movement' => 'required|in:in,out',
            'qty_movement'  => 'required|integer|min:1',
            'ref_movement'  => 'nullable|string|max:150',
            'date_movement' => 'nullable|date',
        ]);

        $product = $movement->product;
        if (!$product) {
            return back()->withErrors(['id_product' => 'Produk tidak ditemukan.']);
        }

        // 1. batal efek stok lama
        if ($movement->type_movement === 'in') {
            $product->stock_product -= $movement->qty_movement;
        } else {
            $product->stock_product += $movement->qty_movement;
        }
        if ($product->stock_product < 0) {
            $product->stock_product = 0;
        }

        // 2. terapkan efek stok baru
        if ($request->type_movement === 'in') {
            $product->stock_product += $request->qty_movement;
        } else {
            if ($product->stock_product < $request->qty_movement) {
                return back()
                    ->withInput()
                    ->withErrors(['qty_movement' => 'Stok tidak mencukupi setelah perubahan ini.']);
            }
            $product->stock_product -= $request->qty_movement;
        }
        $product->save();

        // 3. update movement
        $movement->type_movement = $request->type_movement;
        $movement->qty_movement  = $request->qty_movement;
        $movement->ref_movement  = $request->ref_movement;
        $movement->date_movement = $request->date_movement ?: $movement->date_movement;
        $movement->save();

        return redirect()->route('stock-movements.index')
            ->with('success', 'Pergerakan stok berhasil diperbarui.');
    }

    // HAPUS PERGERAKAN -> kembalikan stok
    public function destroy(StockMovement $movement)
    {
        $user = auth()->user();

        if ($user->role_user !== 'superadmin' && $movement->id_user !== $user->id_user) {
            abort(403, 'Anda tidak berhak menghapus data ini.');
        }

        $product = $movement->product;

        if ($product) {
            if ($movement->type_movement === 'in') {
                $product->stock_product -= $movement->qty_movement;
                if ($product->stock_product < 0) {
                    $product->stock_product = 0;
                }
            } else {
                $product->stock_product += $movement->qty_movement;
            }
            $product->save();
        }

        $movement->delete();

        return redirect()->route('stock-movements.index')
            ->with('success', 'Pergerakan stok berhasil dihapus dan stok dikembalikan.');
    }
}
