 @extends('layouts.main')

@section('title', 'FarmAssist - Disease Prediction')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- PAGE HEADER -->
    <div class="mb-10">
        <h1 class="text-4xl font-extrabold text-emerald-950">
            Disease Prediction
        </h1>

        <p class="text-emerald-700 mt-2">
            Analyze crop disease risks using live weather conditions.
        </p>
    </div>

    <!-- FORM -->
    <div class="bg-white rounded-3xl shadow-lg p-8 mb-8">
        <form id="predictionForm">

            @csrf

            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Crop Name
                    </label>

                    <input
                        type="text"
                        name="crop"
                        required
                        class="w-full rounded-2xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                        placeholder="e.g Wheat"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        City
                    </label>

                    <input
                        type="text"
                        name="city"
                        required
                        class="w-full rounded-2xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                        placeholder="e.g Delhi"
                    >
                </div>

            </div>

            <button
                id="predictBtn"
                type="submit"
                class="mt-6 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl font-semibold transition"
            >
                Analyze Disease Risk
            </button>

        </form>
    </div>

    <!-- EMPTY -->
    <div id="emptyState" class="text-center py-16">
        <p class="text-gray-500">
            Enter crop and city to analyze disease risks.
        </p>
    </div>

    <!-- LOADING -->
    <div id="loadingState" class="hidden text-center py-16">
        <p class="text-emerald-600 font-semibold">
            Analyzing disease risks...
        </p>
    </div>

    <!-- RESULTS -->
    <div id="resultState" class="hidden">

        <!-- WEATHER -->
        <div class="bg-white rounded-3xl shadow-lg p-8 mb-8">

            <div class="grid md:grid-cols-4 gap-6">

                <div>
                    <p class="text-sm text-gray-500">Crop</p>
                    <h3 id="resCropName" class="text-2xl font-bold"></h3>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Location</p>
                    <h3 id="resLocation" class="text-2xl font-bold"></h3>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Temperature</p>
                    <h3 id="resTemp" class="text-2xl font-bold"></h3>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Humidity</p>
                    <h3 id="resHumidity" class="text-2xl font-bold"></h3>
                </div>

            </div>

            <div class="mt-8">
                <p class="text-sm text-gray-500">Weather Condition</p>
                <h3 id="weatherCondition" class="text-xl font-bold"></h3>
            </div>

            <div class="mt-4">
                <p class="text-sm text-gray-500">Overall Risk</p>
                <h3 id="overallRisk" class="text-xl font-bold"></h3>
            </div>

        </div>

        <!-- RECOMMENDATION -->
        <div
            id="recommendationBox"
            class="hidden bg-amber-50 border border-amber-200 rounded-3xl p-6 mb-8"
        >
            <h3 class="text-xl font-bold mb-2">
                Recommendation
            </h3>

            <p id="recommendationText"></p>
        </div>

        <!-- PREDICTIONS -->
        <div
            id="predictionsContainer"
            class="grid md:grid-cols-2 gap-6"
        ></div>

    </div>

</div>

<script>

document.getElementById('predictionForm').addEventListener('submit', async function(e) {

    e.preventDefault();

    const btn = document.getElementById('predictBtn');
    const emptyState = document.getElementById('emptyState');
    const loadingState = document.getElementById('loadingState');
    const resultState = document.getElementById('resultState');

    btn.disabled = true;
    btn.innerHTML = 'Analyzing...';

    emptyState.classList.add('hidden');
    resultState.classList.add('hidden');
    loadingState.classList.remove('hidden');

    document.getElementById('recommendationBox').classList.add('hidden');
    document.getElementById('predictionsContainer').innerHTML = '';

    try {

        const formData = new FormData(this);

        const response = await fetch("{{ route('api.predict.disease') }}", {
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

            document.getElementById('resCropName').innerText = data.crop;
            document.getElementById('resLocation').innerText = data.location;
            document.getElementById('resTemp').innerText =
                data.current_weather.temperature + '°C';

            document.getElementById('resHumidity').innerText =
                data.current_weather.humidity + '%';

            let weatherCondition = 'Normal';
            let overallRisk = 'Low';
            let recommendation =
                'Field conditions look healthy. Continue regular monitoring.';

            if (data.current_weather.humidity > 80) {

                weatherCondition = 'Very Humid';
                overallRisk = 'High';

                recommendation =
                    'High humidity detected. Consider preventive fungicide spray.';

            } else if (data.current_weather.humidity > 60) {

                weatherCondition = 'Moderate';
                overallRisk = 'Medium';

                recommendation =
                    'Monitor crops closely for fungal infections.';
            }

            document.getElementById('weatherCondition').innerText =
                weatherCondition;

            const riskEl = document.getElementById('overallRisk');

            riskEl.innerText = overallRisk;
            riskEl.className = 'text-xl font-bold';

            if (overallRisk === 'High') {
                riskEl.classList.add('text-red-600');
            } else if (overallRisk === 'Medium') {
                riskEl.classList.add('text-amber-600');
            } else {
                riskEl.classList.add('text-emerald-600');
            }

            document.getElementById('recommendationText').innerText =
                recommendation;

            document.getElementById('recommendationBox')
                .classList.remove('hidden');

            const container =
                document.getElementById('predictionsContainer');

            container.innerHTML = '';

            data.predictions.forEach(pred => {

                let colorClass = 'bg-emerald-50 border-emerald-200';
                let badgeClass = 'bg-emerald-500 text-white';
                let width = '30%';

                if (pred.risk === 'Medium') {

                    colorClass = 'bg-amber-50 border-amber-200';
                    badgeClass = 'bg-amber-500 text-white';
                    width = '60%';

                } else if (pred.risk === 'High') {

                    colorClass = 'bg-red-50 border-red-200';
                    badgeClass = 'bg-red-500 text-white';
                    width = '90%';
                }

                container.innerHTML += `
                    <div class="rounded-3xl border ${colorClass} p-6 shadow-sm">

                        <div class="flex justify-between items-start gap-4 mb-4">

                            <div>
                                <h3 class="text-2xl font-bold mb-2">
                                    ${pred.disease}
                                </h3>

                                <p class="text-gray-700">
                                    ${pred.reason}
                                </p>
                            </div>

                            <span class="px-4 py-2 rounded-xl text-sm font-bold ${badgeClass}">
                                ${pred.risk} Risk
                            </span>

                        </div>

                        <div class="w-full h-3 bg-white rounded-full overflow-hidden">
                            <div
                                class="h-full rounded-full ${badgeClass}"
                                style="width:${width}"
                            ></div>
                        </div>

                    </div>
                `;
            });

        } else {

            alert(data.message || 'Unable to analyze disease risk.');
            emptyState.classList.remove('hidden');
        }

    } catch (error) {

        console.error(error);

        loadingState.classList.add('hidden');
        emptyState.classList.remove('hidden');

        alert('Something went wrong.');

    } finally {

        btn.disabled = false;
        btn.innerHTML = 'Analyze Disease Risk';
    }

});

</script>

@endsection