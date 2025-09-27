@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Welcome, {{ auth()->user()->name }}!</h2>
    <p>Select an action below based on your access level.</p>

    <div class="row">
        @if(auth()->user()->privilege == 1)
            <div class="col-md-4 mb-3">
                <a href="{{ route('users.index') }}" class="btn btn-primary w-100">
                    Manage Users
                </a>
            </div>
        @endif

        @if(auth()->user()->privilege == 1 || auth()->user()->privilege == 2)
            <div class="col-md-4 mb-3">
                <a href="{{ route('venues.index') }}" class="btn btn-info w-100">
                    Manage Venues
                </a>
            </div>
        @endif

        <div class="col-md-4 mb-3">
            <a href="{{ route('bookings.index') }}" class="btn btn-success w-100">
                Manage Bookings
            </a>
        </div>
    </div>
</div>
@endsection
