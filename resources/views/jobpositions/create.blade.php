@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Add Job Position</div>
    <div class="card-body">
        <form method="POST" action="{{ route('jobpositions.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Position Name</label>
                <input type="text" name="position_name" class="form-control @error('position_name') is-invalid @enderror" required>
                @error('position_name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Department</label>
                <input type="text" name="department" class="form-control @error('department') is-invalid @enderror" required>
                @error('department')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Required Qualifications</label>
                <textarea name="required_qualifications" class="form-control @error('required_qualifications') is-invalid @enderror" rows="3" required></textarea>
                @error('required_qualifications')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" required></textarea>
                @error('description')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('jobpositions.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
