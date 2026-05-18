<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_exam_discount', // ✅ এই লাইনটা যোগ করো
    ];
}
