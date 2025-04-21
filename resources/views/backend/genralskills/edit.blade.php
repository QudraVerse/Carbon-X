@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('genralskills.index') }}">General Skills</a>
        <x-arrow-icon />
        <span>Edit</span>
    </div>

    <form action="{{ route('genralskills.update', $skill->id) }}" method="POST" class="dashboard-main-form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Skill Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $skill->name) }}">
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="dashboard-main-button">Update</button>
    </form>
</div>
@endsection
