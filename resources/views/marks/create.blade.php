@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Add Mark</div>
    <div class="card-body">
        <form method="POST" action="{{ route('marks.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Applicant Name</label>
                <select name="applicant_names" class="form-control @error('applicant_names') is-invalid @enderror" required>
                    <option value="">Select Applicant</option>
                    @foreach($applicants as $applicant)
                        <option value="{{ $applicant->applicant_names }}">{{ $applicant->applicant_names }}</option>
                    @endforeach
                </select>
                @error('applicant_names')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Job Position</label>
                <select name="position_names" class="form-control @error('position_names') is-invalid @enderror" required>
                    <option value="">Select Position</option>
                    @foreach($jobPositions as $position)
                        <option value="{{ $position->position_name }}">{{ $position->position_name }}</option>
                    @endforeach
                </select>
                @error('position_names')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Score (0-100)</label>
                <input type="number" name="score" class="form-control @error('score') is-invalid @enderror" min="0" max="100" required>
                @error('score')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('marks.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
