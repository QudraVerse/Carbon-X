@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <h3>Create Industry</h3>
    <form method="POST" action="{{ route('industry.store') }}">
        @csrf
        <div class="node-input">
            <label for="name">Industry Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <button type="submit" class="dashboard-main-button">Create Industry</button>
    </form>
</div>
@endsection
