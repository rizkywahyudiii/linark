@extends('layouts.app')

@section('title', 'Word Cloud - LinARK Analisis Sentimen')

@section('content')
<!-- Header Section -->
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Word Cloud</h2>
            <p class="text-gray-600 mt-1">Visualisasi kata kunci dan trending topics</p>
        </div>
        <div class="flex space-x-3">
            <button class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                <i class="fas fa-sync-alt mr-2"></i>
                Refresh
            </button>
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-download mr-2"></i>
                Export
            </button>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-filter mr-2 text-purple-600"></i>
        Filter Word Cloud
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sentimen</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option>Semua Sentimen</option>
                <option>Positif</option>
                <option>Negatif</option>
                <option>Netral</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Platform</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option>Semua Platform</option>
                <option>Twitter</option>
                <option>Instagram</option>
                <option>Facebook</option>
                <option>LinkedIn</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                <option>Hari Ini</option>
                <option>Minggu Ini</option>
                <option>Bulan Ini</option>
                <option>3 Bulan Terakhir</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Min. Frekuensi</label>
            <input type="number" min="1" value="5" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
        </div>
    </div>

    <div class="mt-4 flex justify-end">
        <button class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
            Terapkan Filter
        </button>
    </div>
</div>

<!-- Word Cloud Visualization -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-cloud mr-2 text-purple-600"></i>
        Word Cloud Kata Kunci
    </h3>

    <!-- Placeholder untuk Word Cloud -->
    <div class="word-cloud-container bg-gradient-to-br from-purple-100 to-blue-100 rounded-lg p-8 min-h-96 flex items-center justify-center">
        <div class="text-center">
            <i class="fas fa-cloud text-8xl text-purple-400 mb-4"></i>
            <h4 class="text-2xl font-semibold text-gray-700 mb-2">Word Cloud Placeholder</h4>
            <p class="text-gray-600 mb-4">Visualisasi kata kunci akan ditampilkan di sini</p>
            <p class="text-sm text-gray-500">Kata yang lebih sering muncul akan ditampilkan lebih besar</p>
        </div>
    </div>

    {{-- TODO: Integrasikan word cloud dari backend dengan library seperti d3.js atau Chart.js --}}
    {{-- TODO: Tambahkan fitur hover untuk melihat detail frekuensi kata --}}
    {{-- TODO: Tambahkan fitur click untuk filter berdasarkan kata tertentu --}}
</div>

<!-- Trending Keywords -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Top Positive Keywords -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-arrow-up mr-2 text-green-600"></i>
            Top Positive Keywords
        </h3>

        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-green-600 mr-3">1</span>
                    <span class="font-medium text-gray-800">Job Fair</span>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-green-600">1,234</div>
                    <div class="text-sm text-gray-500">mentions</div>
                </div>
            </div>

            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-green-600 mr-3">2</span>
                    <span class="font-medium text-gray-800">Lowongan Kerja</span>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-green-600">987</div>
                    <div class="text-sm text-gray-500">mentions</div>
                </div>
            </div>

            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-green-600 mr-3">3</span>
                    <span class="font-medium text-gray-800">Karir</span>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-green-600">756</div>
                    <div class="text-sm text-gray-500">mentions</div>
                </div>
            </div>

            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-green-600 mr-3">4</span>
                    <span class="font-medium text-gray-800">Industri</span>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-green-600">543</div>
                    <div class="text-sm text-gray-500">mentions</div>
                </div>
            </div>

            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-green-600 mr-3">5</span>
                    <span class="font-medium text-gray-800">Pertumbuhan</span>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-green-600">432</div>
                    <div class="text-sm text-gray-500">mentions</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Negative Keywords -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-arrow-down mr-2 text-red-600"></i>
            Top Negative Keywords
        </h3>

        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-red-600 mr-3">1</span>
                    <span class="font-medium text-gray-800">Inflasi</span>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-red-600">234</div>
                    <div class="text-sm text-gray-500">mentions</div>
                </div>
            </div>

            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-red-600 mr-3">2</span>
                    <span class="font-medium text-gray-800">Resesi</span>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-red-600">187</div>
                    <div class="text-sm text-gray-500">mentions</div>
                </div>
            </div>

            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-red-600 mr-3">3</span>
                    <span class="font-medium text-gray-800">Pengangguran</span>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-red-600">156</div>
                    <div class="text-sm text-gray-500">mentions</div>
                </div>
            </div>

            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-red-600 mr-3">4</span>
                    <span class="font-medium text-gray-800">Krisis</span>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-red-600">123</div>
                    <div class="text-sm text-gray-500">mentions</div>
                </div>
            </div>

            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-red-600 mr-3">5</span>
                    <span class="font-medium text-gray-800">Mahal</span>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold text-red-600">98</div>
                    <div class="text-sm text-gray-500">mentions</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Keyword Analysis -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-chart-bar mr-2 text-blue-600"></i>
        Analisis Kata Kunci
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Sentimen Distribution -->
        <div class="text-center">
            <div class="text-3xl font-bold text-blue-600 mb-2">68.2%</div>
            <div class="text-sm text-gray-600">Kata Kunci Positif</div>
            <div class="text-xs text-gray-500 mt-1">Dari total 2,378 kata unik</div>
        </div>

        <div class="text-center">
            <div class="text-3xl font-bold text-red-600 mb-2">18.7%</div>
            <div class="text-sm text-gray-600">Kata Kunci Negatif</div>
            <div class="text-xs text-gray-500 mt-1">Dari total 2,378 kata unik</div>
        </div>

        <div class="text-center">
            <div class="text-3xl font-bold text-gray-600 mb-2">13.1%</div>
            <div class="text-sm text-gray-600">Kata Kunci Netral</div>
            <div class="text-xs text-gray-500 mt-1">Dari total 2,378 kata unik</div>
        </div>
    </div>
</div>

<!-- Recent Keywords -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-clock mr-2 text-yellow-600"></i>
        Kata Kunci Terbaru
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-4 bg-yellow-50 rounded-lg border border-yellow-200">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700">Job Fair</span>
                <span class="text-xs text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full">Trending</span>
            </div>
            <div class="text-lg font-bold text-yellow-600">+45%</div>
            <div class="text-xs text-gray-500">dari kemarin</div>
        </div>

        <div class="p-4 bg-green-50 rounded-lg border border-green-200">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700">Lowongan Kerja</span>
                <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">Rising</span>
            </div>
            <div class="text-lg font-bold text-green-600">+23%</div>
            <div class="text-xs text-gray-500">dari kemarin</div>
        </div>

        <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700">Karir</span>
                <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Stable</span>
            </div>
            <div class="text-lg font-bold text-blue-600">+8%</div>
            <div class="text-xs text-gray-500">dari kemarin</div>
        </div>

        <div class="p-4 bg-red-50 rounded-lg border border-red-200">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700">Inflasi</span>
                <span class="text-xs text-red-600 bg-red-100 px-2 py-1 rounded-full">Declining</span>
            </div>
            <div class="text-lg font-bold text-red-600">-12%</div>
            <div class="text-xs text-gray-500">dari kemarin</div>
        </div>
    </div>

    {{-- TODO: Integrasikan data kata kunci real-time dari backend --}}
    {{-- TODO: Tambahkan fitur search dan filter kata kunci --}}
    {{-- TODO: Tambahkan fitur export data kata kunci --}}
</div>
@endsection

@push('scripts')
<script>
// TODO: Implementasi Word Cloud dengan library seperti d3.js
// TODO: Tambahkan interaktivitas untuk filter dan search
// TODO: Integrasikan dengan backend untuk data real-time

console.log('Word Cloud page loaded');
console.log('TODO: Implementasi visualisasi word cloud');

// Simulasi data kata kunci
const keywordData = {
    positive: [
        { word: 'Job Fair', frequency: 1234, sentiment: 'positive' },
        { word: 'Lowongan Kerja', frequency: 987, sentiment: 'positive' },
        { word: 'Karir', frequency: 756, sentiment: 'positive' },
        { word: 'Industri', frequency: 543, sentiment: 'positive' },
        { word: 'Pertumbuhan', frequency: 432, sentiment: 'positive' }
    ],
    negative: [
        { word: 'Inflasi', frequency: 234, sentiment: 'negative' },
        { word: 'Resesi', frequency: 187, sentiment: 'negative' },
        { word: 'Pengangguran', frequency: 156, sentiment: 'negative' },
        { word: 'Krisis', frequency: 123, sentiment: 'negative' },
        { word: 'Mahal', frequency: 98, sentiment: 'negative' }
    ],
    neutral: [
        { word: 'Ekonomi', frequency: 321, sentiment: 'neutral' },
        { word: 'Pasar', frequency: 234, sentiment: 'neutral' },
        { word: 'Investasi', frequency: 187, sentiment: 'neutral' },
        { word: 'Bisnis', frequency: 156, sentiment: 'neutral' },
        { word: 'Finansial', frequency: 123, sentiment: 'neutral' }
    ]
};

// TODO: Implementasi visualisasi word cloud
// TODO: Tambahkan fitur hover dan click untuk kata kunci
// TODO: Tambahkan animasi dan transisi
</script>
@endpush
