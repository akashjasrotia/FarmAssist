@extends('layouts.main')

@section('title', 'FarmAssist - Disease Prediction')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-emerald-950">Live Disease Prediction</h1>
            <p class="text-emerald-700 mt-1">Predict crop disease risks based on real-time weather data.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Input Form -->
        <div class="lg:col-span-1 bg-white rounded-3xl p-6 md:p-8 shadow-xl border border-emerald-100">
            <h2 class="text-xl font-bold text-emerald-900 mb-6">Field Location</h2>
            <form id="diseaseForm" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-emerald-800 mb-2">Crop Type</label>
                    <select name="crop" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 focus:ring-2 focus:ring-emerald-500 outline-none bg-white">
                        <option value="Wheat">Wheat</option>
                        <option value="Rice">Rice</option>
                        <option value="Cotton">Cotton</option>
                        <option value="Sugarcane">Sugarcane</option>
                        <option value="Maize">Maize</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-emerald-800 mb-2">City</label>
                    <input type="text" name="city" required placeholder="e.g. Ludhiana" class="w-full px-4 py-3 rounded-2xl border border-emerald-200 focus:ring-2 focus:ring-emerald-500 outline-none bg-white">
                </div>
                
                <button type="submit" id="predictBtn" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-bold shadow-lg hover:shadow-xl transition-all">
                    Analyze Disease Risk
                </button>
            </form>
        </div>

        <!-- Result Area -->
        <div class="lg:col-span-2 bg-gradient-to-br from-emerald-50 to-teal-50 rounded-3xl p-6 md:p-8 border border-emerald-100 relative min-h-[400px] flex flex-col">
            
            <div id="loadingState" class="hidden flex-1 flex flex-col items-center justify-center relative z-10">
                <div class="inline-block animate-spin w-12 h-12 border-4 border-emerald-500 border-t-transparent rounded-full mb-4"></div>
                <h3 class="text-lg font-bold text-emerald-900">Fetching meteorology data...</h3>
            </div>

            <div id="emptyState" class="flex-1 flex flex-col items-center justify-center text-center relative z-10">
                <div class="w-20 h-20 bg-emerald-200 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-emerald-900 mb-2">Awaiting Parameters</h3>
                <p class="text-emerald-700 max-w-md mx-auto">We use live Temperature and Humidity conditions to evaluate epidemiological risk thresholds for specific crop diseases.</p>
            </div>

            <div id="resultState" class="hidden relative z-10 w-full h-full flex flex-col">
                <div class="flex justify-between items-center mb-6 border-b border-emerald-200 pb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-emerald-900" id="resCropName"></h3>
                        <p class="text-emerald-600 font-medium flex items-center gap-1 mt-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span id="resLocation"></span>
                        </p>
                    </div>
                    <div class="flex gap-4">
                        <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-emerald-100 text-center">
                            <span class="block text-xs text-gray-500 font-bold uppercase">Temp</span>
                            <span class="text-lg font-bold text-gray-900" id="resTemp"></span>
                        </div>
                        <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-emerald-100 text-center">
                            <span class="block text-xs text-gray-500 font-bold uppercase">Humidity</span>
                            <span class="text-lg font-bold text-gray-900" id="resHumidity"></span>
                        </div>
                    </div>
                </div>

                <div id="predictionsContainer" class="space-y-4">
                    <!-- Dynamic risks injected here -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('diseaseForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const btn = document.getElementById('predictBtn');
        const emptyState = document.getElementById('emptyState');
        const loadingState = document.getElementById('loadingState');
        const resultState = document.getElementById('resultState');

        // UI State: Loading
        btn.disabled = true;
        btn.innerHTML = 'Analyzing...';
        emptyState.classList.add('hidden');
        resultState.classList.add('hidden');
        loadingState.classList.remove('hidden');

        try {
            const formData = new FormData(this);
            const response = await fetch('{{ route('api.predict.disease') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': formData.get('_token'),
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();
            
            loadingState.classList.add('hidden');

            if (data.success) {
                resultState.classList.remove('hidden');
                
                document.getElementById('resCropName').innerText = data.crop;
                document.getElementById('resLocation').innerText = data.location;
                document.getElementById('resTemp').innerText = data.current_weather.temperature + '°C';
                document.getElementById('resHumidity').innerText = data.current_weather.humidity + '%';

                const container = document.getElementById('predictionsContainer');
                container.innerHTML = '';

                data.predictions.forEach(pred => {
                    let colorClass = 'bg-gray-100 text-gray-700 border-gray-200';
                    let badgeClass = 'bg-gray-200 text-gray-800';
                    
                    if (pred.risk === 'High') {
                        colorClass = 'bg-red-50 text-red-900 border-red-200';
                        badgeClass = 'bg-red-500 text-white';
                    } else if (pred.risk === 'Medium') {
                        colorClass = 'bg-amber-50 text-amber-900 border-amber-200';
                        badgeClass = 'bg-amber-500 text-white';
                    } else if (pred.risk === 'Low') {
                        colorClass = 'bg-emerald-50 text-emerald-900 border-emerald-200';
                        badgeClass = 'bg-emerald-500 text-white';
                    }

                    container.innerHTML += `
                        <div class="p-5 rounded-2xl border shadow-sm flex flex-col md:flex-row justify-between items-start gap-4 ${colorClass} transition-all hover:shadow-md">
                            <div>
                                <h4 class="font-bold text-lg mb-1">${pred.disease}</h4>
                                <p class="text-sm opacity-90">${pred.reason}</p>
                            </div>
                            <span class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide shrink-0 ${badgeClass}">${pred.risk} Risk</span>
                        </div>
                    `;
                });
            } else {
                emptyState.classList.remove('hidden');
                alert(data.message || "Failed to fetch weather data.");
            }
        } catch (error) {
            loadingState.classList.add('hidden');
            emptyState.classList.remove('hidden');
            alert("Calculation failed. Please try again.");
        } finally {
            btn.disabled = false;
            btn.innerHTML = 'Analyze Disease Risk';
        }
    });
</script>
@endsection
