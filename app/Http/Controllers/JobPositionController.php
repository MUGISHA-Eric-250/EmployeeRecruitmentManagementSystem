<?php

namespace App\Http\Controllers;

use App\Models\JobPosition;
use Illuminate\Http\Request;

class JobPositionController extends Controller
{
    public function index()
    {
        $jobPositions = JobPosition::all();
        return view('jobpositions.index', compact('jobPositions'));
    }
    
    public function create()
    {
        return view('jobpositions.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'position_name' => 'required|unique:job_positions',
            'department' => 'required',
            'required_qualifications' => 'required',
            'description' => 'required'
        ]);
        
        JobPosition::create($request->all());
        return redirect()->route('jobpositions.index')->with('success', 'Job Position created successfully');
    }
}
