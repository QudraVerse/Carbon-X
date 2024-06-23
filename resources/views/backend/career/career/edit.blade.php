@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
<<<<<<< HEAD:resources/views/backend/career/career/edit.blade.php
        <a href="{{ route('career.index') }}">careers</a>
        <x-arrow-icon />
        <span>Edit career</span>
=======
        <a href="{{ route('carrier.index') }}">Careers</a>
        <x-arrow-icon />
        <a href="{{ route('carrier.index') }}">Edit Career</a>
>>>>>>> 4337db2904f7eb4a1f652efe5aad22aeb92f8877:resources/views/backend/carrier/carrier/edit.blade.php
    </div>

    {{-- Form for editing the career --}}
    <div class="dashboard-main-container-modules">

        <form action="{{ route('career.update', $career->id) }}" method="POST" class="node-form">
            @csrf
            @method('PUT')
            <div class="node-input">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ $career->title }}" required>
            </div>

            <div class="node-input">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="4">{{ $career->description }}</textarea>
            </div>

            <div class="node-input">
                <label for="requirements" class="form-label">Requirements</label>
                <textarea name="requirements" id="requirements" class="form-control" rows="4">{{ $career->requirements }}</textarea>
            </div>

            <div class="node-input">
                <label for="location" class="form-label">Location</label>
                <input type="text" name="location" id="location" class="form-control" value="{{ $career->location }}">
            </div>

            <div class="node-input">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="published" {{ $career->status == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ $career->status == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <div class="node-input">
                <label for="time" class="form-label">Time</label>
                <input type="datetime-local" name="time" id="time" class="form-control" value="{{ date('Y-m-d\TH:i', strtotime($career->time)) }}">
            </div>

            <div class="node-input">
                <label for="category_id" class="form-label">Job Category</label>
                <select name="category_id" id="category_id" class="form-control">
                    <option value="">Select Category</option>
                    @foreach($jobcategories as $category)
                        <option value="{{ $category->id }}" {{ $career->jobCategory->id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="node-input">
                <label for="career_category_id" class="form-label">career Category</label>
                <select name="career_category_id" id="career_category_id" class="form-control">
                    <option value="">Select Category</option>
                    @foreach($careercategories as $category)
                    <option value="{{ $category->id }}" {{ $career->careerCategory && $career->careerCategory->id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
                
                </select>
            </div>

            <div class="node-input">
                <label for="is_job_offer" class="form-label">Is Job Offer</label>
                <input type="checkbox" name="is_job_offer" id="is_job_offer" value="1" {{ $career->is_job_offer ? 'checked' : '' }}>
            </div>

            <button class="dashboard-main-button" type="submit">
                <x-save-icon />
                <span>Save</span>
            </button>

        </form>
    </div>
</div>

@endsection
