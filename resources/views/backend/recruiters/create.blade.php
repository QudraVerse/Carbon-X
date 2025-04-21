@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('recruiters.index') }}">Recruiters</a>
        <x-arrow-icon />
        <a href="{{ route('recruiters.create') }}">Create Recruiter</a>
    </div>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    {{-- Form --}}
    <div class="dashboard-main-container-modules">
        <form class="node-form" action="{{ route('recruiters.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Recruiter Information Section --}}
            <h3>Create User</h3>

            <div class="node-input">
                <label for="name">Name</label>
                <input type="text" name="name" class="form-control" id="name" required>
            </div>

            <div class="node-input">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" id="email" required>
            </div>

            <div class="node-input">
                <label for="password">Password</label>
                <input type="password" name="password" class="form-control" id="password" required>
            </div>

            <hr>
            <h3>Recruiter Details</h3>
            <div class="node-input">
                <label for="phone_number">Phone Number</label>
                <input type="text" name="phone_number" class="form-control" id="phone_number" value="{{ old('phone_number') }}">
            </div>

            <div class="node-input">
                <label for="company_id">company</label>
                <select name="company_id" id="company_id" class="form-control">
                    <option value="">-- Select company --</option>
                    @foreach($companies as $company)
                    <option value="{{ $company->id }}">{{ ucfirst($company->company_name) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="node-input">
                <label for="ice">Identifiant Fiscal</label>
                <input type="text" name="ice" class="form-control" id="ice">
            </div>

            <div class="node-input">
                <label for="registration_date">Registration Date</label>
                <input type="date" name="registration_date" class="form-control" id="registration_date" required>
            </div>

            <div class="node-input">
                <label for="location">Location</label>
                <select name="location" id="location" class="form-control">
                    <option value="">-- Select Location --</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->name }}">{{ ucfirst($location->name) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="node-input">
                <label for="type_company">type company</label>
                <select name="type_company" id="type_company" class="form-control">
                    <option value="">-- Select type --</option>
                    @foreach($type_companies as $type)
                        <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="node-input">
                <label for="industries">Industries</label>
                <select name="industrie" id="industries" class="form-control">
                    <option value="">-- Select Industry --</option>
                    @foreach($industries as $industry)
                        <option value="{{ $industry->name }}">{{ ucfirst($industry->name) }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="dashboard-main-button">
                <x-save-icon />
                <span>Save Recruiter</span>
            </button>
        </form>
    </div>
</div>
@endsection
