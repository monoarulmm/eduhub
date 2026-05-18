<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Studentadmit;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{


      public function index()
    {
        $users = User::orderBy('id', 'desc')->get();
          
   


        return view('content.admin.users.index', compact('users'));
    }


    public function create()
    {
         // Not Yet Registered / Logged-in Students
         $notLoggedInStudents = Studentadmit::whereDoesntHave('user')
        ->orderBy('name')
        ->get();

    // Not Yet Registered / Logged-in Staff
    $notLoggedInStaff = Member::whereDoesntHave('user')
        ->orderBy('name')
        ->get();
        return view('content.admin.users.create',compact('notLoggedInStaff','notLoggedInStudents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:student,teacher',
            'student_id' => 'nullable|unique:users',
            'teacher_id' => 'nullable|unique:users',
        ]);
 // Auto password generate based on ID
    if ($data['role'] === 'student') {
        $data['password'] = bcrypt($data['student_id'] . '@123');
    } else {
        $data['password'] = bcrypt($data['teacher_id'] . '@123');
    }

    $user = User::create($data);

        return redirect()->back()->with('success', 'User added successfully!');
    }

public function destroy($id)
{
    $user = User::findOrFail($id);

    // Safe authentication check
   $loggedInUser = Auth::user();

    if ($loggedInUser && $loggedInUser->id == $user->id) {
        return back()->with('error', 'You cannot delete your own account!');
    }

    $user->delete();

    return back()->with('success', 'User deleted successfully!');
}

    


}
