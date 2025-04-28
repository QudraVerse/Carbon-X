@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('genralskills.index') }}">General Skills</a>
        <x-arrow-icon />
        <span>Create</span>
    </div>

    <form action="{{ route('genralskills.store') }}" method="POST" class="dashboard-main-form">
        @csrf

        <div class="node-input">
            <label for="name">Skill Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter skill name" value="{{ old('name') }}">
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="node-input">
            <label for="category">Category</label>
            <select name="category" class="form-control">
                @foreach($categories as $key => $value)
                    <option value="{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>{{ $value }}</option>
                @endforeach
            </select>
            @error('category')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="node-input">
            <label for="en">EN</label>
            <input type="text" name="en" class="form-control" value="{{ old('en') }}">
        </div>

        <div class="node-input">
            <label for="fr">FR</label>
            <input type="text" name="fr" class="form-control" value="{{ old('fr') }}">
        </div>

        <div class="node-input">
            <label for="ar">AR</label>
            <input type="text" name="ar" class="form-control" value="{{ old('ar') }}">
        </div>

        <button type="submit" class="dashboard-main-button">Save</button>
    </form>
</div>
@endsection
