@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('likes.index') }}">Likes</a>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="alert alert-success" style="margin: 1rem 0; padding: 1rem; background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; border-radius: 5px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Actions 
    <div class="dashboard-main-container-actions" >
        <a class="dashboard-main-button" href="{{ route('likes.create') }}" >
            <x-add-icon />
            <span>Add New Like</span>
        </a>
    </div>--}}

    {{-- Table --}}
    <table class="dashboard-main-container-table">
        <thead>
            <tr>
            <th>Candidate</th>
            <th>Mission Title</th>
            <th>Recruiter</th>
            <th>Company</th>
            <th>Who Liked</th>
       {{-- <th>Actions</th>--}}
            </tr>
        </thead>
        <tbody>
            @foreach($likes as $like)
            <tr>
                <td>{{ $like->userrr->name ?? 'N/A' }}</td>
                <td>{{ $like->mission->title ?? 'N/A' }}</td>
                <td>{{ $like->mission->recruiter->user->name ?? 'N/A' }}</td>
                <td>
                    @if($like->mission->recruiter->company_photo)
                        <img src="{{ asset('storage/app/public/' . $like->mission->recruiter->company->logo) }}" alt="Company Photo" style="height: 40px; border-radius: 50%; vertical-align: middle; margin-right: 8px;">
                    @else
                        <img src="https://img.icons8.com/ios-filled/100/company.png" alt="Default Company Icon" style="height: 40px; border-radius: 50%; vertical-align: middle; margin-right: 8px;">
                    @endif
                    <a href="#" style="vertical-align: middle;">{{ $like->mission->recruiter->company->company_name ?? 'N/A' }}</a>
                </td>
                <td>{{ ucfirst($like->type) }}</td>
                <td class="dashboard-main-table-actions">
                    {{-- Edit Button 
                    <a href="{{ route('likes.edit', $like->id) }}">
                        <button class="dashboard-icon-button action-edit" {{ $like->some_condition_to_disable ? 'disabled' : '' }}>
                            <x-edit-icon />
                        </button>
                    </a>--}}

                    {{-- Delete Button 
                    <form id="deleteForm{{ $like->id }}" action="{{ route('likes.destroy', $like->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button class="dashboard-icon-button action-delete" {{ $like->some_condition_to_disable ? 'disabled' : '' }}>
                            <x-trash-icon />
                        </button>
                    </form>--}}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
