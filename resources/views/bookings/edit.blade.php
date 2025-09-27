@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Booking</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($errors->has('time'))
        <div class="alert alert-danger">
            {{ $errors->first('time') }}
        </div>
    @endif

    <form method="POST" action="{{ route('bookings.update', $booking->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Venue</label>
            <select name="venue_id" class="form-select" required>
                @foreach($venues as $venue)
                    <option value="{{ $venue->id }}" {{ $venue->id == $booking->venue_id ? 'selected' : '' }}>
                        {{ $venue->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Time</label>
            <input type="text"
                   name="start_time"
                   class="form-control flatpickr-datetime"
                   value="{{ old('start_time', $booking->start_time) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">End Time</label>
            <input type="text"
                   name="end_time"
                   class="form-control flatpickr-datetime"
                   value="{{ old('end_time', $booking->end_time) }}"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">Update Booking</button>
        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
