<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DemoClass;
use Illuminate\Support\Facades\File;

class DemoClassController extends Controller
{
       // Show all democlasss
    public function index()
    {
        $democlasss = democlass::all();
        return view('content.admin.democlass.index', compact('democlasss'));
    }

    // Store new democlass
    public function store(Request $request)
    {
        $request->validate([
            'f_video'       => 'nullable|string|max:255',
         
            'y_video'    => 'nullable|string|max:255',
          
       
            'title'      => 'required|string|max:255',
    
           
        ]);

        $data = $request->only(['f_video','y_video','title']);

       

        democlass::create($data);

        return redirect()->route('democlass.index')->with('success', 'democlass Section Added!');
    }

    // Edit form
    public function edit(democlass $democlass)
    {
        return view('content.admin.democlass.edit', compact('democlass'));
    }

    // Update record
    public function update(Request $request, democlass $democlass)
    {
        $request->validate([
            'f_video'       => 'nullable|string|max:255',
            'y_video'    => 'nullable|string|max:255',
            'title'      => 'required|string',
    
        ]);

        $data = $request->only(['f_video','y_video','title']);

    

        $democlass->update($data);

        return redirect()->route('democlass.index')->with('success', 'democlass Updated Successfully!');
    }

    // Delete record
    public function destroy(democlass $democlass)
    {
    
        $democlass->delete();
        return redirect()->route('democlass.index')->with('success', 'democlass Deleted Successfully!');
    }
}
