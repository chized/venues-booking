@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>My Bookings</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="mb-3">
        <a href="{{ route('bookings.create') }}" class="btn btn-primary">New Booking</a>
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Venue</th>
                <th>Start Time</th>
                <th>End Time</th>
                @if(auth()->user()->privilege != 3)
                    <th>User</th>
                @endif
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td>{{ $booking->venue->name }}</td>
                    <td>{{ $booking->start_time }}</td>
                    <td>{{ $booking->end_time }}</td>
                    @if(auth()->user()->privilege != 3)
                        <td>{{ $booking->user->name ?? 'N/A' }}</td>
                    @endif
                    <td>
                        <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete this booking?')" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No bookings found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
