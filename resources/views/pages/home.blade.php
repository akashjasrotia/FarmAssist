@extends('layouts.main')

@section('title', 'FarmAssist - Home')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <!-- Hero Section -->
    <div class="relative rounded-3xl overflow-hidden bg-emerald-900 shadow-2xl mb-20">
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-900 to-green-800 opacity-90"></div>
        <div class="relative px-8 py-24 md:py-32 flex flex-col items-center text-center">
            <span class="px-4 py-1.5 rounded-full bg-emerald-800/50 text-emerald-100 text-sm font-semibold tracking-wide border border-emerald-500/30 mb-6 backdrop-blur-sm">
                Empowering the Future of Farming
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 tracking-tight">
                Grow Smarter with <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-300 to-emerald-200">FarmAssist</span>
            </h1>
            <p class="text-lg md:text-xl text-emerald-100 max-w-2xl mb-10 font-light leading-relaxed">
                Your intelligent companion for modern agriculture. Get real-time weather, AI crop recommendations, market prices, and disease detection all in one place.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('crops') }}" class="px-8 py-4 rounded-full bg-white text-emerald-900 font-bold text-lg shadow-xl hover:shadow-2xl transition-all transform hover:-translate-y-1">
                    Get Recommendations
                </a>
                <a href="{{ route('weather') }}" class="px-8 py-4 rounded-full bg-emerald-800/40 border border-emerald-400/30 text-white font-semibold text-lg hover:bg-emerald-800/60 transition-all backdrop-blur-md">
                    Check Weather Forecast
                </a>
            </div>
        </div>
    </div>

    <!-- Features Grid -->
    <div class="mb-12">
        <h2 class="text-3xl font-bold text-emerald-950 mb-2">Our Core Features</h2>
        <p class="text-emerald-700 mb-10">Everything you need to maximize your farm's potential.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature Card 1 -->
            <a href="{{ route('weather') }}" class="group block p-8 rounded-3xl bg-white/60 hover:bg-white border border-white/40 shadow-lg hover:shadow-xl transition-all backdrop-blur-md">
                <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Weather Analytics</h3>
                <p class="text-gray-600 leading-relaxed">Real-time localized weather forecasts, rainfall probability, and heatwave alerts to plan your activities.</p>
            </a>

            <!-- Feature Card 2 -->
            <a href="{{ route('crops') }}" class="group block p-8 rounded-3xl bg-white/60 hover:bg-white border border-white/40 shadow-lg hover:shadow-xl transition-all backdrop-blur-md">
                <div class="w-14 h-14 rounded-2xl bg-green-100 text-green-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Smart Crop Suggestions</h3>
                <p class="text-gray-600 leading-relaxed">AI-driven recommendations based on your soil type, region, climate, and historical data.</p>
            </a>

            <!-- Feature Card 3 -->
            <a href="{{ route('market') }}" class="group block p-8 rounded-3xl bg-white/60 hover:bg-white border border-white/40 shadow-lg hover:shadow-xl transition-all backdrop-blur-md">
                <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Live Market Prices</h3>
                <p class="text-gray-600 leading-relaxed">Track daily commodity prices across different local mandis to ensure you get the best value.</p>
            </a>

            <!-- Feature Card 4 -->
            <a href="{{ route('disease') }}" class="group block p-8 rounded-3xl bg-white/60 hover:bg-white border border-white/40 shadow-lg hover:shadow-xl transition-all backdrop-blur-md">
                <div class="w-14 h-14 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Disease Dictionary</h3>
                <p class="text-gray-600 leading-relaxed">Identify crop diseases instantly using our comprehensive visual database and get treatment suggestions.</p>
            </a>

            <!-- Feature Card 5 -->
            <a href="{{ route('fertilizer') }}" class="group block p-8 rounded-3xl bg-white/60 hover:bg-white border border-white/40 shadow-lg hover:shadow-xl transition-all backdrop-blur-md">
                <div class="w-14 h-14 rounded-2xl bg-teal-100 text-teal-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Fertilizer Guide</h3>
                <p class="text-gray-600 leading-relaxed">Optimize your nutrient usage with customized fertilizer calculations for optimal soil health.</p>
            </a>

            <!-- Feature Card 6 -->
            <a href="{{ route('schemes') }}" class="group block p-8 rounded-3xl bg-white/60 hover:bg-white border border-white/40 shadow-lg hover:shadow-xl transition-all backdrop-blur-md">
                <div class="w-14 h-14 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Govt Schemes</h3>
                <p class="text-gray-600 leading-relaxed">Stay updated on the latest government agricultural subsidies, loans, and insurance policies.</p>
            </a>
        </div>
    </div>
</div>
@endsection
