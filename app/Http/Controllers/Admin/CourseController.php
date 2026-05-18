<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Category;
use App\Models\Member;
use App\Models\Batch;
use App\Models\Company;
use App\Models\Review;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // Display Add Course Form + List
    public function index()
    {
        $courses = Course::all();
        $categories = Category::all();
        $members = Member::all();
        return view('content.admin.course.index', compact('courses', 'categories', 'members'));
    }

    // Store New Course
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'member_id' => 'required|exists:members,id',
            'lesson' => 'nullable|integer',
            'class' => 'nullable|string|max:255',
            'length' => 'nullable|string|max:255',
            'practice_sheet' => 'nullable|string|max:255',
        ]);

        $data = $request->only([
            'name',
            'description',
            'category',
            'member_id',
            'lesson',
            'class',
            'length',
            'practice_sheet'
        ]);

        // Handle course image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($data);

        return redirect()->route('courses.index')->with('success', 'Course Added Successfully!');
    }

    // Show Edit Form
    public function edit(Course $course)
    {
        $categories = Category::all();
        $members = Member::all();
        return view('content.admin.course.edit', compact('course', 'categories', 'members'));
    }

    // Update Existing Course
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'member_id' => 'required|exists:members,id',
            'lesson' => 'nullable|integer',
            'class' => 'nullable|string|max:255',
            'length' => 'nullable|string|max:255',
            'practice_sheet' => 'nullable|string|max:255',
        ]);

        $data = $request->only([
            'name',
            'description',
            'category',
            'member_id',
            'lesson',
            'class',
            'length',
            'practice_sheet'
        ]);

        // Update course image
        if ($request->hasFile('image')) {
            if ($course->image && Storage::disk('public')->exists($course->image)) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Course Updated Successfully!');
    }

    // Delete Course
    public function destroy(Course $course)
    {
        // Delete course image if exists
        if ($course->image && Storage::disk('public')->exists($course->image)) {
            Storage::disk('public')->delete($course->image);
        }

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course Deleted Successfully!');
    }

    // Show Course Details to Users
    //     public function show(Course $course)
    //     {
    //         $categories = Category::withCount(relations: 'courses')->get();

    //         $courses = Course::withCount(relations: 'student')->get();


    //         $page = Company::latest()->first();
    //         $latestCourses = Course::latest()->take(10)->get();
    //         $members = Member::latest()->take(3)->get();
    //         $relatedCourses = Course::where('category', $course->category)
    //             ->where('id', '!=', $course->id)
    //             ->take(5)
    //             ->get();

    //     // Load the member (instructor) of this course
    //        $course->load('member');
    //         return view('content.user.course_details', compact(
    //             'course',
    //             'page',
    //             'categories',
    //             'latestCourses',
    //             'relatedCourses',
    //             'members',
    //             'courses'
    //         ));
    //     }
    // }

    // public function show(Course $course)
    // {
    //     $categories = Category::withCount('courses')->get();

    //     $page = Company::latest()->first();
    //     $latestCourses = Course::latest()->take(10)->get();
    //     $members = Member::latest()->take(3)->get();
    //     $relatedCourses = Course::where('category', $course->category)
    //         ->where('id', '!=', $course->id)
    //         ->take(5)
    //         ->get();

    //     // Load the member (instructor) of this course
    //     $course->load('member');

    //     // Add related batches for this course
    //     $batches = Batch::where('course_id', $course->id)
    //                     ->with('product')
    //                     ->get();


    //     $courses = Course::withCount('student')->get();
    //       $approvedReviews = $course->reviews()
    //     ->where('status', 'approved')
    //     ->with('studentAdmit.user')
    //     ->paginate(3, ['*'], 'reviewsPage');

    //     return view('content.user.course_details', compact(
    //         'course',
    //         'page',
    //         'categories',
    //         'latestCourses',
    //         'relatedCourses',
    //         'members',
    //         'courses',
    //         'batches','approvedReviews' // <-- pass batches to view
    //     ));
    // }

public function show(Course $course)
{
    // ক্যাটাগরি ও কোর্স কাউন্ট
    $categories = Category::withCount('courses')->get();

    // কোম্পানি তথ্য
    $page = Company::latest()->first();

    // সর্বশেষ কোর্স
    $latestCourses = Course::latest()->take(10)->get();

    // ইনস্ট্রাক্টর তালিকা
    $members = Member::latest()->take(3)->get();

    // রিলেটেড কোর্স (একই category কিন্তু অন্য id)
    $relatedCourses = Course::where('category', $course->category)
        ->where('id', '!=', $course->id)
        ->take(5)
        ->get();

    // কোর্স ইনস্ট্রাক্টর সম্পর্ক লোড
    $course->load('member');

    // ব্যাচ ইনফো
    $batches = Batch::where('course_id', $course->id)
        ->with('product')
        ->get();

    // অনুমোদিত রিভিউ (student_id সম্পর্ক অনুযায়ী)
 $approvedReviews = $course->reviews()
    ->where('status', 'approved')
    ->with('student') // student relation eager load
    ->paginate(3);

    return view('content.user.course_details', compact(
        'course',
        'page',
        'categories',
        'latestCourses',
        'relatedCourses',
        'members',
        'batches',
        'approvedReviews'
    ));
}



    // public function show(Course $course)
    // {
    //     $categories = Category::withCount('courses')->get();
    //     $page = Company::latest()->first();
    //     $latestCourses = Course::latest()->take(10)->get();
    //     $members = Member::latest()->take(3)->get();
    //     $relatedCourses = Course::where('category', $course->category)
    //         ->where('id', '!=', $course->id)
    //         ->take(5)
    //         ->get();

    //     // Eager-load member (instructor) and reviews with student
    //     $course = Course::with([
    //         'reviews.studentAdmit.user', // Load student and their user info
    //         'member'
    //     ])->findOrFail($course->id);



    //     $batches = Batch::where('course_id', $course->id)
    //         ->with('product')
    //         ->get();

    //     $courses = Course::withCount('student')->get();

    //     return view('content.user.course_details', compact(
    //         'course',
    //         'page',
    //         'categories',
    //         'latestCourses',
    //         'relatedCourses',
    //         'members',
    //         'courses',
    //         'batches'
    //     ));
    // }


//     public function show(Course $course)
// {
//     $course = Course::with([
//         'member',
//         'reviews.studentAdmit.user', // eager load student and user
//     ])->findOrFail($course->id);

//     // Paginate approved reviews (3 per page)
//     $approvedReviews = $course->reviews()
//         ->where('status', 'approved')
//         ->with('studentAdmit.user')
//         ->paginate(3, ['*'], 'reviewsPage');

//     $categories = Category::withCount('courses')->get();
//     $latestCourses = Course::latest()->take(10)->get();
//     $relatedCourses = Course::where('category', $course->category)
//                             ->where('id', '!=', $course->id)
//                             ->take(5)->get();
//     $batches = Batch::where('course_id', $course->id)->with('product')->get();
//                 $page = Company::latest()->first();
//     return view('content.user.course_details', compact(
//         'course', 'categories', 'latestCourses', 'relatedCourses', 'batches', 'approvedReviews' ,'page'
//     ));
// }

}
