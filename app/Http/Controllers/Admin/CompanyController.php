<?php



namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
        public function index()
    {
        $companies = Company::latest()->paginate(10);
        return view('content.admin.companies.index', compact('companies'));
    }

    // Store new Company
    public function store(Request $request)
    {
        $data = $request->all();

        // Handle file uploads
        foreach (['logo', 'hero_img', 'about_img', 'image', 'video'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('companies', 'public');
            }
        }

        Company::create($data);

        return redirect()->route('companies.index')->with('success', 'Company created successfully!');
    }

    // Show edit form
    public function edit(Company $company)
    {
        return view('content.admin.companies.edit', compact('company'));
    }

    // Update existing Company
    public function update(Request $request, Company $Company)
    {
        $data = $request->all();

        foreach (['logo', 'hero_img', 'about_img', 'image', 'video'] as $field) {
            if ($request->hasFile($field)) {
                // Delete old file if exists
                if ($Company->$field && Storage::disk('public')->exists($Company->$field)) {
                    Storage::disk('public')->delete($Company->$field);
                }
                $data[$field] = $request->file($field)->store('companies', 'public');
            }
        }

        $Company->update($data);

        return redirect()->route('companies.index')->with('success', 'Company updated successfully!');
    }

    // Delete Company
    public function destroy(Company $Company)
    {
        foreach (['logo', 'hero_img', 'about_img', 'image', 'video'] as $field) {
            if ($Company->$field && Storage::disk('public')->exists($Company->$field)) {
                Storage::disk('public')->delete($Company->$field);
            }
        }

        $Company->delete();

        return redirect()->route('companies.index')->with('success', 'Company deleted successfully!');
    }
}
