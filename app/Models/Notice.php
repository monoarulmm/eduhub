<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Notice extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type',
        'batch_id',
        'file_path',
        'file_name',
        'created_by',
    ];

    // File URL accessor
    

    // Search scope
    public function scopeSearch($query, ?string $term)
    {
        if (!$term) return $query;

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
    }

        // যদি batch_id থাকে
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }
}
