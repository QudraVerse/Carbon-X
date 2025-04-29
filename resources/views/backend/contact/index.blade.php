@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('contact.index') }}">Contact Messages</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
    @endif

    <form method="GET" action="{{ route('contact.index') }}" class="filter-form">
        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" id="search" name="search" placeholder="Search by Name or Email..." value="{{ request('search') }}">
        </div>

        <div class="filter-group">
            <label for="per_page">Show</label>
            <select name="per_page" id="per_page" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                <option value="{{ $contacts->total() }}" {{ request('per_page') == $contacts->total() ? 'selected' : '' }}>All</option>
            </select>
        </div>

        <button type="submit" class="btn-apply">Apply</button>
    </form>

    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Submitted At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $contact)
            <tr>
                <td>{{ $contact->id }}</td>
                <td>{{ $contact->nom }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->telephone }}</td>
                <td>{{ $contact->sujet }}</td>
                <td>
                    <!-- Truncated message with clickable part -->
                    <span class="message-preview" data-message="{{ $contact->message }}">
                        {{ Str::limit($contact->message, 50) }}
                    </span>
                </td>
                <td>{{ $contact->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination-wrapper">
        {{ $contacts->links() }}
    </div>
</div>

<!-- Modal for displaying the full message -->
<div id="messageModal" class="modal">
    <div class="modal-content">
        <span id="closeModal" class="close">&times;</span>
        <h3>Full Message</h3>
        <p id="fullMessageText"></p>
    </div>
</div>

<script>
// JavaScript to handle the modal popup
document.addEventListener('DOMContentLoaded', function () {
    // Get all message previews
    const messagePreviews = document.querySelectorAll('.message-preview');
    const modal = document.getElementById('messageModal');
    const closeModal = document.getElementById('closeModal');
    const fullMessageText = document.getElementById('fullMessageText');

    // Show modal when clicking on a message preview
    messagePreviews.forEach(function (messagePreview) {
        messagePreview.addEventListener('click', function () {
            const fullMessage = messagePreview.getAttribute('data-message');
            fullMessageText.textContent = fullMessage;
            modal.style.display = 'block';
        });
    });

    // Close the modal when clicking the close button
    closeModal.addEventListener('click', function () {
        modal.style.display = 'none';
    });

    // Close the modal when clicking outside the modal content
    window.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
});
</script>

<style>
/* Modal styling */
.modal {
    display: none; 
    position: fixed;
    z-index: 1; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    overflow: auto;
    background-color: rgb(0,0,0); 
    background-color: rgba(0,0,0,0.4); 
    padding-top: 60px;
}

.modal-content {
    background-color: #fefefe;
    margin: 5% auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%; 
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}
</style>

@endsection
