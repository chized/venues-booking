@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Add User</h2>
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Privilege</label>
            <select name="privilege" class="form-select" required>
                <option value="1">Super Admin</option>
                <option value="2">Support Admin</option>
                <option value="3">User</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Save User</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
