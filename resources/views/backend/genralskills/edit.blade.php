@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('genralskills.index') }}">General Skills</a>
        <x-arrow-icon />
        <span>Edit</span>
    </div>

    <form action="{{ route('genralskills.update', $genralskill->id) }}" method="POST" class="dashboard-main-form">
        @csrf
        @method('PUT')

        <div class="node-input">
            <label for="name">Skill Name</label>
            <input type="text" name="name" class="form-control" value="{{ $genralskill->name }}">
        </div>

        <div class="node-input">
            <label for="category">Category</label>
            <select name="category" class="form-control">
                @foreach($categories as $key => $value)
                    <option value="{{ $key }}" {{ $genralskill->category == $key ? 'selected' : '' }}>{{ $value }}</option>
                @endforeach
            </select>
        </div>

            <div class="node-input">
                <label for="en">EN</label>
                <input type="text" name="en" class="form-control" value="{{ $genralskill->en }}">
            </div>

            <div class="node-input">
                <label for="fr">FR</label>
                <input type="text" name="fr" class="form-control" value="{{ $genralskill->fr }}">
            </div>

            <div class="node-input">
                <label for="ar">AR</label>
                <input type="text" name="ar" class="form-control" value="{{ $genralskill->ar }}">
            </div>

            <button type="submit" class="dashboard-main-button">Save</button>
        </form>
</div>
@endsection
