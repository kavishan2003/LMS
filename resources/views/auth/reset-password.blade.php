@extends('layouts.app')

@section('title', 'Reset Password')

<div class="bg-gray-50 flex items-center justify-center min-h-screen px-4">
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-lg shadow-xs p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-xl font-bold text-gray-900">Reset Password</h1>
            <p class="mt-1 text-sm text-gray-500">Create a new strong password for your account.</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf

            {{-- Password Reset Token --}}
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block mb-1.5 text-xs font-medium text-gray-700">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required readonly
                    class="bg-gray-100 border border-gray-300 text-gray-600 text-sm rounded-lg block w-full p-2.5">
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block mb-1.5 text-xs font-medium text-gray-700">New Password</label>
                <input id="password" type="password" name="password" required autofocus placeholder="••••••••"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block mb-1.5 text-xs font-medium text-gray-700">Confirm New
                    Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    placeholder="••••••••"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
            </div>

            <button type="submit"
                class="w-full px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition">
                Reset Password
            </button>
        </form>
    </div>
</div>
