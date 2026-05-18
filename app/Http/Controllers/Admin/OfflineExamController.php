<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\GuestExam;
use App\Models\ExamSetting;
use App\Models\ExamAttempt;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GuestExamExport;

class OfflineExamController extends Controller
{
    public function index()
    {
        $exams = Exam::where('online', 0)->get();



        $setting = ExamSetting::first();
        return view('content.admin.offline_exam.index', compact('exams', 'setting'));
    }



    public function updateFee(Request $request, $id)
    {
        $request->validate(['fee' => 'required|numeric|min:0']);
        $exam = Exam::findOrFail($id);
        $exam->update(['fee' => $request->fee]);

        return back()->with('success', 'Exam fee updated successfully.');
    }

    public function updateDiscount(Request $request)
    {
        $request->validate(['full_exam_discount' => 'nullable|numeric|min:0']);
        ExamSetting::updateOrCreate([], ['full_exam_discount' => $request->full_exam_discount]);
        return back()->with('success', 'Full exam discount updated successfully.');
    }

    public function exportExcel()
    {
        return Excel::download(new GuestExamExport, 'guest-exam-list.xlsx');
    }

    // Show all guest exam records
    // public function list(Request $request)
    // {

    //     $query = GuestExam::query();

    //     if ($request->filled('admit_code')) {
    //         $query->where('admit_code', 'LIKE', '%' . $request->admit_code . '%');
    //     }

    //     if ($request->filled('dept')) {
    //         $query->where('dept', $request->dept);
    //     }

    //     if ($request->filled('year')) {
    //         $query->where('year', $request->year);
    //     }

    //     $guests = $query->latest()->paginate(20);

    //     $departments = [
    //         'CE' => 'Civil Engineering',
    //         'EEE' => 'Electrical & Electronics Engineering',
    //         'ME' => 'Mechanical Engineering',
    //         'CSE' => 'Computer Science & Engineering',
    //         'TE' => 'Textile Engineering',
    //         'Arch' => 'Architecture',
    //         'IPE' => 'Industrial & Production Engineering',
    //         'ChE' => 'Chemical Engineering',
    //         'MME' => 'Materials & Metallurgical Engineering',
    //     ];

    //     $guests = GuestExam::latest()->paginate(10);
    //     return view('content.admin.exams.offlineguestexamall', compact('guests', 'departments'));
    // }
    public function list(Request $request)
    {

        $query = GuestExam::query();

        // ১. আইডি বা এডমিট কোড দিয়ে সার্চ
        if ($request->filled('admit_code')) {
            $query->where('admit_code', 'LIKE', '%' . $request->admit_code . '%');
        }

        // ২. ডিপার্টমেন্ট দিয়ে ফিল্টার
        if ($request->filled('dept')) {
            $query->where('dept', $request->dept);
        }

        // ৩. ব্যাচ দিয়ে ফিল্টার (Exam টেবিলের batch_ids চেক করবে)
        if ($request->filled('batch_id')) {
            $batchId = (string) $request->batch_id;

            $query->where(function ($q) use ($batchId) {
                // ওই ব্যাচের আন্ডারে যতগুলো পরীক্ষা আছে তাদের আইডি বের করা
                $examIds = \App\Models\Exam::whereJsonContains('batch_ids', $batchId)
                    ->pluck('id')
                    ->map(fn($id) => (string)$id)
                    ->toArray();

                // গেস্ট এক্সাম টেবিলের exam_ids (JSON) কলামে এই এক্সাম আইডিগুলো আছে কিনা দেখা
                foreach ($examIds as $id) {
                    $q->orWhereJsonContains('exam_ids', $id);
                }
            });
        }

        $guests = $query->latest()->paginate(20);

        // ফিল্টারের জন্য প্রয়োজনীয় ডাটা
        $departments = [
            'CSE' => 'Computer Science',
            'EEE' => 'Electrical Engineering',
            'CE' => 'Civil Engineering'
        ];

        // ব্যাচ ড্রপডাউনের জন্য (Batch মডেল থেকে)
        $batches = \App\Models\Batch::all();

        return view('content.admin.exams.offlineguestexamall', compact('guests', 'departments', 'batches'));
    }


    public function updateMarks(Request $request, $guestId, $examId)
    {
        $request->validate([
            'subjects' => 'required|array',
            'subjects.*.full_mark' => 'required|numeric|min:1',
            'subjects.*.mcq' => 'nullable|numeric|min:0',
            'subjects.*.written' => 'nullable|numeric|min:0',
        ]);

        $guest = GuestExam::findOrFail($guestId);
        $allMarks = $guest->marks ?? [];

        $examMarks = [];
        $totalMcq = 0;
        $totalWritten = 0;
        $grandTotal = 0;
        $isFailedAnySubject = false;
        $hasAttemptedAnySubject = false;

        // পাস পারসেন্টেজ কনফিগারেশন
        $passRates = [
            'physics'    => 0.40,
            'chemistry'  => 0.40,
            'math'       => 0.40,
            'english'    => 0.20,
            'department' => 0.40,
        ];

        foreach ($request->subjects as $subjectName => $data) {
            // যদি MCQ এবং Written উভয়ই ফাঁকা থাকে, তবে এই সাবজেক্টটি স্কিপ করো
            if ($data['mcq'] === null && $data['written'] === null) {
                continue;
            }

            $fullMark = (float)$data['full_mark'];
            $mcq = $data['mcq'] !== null ? (float)$data['mcq'] : 0;
            $written = $data['written'] !== null ? (float)$data['written'] : 0;
            $obtainedTotal = $mcq + $written;

            // ব্যাকএন্ড ভ্যালিডেশন: ফুল মার্কের বেশি নম্বর হলে এরর দিবে
            if ($obtainedTotal > $fullMark) {
                return back()->with('error', "Error: $subjectName marks ($obtainedTotal) exceeds Full Mark ($fullMark)!");
            }

            $hasAttemptedAnySubject = true;
            $rate = $passRates[$subjectName] ?? 0.40;
            $passThreshold = $fullMark * $rate;
            $subjectStatus = ($obtainedTotal >= $passThreshold) ? 'Passed' : 'Failed';

            if ($subjectStatus === 'Failed') {
                $isFailedAnySubject = true;
            }

            $examMarks[$subjectName] = [
                'full_mark' => $fullMark,
                'mcq'       => $mcq,
                'written'   => $written,
                'total'     => $obtainedTotal,
                'status'    => $subjectStatus
            ];

            $totalMcq += $mcq;
            $totalWritten += $written;
            $grandTotal += $obtainedTotal;
        }

        $finalResult = 'Pending';
        if ($hasAttemptedAnySubject) {
            $finalResult = $isFailedAnySubject ? 'Failed' : 'Passed';
        }

        $examMarks['summary'] = [
            'total_mcq'     => $totalMcq,
            'total_written' => $totalWritten,
            'grand_total'   => $grandTotal,
            'result'        => $finalResult,
        ];

        $allMarks[(string)$examId] = $examMarks;
        $guest->marks = $allMarks;
        $guest->save();

        return back()->with('success', 'Marks updated! Overall Result: ' . $finalResult);
    }
    public function deleteMultiple(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:guest_exams,id',
        ]);

        GuestExam::whereIn('id', $request->ids)->delete();

        return response()->json(['success' => 'Selected exams deleted successfully.']);
    }



    // Delete a record
    public function destroy($id)
    {
        $guest = GuestExam::findOrFail($id);
        $guest->delete();

        return redirect()->route('admin.guestexam.index')->with('success', 'Guest exam deleted successfully!');
    }













    // Show all attempts
    // Show all attempts
    public function indexAttempts()
    {
        $attempts = ExamAttempt::with('exam')->get();
        return view('content.admin.exams.online_attempts', compact('attempts'));
    }

    // Update Payment Status
    public function updateStatus(Request $request, $id)
    {
        $attempt = ExamAttempt::findOrFail($id);

        // Validate input
        $request->validate([
            'payment_status' => 'required|in:pending,paid',
        ]);

        // ✅ Update using Eloquent to avoid SQL type issues
        $attempt->payment_status = $request->input('payment_status');
        $attempt->save();

        return redirect()->back()->with('success', 'Payment status updated successfully.');
    }

    // Delete Attempt
    public function destroyAttempts($id)
    {
        $attempt = ExamAttempt::findOrFail($id);

        // শুধু pending বা paid attempts delete করতে পারবে, failed থাকবে না
        if ($attempt->payment_status != 'failed') {
            $attempt->delete();
            return redirect()->back()->with('success', 'Exam attempt deleted successfully.');
        }

        return redirect()->back()->with('error', 'Failed attempts cannot be deleted.');
    }
}
