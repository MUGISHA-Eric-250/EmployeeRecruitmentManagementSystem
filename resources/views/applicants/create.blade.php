@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Add Applicant</div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('applicants.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Applicant Names</label>
                <input type="text" name="applicant_names" class="form-control @error('applicant_names') is-invalid @enderror" value="{{ old('applicant_names') }}" required>
                @error('applicant_names')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">National Names</label>
                <input type="text" name="national_names" class="form-control @error('national_names') is-invalid @enderror" value="{{ old('national_names') }}" required>
                @error('national_names')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">National ID</label>
                <input type="text" name="national_id" class="form-control @error('national_id') is-invalid @enderror" value="{{ old('national_id') }}" required>
                @error('national_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Contact Number</label>
                <input type="text" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror" value="{{ old('contact_number') }}" required>
                @error('contact_number')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Application Date</label>
                <input type="date" name="application_date" class="form-control @error('application_date') is-invalid @enderror" value="{{ old('application_date') }}" required>
                @error('application_date')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('applicants.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
