@extends('layouts.app')

@section('title', 'Statistik - LinARK Analisis Sentimen')

@section('content')
<!-- Header Section -->
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Statistik Detail</h2>
            <p class="text-gray-600 mt-1">Analisis mendalam data sentimen dan tren</p>
        </div>
        <div class="flex space-x-3">
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-download mr-2"></i>
                Export Data
            </button>
            <button class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                <i class="fas fa-filter mr-2"></i>
                Filter
            </button>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-filter mr-2 text-blue-600"></i>
        Filter Data
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Periode Waktu</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option>Hari Ini</option>
                <option>Minggu Ini</option>
                <option>Bulan Ini</option>
                <option>3 Bulan Terakhir</option>
                <option>Custom Range</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Platform</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option>Semua Platform</option>
                <option>Twitter</option>
                <option>Instagram</option>
                <option>Facebook</option>
                <option>LinkedIn</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option>Semua Kategori</option>
                <option>Job Fair</option>
                <option>Lowongan Kerja</option>
                <option>Karir</option>
                <option>Industri</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sentimen</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option>Semua Sentimen</option>
                <option>Positif</option>
                <option>Negatif</option>
                <option>Netral</option>
            </select>
        </div>
    </div>

    <div class="mt-4 flex justify-end">
        <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
            Terapkan Filter
        </button>
    </div>
</div>

<!-- Statistik Overview -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Data -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-database text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Data</p>
                <p class="text-2xl font-bold text-gray-900">45,892</p>
            </div>
        </div>
        <div class="mt-4">
            <span class="text-green-600 text-sm font-medium">
                <i class="fas fa-arrow-up mr-1"></i>
                +8.7%
            </span>
            <span class="text-gray-500 text-sm ml-2">dari periode sebelumnya</span>
        </div>
    </div>

    <!-- Rata-rata Sentimen -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <i class="fas fa-chart-line text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Rata-rata Sentimen</p>
                <p class="text-2xl font-bold text-gray-900">7.2/10</p>
            </div>
        </div>
        <div class="mt-4">
            <span class="text-green-600 text-sm font-medium">
                <i class="fas fa-arrow-up mr-1"></i>
                +0.3
            </span>
            <span class="text-gray-500 text-sm ml-2">dari periode sebelumnya</span>
        </div>
    </div>

    <!-- Engagement Rate -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Engagement Rate</p>
                <p class="text-2xl font-bold text-gray-900">12.4%</p>
            </div>
        </div>
        <div class="mt-4">
            <span class="text-red-600 text-sm font-medium">
                <i class="fas fa-arrow-down mr-1"></i>
                -1.2%
            </span>
            <span class="text-gray-500 text-sm ml-2">dari periode sebelumnya</span>
        </div>
    </div>
</div>

<!-- Chart Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Sentimen Trend per Hari -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-chart-area mr-2 text-blue-600"></i>
            Tren Sentimen per Hari
        </h3>
        <div class="chart-container">
            <canvas id="dailySentimentChart"></canvas>
        </div>
        {{-- TODO: Integrasikan data tren harian dari backend --}}
    </div>

    <!-- Sentimen per Platform -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-chart-bar mr-2 text-green-600"></i>
            Sentimen per Platform
        </h3>
        <div class="chart-container">
            <canvas id="platformSentimentChart"></canvas>
        </div>
        {{-- TODO: Integrasikan data platform dari backend --}}
    </div>
</div>

<!-- Detail Table -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-table mr-2 text-purple-600"></i>
        Detail Data Sentimen
    </h3>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Tanggal
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Platform
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Kategori
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Sentimen
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Jumlah
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Persentase
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2024-12-15</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Twitter</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Job Fair</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                            Positif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">1,234</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">68.2%</td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2024-12-15</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Instagram</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Lowongan Kerja</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                            Negatif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">456</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">18.7%</td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2024-12-15</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Facebook</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Karir</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                            Netral
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">234</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">13.1%</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between mt-6">
        <div class="text-sm text-gray-700">
            Menampilkan 1-10 dari 45,892 hasil
        </div>
        <div class="flex space-x-2">
            <button class="px-3 py-2 text-sm border border-gray-300 rounded-md hover:bg-gray-50">Previous</button>
            <button class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md">1</button>
            <button class="px-3 py-2 text-sm border border-gray-300 rounded-md hover:bg-gray-50">2</button>
            <button class="px-3 py-2 text-sm border border-gray-300 rounded-md hover:bg-gray-50">3</button>
            <button class="px-3 py-2 text-sm border border-gray-300 rounded-md hover:bg-gray-50">Next</button>
        </div>
    </div>
</div>

<!-- Export Options -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-file-export mr-2 text-green-600"></i>
        Export Data
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <button class="flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="fas fa-file-excel text-green-600 mr-2"></i>
            Export Excel
        </button>
        <button class="flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="fas fa-file-pdf text-red-600 mr-2"></i>
            Export PDF
        </button>
        <button class="flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="fas fa-file-csv text-blue-600 mr-2"></i>
            Export CSV
        </button>
    </div>

    {{-- TODO: Implementasi fungsi export data ke berbagai format --}}
</div>
@endsection

@push('scripts')
<script>
// Data dummy untuk chart statistik
const dailyData = {
    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
    positive: [65, 68, 72, 70, 75, 78, 68.2],
    negative: [20, 18, 15, 17, 12, 10, 18.7],
    neutral: [15, 14, 13, 13, 13, 12, 13.1]
};

const platformData = {
    labels: ['Twitter', 'Instagram', 'Facebook', 'LinkedIn'],
    positive: [68, 72, 65, 75],
    negative: [19, 15, 22, 12],
    neutral: [13, 13, 13, 13]
};

// Chart Tren Sentimen per Hari
const dailyCtx = document.getElementById('dailySentimentChart').getContext('2d');
new Chart(dailyCtx, {
    type: 'line',
    data: {
        labels: dailyData.labels,
        datasets: [
            {
                label: 'Positif',
                data: dailyData.positive,
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Negatif',
                data: dailyData.negative,
                borderColor: '#EF4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Netral',
                data: dailyData.neutral,
                borderColor: '#6B7280',
                backgroundColor: 'rgba(107, 114, 128, 0.1)',
                tension: 0.4,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

// Chart Sentimen per Platform
const platformCtx = document.getElementById('platformSentimentChart').getContext('2d');
new Chart(platformCtx, {
    type: 'bar',
    data: {
        labels: platformData.labels,
        datasets: [
            {
                label: 'Positif',
                data: platformData.positive,
                backgroundColor: '#10B981'
            },
            {
                label: 'Negatif',
                data: platformData.negative,
                backgroundColor: '#EF4444'
            },
            {
                label: 'Netral',
                data: platformData.neutral,
                backgroundColor: '#6B7280'
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

// TODO: Implementasi filter dan export functionality
// TODO: Integrasikan dengan backend untuk data real-time
// TODO: Tambahkan pagination untuk table data
</script>
@endpush
