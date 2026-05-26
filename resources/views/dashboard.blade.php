@extends('layouts.main')

@section('title', 'FarmAssist - Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Welcome Header -->
    <div class="bg-linear-to-r from-emerald-600 to-teal-700 rounded-3xl p-8 md:p-10 text-white shadow-xl mb-10 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2"></div>
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur text-white text-xs font-bold uppercase rounded-full tracking-wider mb-4 border border-white/30">Farmer Profile</span>
                <h1 class="text-3xl md:text-4xl font-bold mb-2">Welcome back, {{ $user->name }}!</h1>
                <p class="text-emerald-50 text-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    {{ $user->location ?? 'Location not set' }}
                </p>
            </div>
            <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-4 text-center">
                <p class="text-sm font-medium text-emerald-100 mb-1">Total Queries</p>
                <p class="text-3xl font-extrabold">{{ $myQueries->count() }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Profile Info Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-3xl p-6 shadow-md border border-emerald-100">
                <h3 class="text-xl font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">Personal Details</h3>
                <ul class="space-y-4">
                    <li>
                        <span class="block text-sm text-gray-500 font-medium">Email</span>
                        <span class="text-gray-900">{{ $user->email }}</span>
                    </li>
                    <li>
                        <span class="block text-sm text-gray-500 font-medium">Phone Number</span>
                        <span class="text-gray-900">{{ $user->phone ?? 'Not provided' }}</span>
                    </li>
                    <li>
                        <span class="block text-sm text-gray-500 font-medium">Account Role</span>
                        <span class="inline-block mt-1 px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full capitalize">{{ $user->role }}</span>
                    </li>
                </ul>
                <button class="w-full mt-6 py-2.5 border-2 border-emerald-600 text-emerald-600 rounded-xl font-bold hover:bg-emerald-50 transition-colors">
                    Edit Profile
                </button>
            </div>

            <!-- Quick Actions -->
            <div class="bg-linear-to-br from-amber-50 to-orange-50 rounded-3xl p-6 border border-orange-100 shadow-sm">
                <h3 class="text-lg font-bold text-amber-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('weather') }}" class="flex items-center gap-3 p-3 bg-white rounded-xl shadow-sm hover:shadow transition-shadow text-gray-700 font-medium">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-500 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg></div>
                        Check Weather
                    </a>
                    <a href="{{ route('market') }}" class="flex items-center gap-3 p-3 bg-white rounded-xl shadow-sm hover:shadow transition-shadow text-gray-700 font-medium">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-500 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                        Live Market Prices
                    </a>
                </div>
            </div>
        </div>


        <!-- My Queries Section -->
        <div class="lg:col-span-2 mb-12">
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-md border border-emerald-100 h-full mb-10">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Your Queries</h2>
                    <button id="openQueryBtn" type="button" class="px-4 py-2 bg-emerald-600 text-white rounded-xl font-bold text-sm shadow hover:bg-emerald-700 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        New Query
                    </button>
                </div>
                <!-- New Query Form (hidden by default) -->
                <div id="newQueryForm" class="mb-6 bg-white p-6 rounded-2xl border border-emerald-50 shadow-sm hidden">
                    @if(session('success'))
                        <div class="text-sm text-emerald-700 mb-4">{{ session('success') }}</div>
                    @endif
                    <form method="POST" action="{{ route('queries.store') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                            <input name="title" type="text" required class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-emerald-500 outline-none">
                            @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" rows="4" required class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-emerald-500 outline-none"></textarea>
                            @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-xl font-bold">Submit Query</button>
                            <button type="button" id="cancelQueryBtn" class="px-4 py-2 border rounded-xl">Cancel</button>
                        </div>
                    </form>
                </div>
                @if($myQueries->isEmpty())
                    <div class="text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm text-gray-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">No queries yet</h3>
                        <p class="text-gray-500 mb-4">Have a question about your crops? Ask our experts.</p>
                        <button class="text-emerald-600 font-bold hover:underline">Ask your first question</button>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($myQueries as $query)
                            <div class="p-5 border border-gray-100 rounded-2xl hover:border-emerald-200 hover:shadow-md transition-all bg-gray-50 hover:bg-white group">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-bold text-gray-900 text-lg group-hover:text-emerald-700 transition-colors">{{ $query->title }}</h4>
                                    @php
                                        $statusColors = [
                                            'open' => 'bg-blue-100 text-blue-700',
                                            'in_progress' => 'bg-amber-100 text-amber-700',
                                            'resolved' => 'bg-emerald-100 text-emerald-700',
                                            'closed' => 'bg-gray-100 text-gray-700',
                                        ];
                                        $color = $statusColors[$query->status] ?? $statusColors['open'];
                                    @endphp
                                    <span class="px-2.5 py-1 {{ $color }} text-xs font-bold rounded-md uppercase tracking-wider">{{ str_replace('_', ' ', $query->status) }}</span>
                                </div>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $query->description }}</p>
                                <div class="flex justify-between items-center text-xs text-gray-500 font-medium">
                                    <span>Posted on {{ $query->created_at->format('M d, Y') }}</span>
                                    @if($query->reply)
                                        <span class="text-emerald-600 font-bold">Replied</span>
                                    @else
                                        <span class="text-gray-400">No reply yet</span>
                                    @endif
                                </div>
                                @if($query->reply)
                                    <div class="mt-3 p-3 bg-emerald-50 border border-emerald-100 rounded-xl">
                                        <div class="text-xs text-gray-500 mb-1">Reply:</div>
                                        <div class="text-gray-800">{{ $query->reply }}</div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Other Users' Queries Section -->
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-md border border-emerald-100 h-full">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Community Queries (Reply to Others)</h2>
                @if($otherQueries->isEmpty())
                    <div class="text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm text-gray-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">No community queries</h3>
                        <p class="text-gray-500 mb-4">You have replied to all available queries.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($otherQueries as $query)
                            <div class="p-5 border border-gray-100 rounded-2xl hover:border-emerald-200 hover:shadow-md transition-all bg-gray-50 hover:bg-white group">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-bold text-gray-900 text-lg group-hover:text-emerald-700 transition-colors">{{ $query->title }}</h4>
                                    <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md uppercase tracking-wider">Open</span>
                                </div>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $query->description }}</p>
                                <div class="flex justify-between items-center text-xs text-gray-500 font-medium mb-2">
                                    <span>Posted by {{ $query->user->name }} on {{ $query->created_at->format('M d, Y') }}</span>
                                </div>
                                <form method="POST" action="{{ route('queries.reply', $query) }}" class="mt-2 flex gap-2 items-end">
                                    @csrf
                                    <textarea name="reply" rows="2" required class="w-full px-3 py-2 rounded-lg border border-emerald-200 focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="Write your reply..."></textarea>
                                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-xl font-bold">Reply</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const openBtn = document.getElementById('openQueryBtn');
        const cancelBtn = document.getElementById('cancelQueryBtn');
        const form = document.getElementById('newQueryForm');

        if (openBtn) openBtn.addEventListener('click', () => form.classList.remove('hidden'));
        if (cancelBtn) cancelBtn.addEventListener('click', () => form.classList.add('hidden'));
    });
</script>
@endpush
