@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('paymentapplication.index') }}">Payment Applications</a>
        <x-arrow-icon />
        <span>Edit Payment Application</span>
    </div>

    {{-- Form for editing an existing payment application --}}
    <div class="dashboard-main-container-modules">
        <form action="{{ route('payment.update', $paymentApplication->id) }}" method="POST" enctype="multipart/form-data"
            class="node-form">
            @csrf
            @method('PUT')
            
            {{-- Name --}}
            <div class="node-input">
                <label for="user_name" class="form-label">Name</label>
                <input type="text" name="user_name" id="user_name" class="form-control" value="{{ $paymentApplication->user_name }}" required>
            </div>

            {{-- Email --}}
            <div class="node-input">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ $paymentApplication->email }}" required>
            </div>

            {{-- Phone --}}
            <div class="node-input">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ $paymentApplication->phone }}" required>
            </div>

            {{-- Message --}}
            <div class="node-input">
                <label for="message" class="form-label">Message</label>
                <textarea name="message" id="message" class="form-control">{{ $paymentApplication->message }}</textarea>
            </div>

            {{-- Payment Justification --}}
            <div class="node-input">
                <label for="payment_justification" class="form-label">Payment Justification (PDF only)</label>
                <input type="file" name="payment_justification" id="payment_justification" class="form-control" accept=".pdf">
                @if($paymentApplication->payment_justification)
                    <iframe src="{{ asset('storage/' . $paymentApplication->payment_justification) }}" style="width: 100px; height: 100px;" frameborder="0"></iframe>
                @endif
            </div>

            {{-- Status --}}
            <div class="node-input">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="pending" {{ $paymentApplication->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $paymentApplication->status == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ $paymentApplication->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <button type="submit" class="dashboard-main-button">
                <x-save-icon />
                <span>Update</span>
            </button>
        </form>
    </div>
</div>
@endsection
