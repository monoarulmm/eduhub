<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Exam;
use App\Models\GuestExam;
use App\Models\Notice;
use App\Models\Company;
use App\Models\Studentadmit;
use App\Models\Attendance;
use App\Models\ExamResult;

use App\Models\ExamQuestion;
use App\Models\ExamAttempt;
use App\Models\ExamAnswer;
use App\Models\Education;
use App\Models\Batch;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class StudentDashboardController extends Controller
{


    // public function index()
    // {
    //     $user = Auth::user();

    //     // ✅ শুধুমাত্র student role allowed
    //     if (!$user || $user->role !== 'student') {
    //         return redirect('/login')->with('error', 'You are not authorized to access this page.');
    //     }

    //     // ✅ user → studentProfile (StudentAdmit)
    //     $student = $user->studentProfile;

    //     if (!$student) {
    //         return redirect('/')->with('error', 'Student profile not found.');
    //     }

    //     // ✅ Batch direct query দিয়ে আনা (safe check সহ) + eager load course
    //     $myBatch = null;
    //     if (!empty($student->batch_id)) {
    //         $myBatch = \App\Models\Batch::with('course')->find($student->batch_id);
    //     }

    //     // ✅ Courses (যদি batch-এর সাথে course থাকে)
    //     $myCourses = collect();
    //     if ($myBatch && $myBatch->course) {
    //         $myCourses->push($myBatch->course);
    //     }

    //     // ✅ Exams (batch অনুযায়ী) + safety check for column existence
    //     $exams = collect();
    //     if ($myBatch && \Illuminate\Support\Facades\Schema::hasColumn('exams', 'batch_id')) {
    //         $exams = \App\Models\Exam::with(['course', 'batch'])
    //             ->where('batch_id', $myBatch->id)
    //             ->get();
    //     }

    //     // ✅ Attendances, Results, Attempts
    //     $attendances = $student->attendances()->with('batch_id')->get() ?? collect();
    //     $results     = $student->results()->with('exam.course')->get() ?? collect();
    //     $attempts    = $student->attempts()->with('exam')->get() ?? collect();

    //     // 🔍 Debug করার দরকার থাকলে (production এ মুছে ফেলো)
    //     // dd($student->batch_id, $myBatch, $exams);

    //     // ✅ সব ভ্যারিয়েবল পাঠানো view এ
    //     return view('content.user.student.dashboard', compact(
    //         'student',
    //         'myBatch',
    //         'myCourses',
    //         'exams',
    //         'attendances',
    //         'results',
    //         'attempts'
    //     ));
    // }



    public function index()
    {
        $user = Auth::user();

        // শুধুমাত্র student role allowed
        if (!$user || $user->role !== 'student') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        // student profile
        $student = $user->studentProfile;
        if (!$student) {
            return redirect('/')->with('error', 'Student profile not found.');
        }

        // batch + eager load course
        $myBatch = $student->batch ? $student->batch->load('course') : null;

        // courses (if batch has course)
        $myCourses = $myBatch && $myBatch->course ? collect([$myBatch->course]) : collect();

        // exams filter by batch_ids (multi-batch support)
        // $exams = collect();
        // if ($myBatch) {
        //     $exams = \App\Models\Exam::with('course')->get()->filter(function ($exam) use ($myBatch) {
        //         return $exam->batches->contains('id', $myBatch->id);
        //     });
        // }

        $exams = collect();
        $offlineExams = collect();

        if ($myBatch) {
            // ব্যাচের সব এক্সাম নিয়ে আসা
            $allExams = \App\Models\Exam::with('course')->get()->filter(function ($exam) use ($myBatch) {
                return $exam->batches->contains('id', $myBatch->id);
            });

            // online == 1 হলে অনলাইন, অন্যথায় অফলাইন
            $exams = $allExams->where('online', 1);
            $offlineExams = $allExams->where('online', 0);
        }


        // attendances (batch relation eager load)
        $attendances = $student->attendances()->with('batch')->get();

        // results (exam + course)
        $results = $student->results()->with('exam.course')->get();

        // attempts (exam)
        $attempts = $student->attempts()->with('exam')->get();

        // debug (optional)
        // dd($student, $myBatch, $exams, $attendances, $results, $attempts);

        return view('content.user.student.dashboard', compact(
            'student',
            'myBatch',
            'myCourses',
            'exams',
            'attendances',
            'results',
            'attempts',
            'offlineExams'
        ));
    }

    public function takeExam($examId)
    {
        $user = Auth::user();

        // 🔹 Check authorization
        if (!$user || $user->role !== 'student') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $student = $user->studentProfile;

        if (!$student) {
            return redirect()->route('home')->with('error', 'Student profile not found.');
        }

        $exam = Exam::with(['course', 'questions'])->findOrFail($examId);
        $questions = $exam->questions;

        // 🔹 Prevent multiple attempts
        $existingAttempt = ExamAttempt::where('exam_id', $examId)
            ->where('student_id', $student->id)
            ->first();

        if ($existingAttempt) {
            return redirect()->route('student.dashboard')
                ->with('info', 'You have already taken this exam.');
        }

        return view('content.user.student.exams.exam_attempt', compact('exam', 'questions', 'student'));
    }

    /**
     * Submit the student exam with multiple images
     */
    public function submitExam(Request $request, $examId)
    {
        $exam = Exam::with('questions')->findOrFail($examId);
        $student = Auth::user()->studentProfile;

        if (!$student) {
            return redirect()->route('home')->with('error', 'Student profile not found.');
        }

        // 🔹 Prevent duplicate attempt
        $existingAttempt = ExamAttempt::where('exam_id', $examId)
            ->where('student_id', $student->id)
            ->first();

        if ($existingAttempt) {
            return redirect()->back()->with('info', 'You have already submitted this exam.');
        }

        // 🔹 Create new attempt
        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'started_at' => now(),
            'finished_at' => now(),
            'attempt_code' => 'STU' . strtoupper(Str::random(6)),
            'payment_status' => 'paid', // For student exams
            'status' => 'submitted',
        ]);

        $totalMarks = 0;
        $obtainedMarks = 0;

        if ($request->has('answers')) {
            foreach ($request->answers as $question_id => $answerData) {
                $question = ExamQuestion::find($question_id);
                if (!$question) continue;

                $answerText = is_array($answerData) && isset($answerData['text'])
                    ? $answerData['text']
                    : $answerData;

                $answerImages = [];

                // ✅ Handle multiple image uploads
                if ($request->hasFile("answers.{$question_id}.images")) {
                    foreach ($request->file("answers.{$question_id}.images") as $file) {
                        $path = $file->store('written_answers', 'public');
                        $answerImages[] = $path;
                    }
                }

                $is_correct = null;
                $marks_awarded = 0;

                // MCQ evaluation
                if ($question->type === 'mcq') {
                    $is_correct = $question->correct_answer === $answerText;
                    $marks_awarded = $is_correct ? $question->marks : 0;
                }

                $totalMarks += $question->marks;
                $obtainedMarks += $marks_awarded;

                // Save answer
                ExamAnswer::create([
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'answer' => $answerText,
                    'images' => !empty($answerImages) ? json_encode($answerImages) : null,
                    'is_correct' => $is_correct,
                    'marks_awarded' => $marks_awarded,
                ]);
            }
        }

        // Update attempt marks
        $attempt->update([
            'total_marks' => $totalMarks,
            'obtained_marks' => $obtainedMarks,
        ]);

        // 🔹 Redirect back with success message
        return redirect()->back()->with('success', '✅ Your exam has been submitted successfully! Thank you for participating.');
    }


    // public function offlineEnroll(Request $request)
    // {
    //     $student = Auth::user();
    //     $exam = \App\Models\Exam::findOrFail($request->exam_id);

    //     // ১. চেক করা অলরেডি এনরোল করা আছে কি না
    //     $enrollment = \App\Models\GuestExam::where('admit_code', $student->student_id)
    //         ->whereJsonContains('exam_ids', (string)$exam->id)
    //         ->first();

    //     if ($enrollment) {
    //         return redirect()->route('guest.admit', ['code' => $enrollment->admit_code]);
    //     }

    //     // ২. ফি চেক করা
    //     $fee = (float)($exam->fee ?? 0);

    //     // ৩. GuestExam টেবিল তৈরি করা
    //     $newEnroll = \App\Models\GuestExam::create([
    //         'name'           => $student->name,
    //         'phone'          => $student->phone ?? '0000000000', // Null এড়াতে
    //         'dept'           => $student->dept ?? 'General',
    //         'exam_ids'       => [(string)$exam->id],
    //         'total_fee'      => $fee,
    //         'status'         => ($fee <= 0) ? 'paid' : 'unpaid', // ফি ০ হলে অটো পেইড
    //         'transaction_id' => ($fee <= 0) ? 'FREE-ENROLL' : null,
    //         'admit_code'     => $student->student_id,
    //     ]);

    //     // ৪. রিডাইরেক্ট লজিক
    //     if ($fee > 0) {
    //         // ফি থাকলে পেমেন্ট/ট্রানজ্যাকশন আইডি দেওয়ার পেজে পাঠাবে
    //         return redirect()->route('guest.payment', ['id' => $newEnroll->id])
    //             ->with('info', 'Please provide Transaction ID to complete enrollment.');
    //     }

    //     // ফি ০ হলে সরাসরি ডাউনলোড পেজে
    //     return redirect()->route('guest.admit', ['code' => $newEnroll->admit_code])
    //         ->with('success', 'Enrolled successfully!');
    // }

    public function offlineEnroll(Request $request)
    {
        $student = Auth::user();
        $exam = Exam::findOrFail($request->exam_id);
        $fee = (float)($exam->fee ?? 0);

        // ১. চেক করা এই স্টুডেন্টের কোনো এডমিট কার্ড অলরেডি আছে কি না
        $enrollment = GuestExam::where('admit_code', $student->student_id)->first();

        if ($enrollment) {
            // ২. চেক করা এই নির্দিষ্ট পরীক্ষাটি অলরেডি লিস্টে আছে কি না
            $currentExamIds = $enrollment->exam_ids; // মডেলে কাস্ট করা থাকলে এটি অ্যারে

            if (in_array((string)$exam->id, $currentExamIds)) {
                return back()->with('info', 'আপনি ইতিমধ্যে এই পরীক্ষার জন্য এনরোল করেছেন।');
            }

            // ৩. নতুন এক্সাম আইডি যোগ করা
            $currentExamIds[] = (string)$exam->id;

            $enrollment->update([
                'exam_ids'  => $currentExamIds,
                'total_fee' => $enrollment->total_fee + $fee,
                'status'    => ($fee > 0) ? 'unpaid' : $enrollment->status,
            ]);
        } else {
            // ৪. প্রথমবার এনরোল করলে নতুন রেকর্ড তৈরি
            $enrollment = GuestExam::create([
                'name'           => $student->name,
                'phone'          => $student->phone ?? '0000',
                'dept'           => $student->dept ?? 'N/A',
                'exam_ids'       => [(string)$exam->id],
                'total_fee'      => $fee,
                'status'         => ($fee <= 0) ? 'paid' : 'unpaid',
                'admit_code'     => $student->student_id,
                'transaction_id' => ($fee <= 0) ? 'FREE-ENROLL' : null,
            ]);
        }

        // ৫. রিডাইরেক্ট লজিক
        if ($fee > 0) {
            return redirect()->route('student.payment', ['id' => $enrollment->id])
                ->with('success', 'নতুন পরীক্ষার ফি প্রদান করুন।');
        }

        return redirect()->route('student.admit', ['code' => $enrollment->admit_code])
            ->with('success', 'পরীক্ষাটি আপনার এডমিট কার্ডে যুক্ত হয়েছে।');
    }

    // পেমেন্ট পেজ দেখানোর জন্য
    public function paymentPage($id)
    {
        $enrollment = GuestExam::findOrFail($id);
        $user = Auth::user();

        // 🔹 Check authorization
        if (!$user || $user->role !== 'student') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $student = $user->studentProfile;

        if (!$student) {
            return redirect()->route('home')->with('error', 'Student profile not found.');
        }
        return view('content.user.student.exams.payment_exam', compact('enrollment', 'student'));
    }

    // ট্রানজ্যাকশন আইডি সেভ করার জন্য
    public function submitPayment(Request $request, $id)
    {
        $request->validate([
            'transaction_id' => 'required|string|max:255',
            'payment_number' => 'required|string|max:255',
        ]);

        $enrollment = GuestExam::findOrFail($id);
        $enrollment->update([
            'transaction_id' => $request->transaction_id,
            'payment_number' => $request->payment_number,
            'status' => 'paid', // আপনি চাইলে এখানে 'pending' রাখতে পারেন যদি ম্যানুয়ালি চেক করতে চান
        ]);

        return redirect()->route('student.admit', ['code' => $enrollment->admit_code])
            ->with('success', 'পেমেন্ট সফলভাবে জমা হয়েছে!');
    }
    public function admit($code)
    {
        // ১. স্টুডেন্ট খুঁজে বের করা
        $guest = GuestExam::where('admit_code', $code)->firstOrFail();

        /** * সংশোধনী: এখানে json_decode ব্যবহার করার প্রয়োজন নেই।
         * লারাভেল কাস্টিং ব্যবহার করার কারণে $guest->exam_ids নিজেই একটি অ্যারে।
         */
        $examIds = $guest->exam_ids;

        // ২. এক্সামগুলো খুঁজে বের করা
        $exams = Exam::whereIn('id', (array)$examIds)->get();

        // ৩. কোম্পানি ইনফো
        $page = Company::first();

        return view('content.user.exams.admit_card', compact('guest', 'exams', 'page'));
    }

    // public function admitPdf($code)
    // {
    //     $guest = GuestExam::where('admit_code', $code)->firstOrFail();

    //     // $examIds = json_decode($guest->exam_ids, true) ?? [];
    //     $examIds = $guest->exam_ids;
    //     $exams = Exam::whereIn('id', $examIds)->get();

    //     $pdf = Pdf::loadView('content.user.exams.pdf_admitcard', compact('guest', 'exams'))
    //         ->setPaper('A4', 'portrait');

    //     return $pdf->download('AdmitCard_' . $guest->admit_code . '.pdf');
    // }
    public function admitPdf($code)
    {
        $guest = GuestExam::where('admit_code', $code)->firstOrFail();

        // সমাধান: যদি অলরেডি অ্যারে হয় তবে তাই থাকবে, আর স্ট্রিং হলে ডিকোড হবে
        $examIds = is_array($guest->exam_ids)
            ? $guest->exam_ids
            : json_decode($guest->exam_ids, true);

        // নিশ্চিত হওয়া যে এটি নাল নয়
        $examIds = $examIds ?? [];

        $exams = Exam::whereIn('id', $examIds)->get();

        $pdf = Pdf::loadView('content.user.exams.pdf_admitcard', compact('guest', 'exams'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('AdmitCard_' . $guest->admit_code . '.pdf');
    }
    // Student exam results
    public function results()
    {
        $user = Auth::user();

        // শুধুমাত্র student role allowed
        if (!$user || $user->role !== 'student') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        // student profile
        $student = $user->studentProfile;
        if (!$student) {
            return redirect('/')->with('error', 'Student profile not found.');
        }

        // batch + eager load course
        $myBatch = $student->batch ? $student->batch->load('course') : null;

        // courses (if batch has course)
        $myCourses = $myBatch && $myBatch->course ? collect([$myBatch->course]) : collect();





        // 🔹 student এর নিজের result
        // results (exam + course)
        $results = $student->results()->with(['exam.course'])->get();
        return view('content.user.student.results', compact('results', 'myBatch', 'myCourses',  'student'));
    }


    // Student attendance
    public function attendance()
    {
        $user = Auth::user();

        // শুধুমাত্র student role allowed
        if (!$user || $user->role !== 'student') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        // student profile
        $student = $user->studentProfile;
        if (!$student) {
            return redirect('/')->with('error', 'Student profile not found.');
        }

        // batch + eager load course
        $myBatch = $student->batch ? $student->batch->load('course') : null;

        // courses (if batch has course)
        $myCourses = $myBatch && $myBatch->course ? collect([$myBatch->course]) : collect();



        // Fetch attendance records for this student
        $attendances = $student->attendances()->with('batch')->get();



        // attempts (exam)
        $attempts = $student->attempts()->with('exam')->get();


        return view('content.user.student.attendance', compact(
            'attendances',
            'myBatch',
            'myCourses',
            'student'
        ));
    }


    public function notice()
    {
        $user = Auth::user();

        // 🔒 শুধুমাত্র student role allowed
        if (!$user || $user->role !== 'student') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        // ✅ user → studentProfile (Studentadmit)
        $student = $user->studentProfile;
        $batchId = $student->batch_id;

        $notices = Notice::where('batch_id', $batchId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('content.user.student.notice', compact('notices', 'student'));
    }
    public function myclass()
    {
        $user = Auth::user();

        // 🔒 শুধুমাত্র student role allowed
        if (!$user || $user->role !== 'student') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        // ✅ user → studentProfile (Studentadmit)
        $student = $user->studentProfile;
        $batchId = $student->batch_id;

        $educations = Education::where('batch_id', $batchId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('content.user.student.class', compact('educations', 'student'));
    }


    public function showNotice(Notice $notice)
    {
        $user = Auth::user();

        // 🔒 শুধুমাত্র student role allowed
        if (!$user || $user->role !== 'student') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }
        $student = $user->studentProfile;
        // এখানে notice object আনা হচ্ছে, যার মধ্যে pdf_path থাকতে পারে
        return view('content.user.student.notice_show', compact('notice', 'student'));
    }




    // 🔹 Show Student Profile
    public function profile()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'student') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $student = $user->studentProfile;

        return view('content.user.student.profile', compact('student', 'user'));
    }

    // 🔹 Update Student Profile
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $student = $user->studentProfile;

        if (!$student) {
            return redirect()->back()->with('error', 'Student profile not found.');
        }

        // ভ্যালিডেশন রুলস
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'phone'  => 'nullable|string|max:20',
            'f_name' => 'nullable|string|max:255',
            'm_name' => 'nullable|string|max:255',
            // ছবির জন্য স্পেসিফিক ভ্যালিডেশন
            'image'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048|dimensions:width=300,height=300',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png|max:2048|dimensions:width=300,height=80',
        ], [
            // কাস্টম এরর মেসেজ (অপশনাল)
            'image.dimensions'  => 'Profile photo must be 300x300 pixels.',
            'image2.dimensions' => 'Signature must be 300x80 pixels.',
        ]);

        $data = $request->only(['name', 'phone', 'f_name', 'm_name']);

        // 🔹 প্রোফাইল ইমেজ আপলোড
        if ($request->hasFile('image')) {
            // পুরানো ইমেজ ডিলিট
            if ($student->image && Storage::disk('public')->exists($student->image)) {
                Storage::disk('public')->delete($student->image);
            }
            $data['image'] = $request->file('image')->store('students', 'public');
        }

        // 🔹 সিগনেচার ইমেজ আপলোড
        if ($request->hasFile('image2')) {
            // পুরানো সিগনেচার ডিলিট
            if ($student->image2 && Storage::disk('public')->exists($student->image2)) {
                Storage::disk('public')->delete($student->image2);
            }
            $data['image2'] = $request->file('image2')->store('students', 'public');
        }

        // 🔹 ইমেইল আপডেট (User এবং Student টেবিল দুই জায়গাতেই)
        if ($request->filled('email') && $request->email !== $user->email) {
            $newEmail = $request->email;
            $data['email'] = $newEmail;

            // একসাথে ইউজার টেবিল আপডেট
            $user->update(['email' => $newEmail]);
        }

        // স্টুডেন্ট প্রোফাইল আপডেট
        $student->update($data);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
}
