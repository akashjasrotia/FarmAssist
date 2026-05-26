@extends('layouts.main')

@section('title', 'FarmAssist - Market Prices')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row justify-between items-start md:flex-end gap-6 mb-10">
        <div>
            <h1 class="text-3xl font-bold text-emerald-950 mb-2">Live Market Prices</h1>
            <p class="text-emerald-700">Track daily commodity rates across local Mandis.</p>
        </div>
        
        <form action="{{ route('market') }}" method="GET" class="flex gap-4 w-full md:w-auto">
            <select name="state" class="px-4 py-2.5 rounded-xl border border-emerald-200 bg-white shadow-sm focus:ring-2 focus:ring-emerald-500 outline-none text-gray-700">
                <option value="Punjab" {{ $state == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                <option value="Haryana" {{ $state == 'Haryana' ? 'selected' : '' }}>Haryana</option>
                <option value="Maharashtra" {{ $state == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                <option value="Gujarat" {{ $state == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
            </select>
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 text-white rounded-xl font-bold shadow-md hover:bg-emerald-700 transition-colors">
                Search
            </button>
        </form>
    </div>

    <!-- @if(isset($marketData['is_simulated']) && $marketData['is_simulated'])
        <div class="bg-amber-50 text-amber-800 p-5 rounded-2xl border border-amber-200 mb-8 shadow-sm flex gap-4 items-start">
            <svg class="w-6 h-6 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <h3 class="font-bold">Using Simulated Baseline Data</h3>
                <p class="text-sm mt-1">To connect to the live Government Market API, register for a free key at <strong>data.gov.in</strong> and add it to your <code>.env</code> file as <code>MARKET_API_KEY=your_key</code>.</p>
            </div>
        </div>
    @endif -->

    @if(!$marketData['success'])
        <div class="bg-red-50 text-red-700 p-6 rounded-3xl border border-red-200 mb-8 shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <h3 class="font-bold text-lg">Unable to load market data</h3>
            </div>
            <p>{{ $marketData['message'] ?? 'An error occurred.' }}</p>
        </div>
    @else
        <!-- Market Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <!-- Card 1 -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-emerald-100 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <p class="text-sm text-gray-500 font-medium mb-1">Top Commodity Avg ({{ $marketData['overview']['top_commodity'] }})</p>
                    <p class="text-2xl font-bold text-gray-900">₹{{ number_format($marketData['overview']['avg_price']) }} <span class="text-sm font-normal text-gray-500">/ quintal</span></p>
                    <p class="text-sm {{ $marketData['overview']['trend'] === 'up' ? 'text-green-500' : 'text-red-500' }} mt-2 flex items-center gap-1 font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $marketData['overview']['trend'] === 'up' ? 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6' : 'M13 17h8m0 0V9m0 8l-8-8-4 4-6-6' }}"></path>
                        </svg>
                        {{ $marketData['overview']['trend_percentage'] }}% variation
                    </p>
                </div>
                <div class="w-16 h-16 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            
            <!-- Card 2 -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-emerald-100 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <p class="text-sm text-gray-500 font-medium mb-1">State Focus</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $state }}</p>
                    <p class="text-sm text-gray-500 mt-2 flex items-center gap-1 font-medium">
                        Showing {{ count($marketData['records']) }} active listings
                    </p>
                </div>
                <div class="w-16 h-16 rounded-full bg-blue-50 flex items-center justify-center text-blue-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-emerald-100 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <p class="text-sm text-gray-500 font-medium mb-1">Market Sentiment</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $marketData['overview']['trend'] === 'up' ? 'Bullish' : 'Bearish' }}</p>
                    <p class="text-sm text-emerald-600 mt-2 flex items-center gap-1 font-medium">
                        Based on volume & rates
                    </p>
                </div>
                <div class="w-16 h-16 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white rounded-3xl shadow-lg border border-emerald-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-emerald-50 text-emerald-900 border-b border-emerald-100">
                            <th class="py-4 px-6 font-semibold">Commodity</th>
                            <th class="py-4 px-6 font-semibold">Market / District</th>
                            <th class="py-4 px-6 font-semibold text-right">Min Price (₹)</th>
                            <th class="py-4 px-6 font-semibold text-right">Max Price (₹)</th>
                            <th class="py-4 px-6 font-semibold text-right">Modal Price (₹)</th>
                            <th class="py-4 px-6 font-semibold text-center">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-50 text-gray-700">
                        @foreach($marketData['records'] as $record)
                            <tr class="hover:bg-emerald-50/50 transition-colors">
                                <td class="py-4 px-6 font-medium flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> {{ $record['commodity'] }}
                                </td>
                                <td class="py-4 px-6">{{ $record['market'] }}, {{ $record['district'] }}</td>
                                <td class="py-4 px-6 text-right">{{ $record['min_price'] }}</td>
                                <td class="py-4 px-6 text-right">{{ $record['max_price'] }}</td>
                                <td class="py-4 px-6 text-right font-bold text-gray-900">{{ $record['modal_price'] }}</td>
                                <td class="py-4 px-6 text-center text-sm text-gray-500">{{ $record['date'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
