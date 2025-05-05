@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('companies.index') }}">Companies</a>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Actions --}}
    <div class="dashboard-main-container-actions" style="display: flex; gap: 10px;">
        <a class="dashboard-main-button" href="{{ route('companies.create') }}">
            <x-add-icon />
            <span>Create New Company</span>
        </a>
        
        <a class="dashboard-main-button" href="{{ route('companies.export', request()->query()) }}">
            <x-eye-icon />
            <span>Export CSV</span>
        </a>

    </div>
    {{-- Search and Per Page Selector --}}
    <form method="GET" action="{{ route('companies.index') }}" class="filter-form" style="margin-bottom: 1rem; display: flex; gap: 1rem; align-items: center;">
        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Search by name or industry">
        </div>

        <div class="filter-group">
            <label for="per_page">Show</label>
            <select name="per_page" id="per_page" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                <option value="{{ $companies->total() }}" {{ request('per_page') == $companies->total() ? 'selected' : '' }}>All</option>
            </select>
        </div>

        <button type="submit" class="btn-apply">Apply</button>
    </form>

    {{-- Table --}}
    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Logo</th>
                <th>Name</th>           
                <th>Industry</th>
                <th>description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($companies as $company)
            <tr>
                <td>{{ $company->id }}</td>
                <td>
                    @if($company->logo)
                        <img src="{{ asset('storage/app/public/' . $company->logo) }}" style="height: 40px; border-radius: 50%;">
                    @else
                        <img src="https://img.icons8.com/ios-filled/100/company.png" style="height: 40px;">
                    @endif
                </td>
                <td>{{ $company->company_name }}</td>
                <td>{{ $company->industry }}</td>
                <td>{{ $company->description }}</td>
                <td>
                    <a href="{{ route('companies.edit', $company->id) }}">
                        <button class="dashboard-icon-button action-edit"><x-edit-icon /></button>
                    </a>
                    <form action="{{ route('companies.destroy', $company->id) }}" method="POST" style="display:inline;">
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
