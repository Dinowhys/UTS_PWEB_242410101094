@extends('layouts.app')

@section('title', 'Profile — Kopi Nusantara')
@section('page-title', 'Profile Pengguna')

@section('styles')
<style>
    .profile-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e8ddd5;
        overflow: hidden;
        max-width: 520px;
    }

    .profile-header {
        background: #6B3A2A;
        padding: 2rem;
        text-align: center;
        color: #fff;
    }

    .avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: #C8956C;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 0.75rem;
        border: 3px solid rgba(255,255,255,0.3);
    }

    .profile-header h5 {
        margin: 0 0 0.2rem;
        font-size: 1.1rem;
        font-weight: 700;
    }

    .profile-header small {
        opacity: 0.7;
        font-size: 0.8rem;
    }

    .profile-body {
        padding: 1.3rem 1.5rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.65rem 0;
        border-bottom: 1px solid #f0e8df;
        font-size: 0.88rem;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #9e8070;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .info-value {
        color: #2C1A0E;
        font-weight: 500;
    }
</style>
@endsection

@section('content')

    <div class="profile-card">
        <div class="profile-header">
            <div class="avatar">{{ strtoupper(substr($username, 0, 1)) }}</div>
            <h5>{{ $info['nama_lengkap'] }}</h5>
            <small>{{ $info['role'] }}</small>
        </div>

        <div class="profile-body">
            <div class="info-row">
                <span class="info-label">Username</span>
                <span class="info-value">{{ $info['username'] }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $info['email'] }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Role</span>
                <span class="info-value">{{ $info['role'] }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Bergabung Sejak</span>
                <span class="info-value">{{ $info['bergabung'] }}</span>
            </div>
        </div>
    </div>

@endsection
