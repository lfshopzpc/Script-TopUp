@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center mb-2">Lupa Password? 🔐</h2>
        <p class="text-center text-gray-500 mb-6">
            Masukkan email kamu, kami akan kirim link reset password.
        </p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-sm text-green-600" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" name="email" type="email"
                    value="{{ old('email') }}"
                    required autofocus
                    class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="you@example.com">
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm" />
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full py-2.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
                Kirim Link Reset Password
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            Ingat password?
            <a href="{{ route('login') }}" class="text-indigo-600 hover:underline font-medium">
                Login di sini
            </a>
        </p>
    </div>
</div>
@endsection