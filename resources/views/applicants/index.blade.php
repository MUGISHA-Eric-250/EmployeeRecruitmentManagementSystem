@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0" style="display: inline;">Applicants</h5>
        <a href="{{ route('applicants.create') }}" class="btn btn-primary btn-sm float-end">Add Applicant</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>National Name</th>
                        <th>National ID</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Application Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applicants as $applicant)
                        <tr>
                            <td>{{ $applicant->applicant_names }}</td>
                            <td>{{ $applicant->national_names }}</td>
                            <td>{{ $applicant->national_id }}</td>
                            <td>{{ $applicant->email }}</td>
                            <td>{{ $applicant->contact_number }}</td>
                            <td>{{ $applicant->application_date }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No applicants found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
