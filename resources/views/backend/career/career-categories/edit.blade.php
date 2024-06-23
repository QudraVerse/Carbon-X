@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('career-categories.index') }}">career Categories</a>
        <x-arrow-icon />
        <span>Edit career Category</span>
    </div>

    {{-- Form for editing the career category --}}
    <div class="dashboard-main-container-modules">
        <form action="{{ route('career-categories.update', $careerCategory->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="node-input">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $careerCategory->name }}">
            </div>

            <div class="node-input">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="4">{{ $careerCategory->description }}</textarea>
            </div>

            <div class="node-input">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="active" {{ $careerCategory->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $careerCategory->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <button class="dashboard-main-button" type="submit">
                <x-save-icon />
                <span>Update</span>
            </button>
        </form>
    </div>
</div>
@endsection
