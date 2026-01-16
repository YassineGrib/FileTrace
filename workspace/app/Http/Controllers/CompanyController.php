<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Company;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::withCount(['subsidiaries', 'documents'])->latest()->get();
        return view('companies.index', compact('companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Company::create($validated);

        return redirect()->route('companies.index')->with('success', 'Company created successfully');
    }
}
