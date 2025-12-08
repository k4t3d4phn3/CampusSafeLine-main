@extends('layouts.app')

@section('title', 'Add User')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded">

    {{-- Back Button --}}
    <div class="mb-4">
        <a href="{{ route('admin.users') }}" class="inline-block text-gray-600 hover:text-gray-800 hover:underline">
            &larr; Back
        </a>
    </div>

    <h2 class="text-2xl font-bold mb-6">Add New User</h2>

    {{-- Display Validation Errors --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        {{-- Name --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium text-gray-700">Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="w-full border-gray-300 rounded px-3 py-2 focus:ring focus:ring-green-200 focus:border-green-500" required>
        </div>

        {{-- Email --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="w-full border-gray-300 rounded px-3 py-2 focus:ring focus:ring-green-200 focus:border-green-500" required>
        </div>

        {{-- Role --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium text-gray-700">Role</label>
            <select name="role"
                class="w-full border-gray-300 rounded px-3 py-2 focus:ring focus:ring-green-200 focus:border-green-500"
                required>
                <option value="">-- Select Role --</option>
                <option value="officer" {{ old('role') == 'officer' ? 'selected' : '' }}>Officer</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        {{-- Status --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium text-gray-700">Status</label>
            <select name="is_active"
                class="w-full border-gray-300 rounded px-3 py-2 focus:ring focus:ring-green-200 focus:border-green-500"
                required>
                <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        {{-- Password --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium text-gray-700">Password</label>
            <div class="relative">
                <input type="password" id="password" name="password"
                    class="w-full border-gray-300 rounded px-3 py-2 pr-10 focus:ring focus:ring-green-200 focus:border-green-500"
                    required>

                {{-- Eye Icon --}}
                <button type="button" onclick="togglePassword('password', 'eye1')"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500">
                    <svg id="eye1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Confirm Password --}}
        <div class="mb-6">
            <label class="block mb-1 font-medium text-gray-700">Confirm Password</label>
            <div class="relative">
                <input type="password" id="password_confirmation" name="password_confirmation"
                    class="w-full border-gray-300 rounded px-3 py-2 pr-10 focus:ring focus:ring-green-200 focus:border-green-500"
                    required>

                {{-- Eye Icon --}}
                <button type="button" onclick="togglePassword('password_confirmation', 'eye2')"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500">
                    <svg id="eye2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex items-center gap-3 mt-4">
            <button type="submit"
                class="bg-green-600 text-indigo-600 dark:text-white px-6 py-2 rounded-lg shadow-md hover:bg-indigo-700 hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-opacity-50">
                Save User
            </button>

            <a href="{{ route('admin.users') }}"
                class="bg-gray-200 text-gray-700 px-5 py-2 rounded hover:bg-gray-300 transition">
                Cancel
            </a>
        </div>
    </form>
</div>

{{-- Password Toggle Script --}}
<script>
    function togglePassword(inputId, eyeId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(eyeId);

        if (input.type === "password") {
            input.type = "text";
            icon.setAttribute("stroke", "green");
        } else {
            input.type = "password";
            icon.setAttribute("stroke", "currentColor");
        }
    }
</script>

@endsection
