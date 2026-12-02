@extends('layouts.admin')

@section('title', 'Feedback')

@section('content')

    <h1 class="text-2xl font-bold text-gray-800 mb-4">@yield('title')</h1>

    <section class="bg-white border border-gray-200 rounded-lg shadow-xs">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-12 lg:px-6">

            {{-- Section Header --}}
            <div class="mx-auto max-w-screen-sm text-center mb-8 lg:mb-12">
                <h2 class="mb-3 text-3xl tracking-tight font-extrabold text-gray-900">Student & Teacher Feedback</h2>
                <p class="font-normal text-gray-500 sm:text-base">
                    Read experiences and suggestions shared by our learning community.
                    @if ($feedbacks->count() > 0)
                        <span
                            class="inline-flex items-center gap-1 ml-1 px-2.5 py-0.5 text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 rounded-full">
                            ★ {{ $averageRating }} / 5.0 ({{ $feedbacks->count() }}
                            {{ Str::plural('review', $feedbacks->count()) }})
                        </span>
                    @endif
                </p>
            </div>

            {{-- Feedback Cards Grid (Flowbite Horizontal Card Layout) --}}
            <div class="grid gap-6 mb-10 md:grid-cols-2">
                @forelse ($feedbacks as $item)
                    @php
                        // Resolve user profile photo or fallback to generated initials avatar
                        $user = $item->user;
                        $avatarUrl = null;
                        if (!empty($user->profile_photo_path)) {
                            $avatarUrl = asset('storage/' . $user->profile_photo_path);
                        } elseif (!empty($user->avatar)) {
                            $avatarUrl = asset('storage/' . $user->avatar);
                        } else {
                            $avatarUrl =
                                'https://ui-avatars.com/api/?name=' .
                                urlencode($user->name ?? 'User') .
                                '&background=E2E8F0&color=1E293B&size=256&bold=true';
                        }
                    @endphp

                    <div
                        class="flex flex-col sm:flex-row items-stretch bg-gray-50/70 border border-gray-200 rounded-lg shadow-xs overflow-hidden hover:shadow-sm transition-shadow">
                        {{-- Account Profile Image --}}
                        <div class="sm:w-40 shrink-0 bg-slate-100">
                            <img class="w-full h-48 sm:h-full object-cover" src="{{ $avatarUrl }}"
                                alt="{{ $user->name ?? 'User' }} Avatar">
                        </div>

                        {{-- Feedback Content --}}
                        <div class="p-5 flex flex-col justify-between flex-1">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <h3 class="text-lg font-bold tracking-tight text-gray-900">
                                            {{ $user->name ?? 'Anonymous User' }}
                                        </h3>
                                        <span
                                            class="inline-block mt-0.5 text-xs font-medium capitalize px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200">
                                            {{ $user->role ?? 'Member' }}
                                        </span>
                                    </div>

                                    {{-- Delete Action (Author or Teacher) --}}
                                    @if (Auth::id() === $item->user_id || Auth::user()->role === 'teacher')
                                        <form action="{{ route('feedback.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Remove this feedback?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete feedback"
                                                class="text-xs text-gray-400 hover:text-red-600 transition">
                                                ✕
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                {{-- Star Rating Display --}}
                                <div class="flex items-center gap-1 mt-2.5" aria-label="Rated {{ $item->rating }} out of 5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $item->rating ? 'text-amber-400' : 'text-gray-300' }}"
                                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                            viewBox="0 0 22 20">
                                            <path
                                                d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                        </svg>
                                    @endfor
                                    <span class="ml-1.5 text-xs font-medium text-gray-500">({{ $item->rating }}.0)</span>
                                </div>

                                {{-- Feedback Message --}}
                                <p class="mt-3 text-sm font-normal text-gray-600 leading-relaxed">
                                    "{{ $item->message }}"
                                </p>
                            </div>

                            <p class="mt-4 pt-2 border-t border-gray-200/70 text-xs text-gray-400">
                                Posted {{ $item->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-8 text-center bg-gray-50 border border-dashed border-gray-300 rounded-lg">
                        <p class="text-sm text-gray-500">No feedback submitted yet. Be the first to share your thoughts
                            below!</p>
                    </div>
                @endforelse
            </div>

            {{-- ================= FEEDBACK INPUT SECTION ================= --}}
            <div class="max-w-2xl mx-auto pt-8 border-t border-gray-200">
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                    <div class="flex items-center gap-3 mb-4">
                        @php
                            $authUser = Auth::user();
                            $authAvatar = !empty($authUser->profile_photo_path)
                                ? asset('storage/' . $authUser->profile_photo_path)
                                : (!empty($authUser->avatar)
                                    ? asset('storage/' . $authUser->avatar)
                                    : 'https://ui-avatars.com/api/?name=' .
                                        urlencode($authUser->name) .
                                        '&background=2563EB&color=FFFFFF&bold=true');
                        @endphp
                        <img src="{{ $authAvatar }}" alt="{{ $authUser->name }}"
                            class="w-10 h-10 rounded-full object-cover border border-gray-300">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Share Your Feedback</h3>
                            <p class="text-xs text-gray-500">Posting as <span
                                    class="font-medium text-gray-700">{{ $authUser->name }}</span>
                                ({{ ucfirst($authUser->role) }})</p>
                        </div>
                    </div>

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="mb-4 p-3 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('feedback.store') }}" method="POST" class="space-y-4">
                        @csrf

                        {{-- Interactive Star Rating Input --}}
                        <div>
                            <label class="block mb-1.5 text-xs font-medium text-gray-700">Select Rating *</label>
                            <input type="hidden" name="rating" id="rating-input" value="{{ old('rating', 5) }}">
                            <div class="flex items-center gap-1.5" id="star-selector">
                                @for ($star = 1; $star <= 5; $star++)
                                    <button type="button" data-value="{{ $star }}"
                                        class="star-btn focus:outline-none transition-transform hover:scale-110"
                                        aria-label="Rate {{ $star }} stars">
                                        <svg class="w-7 h-7 text-amber-400" fill="currentColor" viewBox="0 0 22 20">
                                            <path
                                                d="M20.924 7.625a1.523 1.523 0 0 0-1.238-1.044l-5.051-.734-2.259-4.577a1.534 1.534 0 0 0-2.752 0L7.365 5.847l-5.051.734A1.535 1.535 0 0 0 1.463 9.2l3.656 3.563-.863 5.031a1.532 1.532 0 0 0 2.226 1.616L11 17.033l4.518 2.375a1.534 1.534 0 0 0 2.226-1.617l-.863-5.03L20.537 9.2a1.523 1.523 0 0 0 .387-1.575Z" />
                                        </svg>
                                    </button>
                                @endfor
                                <span id="rating-label" class="ml-2 text-xs font-medium text-gray-600">5 / 5
                                    (Excellent)</span>
                            </div>
                        </div>

                        {{-- Feedback Textarea --}}
                        <div>
                            <label for="message" class="block mb-1.5 text-xs font-medium text-gray-700">Your Feedback
                                *</label>
                            <textarea id="message" name="message" rows="3" required
                                placeholder="Write your feedback about courses, teachers, or the learning platform..."
                                class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5">{{ old('message') }}</textarea>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition">
                                Submit Feedback
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ratingInput = document.getElementById('rating-input');
            const ratingLabel = document.getElementById('rating-label');
            const starButtons = document.querySelectorAll('.star-btn');

            const labels = {
                1: '1 / 5 (Poor)',
                2: '2 / 5 (Fair)',
                3: '3 / 5 (Good)',
                4: '4 / 5 (Very Good)',
                5: '5 / 5 (Excellent)'
            };

            function updateStars(value) {
                ratingInput.value = value;
                ratingLabel.textContent = labels[value] || `${value} / 5`;

                starButtons.forEach(btn => {
                    const starVal = parseInt(btn.dataset.value, 10);
                    const svg = btn.querySelector('svg');
                    if (starVal <= value) {
                        svg.classList.remove('text-gray-300');
                        svg.classList.add('text-amber-400');
                    } else {
                        svg.classList.remove('text-amber-400');
                        svg.classList.add('text-gray-300');
                    }
                });
            }

            starButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    updateStars(parseInt(btn.dataset.value, 10));
                });
            });

            // Initialize stars with old/default rating
            updateStars(parseInt(ratingInput.value || 5, 10));
        });
    </script>

@endsection
