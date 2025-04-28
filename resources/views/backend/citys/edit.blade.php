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

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('citys.update', $city->id) }}" method="POST" class="dashboard-main-form">
        @csrf
        @method('PUT')

        <div class="node-input">
            <label for="name">City Name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $city->name) }}" required>
        </div>

        <div class="dashboard-main-actions">
            <button type="submit" class="dashboard-main-button">Update</button>
        </div>
    </form>
</div>
@endsection
