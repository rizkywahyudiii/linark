@extends('layouts.app')

@section('title', 'Manajemen Perusahaan')
@section('page-title', 'Manajemen Perusahaan')
@section('page-description', 'Kelola data perusahaan dan informasi terkait')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-medium text-gray-900">Daftar Perusahaan</h2>
            <p class="mt-1 text-sm text-gray-500">Total {{ count($perusahaan ?? []) }} perusahaan terdaftar</p>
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
                Tambah Perusahaan
            </button>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="p-4 bg-white rounded-lg shadow">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Cari</label>
                <input type="text" id="searchInput" placeholder="Nama perusahaan, industri..." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Industri</label>
                <select id="industryFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Industri</option>
                    <option value="technology">Teknologi</option>
                    <option value="finance">Keuangan</option>
                    <option value="healthcare">Kesehatan</option>
                    <option value="retail">Retail</option>
                    <option value="manufacturing">Manufaktur</option>
                </select>
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Status</label>
                <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                    <option value="pending">Pending</option>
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
                            Perusahaan
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Industri
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Lokasi
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Status
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Lowongan Aktif
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="perusahaanTableBody">
                    <!-- Dummy Data Row 1 -->
                    <tr class="hover:bg-gray-50" data-id="1">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-10 h-10">
                                    <img class="w-10 h-10 rounded-full" src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=256&h=256&q=80" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">TechCorp Indonesia</div>
                                    <div class="text-sm text-gray-500">techcorp.id</div>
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
                            8 lowongan
                        </td>
                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                            <div class="flex space-x-2">
                                <button type="button" class="text-blue-600 hover:text-blue-900" onclick="viewPerusahaan(1)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="text-yellow-600 hover:text-yellow-900" onclick="editPerusahaan(1)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="text-red-600 hover:text-red-900" onclick="deletePerusahaan(1)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Dummy Data Row 2 -->
                    <tr class="hover:bg-gray-50" data-id="2">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-10 h-10">
                                    <img class="w-10 h-10 rounded-full" src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=256&h=256&q=80" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">FinanceHub Asia</div>
                                    <div class="text-sm text-gray-500">financehub.asia</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                Keuangan
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                            Jakarta Pusat
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                Aktif
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                            5 lowongan
                        </td>
                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                            <div class="flex space-x-2">
                                <button type="button" class="text-blue-600 hover:text-blue-900" onclick="viewPerusahaan(2)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="text-yellow-600 hover:text-yellow-900" onclick="editPerusahaan(2)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="text-red-600 hover:text-red-900" onclick="deletePerusahaan(2)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Dummy Data Row 3 -->
                    <tr class="hover:bg-gray-50" data-id="3">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-10 h-10">
                                    <img class="w-10 h-10 rounded-full" src="https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=256&h=256&q=80" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">HealthCare Plus</div>
                                    <div class="text-sm text-gray-500">healthcare.plus</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold text-purple-800 bg-purple-100 rounded-full">
                                Kesehatan
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                            Surabaya
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">
                                Pending
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                            3 lowongan
                        </td>
                        <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                            <div class="flex space-x-2">
                                <button type="button" class="text-blue-600 hover:text-blue-900" onclick="viewPerusahaan(3)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="text-yellow-600 hover:text-yellow-900" onclick="editPerusahaan(3)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="text-red-600 hover:text-red-900" onclick="deletePerusahaan(3)">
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

<!-- Add/Edit Modal -->
<div id="perusahaanModal" class="fixed inset-0 z-50 hidden w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50">
    <div class="relative w-11/12 p-5 mx-auto bg-white border rounded-md shadow-lg top-20 md:w-3/4 lg:w-1/2">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900" id="modalTitle">Tambah Perusahaan</h3>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="text-xl fas fa-times"></i>
                </button>
            </div>
            <form id="perusahaanForm" class="space-y-4">
                <input type="hidden" id="perusahaanId" name="id">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Nama Perusahaan *</label>
                        <input type="text" id="nama" name="nama" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Website</label>
                        <input type="url" id="website" name="website" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Industri *</label>
                        <select id="industri" name="industri" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Industri</option>
                            <option value="technology">Teknologi</option>
                            <option value="finance">Keuangan</option>
                            <option value="healthcare">Kesehatan</option>
                            <option value="retail">Retail</option>
                            <option value="manufacturing">Manufaktur</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Lokasi *</label>
                        <input type="text" id="lokasi" name="lokasi" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Telepon</label>
                        <input type="tel" id="telepon" name="telepon" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block mb-1 text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium text-gray-700">Status</label>
                        <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="active">Aktif</option>
                            <option value="inactive">Tidak Aktif</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end pt-4 space-x-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Modal -->
<div id="viewModal" class="fixed inset-0 z-50 hidden w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50">
    <div class="relative w-11/12 p-5 mx-auto bg-white border rounded-md shadow-lg top-20 md:w-3/4 lg:w-1/2">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Detail Perusahaan</h3>
                <button type="button" onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="text-xl fas fa-times"></i>
                </button>
            </div>
            <div id="viewContent" class="space-y-4">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// TODO: Integrasi WebSocket/Pusher untuk update real-time data perusahaan
// Implementasi akan menggunakan Pusher untuk notifikasi real-time ketika ada perubahan data perusahaan
// atau lowongan baru yang ditambahkan

// TODO: Integrasi backend untuk CRUD data perusahaan
// Implementasi akan menggunakan Laravel Eloquent untuk operasi database dengan validasi dan sanitasi

// TODO: Integrasi AI/ML untuk analisis sentimen perusahaan dan rekomendasi otomatis
// Implementasi akan menggunakan OpenAI API untuk menganalisis review dan feedback perusahaan

// TODO: Integrasi crawling untuk data perusahaan dari sumber eksternal
// Implementasi akan menggunakan Laravel Queue dan Job untuk crawling otomatis dari job portal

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

// Dummy data perusahaan
const perusahaanData = {
    1: {
        nama: 'TechCorp Indonesia',
        website: 'techcorp.id',
        industri: 'Teknologi',
        lokasi: 'Jakarta Selatan',
        email: 'info@techcorp.id',
        telepon: '+62 21 555-0123',
        deskripsi: 'Perusahaan teknologi terkemuka yang fokus pada pengembangan software dan solusi digital.',
        status: 'Aktif',
        lowongan: 8
    },
    2: {
        nama: 'FinanceHub Asia',
        website: 'financehub.asia',
        industri: 'Keuangan',
        lokasi: 'Jakarta Pusat',
        email: 'contact@financehub.asia',
        telepon: '+62 21 555-0456',
        deskripsi: 'Platform keuangan digital yang menyediakan layanan investasi dan manajemen aset.',
        status: 'Aktif',
        lowongan: 5
    },
    3: {
        nama: 'HealthCare Plus',
        website: 'healthcare.plus',
        industri: 'Kesehatan',
        lokasi: 'Surabaya',
        email: 'info@healthcare.plus',
        telepon: '+62 31 555-0789',
        deskripsi: 'Layanan kesehatan terpadu dengan teknologi modern untuk perawatan pasien.',
        status: 'Pending',
        lowongan: 3
    }
};

// Modal functions
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Tambah Perusahaan';
    document.getElementById('perusahaanForm').reset();
    document.getElementById('perusahaanId').value = '';
    document.getElementById('perusahaanModal').classList.remove('hidden');
}

function editPerusahaan(id) {
    const data = perusahaanData[id];
    if (data) {
        document.getElementById('modalTitle').textContent = 'Edit Perusahaan';
        document.getElementById('perusahaanId').value = id;
        document.getElementById('nama').value = data.nama;
        document.getElementById('website').value = data.website;
        document.getElementById('industri').value = data.industri.toLowerCase();
        document.getElementById('lokasi').value = data.lokasi;
        document.getElementById('email').value = data.email;
        document.getElementById('telepon').value = data.telepon;
        document.getElementById('deskripsi').value = data.deskripsi;
        document.getElementById('status').value = data.status;
        document.getElementById('perusahaanModal').classList.remove('hidden');
    }
}

function viewPerusahaan(id) {
    const data = perusahaanData[id];
    if (data) {
        const viewContent = document.getElementById('viewContent');
        viewContent.innerHTML = `
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Perusahaan</label>
                    <p class="mt-1 text-sm text-gray-900">${data.nama}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Website</label>
                    <p class="mt-1 text-sm text-gray-900">${data.website}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Industri</label>
                    <p class="mt-1 text-sm text-gray-900">${data.industri}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                    <p class="mt-1 text-sm text-gray-900">${data.lokasi}</p>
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
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <p class="mt-1 text-sm text-gray-900">${data.status}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Lowongan Aktif</label>
                    <p class="mt-1 text-sm text-gray-900">${data.lowongan} lowongan</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <p class="mt-1 text-sm text-gray-900">${data.deskripsi}</p>
                </div>
            </div>
        `;
        document.getElementById('viewModal').classList.remove('hidden');
    }
}

function deletePerusahaan(id) {
    if (confirm('Apakah Anda yakin ingin menghapus perusahaan ini?')) {
        // TODO: Implement backend delete logic
        alert(`Perusahaan dengan ID ${id} akan dihapus`);
        // Remove from table
        const row = document.querySelector(`tr[data-id="${id}"]`);
        if (row) {
            row.remove();
        }
    }
}

function closeModal() {
    document.getElementById('perusahaanModal').classList.add('hidden');
}

function closeViewModal() {
    document.getElementById('viewModal').classList.add('hidden');
}

// Form submission
document.getElementById('perusahaanForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const id = formData.get('id');

    if (id) {
        // TODO: Implement backend update logic
        alert('Perusahaan berhasil diupdate!');
    } else {
        // TODO: Implement backend create logic
        alert('Perusahaan berhasil ditambahkan!');
    }

    closeModal();
});

// Filter functions
function applyFilters() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const industryFilter = document.getElementById('industryFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;

    // TODO: Implement backend filtering logic
    console.log('Applying filters:', { searchTerm, industryFilter, statusFilter });
}

// Close modals when clicking outside
document.getElementById('perusahaanModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeModal();
    }
});

document.getElementById('viewModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeViewModal();
    }
});
</script>
@endpush
