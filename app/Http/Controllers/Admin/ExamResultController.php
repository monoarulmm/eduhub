<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Studentadmit;
use App\Models\ExamResult;

use App\Models\ExamAttempt;


class ExamResultController extends Controller
{
    // Show form to add/update result
    public function create()
    {
        $exams = Exam::all();
        $students = Studentadmit::all();
        return view('content.admin.exams.result_create', compact('exams', 'students'));
    }

    // Store/Update result
    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //         'exam_id' => 'required|exists:exams,id',
    //         'student_id' => 'required|exists:studentadmits,id',
    //         'marks' => 'required|integer',
    //         'grade' => 'nullable|string',
    //     ]);

    //     ExamResult::updateOrCreate(
    //         [
    //             'exam_id' => $data['exam_id'],
    //             'student_id' => $data['student_id'],
    //         ],
    //         $data
    //     );

    //     return redirect()->back()->with('success', 'Result saved successfully!');
    // }

    // Show all results
    public function index()
    {
        $results = ExamResult::with('exam','student')->get();
        return view('content.admin.exams.result_index', compact('results'));
    }



    public function store(Request $request)
{
    $data = $request->validate([
        'exam_id' => 'required|exists:exams,id',
        'student_id' => 'required|exists:studentadmits,id',
        'marks' => 'required|integer',
        'grade' => 'nullable|string',
    ]);

    // Save/approve result
    ExamResult::updateOrCreate(
        [
            'exam_id' => $data['exam_id'],
            'student_id' => $data['student_id'],
        ],
        $data
    );

    return redirect()->back()->with('success','Result published successfully!');
}










 // 1️⃣ Show all attempts for an exam
    public function viewAttempts(Exam $exam)
    {
        $attempts = ExamAttempt::with('student','answers')->where('exam_id', $exam->id)->get();
        return view('content.admin.exams.attempts', compact('exam','attempts'));
    }

    // 2️⃣ Publish results (approve all attempts)
    public function publishResults(Exam $exam)
    {
        $attempts = ExamAttempt::with('answers')->where('exam_id', $exam->id)->get();

        foreach($attempts as $attempt){
            $totalMarks = $attempt->answers->sum('marks_awarded');

            // Calculate grade (example)
            $percentage = ($totalMarks / $attempt->exam->total_marks) * 100;
            if($percentage >= 80) $grade = 'A+';
            elseif($percentage >= 70) $grade = 'A';
            elseif($percentage >= 60) $grade = 'B';
            elseif($percentage >= 50) $grade = 'C';
            else $grade = 'F';

            ExamResult::updateOrCreate(
                [
                    'exam_id' => $exam->id,
                    'student_id' => $attempt->student_id,
                ],
                [
                    'marks' => $totalMarks,
                    'grade' => $grade,
                ]
            );

            // Mark attempt as graded
            $attempt->update(['graded' => true]);
        }

        return redirect()->back()->with('success','All results published successfully!');
    }

}
