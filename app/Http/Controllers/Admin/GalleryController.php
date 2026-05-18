<?php

namespace App\Http\Controllers\Admin;

use App\Models\gallery;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // 🔹 Show gallery + courses list
    public function index()
    {
        $images = Gallery::with('course')->get();
        $courses = Course::all();

        return view('content.admin.gallery.index', compact('images', 'courses'));
    }

    // 🔹 Store images with course_id
    public function store(Request $request)
    {
        $request->validate([
            'images.*'  => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'course_id' => 'required|exists:courses,id',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('gallery', 'public');
                Gallery::create([
                    'image'     => $path,
                    'course_id' => $request->course_id,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Images uploaded successfully for the selected course!');
    }

    // 🔹 Update image and optionally course_id
    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'course_id' => 'required|exists:courses,id',
        ]);

        // Update course_id
        $gallery->course_id = $request->course_id;

        // Replace image if uploaded
        if ($request->hasFile('image')) {
            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }
            $gallery->image = $request->file('image')->store('gallery', 'public');
        }

        $gallery->save();

        return redirect()->back()->with('success', 'Gallery image updated successfully!');
    }

    // 🔹 Delete image by course_id
    public function destroy(Gallery $gallery)
    {
        if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect()->back()->with('success', 'Image deleted successfully!');
    }

    // 🔹 (Optional) Delete all images by course_id
    public function destroyByCourse($course_id)
    {
        $images = Gallery::where('course_id', $course_id)->get();

        foreach ($images as $image) {
            if ($image->image && Storage::disk('public')->exists($image->image)) {
                Storage::disk('public')->delete($image->image);
            }
            $image->delete();
        }

        return redirect()->back()->with('success', 'All images for this course deleted successfully!');
    }
}
