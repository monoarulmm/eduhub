<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Studentadmit;
use App\Models\Batch;
use App\Models\Course;
use App\Models\StudentId;
use App\Models\UserCourse;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentadmitController extends Controller
{
    public function index(Request $request)
    {
        $courseIds = Studentadmit::select('course_id')->distinct()->pluck('course_id');
        $courses = Course::whereIn('id', $courseIds)->get();

        $students = Studentadmit::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $students->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('stu_id', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('course_id')) {
            $students->where('course_id', $request->course_id);
        }

        $students = $students->latest()->paginate(10)->withQueryString();

        return view('content.admin.studentadmits.index', [
            'students' => $students,
            'coursess' => Course::all(),
            'courses'  => $courses
        ]);
    }

    public function getBatchesByCourse($courseId)
    {
        $batches = Batch::where('course_id', $courseId)->get(['id', 'name']);
        return response()->json($batches);
    }

    public function create()
    {
        $courses = Course::all();
        $batches = Batch::all();
        $locations = json_decode(file_get_contents(storage_path('app/bd-location.json')), true);

        return view('content.admin.studentadmits.create', compact('courses', 'batches', 'locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'f_name'    => 'required|string|max:255',
            'm_name'    => 'required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'gender'    => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:255',
            'batch_id'  => 'nullable|integer|exists:batches,id',
            'course_id' => 'nullable|integer|exists:courses,id',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'image2'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        // Auto-generate Student ID
        $lastStudent = Studentadmit::latest()->first();
        $nextId = $lastStudent ? $lastStudent->id + 100 : 100;
        $data['stu_id'] = "HEASTU{$nextId}";

        // User panel auto-fill logic
        if (!$request->is('admin/*')) {
            $userEmail = $request->email ?? session('email');
            $userCourse = UserCourse::whereRaw('LOWER(TRIM(email)) = ?', [strtolower(trim($userEmail))])->latest()->first();
            if ($userCourse) {
                $data['course_id'] = $userCourse->course_id;
                $data['batch_id']  = $userCourse->batch_id;
                $data['name']      = $userCourse->name ?? $data['name'];
                $data['email']     = $userCourse->email ?? $data['email'];
                $data['phone']     = $userCourse->phone ?? $data['phone'];
            }
            if (empty($data['email'])) {
                return redirect()->back()->with('error', 'Email is required.');
            }
        }

        // Handle Passport Photo
        if ($request->hasFile('image')) {
            $img = getimagesize($request->file('image'));
            if ($img[0] != 300 || $img[1] != 300) {
                return redirect()->back()->withErrors(['image' => 'Passport Size must be 300x300 pixels.'])->withInput();
            }
            $data['image'] = $request->file('image')->store('students', 'public');
        }

        // Handle Signature
        if ($request->hasFile('image2')) {
            $img2 = getimagesize($request->file('image2'));
            if ($img2[0] != 300 || $img2[1] != 80) {
                return redirect()->back()->withErrors(['image2' => 'Signature must be 300x80 pixels.'])->withInput();
            }
            $data['image2'] = $request->file('image2')->store('students', 'public');
        }

        if (Studentadmit::where('email', $data['email'])->exists()) {
            return redirect()->back()->with('error', 'এই ইমেইল দিয়ে ইতিমধ্যে ভর্তি সম্পন্ন হয়েছে!');
        }

        $student = Studentadmit::create($data);

        if ($student->stu_id) {
            StudentId::create(['student_id' => $student->stu_id]);
        }

        session(['student_id' => $student->id]);

        return redirect()->back()->with('success', 'Student admitted successfully! Send the Mobile Number OR gmail Student ID and Ontime Password');
    }

    public function edit(Studentadmit $studentadmit)
    {
        $courses = Course::all();
        $batches = Batch::where('course_id', $studentadmit->course_id)->get();
        $locations = json_decode(file_get_contents(storage_path('app/bd-location.json')), true);

        return view('content.admin.studentadmits.edit', compact('studentadmit', 'courses', 'batches', 'locations'));
    }

    public function update(Request $request, Studentadmit $studentadmit)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'nullable|email|max:255',
            'phone'     => 'nullable|string|max:20',
            'gender'    => 'nullable|string|max:20',
            'batch_id'  => 'nullable|integer|exists:batches,id',
            'course_id' => 'nullable|integer|exists:courses,id',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'image2'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // শুধু সাধারণ ইনপুটগুলো আগে নিন
        $data = $request->except(['image', 'image2']);

        // ১. হ্যান্ডেল পাসপোর্ট ফটো (image)
        if ($request->hasFile('image')) {
            // সাইজ চেক
            $img = getimagesize($request->file('image'));
            if ($img[0] != 300 || $img[1] != 300) {
                return redirect()->back()->withErrors(['image' => 'Passport Size must be 300x300 pixels.'])->withInput();
            }

            // আগের ইমেজ ডিলিট করা (যদি থাকে)
            if ($studentadmit->image && Storage::disk('public')->exists($studentadmit->image)) {
                Storage::disk('public')->delete($studentadmit->image);
            }

            // নতুন ইমেজ সেভ করা
            $data['image'] = $request->file('image')->store('students', 'public');
        }

        // ২. হ্যান্ডেল সিগনেচার (image2)
        if ($request->hasFile('image2')) {
            // সাইজ চেক
            $img2 = getimagesize($request->file('image2'));
            if ($img2[0] != 300 || $img2[1] != 80) {
                return redirect()->back()->withErrors(['image2' => 'Signature must be 300x80 pixels.'])->withInput();
            }

            // আগের সিগনেচার ডিলিট করা (যদি থাকে)
            if ($studentadmit->image2 && Storage::disk('public')->exists($studentadmit->image2)) {
                Storage::disk('public')->delete($studentadmit->image2);
            }

            // নতুন সিগনেচার সেভ করা
            $data['image2'] = $request->file('image2')->store('students', 'public');
        }

        // ডাটাবেস আপডেট
        $studentadmit->update($data);

        return redirect()->route('studentadmits.index')->with('success', 'Student updated successfully!');
    }
    public function destroy(Studentadmit $studentadmit)
    {
        // Delete Image 1 from Storage
        if ($studentadmit->image && Storage::disk('public')->exists($studentadmit->image)) {
            Storage::disk('public')->delete($studentadmit->image);
        }

        // Delete Image 2 from Storage
        if ($studentadmit->image2 && Storage::disk('public')->exists($studentadmit->image2)) {
            Storage::disk('public')->delete($studentadmit->image2);
        }

        StudentId::where('student_id', $studentadmit->stu_id)->delete();
        $studentadmit->delete();

        return redirect()->back()->with('success', 'Student deleted and credentials revoked.');
    }

    public function show($id)
    {
        $batch = Batch::findOrFail($id);
        $students = Studentadmit::where('batch_id', $batch->id)->get(); // Fixed logic: search by ID
        return view('content.user.pages.batch_students', compact('batch', 'students'));
    }

    public function course_show($id)
    {
        $course = Course::findOrFail($id);
        $students = Studentadmit::where('course_id', $course->id)->get(); // Fixed logic: search by ID
        return view('content.user.pages.course_students', compact('course', 'students'));
    }

    public function exportPdf(Request $request)
    {
        $query = Studentadmit::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('stu_id', 'like', '%' . $request->search . '%')
                    ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->course_id) {
            $query->where('course_id', $request->course_id);
        }

        $students = $query->get();
        $pdf = Pdf::loadView('pdf.students', compact('students'))->setPaper('a4', 'portrait');

        return $request->action === 'download'
            ? $pdf->download('students.pdf')
            : $pdf->stream('students.pdf');
    }

    public function exportSinglePdf(Request $request, $id)
    {
        $student = Studentadmit::findOrFail($id);
        $pdf = Pdf::loadView('pdf.student_single', compact('student'));

        return $request->get('action') === 'print'
            ? $pdf->stream('student_' . $student->stu_id . '.pdf')
            : $pdf->download('student_' . $student->stu_id . '.pdf');
    }
}
