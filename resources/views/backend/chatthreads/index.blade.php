@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('chatthreads.index') }}">Chat Threads</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
    @endif

    <form method="GET" action="{{ route('chatthreads.index') }}" class="filter-form">
        <div class="filter-group">
            <label for="search">Search by Candidate or Mission</label>
            <input type="text" id="search" name="search" placeholder="Enter name..." value="{{ request('search') }}">
        </div>

        <div class="filter-group">
            <label for="per_page">Show</label>
            <select name="per_page" id="per_page" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                <option value="{{ $threads->total() }}" {{ request('per_page') == $threads->total() ? 'selected' : '' }}>All</option>
            </select>
        </div>

        <button type="submit" class="btn-apply">Apply</button>
    </form>

    <table class="dashboard-main-container-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Mission</th>
            <th>Candidate</th>
            <th>Recruiter</th>
            <th>Last Updated</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($threads as $thread)
        <tr>
            <td>{{ $thread->id }}</td>
            <td>{{ $thread->mission_title ?? '-' }}</td>
            <td>{{ $thread->candidate_name ?? '-' }}</td>
            <td>{{ $thread->recruiter_name ?? '-' }}</td>
            <td>{{ \Carbon\Carbon::parse($thread->updated_at)->format('d/m/Y H:i') }}</td>
            <td class="dashboard-main-table-actions">
                <a href="{{ route('chatthreads.show', $thread->id) }}">
                    <button class="dashboard-icon-button action-edit" title="View Messages">
                        <x-eye-icon />
                    </button>
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $threads->links('pagination::bootstrap-4') }}

</div>
@endsection
