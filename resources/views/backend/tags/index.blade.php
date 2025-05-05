@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('tags.index') }}">Tags</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
    @endif

    <div class="dashboard-main-container-actions" style="display: flex; gap: 10px;">
        <a class="dashboard-main-button" href="{{ route('tags.create') }}">
            <x-add-icon />
            <span>Create New Tag</span>
        </a>
        <a class="dashboard-main-button" href="{{ route('tags.export', request()->query()) }}">
            <x-eye-icon />
            <span>Export CSV</span>
        </a>

    </div>

    <form method="GET" action="{{ route('tags.index') }}" class="filter-form">
        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" id="search" name="search" placeholder="Search by tag name..." value="{{ request('search') }}">
        </div>

        <div class="filter-group">
            <label for="per_page">Show</label>
            <select name="per_page" id="per_page" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                <option value="{{ $tags->total() }}" {{ request('per_page') == $tags->total() ? 'selected' : '' }}>All</option>
            </select>
        </div>

        <button type="submit" class="btn-apply">Apply</button>
    </form>

    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tag Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tags as $tag)
            <tr>
                <td>{{ $tag->id }}</td>
                <td>{{ $tag->name }}</td>
                <td class="dashboard-main-table-actions">
                    <a href="{{ route('tags.edit', $tag->id) }}">
                        <button class="dashboard-icon-button action-edit">
                            <x-edit-icon />
                        </button>
                    </a>
                    <form action="{{ route('tags.destroy', $tag->id) }}" method="POST" style="display:inline;">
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
