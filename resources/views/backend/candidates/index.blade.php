@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('candidates.index') }}">Candidates</a>
    </div>

    {{-- Actions for the candidates table --}}
    <div class="dashboard-main-container-actions" style="display: flex; gap: 10px;">

        {{-- Main Button --}}
        <a class="dashboard-main-button" href="{{ route('candidates.create') }}">
            <x-add-icon />
            <span>Create New Candidate</span>
        </a>
                
        {{-- Export Button --}}
        <a class="dashboard-main-button" href="{{ route('candidates.export', request()->query()) }}">
            <x-eye-icon />
            <span>Export All</span>
        </a>
    </div>
    <form method="GET" action="{{ route('candidates.index') }}" class="filter-form">
        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" id="search" name="search" placeholder="Search by name or title..." value="{{ request('search') }}">
        </div>
    
        <div class="filter-group">
            <label for="per_page">Show</label>
            <select name="per_page" id="per_page" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                <option value="{{ $candidates->total() }}" {{ request('per_page') == $candidates->total() ? 'selected' : '' }}>All</option>
            </select>
        </div>
    
        <button type="submit" class="btn-apply">Apply</button>
    </form>

    {{-- Table --}}
    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User Name</th>
                <th>Title</th>
                <th>Location</th>
                <th>Experience</th>
                <th>Profile Photo</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($candidates as $candidate)
            <tr>
                <td>{{ $candidate->id }}</td>
                <td>{{ $candidate->user->name ?? 'N/A' }}</td>
                <td>{{ $candidate->title }}</td>
                <td>{{ $candidate->location }}</td>
                <td>{{ $candidate->experience_time }}</td>
                <td>
                    @if($candidate->profile_photo)
                        <img src="{{ asset('storage/app/public/' . $candidate->profile_photo) }}" alt="Profile" style="height: 40px; border-radius: 50%;">
                    @else
                        No image
                    @endif
                </td>
                <td class="dashboard-main-table-actions">
                    <a href="{{ route('candidates.edit', $candidate->id) }}">
                        <button class="dashboard-icon-button action-edit">
                            <x-edit-icon />
                        </button>
                    </a>
                    <form id="deleteForm{{ $candidate->id }}" action="{{ route('candidates.destroy', $candidate->id) }}" method="POST" style="display: inline;">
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
