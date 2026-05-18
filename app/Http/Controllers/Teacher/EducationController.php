<?php

namespace App\Http\Controllers\Teacher;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Education;
use App\Models\Batch;
use Illuminate\Support\Facades\File;

class EducationController extends Controller
{
    // Show all educations
    public function index()
    {

           $user = Auth::user();

        // 🔒 শুধু teacher role allowed
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $teacher = $user->teacherProfile;
   
        if (!$teacher) {
            return redirect('/')->with('error', 'Teacher profile not found.');
        }

       $teacher = $user->teacherProfile;
        // Only batches assigned to teacher
        $batches = $teacher->batches()->with('students')->get();
        $educations = Education::all();
       
        return view('content.user.teacher.education.index', compact('educations','batches','teacher',));
    }
    // AJAX route থেকে batch fetch করার জন্য
public function getBatchesByCourse($courseId)
{
    $batches = Batch::where('course_id', $courseId)->get();
    return response()->json($batches);
}

    // Store new education
    public function store(Request $request)
    {
        $request->validate([
            'batch_id'       => 'required|string|max:255',
           'f_video'    => 'nullable|string|max:255',
            'y_video'    => 'nullable|string|max:255',
            'z_video'    => 'nullable|string|max:255',
            'g_video'    => 'nullable|string|max:255',
       
            'title'      => 'required|string|max:255',
 
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['batch_id','f_video','y_video','z_video','g_video','title',]);

        // Image Upload
        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/education'), $fileName);
            $data['image'] = 'uploads/education/' . $fileName;
        }

        Education::create($data);

        return redirect()->route('education.index')->with('success', 'Education Section Added!');
    }

    // Edit form
    public function edit(Education $education)
    {

           $user = Auth::user();

        // 🔒 শুধু teacher role allowed
        if (!$user || $user->role !== 'teacher') {
            return redirect('/login')->with('error', 'You are not authorized to access this page.');
        }

        $teacher = $user->teacherProfile;
   
        if (!$teacher) {
            return redirect('/')->with('error', 'Teacher profile not found.');
        }
        $courses = $teacher->courses ?? collect();
        $batches = Batch::all();
        return view('content.user.teacher.education.edit', compact('education','batches','teacher','courses'));
    }

    // Update record
    public function update(Request $request, Education $education)
    {
        $request->validate([
            'batch_id'       => 'required|string|max:255',
            'f_video'    => 'nullable|string|max:255',
            'y_video'    => 'nullable|string|max:255',
            'z_video'    => 'nullable|string|max:255',
            'g_video'    => 'nullable|string|max:255',
            'title'      => 'required|string|max:255',
    
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['name','f_video','y_video','z_video','g_video','title','description']);

        // Replace Image
        if ($request->hasFile('image')) {
            // delete old file
            if ($education->image && File::exists(public_path($education->image))) {
                File::delete(public_path($education->image));
            }

            $fileName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/education'), $fileName);
            $data['image'] = 'uploads/education/' . $fileName;
        }

        $education->update($data);

        return redirect()->route('education.index')->with('success', 'Education Updated Successfully!');
    }

    // Delete record
    public function destroy(Education $education)
    {
        if ($education->image && File::exists(public_path($education->image))) {
            File::delete(public_path($education->image));
        }

        $education->delete();
        return redirect()->route('education.index')->with('success', 'Education Deleted Successfully!');
    }
}
