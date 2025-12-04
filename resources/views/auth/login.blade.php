@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-900 dark:text-gray-100">Login</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
<!-- Password -->
<div class="mt-4">
    <label for="password" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Password</label>

    <div class="relative">
        <input id="password" type="password" name="password" required
            class="block mt-1 w-full rounded-md shadow-sm pr-12 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">

        <!-- Eye Icon -->
        <span id="togglePassword"
            class="absolute inset-y-0 right-0 flex items-center w-10 justify-center cursor-pointer text-gray-500 dark:text-gray-300">
            <i id="passwordIcon" class="fa-solid fa-eye"></i>
        </span>
    </div>

    @error('password')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>


            <!-- Role -->
            <div class="mt-4">
                <label for="role" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Login as</label>

                <select id="role" name="role" required
                    class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-700 
                           dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 
                           focus:ring focus:ring-indigo-200 focus:ring-opacity-50">

                    <option value="" disabled selected>Select role</option>
                    <option value="admin">Admin</option>
                    <option value="officer">Officer</option>
                    <option value="reporter">Reporter</option>
                </select>

                @error('role')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="mt-4">
                <label class="flex items-center">
                    <input type="checkbox" name="remember"
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Remember me</span>
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-between mt-6">
                <a href="{{ route('register') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                    Don’t have an account?
                    <span class="font-semibold underline">Register here</span>
                </a>

                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                    Login
                </button>
            </div>
        </form>

        <!-- Google Login -->
        <div class="mt-8 border-t border-gray-300 dark:border-gray-700 pt-6">
            <p class="text-center text-sm text-gray-600 dark:text-gray-400 mb-4">
                Or sign in using your <strong>school Google account</strong>
            </p>

            <a href="{{ route('google.redirect') }}"
               class="flex items-center justify-center gap-2 w-full px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-md hover:bg-gray-100 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800 transition">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5">
                <span class="font-medium">Login with Google</span>
            </a>
        </div>
    </div>
</div>

<!-- Font Awesome (eye icon) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>

<script>
    document.getElementById("togglePassword").addEventListener("click", function () {
        const passwordInput = document.getElementById("password");
        const icon = document.getElementById("passwordIcon");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            icon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            passwordInput.type = "password";
            icon.classList.replace("fa-eye-slash", "fa-eye");
        }
    });
</script>
@endsection
