<nav class="sticky top-0 z-50 backdrop-blur-lg bg-white/70 border-b border-white/20 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-green-600 flex items-center justify-center text-white shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                    </div>
                    <span class="font-bold text-2xl tracking-tight text-emerald-900">FarmAssist</span>
                </a>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-emerald-800 hover:text-emerald-600 font-medium transition-colors">Home</a>
                <a href="{{ route('weather') }}" class="text-emerald-800 hover:text-emerald-600 font-medium transition-colors">Weather</a>
                <a href="{{ route('crops') }}" class="text-emerald-800 hover:text-emerald-600 font-medium transition-colors">Crops</a>
                <a href="{{ route('market') }}" class="text-emerald-800 hover:text-emerald-600 font-medium transition-colors">Market</a>
                <a href="{{ route('fertilizer') }}" class="text-emerald-800 hover:text-emerald-600 font-medium transition-colors">Fertilizers</a>
                <a href="{{ route('disease') }}" class="text-emerald-800 hover:text-emerald-600 font-medium transition-colors">Disease DB</a>
                <a href="{{ route('schemes') }}" class="text-emerald-800 hover:text-emerald-600 font-medium transition-colors">Schemes</a>
                
                @guest
                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                        Farmer Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-full bg-emerald-100 text-emerald-800 font-medium hover:bg-emerald-200 transition-colors">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-emerald-800 hover:text-red-600 font-medium transition-colors">Logout</button>
                    </form>
                @endauth
            </div>
            <div class="flex items-center md:hidden">
                <button type="button" class="text-emerald-800 hover:text-emerald-600 focus:outline-none">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>
