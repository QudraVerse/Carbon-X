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
    <div class="dashboard-main-container-actions" style="display: flex; gap: 10px;">
        <a class="dashboard-main-button" href="{{ route('users.create') }}">
            <x-add-icon />
            <span>Create New User</span>
        </a>
        <a class="dashboard-main-button" href="{{ route('users.export', request()->query()) }}">
            <x-eye-icon />
            <span>Export Users</span>
        </a>

    </div>
    <form method="GET" action="{{ route('users.index') }}" class="filter-form" style="margin-bottom: 1rem; display: flex; gap: 1rem; align-items: center;">
        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Name or Email">
        </div>
    
        <div class="filter-group">
            <label for="per_page">Show</label>
            <select name="per_page" id="per_page" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                <option value="{{ $users->total() }}" {{ request('per_page') == $users->total() ? 'selected' : '' }}>All</option>
            </select>
        </div>
    
        <button type="submit" class="btn-apply">Apply</button>
    </form>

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
