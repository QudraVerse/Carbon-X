@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <span>Payment Applications</span>
    </div>

    {{-- Table --}}
    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Payment Justification</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($Payment as $application)
            <tr>
                <td>{{ $application->user_name }}</td>
                <td>{{ $application->email }}</td>
                <td>{{ $application->message }}</td>
                <td>
                    @if($application->payment_justification)
                        <a href="{{ asset('http://localhost/Carbon-X/storage/app/public/' . $application->payment_justification) }}" target="_blank">
                            <div style="width: 200px; height: 100px; border: none;">
                                <!-- Check if the file is an image -->
                                @if(in_array(strtolower(pathinfo($application->payment_justification, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                    <!-- Display image inside iframe -->
                                    <iframe src="{{ asset('http://localhost/Carbon-X/storage/app/public/' . $application->payment_justification) }}" width="100" height="100" style="border: none;"></iframe>
                                @else
                                    <!-- Display file (like PDF or other) inside iframe -->
                                    <iframe src="{{ asset('http://localhost/Carbon-X/storage/app/public/' . $application->payment_justification) }}" width="100" height="100" style="border: none;"></iframe>
                                @endif
                            </div>
                        </a>
                        <a href="{{ asset('http://localhost/Carbon-X/storage/app/public/' . $application->payment_justification) }}" download>
                            <button class="dashboard-icon-button action-download">
                                <x-eye-icon />
                            </button>
                        </a>
                    @else
                        <span>No file uploaded</span>
                    @endif
                </td>

                <td class="dashboard-main-table-actions">
                    <form action="{{ route('payment.destroy', $application->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="confirmDelete({{ $application->id }})"
                            class="dashboard-icon-button action-delete">
                            <x-trash-icon />
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    function confirmDelete(applicationId) {
        if (confirm('Are you sure you want to delete this payment application?')) {
            document.getElementById('deleteForm' + applicationId).submit();
        }
    }
</script>

@endsection
