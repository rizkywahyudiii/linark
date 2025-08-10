@extends('layouts.app')

@section('title', 'Template Email')
@section('page-title', 'Template Email')
@section('page-description', 'Kelola template email untuk notifikasi dan komunikasi')

@section('content')
<div class="space-y-6">
    <!-- Email Templates List -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Template Email</h3>
                <button type="button" onclick="openAddModal()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <i class="fas fa-plus mr-2"></i>Tambah Template
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Template</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subjek</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="emailTemplateTableBody">
                        <!-- Dummy Data Rows -->
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">Welcome Email</div>
                                <div class="text-sm text-gray-500">Email selamat datang untuk pelamar baru</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Selamat Datang di LinARK</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Pelamar</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <button onclick="viewTemplate(1)" class="text-blue-600 hover:text-blue-900">Lihat</button>
                                <button onclick="editTemplate(1)" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                                <button onclick="deleteTemplate(1)" class="text-red-600 hover:text-red-900">Hapus</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">Job Application Status</div>
                                <div class="text-sm text-gray-500">Update status lamaran kerja</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Update Status Lamaran</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Notifikasi</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <button onclick="viewTemplate(2)" class="text-blue-600 hover:text-blue-900">Lihat</button>
                                <button onclick="editTemplate(2)" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                                <button onclick="deleteTemplate(2)" class="text-red-600 hover:text-red-900">Hapus</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">Interview Invitation</div>
                                <div class="text-sm text-gray-500">Undangan wawancara kerja</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Undangan Wawancara</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Wawancara</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Draft</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <button onclick="viewTemplate(3)" class="text-blue-600 hover:text-blue-900">Lihat</button>
                                <button onclick="editTemplate(3)" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                                <button onclick="deleteTemplate(3)" class="text-red-600 hover:text-red-900">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Email Settings -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Pengaturan Email</h3>
            <form id="emailSettingsForm" class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="smtp_host" class="block text-sm font-medium text-gray-700">SMTP Host</label>
                        <input type="text" name="smtp_host" id="smtp_host" value="smtp.gmail.com" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="smtp_port" class="block text-sm font-medium text-gray-700">SMTP Port</label>
                        <input type="number" name="smtp_port" id="smtp_port" value="587" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="smtp_username" class="block text-sm font-medium text-gray-700">SMTP Username</label>
                        <input type="email" name="smtp_username" id="smtp_username" value="noreply@linark.com" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="smtp_password" class="block text-sm font-medium text-gray-700">SMTP Password</label>
                        <input type="password" name="smtp_password" id="smtp_password" value="********" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <input type="checkbox" name="email_notifications" id="email_notifications" checked class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="email_notifications" class="ml-2 block text-sm text-gray-900">Aktifkan notifikasi email</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="email_logging" id="email_logging" checked class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="email_logging" class="ml-2 block text-sm text-gray-900">Log semua email terkirim</label>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add/Edit Template Modal -->
<div id="templateModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900" id="modalTitle">Tambah Template Email</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="templateForm" class="space-y-4">
                <input type="hidden" id="templateId" name="id">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="templateName" class="block text-sm font-medium text-gray-700">Nama Template</label>
                        <input type="text" name="name" id="templateName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Masukkan nama template">
                    </div>
                    <div>
                        <label for="templateCategory" class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select name="category" id="templateCategory" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">Pilih kategori</option>
                            <option value="pelamar">Pelamar</option>
                            <option value="notifikasi">Notifikasi</option>
                            <option value="wawancara">Wawancara</option>
                            <option value="umum">Umum</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="templateSubject" class="block text-sm font-medium text-gray-700">Subjek Email</label>
                    <input type="text" name="subject" id="templateSubject" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Masukkan subjek email">
                </div>
                <div>
                    <label for="templateContent" class="block text-sm font-medium text-gray-700">Konten Email</label>
                    <textarea name="content" id="templateContent" rows="10" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Masukkan konten email dengan variabel yang tersedia: {{nama}}, {{perusahaan}}, {{posisi}}, {{tanggal}}"></textarea>
                    <p class="mt-1 text-sm text-gray-500">Variabel yang tersedia: {{nama}}, {{perusahaan}}, {{posisi}}, {{tanggal}}, {{waktu}}, {{lokasi}}</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="templateActive" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="templateActive" class="ml-2 block text-sm text-gray-900">Template aktif</label>
                    </div>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Batal
                    </button>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Simpan Template
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Template Modal -->
<div id="viewModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Detail Template Email</h3>
                <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Template</label>
                        <p class="mt-1 text-sm text-gray-900" id="viewTemplateName">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <p class="mt-1 text-sm text-gray-900" id="viewTemplateCategory">-</p>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Subjek Email</label>
                    <p class="mt-1 text-sm text-gray-900" id="viewTemplateSubject">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Konten Email</label>
                    <div class="mt-1 p-3 bg-gray-50 rounded-md">
                        <pre class="text-sm text-gray-900 whitespace-pre-wrap" id="viewTemplateContent">-</pre>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <p class="mt-1 text-sm text-gray-900" id="viewTemplateStatus">-</p>
                </div>
            </div>
            <div class="flex justify-end mt-6">
                <button onclick="closeViewModal()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// TODO: Integrasi WebSocket/Pusher untuk update real-time template email
// TODO: Integrasi backend untuk CRUD template email
// TODO: Integrasi sistem email dan SMTP
// TODO: Integrasi preview email dan testing

// Dummy data template email
const emailTemplates = {
    1: {
        name: 'Welcome Email',
        description: 'Email selamat datang untuk pelamar baru',
        subject: 'Selamat Datang di LinARK',
        category: 'Pelamar',
        status: 'Aktif',
        content: 'Halo {{nama}},\n\nSelamat datang di LinARK! Terima kasih telah mendaftar sebagai pelamar.\n\nKami akan memproses lamaran Anda segera.\n\nSalam,\nTim LinARK'
    },
    2: {
        name: 'Job Application Status',
        description: 'Update status lamaran kerja',
        subject: 'Update Status Lamaran',
        category: 'Notifikasi',
        status: 'Aktif',
        content: 'Halo {{nama}},\n\nLamaran Anda untuk posisi {{posisi}} di {{perusahaan}} telah {{status}}.\n\nDetail lebih lanjut akan diinformasikan segera.\n\nSalam,\nTim LinARK'
    },
    3: {
        name: 'Interview Invitation',
        description: 'Undangan wawancara kerja',
        subject: 'Undangan Wawancara',
        category: 'Wawancara',
        status: 'Draft',
        content: 'Halo {{nama}},\n\nAnda diundang untuk wawancara kerja pada:\nTanggal: {{tanggal}}\nWaktu: {{waktu}}\nLokasi: {{lokasi}}\n\nMohon konfirmasi kehadiran Anda.\n\nSalam,\nTim LinARK'
    }
};

// Modal functions
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Tambah Template Email';
    document.getElementById('templateForm').reset();
    document.getElementById('templateId').value = '';
    document.getElementById('templateModal').classList.remove('hidden');
}

function editTemplate(id) {
    const template = emailTemplates[id];
    if (template) {
        document.getElementById('modalTitle').textContent = 'Edit Template Email';
        document.getElementById('templateId').value = id;
        document.getElementById('templateName').value = template.name;
        document.getElementById('templateCategory').value = template.category.toLowerCase();
        document.getElementById('templateSubject').value = template.subject;
        document.getElementById('templateContent').value = template.content;
        document.getElementById('templateActive').checked = template.status === 'Aktif';
        document.getElementById('templateModal').classList.remove('hidden');
    }
}

function viewTemplate(id) {
    const template = emailTemplates[id];
    if (template) {
        document.getElementById('viewTemplateName').textContent = template.name;
        document.getElementById('viewTemplateCategory').textContent = template.category;
        document.getElementById('viewTemplateSubject').textContent = template.subject;
        document.getElementById('viewTemplateContent').textContent = template.content;
        document.getElementById('viewTemplateStatus').textContent = template.status;
        document.getElementById('viewModal').classList.remove('hidden');
    }
}

function deleteTemplate(id) {
    if (confirm('Apakah Anda yakin ingin menghapus template ini?')) {
        // TODO: Kirim request delete ke backend
        console.log('Deleting template:', id);
        alert('Template berhasil dihapus!');
        // Refresh table atau remove row
    }
}

function closeModal() {
    document.getElementById('templateModal').classList.add('hidden');
}

function closeViewModal() {
    document.getElementById('viewModal').classList.add('hidden');
}

// Form submission
document.getElementById('templateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const templateId = formData.get('id');
    
    if (templateId) {
        // Update existing template
        alert('Template berhasil diupdate!');
    } else {
        // Add new template
        alert('Template berhasil ditambahkan!');
    }
    
    closeModal();
    // TODO: Refresh table atau add new row
});

// Email settings form submission
document.getElementById('emailSettingsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // TODO: Kirim pengaturan SMTP ke backend
    console.log('Saving email settings...');
    alert('Pengaturan email berhasil disimpan!');
});

// Close modals when clicking outside
document.getElementById('templateModal').addEventListener('click', function(event) {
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
