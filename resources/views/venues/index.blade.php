@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Manage Venues</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="mb-3">
        <a href="{{ route('venues.create') }}" class="btn btn-primary">Add Venue</a>
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Location</th>
                <th>Capacity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($venues as $venue)
                <tr>
                    <td>{{ $venue->name }}</td>
                    <td>{{ $venue->location }}</td>
                    <td>{{ $venue->capacity }}</td>
                    <td>
                        <a href="{{ route('venues.edit', $venue->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('venues.destroy', $venue->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete this venue?')" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">No venues found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
