<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Product;

class StockMovementApiController extends Controller
{
    /**
     * ==========================
     * DASHBOARD ONLY
     * GET /api/stock-movements
     * ==========================
     */
    public function index(Request $request)
    {
        $user  = $request->user();
        $limit = (int) $request->get('limit', 10);

        $query = StockMovement::with('product')
            ->orderBy('date_movement', 'desc')
            ->orderBy('id_stock_movement', 'desc');

        // ROLE FILTER
        if ($user->role_user !== 'superadmin') {
            $query->where('id_user', $user->id_user);
        }

        // TOTAL (SEMUA DATA)
        $total = $query->count();

        // DATA TERBATAS (DASHBOARD)
        $data = $query->limit($limit)->get()->map(function ($m) {
            return [
                'id_stock_movement' => $m->id_stock_movement,
                'id_product'        => $m->id_product,
                'product_name'      => $m->product->name_product ?? '-',
                'type_movement'     => $m->type_movement,
                'qty_movement'      => $m->qty_movement,
                'date_movement'     => $m->date_movement,
            ];
        });

        return response()->json([
            'success' => true,
            'meta' => [
                'total' => $total,
                'limit' => $limit,
            ],
            'data' => $data,
        ]);
    }

    /**
     * ==========================
     * WEB CRUD ONLY
     * GET /api/stock-movements-view
     * ==========================
     */
    public function indexView(Request $request)
    {
        $user  = $request->user();
        $q     = $request->q;
        $limit = (int) ($request->limit ?? 10);

        $query = StockMovement::with(['product', 'user'])
            ->orderBy('date_movement', 'desc')
            ->orderBy('id_stock_movement', 'desc');

        // ROLE FILTER
        if ($user->role_user !== 'superadmin') {
            $query->where('id_user', $user->id_user);
        }

        // SEARCH
        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('id_product', 'like', "%{$q}%")
                    ->orWhere('ref_movement', 'like', "%{$q}%")
                    ->orWhereHas('product', fn ($p) =>
                        $p->where('name_product', 'like', "%{$q}%")
                    )
                    ->orWhereHas('user', fn ($u) =>
                        $u->where('name_user', 'like', "%{$q}%")
                    );
            });
        }

        // PAGINATION
        $movements = $query->paginate($limit)->withQueryString();

        return response()->json([
            'success' => true,
            'data' => $movements,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'id_product'    => 'required|exists:products,id_product',
            'type_movement' => 'required|in:in,out',
            'qty_movement'  => 'required|integer|min:1',
            'ref_movement'  => 'nullable|string|max:150',
            'date_movement' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $product = Product::findOrFail($request->id_product);

        // 🔒 user biasa hanya boleh produk miliknya
        if ($user->role_user !== 'superadmin' && $product->id_user !== $user->id_user) {
            return response()->json(['message' => 'Tidak berhak'], 403);
        }

        // generate ID
        $last = StockMovement::orderBy('id_stock_movement', 'desc')->first();
        $newId = $last
            ? 'STM' . str_pad((int) substr($last->id_stock_movement, 3) + 1, 4, '0', STR_PAD_LEFT)
            : 'STM0001';

        // APPLY STOCK
        if ($request->type_movement === 'in') {
            $product->stock_product += $request->qty_movement;
        } else {
            if ($product->stock_product < $request->qty_movement) {
                return response()->json(['message' => 'Stok tidak cukup'], 422);
            }
            $product->stock_product -= $request->qty_movement;
        }
        $product->save();

        $movement = StockMovement::create([
            'id_stock_movement' => $newId,
            'id_product'        => $product->id_product,
            'id_user'           => $user->id_user,
            'type_movement'     => $request->type_movement,
            'qty_movement'      => $request->qty_movement,
            'ref_movement'      => $request->ref_movement,
            'date_movement'     => $request->date_movement ?? now()->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pergerakan stok berhasil ditambahkan',
            'data'    => $movement,
        ]);
    }

    public function show(StockMovement $stockMovement)
{
    $user = request()->user();

    // 🔒 ROLE CHECK
    if (
        $user->role_user !== 'superadmin' &&
        $stockMovement->id_user !== $user->id_user
    ) {
        return response()->json([
            'success' => false,
            'message' => 'Tidak berhak mengakses data ini',
            'data' => null,
        ], 403);
    }

    return response()->json([
        'success' => true,
        'data' => [
            'id_stock_movement' => $stockMovement->id_stock_movement,
            'id_product'        => $stockMovement->id_product,
            'product_name'      => $stockMovement->product->name_product ?? '-',
            'type_movement'     => $stockMovement->type_movement,
            'qty_movement'      => $stockMovement->qty_movement,
            'ref_movement'      => $stockMovement->ref_movement,
            'date_movement'     => $stockMovement->date_movement,
        ],
    ]);
}


    /**
     * ======================
     * UPDATE
     * PUT /api/stock-movements/{id}
     * ======================
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();
        $movement = StockMovement::with('product')->findOrFail($id);

        if ($user->role_user !== 'superadmin' && $movement->id_user !== $user->id_user) {
            return response()->json(['message' => 'Tidak berhak'], 403);
        }

        $request->validate([
            'type_movement' => 'required|in:in,out',
            'qty_movement'  => 'required|integer|min:1',
            'ref_movement'  => 'nullable|string|max:150',
            'date_movement' => 'nullable|date',
        ]);

        $product = $movement->product;

        // rollback stok lama
        if ($movement->type_movement === 'in') {
            $product->stock_product -= $movement->qty_movement;
        } else {
            $product->stock_product += $movement->qty_movement;
        }

        // apply stok baru
        if ($request->type_movement === 'in') {
            $product->stock_product += $request->qty_movement;
        } else {
            if ($product->stock_product < $request->qty_movement) {
                return response()->json(['message' => 'Stok tidak cukup'], 422);
            }
            $product->stock_product -= $request->qty_movement;
        }

        $product->save();

        $movement->update([
            'type_movement' => $request->type_movement,
            'qty_movement'  => $request->qty_movement,
            'ref_movement'  => $request->ref_movement,
            'date_movement' => $request->date_movement ?? $movement->date_movement,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pergerakan stok diperbarui',
            'data'    => $movement,
        ]);
    }

    /**
     * ======================
     * DELETE
     * DELETE /api/stock-movements/{id}
     * ======================
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $movement = StockMovement::with('product')->findOrFail($id);

        if ($user->role_user !== 'superadmin' && $movement->id_user !== $user->id_user) {
            return response()->json(['message' => 'Tidak berhak'], 403);
        }

        $product = $movement->product;

        // rollback stok
        if ($movement->type_movement === 'in') {
            $product->stock_product -= $movement->qty_movement;
        } else {
            $product->stock_product += $movement->qty_movement;
        }
        $product->save();

        $movement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pergerakan stok dihapus',
        ]);
    }
}
