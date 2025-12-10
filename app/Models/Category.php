<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';
    protected $primaryKey = 'id_category';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_category',
        'name_category',
        'desc_category',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id_category)) {
                $last = static::orderBy('id_category', 'desc')->first();

                if (!$last) {
                    $model->id_category = 'CAT0001';
                } else {
                    $number = (int) substr($last->id_category, 3); // setelah "CAT"
                    $model->id_category = 'CAT' . str_pad($number + 1, 4, '0', STR_PAD_LEFT);
                }
            }
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'id_category', 'id_category');
    }

    public function getRouteKeyName()
    {
        return 'id_category';
    }
}
