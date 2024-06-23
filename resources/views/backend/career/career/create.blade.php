@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
<<<<<<< HEAD:resources/views/backend/career/career/create.blade.php
        <a href="{{ route('career.index') }}">careers</a>
        <x-arrow-icon />
        <span>Create New career</span>
=======
        <a href="{{ route('carrier.index') }}">Carrers</a>
        <x-arrow-icon />
        <a href="{{ route('carrier.create') }}">Create Career</a>
>>>>>>> 4337db2904f7eb4a1f652efe5aad22aeb92f8877:resources/views/backend/carrier/carrier/create.blade.php
    </div>

    {{-- Form for creating a new career --}}
    <div class="dashboard-main-container-modules">

        <form action="{{ route('career.store') }}" method="POST" class="node-form">
            @csrf
            <div class="node-input">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>

            <div class="node-input">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="4"></textarea>
            </div>

            <div class="node-input">
                <label for="requirements" class="form-label">Requirements</label>
                <textarea name="requirements" id="requirements" class="form-control" rows="4"></textarea>
            </div>

            <div class="node-input">
                <label for="location" class="form-label">Location</label>
                <input type="text" name="location" id="location" class="form-control">
            </div>

            <div class="node-input">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                </select>
            </div>

            <div class="node-input">
                <label for="time" class="form-label">Time</label>
                <input type="datetime-local" name="time" id="time" class="form-control">
            </div>

            <div class="node-input">
                <label for="category_id" class="form-label">Job Category</label>
                <select name="category_id" id="category_id" class="form-control">
                    <option value="">Select Category</option>
                    @foreach($jobcategories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="node-input">
                <label for="career_category_id" class="form-label">career Category</label>
                <select name="career_category_id" id="career_category_id" class="form-control">
                    <option value="">Select Category</option>
                    @foreach($careercategories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="node-checkbox">
                <label for="is_job_offer" class="form-label">Is Job Offer</label>
                <input type="checkbox" name="is_job_offer" id="is_job_offer" value="1">
            </div>

            <button class="dashboard-main-button" type="submit">
                <x-save-icon />
                <span>Save</span>
            </button>

        </form>
    </div>
</div>

@endsection
