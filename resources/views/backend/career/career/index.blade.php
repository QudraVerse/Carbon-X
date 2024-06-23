@extends('backend.layouts.admin-dashboard')

@section('content')
<div class="dashboard-main-container">
    {{-- Breadcrumbs --}}
    <div class="dashboard-main-container-breadcrumbs">
        <a href='/admin'>Home</a>
        <x-arrow-icon />
<<<<<<< HEAD:resources/views/backend/career/career/index.blade.php
        <span>careers</span>
=======
        <a href="{{ route('carrier.index') }}">Careers</a>
>>>>>>> 4337db2904f7eb4a1f652efe5aad22aeb92f8877:resources/views/backend/carrier/carrier/index.blade.php
    </div>

    {{-- Actions for the careers table --}}
    <div class="dashboard-main-container-actions">
        {{-- Main Button --}}
        <a class="dashboard-main-button" href="{{ route('career.create') }}">
            <x-add-icon />
<<<<<<< HEAD:resources/views/backend/career/career/index.blade.php
            <span>Create New career</span>
=======
            <span>Create New Career</span>
>>>>>>> 4337db2904f7eb4a1f652efe5aad22aeb92f8877:resources/views/backend/carrier/carrier/index.blade.php
        </a>
    </div>

    {{-- Table --}}
    <table class="dashboard-main-container-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Location</th>
                <th>Status</th>
                <th>Time</th>
                <th>Is Job Offer</th>
                <th>Job Category</th>
<<<<<<< HEAD:resources/views/backend/career/career/index.blade.php
                <th>career Category</th>
=======
                <th>Career Category</th>
>>>>>>> 4337db2904f7eb4a1f652efe5aad22aeb92f8877:resources/views/backend/carrier/carrier/index.blade.php
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($career as $career)
            <tr>
<<<<<<< HEAD:resources/views/backend/career/career/index.blade.php
                <td>{{ $career->title }}</td>
                <td>{{ $career->description }}</td>
                <td>{{ $career->location }}</td>
                <td>{{ $career->status }}</td>
                <td>{{ $career->time }}</td>
                <td>{{ $career->is_job_offer ? 'Yes' : 'No' }}</td>
                <td>{{ $career->jobCategory->name }}</td>
                <td>{{ $career->careerCategory->name ?? 'Default Category Name' }}</td>
                <td class="dashboard_main-table-actions">
                    {{--<a href="{{ route('career.show', $item->id) }}" target="_blank">
=======
                <td>{{ $carrier->id }}</td>
                <td>{{ $carrier->title }}</td>
                <td>{{ $carrier->description }}</td>
                <td>{{ $carrier->location }}</td>
                <td>{{ $carrier->status }}</td>
                <td>{{ $carrier->time }}</td>
                <td>{{ $carrier->is_job_offer ? 'Yes' : 'No' }}</td>
                <td>{{ $carrier->jobCategory->name }}</td>
                <td>{{ $carrier->carrierCategory->name }}</td>
                <td class="dashboard-main-table-actions">
                    {{--<a href="{{ route('carrier.show', $item->id) }}" target="_blank">
>>>>>>> 4337db2904f7eb4a1f652efe5aad22aeb92f8877:resources/views/backend/carrier/carrier/index.blade.php
                        <button class="dashboard-icon-button action-view">
                            <x-eye-icon />
                        </button>
                    </a>--}}
                    <a href="{{ route('career.edit', $career->id) }}">
                        <button class="dashboard-icon-button action-edit">
                            <x-edit-icon />
                        </button>
                    </a>
                    <!-- Add your delete form for career here -->
                    <form action="{{ route('career.destroy', $career->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="confirmDelete({{ $career->id }})"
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
    function confirmDelete(careerId) {
        if (confirm('Are you sure you want to delete this career?')) {
            document.getElementById('deleteForm' + careerId).submit();
        }
    }
</script>

@endsection
