<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    public function index()
    {
        $applicants = Applicant::all();
        return view('applicants.index', compact('applicants'));
    }
    
    public function create()
    {
        return view('applicants.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'applicant_names' => 'required|unique:applicants',
            'national_names' => 'required',
            'national_id' => 'required|unique:applicants',
            'email' => 'required|email|unique:applicants',
            'contact_number' => 'required',
            'application_date' => 'required|date'
        ]);
        
        Applicant::create($request->all());
        return redirect()->route('applicants.index')->with('success', 'Applicant created successfully');
    }
}
