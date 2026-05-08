<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    Статистика посещений
                </h1>
                <input
                    type="date"
                    id="datePicker"
                    class="border border-gray-300 rounded-lg px-4 py-2 bg-white shadow-sm
                    focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-md p-6
               ">
                    <h2 class="text-xl font-semibold text-gray-700 mb-4">
                        Посещения по часам
                    </h2>
                    <div class="relative h-[200px] w-full">
                        <canvas id="hourlyChart"></canvas>
                    </div>
                </div>
                <div class="
               bg-white
               rounded-2xl
               shadow-md
               p-6
               ">
                    <h2 class="text-xl font-semibold text-gray-700 mb-4">
                        Посещения по городам
                    </h2>
                    <div class="h-[200px] flex items-center justify-center">
                        <canvas id="citiesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const datePicker = document.getElementById('datePicker');

        const today = new Date().toISOString().split('T')[0];
        datePicker.value = today;

        let hourlyChart;
        let citiesChart;

        async function loadStats(date) {
            const response = await fetch(`/getByDate?date=${date}`);
            const data = await response.json();
            console.log(data.result.hourly);
            const hourlyLabels = data.result.hourly.map(item => item.name);
            const hourlyValues = data.result.hourly.map(item => item.value);

            const cityLabels = data.result.cities.map(item => item.name || 'Unknown');
            const cityValues = data.result.cities.map(item => item.value);

            if (hourlyChart) {
                hourlyChart.destroy();
            }

            if (citiesChart) {
                citiesChart.destroy();
            }

            const hourlyCtx = document.getElementById('hourlyChart');

            hourlyChart = new Chart(hourlyCtx, {
                type: 'line',
                data: {
                    labels: hourlyLabels,
                    datasets: [{
                        label: 'Уникальные посещения',
                        data: hourlyValues,
                        borderWidth: 2,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    maintainAspectRatio: false
                }
            });

            const citiesCtx = document.getElementById('citiesChart');

            citiesChart = new Chart(citiesCtx, {
                type: 'pie',
                data: {
                    labels: cityLabels,
                    datasets: [{
                        data: cityValues,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        datePicker.addEventListener('change', () => {
            loadStats(datePicker.value);
        });

        loadStats(today);
    </script>
</x-app-layout>
