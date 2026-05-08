<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'carts';
    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'cart_items'
        )
        ->withPivot('quantity');
    }

    public function itemsLatest()
    {
        return $this->hasMany(CartItem::class)
            ->orderBy('created_at', 'desc');
    }

    public function isEmpty()
    {
        return $this->items()->count() === 0;
    }
}
