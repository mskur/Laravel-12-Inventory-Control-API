<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockMovement extends Model
{
    use HasFactory;

    protected $table = 'stock_movements';
    protected $primaryKey = 'id_stock_movement';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_stock_movement',
        'id_product',
        'id_user',
        'type_movement',
        'qty_movement',
        'ref_movement',
        'date_movement',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id_stock_movement)) {
                $last = static::orderBy('id_stock_movement', 'desc')->first();

                if (!$last) {
                    $model->id_stock_movement = 'STM0001';
                } else {
                    $number = (int) substr($last->id_stock_movement, 3); // setelah "STM"
                    $model->id_stock_movement = 'STM' . str_pad($number + 1, 4, '0', STR_PAD_LEFT);
                }
            }
        });
    }

    // relasi
    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product', 'id_product');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function getRouteKeyName()
    {
        return 'id_stock_movement';
    }

    // scope agar superadmin bisa lihat semua, user biasa hanya miliknya
    public function scopeVisibleFor($query, $user)
    {
        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->role_user === 'superadmin') {
            return $query;
        }

        return $query->where('id_user', $user->id_user);
    }
}
