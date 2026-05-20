@extends('layouts.main')

@section('title', 'FarmAssist - Fertilizer Recommendations')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="text-center max-w-3xl mx-auto mb-16">
        <h1 class="text-4xl font-bold text-emerald-950 mb-4">Fertilizer Calculator & Guide</h1>
        <p class="text-lg text-emerald-700">Optimize your yield while protecting soil health with our precise nutrient recommendations.</p>
    </div>

    <!-- Interactive Calculator -->
    <div class="bg-gradient-to-br from-emerald-800 to-teal-900 rounded-3xl p-1 shadow-2xl mb-16">
        <div class="bg-white/95 backdrop-blur-xl rounded-[23px] p-8 md:p-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                
                <div>
                    <h2 class="text-2xl font-bold text-emerald-900 mb-6">Calculate Required Nutrients</h2>
                    <form id="fertilizerForm" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-emerald-800 mb-2">Crop Type</label>
                            <select name="crop" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="Wheat">Wheat</option>
                                <option value="Rice">Rice</option>
                                <option value="Sugarcane">Sugarcane</option>
                                <option value="Cotton">Cotton</option>
                                <option value="Maize">Maize</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-emerald-800 mb-2">Current Soil NPK (kg/ha) - From Soil Test</label>
                            <div class="grid grid-cols-3 gap-3">
                                <input type="number" step="0.1" name="soil_n" required placeholder="N" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 focus:ring-2 focus:ring-emerald-500 outline-none">
                                <input type="number" step="0.1" name="soil_p" required placeholder="P" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 focus:ring-2 focus:ring-emerald-500 outline-none">
                                <input type="number" step="0.1" name="soil_k" required placeholder="K" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                            <p class="text-xs text-gray-500 mt-1">If you haven't done a soil test, enter 0 for standard recommendations.</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-emerald-800 mb-2">Land Size</label>
                                <input type="number" step="0.1" name="land_size" required placeholder="e.g. 5" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 focus:ring-2 focus:ring-emerald-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-emerald-800 mb-2">Unit</label>
                                <select name="unit" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 focus:ring-2 focus:ring-emerald-500 outline-none">
                                    <option value="Acres">Acres</option>
                                    <option value="Hectares">Hectares</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" id="calcBtn" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-bold text-lg shadow-lg hover:shadow-xl transition-all">
                            Calculate Required NPK
                        </button>
                    </form>
                </div>

                <!-- Result visualization -->
                <div class="bg-emerald-50 rounded-3xl p-8 border border-emerald-100 relative overflow-hidden h-full flex flex-col">
                    <div class="absolute top-0 right-0 p-4 opacity-10 text-9xl">🧪</div>
                    
                    <div id="loadingState" class="hidden flex-1 flex flex-col items-center justify-center relative z-10">
                        <div class="inline-block animate-spin w-12 h-12 border-4 border-emerald-500 border-t-transparent rounded-full mb-4"></div>
                        <h3 class="text-lg font-bold text-emerald-900">Calculating...</h3>
                    </div>

                    <div id="emptyState" class="flex-1 flex flex-col items-center justify-center text-center relative z-10">
                        <svg class="w-16 h-16 text-emerald-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        <p class="text-emerald-800 font-medium">Enter your field parameters to see precise scientific fertilizer recommendations.</p>
                    </div>

                    <div id="resultState" class="hidden relative z-10 w-full">
                        <h3 class="text-xl font-bold text-emerald-900 mb-6 border-b border-emerald-200 pb-2">Recommended Application</h3>
                        <p class="text-sm font-medium text-emerald-700 mb-6" id="resultSubtitle"></p>

                        <div class="space-y-6">
                            <div>
                                <div class="flex justify-between text-sm font-semibold mb-1">
                                    <span class="text-emerald-800">Urea (Nitrogen 46%)</span>
                                    <span class="text-emerald-600" id="ureaValue">0 kg</span>
                                </div>
                                <div class="w-full bg-emerald-200 rounded-full h-3">
                                    <div class="bg-emerald-500 h-3 rounded-full transition-all duration-1000" id="ureaBar" style="width: 0%"></div>
                                </div>
                            </div>
                            
                            <div>
                                <div class="flex justify-between text-sm font-semibold mb-1">
                                    <span class="text-emerald-800">DAP (Phosphorus 46%)</span>
                                    <span class="text-emerald-600" id="dapValue">0 kg</span>
                                </div>
                                <div class="w-full bg-emerald-200 rounded-full h-3">
                                    <div class="bg-emerald-600 h-3 rounded-full transition-all duration-1000" id="dapBar" style="width: 0%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between text-sm font-semibold mb-1">
                                    <span class="text-emerald-800">MOP (Potassium 60%)</span>
                                    <span class="text-emerald-600" id="mopValue">0 kg</span>
                                </div>
                                <div class="w-full bg-emerald-200 rounded-full h-3">
                                    <div class="bg-emerald-700 h-3 rounded-full transition-all duration-1000" id="mopBar" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Educational Cards -->
    <h2 class="text-2xl font-bold text-emerald-950 mb-6">Organic Alternatives</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white/80 backdrop-blur rounded-3xl p-6 border border-white/40 shadow-sm hover:shadow-lg transition-all">
            <div class="w-12 h-12 bg-lime-100 text-lime-600 rounded-xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Vermicompost</h3>
            <p class="text-gray-600 text-sm leading-relaxed">Rich in all essential plant nutrients. Improves soil structure, texture, and water-holding capacity. Excellent long-term investment for soil health.</p>
        </div>

        <div class="bg-white/80 backdrop-blur rounded-3xl p-6 border border-white/40 shadow-sm hover:shadow-lg transition-all">
            <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Green Manure</h3>
            <p class="text-gray-600 text-sm leading-relaxed">Uprooted or sown crop parts which are incorporated into the soil. Leguminous crops like Sunhemp fix atmospheric nitrogen directly.</p>
        </div>

        <div class="bg-white/80 backdrop-blur rounded-3xl p-6 border border-white/40 shadow-sm hover:shadow-lg transition-all">
            <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Biofertilizers</h3>
            <p class="text-gray-600 text-sm leading-relaxed">Preparations containing living cells of efficient strains of microorganisms that help crop plants' uptake of nutrients by their interactions in the rhizosphere.</p>
        </div>
    </div>
</div>

<script>
    document.getElementById('fertilizerForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const btn = document.getElementById('calcBtn');
        const emptyState = document.getElementById('emptyState');
        const loadingState = document.getElementById('loadingState');
        const resultState = document.getElementById('resultState');

        // UI State: Loading
        btn.disabled = true;
        btn.innerHTML = 'Calculating...';
        emptyState.classList.add('hidden');
        resultState.classList.add('hidden');
        loadingState.classList.remove('hidden');

        try {
            const formData = new FormData(this);
            const response = await fetch('{{ route('api.calculate.fertilizer') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': formData.get('_token'),
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();
            
            loadingState.classList.add('hidden');
            resultState.classList.remove('hidden');

            if (data.success) {
                document.getElementById('resultSubtitle').innerText = `For ${data.land_size} ${data.unit} of ${data.crop}`;
                
                document.getElementById('ureaValue').innerText = data.urea_kg + ' kg';
                document.getElementById('dapValue').innerText = data.dap_kg + ' kg';
                document.getElementById('mopValue').innerText = data.mop_kg + ' kg';

                // Calculate max to scale the bars nicely
                const max = Math.max(data.urea_kg, data.dap_kg, data.mop_kg, 1);
                
                // Slight delay for animation effect
                setTimeout(() => {
                    document.getElementById('ureaBar').style.width = (data.urea_kg / max * 100) + '%';
                    document.getElementById('dapBar').style.width = (data.dap_kg / max * 100) + '%';
                    document.getElementById('mopBar').style.width = (data.mop_kg / max * 100) + '%';
                }, 100);
            }
        } catch (error) {
            loadingState.classList.add('hidden');
            emptyState.classList.remove('hidden');
            alert("Calculation failed. Please try again.");
        } finally {
            btn.disabled = false;
            btn.innerHTML = 'Calculate Required NPK';
        }
    });
</script>
@endsection
