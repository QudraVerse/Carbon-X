@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('matches.index') }}">Matches</a>
        <x-arrow-icon />
        <span>Edit Match</span>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Handling --}}
    @if ($errors->any())
    <div class="alert alert-danger mt-3">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Form --}}
    <div class="dashboard-main-container-modules">
        <form class="node-form" action="{{ route('matches.update', $match->id) }}" method="POST">
            @csrf
            @method('PUT')

            <h3>Edit Match</h3>

            {{-- Candidate Selection --}}
            <div class="node-input">
                <label for="candidate_id">Candidate</label>
                <select name="candidate_id" id="candidate_id" class="form-control" required>
                    @foreach($likes as $like)
                        <option value="{{ $like->candidate_id }}" {{ $like
