@extends('layouts.main')

@section('title', 'FarmAssist - Crop Recommendations')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="text-center max-w-3xl mx-auto mb-12">
        <h1 class="text-4xl font-bold text-emerald-950 mb-4">AI Crop Recommendations</h1>
        <p class="text-lg text-emerald-700">Enter your soil and climate parameters to discover the most profitable and suitable crops for your land.</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-10">
        <!-- Input Form -->
        <div class="w-full lg:w-1/2 bg-white/70 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl">
            <h2 class="text-2xl font-bold text-emerald-900 mb-6">Field Parameters</h2>
            <form id="cropForm" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-emerald-800 mb-2">Soil Type</label>
                        <select name="soil_type" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none">
                            <option value="loam">Loam (balanced)</option>
                            <option value="sandy">Sandy (drains fast)</option>
                            <option value="clay">Clay (holds water)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-emerald-800 mb-2">Soil Fertility (approx)</label>
                        <select name="fertility" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none">
                            <option value="medium">Medium (typical)</option>
                            <option value="low">Low</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-emerald-800 mb-2">Soil pH (approx)</label>
                        <select name="ph_category" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none">
                            <option value="neutral">Neutral (~6.5)</option>
                            <option value="acidic">Acidic (&lt;6.0)</option>
                            <option value="alkaline">Alkaline (&gt;7.5)</option>
                            <option value="unknown">Don't know</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-emerald-800 mb-2">Approx. Annual Rainfall (mm)</label>
                        <input type="number" name="rainfall" placeholder="e.g. 200" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-emerald-800 mb-2">Land Size (hectares)</label>
                        <input type="number" step="0.1" name="land_size" placeholder="e.g. 1.5" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 bg-white/50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                    </div>
                </div>
                
                <button type="submit" id="submitBtn" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-bold text-lg shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                    Generate Recommendation
                </button>
            </form>
        </div>

        <!-- Result / Visualization -->
        <div id="resultContainer" class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 bg-gradient-to-br from-emerald-100/50 to-teal-100/50 rounded-3xl border border-emerald-200/50 border-dashed">
            
            <!-- Default Empty State -->
                <div id="emptyState" class="text-center">
                <div class="w-24 h-24 bg-emerald-200 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-emerald-900 mb-2">Awaiting Parameters</h3>
                <p class="text-emerald-700">Fill out the form and submit to see the AI's top crop recommendation for your field.</p>
            </div>

            <!-- Loading State -->
            <div id="loadingState" class="text-center hidden">
                <div class="inline-block animate-spin w-16 h-16 border-4 border-emerald-500 border-t-transparent rounded-full mb-4"></div>
                <h3 class="text-xl font-bold text-emerald-900">Analyzing Data...</h3>
            </div>

            <!-- Dynamic Result Container -->
            <div id="dynamicResult" class="w-full hidden"></div>

        </div>
    </div>
</div>

<script>
    document.getElementById('cropForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const btn = document.getElementById('submitBtn');
        const emptyState = document.getElementById('emptyState');
        const loadingState = document.getElementById('loadingState');
        const dynamicResult = document.getElementById('dynamicResult');

        // UI State: Loading
        btn.disabled = true;
        btn.innerHTML = 'Processing...';
        emptyState.classList.add('hidden');
        dynamicResult.classList.add('hidden');
        loadingState.classList.remove('hidden');

        try {
            const formData = new FormData(this);
            const response = await fetch('{{ route('api.recommend.crop') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': formData.get('_token'),
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();
            
            loadingState.classList.add('hidden');
            dynamicResult.classList.remove('hidden');

                if (data.recommendations && data.recommendations.length > 0) {
                const topMatch = data.recommendations[0];
                let crop = topMatch.crop || {};

                // Defensive: support both legacy model shape and new array shape
                const cropName = crop.name || crop.crop_name || 'Unknown';
                const cropIcon = crop.icon || (cropName ? '' : '🌱');
                const cropDescription = crop.description || crop.desc || '';

                let reasonsHtml = topMatch.reasons.map(r => `
                    <p class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>${r}</span>
                    </p>
                `).join('');

                dynamicResult.innerHTML = `
                    <div class="w-full bg-white rounded-3xl shadow-2xl overflow-hidden transform transition-all">
                        <div class="h-48 bg-gradient-to-br from-amber-400 to-orange-500 relative flex items-center justify-center">
                            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 20px 20px;"></div>
                            <div class="text-6xl relative z-10">${cropIcon}</div>
                            <div class="absolute bottom-4 left-6">
                                <span class="px-3 py-1 bg-white/20 backdrop-blur text-white text-xs font-bold uppercase rounded-full tracking-wider border border-white/40">Highly Suitable</span>
                            </div>
                        </div>
                        <div class="p-8 relative">
                            <h3 class="text-3xl font-extrabold text-gray-900 mb-1">${cropName}</h3>
                            <p class="text-emerald-600 font-medium mb-6">${topMatch.match_percentage}% Match with your parameters</p>
                            <p class="text-sm text-gray-500 mb-4">${cropDescription}</p>
                            
                            <div class="space-y-4 text-gray-600 mb-6">
                                ${reasonsHtml}
                            </div>
                        </div>
                    </div>
                `;
            } else {
                dynamicResult.innerHTML = `
                    <div class="text-center">
                        <div class="w-20 h-20 bg-red-100 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">No High Match Found</h3>
                        <p class="text-gray-600">Consider adjusting your soil parameters or exploring greenhouse options.</p>
                    </div>
                `;
            }
        } catch (error) {
            loadingState.classList.add('hidden');
            dynamicResult.classList.remove('hidden');
            dynamicResult.innerHTML = `<p class="text-red-500">An error occurred while fetching recommendations.</p>`;
        } finally {
            btn.disabled = false;
            btn.innerHTML = 'Generate Recommendation';
        }
    });
</script>
@endsection
