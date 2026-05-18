<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notice;
use App\Models\Batch;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    // List all notices for teacher
public function index(Request $request)
{
    $user = Auth::user();

    // শুধুমাত্র teacher
    if (!$user || $user->role !== 'teacher') {
        return redirect('/login')->with('error', 'You are not authorized to access this page.');
    }

    $teacher = $user->teacherProfile;
    if (!$teacher) {
        return redirect('/')->with('error', 'Teacher profile not found.');
    }

    $q = $request->query('q');
    $type = $request->query('type');
    $batch_id = $request->query('batch_id');

    // teacher-এর assigned batch ids
    $teacherBatchIds = $teacher->batches->pluck('id')->toArray();

    $query = Notice::query();

    if ($batch_id) {
        // যদি নির্দিষ্ট batch_id দেওয়া থাকে
        if (in_array($batch_id, $teacherBatchIds)) {
            $query->where('batch_id', $batch_id);
        } else {
            // unauthorized batch_id হলে empty
            $query->whereNull('id'); 
        }
    } else {
        // batch_id null হলে, teacher-এর assigned batch + public notices দেখাবে
        $query->where(function($q2) use ($teacherBatchIds) {
            $q2->whereIn('batch_id', $teacherBatchIds)
               ->orWhereNull('batch_id'); // public notices
        });
    }

    if ($type) {
        $query->where('type', $type);
    }

    if ($q) {
        $query->where('title', 'like', "%$q%");
    }

    $notices = $query->with('batch')->orderByDesc('created_at')->paginate(10)->withQueryString();

    // teacher-এর batches
    $batches = $teacher->batches()->get();

    return view('content.user.teacher.notices.index', compact('notices', 'q', 'type', 'batch_id', 'batches', 'teacher'));
}


    // Show create form
public function create()
{
    $user = Auth::user();
    if (!$user || $user->role !== 'teacher') {
        return redirect('/login')->with('error', 'You are not authorized to access this page.');
    }

    $teacher = $user->teacherProfile;
    // Teacher-এর assigned batches এবং optionally students লোড
    $batches = $teacher->batches()->with('students')->get();

    return view('content.user.teacher.notices.create', compact('batches','teacher'));
}

    // AJAX route: get batches by course (optional)
 public function getBatchesByCourse($courseId)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'teacher') return response()->json([]);

        $teacher = $user->teacherProfile;
        $batches = $teacher->batches()->where('course_id', $courseId)->get(['id', 'name']);

        return response()->json($batches);
    }

    // Store new notice
  public function store(Request $request)
{
    $user = Auth::user();

    if (!$user || $user->role !== 'teacher') {
        return redirect()->route('teacher.dashboard')->with('error', 'You are not authorized.');
    }

    $teacher = $user->teacherProfile;
    if (!$teacher) {
        return redirect()->route('teacher.dashboard')->with('error', 'Teacher profile not found.');
    }

    // ✅ Validation
    $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'type'        => 'required|in:result,admit_card,others',
        'batch_id'    => 'nullable|exists:batches,id', // nullable for public notice
        'file'        => 'required|file|mimes:pdf|max:5120',
    ]);

    // ✅ Ensure batch belongs to teacher if batch_id is provided
    if (!empty($validated['batch_id']) && !$teacher->batches->pluck('id')->contains($validated['batch_id'])) {
        return back()->withErrors(['batch_id' => 'You cannot assign notice to this batch'])->withInput();
    }

    // ✅ Handle file upload
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $safeName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('notices', $safeName, 'public');

        $validated['file_path'] = $path;
        $validated['file_name'] = $file->getClientOriginalName();
    }

    // ✅ Add created_by field
    $validated['created_by'] = $user->id;

    // ✅ Create Notice
    Notice::create($validated);

    return redirect()->route('notices.index')->with('success', 'Notice added successfully.');
}


// Show edit form
public function edit(Notice $notice)
{
    $user = Auth::user();
    $teacher = $user->teacherProfile;

    // ✅ Allow editing if notice is public (batch_id null) OR belongs to teacher's batch
    if ($notice->batch_id && !$teacher->batches->pluck('id')->contains($notice->batch_id)) {
        return redirect()->route('notices.index')->with('error', 'You cannot edit this notice.');
    }

    $batches = $teacher->batches;

    return view('content.user.teacher.notices.edit', compact('notice', 'batches', 'teacher'));
}

// Update notice
public function update(Request $request, Notice $notice)
{
    $user = Auth::user();
    $teacher = $user->teacherProfile;

    // ✅ Allow update if notice is public or belongs to teacher batch
    if ($notice->batch_id && !$teacher->batches->pluck('id')->contains($notice->batch_id)) {
        return redirect()->route('notices.index')->with('error', 'You cannot update this notice.');
    }

    // ✅ Validation
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'type' => 'required|in:result,admit_card,others',
        'batch_id' => 'nullable|exists:batches,id', // nullable for public notice
        'file' => 'nullable|file|mimes:pdf|max:5120',
    ]);

    // ✅ Ensure batch belongs to teacher if batch_id is provided
    if (!empty($validated['batch_id']) && !$teacher->batches->pluck('id')->contains($validated['batch_id'])) {
        return back()->withErrors(['batch_id' => 'You cannot assign notice to this batch'])->withInput();
    }

    // ✅ Handle file upload
    if ($request->hasFile('file') && $request->file('file')->isValid()) {
        // Delete old file if exists
        if ($notice->file_path && Storage::disk('public')->exists($notice->file_path)) {
            Storage::disk('public')->delete($notice->file_path);
        }

        $file = $request->file('file');
        $safeName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('notices', $safeName, 'public');

        $validated['file_path'] = $path;
        $validated['file_name'] = $file->getClientOriginalName();
    }

    $notice->update($validated);

    return redirect()->route('notices.index')->with('success', 'Notice updated successfully.');
}


    // Delete notice
  public function destroy(Notice $notice)
{
    $user = Auth::user();
    $teacher = $user->teacherProfile;

    if (!$teacher) {
        return redirect()->route('notices.index')->with('error', 'Teacher profile not found.');
    }

    // ✅ Allow delete only if notice belongs to teacher's batch
    if ($notice->batch_id && !$teacher->batches->pluck('id')->contains($notice->batch_id)) {
        return redirect()->route('notices.index')->with('error', 'You cannot delete this notice.');
    }

    // ✅ Delete file if exists
    if ($notice->file_path && Storage::disk('public')->exists($notice->file_path)) {
        Storage::disk('public')->delete($notice->file_path);
    }

    // ✅ Delete notice
    $notice->delete();

    return redirect()->route('notices.index')->with('success', 'Notice deleted successfully.');
}

    // Download notice
    public function download(Notice $notice)
    {
        if (!$notice->file_path || !Storage::disk('public')->exists($notice->file_path)) {
            return redirect()->back()->withErrors(['file' => 'File not found']);
        }

        return Storage::disk('public')->download($notice->file_path, $notice->file_name ?? basename($notice->file_path));
    }
}
