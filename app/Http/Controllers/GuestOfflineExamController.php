<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\ExamSetting;
use App\Models\GuestExam;
use App\Models\Payment;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminNotification;
use Illuminate\Support\Facades\Auth; // এটি অবশ্যই যোগ করবেন
use Carbon\Carbon; // কার্বন ব্যবহারের জন্য এটিও
class GuestOfflineExamController extends Controller
{
    // Show offline exams
    public function index()
    {

        $exams = Exam::where('online', 0)
            ->whereDate('exam_date', '>=', now())
            ->orderBy('exam_date', 'asc')
            ->get();


        $setting = ExamSetting::first();
        $page = Company::first();
        return view('content.user.exams.offline_exam', compact('exams', 'setting', 'page'));
    }

    // Enrollment + payment
    // Enroll guest for exams
    public function enroll(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'dept' => 'required|string|max:50',
            'exam_ids' => 'required|array|min:1',
        ]);

        $exams = Exam::whereIn('id', $request->exam_ids)->get();

        if ($exams->isEmpty()) {
            return back()->withErrors('Selected exams not found.');
        }

        $setting = ExamSetting::first();
        $allOfflineExamCount = Exam::where('online', 0)->count();

        // Apply full discount if all offline exams are selected
        if (count($request->exam_ids) === $allOfflineExamCount && $setting) {
            $total = $setting->full_exam_discount ?? 0;
        } else {
            $total = $exams->sum('fee');
        }

        // ✅ Generate unique admit code (correct table)
        $lastGuest = GuestExam::orderBy('id', 'desc')->first();

        if ($lastGuest && preg_match('/HEA(\d+)/', $lastGuest->admit_code, $matches)) {
            $lastNumber = (int)$matches[1];
            $newNumber = $lastNumber + 1;
        } else {
            // Start from HEA100 if no previous record
            $newNumber = 20260;
        }

        // Ensure code format is always "HEA###"
        $admitCode = 'HEA' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        // Save guest exam record
        $guest = GuestExam::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'dept' => $request->dept,
            'exam_ids' => json_encode($request->exam_ids),
            'total_fee' => $total,
            'status' => 'unpaid',
            'admit_code' => $admitCode,
        ]);

        return redirect()->route('guest.admit', ['code' => $guest->admit_code])
            ->with('success', 'Enrollment successful! Please submit your payment info.');
    }


    // public function offlineEnroll(Request $request)
    // {
    //     $student = Auth::user();

    //     // ফোন নম্বর বা অন্যান্য তথ্য চেক করা
    //     if (!$student->phone) {
    //         return back()->with('error', 'আপনার প্রোফাইলে ফোন নম্বর যুক্ত করা নেই। দয়া করে প্রোফাইল আপডেট করুন।');
    //     }

    //     $exam = \App\Models\Exam::findOrFail($request->exam_id);

    //     // ডুপ্লিকেট চেক
    //     $exists = \App\Models\GuestExam::where('admit_code', $student->student_id)
    //         ->whereJsonContains('exam_ids', (string)$exam->id)
    //         ->exists();

    //     if ($exists) {
    //         return back()->with('info', 'You are already enrolled.');
    //     }

    //     $fee = $exam->fee ?? 0;

    //     // ডাটা ইনসার্ট করার সময় ভ্যালুগুলো নিশ্চিত করা
    //     $enrollment = \App\Models\GuestExam::create([
    //         'name'       => $student->name ?? 'Unknown',
    //         'phone'      => $student->phone, // এখন এটি আর নাল হবে না উপরের চেকের কারণে
    //         'dept'       => $student->dept ?? $student->department ?? 'N/A',
    //         'exam_ids'   => [(string)$exam->id],
    //         'total_fee'  => $fee,
    //         'status'     => ($fee == 0) ? 'paid' : 'unpaid',
    //         'admit_code' => $student->student_id ?? 'HEA-' . time(),
    //     ]);

    //     if ($fee > 0) {
    //         return redirect()->route('guest.payment', $enrollment->id)
    //             ->with('success', 'Please complete the payment.');
    //     }

    //     return redirect()->route('guest.admit', ['code' => $enrollment->admit_code])
    //         ->with('success', 'Enrollment successful!');
    // }
    // Show admit card page


    public function admit($code)
    {
        $guest = GuestExam::where('admit_code', $code)->firstOrFail();
        $examIds = json_decode($guest->exam_ids);
        $exams = Exam::whereIn('id', $examIds)->get();
        $page = Company::first();
        return view('content.user.exams.admit_card', compact('guest', 'exams', 'page'));
    }

    // Submit payment info by user
    public function confirmPayment(Request $request, $id)
    {
        $request->validate([
            'payment_number' => 'required|string|max:20',
            'transaction_id' => 'required|string|max:100',
        ]);

        $guest = GuestExam::findOrFail($id);

        // Save payment info, status remains unpaid until admin verifies
        $guest->payment_number = $request->payment_number;
        $guest->transaction_id = $request->transaction_id;
        $guest->status = 'unpaid'; // ensure unpaid until admin approves
        $guest->save();

        // অ্যাডমিনকে ইমেইল পাঠানো
        $adminEmail = 'hanif@duet.ac.bd'; // এখানে আসল অ্যাডমিন ইমেইল দিন
        Mail::to($adminEmail)->send(new AdminNotification($guest));

        return redirect()->back()->with('success', 'Payment info submitted. Waiting for admin verification.');
    }

    // Admin panel: list of pending payments
    public function adminPaymentList()
    {
        $guests = GuestExam::where('status', 'unpaid')
            ->whereNotNull('transaction_id')
            ->get(); // only those who submitted payment info

        $page = Company::first();
        return view('content.admin.exams.pending_payments', compact('guests', 'page'));
    }

    // Admin verifies payment
    public function markAsPaid($id)
    {
        $guest = GuestExam::findOrFail($id);
        $guest->status = 'paid';
        $guest->save();

        // Payment table insert
        $exists = Payment::where('admit_code', $guest->admit_code)->exists();
        if (!$exists) {
            Payment::create([
                'guest_name' => $guest->name,
                'admit_code' => $guest->admit_code,
                'amount' => $guest->total_fee,
                'payment_method'     => $guest->payment_number,
                'paid_at'    => now(),                       // বর্তমান সময়
                'year'       => now()->year,                // বর্তমান বছর
                'month'      => now()->format('F'),         // বর্তমান মাস
                'fee_type'   => 'exam_fee',      // GuestExam table থেকে total_fee

            ]);
        }

        return redirect()->back()->with('success', 'Payment verified! Admit card can now be downloaded.');
    }
    // Show admit code search form


    // Handle admit code submission & download

    public function downloadByCode(Request $request)
    {
        // ✅ Validation
        $request->validate([
            'name' => 'required|string|max:100',
            'admit_code' => 'required|string|max:20',
        ]);

        // ✅ Admit code ও name দুইটা দিয়েই check করবো
        $guest = GuestExam::where('admit_code', trim($request->admit_code))
            ->where('name', 'like', '%' . trim($request->name) . '%')
            ->first();

        if (!$guest) {
            return back()->with('error', '❌ Invalid name or admit code. Please check and try again.');
        }

        if ($guest->status !== 'paid') {
            return back()->with('error', '⚠️ Payment not verified yet. You cannot download the admit card.');
        }

        // ✅ Decode exam list safely
        $examIds = $guest->exam_ids;

        // ৩. যদি কাস্টিং না করতে পারেন তবে এই সেফ চেকটি ব্যবহার করুন:
        if (!is_array($examIds)) {
            $examIds = json_decode($examIds, true) ?? [];
        }

        $exams = Exam::whereIn('id', $examIds)->get();

        if (empty($examIds)) {
            return back()->with('error', 'No exams found for this admit code.');
        }

        $exams = Exam::whereIn('id', $examIds)->get();

        // ✅ Generate PDF
        $pdf = Pdf::loadView('content.user.exams.pdf_admitcard', compact('guest', 'exams'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('AdmitCard_' . $guest->admit_code . '.pdf');
    }


    public function admitPdf($code)
    {
        $guest = GuestExam::where('admit_code', $code)->firstOrFail();

        $examIds = json_decode($guest->exam_ids, true) ?? [];
        // $examIds = $guest->exam_ids;
        $exams = Exam::whereIn('id', $examIds)->get();

        $pdf = Pdf::loadView('content.user.exams.pdf_admitcard', compact('guest', 'exams'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('AdmitCard_' . $guest->admit_code . '.pdf');
    }


    // 1️⃣ Show the search form
    public function showSearchForm()
    {
        $page = Company::latest()->first();
        return view('content.user.exams.offline_exam_result_find', compact('page'));
    }

    public function resultPdf($code)
    {
        // ১. first() ব্যবহার করুন যাতে ডাটা না থাকলে আমরা কাস্টম এরর হ্যান্ডেল করতে পারি
        $guest = GuestExam::where('admit_code', $code)->first();

        // ২. অ্যাডমিট কোড ভুল হলে বা ডাটা না থাকলে
        if (!$guest) {
            return redirect('/result-search')->with('error', '❌ এই Admit Code দিয়ে কোনো রেজাল্ট পাওয়া যায়নি');
        }

        // ৩. রেজাল্ট (marks) চেক
        if (empty($guest->marks)) {
            return redirect('/result-search')->with('error', '⏳ এই Admit Code এর রেজাল্ট এখনো প্রকাশ হয়নি');
        }

        // মার্কস ডিকোড করা
        $marksData = is_array($guest->marks)
            ? $guest->marks
            : json_decode($guest->marks, true);

        // এক্সাম ইনফো গেট করা
        $resultExamIds = array_keys($marksData);
        $resultExams = Exam::whereIn('id', $resultExamIds)->get()->keyBy('id');

        // PDF জেনারেট এবং স্ট্রিম করা
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'content.user.exams.pdf_result',
            compact('guest', 'marksData', 'resultExams')
        )->setPaper('A4', 'portrait');

        return $pdf->stream('ACME-Result-' . $guest->admit_code . '.pdf');
    }










    // Admin side enroll form
    public function adminEnrollForm()
    {
        $exams = Exam::where('online', 0)->get();
        $setting = ExamSetting::first();
        $page = Company::first();
        return view('content.admin.exams.admin_enroll_offline', compact('exams', 'setting', 'page'));
    }

    // Admin submits enrollment (same logic as guest enroll)
    // public function adminEnroll(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:100',
    //         'phone' => 'required|string|max:20',
    //         'dept' => 'required|string|max:50',
    //         'exam_ids' => 'required|array|min:1',
    //     ]);

    //     $exams = Exam::whereIn('id', $request->exam_ids)->get();

    //     if ($exams->isEmpty()) {
    //         return back()->withErrors('Selected exams not found.');
    //     }

    //     $setting = ExamSetting::first();
    //     $allOfflineExamCount = Exam::where('online', 0)->count();

    //     // Apply full discount if all offline exams are selected
    //     if (count($request->exam_ids) === $allOfflineExamCount && $setting) {
    //         $total = $setting->full_exam_discount ?? 0;
    //     } else {
    //         $total = $exams->sum('fee');
    //     }

    //     // Generate unique admit code
    //     $lastGuest = GuestExam::orderBy('id', 'desc')->first();
    //     if ($lastGuest && preg_match('/HEA(\d+)/', $lastGuest->admit_code, $matches)) {
    //         $lastNumber = (int)$matches[1];
    //         $newNumber = $lastNumber + 1;
    //     } else {
    //         $newNumber = 100;
    //     }

    //     $admitCode = 'HEA' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

    //     // Create record
    //     $guest = GuestExam::create([
    //         'name' => $request->name,
    //         'phone' => $request->phone,
    //         'dept' => $request->dept,
    //         'exam_ids' => json_encode($request->exam_ids),
    //         'total_fee' => $total,
    //         'status' => 'paid', // Admin enroll korle directly paid
    //         'admit_code' => $admitCode,
    //     ]);

    //     return redirect()->route('guest.admit', ['code' => $guest->admit_code])
    //         ->with('success', 'Enrollment successful! Admit card ready to download.');
    // }




    public function adminEnroll(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'dept' => 'required|string|max:50',
            'exam_ids' => 'required|array|min:1',
        ]);

        $exams = Exam::whereIn('id', $request->exam_ids)->get();

        if ($exams->isEmpty()) {
            return back()->withErrors('Selected exams not found.');
        }

        $setting = ExamSetting::first();
        $allOfflineExamCount = Exam::where('online', 0)->count();

        // Apply full discount if all offline exams are selected
        if (count($request->exam_ids) === $allOfflineExamCount && $setting) {
            $total = $setting->full_exam_discount ?? 0;
        } else {
            $total = $exams->sum('fee');
        }

        // Generate unique admit code
        $lastGuest = GuestExam::orderBy('id', 'desc')->first();
        if ($lastGuest && preg_match('/HEA(\d+)/', $lastGuest->admit_code, $matches)) {
            $lastNumber = (int)$matches[1];
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 20260;
        }

        $admitCode = 'HEA' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        // Create GuestExam record
        $guest = GuestExam::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'dept' => $request->dept,
            'exam_ids' => json_encode($request->exam_ids),
            'total_fee' => $total,
            'status' => 'paid', // Admin enroll korle directly paid
            'admit_code' => $admitCode,
        ]);

        // 🔥 Payment entry create automatically
        Payment::create([
            // 'guest_id' => $guest->id,
            'guest_name' => $guest->name,
            'admit_code' => $guest->admit_code,
            'amount' => $guest->total_fee,
            'payment_method' => 'Admin Enroll', // Admin enroll, auto payment
            'paid_at' => now(),
            'year' => now()->year,
            'month' => now()->format('F'),
            'fee_type' => 'exam_fee',
            'status' => 'paid',
        ]);

        return redirect()->route('guest.admit', ['code' => $guest->admit_code])
            ->with('success', 'Enrollment successful! Admit card ready to download and payment recorded.');
    }
}
