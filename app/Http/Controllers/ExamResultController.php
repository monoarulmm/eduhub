<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExamResult;
use App\Models\Company;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;


class ExamResultController extends Controller
{
    /**
     * Show the search form for results by result_code
     */
    public function findResultForm()
    {
        $page = Company::latest()->first();
        return view('content.user.exams.find_result', compact('page'));
    }

    /**
     * Search result by result_code
     */

    public function mcqresult($attemptId)
{
    $attempt = ExamAttempt::with([
        'exam',
        'student.batch.course',
        'answers' => function ($q) {
            // শুধু MCQ প্রশ্নগুলোকেই আনবো
            $q->whereHas('question', function ($sub) {
                $sub->where('type', 'mcq');
            })->with('question');
        },
    ])->findOrFail($attemptId);

    // শুধু MCQ question এর মার্কস হিসাব করবো
    $totalMarks = $attempt->answers->sum('marks_awarded');

    $page = Company::latest()->first();

    // 🔹 Return view
    return view('content.user.exams.mcq_result', compact('attempt', 'totalMarks', 'page'));
}


public function findResult(Request $request)
{
$request->validate([
        'result_code' => 'required|string',
    ]);

    $result = ExamResult::with([
        'exam.questions',
        'student.batch.course',
        'answers.question'
    ])->where('result_code', $request->result_code)
      ->first();

    if (!$result) {
        return back()->with('error', 'No result found with this Result Code.');
    }

    $answers = $result->answers->sortBy(fn($a) => $a->question->id ?? 0);
    $totalMarks = $answers->sum('marks_awarded');
            $page = Company::latest()->first();

    return view('content.user.exams.find_result', compact('result', 'answers','page', 'totalMarks'));
}


/**
 * Download Exam Result PDF
 */
public function downloadPdf($id)
{
    $result = ExamResult::with([
        'exam.questions',
        'student.batch.course',
        'answers.question'
    ])->findOrFail($id);

    $answers = $result->answers->sortBy(function($ans) {
        return $ans->question->id ?? 0;
    });

    $totalMarks = $answers->sum('marks_awarded');

    $pdf = Pdf::loadView('pdf.exam_result', compact('result', 'answers', 'totalMarks'))
        ->setPaper('a4', 'portrait');

    $filename = 'Exam_Result_' . ($result->result_code ?? 'Result') . '.pdf';
    return $pdf->download($filename);
}





    /**
     * Download Exam Result PDF by ID
     */
//   public function downloadPdf($id)
// {
//     $result = ExamResult::with([
//         'exam.questions',
//         'student.batch.course',
//         'answers.question'
//     ])->findOrFail($id);

//     $totalMarks = $result->answers->sum('marks_awarded');

//     // ⚡ Use correct public path for images and fonts
//     $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.exam_result', compact('result', 'totalMarks'))
//         ->setPaper('a4', 'portrait');

//     $filename = 'Exam_Result_' . ($result->result_code ?? 'Result') . '.pdf';

//     // Force download with headers (fixes some browsers)
//     return $pdf->download($filename);
// }



}
