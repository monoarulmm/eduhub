<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Batch;
use App\Models\Studentadmit;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * ✅ Attendance List Page
     */
   public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'Unauthorized');
        }

        $teacher = $user->teacherProfile;

        $batchId = $request->get('batch_id');
        $date = $request->get('date');

        $batches = $teacher->batches()->with('students')->get();

        $attendances = Attendance::with(['student', 'batch'])
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->when($date, fn($q) => $q->whereDate('date', $date))
            ->whereIn('batch_id', $teacher->batches()->pluck('batches.id'))
            ->orderBy('date', 'desc')
            ->paginate(15);

        return view('content.user.teacher.attendance.index', compact('attendances', 'batches', 'batchId', 'date', 'teacher'));
    }

    /**
     * ✅ Show Attendance Marking Form
     */
    public function create()
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'Unauthorized');
        }

        $teacher = $user->teacherProfile;

        // Only batches assigned to teacher
        $batches = $teacher->batches()->with('students')->get();

        return view('content.user.teacher.attendance.create', compact('batches', 'teacher'));
    }

    /**
     * 🔁 AJAX: Get students of a batch
     */
    public function getBatchStudents($batchId)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'teacher') {
            return response()->json(['status'=>'error','message'=>'Unauthorized'],403);
        }

        $teacher = $user->teacherProfile;

        if (!$teacher->batches()->where('batches.id', $batchId)->exists()) {
            return response()->json(['status'=>'error','message'=>'Unauthorized for this batch'],403);
        }

        $students = Studentadmit::where('batch_id', $batchId)->get(['id','name']);

        if($students->isEmpty()){
            return response()->json(['status'=>'empty','message'=>'No students found']);
        }

        return response()->json(['status'=>'success','data'=>$students]);
    }

    /**
     * ✅ Store Attendance Data
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'date' => 'required|date',
            'students' => 'required|array'
        ]);

        $teacher = Auth::user();
        $teacherBatches = $teacher->teacherProfile->batches()->pluck('batches.id')->toArray();

        if(!in_array($data['batch_id'], $teacherBatches)){
            return redirect()->back()->with('error','Unauthorized for this batch.');
        }

        foreach($data['students'] as $studentId => $status){
            Attendance::updateOrCreate(
                [
                    'student_id'=>$studentId,
                    'batch_id'=>$data['batch_id'],
                    'date'=>$data['date']
                ],
                [
                    'status'=>$status
                ]
            );
        }

        return redirect()->back()->with('success','Attendance saved successfully.');
    }

    /**
     * ✅ Show Attendance Details for a Batch and Date
     */
    public function show($batch_id, $date)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $teacher = $user->teacherProfile;

        // Ensure teacher owns this batch
        if (!$teacher->batches()->where('batches.id', $batch_id)->exists()) {
            return redirect()->back()->with('error', 'You are not authorized for this batch.');
        }

        $batch = Batch::with('students')->findOrFail($batch_id);
        $records = Attendance::where('batch_id', $batch_id)
            ->whereDate('date', $date)
            ->with('student')
            ->get();

        return view('content.user.teacher.attendance.show', compact('batch', 'records', 'date','teacher'));
    }

    /**
     * ✅ Update Attendance
     */
public function update(Request $request, $batch_id, $date)
{
    $request->validate([
        'students' => 'required|array',
        'students.*' => 'in:Present,Absent', // db এ যেভাবে থাকে
    ]);

    $user = Auth::user();
    $teacher = $user->teacherProfile;

    if (!$teacher) {
        return redirect()->back()->with('error', 'Teacher profile not found.');
    }

    // Ensure teacher owns this batch
    if (!$teacher->batches()->where('batches.id', $batch_id)->exists()) {
        return redirect()->back()->with('error', 'You are not authorized for this batch.');
    }

    foreach ($request->students as $student_id => $status) {
        Attendance::updateOrCreate(
            [
                'student_id' => $student_id,
                'batch_id' => $batch_id,
                'date' => $date,
            ],
            [
                'status' => $status
            ]
        );
    }

    return redirect()->route('admin.attendance.show', ['batch_id' => $batch_id, 'date' => $date])
                     ->with('success', '✅ Attendance updated successfully.');
}

}
