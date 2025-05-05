@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('missions.index') }}">Missions</a>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="alert alert-success" style="margin: 1rem 0; padding: 1rem; background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; border-radius: 5px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Actions --}}
    <div class="dashboard-main-container-actions" style="display: flex; gap: 10px;">
        <a class="dashboard-main-button" href="{{ route('missions.create') }}">
            <x-add-icon />
            <span>Create New Mission</span>
        </a>
        <a class="dashboard-main-button" href="{{ route('missions.export', request()->query()) }}">
            <x-eye-icon />
            <span>Export CSV</span>
        </a>

    </div>
    <form method="GET" action="{{ route('missions.index') }}" class="filter-form" style="margin-bottom: 1rem; display: flex; gap: 1rem; align-items: center;">
        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Search title or description">
        </div>
    
        <div class="filter-group">
            <label for="per_page">Show</label>
            <select name="per_page" id="per_page" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                <option value="{{ $missions->total() }}" {{ request('per_page') == $missions->total() ? 'selected' : '' }}>All</option>
            </select>
        </div>
    
        <button type="submit" class="btn-apply">Apply</button>
    </form>

    {{-- Table --}}
    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Recruiter</th>
                <th>Company</th>
                <th>Start Date</th>
                <th>Multiple Hires</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($missions as $mission)
            <tr>
                <td>{{ $mission->id }}</td>
                <td>{{ $mission->title }}</td>
                <td>{{ Str::limit($mission->description, 50) }}</td>
                <td>
                    @if($mission->recruiter && $mission->recruiter->user)
                        {{ $mission->recruiter->user->name }}
                    @else
                        <span style="color: #ccc;">No Recruiter</span>
                    @endif
                </td>
                <td>
                    @if($mission->recruiter->company->logo)
                        <img src="{{ asset('storage/app/public/' . $mission->recruiter->company->logo) }}" alt="Company Photo" style="height: 40px; border-radius: 50%; vertical-align: middle; margin-right: 8px;">
                    @else
                        <img src="https://img.icons8.com/ios-filled/100/company.png" alt="Default Company Icon" style="height: 40px; border-radius: 50%; vertical-align: middle; margin-right: 8px;">
                    @endif
                    <a href="#" style="vertical-align: middle;">{{ $mission->recruiter->company->company_name }}</a>
                </td>
                <td>{{ $mission->date_debut }}</td>
                <td>{{ $mission->multipleHires ? 'Yes' : 'No' }}</td>
                <td class="dashboard-main-table-actions">
                    <a href="{{ route('missions.edit', $mission->id) }}">
                        <button class="dashboard-icon-button action-edit">
                            <x-edit-icon />
                        </button>
                    </a>
                    <form id="deleteForm{{ $mission->id }}" action="{{ route('missions.destroy', $mission->id) }}" method="POST" style="display: inline;">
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
