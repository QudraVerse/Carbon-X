@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('users.index') }}">Users</a>
        <x-arrow-icon />
        <span>Edit</span>
    </div>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <h3>Edit User</h3>

        <div class="node-input">
            <label>Name</label>
            <input type="text" name="name" value="{{ $user->name }}" required>
        </div>

        <div class="node-input">
            <label>Email</label>
            <input type="email" name="email" value="{{ $user->email }}" required>
        </div>

        <div class="node-input">
            <label>New Password (optional)</label>
            <input type="password" name="password">
        </div>

        <div class="node-input">
            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation">
        </div>

        <div class="node-input">
            <label>Super Admin?</label>
            <select name="super_user">
                <option value="0" @if(!$user->super_user) selected @endif>No</option>
                <option value="1" @if($user->super_user) selected @endif>Yes</option>
            </select>
        </div>

        <button type="submit" class="dashboard-main-button mt-4">
            <x-save-icon />
            <span>Update User</span>
        </button>
    </form>
</div>
@endsection
