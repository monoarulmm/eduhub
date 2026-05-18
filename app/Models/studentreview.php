<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class studentreview extends Model
{
      protected $fillable = [
        'title', 'name', 'image'
    ];

    public function batch()
{
    return $this->belongsTo(\App\Models\Batch::class);
}

}
