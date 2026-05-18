<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Course;
 use Illuminate\Support\Facades\Auth; 
use App\Models\User;

class ReviewController extends Controller
{
     public function store(Request $request, $courseId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        Review::create([
            'student_id' => Auth::id(),
            'course_id' => $courseId,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'status' => 'pending', // default pending

        ]);

        return redirect()->back()->with('success', 'Review submitted successfully!');
    }
}
