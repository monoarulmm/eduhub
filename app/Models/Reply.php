<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reply extends Model
{
    use HasFactory;
    // app/Models/Reply.php
protected $fillable = ['name', 'email', 'comment_id', 'reply_text'];

// relation for easy access
public function comment()
{
    return $this->belongsTo(Comment::class);
}
}
