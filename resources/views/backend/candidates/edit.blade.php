@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <!-- Breadcrumbs -->
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('candidates.index') }}">Candidates</a>
        <x-arrow-icon />
        <a href="{{ isset($candidate) ? route('candidates.edit', $candidate->id) : route('candidates.create') }}">
            {{ isset($candidate) ? 'Edit Candidate' : 'Create Candidate' }}
        </a>
    </div>

    <!-- Form -->
    <div class="dashboard-main-container-modules">
        <form class="node-form" action="{{ isset($candidate) ? route('candidates.update', $candidate->id) : route('candidates.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @isset($candidate)
                @method('PUT') <!-- For updating -->
            @endisset

            <!-- User Creation Section -->
            <h3>{{ isset($candidate) ? 'Edit User' : 'Create User' }}</h3>

            <div class="node-input">
                <label for="name">Name</label>
                <input type="text" name="name" class="form-control" id="name" value="{{ old('name', $candidate->user->name ?? '') }}" required>
            </div>

            <div class="node-input">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" id="email" value="{{ old('email', $candidate->user->email ?? '') }}" required>
            </div>

            <div class="node-input">
                <label for="password">Password</label>
                <input type="password" name="password" class="form-control" id="password">
                <small>If you want to update the password, enter a new one.</small>
            </div>

            <div class="node-input">
                <label for="phone_number">Phone Number</label>
                <input type="text" name="phone_number" class="form-control" id="phone_number" value="{{ old('phone_number', $candidate->user->phone_number ?? '') }}">
            </div>

            <div class="node-input">
                <label for="premium">Premium</label>
                <input type="checkbox" name="premium" class="form-control" id="premium" value="1" {{ old('premium', $candidate->user->premium) ? 'checked' : '' }}>
            </div>

            <hr>
            <h3>{{ isset($candidate) ? 'Edit Candidate' : 'Create Candidate' }}</h3>

            <div class="node-input">
                <label for="title">Title</label>
                <input type="text" name="title" class="form-control" id="title" value="{{ old('title', $candidate->title ?? '') }}">
            </div>

            <div class="node-input">
                <label for="profile_photo">Profile Photo</label>
                <input type="file" name="profile_photo" class="form-control" id="profile_photo">
                @if(isset($candidate->profile_photo))
                    <img src="{{ asset('storage/app/public/' . $candidate->profile_photo) }}" alt="Profile Photo" width="100">
                @endif
            </div>

            <div class="node-input">
                <label for="date_of_Birth">Date of Birth</label>
                <input type="date" name="date_of_Birth" class="form-control" id="date_of_Birth" value="{{ old('date_of_Birth', $candidate->date_of_Birth ?? '') }}">
            </div>

            <div class="node-input">
                <label for="cv_file">CV (PDF, DOCX)</label>
                <input type="file" name="cv_file" class="form-control" id="cv_file">
                @error('cv_file')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            @if($candidate->cv_path)
                <div>
                    <h5>Existing CV(s):</h5>
                    @foreach(json_decode($candidate->cv_path) as $cv)
                        <a href="{{ asset('storage/app/public/' . $cv) }}" target="_blank">View CV</a><br>
                    @endforeach
                </div>
            @endif

            <div class="node-input">
                <label for="about">About</label>
                <textarea name="about" class="form-control" id="about" rows="3">{{ old('about', $candidate->about ?? '') }}</textarea>
            </div>

            <div class="node-input">
                <label for="location">Location</label>
                <select name="location" id="location" class="form-control">
                    <option value="">-- Select Location --</option>
                    @foreach($citys as $location)
                        <option value="{{ $location->name }}" {{ old('location', $candidate->location) == $location->name ? 'selected' : '' }}>
                            {{ ucfirst($location->name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="node-input">
                <label for="CIN">CIN</label>
                <input type="text" name="CIN" class="form-control" id="CIN" value="{{ old('CIN', $candidate->CIN ?? '') }}">
            </div>

            <button type="submit" class="dashboard-main-button">
                <x-save-icon />
                <span>{{ isset($candidate) ? 'Update Candidate' : 'Save Candidate' }}</span>
            </button>
        </form>
    </div>
</div>
@endsection
