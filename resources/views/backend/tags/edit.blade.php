@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <h3>Edit Tag</h3>
    <form method="POST" action="{{ route('tags.update', $tag->id) }}">
        @csrf
        @method('PUT')
        <div class="node-input">
            <label for="name">Tag Name</label>
            <input type="text" name="name" class="form-control" value="{{ $tag->name }}" required>
        </div>

        <button type="submit" class="dashboard-main-button">Update Tag</button>
    </form>
</div>
@endsection
