<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
       protected $fillable = [
        'description', 
        'title', 
     

        'duration_days',
         'image', 
         'batch_id', 

       ];


       // In Offer.php model
protected $casts = [
    'duration_days' => 'integer',
];
    // 🟢 এইটা যোগ করো
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }
}
