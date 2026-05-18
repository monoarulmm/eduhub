<?php

namespace App\Http\Controllers;

use App\Mail\OnlineExamPaid;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Company;
use App\Models\ExamAttempt;
use App\Models\ExamAnswer;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;


class GuestExamController extends Controller
{
    /**
     * Show guest exam page
     */
    public function takeExam($examId)
    {
        $exam = Exam::with(['course', 'questions'])->findOrFail($examId);
        $page = Company::latest()->first();

        // ✅ Guest identification: use session
        $guestPhone = session('guest_phone');
        $guestEmail = session('guest_email');

        // ✅ Find guest attempt
        $attempt = null;
        if ($guestPhone || $guestEmail) {
            $attempt = ExamAttempt::where('exam_id', $examId)
                ->when($guestPhone, function ($query, $guestPhone) {
                    $query->where('guest_phone', $guestPhone);
                })
                ->when($guestEmail, function ($query, $guestEmail) {
                    $query->where('guest_email', $guestEmail);
                })
                ->latest()
                ->first();
        }

        // ✅ Payment check (only if exam fee > 0)
        if ($exam->fee > 0 && (!$attempt || $attempt->payment_status !== 'paid')) {
            return redirect()->back()->with('error', 'Please complete your payment before starting the exam.');
        }

        // ✅ Total time in minutes
        $totalTime = $exam->questions->sum('time');
        if (!$totalTime || $totalTime <= 0) {
            $totalTime = 1; // default 1 minute
        }

        return view('content.user.exams.exam', [
            'exam' => $exam,
            'page' => $page,
            'questions' => $exam->questions,
            'totalTime' => $totalTime,
            'attempt' => $attempt,
        ]);
    }

    /**
     * Submit guest exam
     */
    public function submitExam(Request $request, $examId)
    {
        $exam = Exam::with('questions')->findOrFail($examId);

        // ✅ Validation
        $data = $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email|max:255',
            'guest_phone' => 'required|string|max:255',
            'guest_dept' => 'required|string|max:255',
            'answers' => 'required|array',
            'answers.*.text' => 'nullable|string',
            'answers.*.images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // ✅ Prevent duplicate submission by email or phone
        $exists = ExamAttempt::where('exam_id', $examId)
            ->where(function ($q) use ($data) {
                $q->where('guest_email', $data['guest_email'])
                    ->orWhere('guest_phone', $data['guest_phone']);
            })
            ->exists();

        if ($exists) {
            return redirect()->back()->with('warning', '⚠️ You have already submitted this exam.');
        }

        DB::beginTransaction();

        try {
            // ✅ Generate unique attempt code
            $attemptCode = strtoupper('HEA' . now()->format('Ym') . rand(10, 99));

            // ✅ Payment status
            $paymentStatus = $exam->fee > 0 ? 'unpaid' : 'paid';

            // ✅ Create Exam Attempt
            $attempt = ExamAttempt::create([
                'exam_id' => $exam->id,
                'guest_name' => $data['guest_name'],
                'guest_email' => $data['guest_email'],
                'guest_phone' => $data['guest_phone'],
                'guest_dept' => $data['guest_dept'],
                'payment_status' => $paymentStatus,
                'attempt_code' => $attemptCode,
                'started_at' => now(),
                'finished_at' => now(),
            ]);

            $totalMarks = 0;

            // ✅ Loop through all questions
            foreach ($exam->questions as $question) {
                $qAnswer = $data['answers'][$question->id] ?? [];
                $answerText = $qAnswer['text'] ?? null;
                $answerImages = [];

                // ✅ Handle Multiple Uploaded Images
                if ($request->hasFile("answers.{$question->id}.images")) {
                    foreach ($request->file("answers.{$question->id}.images") as $file) {
                        $path = $file->store('written_answers', 'public');
                        $answerImages[] = $path;
                    }
                }

                // ✅ Evaluate MCQ
                $marksAwarded = null;
                $isCorrect = null;

                if ($question->type === 'mcq' && $answerText !== null) {
                    $isCorrect = ($answerText === $question->correct_answer);
                    $marksAwarded = $isCorrect ? $question->marks : 0;
                    $totalMarks += $marksAwarded;
                }

                // ✅ Save answer
                ExamAnswer::create([
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'answer' => $answerText,
                    'images' => $answerImages ? json_encode($answerImages) : null,
                    'marks_awarded' => $marksAwarded,
                    'is_correct' => $isCorrect,
                ]);
            }

            // ✅ Update Attempt with total marks
            $attempt->update([
                'marks_obtained' => $totalMarks,
                'graded' => true,
            ]);

            DB::commit();

            return redirect()
                ->route('guest.exam.result', $attempt->id)
                ->with('success', '✅ Exam submitted successfully! Your Code: ' . $attempt->attempt_code);
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->with('error', '❌ Something went wrong: ' . $e->getMessage());
        }
    }

    /**
     * Show payment page
     */
    public function paymentPage($examId)
    {
        $exam = Exam::findOrFail($examId);
        $guestPhone = session('guest_phone');
        $page = Company::latest()->first();
        $attempt = null;
        if ($guestPhone) {
            $attempt = ExamAttempt::where('exam_id', $examId)
                ->where('guest_phone', $guestPhone)
                ->first();
        }

        return view('content.user.exams.online_paymentpage', compact('exam', 'attempt', 'page'));
    }

    /**
     * Confirm Payment
     */
    // public function confirmPayment(Request $request, $examId)
    // {
    //     $exam = Exam::findOrFail($examId);

    //     $request->validate([
    //         'guest_name' => 'required|string|max:255',
    //         'guest_phone' => 'required|string|max:50',
    //         'payment_number' => 'required|string|max:50',
    //         'transaction_id' => 'required|string|max:100',
    //     ]);

    //     // ✅ Prevent duplicate payment
    //     $attempt = ExamAttempt::where('exam_id', $exam->id)
    //         ->where('guest_phone', $request->guest_phone)
    //         ->first();

    //     if ($attempt) {
    //         return redirect()->back()->with('info', 'You have already submitted payment info. Wait for admin verification.');
    //     }

    //     $attempt = ExamAttempt::create([
    //         'exam_id'        => $exam->id,
    //         'guest_name'     => $request->guest_name,
    //         'guest_phone'    => $request->guest_phone,
    //         'payment_number' => $request->payment_number,
    //         'transaction_id' => $request->transaction_id,
    //         'payment_status' => 'unpaid', // enum-safe
    //         'attempt_code'   => 'EXAM' . strtoupper(Str::random(8)),
    //     ]);

    //     // Store guest phone in session
    //     session(['guest_phone' => $request->guest_phone]);



    //     $adminEmail = 'hanif@duet.ac.bd'; // এখানে আসল অ্যাডমিন ইমেইল দিন
    //     Mail::to($adminEmail)->send(new OnlineExamPaid($exam));

    //     return redirect()->back()->with('success', 'Payment info submitted! Wait for admin verification.');
    // }

    public function confirmPayment(Request $request, $examId)
    {
        $exam = Exam::findOrFail($examId);

        $request->validate([
            'guest_name'     => 'required|string|max:255',
            'guest_phone'    => 'required|string|max:50',
            'payment_number' => 'required|string|max:50',
            'transaction_id' => 'required|string|max:100',
        ]);

        // ✅ ডুপ্লিকেট পেমেন্ট চেক করা
        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('guest_phone', $request->guest_phone)
            ->first();

        if ($attempt) {
            return redirect()->back()->with('info', 'You have already submitted payment info. Wait for admin verification.');
        }

        // ✅ ডাটাবেজে সেভ করা
        $attempt = ExamAttempt::create([
            'exam_id'        => $exam->id,
            'guest_name'     => $request->guest_name,
            'guest_phone'    => $request->guest_phone,
            'payment_number' => $request->payment_number,
            'transaction_id' => $request->transaction_id,
            'payment_status' => 'unpaid',
            'attempt_code'   => 'EXAM' . strtoupper(Str::random(8)),
        ]);

        // সেশনে ফোন নম্বর সেভ করা
        session(['guest_phone' => $request->guest_phone]);

        // 📧 অ্যাডমিনকে ইমেইল পাঠানো
        $adminEmail = 'hanif@duet.ac.bd';
        try {
            Mail::to($adminEmail)->send(new OnlineExamPaid($attempt));
        } catch (\Exception $e) {
            // ইমেইল না গেলে লগ চেক করতে পারেন
        }

        // 📱 ইউজারকে SMS পাঠানো
        $this->sendSmsNotification($request->guest_phone, $request->guest_name);

        return redirect()->back()->with('success', 'Payment info submitted! Wait for admin verification.');
    }

    /**
     * SMS পাঠানোর ফাংশন
     */
    private function sendSmsNotification($phone, $name)
    {
        $message = "Shubho Sakal $name, your payment for the exam has been received. Admin will verify it soon.";

        // উদাহরণ: GreenWeb বা অন্য API এর জন্য
        /*
    $url = "http://api.greenweb.com.bd/api.php";
    $data = [
        'token' => "YOUR_API_TOKEN", 
        'to'    => $phone,
        'message' => $message
    ];
    
    // HTTP Client ব্যবহার করা ভালো (Laravel 10+)
    // \Illuminate\Support\Facades\Http::post($url, $data);
    */
    }

    /**
     * Show guest exam result
     */


    /**
     * Search form for result by exam ID
     */


    /**
     * Search result by attempt/exam ID
     */


    /**
     * Download Exam Result PDF
     */
    public function downloadPdf($attemptId)
    {
        $attempt = ExamAttempt::with(['answers.question', 'exam'])->find($attemptId);

        if (!$attempt) {
            return redirect()->back()->with('error', 'Result not found!');
        }

        $totalMarks = $attempt->answers->sum('marks_awarded');

        $pdf = Pdf::loadView('pdf.exam_result', [
            'attempt' => $attempt,
            'totalMarks' => $totalMarks,
        ])->setPaper('a4', 'portrait');

        $filename = 'Exam_Result_' . $attempt->id . '.pdf';

        return $pdf->download($filename);
    }
}
