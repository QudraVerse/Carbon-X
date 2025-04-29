@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
        <a href="{{ route('userplanindex') }}">User Plans</a>
        <x-arrow-icon />
        <span>Edit</span>
    </div>

    <form action="{{ route('userplanupdate', $user->id) }}" method="POST" id="planForm">
        @csrf
        @method('PUT')

        <h3>Edit User Plan</h3>

        <div class="node-input">
            <label>Name</label>
            <input type="text" value="{{ $user->name }}" disabled>
        </div>

        <div class="node-input">
            <label>Email</label>
            <input type="email" value="{{ $user->email }}" disabled>
        </div>

        <div class="node-input">
            <label>Account Type</label>
            <input type="text" value="{{ ucfirst($user->accountType) }}" disabled>
        </div>

        <div class="node-input">
                <label for="premium">Premium</label>
                <input type="checkbox" name="premium" class="form-control" id="premium" value="1" {{ old('premium', $user->premium) ? 'checked' : '' }}>
            </div>

        <div class="node-input">
            <label>Plan</label>
            <select name="plan" id="planSelect" required>
                @foreach($planOptions as $option)
                    <option value="{{ $option }}" {{ $user->plan == $option ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $option)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div id="dynamicFields">
            <div class="node-input">
                <label>Swipes</label>
                <input type="text" name="swipes" id="swipesInput" value="{{ $planData[$user->plan]['swipes'] ?? '' }}" required>
            </div>

            <div class="node-input">
                <label>Messages Directs</label>
                <input type="text" name="messages_directs" id="messagesInput" value="{{ $planData[$user->plan]['messages_directs'] ?? '' }}" required>
            </div>
        </div>

        <button type="submit" class="dashboard-main-button mt-4">
            <x-save-icon />
            <span>Update Plan</span>
        </button>
    </form>
</div>

<script>
    const planData = @json($planData);
    const accountType = "{{ $user->accountType }}";

    function updateFields(plan) {
        if (planData[plan]) {
            document.getElementById('swipesInput').value = planData[plan]['swipes'];
            document.getElementById('messagesInput').value = planData[plan]['messages_directs'];
        }
    }

    document.getElementById('planSelect').addEventListener('change', function() {
        updateFields(this.value);
    });

    // Initialize on page load
    updateFields(document.getElementById('planSelect').value);
</script>
@endsection
