<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
        protected $fillable = ['title', 'price', 'description', 'image', 'type'];

        public function comments()
        {
                return $this->hasMany(Comment::class);
        }

          public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'id');
    }
}
