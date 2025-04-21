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

    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>           
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($skills as $skill)
            <tr>
                <td>{{ $skill->id }}</td>
                <td>{{ $skill->name }}</td>
                <td>
                    <a href="{{ route('genralskills.edit', $skill->id) }}">
                        <button class="dashboard-icon-button action-edit"><x-edit-icon /></button>
                    </a>
                    <form action="{{ route('genralskills.destroy', $skill->id) }}" method="POST" style="display:inline;">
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
