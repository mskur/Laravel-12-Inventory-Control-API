<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_user',
        'name_user',
        'email_user',
        'password_user',
        'role_user',
    ];

    protected $hidden = [
        'password_user',
        'remember_token',
    ];

    public function getAuthIdentifierName()
    {
        return 'id_user';
    }

    // 👉 Beritahu Laravel bahwa kolom password adalah password_user
    public function getAuthPassword()
    {
        return $this->password_user;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id_user)) {
                $last = static::orderBy('id_user', 'desc')->first();

                if (!$last) {
                    $model->id_user = 'USER0001';
                } else {
                    $number = (int) substr($last->id_user, 4); // setelah "USER"
                    $model->id_user = 'USER' . str_pad($number + 1, 4, '0', STR_PAD_LEFT);
                }
            }

            // default role kalau belum diisi
            if (empty($model->role_user)) {
                $model->role_user = 'user';
            }
        });
    }

    // relasi
    public function products()
    {
        return $this->hasMany(Product::class, 'id_user', 'id_user');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class, 'id_user', 'id_user');
    }

    public function getRouteKeyName()
    {
        return 'id_user';
    }

}
