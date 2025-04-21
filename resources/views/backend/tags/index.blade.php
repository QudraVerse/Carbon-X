@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('industry.index') }}">Industries</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="dashboard-main-container-actions">
        <a class="dashboard-main-button" href="{{ route('industry.create') }}">
            <x-add-icon />
            <span>Create New Industry</span>
        </a>
    </div>

    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>           
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($industries as $industry)
            <tr>
                <td>{{ $industry->id }}</td>
                <td>{{ $industry->name }}</td>
                <td>
                    <a href="{{ route('industry.edit', $industry->id) }}">
                        <button class="dashboard-icon-button action-edit"><x-edit-icon /></button>
                    </a>
                    <form action="{{ route('industry.destroy', $industry->id) }}" method="POST" style="display:inline;">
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
