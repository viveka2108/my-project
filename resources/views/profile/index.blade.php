@extends('layout.app')

@section('title', 'My Profile')

@section('content')

<div class="kl-page">
    <div class="profile-header-top">
        <div class="profile-title-area">
            <h2 class="profile-page-title">My Profile</h2>
            <p class="profile-page-subtitle">View and manage your personal information</p>
        </div>
        <div class="profile-actions">
            <a href="{{ route('profile.edit') }}" class="profile-edit-btn">
                <i class="fa-solid fa-pen"></i> Edit Profile
            </a>
            <a href="{{ url()->previous() }}" class="profile-close-btn">
                <i class="fa-solid fa-xmark"></i>
            </a>
        </div>
    </div>

    <div class="profile-main-card">
        <div class="profile-main-layout">
            <div class="profile-user-col">
                <div class="profile-avatar-large">
                    @if($employee->profile_image)
                    <img src="{{ asset($employee->profile_image) }}" alt="Avatar">
                    @else
                    <i class="fa-solid fa-user"></i>
                    @endif
                </div>
                <div class="profile-user-info">
                    <h3 class="profile-name">{{ $employee->name }}</h3>
                    <div class="profile-role-badge">{{ optional($employee->role)->name ?? 'Employee' }}</div>
                    <div class="profile-contact-line">
                        <i class="fa-regular fa-envelope"></i> {{ $employee->email }}
                    </div>
                    <div class="profile-contact-line">
                        <i class="fa-solid fa-phone"></i> {{ $employee->phone ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="profile-details-grid">
                <div class="profile-detail-item">
                    <span class="p-label">Employee ID</span>
                    <span class="p-value">{{ $employee->emp_id ?? 'N/A' }}</span>
                </div>
                <div class="profile-detail-item">
                    <span class="p-label">Joining Date</span>
                    <span class="p-value">{{ $employee->date_of_joining ? \Carbon\Carbon::parse($employee->date_of_joining)->format('d M Y') : 'N/A' }}</span>
                </div>
                <div class="profile-detail-item">
                    <span class="p-label">Role</span>
                    <span class="p-value">{{ optional($employee->role)->name ?? 'Employee' }}</span>
                </div>
                <div class="profile-detail-item">
                    <span class="p-label">Phone</span>
                    <span class="p-value">{{ $employee->phone ?? '-' }}</span>
                </div>
                <div class="profile-detail-item">
                    <span class="p-label">Department</span>
                    <span class="p-value">{{ $employee->department_id ? \App\Models\Department::find($employee->department_id)->name ?? '-' : 'Management' }}</span>
                </div>
                <div class="profile-detail-item">
                    <span class="p-label">Location</span>
                    <span class="p-value">{{ $employee->address_line1 ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>


</div>

@endsection