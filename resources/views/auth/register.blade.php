@extends('layouts.main')

@section('title', 'FarmAssist - Register')

@section('content')
<div class="max-w-2xl mx-auto mt-16 px-4 sm:px-6 mb-20">
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-8 md:p-12 shadow-2xl border border-white/50">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-emerald-900 mb-2">Join FarmAssist</h1>
            <p class="text-emerald-700">Create your account to ask queries and access personalized features.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm font-medium border border-red-100">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-emerald-800 mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-emerald-800 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-emerald-800 mb-2">Phone (Optional)</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-emerald-800 mb-2">Location / Village (Optional)</label>
                    <input type="text" name="location" value="{{ old('location') }}" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-emerald-800 mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-emerald-800 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
                </div>
            </div>

            <button type="submit" class="w-full py-4 mt-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-bold text-lg shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                Create Account
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-sm text-gray-600">
                Already have an account? 
                <a href="{{ route('login') }}" class="font-bold text-emerald-600 hover:text-emerald-800 transition-colors">Sign in here</a>
            </p>
        </div>
    </div>
</div>
@endsection
