<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    // Display Add Member Form + List on same page
    public function index()
    {
        $members = Member::all();
        return view('content.admin.member.index', compact('members'));
    }

  public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'title' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'facebook' => 'nullable|url',
    ]);

    // 🔹 Take request data first
    $data = $request->only([
        'name', 'title', 'description',
        'facebook'
    ]);

    // 🔹 Auto-generate Teacher ID
    $lastTeacher = Member::orderBy('id', 'desc')->first();
    $nextId = $lastTeacher ? $lastTeacher->id + 100 : 100;
    $data['th_id'] = "HEA-TH" . $nextId;

    // 🔹 Image Upload
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('members', 'public');
    }

    // 🔹 Store Member
    $member = Member::create($data);

    // 🔹 Add teacher_id to teacher_ids table
    \App\Models\TeacherId::create([
        'teacher_id' => $data['th_id'],
    ]);

    return redirect()->route('members.index')->with('success', 'Member Added Successfully! ID: '.$data['th_id']);
}


    // Show edit form
    public function edit(Member $member)
    {
        return view('content.admin.member.edit', compact('member'));
    }

    // Update existing member
    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
         
  
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'facebook' => 'nullable|url',
    
        ]);

        $member->update($request->only([
            'name', 'title', 'description',
            'facebook', 
        ]));

        if ($request->hasFile('image')) {
            if ($member->image && Storage::disk('public')->exists($member->image)) {
                Storage::disk('public')->delete($member->image);
            }
            $member->image = $request->file('image')->store('members', 'public');
            $member->save();
        }

        return redirect()->route('members.index')->with('success', 'Member Updated Successfully!');
    }

    // Delete member
    public function destroy(Member $member)
    {
        if ($member->image && Storage::disk('public')->exists($member->image)) {
            Storage::disk('public')->delete($member->image);
        }

           // 🔹 Delete corresponding teacher_id from TeacherId table
        \App\Models\TeacherId::where('teacher_id', $member->th_id)->delete();

      // 🔹 Delete the member itself
       $member->delete();

   

        return redirect()->route('members.index')->with('success', 'Member Deleted Successfully!');
    }
}
