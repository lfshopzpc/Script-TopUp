@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="space-y-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Profile Saya</h1>
        <p class="text-sm text-gray-500">Kelola informasi akun dan keamanan kamu.</p>
    </div>

    <div class="space-y-6">
        <!-- Update Profile Info -->
        <div class="bg-white rounded-2xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4">Informasi Profil</h2>
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <!-- Update Password -->
        <div class="bg-white rounded-2xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4">Ubah Password</h2>
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account -->
        <div class="bg-white rounded-2xl shadow p-6 border border-red-100">
            <h2 class="text-lg font-semibold mb-4 text-red-600">Hapus Akun</h2>
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
@endsection