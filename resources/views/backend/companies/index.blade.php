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
    <div class="dashboard-main-container-actions">
        <a class="dashboard-main-button" href="{{ route('companies.create') }}">
            <x-add-icon />
            <span>Create New Company</span>
        </a>
    </div>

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
                        <img src="{{ asset('storage/' . $company->logo) }}" style="height: 40px; border-radius: 50%;">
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
