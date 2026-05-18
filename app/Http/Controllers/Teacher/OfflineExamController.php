<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\ExamSetting;

class OfflineExamController extends Controller
{
    public function index()
    {
        // শুধু offline exam গুলো দেখানো হবে
        $exams = Exam::where('online', false)->get();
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
}
