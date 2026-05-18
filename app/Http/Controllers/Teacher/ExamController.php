<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamAnswer;
use App\Models\ExamResult;
use App\Models\Batch;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
class ExamController extends Controller
{
 // 1️⃣ List exams
    public function index()
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $teacher = $user->teacherProfile;
        if (!$teacher) {
            return redirect('/')->with('error', 'Teacher profile not found.');
        }

        // Only fetch exams created by this teacher
        $exams = Exam::where('teacher_id', $teacher->id)->latest()->get();

        // 🔹 Transform batch names safely
        $exams->transform(function ($exam) {
            $batchIdsArray = [];

            if (is_string($exam->batch_ids)) {
                $batchIdsArray = json_decode($exam->batch_ids, true) ?? [];
            } elseif (is_array($exam->batch_ids)) {
                $batchIdsArray = $exam->batch_ids;
            }

            // Assign batchNames for Blade
            if (empty($batchIdsArray)) {
                $exam->batchNames = ['Public'];
            } elseif (in_array('private', $batchIdsArray)) {
                $exam->batchNames = ['Private'];
            } else {
                $exam->batchNames = Batch::whereIn('id', $batchIdsArray)->pluck('name')->toArray();
            }

            return $exam;
        });

        return view('content.user.teacher.exams.index', compact('exams', 'teacher'));
    }

    // 2️⃣ Create exam form
    public function create()
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $teacher = $user->teacherProfile;
        $batches = $teacher->batches()->with('course', 'students')->get();

        return view('content.user.teacher.exams.create', compact('teacher', 'batches'));
    }

    // 3️⃣ Store new exam
    public function store(Request $request)
    {
        $user = Auth::user();
        $teacher = $user->teacherProfile;

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:weekly,monthly,special',
            'batch_ids' => 'nullable|array',
            'total_marks' => 'required|integer|min:1',
            'exam_date' => 'nullable|date',
            'online' => 'required|boolean',
            'instructions' => 'nullable|string',
            'fee' => 'nullable|numeric|min:0',
        ]);

        $batchIds = $request->batch_ids ?? [];

        // 🔸 Private + other batches check
        if (in_array('private', $batchIds) && count($batchIds) > 1) {
            return back()
                ->withErrors(['batch_ids' => 'You cannot select other batches when "Private" is selected.'])
                ->withInput();
        }

        // 🔹 Batch logic - JSON string or NULL
        if (in_array('private', $batchIds)) {
            $batchData = json_encode(['private']); // private exam
        } elseif (!empty($batchIds)) {
            $batchData = json_encode($batchIds); // selected batches
        } else {
            $batchData = null; // public exam
        }

        Exam::create([
            'title' => $request->title,
            'type' => $request->type,
            'total_marks' => $request->total_marks,
            'exam_date' => $request->exam_date,
            'online' => $request->online,
            'instructions' => $request->instructions,
            'fee' => $request->fee,
            'batch_ids' => $batchData,
            'teacher_id' => $teacher->id,
        ]);

        return redirect()->route('teacher.exams.index')->with('success', 'Exam created successfully.');
    }

    // 4️⃣ Edit exam
    public function edit(Exam $exam)
    {
        $teacher = Auth::user()->teacherProfile;
        if ($exam->teacher_id != $teacher->id) {
            abort(403, 'You cannot edit this exam.');
        }

        $batches = $teacher->batches()->with('course')->get();
        return view('content.user.teacher.exams.edit', compact('exam', 'teacher', 'batches'));
    }

    // 5️⃣ Update exam
    public function update(Request $request, Exam $exam)
    {
        $teacher = Auth::user()->teacherProfile;
        if ($exam->teacher_id != $teacher->id) {
            abort(403, 'You cannot update this exam.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:weekly,monthly,special',
            'batch_ids' => 'nullable|array',
            'total_marks' => 'required|integer|min:1',
            'exam_date' => 'nullable|date',
            'online' => 'required|boolean',
            'instructions' => 'nullable|string',
            'fee' => 'nullable|numeric|min:0',
        ]);

        $batchIds = $request->batch_ids ?? [];

        if (in_array('private', $batchIds) && count($batchIds) > 1) {
            return back()->withErrors(['batch_ids' => 'You cannot select other batches when "Private" is selected.'])->withInput();
        }

        if (in_array('private', $batchIds)) {
            $batchData = json_encode(['private']);
        } elseif (!empty($batchIds)) {
            $batchData = json_encode($batchIds);
        } else {
            $batchData = null;
        }

        $exam->update([
            'title' => $request->title,
            'type' => $request->type,
            'total_marks' => $request->total_marks,
            'exam_date' => $request->exam_date,
            'online' => $request->online,
            'instructions' => $request->instructions,
            'fee' => $request->fee,
            'batch_ids' => $batchData,
        ]);

        return redirect()->route('teacher.exams.index')->with('success', 'Exam updated successfully!');
    }

    // 6️⃣ Delete exam
    public function destroy(Exam $exam)
    {
        $teacher = Auth::user()->teacherProfile;
        if ($exam->teacher_id != $teacher->id) {
            abort(403, 'You cannot delete this exam.');
        }

        $exam->delete();
        return back()->with('success', 'Exam deleted successfully!');
    }

    // 7️⃣ Show exam details
    public function show(Exam $exam)
    {
        $teacher = Auth::user()->teacherProfile;
        if ($exam->teacher_id != $teacher->id) {
            abort(403, 'You cannot view this exam.');
        }

        $exam->load('questions');
        return view('content.user.teacher.exams.show', compact('exam', 'teacher'));
    }

    // 8️⃣ Add question
    public function addQuestion(Request $request, Exam $exam)
    {
        $teacher = Auth::user()->teacherProfile;
        if ($exam->teacher_id != $teacher->id) {
            abort(403, 'You cannot add question to this exam.');
        }

        $data = $request->validate([
            'question' => 'required|string',
            'type' => 'required|in:mcq,written',
            'options' => 'nullable|array',
            'correct_answer' => 'nullable|string',
            'marks' => 'required|numeric|min:0.1',
            'time' => 'required|numeric|min:0.1',
        ]);

        if (isset($data['options'])) {
            $data['options'] = json_encode($data['options']);
        }

        $exam->questions()->create($data);

        return back()->with('success', 'Question added successfully!');
    }

    // 9️⃣ Delete question
    public function deleteQuestion(Exam $exam, $questionId)
    {
        $teacher = Auth::user()->teacherProfile;
        if ($exam->teacher_id != $teacher->id) {
            abort(403, 'You cannot delete question from this exam.');
        }

        $exam->questions()->where('id', $questionId)->delete();
        return back()->with('success', 'Question deleted successfully.');
    }

    // 🔟 Exam attempts
    public function attempts(Exam $exam)
    {
        $teacher = Auth::user()->teacherProfile;
        if ($exam->teacher_id != $teacher->id) {
            abort(403, 'You cannot view attempts of this exam.');
        }

        $attempts = $exam->attempts()->with('student')->get();
        return view('content.user.teacher.exams.attempts', compact('exam', 'attempts', 'teacher'));
    }

    // Delete attempt
    public function deleteAttempt($attemptId)
    {
        $attempt = ExamAttempt::findOrFail($attemptId);
        $teacher = Auth::user()->teacherProfile;

        if ($attempt->exam->teacher_id != $teacher->id) {
            return redirect()->back()->with('error', 'You are not authorized to delete this attempt.');
        }

          // Delete all uploaded images
        foreach ($attempt->answers as $answer) {
            if (!empty($answer->images)) {
                $images = json_decode($answer->images, true);

                // If decoding failed, assume it's a single string
                if (!is_array($images)) {
                    $images = [$answer->images];
                }

                foreach ($images as $img) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        // Delete answers & attempt
        $attempt->answers()->delete();
  

        $attempt->delete();
        return redirect()->back()->with('success', 'Attempt deleted successfully.');
    }



    //     public function generateResults(Exam $exam)
    // {
    //     $attempts = $exam->attempts()->with('answers')->get();

    //     foreach ($attempts as $attempt) {
    //         $totalMarks = $attempt->answers->sum('marks_awarded');

    //         // ✅ Simple grade system
    //         if ($totalMarks >= $exam->total_marks * 0.9) $grade = 'A';
    //         elseif ($totalMarks >= $exam->total_marks * 0.8) $grade = 'B';
    //         elseif ($totalMarks >= $exam->total_marks * 0.7) $grade = 'C';
    //         else $grade = 'D';

    //         ExamResult::updateOrCreate(
    //             ['exam_id' => $exam->id, 'student_id' => $attempt->student_id],
    //             ['marks' => $totalMarks, 'grade' => $grade]
    //         );
    //     }

    //     return back()->with('success', 'Results generated successfully!');
    // }

    /**
     * 1️⃣2️⃣ Grade written answers page
     */

//     public function generateResults(Exam $exam)
// {
//     $attempts = $exam->attempts()->with('answers')->get();

//     foreach ($attempts as $attempt) {
//         $totalMarks = $attempt->answers->sum('marks_awarded');

//         // ✅ Simple grade system
//         if ($totalMarks >= $exam->total_marks * 0.9) $grade = 'A';
//         elseif ($totalMarks >= $exam->total_marks * 0.8) $grade = 'B';
//         elseif ($totalMarks >= $exam->total_marks * 0.7) $grade = 'C';
//         else $grade = 'D';

//         // Generate a unique result code
//         $resultCode = 'R'.strtoupper(Str::random(8));

//         // Create ExamResult
//         $examResult = ExamResult::create([
//             'exam_id' => $exam->id,
//             'student_id' => $attempt->student_id,
//             'guest_name' => $attempt->guest_name,
//             'guest_email' => $attempt->guest_email,
//             'guest_phone' => $attempt->guest_phone,
//             'marks' => $totalMarks,
//             'grade' => $grade,
//             'result_code' => $resultCode,
//         ]);

//         // Copy answers from ExamAttempt to ExamResult
//         foreach ($attempt->answers as $answer) {
//             ExamAnswer::create([
//                 'exam_result_id' => $examResult->id,
//                 'attempt_id' => $attempt->id,
//                 'question_id' => $answer->question_id,
//                 'answer' => $answer->answer,
//                 'images' => $answer->images,
//                 'is_correct' => $answer->is_correct,
//                 'marks_awarded' => $answer->marks_awarded,
//             ]);
//         }
//     }

//     return back()->with('success', 'Results generated successfully!');
// }
public function generateResults(Exam $exam)
{
    $attempts = $exam->attempts()->with('answers')->get();

    $duplicateCount = 0; // duplicate counter

    foreach ($attempts as $attempt) {

        // Check if result already exists for this attempt (using attempt_code as result_code)
        $existingResult = ExamResult::where('result_code', $attempt->attempt_code)->first();
        if ($existingResult) {
            $duplicateCount++;
            continue; // skip this one
        }

        $totalMarks = $attempt->answers->sum('marks_awarded');

        // ✅ Simple grade system
        if ($totalMarks >= $exam->total_marks * 0.9) $grade = 'A';
        elseif ($totalMarks >= $exam->total_marks * 0.8) $grade = 'B';
        elseif ($totalMarks >= $exam->total_marks * 0.7) $grade = 'C';
        else $grade = 'D';

        // Use attempt_code as result_code
        $resultCode = $attempt->attempt_code;

        // ✅ Create new result safely
        $examResult = ExamResult::create([
            'exam_id' => $exam->id,
            'student_id' => $attempt->student_id,
            'guest_name' => $attempt->guest_name,
            'guest_email' => $attempt->guest_email,
            'guest_phone' => $attempt->guest_phone,
            'marks' => $totalMarks,
            'grade' => $grade,
            'result_code' => $resultCode,
        ]);

        // ✅ Copy answers to ExamResult
        foreach ($attempt->answers as $answer) {
            ExamAnswer::create([
                'exam_result_id' => $examResult->id,
                'attempt_id' => $attempt->id,
                'question_id' => $answer->question_id,
                'answer' => $answer->answer,
                'images' => $answer->images,
                'is_correct' => $answer->is_correct,
                'marks_awarded' => $answer->marks_awarded,
            ]);
        }
    }

    // ✅ Return proper message
    if ($duplicateCount > 0) {
        return back()->with('error', "$duplicateCount result(s) already exist and were skipped.");
    }

    return back()->with('success', 'Results generated successfully!');
}

    public function gradeWrittenPage(ExamAttempt $attempt)
    {
         $user = Auth::user();
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $teacher = $user->teacherProfile;
        if (!$teacher) {
            return redirect('/')->with('error', 'Teacher profile not found.');
        }

        $writtenAnswers = $attempt->answers()
            ->whereHas('question', fn($q) => $q->where('type', 'written'))
            ->with('question')
            ->get();

        return view('content.user.teacher.exams.grade_written', compact('attempt', 'writtenAnswers','teacher'));
    }

       public function gradeWrittenSubmit(Request $request, ExamAttempt $attempt)
    {
        $data = $request->validate([
            'marks' => 'required|array',
            'marks.*' => 'numeric|min:0',
        ]);

        $totalMarks = 0;

        foreach ($data['marks'] as $answerId => $mark) {
            $answer = ExamAnswer::findOrFail($answerId);
            $answer->update([
                'marks_awarded' => $mark,
                'is_correct' => null,
            ]);
            $totalMarks += $mark;
        }

        // Add MCQ marks if any
        $mcqTotal = $attempt->answers()
            ->whereHas('question', fn($q) => $q->where('type', 'mcq'))
            ->sum('marks_awarded');

        $attempt->update([
            'marks_obtained' => $totalMarks + $mcqTotal,
        ]);

        return redirect()->route('teacher.exams.attempts', $attempt->exam->id)
            ->with('success', 'Written answers graded successfully!');
    }


   
    
    public function results(Exam $exam)
    {
       $user = Auth::user();
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $teacher = $user->teacherProfile;
        if (!$teacher) {
            return redirect('/')->with('error', 'Teacher profile not found.');
        }


        $results = $exam->results()->with('student')->get();

        return view('content.user.teacher.exams.results', compact('exam', 'results','teacher'));
    }

}
