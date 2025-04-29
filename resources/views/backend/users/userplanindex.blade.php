@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('userplanindex') }}">User Plans</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
    @endif

    <form method="GET" action="{{ route('userplanindex') }}" class="filter-form">
        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" id="search" name="search" placeholder="Search by name..." value="{{ request('search') }}">
        </div>

        <div class="filter-group">
            <label for="per_page">Show</label>
            <select name="per_page" id="per_page" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                <option value="{{ $users->total() }}" {{ request('per_page') == $users->total() ? 'selected' : '' }}>All</option>
            </select>
        </div>

        <button type="submit" class="btn-apply">Apply</button>
    </form>

    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Account Type</th>
                <th>Premium</th>
                <th>Plan</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->accountType) }}</td>
                <td>{{ ucfirst($user->premium) }}</td>
                <td>
                    @if($user->accountType == 'candidat')
                    {{ $candidatPlans[$user->id] ?? 'N/A' }}
                    @elseif($user->accountType == 'recruiter')
                    {{ $recruiterPlans[$user->id] ?? 'N/A' }}
                    @endif
                </td>

                <td class="dashboard-main-table-actions">
                    <a href="{{ route('userplanedit', $user->id) }}">
                        <button class="dashboard-icon-button action-edit">
                            <x-edit-icon />
                        </button>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
