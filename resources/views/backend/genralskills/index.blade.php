@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('genralskills.index') }}">General Skills</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="dashboard-main-container-actions">
        <a class="dashboard-main-button" href="{{ route('genralskills.create') }}">
            <x-add-icon />
            <span>Create New Skill</span>
        </a>
    </div>

    <form method="GET" action="{{ route('genralskills.index') }}" class="filter-form">
        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name">
        </div>

        <div class="filter-group">
            <label>Show</label>
            <select name="per_page" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                <option value="{{ $genralskills->total() }}" {{ request('per_page') == $genralskills->total() ? 'selected' : '' }}>All</option>
            </select>
        </div>

        <button type="submit" class="btn-apply">Apply</button>
    </form>

    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>EN</th>
                <th>FR</th>
                <th>AR</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($genralskills as $skill)
                <tr>
                    <td>{{ $skill->id }}</td>
                    <td>{{ $skill->name }}</td>
                    <td>{{ str_replace('_', ' ', $skill->category) }}</td>
                    <td>{{ $skill->en }}</td>
                    <td>{{ $skill->fr }}</td>
                    <td>{{ $skill->ar }}</td>
                    <td class="dashboard-main-table-actions">
                        <a href="{{ route('genralskills.edit', $skill->id) }}">
                            <button class="dashboard-icon-button action-edit"><x-edit-icon /></button>
                        </a>
                        <form method="POST" action="{{ route('genralskills.destroy', $skill->id) }}" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="dashboard-icon-button action-delete"><x-trash-icon /></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
