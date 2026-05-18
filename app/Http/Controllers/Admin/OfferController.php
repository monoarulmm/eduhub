<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\Batch;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::latest()->get();
        $batches = Batch::all();
        
        return view('content.admin.offers.index', compact('offers','batches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'batch_id'            => 'required|string|max:255',
            'description'      => 'required|string',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'duration_days'    => 'required|integer|min:0',
          
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('offers', 'public');
        }

        Offer::create([
            'title'            => $request->title,
            'batch_id'            => $request->batch_id,
            'description'      => $request->description,
            'image'            => $imagePath,
            'duration_days'    => $request->duration_days,
   
        ]);

        // ✅ একই পেজে redirect হবে (index page)
        return redirect()->route('offers.index')->with('success', 'Offer created successfully!');
    }

    public function edit(Offer $offer)
    {
         $batches = Batch::all();
        return view('content.admin.offers.edit', compact('offer','batches'));
    }

    public function update(Request $request, Offer $offer)
    {
         $request->validate([
            'title'            => 'required|string|max:255',
            'batch_id'            => 'required|string|max:255',
            'description'      => 'required|string',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'duration_days'    => 'required|integer|min:0',
          
        ]);

        if ($request->hasFile('image')) {
            if ($offer->image) {
                Storage::disk('public')->delete($offer->image);
            }
            $offer->image = $request->file('image')->store('offers', 'public');
        }

        $offer->title            = $request->title;
        $offer->batch_id            = $request->batch_id;
        $offer->description      = $request->description;
        $offer->duration_days    = $request->duration_days;

        $offer->save();

        return redirect()->route('offers.index')->with('success', 'Offer updated successfully!');
    }

    public function destroy(Offer $offer)
    {
        if ($offer->image) {
            Storage::disk('public')->delete($offer->image);
        }
        $offer->delete();

        return redirect()->route('offers.index')->with('success', 'Offer deleted successfully!');
    }








    
}
