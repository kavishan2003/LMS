@extends('layouts.admin')

@section('title', 'Profile')

@section('content')
    <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg">
        <div class="grid grid-cols-1 px-4 pt-6 xl:grid-cols-3 xl:gap-4">

            {{-- Page Heading & Alerts --}}
            <div class="mb-4 col-span-full xl:mb-2">
                <h1 class="text-xl font-semibold text-gray-900 sm:text-2xl">User settings</h1>

                @if (session('success'))
                    <div
                        class="mt-4 p-3.5 text-sm text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()"
                            class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 p-3.5 text-sm text-red-800 bg-red-50 border border-red-200 rounded-lg">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- ================= LEFT COLUMN ================= --}}
            <div class="col-span-full xl:col-auto space-y-4">

                {{-- Profile Picture Card --}}
                <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-xs sm:p-6">
                    <div class="items-center sm:flex xl:block 2xl:flex sm:space-x-4 xl:space-x-0 2xl:space-x-4">
                        @php
                            $avatarUrl = $user->profile_photo_path
                                ? asset('storage/' . $user->profile_photo_path)
                                : 'https://ui-avatars.com/api/?name=' .
                                    urlencode($user->name) .
                                    '&background=2563EB&color=FFFFFF&size=256&bold=true';
                        @endphp

                        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}"
                            class="mb-4 rounded-lg w-28 h-28 object-cover border border-gray-200 sm:mb-0 xl:mb-4 2xl:mb-0">

                        <div>
                            <h3 class="mb-1 text-xl font-bold text-gray-900">Profile picture</h3>
                            <div class="mb-4 text-sm text-gray-500">
                                JPG, GIF or PNG. Max size of 2MB
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                {{-- Upload Picture Form (Auto-submits when a file is chosen) --}}
                                <form action="{{ route('profile.photo.update') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <label for="profile_photo_input"
                                        class="cursor-pointer inline-flex items-center px-3.5 py-2 text-sm font-medium text-center text-white rounded-lg bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition">
                                        <svg class="w-4 h-4 mr-2 -ml-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z">
                                            </path>
                                            <path d="M9 13h2v5a1 1 0 11-2 0v-5z"></path>
                                        </svg>
                                        Upload picture
                                    </label>
                                    <input id="profile_photo_input" type="file" name="profile_photo" accept="image/*"
                                        class="hidden" onchange="this.form.submit()">
                                </form>

                                {{-- Delete Picture Form (Shown only if a custom photo exists) --}}
                                @if ($user->profile_photo_path)
                                    <form action="{{ route('profile.photo.delete') }}" method="POST"
                                        onsubmit="return confirm('Remove your profile picture?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="py-2 px-3.5 text-sm font-medium text-red-600 bg-red-50 rounded-lg border border-red-200 hover:bg-red-600 hover:text-white transition">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Account Summary Card --}}
                <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-xs sm:p-6">
                    <h3 class="mb-3 text-lg font-semibold text-gray-900">Account Overview</h3>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex justify-between py-1.5 border-b border-gray-100">
                            <dt class="text-gray-500">Account ID</dt>
                            <dd class="font-medium text-gray-900">USR-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</dd>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-gray-100">
                            <dt class="text-gray-500">Role</dt>
                            <dd class="font-medium capitalize px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-xs">
                                {{ $user->role }}
                            </dd>
                        </div>
                        <div class="flex justify-between py-1.5">
                            <dt class="text-gray-500">Member Since</dt>
                            <dd class="font-medium text-gray-900">{{ $user->created_at->format('M d, Y') }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Danger Zone: Delete Account Card --}}
                <div class="p-4 bg-white border border-red-200 rounded-lg shadow-xs sm:p-6">
                    <h3 class="mb-1 text-lg font-semibold text-red-600">Delete Account</h3>
                    <p class="mb-4 text-xs text-gray-500 leading-relaxed">
                        Once your account is deleted, all of your data and records will be permanently removed. Enter your
                        password to confirm.
                    </p>
                    <form action="{{ route('profile.destroy') }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to permanently delete your account? This action cannot be undone.')"
                        class="space-y-3">
                        @csrf
                        @method('DELETE')
                        <input type="password" name="delete_password" required placeholder="Enter current password"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-red-500 focus:border-red-500 block w-full p-2.5">
                        <button type="submit"
                            class="w-full px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:ring-red-200 transition">
                            Delete My Account
                        </button>
                    </form>
                </div>

            </div>

            {{-- ================= RIGHT COLUMN (2 SPANS) ================= --}}
            <div class="col-span-2 mt-4 xl:mt-0 space-y-4">

                {{-- General Information Form --}}
                <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-xs sm:p-6">
                    <h3 class="mb-4 text-xl font-semibold text-gray-900">General information</h3>

                    <form action="{{ route('profile.general.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-6 gap-5">
                            {{-- Full Name --}}
                            <div class="col-span-6 sm:col-span-3">
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Full Name
                                    *</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                    required
                                    class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                            </div>

                            {{-- Email --}}
                            <div class="col-span-6 sm:col-span-3">
                                <label for="email" class="block mb-2 text-sm font-medium text-gray-900">Email Address
                                    *</label>
                                <input type="email" name="email" id="email"
                                    value="{{ old('email', $user->email) }}" disabled
                                    class="bg-gray-100 border border-gray-300 text-gray-500 sm:text-sm rounded-lg block w-full p-2.5 cursor-not-allowed">
                            </div>

                            {{-- Phone Number --}}
                            <div class="col-span-6 sm:col-span-3">
                                <label for="phone" class="block mb-2 text-sm font-medium text-gray-900">Phone Number
                                    *</label>
                                <input type="text" name="phone" id="phone"
                                    value="{{ old('phone', $user->phone) }}" required placeholder="07XXXXXXXX"
                                    class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                            </div>

                            {{-- Date of Birth --}}
                            <div class="col-span-6 sm:col-span-3">
                                <label for="dob" class="block mb-2 text-sm font-medium text-gray-900">Birthday
                                    *</label>
                                <input type="date" name="dob" id="dob"
                                    value="{{ old('dob', $user->dob ? \Carbon\Carbon::parse($user->dob)->format('Y-m-d') : '') }}"
                                    required
                                    class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                            </div>

                            {{-- Gender --}}
                            <div class="col-span-6 sm:col-span-3">
                                <label for="gender" class="block mb-2 text-sm font-medium text-gray-900">Gender
                                    *</label>
                                <select name="gender" id="gender" required
                                    class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                                    <option value="male"
                                        {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female"
                                        {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>

                            {{-- Role (Read-only) --}}
                            <div class="col-span-6 sm:col-span-3">
                                <label for="role" class="block mb-2 text-sm font-medium text-gray-900">Role</label>
                                <input type="text" id="role" value="{{ ucfirst($user->role) }}" readonly disabled
                                    class="bg-gray-100 border border-gray-300 text-gray-500 sm:text-sm rounded-lg block w-full p-2.5 cursor-not-allowed">
                            </div>

                            {{-- Address --}}
                            <div class="col-span-6 sm:col-span-3">
                                <label for="address" class="block mb-2 text-sm font-medium text-gray-900">Address</label>
                                <input type="text" name="address" id="address"
                                    value="{{ old('address', $user->address) }}"
                                    placeholder="e.g. No. 12, Main Street, Colombo"
                                    class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                            </div>

                            {{-- NIC --}}
                            <div class="col-span-6 sm:col-span-3">
                                <label for="nic" class="block mb-2 text-sm font-medium text-gray-900">NIC
                                    Number</label>
                                <input type="text" name="nic" id="nic"
                                    value="{{ old('nic', $user->nic) }}" placeholder="e.g. 200312345678 or 991234567V"
                                    class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                            </div>

                            <div class="col-span-6">
                                <button type="submit"
                                    class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition">
                                    Save all
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Password Information Form --}}
                <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-xs sm:p-6">
                    <h3 class="mb-4 text-xl font-semibold text-gray-900">Password information</h3>

                    <form action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-6 gap-5">
                            <div class="col-span-6 sm:col-span-3">
                                <label for="current_password" class="block mb-2 text-sm font-medium text-gray-900">Current
                                    password *</label>
                                <input type="password" name="current_password" id="current_password"
                                    placeholder="••••••••" required
                                    class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                            </div>

                            <div class="col-span-6 sm:col-span-3"></div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="password" class="block mb-2 text-sm font-medium text-gray-900">New password
                                    *</label>
                                <input type="password" name="password" id="password" placeholder="••••••••" required
                                    class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                                <p class="mt-1 text-xs text-gray-400">Min 8 chars with uppercase, lowercase, number &
                                    symbol.</p>
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="password_confirmation"
                                    class="block mb-2 text-sm font-medium text-gray-900">Confirm new password *</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    placeholder="••••••••" required
                                    class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">
                            </div>

                            <div class="col-span-6">
                                <button type="submit"
                                    class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition">
                                    Update password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
