<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Member;
use App\Models\Batch;
use App\Models\Order;
use App\Models\UserCourse;
use App\Models\Review;

use App\Models\Company;
use App\Models\gallery;
use App\Models\studentreview;
use App\Models\Studentadmit;

use App\Models\Category;

use App\Models\Offer;
use App\Models\Course;
use App\Models\Publication;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use App\Models\Product;


class AdminController extends Controller
{
    // Dashboard

    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $user_type = $user->utype;

        if ($user_type === 'admin') {


            // $totalstudent = count(Studentadmit::all());
            // $totalstudentsatisfied = count(Studentreview::all());
            $totalcoursebatch = count(value: Batch::all());
            // $totalstaff = count(Member::all());
            // List of students and staff (paginate for tables)
            // $students = Studentadmit::orderBy('name')->paginate(10); // 10 per page
            //  $staff = Member::orderBy('name')->paginate(10);

            //  $students = User::where('role', 'student')->orderBy('name')->paginate(10);
            //  $staff = User::whereIn('role', ['teacher', 'staff'])->orderBy('name')->paginate(10);

            // Total counts
            $totalstudent = User::where('role', 'student')->count();

            $totalstaff = User::whereIn('role', ['teacher', 'staff'])->count();


            $students = User::where('role', 'student')
                ->with('Studentadmit')
                ->paginate(10);

            $staff = User::whereIn('role', ['teacher', 'staff'])
                ->with('member') // load member relation
                ->paginate(10);




            // Not Yet Registered / Logged-in Students
            $notLoggedInStudents = Studentadmit::whereDoesntHave('user')
                ->orderBy('name')
                ->get();

            // Not Yet Registered / Logged-in Staff
            $notLoggedInStaff = Member::whereDoesntHave('user')
                ->orderBy('name')
                ->get();


            return view('content.admin.home', [
                'totalstudent' => $totalstudent,
                // 'totalstudentsatisfied' => $totalstudentsatisfied,
                'totalcoursebatch' => $totalcoursebatch,
                'notLoggedInStaff' => $notLoggedInStaff,
                'notLoggedInStudents' => $notLoggedInStudents,
                'totalcoursebatch' => $totalcoursebatch,
                'totalstaff' => $totalstaff,
                'staff' => $staff,
                'students' => $students,

            ]);
        } elseif ($user_type === 'user') {


            return redirect()->route('home.index')->with('error', 'Unauthorized access');
        } else {
            return redirect()->route('login')->with('error', 'Unauthorized access');
        }
    }
    // Reviews
    // public function reviewIndex()
    // {
    //     $reviews = Review::with(['user', 'course'])->where('status', 'pending')->get();
    //     return view('content.admin.reviews.index', compact('reviews'));
    // }
    public function reviewIndex()
    {
        // Eager load studentAdmit and their user
        $reviews = Review::with(['Studentadmit.user', 'course'])
            ->where('status', 'pending')
            ->get();

        return view('content.admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['status' => 'approved']);
        return back()->with('success', 'Review approved successfully.');
    }

    public function reject(Review $review)
    {
        $review->update(['status' => 'rejected']);
        return back()->with('success', 'Review rejected successfully.');
    }

    // Batches
    public function showBatch($batchId)
    {
        $batch = Batch::findOrFail($batchId);
        $enrolledStudents = $batch->students()->get();
        $students = User::where('role', 'student')
            ->whereDoesntHave('batches', fn($q) => $q->where('batch_id', $batchId))
            ->get();

        return view('content.admin.batches.show', compact('batch', 'students', 'enrolledStudents'));
    }

    public function enrollStudent(Request $request, $batchId)
    {
        $batch = Batch::findOrFail($batchId);

        $request->validate([
            'student_id' => 'required|exists:users,id',
        ]);

        $studentId = $request->student_id;

        // Check batch capacity
        if ($batch->students()->count() >= $batch->max_students) {
            return back()->with('error', 'এই batch-এ আর student নেওয়া যাবে না।');
        }

        // Already enrolled check
        if ($batch->students()->where('user_id', $studentId)->exists()) {
            return back()->with('info', 'এই student ইতিমধ্যেই batch-এ যুক্ত।');
        }

        // Attach to pivot table
        $batch->students()->attach($studentId, [
            'start_time' => now(),
            'end_time'   => now()->addDays(30),
        ]);

        return back()->with('success', 'Student সফলভাবে batch-এ যুক্ত হয়েছে।');
    }

    // Orders
    public function ordersIndex()
    {
        $orders = Order::with(['items.product'])->latest()->get();
        return view('content.admin.orders.index', compact('orders'));
    }


    public function onlineCoursesIndex()
    {
        $userCourses = UserCourse::with('user', 'course')->latest()->get();
        return view('content.admin.user_courses.index', compact('userCourses'));
    }
}
