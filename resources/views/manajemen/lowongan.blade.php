@extends('layouts.app')

@section('title', 'Manajemen Lowongan')
@section('page-title', 'Manajemen Lowongan')
@section('page-description', 'Kelola lowongan pekerjaan dan informasi posisi')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-medium text-gray-900">Daftar Lowongan</h2>
            <p class="mt-1 text-sm text-gray-500">Total {{ count($lowongan ?? []) }} lowongan aktif</p>
        </div>
        <div class="flex mt-4 space-x-3 sm:mt-0">
            <!-- Export Buttons -->
            <div class="relative inline-block text-left">
                <button type="button" id="export-dropdown" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="mr-2 fas fa-download"></i>
                    Export
                    <i class="ml-2 fas fa-chevron-down"></i>
                </button>
                <div id="export-menu" class="absolute right-0 z-10 hidden w-48 mt-2 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5">
                    <div class="py-1">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="mr-2 text-green-600 fas fa-file-excel"></i>
                            Export Excel
                        </a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="mr-2 text-red-600 fas fa-file-pdf"></i>
                            Export PDF
                        </a>
                    </div>
                </div>
            </div>

            <!-- Add New Button -->
            <button type="button" onclick="openAddModal()" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="mr-2 fas fa-plus"></i>
                Tambah Lowongan
            </button>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="p-4 bg-white rounded-lg shadow">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-5">
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Cari</label>
                <input type="text" id="searchInput" placeholder="Judul lowongan, perusahaan..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Kategori</label>
                <select id="categoryFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    <option value="technology">Teknologi</option>
                    <option value="finance">Keuangan</option>
                    <option value="healthcare">Kesehatan</option>
                    <option value="marketing">Marketing</option>
                    <option value="hr">HR</option>
                </select>
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Lokasi</label>
                <select id="locationFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Lokasi</option>
                    <option value="jakarta">Jakarta</option>
                    <option value="surabaya">Surabaya</option>
                    <option value="bandung">Bandung</option>
                    <option value="medan">Medan</option>
                    <option value="semarang">Semarang</option>
                </select>
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Status</label>
                <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="closed">Ditutup</option>
                    <option value="draft">Draft</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="button" onclick="applyFilters()" class="w-full px-4 py-2 text-white bg-gray-600 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    <i class="mr-2 fas fa-search"></i>
                    Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="overflow-hidden bg-white rounded-lg shadow">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Lowongan
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Perusahaan
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Kategori
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Lokasi
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Status
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Pelamar
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="lowonganTableBody">
                    <!-- Dummy Data Row 1 -->
                    <tr class="hover:bg-gray-50" data-id="1">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div>
                                <div class="text-sm font-medium text-gray-900">Frontend Developer</div>
                                <div class="text-sm text-gray-500">Full-time • 3-5 tahun pengalaman</div>
                                <div class="text-xs text-gray-400">Posted: 15 Jan 2024</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-8 h-8">
                                    <img class="w-8 h-8 rounded-full" src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=256&h=256&q=80" alt="">
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">TechCorp Indonesia</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">
                                Teknologi
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                            Jakarta Selatan
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                Aktif
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-gray-900">24</span>
                                <span class="ml-1 text-xs text-gray-500">pelamar</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                            <div class="flex space-x-2">
                                <button type="button" class="text-blue-600 hover:text-blue-900" onclick="viewLowongan(1)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="text-yellow-600 hover:text-yellow-900" onclick="editLowongan(1)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="text-red-600 hover:text-red-900" onclick="deleteLowongan(1)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// TODO: Integrasi WebSocket/Pusher untuk update real-time data lowongan
// Implementasi akan menggunakan Pusher untuk notifikasi real-time ketika ada lowongan baru

// TODO: Integrasi backend untuk CRUD data lowongan
// Implementasi akan menggunakan Laravel Eloquent untuk operasi database

// TODO: Integrasi AI/ML untuk analisis lowongan dan rekomendasi otomatis
// Implementasi akan menggunakan OpenAI API untuk menganalisis deskripsi lowongan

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

// Filter functions
function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const categoryFilter = document.getElementById('categoryFilter').value;
    const locationFilter = document.getElementById('locationFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;

    // TODO: Implement backend filtering logic
    console.log('Applying filters:', { searchTerm, categoryFilter, locationFilter, statusFilter });
}

// Modal functions
function openAddModal() {
    alert('Fitur tambah lowongan akan diimplementasikan');
}

function viewLowongan(id) {
    alert(`Melihat lowongan ID: ${id}`);
}

function editLowongan(id) {
    alert(`Edit lowongan ID: ${id}`);
}

function deleteLowongan(id) {
    if (confirm('Apakah Anda yakin ingin menghapus lowongan ini?')) {
        alert(`Lowongan dengan ID ${id} akan dihapus`);
    }
}
</script>
@endpush
