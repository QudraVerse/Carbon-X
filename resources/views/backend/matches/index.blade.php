@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('matches.index') }}">Matches</a>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="alert alert-success" style="margin: 1rem 0; padding: 1rem; background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; border-radius: 5px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>Candidate</th>
                <th>Mission Title</th>
                <th>Recruiter</th>
                <th>Company</th>
                <th>Match Time</th>
            {{-- <th>Actions</th>--}}
            </tr>
        </thead>
        <tbody>
            @foreach($matches as $match)
            <tr>
                <td>{{ $match->userrr->name ?? 'N/A' }}</td>
                <td>{{ $match->mission->title ?? 'N/A' }}</td>
                <td>{{ $match->mission->recruiter->user->name ?? 'N/A' }}</td>
                <td>
                    @if($match->mission->recruiter->company->logo)
                        <img src="{{ asset('storage/app/public/' . $match->mission->recruiter->company->logo) }}" alt="Company Photo" style="height: 40px; border-radius: 50%; vertical-align: middle; margin-right: 8px;">
                    @else
                        <img src="https://img.icons8.com/ios-filled/100/company.png" alt="Default Company Icon" style="height: 40px; border-radius: 50%; vertical-align: middle; margin-right: 8px;">
                    @endif
                    <a href="#" style="vertical-align: middle;">{{ $match->mission->recruiter->company->company_name ?? 'N/A' }}</a>
                </td>
                <td>{{ $match->match_time }}</td>
                <td class="dashboard-main-table-actions">
                    {{-- Edit Button 
                    <a href="{{ route('matches.edit', $match->id) }}">
                        <button class="dashboard-icon-button action-edit">
                            <x-edit-icon />
                        </button>
                    </a>
                    --}}
                    {{-- Delete Button 
                    <form id="deleteForm{{ $match->id }}" action="{{ route('matches.destroy', $match->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button class="dashboard-icon-button action-delete">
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
