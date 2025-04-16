@php
// Get the currently authenticated user
$user = auth()->user();
@endphp

@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard_wrapper" style="height: 100vh; overflow-y: auto;">
    <div class="dashboard_home">
        {{-- Welcome --}}
        <div class="dashboard_home-welcome">
            <h2>Welcome back, <span>{{ Auth::user()->name }}</span> 👋</h2>
            <p>Here is an overview of your platform statistics:</p>
        </div>

        {{-- Stats Section --}}
        <div class="dashboard_home-stats">
            <div class="dashboard_home-stats-card">
                <h3>Number of Users</h3>
                <p>{{ $totalUsers }}</p>
            </div>
            <div class="dashboard_home-stats-card">
                <h3>Number of Recruiters</h3>
                <p>{{ $recruiters }}</p>
            </div>
            <div class="dashboard_home-stats-card">
                <h3>Number of Candidates</h3>
                <p>{{ $candidates }}</p>
            </div>
            <div class="dashboard_home-stats-card">
                <h3>Users with Plans</h3>
                <p>{{ $usersWithPlans }}</p>
            </div>
            <div class="dashboard_home-stats-card">
                <h3>Number of Matches</h3>
                <p>{{ $matches }}</p>
            </div>
            <div class="dashboard_home-stats-card">
                <h3>Number of Skills</h3>
                <p>{{ $skills }}</p>
            </div>
            <div class="dashboard_home-stats-card">
                <h3>Number of Missions</h3>
                <p>{{ $missions }}</p>
            </div>
            <div class="dashboard_home-stats-card">
                <h3>Number of Tags</h3>
                <p>{{ $tags }}</p>
            </div>
            <div class="dashboard_home-stats-card">
                <h3>Number of Companies</h3>
                <p>{{ $companies }}</p>
            </div>
        </div>

        {{-- Analytics Graphs --}}
        <div class="dashboard_home-analytics">
            <div class="dashboard_home-analytics-section">
                <h4>User Registrations by Date</h4>
                <canvas id="userRegistrationChart"></canvas>
            </div>

            <div class="dashboard_home-analytics-section">
                <h4>Recruiters vs Candidates Created</h4>
                <canvas id="userTypeChart"></canvas>
            </div>
        </div>
    </div>
</div>
{{-- Include chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Dummy data, replace with real data from controller if needed
    const userRegistrationChart = new Chart(document.getElementById('userRegistrationChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($dates ?? []) !!},
            datasets: [{
                label: 'Users Created',
                data: {!! json_encode($counts ?? []) !!},
                borderColor: '#36A2EB',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    const userTypeChart = new Chart(document.getElementById('userTypeChart'), {
        type: 'bar',
        data: {
            labels: ['Recruiters', 'Candidates'],
            datasets: [{
                label: 'Users by Type',
                data: [{{ $recruiters }}, {{ $candidates }}],
                backgroundColor: ['#4BC0C0', '#FF6384']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>

@endsection