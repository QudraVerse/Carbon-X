@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('users.index') }}">Users</a>
    </div>
    @if (session('success'))
        <div class="alert alert-success" style="margin: 1rem 0; padding: 1rem; background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; border-radius: 5px;">
            {{ session('success') }}
        </div>
    @endif
    <div class="dashboard-main-container-actions">
        <a class="dashboard-main-button" href="{{ route('users.create') }}">
            <x-add-icon />
            <span>Create New User</span>
        </a>
    </div>

    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Super Admin</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->super_user ? 'Yes' : 'No' }}</td>
                <td class="dashboard-main-table-actions">
                    <a href="{{ route('users.edit', $user->id) }}">
                        <button class="dashboard-icon-button action-edit">
                            <x-edit-icon />
                        </button>
                    </a>
                    <form id="deleteForm{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button class="dashboard-icon-button action-delete">
                            <x-trash-icon />
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
