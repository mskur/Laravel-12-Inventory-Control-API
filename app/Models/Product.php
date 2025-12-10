<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'id_product';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_product',
        'id_user',
        'id_category',
        'name_product',
        'purchase_price',
        'selling_price',
        'stock_product',
        'unit_product',
        'photo_product',
        'desc_product',
        'is_active',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id_product)) {
                $last = static::orderBy('id_product', 'desc')->first();

                if (!$last) {
                    $model->id_product = 'PRD0001';
                } else {
                    $number = (int) substr($last->id_product, 3); // setelah "PRD"
                    $model->id_product = 'PRD' . str_pad($number + 1, 4, '0', STR_PAD_LEFT);
                }
            }
        });
    }

    // relasi
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_category', 'id_category');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class, 'id_product', 'id_product');
    }

    public function getRouteKeyName()
    {
        return 'id_product';
    }

    // scope agar superadmin bisa lihat semua, user biasa hanya miliknya
    public function scopeVisibleFor($query, $user)
    {
        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->role_user === 'superadmin') {
            return $query; // semua
        }

        return $query->where('id_user', $user->id_user);
    }
}
