@extends('layouts.app')

@section('title', 'Dashboard Analitik Sentimen')
@section('page-title', 'Dashboard Analitik Sentimen Pertumbuhan Ekonomi')
@section('page-description', 'Analisis real-time sentimen masyarakat terhadap pertumbuhan ekonomi dan Job Fair')

@section('content')
<div class="space-y-6">
    <!-- Kartu Ringkasan -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Sentimen -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-comments text-3xl text-blue-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Sentimen</dt>
                            <dd class="text-lg font-medium text-gray-900">12,847</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="text-green-600 font-medium">+12%</span>
                    <span class="text-gray-500">dari bulan lalu</span>
                </div>
            </div>
        </div>

        <!-- Sentimen Positif -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-smile text-3xl text-green-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Sentimen Positif</dt>
                            <dd class="text-lg font-medium text-gray-900">8,234</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="text-green-600 font-medium">+8%</span>
                    <span class="text-gray-500">dari bulan lalu</span>
                </div>
            </div>
        </div>

        <!-- Sentimen Negatif -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-frown text-3xl text-red-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Sentimen Negatif</dt>
                            <dd class="text-lg font-medium text-gray-900">2,456</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="text-red-600 font-medium">-3%</span>
                    <span class="text-gray-500">dari bulan lalu</span>
                </div>
            </div>
        </div>

        <!-- Sentimen Netral -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-meh text-3xl text-yellow-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Sentimen Netral</dt>
                            <dd class="text-lg font-medium text-gray-900">2,157</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="text-yellow-600 font-medium">+2%</span>
                    <span class="text-gray-500">dari bulan lalu</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pie Chart - Proporsi Sentimen -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Proporsi Sentimen</h3>
            <div class="chart-container" style="position: relative; height: 300px;">
                <canvas id="sentimentPieChart"></canvas>
            </div>
            <!-- TODO: Integrasi backend - Data sentimen akan diambil dari API endpoint /api/sentiment/distribution -->
        </div>

        <!-- Line Chart - Tren Waktu -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Tren Sentimen (30 Hari Terakhir)</h3>
            <div class="chart-container" style="position: relative; height: 300px;">
                <canvas id="sentimentTrendChart"></canvas>
            </div>
            <!-- TODO: Integrasi backend - Data tren akan diambil dari API endpoint /api/sentiment/trend -->
        </div>
    </div>

    <!-- Top Skills & Word Cloud Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Skills Bar Chart -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Top Skills yang Dicari</h3>
            <div class="chart-container" style="position: relative; height: 300px;">
                <canvas id="topSkillsChart"></canvas>
            </div>
            <!-- TODO: Integrasi backend - Data skills akan diambil dari API endpoint /api/jobs/top-skills -->
        </div>

        <!-- Word Cloud Placeholder -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Word Cloud - Kata Kunci Populer</h3>
            <div class="word-cloud-placeholder bg-gradient-to-br from-blue-50 to-indigo-100 rounded-lg p-8 text-center" style="min-height: 300px;">
                <i class="fas fa-cloud text-6xl text-blue-400 mb-4"></i>
                <p class="text-gray-600 text-lg">Word Cloud akan ditampilkan di sini</p>
                <p class="text-gray-500 text-sm mt-2">Menampilkan kata kunci yang paling sering muncul dalam analisis sentimen</p>
                <!-- TODO: Integrasi backend - Word cloud akan di-generate dari data sentimen menggunakan endpoint /api/sentiment/wordcloud -->
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="#" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-user-plus text-2xl text-blue-600 mr-3"></i>
                <div>
                    <h4 class="font-medium text-gray-900">Daftar Pelamar Baru</h4>
                    <p class="text-sm text-gray-500">Tambah data pelamar baru</p>
                </div>
            </a>
            <a href="#" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-chart-line text-2xl text-green-600 mr-3"></i>
                <div>
                    <h4 class="font-medium text-gray-900">Lihat Laporan</h4>
                    <p class="text-sm text-gray-500">Generate laporan analitik</p>
                </div>
            </a>
            <a href="#" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fas fa-cog text-2xl text-purple-600 mr-3"></i>
                <div>
                    <h4 class="font-medium text-gray-900">Pengaturan</h4>
                    <p class="text-sm text-gray-500">Konfigurasi sistem</p>
                </div>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
// TODO: Semua data chart menggunakan dummy data untuk sementara
// Integrasi backend akan menggunakan data real dari API endpoints

// Pie Chart - Proporsi Sentimen
const sentimentPieCtx = document.getElementById('sentimentPieChart').getContext('2d');
const sentimentPieChart = new Chart(sentimentPieCtx, {
    type: 'pie',
    data: {
        labels: ['Positif', 'Negatif', 'Netral'],
        datasets: [{
            data: [8234, 2456, 2157],
            backgroundColor: ['#10B981', '#EF4444', '#F59E0B'],
            borderWidth: 2,
            borderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((context.parsed / total) * 100).toFixed(1);
                        return `${context.label}: ${context.parsed.toLocaleString()} (${percentage}%)`;
                    }
                }
            }
        }
    }
});

// Line Chart - Tren Sentimen
const sentimentTrendCtx = document.getElementById('sentimentTrendChart').getContext('2d');
const sentimentTrendChart = new Chart(sentimentTrendCtx, {
    type: 'line',
    data: {
        labels: Array.from({length: 30}, (_, i) => `${i + 1} Nov`),
        datasets: [
            {
                label: 'Positif',
                data: Array.from({length: 30}, () => Math.floor(Math.random() * 300) + 200),
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4
            },
            {
                label: 'Negatif',
                data: Array.from({length: 30}, () => Math.floor(Math.random() * 100) + 50),
                borderColor: '#EF4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4
            },
            {
                label: 'Netral',
                data: Array.from({length: 30}, () => Math.floor(Math.random() * 80) + 40),
                borderColor: '#F59E0B',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                tension: 0.4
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
                beginAtZero: true
            }
        }
    }
});

// Bar Chart - Top Skills
const topSkillsCtx = document.getElementById('topSkillsChart').getContext('2d');
const topSkillsChart = new Chart(topSkillsCtx, {
    type: 'bar',
    data: {
        labels: ['JavaScript', 'Python', 'React', 'Laravel', 'MySQL', 'Docker'],
        datasets: [{
            label: 'Jumlah Lowongan',
            data: [45, 38, 32, 28, 25, 22],
            backgroundColor: 'rgba(59, 130, 246, 0.8)',
            borderColor: '#3B82F6',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endpush
@endsection
