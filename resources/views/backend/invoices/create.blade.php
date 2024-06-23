@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">

    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('pages.index') }}">Pages</a>
        <x-arrow-icon />
        <a href="{{ route('pages.create') }}">Create Pages</a>
    </div>

    <div class="dashboard-main-container-actions">
        <a class="dashboard-secondary-button" href="#">
            <x-save-icon />
            <span>Save</span>
        </a>

        <button type="submit" class="dashboard-main-button">
            <x-save-icon />
            <span>Save & Publish</span>
        </button>
    </div>

    <div class="dashboard-main-container-modules">
        <form class="node-form" action="{{ route('pages.store') }}" method="POST">
            @csrf

            <div class="node-input">
                <label for="name">N° Facture: </label>
                <input type="text" name="name" class="form-control" id="name" required autocomplete="off">
            </div>
        
            <div class="node-input">
                <label for="name">Client Name: </label>
                <input type="text" name="name" class="form-control" id="name" required autocomplete="off">
            </div>

            <div class="node-input">
                <label for="name">Client Address: </label>
                <input type="text" name="name" class="form-control" id="name" required autocomplete="off">
            </div>
        
            {{-- Error if doesn't go by ICE standards  --}}
            <div class="node-input">
                <label for="name">Client ICE: </label>
                <input type="text" name="name" class="form-control" id="name" required autocomplete="off">
            </div>
        

            {{-- Default: Today, if no value is inputed  --}}
            <div class="node-input">
                <label for="name">Date: </label>            
                <input type="text" name="name" class="form-control" id="name" required autocomplete="off">
            </div>
        


            {{-- Dynamically Add Section for Billing --}}


        
            {{-- Default: 20% if not add value /// Option to Deactive with a checkbox --}}
            <div class="node-input">
                <label for="content">TVA: </label>
                <textarea name="content" class="form-control" id="content" rows="4"></textarea>
            </div>
        
        
            <div class="node-input">
                <label for="content">TVA: </label>
                <textarea name="content" class="form-control" id="content" rows="4"></textarea>
            </div>
        

            <button type="submit" class="dashboard-main-button">
                <x-save-icon />
                <span>Save & Publish</span>
            </button>
        </form>
    </div>
</div>

@endsection