<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Statistik Kebiasaan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                {{-- Tombol Navigasi --}}
                <div class="flex justify-between items-center mb-4">
                    <a href="{{ route('habits.index') }}"
                       class="inline-block px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">
                        ← Kembali ke Daftar Kebiasaan
                    </a>

                    {{-- Tombol Cetak --}}
                    <button onclick="window.print()" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Cetak / Simpan PDF
                    </button>
                </div>

                {{-- Filter Tanggal --}}
                <form method="GET" class="mb-6 flex flex-wrap gap-3 items-center">
                    <label>
                        Mulai:
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="border rounded px-3 py-2" />
                    </label>
                    <label>
                        Sampai:
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="border rounded px-3 py-2" />
                    </label>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">
                        Filter
                    </button>
                </form>

                {{-- Area yang Akan Dicetak --}}
                <div class="print-area">
                    {{-- Line Chart --}}
                    <h3 class="text-lg font-bold mb-4">Progres 7 Hari Terakhir</h3>
                    <canvas id="habitChart" height="120"></canvas>

                    {{-- Bar Chart --}}
                    <div class="mt-10">
                        <h3 class="text-lg font-bold mb-4">Progres Mingguan</h3>
                        <canvas id="weeklyChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartData = @json($chartData);
        const weeklyData = @json($weeklyData);
        const startDate = new Date(@json($start));
        const endDate = new Date(@json($end));

        // ======== Line Chart ========
        const labels = [];
        let currentDate = new Date(startDate);
        while (currentDate <= endDate) {
            labels.push(currentDate.toISOString().split('T')[0]);
            currentDate.setDate(currentDate.getDate() + 1);
        }

        const datasets = chartData.map(habit => ({
            label: habit.name,
            data: labels.map(date => habit.data[date] ?? 0),
            borderColor: getRandomColor(),
            backgroundColor: 'transparent',
            borderWidth: 2,
            tension: 0.3
        }));

        const ctx = document.getElementById('habitChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: { labels, datasets },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: { mode: 'index', intersect: false }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        // ======== Bar Chart Mingguan ========
        const allWeeks = [...new Set(
            weeklyData.flatMap(habit => Object.keys(habit.data))
        )].sort();

        const weeklyDatasets = weeklyData.map(habit => ({
            label: habit.name,
            data: allWeeks.map(week => habit.data[week] ?? 0),
            backgroundColor: getRandomColor()
        }));

        const ctx2 = document.getElementById('weeklyChart').getContext('2d');
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: allWeeks,
                datasets: weeklyDatasets
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: { mode: 'index', intersect: false }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        function getRandomColor() {
            const hue = Math.floor(Math.random() * 360);
            return `hsl(${hue}, 70%, 55%)`;
        }
    </script>

    {{-- Print Styling --}}
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .print-area, .print-area * {
                visibility: visible;
            }
            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 2rem;
            }
            button, form, a {
                display: none !important;
            }
        }
    </style>
</x-app-layout>
