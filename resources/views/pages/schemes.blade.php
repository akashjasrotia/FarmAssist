@extends('layouts.main')

@section('title', 'FarmAssist - Government Schemes')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-12 text-center max-w-3xl mx-auto">
        <h1 class="text-4xl font-bold text-emerald-950 mb-4">Government Agricultural Schemes</h1>
        <p class="text-lg text-emerald-700">Stay informed about financial aid, subsidies, and insurance programs available for your farming needs.</p>
    </div>

    <div class="bg-linear-to-r from-emerald-600 to-teal-700 rounded-3xl p-8 md:p-10 text-white shadow-2xl mb-12 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2"></div>
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
            <div class="max-w-2xl">
                <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur text-white text-xs font-bold uppercase rounded-full tracking-wider mb-4 border border-white/30">Featured Program</span>
                <h2 class="text-3xl font-bold mb-3">PM Kisan Samman Nidhi</h2>
                <p class="text-emerald-50 text-lg mb-6 leading-relaxed">Direct income support of ₹6,000 per year provided to all landholding farmer families across the country in three equal installments.</p>
                <div class="flex gap-4">
                    <button class="px-6 py-3 bg-white text-emerald-900 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all">Apply Now</button>
                    <button class="px-6 py-3 bg-emerald-800/40 text-white border border-emerald-400/30 rounded-xl font-bold hover:bg-emerald-800/60 transition-all backdrop-blur">Check Status</button>
                </div>
            </div>
            <div class="hidden md:flex w-32 h-32 bg-white/10 backdrop-blur rounded-full items-center justify-center border border-white/20">
                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Scheme List -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        @php
            $items = $schemesData['items'] ?? [];
            $isLive = $schemesData['is_live'] ?? false;
        @endphp

        @if($isLive)
            <div class="col-span-full text-right text-sm text-emerald-600">Showing live government schemes (updated hourly)</div>
        @endif

        @foreach($items as $scheme)
            <div class="bg-white rounded-3xl p-8 shadow-md border border-emerald-100 hover:shadow-lg transition-shadow">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $scheme['title'] }}</h3>
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">{{ Str::limit($scheme['description'] ?? '', 220) }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full">{{ $scheme['category'] ?? 'General' }}</span>
                            <a href="{{ $scheme['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 font-medium hover:text-emerald-900 text-sm">View Details →</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>
@endsection
