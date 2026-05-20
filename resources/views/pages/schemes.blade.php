@extends('layouts.main')

@section('title', 'FarmAssist - Government Schemes')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-12 text-center max-w-3xl mx-auto">
        <h1 class="text-4xl font-bold text-emerald-950 mb-4">Government Agricultural Schemes</h1>
        <p class="text-lg text-emerald-700">Stay informed about financial aid, subsidies, and insurance programs available for your farming needs.</p>
    </div>

    <!-- Featured Scheme -->
    <div class="bg-gradient-to-r from-emerald-600 to-teal-700 rounded-3xl p-8 md:p-10 text-white shadow-2xl mb-12 relative overflow-hidden">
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
        
        <!-- List Item 1 -->
        <div class="bg-white rounded-3xl p-8 shadow-md border border-emerald-100 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Pradhan Mantri Fasal Bima Yojana (PMFBY)</h3>
                    <p class="text-gray-600 mb-4 text-sm leading-relaxed">Comprehensive insurance cover against failure of the crop, helping in stabilizing the income of farmers and encouraging them to adopt innovative practices.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full">Insurance</span>
                        <a href="#" class="text-emerald-700 font-medium hover:text-emerald-900 text-sm">View Details →</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- List Item 2 -->
        <div class="bg-white rounded-3xl p-8 shadow-md border border-emerald-100 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">PM KUSUM Scheme</h3>
                    <p class="text-gray-600 mb-4 text-sm leading-relaxed">Financial assistance for installing standalone solar agriculture pumps and for solarization of existing grid-connected agriculture pumps.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-3 py-1 rounded-full">Subsidy & Tech</span>
                        <a href="#" class="text-emerald-700 font-medium hover:text-emerald-900 text-sm">View Details →</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- List Item 3 -->
        <div class="bg-white rounded-3xl p-8 shadow-md border border-emerald-100 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Soil Health Card Scheme</h3>
                    <p class="text-gray-600 mb-4 text-sm leading-relaxed">Provides information to farmers on nutrient status of their soil along with recommendation on appropriate dosage of nutrients to be applied.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-3 py-1 rounded-full">Resource Access</span>
                        <a href="#" class="text-emerald-700 font-medium hover:text-emerald-900 text-sm">View Details →</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- List Item 4 -->
        <div class="bg-white rounded-3xl p-8 shadow-md border border-emerald-100 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-teal-100 text-teal-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Kisan Credit Card (KCC)</h3>
                    <p class="text-gray-600 mb-4 text-sm leading-relaxed">Aims to provide adequate and timely credit support from the banking system to farmers for their short-term crop credit requirements.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-semibold text-teal-600 bg-teal-50 px-3 py-1 rounded-full">Financial Loan</span>
                        <a href="#" class="text-emerald-700 font-medium hover:text-emerald-900 text-sm">View Details →</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
