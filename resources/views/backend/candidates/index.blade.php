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
    <div class="dashboard-main-container-actions">

        {{-- Main Button --}}
        <a class="dashboard-main-button" href="{{ route('candidates.create') }}">
            <x-add-icon />
            <span>Create New Candidate</span>
        </a>
    </div>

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
