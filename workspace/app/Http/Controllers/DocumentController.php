<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        // Mock data for now, eventually will fetch from database
        return view('documents.index');
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_id' => 'required', // In real app: exists:companies,id
            'file' => 'required|file|max:10240', // 10MB limit
        ]);

        // Logic to save document will go here

        return redirect()->route('documents.index')->with('success', 'Document archived successfully');
    }
}
