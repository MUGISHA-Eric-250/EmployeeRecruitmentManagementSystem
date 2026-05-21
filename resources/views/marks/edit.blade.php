@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Edit Mark</div>
    <div class="card-body">
        <form method="POST" action="{{ route('marks.update', $mark->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Applicant Name</label>
                <select name="applicant_names" class="form-control @error('applicant_names') is-invalid @enderror" required>
                    @foreach($applicants as $applicant)
                        <option value="{{ $applicant->applicant_names }}" {{ $applicant->applicant_names == $mark->applicant_names ? 'selected' : '' }}>
                            {{ $applicant->applicant_names }}
                        </option>
                    @endforeach
                </select>
                @error('applicant_names')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Job Position</label>
                <select name="position_names" class="form-control @error('position_names') is-invalid @enderror" required>
                    @foreach($jobPositions as $position)
                        <option value="{{ $position->position_name }}" {{ $position->position_name == $mark->position_names ? 'selected' : '' }}>
                            {{ $position->position_name }}
                        </option>
                    @endforeach
                </select>
                @error('position_names')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Score (0-100)</label>
                <input type="number" name="score" class="form-control @error('score') is-invalid @enderror" min="0" max="100" value="{{ $mark->score }}" required>
                @error('score')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('marks.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
