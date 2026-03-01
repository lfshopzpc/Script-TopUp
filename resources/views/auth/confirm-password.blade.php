@extends('layouts.app')

@section('title', 'Confirm Password')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center mb-2">Konfirmasi Password 🔒</h2>
        <p class="text-center text-gray-500 mb-6">
            Demi keamanan, masukkan kembali password kamu.
        </p>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
            @csrf

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" name="password" type="password" required
                    class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="••••••••">
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm" />
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full py-2.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
                Konfirmasi
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            Kembali ke
            <a href="{{ route('login') }}" class="text-indigo-600 hover:underline font-medium">
                Login
            </a>
        </p>
    </div>
</div>
@endsection