<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
      protected $fillable = ['order_id','product_id','quantity','price'];


public function product()
    {
        // ✅ এই লাইনটি একদম ঠিকভাবে লিখে রাখো
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

   // সম্পর্ক: প্রতিটি আইটেম একটি অর্ডারের অন্তর্ভুক্ত
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
