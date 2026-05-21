@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">DAB Enterprise LTD - Recruitment Report</h2>
    
    @forelse($jobPositions as $job)
        <div class="card mt-3">
            <div class="card-header bg-primary text-white">
                <strong>{{ $job->position_name }}</strong> - Department: {{ $job->department }}
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Applicant Name</th>
                                <th>Phone Number</th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($job->marks as $mark)
                                <tr>
                                    <td>{{ $mark->applicant_names }}</td>
                                    <td>{{ $mark->applicant->contact_number ?? 'N/A' }}</td>
                                    <td>{{ $mark->score }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No applicants for this position</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if(isset($highestScores[$job->position_name]))
                    <div class="alert alert-success mt-3 mb-0">
                        <strong>Highest Score:</strong> {{ $highestScores[$job->position_name]->applicant_names }} with {{ $highestScores[$job->position_name]->score }} points
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">No job positions found</div>
    @endforelse
</div>
@endsection
