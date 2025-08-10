@extends('layouts.app')

@section('title', 'Pendaftaran Pelamar')
@section('page-title', 'Pendaftaran Pelamar Baru')
@section('page-description', 'Daftar sebagai pelamar untuk Job Fair dengan mengisi form di bawah ini')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- QR Code Section -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <div class="text-center">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Scan QR Code untuk Pendaftaran Cepat</h3>
            <div class="bg-gray-100 rounded-lg p-6 inline-block">
                <div class="w-48 h-48 bg-gray-300 rounded-lg flex items-center justify-center">
                    <i class="fas fa-qrcode text-6xl text-gray-500"></i>
                </div>
                <p class="text-sm text-gray-600 mt-2">QR Code akan di-generate otomatis</p>
            </div>
            <!-- TODO: Integrasi backend - QR Code akan di-generate dengan data pendaftaran -->
        </div>
    </div>

    <!-- Form Pendaftaran -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Form Pendaftaran Pelamar</h3>
            <p class="text-sm text-gray-500">Lengkapi semua data dengan benar</p>
        </div>

        <form action="#" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            <!-- TODO: Integrasi backend - Form akan di-submit ke endpoint /api/pelamar/daftar -->

            <!-- Data Pribadi -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-900 border-b border-gray-200 pb-2">Data Pribadi</h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nama" name="nama" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Masukkan nama lengkap">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="contoh@email.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-1">
                            Nomor HP <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="no_hp" name="no_hp" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="08xxxxxxxxxx">
                    </div>

                    <div>
                        <label for="pendidikan" class="block text-sm font-medium text-gray-700 mb-1">
                            Pendidikan Terakhir <span class="text-red-500">*</span>
                        </label>
                        <select id="pendidikan" name="pendidikan" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih pendidikan</option>
                            <option value="SMA">SMA/SMK</option>
                            <option value="D3">D3</option>
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Soft Skills -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-900 border-b border-gray-200 pb-2">Soft Skills</h4>
                <p class="text-sm text-gray-500">Pilih soft skills yang Anda miliki (bisa pilih lebih dari satu)</p>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    <label class="flex items-center">
                        <input type="checkbox" name="soft_skills[]" value="komunikasi" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Komunikasi</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="soft_skills[]" value="kerja_tim" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Kerja Tim</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="soft_skills[]" value="kepemimpinan" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Kepemimpinan</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="soft_skills[]" value="problem_solving" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Problem Solving</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="soft_skills[]" value="adaptasi" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Adaptasi</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="soft_skills[]" value="manajemen_waktu" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Manajemen Waktu</span>
                    </label>
                </div>
            </div>

            <!-- Pengalaman -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-900 border-b border-gray-200 pb-2">Pengalaman Kerja</h4>

                <div>
                    <label for="pengalaman" class="block text-sm font-medium text-gray-700 mb-1">
                        Deskripsi Pengalaman <span class="text-red-500">*</span>
                    </label>
                    <textarea id="pengalaman" name="pengalaman" rows="4" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Jelaskan pengalaman kerja Anda (minimal 100 karakter)"></textarea>
                    <p class="text-sm text-gray-500 mt-1">Minimal 100 karakter</p>
                </div>
            </div>

            <!-- Upload Files -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-900 border-b border-gray-200 pb-2">Upload Dokumen</h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="cv" class="block text-sm font-medium text-gray-700 mb-1">
                            Upload CV <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-sm text-gray-500 mt-1">Format: PDF, DOC, DOCX (Max: 5MB)</p>
                        <!-- TODO: Validasi backend - Ukuran file maksimal 5MB, format yang diizinkan -->
                    </div>

                    <div>
                        <label for="foto" class="block text-sm font-medium text-gray-700 mb-1">
                            Upload Pas Foto <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="foto" name="foto" accept="image/*" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG (Max: 2MB)</p>
                        <!-- TODO: Validasi backend - Ukuran file maksimal 2MB, format gambar -->
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-4 border-t border-gray-200">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Daftar Sekarang
                </button>
            </div>
        </form>
    </div>

    <!-- Informasi Tambahan -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">Informasi Penting</h3>
                <div class="mt-2 text-sm text-blue-700">
                    <ul class="list-disc list-inside space-y-1">
                        <li>Semua field bertanda (*) wajib diisi</li>
                        <li>CV dan foto akan diverifikasi oleh tim HR</li>
                        <li>Data yang diinput akan digunakan untuk proses rekrutmen</li>
                        <li>Anda akan mendapat notifikasi email setelah pendaftaran berhasil</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// TODO: Integrasi backend - Validasi form dan upload file
// TODO: Implementasi progress bar untuk upload file
// TODO: Preview file sebelum upload
// TODO: Validasi ukuran dan format file di frontend

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const cvInput = document.getElementById('cv');
    const fotoInput = document.getElementById('foto');

    // Validasi ukuran file CV
    cvInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const maxSize = 5 * 1024 * 1024; // 5MB
            if (file.size > maxSize) {
                alert('Ukuran CV tidak boleh lebih dari 5MB');
                this.value = '';
            }
        }
    });

    // Validasi ukuran file foto
    fotoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const maxSize = 2 * 1024 * 1024; // 2MB
            if (file.size > maxSize) {
                alert('Ukuran foto tidak boleh lebih dari 2MB');
                this.value = '';
            }
        }
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // TODO: Implementasi AJAX submission ke backend
        // TODO: Tampilkan loading state
        // TODO: Handle response dari backend

        alert('Form pendaftaran berhasil dikirim! Tim HR akan menghubungi Anda segera.');
    });
});
</script>
@endpush
@endsection
