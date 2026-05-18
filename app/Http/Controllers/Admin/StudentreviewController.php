<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\studentreview;
use App\Models\Batch;
use App\Models\Course;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentreviewController extends Controller
{
    /**
     * Get batches dynamically by course ID (for AJAX).
     */
    public function getBatchesByCourse($courseId)
    {
        $batches = Batch::where('course_id', $courseId)->get(['id', 'name']);
        return response()->json($batches);
    }

    /**
     * Display a listing of the student reviews.
     */
    public function index()
    {
        $studentreviews = Studentreview::latest()->paginate(10);
        $batches = Batch::all();
        $courses = Course::all();

        return view('content.admin.studentreviews.index', compact('studentreviews', 'batches', 'courses'));
    }

    /**
     * Store a newly created review in storage.
     */
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'title'     => 'required|string|max:255',
    //         'name'      => 'required|string|max:255',
    //         'batch_id'  => 'required|integer',
    //         'course'    => 'required|string|max:255', // course name
    //         'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    //     ]);

    //     $review = new Studentreview();
    //     $review->title = $validated['title'];
    //     $review->name = $validated['name'];
    //     $review->batch_id = $validated['batch_id'];
    //     $review->course = $validated['course'];

    //     // ✅ Image upload
    //     if ($request->hasFile('image')) {
    //         $review->image = $request->file('image')->store('student_reviews', 'public');
    //     }

    //     $review->save();

    //     return redirect()->route('studentreviews.index')->with('success', 'Review created successfully!');
    // }

     public function createPublic()
    {
        $studentreviews = Studentreview::latest()->paginate(10);
       
        $page = Company::latest()->first();
        $courses = Course::all();

        return view('content.user.review_create', compact('studentreviews',  'courses','page'));
    }
   public function store(Request $request)
{
    $validated = $request->validate([
        'title'     => 'required|string|max:255',
        'name'      => 'required|string|max:255',
        'batch_id'  => 'nullable|exists:batches,id',
        'course'    => 'required|string|max:255', // course name
        'image'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    $review = new Studentreview();
    $review->title    = $validated['title'];
    $review->name     = $validated['name'];
 
    $review->course   = $validated['course'];

    // ✅ Public user হলে default pending
    // $review->status = auth()->check() && auth()->user()->is_admin
    //                     ? 'approved'
    //                     : 'pending';

    // Image upload
    if ($request->hasFile('image')) {
        $review->image = $request->file('image')
                                ->store('student_reviews', 'public');
    }

    $review->save();

    return redirect()->back()->with(
        'success',
        'Thank you! Your review has been submitted successfully.'
    );
}

    /**
     * Show the form for editing the specified review.
     */
    public function edit($id)
    {
        $studentreview = Studentreview::findOrFail($id);
        $courses = Course::all();
        $batches = Batch::all(); // You can filter dynamically in JS

        return view('content.admin.studentreviews.edit', compact('studentreview', 'courses', 'batches'));
    }

    /**
     * Update the specified review in storage.
     */
    public function update(Request $request, $id)
    {
        $studentreview = Studentreview::findOrFail($id);

        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'name'      => 'required|string|max:255',
            'batch_id'  => 'required|integer',
            'course'    => 'required|string|max:255', // course name
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $studentreview->title = $validated['title'];
        $studentreview->name = $validated['name'];
        $studentreview->batch_id = $validated['batch_id'];
        $studentreview->course = $validated['course'];

        // ✅ Image update (delete old one if new uploaded)
        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($studentreview->image && Storage::disk('public')->exists($studentreview->image)) {
                Storage::disk('public')->delete($studentreview->image);
            }

            // store new one
            $studentreview->image = $request->file('image')->store('student_reviews', 'public');
        }

        $studentreview->save();

        return redirect()->route('studentreviews.index')->with('success', 'Review updated successfully!');
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy(Studentreview $studentreview)
    {
        if ($studentreview->image && Storage::disk('public')->exists($studentreview->image)) {
            Storage::disk('public')->delete($studentreview->image);
        }

        $studentreview->delete();

        return redirect()->route('studentreviews.index')->with('success', 'Review deleted successfully!');
    }
}
