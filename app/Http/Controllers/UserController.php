<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\gallery;
use App\Models\studentreview;
use App\Models\Studentadmit;
use App\Models\Member;
use App\Models\DemoClass;
use App\Models\Category;
use App\Models\Course;
use App\Models\Batch;
use App\Models\Exam;
use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\Offer;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Notice;
use App\Models\GuestExam;
use App\Models\UserCourse;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class UserController extends Controller
{





    public function index()
    {
        $page = Company::latest()->first();
        $galleries = Gallery::all();
        $studentreviews = Studentreview::latest()->paginate(18);
        $members = Member::paginate(6);
        $categories = Category::all();
        // কোর্সের সাথে ক্যাটাগরি রিলেশন থাকলে eager load করে নিন (পারফরম্যান্সের জন্য)
        // $courses = Course::all();

        // Controller এর ভেতরে
        $courses = Course::all();

        // যদি আপনি চান ক্যাটাগরিগুলো আলাদাভাবে ড্রপডাউনে পাঠাতে (ব্লেডে pluck না করে)
        $uniqueCategories = $courses->whereNotNull('category')->pluck('category')->unique();
        // ✅ Filter করে manual pagination
        $allBatches = Batch::withCount('students')->get()
            ->filter(fn($batch) => $batch->students_count < $batch->max_students)
            ->values();


        $perPage = 3;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pagedBatches = $allBatches->forPage($currentPage, $perPage);

        // ✅ Proper paginator বানানো
        $batches = new LengthAwarePaginator(
            $pagedBatches,
            $allBatches->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $products = Product::paginate(3);

        $totalstudent = StudentAdmit::count();
        $totalstudentsatisfied = StudentReview::count();
        $totalcoursebatch = Batch::count();
        $totalstaff = Member::count();

        $onlineexams = Exam::where('online', 1)
            ->whereNull('batch_ids')

            ->take(3)
            ->get();

        $offers = Offer::latest()->take(2)->get();
        $activeOffer = null;
        $offerEnd = null;

        foreach ($offers as $offer) {
            $endDate = Carbon::parse($offer->created_at)->addDays((int)($offer->duration_days ?? 0));
            if (now()->lt($endDate)) {
                $activeOffer = $offer;
                $offerEnd = $endDate->toIso8601String();
                break;
            }
        }

        $demovideo = DemoClass::latest()->paginate(3);

        $notices = Notice::whereNull('batch_id') // যদি স্ট্যাটাস কলাম থাকে
            ->latest()
            ->take(1)
            ->get();
        $course_with_teachers = Course::with('teachers')->get();


        return view('content.user.home', compact(
            'page',
            'courses',
            'course_with_teachers',
            'galleries',
            'studentreviews',
            'members',
            'categories',
            'uniqueCategories',
            'courses',
            'batches',
            'products',
            'offers',
            'activeOffer',
            'offerEnd',
            'totalstudent',
            'totalstudentsatisfied',
            'totalcoursebatch',
            'totalstaff',
            'demovideo',
            'onlineexams',
            'notices'
        ));
    }


    public function show($id)
    {
        $notice = Notice::findOrFail($id);

        // ভেরিয়েবলের নাম recentNotices দিন
        $recentNotices = Notice::where('id', '!=', $id)
            ->latest()
            ->take(5)
            ->get();

        $page = Company::latest()->first();

        // compact এর ভেতরেও recentNotices লিখুন
        return view('content.user.notices.show', compact('notice', 'recentNotices', 'page'));
    }

    // About page
    public function about()
    {
        $categories = Category::all();

        $page = Company::latest()->first();
        return view('content.user.pages.about', compact('page', 'categories'));
    }
    // About page
    public function reviews()
    {
        $course_with_reviews = Course::with('studentreviews')->get();
        $page = Company::latest()->first();
        return view('content.user.pages.reviews', compact('page', 'course_with_reviews'));
    }
    public function gallery()
    {

        $page = Company::latest()->first();
        $courses = Course::with('galleries')->get();

        return view('content.user.pages.gallery', compact('courses', 'page'));
    }
    // About page
    public function contact()
    {

        $page = Company::latest()->first();

        return view('content.user.contact', compact('page'));
    }

    // Cart page

    public function admission()
    {
        // ১. Company data load
        $page = Company::latest()->first();

        // ২. User identity check (Auth check optimized)
        $userEmail = Auth::check() ? Auth::user()->email : session('email');

        if (!$userEmail) {
            return redirect()->route('login')->with('error', 'ভর্তি ফর্ম পূরণ করতে প্রথমে লগইন করুন।');
        }

        // ৩. Enrolled Courses query optimized with eager loading
        // Batch-er sathe Course model-o load kora hoyeche jate view-te query kom hoy
        $enrolledCourses = \App\Models\UserCourse::with(['batch.course'])
            ->whereRaw('LOWER(TRIM(email)) = ?', [strtolower(trim($userEmail))])
            ->latest()
            ->get();

        // ৪. Check if empty
        if ($enrolledCourses->isEmpty()) {
            return redirect()->route('home')->with('error', 'আপনার কোনো এনরোল করা কোর্স পাওয়া যায়নি।');
        }

        // ৫. Auto-fill data (Safety null coalesce)
        $firstRecord = $enrolledCourses->first();
        $autoFill = [
            'name'     => $firstRecord->name ?? '',
            'email'    => $firstRecord->email ?? '',
            'phone'    => $firstRecord->phone ?? '',
            'course'   => $firstRecord->batch->course->name ?? $firstRecord->course ?? '',
            'batch_id' => $firstRecord->batch_id ?? '',
        ];

        // ৬. Static data load
        $galleries = \App\Models\gallery::all();
        $members = \App\Models\Member::all();

        // ৭. JSON Data loading (Try-catch/Check optimized)
        $locationPath = storage_path('app/bd-location.json');
        $locations = ['divisions' => []]; // Default value

        if (file_exists($locationPath)) {
            $jsonContent = file_get_contents($locationPath);
            $locations = json_decode($jsonContent, true) ?? ['divisions' => []];
        }

        // ৮. Return view with compact
        return view('content.user.pages.admission', compact(
            'enrolledCourses',
            'userEmail',
            'galleries',
            'members',
            'locations',
            'autoFill',
            'page'
        ));
    }


    public function course_with_stu(Course $course)
    {
        $students = $course->students()->latest()->get();
        $page = Company::latest()->first();
        return view('content.user.pages.course_students', compact('course', 'students', 'page'));
    }



    public function batch_with_stu(Batch $batch)
    {


        $students = $batch->students()->latest()->get();
        $page = Company::latest()->first();

        return view('content.user.pages.batch_students', compact('batch', 'students', 'page'));
    }



    public function search(Request $request)
    {
        $q = $request->q;

        $courses = \App\Models\Course::where('name', 'like', "%$q%")->get()->map(function ($c) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'url' => route('courses.show', $c->id)
            ];
        });

        $products = \App\Models\Product::where('title', 'like', "%$q%")->get()->map(function ($p) {
            return [
                'id' => $p->id,
                'title' => $p->title,
                'price' => $p->price,
                'image' => $p->image,
                'url' => route('products.show', $p->id)
            ];
        });

        $batches = \App\Models\Batch::where('name', 'like', "%$q%")->get()->map(function ($b) {
            return [
                'id' => $b->id,
                'name' => $b->name,
                'url' => route('batch.students', $b->id)
            ];
        });

        return response()->json([
            'courses' => $courses,
            'products' => $products,
            'batches' => $batches,
        ]);
    }





    // gest_exam 

    public function guestexam()
    {

        $exams = Exam::where('online', 1)
            ->where('fee', 0)
            ->whereNull('batch_ids') // ✅ শুধুমাত্র public exam (যেগুলোর batch_ids null)

            ->take(3)
            ->get();


        $page = Company::latest()->first();
        return view('content.user.exams.index', compact('exams', 'page'));
    }



    public function contactadmission()
    {

        $page = company::first();
        $course = Course::all();



        return view('content.user.pages.admissioncontact', compact('page', 'course'));
    }

    public function teacher()
    {

        $page = company::first();
        $course_with_teachers = Course::with('teachers')->get();
        $members = Member::paginate(6);



        return view('content.user.pages.teacherspage', compact('page', 'course_with_teachers', 'members'));
    }


    public function showAdmitSearchForm()
    {

        $page = Company::latest()->first();
        return view('content.user.exams.admit_search', compact('page'));
    }


    public function publicNotices()
    {
        // শুধু সেই notice গুলো আনবে যেগুলোর batch_id = 0

        $notices = Notice::whereNull('batch_id')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // প্রতি পেজে ১০টা notice দেখাবে


        // view এ পাঠানো

        $page = Company::latest()->first();

        return view('content.user.allnotice', compact('notices', 'page'));
    }


    public function attemptSearchPage()
    {

        $page = Company::latest()->first();
        return view('content.user.exams.attempt_search', compact('page'));
    }

    public function attemptSearchResult(Request $request)
    {
        $request->validate([
            'attempt_code' => 'required|string',
        ]);

        $attempt = \App\Models\ExamAttempt::where('attempt_code', $request->attempt_code)->first();

        if (!$attempt) {
            return back()->with('error', '❌ Invalid attempt code. Please check and try again.');
        }

        $exam = $attempt->exam;
        $page = Company::latest()->first();

        return view('content.user.exams.attempt_search', compact('attempt', 'exam', 'page'));
    }
}
