<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Publication;
use App\Models\Company;
use Illuminate\Support\Facades\Storage;

class PublicationController extends Controller
{
    // Show all publications
    public function index()
    {
        $publications = Publication::latest()->paginate(10);
        return view('content.admin.publications.index', compact('publications'));
    }

   
    // Store new publication
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['title', 'price', 'description']);

        // Image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('publications', 'public');
        }

        Publication::create($data);

        return redirect()->route('publications.index')
            ->with('success', 'Publication created successfully.');
    }

    // Show edit form
    public function edit(Publication $publication)
    {
        return view('content.admin.publications.edit', compact('publication'));
    }

    // Update publication
    public function update(Request $request, Publication $publication)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['title', 'price', 'description']);

        // Replace image if new uploaded
        if ($request->hasFile('image')) {
            if ($publication->image && Storage::disk('public')->exists($publication->image)) {
                Storage::disk('public')->delete($publication->image);
            }
            $data['image'] = $request->file('image')->store('publications', 'public');
        }

        $publication->update($data);

        return redirect()->route('publications.index')
            ->with('success', 'Publication updated successfully.');
    }

    // Delete publication
    public function destroy(Publication $publication)
    {
        if ($publication->image && Storage::disk('public')->exists($publication->image)) {
            Storage::disk('public')->delete($publication->image);
        }

        $publication->delete();

        return redirect()->route('publications.index')
            ->with('success', 'Publication deleted successfully.');
    }


public function show(Publication $publication)
{
    // Company info
    $page = Company::latest()->first();
      // Latest publications
    $latestPublication = Publication::latest()->take(10)->get();

    // eager load comments + replies
    $publication->load('comments.replies');

    return view('content.user.pages.publication_details', compact(
        'publication',
        'latestPublication'
    ));

}

 
}
