@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('citys.index') }}">Cities</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="dashboard-main-container-actions">
        <a class="dashboard-main-button" href="{{ route('citys.create') }}">
            <x-add-icon />
            <span>Create New City</span>
        </a>
    </div>

    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>City Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($citys as $city)
            <tr>
                <td>{{ $city->id }}</td>
                <td>{{ $city->name }}</td>
                <td class="dashboard-main-table-actions">
                    <a href="{{ route('citys.edit', $city->id) }}">
                        <button class="dashboard-icon-button action-edit">
                            <x-edit-icon />
                        </button>
                    </a>
                    <form action="{{ route('citys.destroy', $city->id) }}" method="POST" style="display:inline;">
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
