@extends('layouts.main')

@section('title', 'FarmAssist - Weather Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-emerald-950">Weather Dashboard</h1>
            <p class="text-emerald-700 mt-1">Real-time localized meteorological insights.</p>
        </div>
        <form action="{{ route('weather') }}" method="GET" class="relative w-full md:w-auto">
            <input type="text" name="city" value="{{ request('city') }}" placeholder="Search city..." class="w-full md:w-64 pl-10 pr-4 py-2.5 rounded-full border border-emerald-200 bg-white/70 backdrop-blur focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-shadow shadow-sm">
            <button type="submit" class="absolute left-3.5 top-3">
                <svg class="w-5 h-5 text-emerald-400 hover:text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </form>
    </div>

    @if(!$weatherData['success'])
        <div class="bg-red-50 text-red-700 p-6 rounded-3xl border border-red-200 mb-8 shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h3 class="font-bold text-lg">Failed to fetch weather data</h3>
            </div>
            <p>{{ $weatherData['message'] }}</p>
        </div>
    @else
        <!-- Main Weather Card -->
        <div class="rounded-3xl overflow-hidden bg-gradient-to-br from-blue-500 to-indigo-600 shadow-xl mb-8 relative">
            <!-- Abstract Shapes -->
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-white opacity-10 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-48 h-48 rounded-full bg-white opacity-10 blur-2xl"></div>
            
            <div class="relative p-8 md:p-10 text-white flex flex-col md:flex-row justify-between items-center md:items-start gap-8">
                <div class="flex flex-col items-center md:items-start text-center md:text-left">
                    <span class="text-blue-100 font-medium tracking-wide uppercase text-sm mb-2 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $weatherData['location'] }}
                    </span>
                    <div class="text-6xl md:text-8xl font-extrabold tracking-tighter mb-2">{{ $weatherData['current']['temperature'] }}°C</div>
                    <div class="text-xl md:text-2xl font-light text-blue-50">{{ $weatherData['current']['condition'] }}</div>
                    <div class="mt-6 flex gap-4 text-blue-100 text-sm">
                        <span class="bg-white/20 backdrop-blur px-3 py-1 rounded-full">H: {{ $weatherData['daily']['max_temp'] }}°</span>
                        <span class="bg-white/20 backdrop-blur px-3 py-1 rounded-full">L: {{ $weatherData['daily']['min_temp'] }}°</span>
                    </div>
                </div>
                <div class="w-32 h-32 md:w-48 md:h-48 text-white drop-shadow-2xl">
                    @if(str_contains(strtolower($weatherData['current']['condition']), 'clear'))
                        <!-- Sun Icon -->
                        <svg viewBox="0 0 100 100" class="w-full h-full text-yellow-300">
                            <circle cx="50" cy="50" r="20" fill="currentColor"/>
                            <path d="M50 15v-5m0 80v-5m35-35h5M10 50h5m25-25l-4-4m48 48l-4-4M25 75l-4 4m48-48l-4 4" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
                        </svg>
                    @elseif(str_contains(strtolower($weatherData['current']['condition']), 'rain'))
                        <!-- Rain Icon -->
                        <svg viewBox="0 0 100 100" class="w-full h-full text-gray-200">
                            <path d="M45 60 Q35 60 35 50 Q35 40 45 40 Q48 40 50 42 Q52 35 62 35 Q72 35 72 45 Q75 45 75 55 Q75 60 65 60 Z" fill="currentColor"/>
                            <line x1="45" y1="65" x2="40" y2="75" stroke="#93c5fd" stroke-width="4" stroke-linecap="round"/>
                            <line x1="55" y1="65" x2="50" y2="75" stroke="#93c5fd" stroke-width="4" stroke-linecap="round"/>
                            <line x1="65" y1="65" x2="60" y2="75" stroke="#93c5fd" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    @else
                        <!-- Cloud Icon -->
                        <svg viewBox="0 0 100 100" class="w-full h-full text-gray-100">
                            <path d="M45 60 Q35 60 35 50 Q35 40 45 40 Q48 40 50 42 Q52 35 62 35 Q72 35 72 45 Q75 45 75 55 Q75 60 65 60 Z" fill="currentColor"/>
                        </svg>
                    @endif
                </div>
            </div>
        </div>

        <!-- Weather Details Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <div class="bg-white/60 backdrop-blur border border-white/40 p-6 rounded-3xl shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-2">
                    <div class="text-emerald-500 bg-emerald-100 p-2 rounded-xl"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div>
                    <h3 class="text-gray-500 font-medium">UV Index</h3>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $weatherData['daily']['uv_index'] }}</p>
                <p class="{{ $weatherData['daily']['uv_index'] > 5 ? 'text-red-500' : 'text-green-500' }}">
                    {{ $weatherData['daily']['uv_index'] > 5 ? 'High UV Index' : 'Low UV Index' }}
                </p>          
                </div>
            
            <div class="bg-white/60 backdrop-blur border border-white/40 p-6 rounded-3xl shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-2">
                    <div class="text-blue-500 bg-blue-100 p-2 rounded-xl"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg></div>
                    <h3 class="text-gray-500 font-medium">Humidity</h3>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $weatherData['current']['humidity'] }}%</p>
            </div>

            <div class="bg-white/60 backdrop-blur border border-white/40 p-6 rounded-3xl shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-2">
                    <div class="text-cyan-500 bg-cyan-100 p-2 rounded-xl"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg></div>
                    <h3 class="text-gray-500 font-medium">Wind</h3>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $weatherData['current']['wind_speed'] }} <span class="text-sm font-normal text-gray-500">km/h</span></p>
            </div>

            <div class="bg-white/60 backdrop-blur border border-white/40 p-6 rounded-3xl shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-2">
                    <div class="text-indigo-500 bg-indigo-100 p-2 rounded-xl"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg></div>
                    <h3 class="text-gray-500 font-medium">Pressure</h3>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $weatherData['current']['pressure'] }} <span class="text-sm font-normal text-gray-500">hPa</span></p>
            </div>
        </div>
    @endif
</div>
@endsection
