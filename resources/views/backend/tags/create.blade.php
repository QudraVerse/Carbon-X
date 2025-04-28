@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <h3>Create Tag</h3>
    <form method="POST" action="{{ route('tags.store') }}">
        @csrf
        <div class="node-input">
            <label for="name">Tag Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <button type="submit" class="dashboard-main-button">Create Tag</button>
    </form>
</div>
@endsection
