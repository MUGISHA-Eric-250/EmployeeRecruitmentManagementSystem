@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0" style="display: inline;">Marks</h5>
        <a href="{{ route('marks.create') }}" class="btn btn-primary btn-sm float-end">Add Mark</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Applicant</th>
                        <th>Position</th>
                        <th>Score</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($marks as $mark)
                        <tr>
                            <td>{{ $mark->applicant_names }}</td>
                            <td>{{ $mark->position_names }}</td>
                            <td>{{ $mark->score }}</td>
                            <td>
                                <a href="{{ route('marks.edit', $mark->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form method="POST" action="{{ route('marks.destroy', $mark->id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No marks found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
