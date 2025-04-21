@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href="/admin">Home</a>
        <x-arrow-icon />
        <a href="{{ route('industry.index') }}">Industries</a>
        <x-arrow-icon />
        <span>Create</span>
    </div>

    <form action="{{ route('industry.store') }}" method="POST" class="dashboard-main-form">
        @csrf
        <div class="form-group">
            <label for="name">Industry Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            @error('name') <p class="text-danger">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="dashboard-main-button">Save</button>
    </form>
</div>
@endsection
