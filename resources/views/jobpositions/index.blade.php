@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0" style="display: inline;">Job Positions</h5>
        <a href="{{ route('jobpositions.create') }}" class="btn btn-primary btn-sm float-end">Add Job Position</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Position Name</th>
                        <th>Department</th>
                        <th>Qualifications</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jobPositions as $job)
                        <tr>
                            <td>{{ $job->position_name }}</td>
                            <td>{{ $job->department }}</td>
                            <td>{{ $job->required_qualifications }}</td>
                            <td>{{ $job->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No job positions found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
