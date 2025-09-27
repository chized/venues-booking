@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Add Venue</h2>
    <form method="POST" action="{{ route('venues.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Venue Name</label>
            <input type="text" name="name" value="{{ old('name') }}" 
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" value="{{ old('location') }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Capacity</label>
            <input type="number" name="capacity" value="{{ old('capacity') }}" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save Venue</button>
        <a href="{{ route('venues.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
