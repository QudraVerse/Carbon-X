@extends('backend.layouts.admin-dashboard')

@section('content')
<style>
    select {
    border: none;
    font-weight: bold;
    cursor: pointer;
    }
</style>
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('subscription.show') }}">Subscriptions</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
    @endif
    {{-- Actions --}}
    <div class="dashboard-main-container-actions" style="display: flex; gap: 10px;">

        <a class="dashboard-main-button" href="{{ route('subscription.export', request()->query()) }}" style="margin-bottom: 1rem;">
            <x-eye-icon />
            <span>Export CSV</span>
        </a>

    </div>
    <form method="GET" action="{{ route('subscription.show') }}" class="filter-form">
        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" id="search" name="search" placeholder="Search by email..." value="{{ request('search') }}">
        </div>

        <div class="filter-group">
            <label for="per_page">Show</label>
            <select name="per_page" id="per_page" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                <option value="{{ $subscriptions->total() }}" {{ request('per_page') == $subscriptions->total() ? 'selected' : '' }}>All</option>
            </select>
        </div>

        <button type="submit" class="btn-apply">Apply</button>
    </form>

    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Subscribed At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subscriptions as $subscription)
            <tr>
                <td>{{ $subscription->id }}</td>
                <td>{{ $subscription->email }}</td>
                <td>{{ $subscription->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <form method="POST" action="{{ route('subscription.update', $subscription->id) }}">
                        @csrf
                        @method('PUT')
                        <select name="Traite" onchange="this.form.submit()" style="color: white; background-color: {{ $subscription->Traite ? '#28a745' : '#dc3545' }}; padding: 5px; border-radius: 4px;">
                            <option value="1" {{ $subscription->Traite ? 'selected' : '' }} style="color: #28a745;">Traité</option>
                            <option value="0" {{ !$subscription->Traite ? 'selected' : '' }} style="color: #dc3545;">Non traité</option>
                        </select>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination-wrapper">
        {{ $subscriptions->links() }}
    </div>
</div>
@endsection
