@extends('layouts.main')

@section('title', 'FarmAssist - Login')

@section('content')

<div class="min-h-[85vh] flex items-center justify-center px-4 sm:px-6 lg:px-8 py-16">

    <div class="w-full max-w-md">

        <!-- CARD -->
        <div class="relative bg-white/90 backdrop-blur-xl rounded-[32px] p-8 md:p-10 shadow-2xl border border-white/60 overflow-hidden">

            <!-- TOP GRADIENT -->
            <div class="absolute inset-x-0 top-0 h-2 bg-gradient-to-r from-emerald-500 via-green-500 to-teal-500"></div>

            <!-- LOGO -->
            <div class="flex justify-center mb-6">

                <div class="w-20 h-20 rounded-3xl bg-emerald-100 flex items-center justify-center shadow-inner">

                    <svg class="w-10 h-10 text-emerald-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 2L4 5v6c0 5 3.5 9.74 8 11 4.5-1.26 8-6 8-11V5l-8-3z">
                        </path>

                    </svg>

                </div>
            </div>

            <!-- TITLE -->
            <div class="text-center mb-8">

                <h1 class="text-4xl font-extrabold text-emerald-950 mb-2">
                    Welcome Back
                </h1>

                <p class="text-emerald-700 text-base">
                    Login to continue using FarmAssist AI
                </p>

            </div>

            <!-- ERROR -->
            @if($errors->any())

                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-red-700 text-sm font-medium">
                    {{ $errors->first() }}
                </div>

            @endif

            <!-- FORM -->
            <form method="POST"
                action="{{ route('login') }}"
                class="space-y-6">

                @csrf

                <!-- EMAIL -->
                <div>

                    <label class="block text-sm font-semibold text-emerald-900 mb-2">
                        Email Address
                    </label>

                    <div class="relative">

                        <input type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="Enter your email"
                            class="w-full rounded-2xl border border-emerald-200 bg-emerald-50/40 px-5 py-4 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all">

                    </div>

                </div>

                <!-- PASSWORD -->
                <div>

                    <div class="flex items-center justify-between mb-2">

                        <label class="block text-sm font-semibold text-emerald-900">
                            Password
                        </label>

                    </div>

                    <input type="password"
                        name="password"
                        required
                        placeholder="Enter your password"
                        class="w-full rounded-2xl border border-emerald-200 bg-emerald-50/40 px-5 py-4 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all">

                </div>

                <!-- REMEMBER -->
                <div class="flex items-center justify-between">

                    <label class="flex items-center gap-3 cursor-pointer">

                        <input id="remember"
                            name="remember"
                            type="checkbox"
                            class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">

                        <span class="text-sm text-gray-700">
                            Remember me
                        </span>

                    </label>

                </div>

                <!-- BUTTON -->
                <button type="submit"
                    class="w-full py-4 rounded-2xl bg-emerald-600  text-white font-bold text-lg shadow-lg  transition-all duration-300">

                    Sign In

                </button>

            </form>

            <!-- REGISTER -->
            <div class="mt-8 text-center">

                <p class="text-gray-600 text-sm">

                    Don't have an account?

                    <a href="{{ route('register') }}"
                        class="font-bold text-emerald-600 hover:text-emerald-800 transition-colors">

                        Create one now

                    </a>

                </p>

            </div>

        </div>

    </div>

</div>

@endsection