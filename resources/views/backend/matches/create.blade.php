@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('matches.index') }}">Matches</a>
        <x-arrow-icon />
        <span>Create Match</span>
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
        <form class="node-form" action="{{ route('matches.store') }}" method="POST">
            @csrf

            <h3>Create Match</h3>

            {{-- Candidate Selection --}}
            <div class="node-input">
                <label for="candidate_id">Candidate</label>
                <select name="candidate_id" id="candidate_id" class="form-control" required>
                    @foreach($likes as $like)
                        <option value="{{ $like->candidate_id }}">{{ $like->candidate->user->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Mission Selection --}}
            <div class="node-input">
                <label for="mission_id">Mission</label>
                <select name="mission_id" id="mission_id" class="form-control" required>
                    @foreach($likes as $like)
                        <option value="{{ $like->mission_id }}">{{ $like->mission->title }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Match Time --}}
            <div class="node-input">
                <label for="match_time">Match Time</label>
                <input type="datetime-local" name="match_time" id="match_time" class="form-control" required>
            </div>

            {{-- Submit Button --}}
            <div class="node-input">
                <button type="submit" class="dashboard-main-button mt-4">
                    <x-save-icon />
                    <span>Create Match</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
