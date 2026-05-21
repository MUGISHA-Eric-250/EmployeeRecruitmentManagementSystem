<?php

namespace App\Http\Controllers;

use App\Models\Mark;
use App\Models\JobPosition;
use App\Models\Applicant;
use Illuminate\Http\Request;

class MarkController extends Controller
{
    public function index()
    {
        $marks = Mark::with(['applicant', 'jobPosition'])->get();
        return view('marks.index', compact('marks'));
    }
    
    public function create()
    {
        $jobPositions = JobPosition::all();
        $applicants = Applicant::all();
        return view('marks.create', compact('jobPositions', 'applicants'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'applicant_names' => 'required',
            'position_names' => 'required',
            'score' => 'required|integer|min:0|max:100'
        ]);
        
        Mark::create($request->all());
        return redirect()->route('marks.index')->with('success', 'Mark created successfully');
    }
    
    public function edit($id)
    {
        $mark = Mark::findOrFail($id);
        $jobPositions = JobPosition::all();
        $applicants = Applicant::all();
        return view('marks.edit', compact('mark', 'jobPositions', 'applicants'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'score' => 'required|integer|min:0|max:100'
        ]);
        
        $mark = Mark::findOrFail($id);
        $mark->update($request->only(['applicant_names', 'position_names', 'score']));
        return redirect()->route('marks.index')->with('success', 'Mark updated successfully');
    }
    
    public function destroy($id)
    {
        $mark = Mark::findOrFail($id);
        $mark->delete();
        return redirect()->route('marks.index')->with('success', 'Mark deleted successfully');
    }
}
