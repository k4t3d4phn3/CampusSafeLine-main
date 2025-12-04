@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900 p-6">
    <div class="w-full max-w-2xl bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8">

        {{-- Page Title --}}
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-200 mb-10 text-center">Settings</h1>

        {{-- PROFILE INFORMATION SECTION --}}
        <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-xl shadow-inner border border-gray-200 dark:border-gray-600 mb-12">

            <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-200 mb-6 text-center">
                Profile Information
            </h2>

            {{-- Profile Photo Upload Form --}}
            <div class="flex flex-col items-center mb-8">
                <form action="{{ route('reporter.settings.update-photo') }}"
                      method="POST" enctype="multipart/form-data" id="photoForm" class="relative">
                    @csrf
                    @method('PATCH')

                    <label for="profile_photo" class="cursor-pointer group">
                        <div class="w-28 h-28 rounded-full border-4 border-indigo-400 overflow-hidden shadow-md relative">

                            {{-- Avatar Image --}}
                            <img id="profilePreview"
                                src="{{ auth()->user()->profile_photo 
                                    ? asset('storage/profile_photos/' . auth()->user()->profile_photo) 
                                    : 'https://via.placeholder.com/150?text=Photo' }}"
                              style="width: 60px; height: 60px; max-width: 60px; max-height: 60px;">

                            {{-- Hover Camera --}}
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 
                                        flex items-center justify-center transition duration-300 rounded-full">
                                <i class="fas fa-camera text-white text-xl opacity-0 group-hover:opacity-100 transition"></i>
                            </div>
                        </div>
                    </label>

                    <input type="file" id="profile_photo" name="profile_photo" 
                           class="hidden" accept="image/*" onchange="previewAndSubmit()">
                </form>

                @error('profile_photo')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Profile Fields Form --}}
            <form action="{{ route('reporter.settings.update-photo') }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                    <input type="text" name="name" id="name" 
                           value="{{ old('name', auth()->user()->name) }}"
                           class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm 
                                  focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:text-white">
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                    <input type="email" name="email" id="email" 
                           value="{{ old('email', auth()->user()->email) }}"
                           class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm 
                                  focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:text-white">
                </div>

                {{-- Student ID --}}
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Student ID</label>
                    <input type="text" name="student_id" id="student_id"
                           value="{{ old('student_id', auth()->user()->student_id) }}"
                           class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm 
                                  focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:text-white">
                </div>

                <div class="text-center pt-4">
                    <button type="submit"
                        class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>


        {{-- CHANGE PASSWORD SECTION --}}
        <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-xl shadow-inner border border-gray-200 dark:border-gray-600">

            <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-200 mb-6 text-center">
                Change Password
            </h2>

            <form action="{{ route('reporter.settings.update-password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                {{-- Current Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Current Password</label>
                    <input type="password" name="current_password"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm 
                               focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:text-white">
                </div>

                {{-- New Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">New Password</label>
                    <input type="password" name="password"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm 
                               focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:text-white">
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirm New Password</label>
                    <input type="password" name="password_confirmation"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm 
                               focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-600 dark:text-white">
                </div>

                <div class="text-center pt-4">
                    <button type="submit"
                        class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                        Change Password
                    </button>
                </div>
            </form>

        </div>

    </div>
</div>

{{-- JS Preview --}}
<script>
function previewAndSubmit() {
    const fileInput = document.getElementById('profile_photo');
    const previewImg = document.getElementById('profilePreview');
    const form = document.getElementById('photoForm');

    if (fileInput.files && fileInput.files[0]) {
        const reader = new FileReader();

        reader.onload = e => {
            previewImg.src = e.target.result;
        };

        reader.readAsDataURL(fileInput.files[0]);

        setTimeout(() => form.submit(), 300);
    }
}
</script>

@endsection
