@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col justify-start items-center pt-2 bg-gray-100 dark:bg-gray-900">
    <div class="w-full sm:max-w-md px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg mt-2">
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-900 dark:text-gray-100">Register</h2>

        {{-- ✅ Success Message --}}
        @if (session('success'))
            <div class="mb-6 text-center animate-fade-in">
                <div class="p-3 text-sm text-green-700 bg-green-100 rounded-md mb-3">
                    {{ session('success') }}
                </div>
                <a href="{{ route('login') }}" 
                    class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 
                           transition duration-150 ease-in-out">
                    Go to Login
                </a>
            </div>
        @else
            {{-- ❌ Error Messages --}}
            @if ($errors->any())
                <div class="mb-4 p-3 text-sm text-red-700 bg-red-100 rounded-md">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ✅ Registration Form --}}
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 
                               dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 
                               focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                </div>

                <!-- Email -->
                <div class="mt-4">
                    <label for="email" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 
                               dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 
                               focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <label for="password" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required
                            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 
                                   dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 
                                   focus:ring focus:ring-indigo-200 focus:ring-opacity-50 pr-10">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer"
                              onclick="togglePassword('password', 'eye1')">
                            <i id="eye1" class="fa-solid fa-eye text-gray-500"></i>
                        </span>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <label for="password_confirmation" class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                        Confirm Password
                    </label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 
                                   dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 
                                   focus:ring focus:ring-indigo-200 focus:ring-opacity-50 pr-10">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer"
                              onclick="togglePassword('password_confirmation', 'eye2')">
                            <i id="eye2" class="fa-solid fa-eye text-gray-500"></i>
                        </span>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-between mt-6">
                    <a href="{{ route('login') }}" 
                        class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                        Already have an account? 
                        <span class="font-semibold underline">Login here</span>
                    </a>

                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent 
                               rounded-md font-semibold text-xs text-white uppercase tracking-widest 
                               hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none 
                               focus:border-indigo-900 focus:ring ring-indigo-300 
                               disabled:opacity-25 transition ease-in-out duration-150">
                        Register
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>

{{-- Toggle Password JS --}}
<script>
    function togglePassword(inputId, eyeId) {
        const input = document.getElementById(inputId);
        const eye = document.getElementById(eyeId);
        if (input.type === "password") {
            input.type = "text";
            eye.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = "password";
            eye.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection
