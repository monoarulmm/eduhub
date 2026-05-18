<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'email', 'total', 'status', 'type',
    'shipping_name', 'shipping_phone', 'shipping_address', 'shipping_status','transection_id','payment_number'
];

   public function items()
{
    return $this->hasMany(OrderItem::class, 'order_id', 'id');
}


    public function product()
{
    return $this->belongsTo(Product::class, 'product_id');

}




    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
    // User relationship
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Product relationship
   
}
