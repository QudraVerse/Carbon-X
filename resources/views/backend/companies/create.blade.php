@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('companies.index') }}">Companies</a>
        <x-arrow-icon />
        <span>Create</span>
    </div>

    <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="node-input">
            <label>Company Name</label>
            <input type="text" name="company_name" class="form-control" required>
        </div>

        <div class="node-input">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="node-input">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="node-input">
            <label>Phone</label>
            <input type="text" name="phone_number" class="form-control">
        </div>

            <!-- industry Dropdown -->
            <div class="node-input">
                <label for="industry">Industry</label>
                <select name="industry" id="industry" class="form-control">
                    <option value="">-- Select Industry --</option>
                    @foreach($industries as $tag)
                        <option value="{{ $tag->name }}">{{ ucfirst($tag->name) }}</option>
                    @endforeach
                </select>
            </div>

        <div class="node-input">
            <label>Status</label>
            <input type="text" name="status" class="form-control">
        </div>

        <div class="node-input">
            <label>Logo</label>
            <input type="file" name="logo" class="form-control">
        </div>

        <div class="node-input">
            <button type="submit" class="dashboard-main-button mt-4">
                <x-save-icon />
                <span>Save</span>
            </button>
        </div>
    </form>
</div>
@endsection
