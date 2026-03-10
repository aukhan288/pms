@extends('layouts.fullscreen-layout')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900">
    <div class="w-full max-w-sm bg-white dark:bg-gray-900 rounded-2xl shadow-lg overflow-hidden">
        <div class="p-8">
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white mb-2">Sign In</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                Enter your email and password to sign in!
            </p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="space-y-5">

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" placeholder="info@gmail.com"
                            class="mt-2 w-full h-11 rounded-lg border border-gray-300 px-4 text-sm dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <div x-data="{ showPassword: false }" class="relative mt-2">
                            <input :type="showPassword ? 'text' : 'password'"
                                name="password" 
                                placeholder="Enter your password"
                                class="w-full h-11 rounded-lg border border-gray-300 px-4 pr-11 text-sm dark:bg-gray-900 dark:border-gray-700 dark:text-white">

                            <span @click="showPassword = !showPassword"
                                class="absolute right-4 top-1/2 -translate-y-1/2 cursor-pointer text-gray-500">
                                <svg x-show="!showPassword" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 4a8 8 0 100 16 8 8 0 000-16z" />
                                </svg>
                                <svg x-show="showPassword" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 4a8 8 0 100 16 8 8 0 000-16z" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div>
                        <button type="submit"
                            class="w-full h-11 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700">
                            Sign In
                        </button>
                    </div>

                    <!-- Footer -->
                    <p class="text-center text-sm text-gray-500 dark:text-gray-400">
                        Don't have an account?
                        <a href="/signup" class="text-blue-600 hover:text-blue-700">Sign Up</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
