@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    <h2>Chat Messages - Thread #{{ $thread->id }}</h2>

    <div class="thread-info">
        <p><strong>Candidate:</strong> {{ $candidate ? $candidate->name : '-' }}</p>
        <p><strong>Recruiter:</strong> {{ $recruiter ? $recruiter->name : '-' }}</p>
        <p><strong>Mission:</strong> {{ $thread->mission_id }}</p>
    </div>

    <div class="chat-container">
        @foreach($messages as $message)
            @php
                $isCandidate = $message->sender_id == ($candidate ? $candidate->id : null);
            @endphp
            <div class="chat-message {{ $isCandidate ? 'candidate' : 'recruiter' }}">
                @if($isCandidate)
                    <div class="profile-icon" title="{{ $candidate->name }}">
                        @if($candidate && $candidate->profile_photo)
                            <img src="{{ asset('storage/app/public/' . $candidate->profile_photo) }}" alt="Candidate">
                        @else
                            <img src="{{ asset('default-profile.png') }}" alt="Candidate">
                        @endif
                    </div>
                @else
                    <div class="profile-icon" title="{{ $recruiter->company->company_name ?? 'Recruiter' }}">
                        @if($recruiter && $recruiter->company && $recruiter->company->logo)
                            <img src="{{ asset('storage/app/public/' . $recruiter->company->logo) }}" alt="Recruiter Company Logo">
                        @else
                            <img src="https://img.icons8.com/ios-filled/100/company.png" alt="Default Company Icon">
                        @endif
                    </div>
                @endif

                <div>
                    <div class="chat-bubble">
                        {{ $message->message }}
                    </div>
                    <div class="chat-timestamp">
                        {{ \Carbon\Carbon::parse($message->created_at)->format('d/m/Y H:i') }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>


    <div class="dashboard-main-container-actions">
        <a class="dashboard-main-button" href="{{ route('chatthreads.index') }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon-back" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6" />
            </svg>
            <span>Back to Threads</span>
        </a>
    </div>

</div>
@endsection
