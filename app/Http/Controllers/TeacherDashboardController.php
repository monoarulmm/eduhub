<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use App\Models\Exam;
use App\Models\GuestExam;
use App\Models\Attendance;
use App\Models\ExamResult;
use App\Models\Studentadmit;
use App\Models\Course;
use App\Models\Member;
use App\Models\Batch;

class TeacherDashboardController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        // 🔒 শুধুমাত্র teacher role access
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        // Teacher model
        $teacher = $user->teacherProfile;

        if (!$teacher) {
            return redirect('/login')->with('error', 'Teacher profile not found.');
        }

        // ✅ Assigned batches via pivot table with course & students eager load
        $batches = $teacher->batches()->with('course', 'students')->get();
        $batchIds = $batches->pluck('id')->toArray();

        // ✅ Students in these batches
        $students = Studentadmit::whereIn('batch_id', $batchIds)->get();


        // ✅ Fetch exams for these batches (batch_ids is JSON array)

        // ✅ Count of total batches teacher has access
        $totalBatchAccess = $batches->count();

        return view('content.user.teacher.dashboard', compact(
            'teacher',
            'batches',

            'students',

            'totalBatchAccess'
        ));
    }


    public function notice()
    {

        $user = Auth::user();

        // 🔒 শুধু teacher role allowed
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $teacher = $user->teacherProfile;
        $batches = Batch::all();
        return view('content.user.teacher.notice', compact('batches', 'teacher'));
    }




    public function showStudents(Batch $batch)
    {
        // Eikhane batch-er student-der load kora hochche
        $user = Auth::user();

        // 🔒 শুধু teacher role allowed
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $teacher = $user->teacherProfile;
        $students = $batch->students;

        return view('content.user.teacher.student', compact('batch', 'students', 'teacher'));
    }


    public function studentExams($id)
    {
        // Student k find kora
        // ১. Student ke khuje ber kora
        $student = Studentadmit::findOrFail($id);
        // Eikhane batch-er student-der load kora hochche
        $user = Auth::user();

        // 🔒 শুধু teacher role allowed
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }
        $teacher = $user->teacherProfile;

        // 'status' condition-ti bad deya hoyeche
        $exams = Exam::where('online', 0)
            ->where(function ($query) use ($student) {
                $query->where('batch_ids', 'LIKE', '%"' . $student->batch_id . '"%') // JSON format: ["13"]
                    ->orWhere('batch_ids', 'LIKE', '%' . $student->batch_id . '%'); // Plain string: 13,14
            })
            ->get();

        // Debug 2: Query result ki ashlo dekhun
        // dd($exams);
        // Controller মেথডে এভাবে ডেটা পাঠাতে হবে
        $mainEnrollment = GuestExam::where('admit_code', $student->stu_id)->first();
        return view('content.user.teacher.stu_exam_list', compact('student', 'exams', 'teacher', 'mainEnrollment'));
    }

    // ১. এনরোলমেন্ট মেথড
    public function teacherEnrollStudent(Request $request)
    {
        $student = Studentadmit::findOrFail($request->student_id);
        $exam = Exam::findOrFail($request->exam_id);
        $fee = (float)($exam->fee ?? 0);

        // stu_id ব্যবহার করে চেক করা যাতে ডুপ্লিকেট না হয়
        $enrollment = GuestExam::where('admit_code', $student->stu_id)->first();

        if ($enrollment) {
            $currentExamIds = $enrollment->exam_ids ?? [];

            if (in_array((string)$exam->id, $currentExamIds)) {
                return back()->with('info', 'এই স্টুডেন্ট ইতিমধ্যে এই পরীক্ষার জন্য এনরোল করেছে।');
            }

            $currentExamIds[] = (string)$exam->id;

            $enrollment->update([
                'exam_ids'  => $currentExamIds,
                'total_fee' => $enrollment->total_fee + $fee,
                'status'    => ($fee > 0) ? 'unpaid' : $enrollment->status,
            ]);
        } else {
            $enrollment = GuestExam::create([
                'name'           => $student->name,
                'phone'          => $student->phone ?? '0000',
                'dept'           => $student->dept ?? 'N/A',
                'exam_ids'       => [(string)$exam->id],
                'total_fee'      => $fee,
                'status'         => ($fee <= 0) ? 'paid' : 'unpaid',
                'admit_code'     => $student->stu_id,
                'transaction_id' => ($fee <= 0) ? 'FREE-ENROLL' : 'TEACHER-ENROLL',
            ]);
        }

        return back()->with('success', 'সফলভাবে পরীক্ষায় এনরোল করা হয়েছে।');
    }


    public function teacherDownloadAdmit($code)
    {
        // ১. ডাটা খুঁজে বের করা
        $guest = GuestExam::where('admit_code', $code)->firstOrFail();

        // ২. স্ট্যাটাস চেক (নিশ্চিত করা যে পেইড অথবা ফ্রি এক্সাম)
        // যদিও ব্লেড ফাইলে চেক করা আছে, সিকিউরিটির জন্য এখানেও রাখা ভালো
        if ($guest->status !== 'paid' && $guest->total_fee > 0) {
            return back()->with('error', 'এই স্টুডেন্টের পেমেন্ট এখনো ইনকমপ্লিট।');
        }

        // ৩. এক্সাম লিস্ট গেট করা
        $examIds = $guest->exam_ids;
        $exams = Exam::whereIn('id', $examIds)->get();

        // ৪. পিডিএফ জেনারেট করা
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('content.user.exams.pdf_admitcard', compact('guest', 'exams'))
            ->setPaper('A4', 'portrait');

        // stream() দিলে ব্রাউজারে ওপেন হবে, download() দিলে সরাসরি ডাউনলোড হবে
        return $pdf->stream('AdmitCard_' . $guest->admit_code . '.pdf');
    }

    // ২. পেমেন্ট কনফার্ম করার মেথড
    public function markAsPaid(Request $request)
    {
        $enrollment = GuestExam::findOrFail($request->enroll_id);
        $enrollment->update([
            'status' => 'paid',
            'transaction_id' => 'PAID-BY-TEACHER-' . now()->timestamp
        ]);
        return back()->with('success', 'পেমেন্ট সফলভাবে সম্পন্ন হয়েছে।');
    }

    public function profile()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $teacher = $user->teacherProfile;

        return view('content.user.teacher.profile', compact('teacher', 'user'));
    }

    // 🔹 Update Student Profile
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $teacher = $user->teacherProfile;

        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher profile not found.');
        }

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'email'       => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'facebook'    => 'nullable|url',
            // টিচারের জন্য ইমেজ ভ্যালিডেশন (পাসপোর্ট সাইজ ৩০০x৩০০ হলে ভালো দেখাবে)
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048|dimensions:width=300,height=300',
        ], [
            'image.dimensions' => 'Teacher photo must be 300x300 pixels.',
            'facebook.url'     => 'Please provide a valid Facebook profile URL.',
        ]);

        // ডেসক্রিপশন সহ প্রয়োজনীয় ডাটা নেওয়া
        $data = $request->only(['name', 'description', 'facebook']);

        // 🔹 ইমেজ আপলোড এবং আগেরটি ডিলিট
        if ($request->hasFile('image')) {
            if ($teacher->image && Storage::disk('public')->exists($teacher->image)) {
                Storage::disk('public')->delete($teacher->image);
            }

            // শিক্ষকদের ছবি 'teachers' বা 'members' ফোল্ডারে সেভ করা
            $data['image'] = $request->file('image')->store('members', 'public');
        }

        // 🔹 ইমেইল আপডেট (User + Teacher Profile)
        if ($request->filled('email') && $request->email !== $user->email) {
            $newEmail = $request->email;
            $data['email'] = $newEmail;

            // ইউজার টেবিল আপডেট
            $user->update(['email' => $newEmail]);
        }

        // টিচার প্রোফাইল আপডেট
        $teacher->update($data);

        return redirect()->back()->with('success', 'Teacher profile updated successfully!');
    }
}
