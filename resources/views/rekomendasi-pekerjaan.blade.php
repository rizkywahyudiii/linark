@extends('layouts.app')

@section('title', 'Rekomendasi Pekerjaan')
@section('page-title', 'Rekomendasi Pekerjaan')
@section('page-description', 'Temukan pekerjaan yang sesuai dengan skill dan pengalaman Anda')

@section('content')
<div class="space-y-6">
    <!-- Filter Section -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Filter Pencarian</h3>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Filter by Skill -->
            <div>
                <label for="skill_filter" class="block text-sm font-medium text-gray-700 mb-1">Skill</label>
                <select id="skill_filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Skill</option>
                    <option value="javascript">JavaScript</option>
                    <option value="python">Python</option>
                    <option value="react">React</option>
                    <option value="laravel">Laravel</option>
                    <option value="mysql">MySQL</option>
                    <option value="docker">Docker</option>
                </select>
            </div>

            <!-- Filter by Company -->
            <div>
                <label for="company_filter" class="block text-sm font-medium text-gray-700 mb-1">Perusahaan</label>
            <select id="company_filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Perusahaan</option>
                    <option value="techcorp">TechCorp Indonesia</option>
                    <option value="digitalhub">DigitalHub Solutions</option>
                    <option value="innovatech">InnovaTech</option>
                    <option value="startupid">StartupID</option>
                    <option value="techstart">TechStart</option>
                </select>
            </div>

            <!-- Filter by Location -->
            <div>
                <label for="location_filter" class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
                <select id="location_filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Lokasi</option>
                    <option value="jakarta">Jakarta</option>
                    <option value="bandung">Bandung</option>
                    <option value="surabaya">Surabaya</option>
                    <option value="yogyakarta">Yogyakarta</option>
                    <option value="semarang">Semarang</option>
                </select>
            </div>

            <!-- Filter by Score -->
            <div>
                <label for="score_filter" class="block text-sm font-medium text-gray-700 mb-1">Skor Minimal</label>
                <select id="score_filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Skor</option>
                    <option value="80">80%+</option>
                    <option value="70">70%+</option>
                    <option value="60">60%+</option>
                    <option value="50">50%+</option>
                </select>
            </div>
        </div>

        <div class="flex justify-between items-center mt-4">
            <button id="reset_filters" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">
                <i class="fas fa-undo mr-2"></i>Reset Filter
            </button>
            <button id="apply_filters" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <i class="fas fa-filter mr-2"></i>Terapkan Filter
            </button>
        </div>
    </div>

    <!-- Rekomendasi Table -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Rekomendasi Pekerjaan</h3>
                <div class="text-sm text-gray-500">
                    Menampilkan <span id="total_jobs">24</span> lowongan
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Pekerjaan & Perusahaan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Lokasi
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Skill Match
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Skor Kecocokan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="jobs_table_body">
                    <!-- Data dummy untuk rekomendasi pekerjaan -->
                    <!-- TODO: Integrasi backend - Data akan diambil dari API endpoint /api/jobs/recommendations -->
                    <!-- TODO: Implementasi algoritma rekomendasi berdasarkan skill, pengalaman, dan preferensi pelamar -->

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm font-medium text-gray-900">Frontend Developer</div>
                                <div class="text-sm text-gray-500">TechCorp Indonesia</div>
                                <div class="text-xs text-gray-400 mt-1">
                                    <i class="fas fa-clock mr-1"></i>Full-time
                                    <i class="fas fa-dollar-sign ml-3 mr-1"></i>Rp 8-12 juta
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Jakarta Selatan</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">React</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">JavaScript</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">HTML/CSS</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: 92%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">92%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium">
                            <a href="#" class="text-blue-600 hover:text-blue-900 mr-3">Detail</a>
                            <a href="#" class="text-green-600 hover:text-green-900">Apply</a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm font-medium text-gray-900">Backend Developer</div>
                                <div class="text-sm text-gray-500">DigitalHub Solutions</div>
                                <div class="text-xs text-gray-400 mt-1">
                                    <i class="fas fa-clock mr-1"></i>Full-time
                                    <i class="fas fa-dollar-sign ml-3 mr-1"></i>Rp 10-15 juta
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Bandung</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Laravel</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">PHP</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">MySQL</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: 88%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">88%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium">
                            <a href="#" class="text-blue-600 hover:text-blue-900 mr-3">Detail</a>
                            <a href="#" class="text-green-600 hover:text-green-900">Apply</a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm font-medium text-gray-900">Data Scientist</div>
                                <div class="text-sm text-gray-500">InnovaTech</div>
                                <div class="text-xs text-gray-400 mt-1">
                                    <i class="fas fa-clock mr-1"></i>Full-time
                                    <i class="fas fa-dollar-sign ml-3 mr-1"></i>Rp 12-18 juta
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Jakarta Pusat</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Python</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Machine Learning</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Statistics</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: 85%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">85%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium">
                            <a href="#" class="text-blue-600 hover:text-blue-900 mr-3">Detail</a>
                            <a href="#" class="text-green-600 hover:text-green-900">Apply</a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm font-medium text-gray-900">DevOps Engineer</div>
                                <div class="text-sm text-gray-500">StartupID</div>
                                <div class="text-xs text-gray-400 mt-1">
                                    <i class="fas fa-clock mr-1"></i>Full-time
                                    <i class="fas fa-dollar-sign ml-3 mr-1"></i>Rp 15-20 juta
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Yogyakarta</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Docker</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Kubernetes</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">AWS</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: 78%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">78%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium">
                            <a href="#" class="text-blue-600 hover:text-blue-900 mr-3">Detail</a>
                            <a href="#" class="text-green-600 hover:text-green-900">Apply</a>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm font-medium text-gray-900">UI/UX Designer</div>
                                <div class="text-sm text-gray-500">TechStart</div>
                                <div class="text-xs text-gray-400 mt-1">
                                    <i class="fas fa-clock mr-1"></i>Full-time
                                    <i class="fas fa-dollar-sign ml-3 mr-1"></i>Rp 8-12 juta
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Semarang</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Figma</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Adobe XD</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Sketch</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: 82%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">82%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium">
                            <a href="#" class="text-blue-600 hover:text-blue-900 mr-3">Detail</a>
                            <a href="#" class="text-green-600 hover:text-green-900">Apply</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
            <div class="flex-1 flex justify-between sm:hidden">
                <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Sebelumnya
                </a>
                <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Selanjutnya
                </a>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Menampilkan <span class="font-medium">1</span> sampai <span class="font-medium">5</span> dari <span class="font-medium">24</span> hasil
                    </p>
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">1</a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">2</a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">3</a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">4</a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">5</a>
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Algoritma Rekomendasi Info -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-brain text-blue-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">Bagaimana Algoritma Rekomendasi Bekerja?</h3>
                <div class="mt-2 text-sm text-blue-700">
                    <p class="mb-2">Sistem rekomendasi kami menggunakan algoritma machine learning yang mempertimbangkan:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li><strong>Skill Matching:</strong> Kesesuaian skill yang dimiliki dengan yang dibutuhkan</li>
                        <li><strong>Pengalaman Kerja:</strong> Relevansi pengalaman dengan posisi yang ditawarkan</li>
                        <li><strong>Preferensi Lokasi:</strong> Kesesuaian dengan preferensi lokasi kerja</li>
                        <li><strong>Gaji & Benefit:</strong> Kesesuaian dengan ekspektasi gaji</li>
                        <li><strong>Company Culture:</strong> Kesesuaian dengan budaya perusahaan</li>
                    </ul>
                    <!-- TODO: Integrasi backend - Algoritma rekomendasi akan menggunakan data dari database dan ML model -->
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// TODO: Integrasi backend - Implementasi filter dan pencarian real-time
// TODO: Implementasi algoritma rekomendasi berdasarkan profil pelamar
// TODO: Integrasi dengan API endpoint /api/jobs/recommendations

document.addEventListener('DOMContentLoaded', function() {
    const skillFilter = document.getElementById('skill_filter');
    const companyFilter = document.getElementById('company_filter');
    const locationFilter = document.getElementById('location_filter');
    const scoreFilter = document.getElementById('score_filter');
    const applyFiltersBtn = document.getElementById('apply_filters');
    const resetFiltersBtn = document.getElementById('reset_filters');
    const jobsTableBody = document.getElementById('jobs_table_body');

    // Apply filters
    applyFiltersBtn.addEventListener('click', function() {
        // TODO: Implementasi filter logic
        // TODO: AJAX request ke backend dengan parameter filter
        // TODO: Update tabel dengan hasil filter

        console.log('Applying filters:', {
            skill: skillFilter.value,
            company: companyFilter.value,
            location: locationFilter.value,
            score: scoreFilter.value
        });

        // Simulasi filter (akan diganti dengan AJAX request)
        alert('Filter diterapkan! (Implementasi backend diperlukan)');
    });

    // Reset filters
    resetFiltersBtn.addEventListener('click', function() {
        skillFilter.value = '';
        companyFilter.value = '';
        locationFilter.value = '';
        scoreFilter.value = '';

        // TODO: Reset tabel ke data awal
        // TODO: AJAX request untuk data tanpa filter
    });

    // TODO: Implementasi real-time search
    // TODO: Implementasi pagination
    // TODO: Implementasi sorting berdasarkan kolom
    // TODO: Implementasi detail view untuk setiap lowongan
    // TODO: Implementasi apply functionality
});
</script>
@endpush
@endsection
