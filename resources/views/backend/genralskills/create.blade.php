@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('genralskills.index') }}">General Skills</a>
        <x-arrow-icon />
        <span>Create</span>
    </div>

    <form action="{{ route('genralskills.store') }}" method="POST" class="dashboard-main-form">
        @csrf

        <div class="form-group">
            <label for="name">Skill Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter skill name" value="{{ old('name') }}">
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="dashboard-main-button">Save</button>
    </form>
</div>
@endsection
