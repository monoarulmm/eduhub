<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BatchController extends Controller
{
    public function index()
    {
        $batches = Batch::with(['course', 'teachers'])->latest()->paginate(10);
        $courses = Course::all();
        $lastBatch = Batch::latest()->first();
        $teachers = User::where('role', 'teacher')->get();

        return view('content.admin.batches.index', compact('batches', 'courses', 'teachers', 'lastBatch'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'nullable|string|max:255',
            'course_id'    => 'required|exists:courses,id',
            'description'  => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'price'        => 'nullable|numeric',
            'offer_price'  => 'nullable|numeric',
            'max_students' => 'nullable|integer',
            'type'         => 'nullable|string',
            'teacher_ids'  => 'nullable|array',
            'teacher_ids.*' => 'integer|exists:users,id',
        ]);

        // Auto-generate name if missing
        if (empty($validated['name'])) {
            $lastBatch = Batch::latest()->first();
            $nextBatchNumber = 100;
            if ($lastBatch && $lastBatch->name) {
                preg_match('/\d+/', $lastBatch->name, $matches);
                $lastNumber = $matches[0] ?? 99;
                $nextBatchNumber = ((int)$lastNumber) + 1;
            }
            $batchName = $nextBatchNumber . 'th';
        } else {
            $batchName = $validated['name'];
        }

        $batch = new Batch();
        $batch->name = $batchName;
        $batch->slug = Str::slug($batchName) . '-' . uniqid();
        $batch->course_id = $validated['course_id'];
        $batch->description = $validated['description'] ?? null;
        $batch->start_date = $validated['start_date'] ?? null;
        $batch->end_date = $validated['end_date'] ?? null;
        $batch->price = $validated['price'] ?? null;
        $batch->offer_price = $validated['offer_price'] ?? null;
        $batch->max_students = $validated['max_students'] ?? null;
        $batch->type = $validated['type'] ?? null;

        if ($request->hasFile('image')) {
            $batch->image = $request->file('image')->store('batches', 'public');
        }

        $batch->save();

        // Assign teachers manually using users.teacher_id
        if (!empty($validated['teacher_ids'])) {
            foreach ($validated['teacher_ids'] as $userId) {
                $teacher = User::find($userId);
                if ($teacher && $teacher->teacher_id) {
                    DB::table('batch_teacher')->insert([
                        'batch_id' => $batch->id,
                        'teacher_id' => $teacher->teacher_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        return redirect()->route('batches.index')
            ->with('success', 'Batch created successfully! Name: ' . $batch->name);
    }

    public function edit(Batch $batch)
    {
        $courses = Course::all();
        $teachers = User::where('role', 'teacher')->get();

        // Assigned teachers by teacher_id
        $assignedTeacherIds = DB::table('batch_teacher')
            ->where('batch_id', $batch->id)
            ->pluck('teacher_id')
            ->toArray();

        return view('content.admin.batches.edit', compact('batch', 'courses', 'teachers', 'assignedTeacherIds'));
    }

    public function update(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'course_id'   => 'required|exists:courses,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'price'       => 'nullable|numeric',
            'offer_price' => 'nullable|numeric',
            'max_students' => 'nullable|integer',
            'type'        => 'nullable|string',
            'teachers'    => 'nullable|array',
            'teachers.*'  => 'integer|exists:users,id',
        ]);

        $batch->name = $validated['name'];
        $batch->slug = Str::slug($validated['name']) . '-' . uniqid();
        $batch->course_id = $validated['course_id'];
        $batch->description = $validated['description'] ?? null;
        $batch->start_date = $validated['start_date'] ?? null;
        $batch->end_date = $validated['end_date'] ?? null;
        $batch->price = $validated['price'] ?? null;
        $batch->offer_price = $validated['offer_price'] ?? null;
        $batch->max_students = $validated['max_students'] ?? null;
        $batch->type = $validated['type'] ?? null;

        if ($request->hasFile('image')) {
            if ($batch->image && Storage::disk('public')->exists($batch->image)) {
                Storage::disk('public')->delete($batch->image);
            }
            $batch->image = $request->file('image')->store('batches', 'public');
        }

        $batch->save();

        // Remove old teachers and insert new manually
        DB::table('batch_teacher')->where('batch_id', $batch->id)->delete();

        if (!empty($validated['teachers'])) {
            foreach ($validated['teachers'] as $userId) {
                $teacher = User::find($userId);
                if ($teacher && $teacher->teacher_id) {
                    DB::table('batch_teacher')->insert([
                        'batch_id' => $batch->id,
                        'teacher_id' => $teacher->teacher_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        return redirect()->route('batches.index')->with('success', 'Batch updated successfully!');
    }

    public function destroy(Batch $batch)
    {
        if ($batch->image && Storage::disk('public')->exists($batch->image)) {
            Storage::disk('public')->delete($batch->image);
        }

        DB::table('batch_teacher')->where('batch_id', $batch->id)->delete();
        $batch->delete();

        return redirect()->route('batches.index')->with('success', 'Batch deleted successfully!');
    }
}
