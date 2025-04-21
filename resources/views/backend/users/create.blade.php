@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('users.index') }}">Users</a>
        <x-arrow-icon />
        <span>Create</span>
    </div>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <h3>Create New User</h3>

        <div class="node-input">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="node-input">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="node-input">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="node-input">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <div class="node-input">
            <label>Super Admin?</label>
            <select name="super_user">
                <option value="0">No</option>
                <option value="1">Yes</option>
            </select>
        </div>

        <button type="submit" class="dashboard-main-button mt-4">
            <x-save-icon />
            <span>Save User</span>
        </button>
    </form>
</div>
@endsection
