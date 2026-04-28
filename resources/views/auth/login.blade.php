<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - {{ config('app.name', 'Project Management') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC]">
    <div class="min-h-screen flex items-center justify-center p-6 lg:p-8">
        <main class="w-full max-w-md" x-data="authForm()">
            <div class="space-y-8">
                <!-- Header -->
                <div class="text-center space-y-2">
                    <h1 class="text-3xl font-semibold">Welcome Back</h1>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                        Sign in to your account to continue
                    </p>
                </div>

                <!-- Login Form -->
                <form @submit.prevent="handleLogin" class="space-y-6">
                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-medium">
                            Email Address
                        </label>
                        <input
                            type="email"
                            id="email"
                            x-model="form.email"
                            @input="clearFieldError('email')"
                            placeholder="name@example.com"
                            class="w-full px-4 py-2.5 border rounded-lg bg-white dark:bg-[#161615] border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 transition"
                            :class="{ 'border-red-500 dark:border-red-400': errors.email }"
                            required
                        />
                        <template x-if="errors.email">
                            <p class="text-sm text-red-600 dark:text-red-400" x-text="errors.email"></p>
                        </template>
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-medium">
                                Password
                            </label>
                            <a href="#" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">
                                Forgot password?
                            </a>
                        </div>
                        <input
                            type="password"
                            id="password"
                            x-model="form.password"
                            @input="clearFieldError('password')"
                            placeholder="••••••••"
                            class="w-full px-4 py-2.5 border rounded-lg bg-white dark:bg-[#161615] border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 transition"
                            :class="{ 'border-red-500 dark:border-red-400': errors.password }"
                            required
                        />
                        <template x-if="errors.password">
                            <p class="text-sm text-red-600 dark:text-red-400" x-text="errors.password"></p>
                        </template>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center gap-2">
                        <input
                            type="checkbox"
                            id="remember"
                            x-model="form.remember"
                            class="w-4 h-4 rounded border-[#e3e3e0] dark:border-[#3E3E3A] cursor-pointer"
                        />
                        <label for="remember" class="text-sm cursor-pointer">
                            Remember me
                        </label>
                    </div>

                    <!-- Error Alert -->
                    <template x-if="errors.general">
                        <div class="p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                            <p class="text-sm text-red-800 dark:text-red-200" x-text="errors.general"></p>
                        </div>
                    </template>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="isLoading"
                        class="w-full px-4 py-2.5 rounded-lg bg-[#1b1b18] dark:bg-white text-white dark:text-[#1b1b18] font-medium hover:bg-black dark:hover:bg-[#e3e3e0] transition disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                    >
                        <span x-show="!isLoading">Sign In</span>
                        <span x-show="isLoading" class="flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Signing in...
                        </span>
                    </button>
                </form>

                <!-- Footer Link -->
                <div class="text-center text-sm">
                    <span class="text-[#706f6c] dark:text-[#A1A09A]">Don't have an account?</span>
                    <a href="#" class="ml-1 text-blue-600 dark:text-blue-400 hover:underline font-medium">
                        Create one
                    </a>
                </div>
            </div>
        </main>
    </div>

    @vite('resources/js/auth.js')
</body>
</html>
