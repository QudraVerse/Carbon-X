@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('industry.index') }}">Industries</a>
        <x-arrow-icon />
        <span>Edit</span>
    </div>

    <form action="{{ route('industry.update', $industry->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Industry Name</label>
            <input type="text" name="name" class="form-control" value="{{ $industry->name }}" required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="dashboard-main-button">Update</button>
    </form>
</div>
@endsection
