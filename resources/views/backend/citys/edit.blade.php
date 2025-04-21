@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('citys.index') }}">Cities</a>
        <x-arrow-icon />
        <span>Edit</span>
    </div>

    <form method="POST" action="{{ route('citys.update', $city->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">City Name</label>
            <input type="text" name="name" class="form-control" value="{{ $city->name }}" required>
        </div>

        <button type="submit" class="dashboard-main-button">Update</button>
    </form>
</div>
@endsection
