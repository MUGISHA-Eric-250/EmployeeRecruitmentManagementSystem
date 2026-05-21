<?php

namespace App\Http\Controllers;

use App\Models\JobPosition;
use App\Models\Mark;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $jobPositions = JobPosition::with(['marks.applicant'])->get();
        
        $highestScores = [];
        foreach ($jobPositions as $job) {
            $highestScore = Mark::where('position_names', $job->position_name)
                ->orderBy('score', 'desc')
                ->first();
            
            if ($highestScore) {
                $highestScores[$job->position_name] = $highestScore;
            }
        }
        
        return view('reports.index', compact('jobPositions', 'highestScores'));
    }
}
