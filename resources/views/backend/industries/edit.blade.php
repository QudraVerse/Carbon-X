@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <h3>Edit Industry</h3>
    <form method="POST" action="{{ route('industry.update', $industry->id) }}">
        @csrf
        @method('PUT')
        <div class="node-input">
            <label for="name">Industry Name</label>
            <input type="text" name="name" class="form-control" value="{{ $industry->name }}" required>
        </div>

        <button type="submit" class="dashboard-main-button">Update Industry</button>
    </form>
</div>
@endsection
