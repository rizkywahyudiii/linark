@extends('layouts.app')

@section('title', 'Data Pelamar')
@section('page-title', 'Data Pelamar')
@section('page-description', 'Kelola data pelamar dan dokumen terkait')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-medium text-gray-900">Daftar Pelamar</h2>
            <p class="mt-1 text-sm text-gray-500">Total {{ count($pelamar ?? []) }} pelamar terdaftar</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <!-- Export Buttons -->
            <div class="relative inline-block text-left">
                <button type="button" id="export-dropdown" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-download mr-2"></i>
                    Export
                    <i class="fas fa-chevron-down ml-2"></i>
                </button>
                <div id="export-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-10">
                    <div class="py-1">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-file-excel mr-2 text-green-600"></i>
                            Export Excel
                        </a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-file-pdf mr-2 text-red-600"></i>
                            Export PDF
                        </a>
                    </div>
                </div>
            </div>

            <!-- Add New Button -->
            <button type="button" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="fas fa-plus mr-2"></i>
                Tambah Pelamar
            </button>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white p-4 rounded-lg shadow">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                <input type="text" placeholder="Nama, email, atau posisi..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="reviewed">Direview</option>
                    <option value="accepted">Diterima</option>
                    <option value="rejected">Ditolak</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Posisi</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Posisi</option>
                    <option value="developer">Developer</option>
                    <option value="designer">Designer</option>
                    <option value="marketing">Marketing</option>
                    <option value="hr">HR</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="button" class="w-full px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    <i class="fas fa-search mr-2"></i>
                    Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Pelamar
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Posisi
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tanggal Daftar
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Dokumen
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <!-- Dummy Data Row 1 -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-full" src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=4&w=256&h=256&q=60" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Sarah Johnson</div>
                                    <div class="text-sm text-gray-500">sarah.johnson@email.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                Frontend Developer
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Pending Review
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            15 Jan 2024
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex space-x-2">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-file-pdf mr-1"></i>CV
                                </span>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-image mr-1"></i>Foto
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <button type="button" class="text-blue-600 hover:text-blue-900" onclick="viewDetail(1)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="text-green-600 hover:text-green-900" onclick="downloadCV(1)">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button type="button" class="text-purple-600 hover:text-purple-900" onclick="downloadPhoto(1)">
                                    <i class="fas fa-image"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Dummy Data Row 2 -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-full" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=4&w=256&h=256&q=60" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Michael Chen</div>
                                    <div class="text-sm text-gray-500">michael.chen@email.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                UI/UX Designer
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Diterima
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            12 Jan 2024
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex space-x-2">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-file-pdf mr-1"></i>CV
                                </span>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-image mr-1"></i>Foto
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <button type="button" class="text-blue-600 hover:text-blue-900" onclick="viewDetail(2)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="text-green-600 hover:text-green-900" onclick="downloadCV(2)">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button type="button" class="text-purple-600 hover:text-purple-900" onclick="downloadPhoto(2)">
                                    <i class="fas fa-image"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Dummy Data Row 3 -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-full" src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=4&w=256&h=256&q=60" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Emily Rodriguez</div>
                                    <div class="text-sm text-gray-500">emily.rodriguez@email.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                Marketing Specialist
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                Ditolak
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            10 Jan 2024
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex space-x-2">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-file-pdf mr-1"></i>CV
                                </span>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    <i class="fas fa-times mr-1"></i>No Foto
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <button type="button" class="text-blue-600 hover:text-blue-900" onclick="viewDetail(3)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="text-green-600 hover:text-green-900" onclick="downloadCV(3)">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button type="button" class="text-gray-400 cursor-not-allowed">
                                    <i class="fas fa-image"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            <div class="flex items-center justify-between">
                <div class="flex-1 flex justify-between sm:hidden">
                    <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Previous
                    </a>
                    <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Next
                    </a>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing <span class="font-medium">1</span> to <span class="font-medium">3</span> of <span class="font-medium">12</span> results
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-50 text-sm font-medium text-blue-600">1</a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">2</a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">3</a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">4</a>
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div id="detailModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Detail Pelamar</h3>
                <button type="button" onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="detailContent" class="space-y-4">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// TODO: Integrasi WebSocket/Pusher untuk update real-time data pelamar
// Implementasi akan menggunakan Pusher untuk notifikasi real-time ketika ada pelamar baru
// atau perubahan status pelamar

// TODO: Integrasi backend untuk CRUD data pelamar
// Implementasi akan menggunakan Laravel Eloquent untuk operasi database

// TODO: Integrasi AI/ML untuk analisis CV dan rekomendasi otomatis
// Implementasi akan menggunakan OpenAI API atau model lokal untuk analisis dokumen

// TODO: Integrasi crawling untuk data pelamar dari sumber eksternal
// Implementasi akan menggunakan Laravel Queue dan Job untuk crawling otomatis

// Export dropdown functionality
document.getElementById('export-dropdown').addEventListener('click', function() {
    const menu = document.getElementById('export-menu');
    menu.classList.toggle('hidden');
});

// Close export menu when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('export-dropdown');
    const menu = document.getElementById('export-menu');

    if (!dropdown.contains(event.target)) {
        menu.classList.add('hidden');
    }
});

// View detail function
function viewDetail(id) {
    // TODO: Fetch data from backend API
    const detailContent = document.getElementById('detailContent');

    // Dummy data - replace with API call
    const pelamarData = {
        1: {
            nama: 'Sarah Johnson',
            email: 'sarah.johnson@email.com',
            telepon: '+62 812-3456-7890',
            alamat: 'Jl. Sudirman No. 123, Jakarta Pusat',
            posisi: 'Frontend Developer',
            pengalaman: '3 tahun',
            pendidikan: 'S1 Informatika, Universitas Indonesia',
            skills: 'React, Vue.js, JavaScript, HTML, CSS',
            status: 'Pending Review'
        },
        2: {
            nama: 'Michael Chen',
            email: 'michael.chen@email.com',
            telepon: '+62 813-4567-8901',
            alamat: 'Jl. Thamrin No. 456, Jakarta Pusat',
            posisi: 'UI/UX Designer',
            pengalaman: '5 tahun',
            pendidikan: 'S1 Desain Grafis, Institut Seni Indonesia',
            skills: 'Figma, Adobe XD, Photoshop, Illustrator',
            status: 'Diterima'
        },
        3: {
            nama: 'Emily Rodriguez',
            email: 'emily.rodriguez@email.com',
            telepon: '+62 814-5678-9012',
            alamat: 'Jl. Gatot Subroto No. 789, Jakarta Selatan',
            posisi: 'Marketing Specialist',
            pengalaman: '4 tahun',
            pendidikan: 'S1 Marketing, Universitas Padjadjaran',
            skills: 'Digital Marketing, SEO, Social Media, Google Ads',
            status: 'Ditolak'
        }
    };

    const data = pelamarData[id];
    if (data) {
        detailContent.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <p class="mt-1 text-sm text-gray-900">${data.nama}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <p class="mt-1 text-sm text-gray-900">${data.email}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Telepon</label>
                    <p class="mt-1 text-sm text-gray-900">${data.telepon}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Posisi</label>
                    <p class="mt-1 text-sm text-gray-900">${data.posisi}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pengalaman</label>
                    <p class="mt-1 text-sm text-gray-900">${data.pengalaman}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <p class="mt-1 text-sm text-gray-900">${data.status}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                    <p class="mt-1 text-sm text-gray-900">${data.alamat}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Pendidikan</label>
                    <p class="mt-1 text-sm text-gray-900">${data.pendidikan}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Skills</label>
                    <p class="mt-1 text-sm text-gray-900">${data.skills}</p>
                </div>
            </div>
        `;
    }

    document.getElementById('detailModal').classList.remove('hidden');
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

// Download functions
function downloadCV(id) {
    // TODO: Implement backend download logic
    alert(`Downloading CV for pelamar ID: ${id}`);
}

function downloadPhoto(id) {
    // TODO: Implement backend download logic
    alert(`Downloading photo for pelamar ID: ${id}`);
}

// Close modal when clicking outside
document.getElementById('detailModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeDetailModal();
    }
});
</script>
@endpush
