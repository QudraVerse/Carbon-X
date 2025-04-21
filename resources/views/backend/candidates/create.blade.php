@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <!-- Breadcrumbs -->
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('candidates.index') }}">Candidates</a>
        <x-arrow-icon />
        <a href="{{ route('candidates.create') }}">Create Candidate</a>
    </div>

    <!-- Form -->
    <div class="dashboard-main-container-modules">
        <form class="node-form" action="{{ route('candidates.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- User Creation Section -->
            <h3>Create User</h3>

            <div class="node-input">
                <label for="name">Name</label>
                <input type="text" name="name" class="form-control" id="name" required>
            </div>

            <div class="node-input">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" id="email" required>
            </div>

            <div class="node-input">
                <label for="password">Password</label>
                <input type="password" name="password" class="form-control" id="password" required>
            </div>

            <div class="node-input">
                <label for="phone_number">Phone Number</label>
                <input type="text" name="phone_number" class="form-control" id="phone_number">
            </div>

            <div class="node-input">
                <label for="premium">Premium</label>
                <input type="checkbox" name="premium" class="form-control" id="premium" value="1">
            </div>

            <hr>
            <h3>Candidate Details</h3>

            <div class="node-input">
                <label for="title">Title</label>
                <input type="text" name="title" class="form-control" id="title">
            </div>

            <div class="node-input">
                <label for="profile_photo">Profile Photo</label>
                <input type="file" name="profile_photo" class="form-control" id="profile_photo">
                @error('profile_photo')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="node-input">
                <label for="date_of_Birth">Date of Birth</label>
                <input type="date" name="date_of_Birth" class="form-control" id="date_of_Birth">
            </div>

            <div class="node-input">
                <label for="about">About</label>
                <textarea name="about" class="form-control" id="about" rows="3"></textarea>
            </div>

            <div class="node-input">
                <label for="description">Description</label>
                <textarea name="description" class="form-control" id="description" rows="3"></textarea>
            </div>

            <div class="node-input">
                <label for="experience_time">Experience Time</label>
                <input type="text" name="experience_time" class="form-control" id="experience_time">
            </div>

            <div class="node-input">
                <label for="cv_file">CV (PDF, DOCX)</label>
                <input type="file" name="cv_file" class="form-control" id="cv_file">
                @error('cv_file')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- location Dropdown -->
            <div class="node-input">
                <label for="location">Location</label>
                <select name="location" id="location" class="form-control">
                    <option value="">-- Select Location --</option>
                    @foreach($citys as $location)
                        <option value="{{ $location->name }}">{{ ucfirst($location->name) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="node-input">
                <label for="CIN">CIN</label>
                <input type="text" name="CIN" class="form-control" id="CIN">
            </div>

            <!-- Tags Dropdown -->
            <div class="node-input">
                <label for="tags">Industry</label>
                <select name="tags" id="tags" class="form-control">
                    <option value="">-- Select Industry --</option>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->name }}">{{ ucfirst($tag->name) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Plan Dropdown -->
            <div class="node-input">
                <label for="plan">Plan</label>
                <select name="plan" id="plan" class="form-control">
                    <option value="">-- Select Plan --</option>
                    <option value="acces_limite">Limited Access</option>
                    <option value="premium">Premium</option>
                </select>
            </div>

            <button type="submit" class="dashboard-main-button">
                <x-save-icon />
                <span>Save Candidate</span>
            </button>
        </form>
    </div>
</div>
@endsection
