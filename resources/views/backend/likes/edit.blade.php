@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('likes.index') }}">Likes</a>
        <x-arrow-icon />
        <span>Edit Like</span>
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
        <form class="node-form" action="{{ route('likes.update', $like->id) }}" method="POST">
            @csrf
            @method('PUT')

            <h3>Edit Like</h3>

            {{-- Mission Selection --}}
            <div class="node-input">
                <label for="mission_id">Mission</label>
                <select name="mission_id" id="mission_id" class="form-control" required>
                    @foreach($missions as $mission)
                        <option value="{{ $mission->id }}" {{ $mission->id == $like->mission_id ? 'selected' : '' }}>
                            {{ $mission->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Candidate Selection --}}
            <div class="node-input">
                <label for="candidate_id">Candidate</label>
                <select name="candidate_id" id="candidate_id" class="form-control" required>
                    @foreach($candidates as $candidate)
                        <option value="{{ $candidate->user->id }}" {{ $candidate->user->id == $like->candidate_id ? 'selected' : '' }}>
                            {{ $candidate->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Type Selection --}}
            <div class="node-input">
                <label for="type">Who Liked</label>
                <select name="type" id="type" class="form-control" required>
                    @foreach($type as $type_value)
                        <option value="{{ $type_value }}" {{ $type_value == $like->type ? 'selected' : '' }}>
                            {{ ucfirst($type_value) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Submit Button --}}
            <div class="node-input">
                <button type="submit" class="dashboard-main-button mt-4">
                    <x-save-icon />
                    <span>Update Like</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
