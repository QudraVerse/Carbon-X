@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('missions.index') }}">Missions</a>
        <x-arrow-icon />
        <span>Create Mission</span>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger mt-3">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="dashboard-main-container-modules">
        <form class="node-form" action="{{ route('missions.store') }}" method="POST">
            @csrf

            <h3>Create Mission</h3>

            <div class="node-input">
                <label for="title">Title</label>
                <input type="text" name="title" class="form-control" id="title" value="{{ old('title') }}" required>
            </div>

            <div class="node-input">
                <label for="description">Description</label>
                <textarea name="description" class="form-control" id="description" rows="4" required>{{ old('description') }}</textarea>
            </div>

            <div class="node-input">
                <label for="exigences">Exigences</label>
                <textarea name="exigences" class="form-control" id="exigences" rows="3">{{ old('exigences') }}</textarea>
            </div>

            <div class="node-input">
                <label for="benefits">Benefits (Multi-select)</label>
                <select name="benefits[]" id="benefits" class="form-control" style="height: 82px;" multiple>
                    @foreach($benefits as $benefit)
                        <option value="{{ $benefit->name }}">{{ $benefit->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="node-input">
                <label for="experienceLevel">Experience Level</label>
                <select name="experienceLevel" id="experienceLevel" class="form-control">
                    <option value="">-- Select Level --</option>
                    @foreach($experienceLevel as $level)
                        <option value="{{ $level }}">{{ $level }}</option>
                    @endforeach
                </select>
            </div>

            <div class="node-input">
                <label for="date_debut">Start Date</label>
                <input type="date" name="date_debut" class="form-control" id="date_debut" required>
            </div>

            <div class="node-input">
                <label for="multipleHires">Multiple Hires?</label>
                <select name="multipleHires" id="multipleHires" class="form-control" required>
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>

            <div class="node-input" >
                <label for="recruiter_id">Recruiter</label>
                <select name="recruiter_id" id="recruiter_id" class="form-control"  required>
                    <option value="">-- Select Recruiter --</option>
                    @foreach($recruiters as $rec)
                        <option value="{{ $rec->id }}">{{ $rec->user->name }} ({{ $rec->company->company_name}})</option>
                    @endforeach

                </select>
            </div>

            <button type="submit" class="dashboard-main-button mt-4">
                <x-save-icon />
                <span>Save Mission</span>
            </button>
        </form>
    </div>
</div>
@endsection
