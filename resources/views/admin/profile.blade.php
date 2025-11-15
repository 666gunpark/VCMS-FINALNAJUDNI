@extends('layouts.app')

@section('title', 'Admin Profile')

@section('content')
<div class="admin-profile-container">
    <div class="profile-header">
        <img src="{{ $user->details && $user->details->photo ? asset('storage/' . $user->details->photo) : asset('images/default-avatar.png') }}" alt="Profile" class="profile-image">
        <div class="profile-info">
            <h1>{{ $user->f_name }} {{ $user->l_name }}</h1>
            <p>{{ $user->role->name ?? 'Administrator' }}</p>
            <p class="email">{{ $user->email }}</p>
        </div>
    </div>

    <div class="profile-content">
        <div class="info-card">
            <h3>Personal Information</h3>
            <div class="info-grid">
                <div class="info-row">
                    <span class="label">First Name:</span>
                    <span class="value">{{ $user->f_name }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Last Name:</span>
                    <span class="value">{{ $user->l_name }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Username:</span>
                    <span class="value">{{ $user->username }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Email:</span>
                    <span class="value">{{ $user->email }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Phone:</span>
                    <span class="value">{{ $user->phone ?? 'Not specified' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Status:</span>
                    <span class="value status active">{{ $user->status->status ?? 'Active' }}</span>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h3>Additional Information</h3>
            <div class="info-grid">
                <div class="info-row">
                    <span class="label">Address:</span>
                    <span class="value">{{ $user->details && $user->details->address ? $user->details->address : 'Not specified' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Gender:</span>
                    <span class="value">{{ $user->details && $user->details->gender ? $user->details->gender : 'Not specified' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Birth Date:</span>
                    <span class="value">{{ $user->details && $user->details->birthdate ? $user->details->birthdate->format('F d, Y') : 'Not specified' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Member Since:</span>
                    <span class="value">{{ $user->created_at->format('F d, Y') }}</span>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary">Edit Profile</a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>

<style>
    .admin-profile-container {
        max-width: 900px;
        margin: 30px auto;
        padding: 20px;
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 30px;
        padding: 30px;
        background: linear-gradient(135deg, #4e5de3 0%, #4361ee 100%);
        border-radius: 12px;
        color: #fff;
        margin-bottom: 30px;
    }

    .profile-image {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid #fff;
        object-fit: cover;
    }

    .profile-info h1 {
        margin: 0 0 8px 0;
        font-size: 28px;
    }

    .profile-info p {
        margin: 4px 0;
        opacity: 0.9;
    }

    .profile-info .email {
        font-size: 14px;
        opacity: 0.8;
    }

    .profile-content {
        display: grid;
        gap: 20px;
    }

    .info-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 8px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .info-card h3 {
        margin: 0 0 20px 0;
        color: #333;
        font-size: 18px;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 12px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .info-row {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .label {
        font-weight: 600;
        color: #666;
        font-size: 13px;
        text-transform: uppercase;
    }

    .value {
        color: #333;
        font-size: 15px;
    }

    .value.status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        background: #e3f2fd;
        color: #1976d2;
        font-weight: 600;
        font-size: 12px;
        width: fit-content;
    }

    .action-buttons {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-block;
        text-align: center;
        transition: all 0.3s;
    }

    .btn-primary {
        background: #4e5de3;
        color: #fff;
    }

    .btn-primary:hover {
        background: #3c4bcc;
    }

    .btn-secondary {
        background: #f0f0f0;
        color: #333;
    }

    .btn-secondary:hover {
        background: #e0e0e0;
    }

    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
</style>
@endsection
