@extends('layouts.main')

@section('title', 'FarmAssist - Login')

@section('content')
<div class="max-w-md mx-auto mt-20 px-4 sm:px-6 ">
    <div class=" bg-white/80 backdrop-blur-xl rounded-3xl p-8 shadow-2xl border border-white/50">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-emerald-900 mb-2">Welcome Back</h1>
            <p class="text-emerald-700">Log in to access your dashboard and queries.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm font-medium border border-red-100">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-emerald-800 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
            </div>
            
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-sm font-semibold text-emerald-800">Password</label>
                </div>
                <input type="password" name="password" required class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
            </div>

            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded">
                <label for="remember" class="ml-2 block text-sm text-gray-700">Remember me</label>
            </div>

            <button type="submit" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-bold text-lg shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                Sign In
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-sm text-gray-600">
                Don't have an account? 
                <a href="{{ route('register') }}" class="font-bold text-emerald-600 hover:text-emerald-800 transition-colors">Create one now</a>
            </p>
        </div>
    </div>
</div>
@endsection
