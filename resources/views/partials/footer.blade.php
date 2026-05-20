<footer class="bg-white/80 backdrop-blur border-t border-emerald-100 mt-20">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-1">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-gradient -to-br from-emerald-400 to-green-600 flex items-center justify-center text-white shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                    </div>
                    <span class="font-bold text-xl text-emerald-900">FarmAssist</span>
                </div>
                <p class="text-sm text-emerald-700 leading-relaxed">
                    Empowering modern farmers with AI-driven insights, weather forecasts, and market trends to maximize agricultural yield and prosperity.
                </p>
            </div>
            
            <div>
                <h3 class="font-semibold text-emerald-900 mb-4 tracking-wide uppercase text-sm">Features</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('weather') }}" class="text-emerald-700 hover:text-emerald-500 transition-colors text-sm">Weather Forecast</a></li>
                    <li><a href="{{ route('crops') }}" class="text-emerald-700 hover:text-emerald-500 transition-colors text-sm">Crop Recommendations</a></li>
                    <li><a href="{{ route('market') }}" class="text-emerald-700 hover:text-emerald-500 transition-colors text-sm">Live Market Prices</a></li>
                    <li><a href="{{ route('fertilizer') }}" class="text-emerald-700 hover:text-emerald-500 transition-colors text-sm">Fertilizer Guide</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-emerald-900 mb-4 tracking-wide uppercase text-sm">Resources</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('disease') }}" class="text-emerald-700 hover:text-emerald-500 transition-colors text-sm">Disease Dictionary</a></li>
                    <li><a href="{{ route('schemes') }}" class="text-emerald-700 hover:text-emerald-500 transition-colors text-sm">Govt Schemes</a></li>
                    <li><a href="#" class="text-emerald-700 hover:text-emerald-500 transition-colors text-sm">Community Forum</a></li>
                    <li><a href="#" class="text-emerald-700 hover:text-emerald-500 transition-colors text-sm">Help Center</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-semibold text-emerald-900 mb-4 tracking-wide uppercase text-sm">Contact</h3>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-emerald-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span class="text-emerald-700 text-sm">akashjasrotia2005@gmail.com</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-emerald-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span class="text-emerald-700 text-sm">+91 7087792964</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="mt-12 pt-8 border-t border-emerald-100 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-emerald-600">
                &copy; {{ date('Y') }} FarmAssist. All rights reserved.
            </p>
            <div class="flex gap-4">
                <a href="#" class="text-emerald-500 hover:text-emerald-700 transition-colors">Privacy Policy</a>
                <a href="#" class="text-emerald-500 hover:text-emerald-700 transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
