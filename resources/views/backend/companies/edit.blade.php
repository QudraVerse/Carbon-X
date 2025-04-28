@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('companies.index') }}">Companies</a>
        <x-arrow-icon />
        <span>Edit</span>
    </div>

    <form action="{{ route('companies.update', $company->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="node-input">
            <label>Company Name</label>
            <input type="text" name="company_name" class="form-control" value="{{ $company->company_name }}" required>
        </div>

        <div class="node-input">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $company->description }}</textarea>
        </div>

        <div class="node-input">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $company->email }}">
        </div>

        <div class="node-input">
            <label>Phone</label>
            <input type="text" name="phone_number" class="form-control" value="{{ $company->phone_number }}">
        </div>
        
        <!-- industry Dropdown -->
        <div class="node-input">
            <label for="industry">Industry</label>
            <select name="industry" id="industry" class="form-control">
                <option value="">-- Select Industry --</option>
                @foreach($industries as $tag)
                    <option value="{{ $tag->name }}" {{ $company->industry == $tag->name ? 'selected' : '' }}>
                        {{ ucfirst($tag->name) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="node-input">
            <label>Status</label>
            <input type="text" name="status" class="form-control" value="{{ $company->status }}">
        </div>

        <div class="node-input">
            <label>Logo</label>
            @if($company->logo)
                <div><img src="{{ asset('storage/' . $company->logo) }}" style="height: 40px;"></div>
            @endif
            <input type="file" name="logo" class="form-control">
        </div>

        <div class="node-input">
            <button type="submit" class="dashboard-main-button mt-4">
                <x-save-icon />
                <span>Update</span>
            </button>
        </div>
    </form>
</div>
@endsection
