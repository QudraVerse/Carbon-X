@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('recruiters.index') }}">Recruiters</a>
    </div>
    {{-- Flash Message --}}
    @if (session('success'))
        <div class="alert alert-success" style="margin: 1rem 0; padding: 1rem; background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; border-radius: 5px;">
            {{ session('success') }}
        </div>
    @endif
    {{-- Actions for the recruiters table --}}
    <div class="dashboard-main-container-actions" style="display: flex; gap: 10px;">
        {{-- Main Button --}}
        <a class="dashboard-main-button" href="{{ route('recruiters.create') }}">
            <x-add-icon />
            <span>Create New Recruiter</span>
        </a>
        
        <a class="dashboard-main-button" href="{{ route('recruiters.export', request()->all()) }}">
            <x-eye-icon />
            <span>Export CSV</span>
        </a>

    </div>
    <form method="GET" action="{{ route('recruiters.index') }}" class="filter-form">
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
                <option value="{{ $recruiters->total() }}" {{ request('per_page') == $recruiters->total() ? 'selected' : '' }}>All</option>
            </select>
        </div>
    
        <button type="submit" class="btn-apply">Apply</button>
    </form>

    {{-- Table --}}
    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Location</th>
                <th>Company</th>
                <th>Last Login</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recruiters as $recruiter)
            <tr>
                <td>{{ $recruiter->id  ?? 'N/A' }}</td>
                <td>{{ $recruiter->user->name}}</td>
                <td>{{ $recruiter->location }}</td>
                <td>
                    @if($recruiter->company->logo)
                        <img src="{{ asset('storage/app/public/' . $recruiter->company->logo) }}" alt="Company Photo" style="height: 40px; border-radius: 50%; vertical-align: middle; margin-right: 8px;">
                    @else
                        <img src="https://img.icons8.com/ios-filled/100/company.png" alt="Default Company Icon" style="height: 40px; border-radius: 50%; vertical-align: middle; margin-right: 8px;">
                    @endif
                    <a href="#" style="vertical-align: middle;">{{ $recruiter->company->company_name }}</a>
                </td>

                <td>{{ $recruiter->last_login }}</td>
                <td class="dashboard-main-table-actions">
                    <a href="{{ route('recruiters.edit', $recruiter->id) }}">
                        <button class="dashboard-icon-button action-edit">
                            <x-edit-icon />
                        </button>
                    </a>
                    <form id="deleteForm{{ $recruiter->id }}" action="{{ route('recruiters.destroy', $recruiter->id) }}" method="POST" style="display: inline;">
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
