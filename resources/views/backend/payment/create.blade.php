@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('paymentapplication.index') }}">Payment Applications</a>
        <x-arrow-icon />
        <span>Create Payment Application</span>
    </div>

    {{-- Form for creating a new payment application --}}
    <div class="dashboard-main-container-modules">
        <form action="{{ route('payment.store') }}" method="POST" enctype="multipart/form-data"
            class="node-form">
            @csrf
            
            {{-- Name --}}
            <div class="node-input">
                <label for="user_name" class="form-label">Name</label>
                <input type="text" name="user_name" id="user_name" class="form-control" required>
            </div>

            {{-- Email --}}
            <div class="node-input">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>

            {{-- Phone --}}
            <div class="node-input">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" required>
            </div>

            {{-- Payment Justification (PDF only) --}}
            <div class="node-input">
                <label for="payment_justification" class="form-label">Payment Justification (PDF only)</label>
                <input type="file" name="payment_justification" id="payment_justification" class="form-control" accept=".pdf" required>
            </div>

            {{-- Message --}}
            <div class="node-input">
                <label for="message" class="form-label">Message</label>
                <textarea name="message" id="message" class="form-control"></textarea>
            </div>

            {{-- Status --}}
            <div class="node-input">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            <button type="submit" class="dashboard-main-button">
                <x-save-icon />
                <span>Submit</span>
            </button>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('image-preview');
            output.src = reader.result;
            output.style.display = 'block';
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

@endsection
