@extends('layouts.app')

@section('title', 'Tentang - LinARK Analisis Sentimen')

@section('content')
<!-- Header Section -->
<div class="mb-6">
    <div class="text-center">
        <h2 class="mb-2 text-3xl font-bold text-gray-800">Tentang LinARK</h2>
        <p class="text-lg text-gray-600">Platform Analisis Sentimen Real-time untuk Job Fair</p>
    </div>
</div>

<!-- Project Overview -->
<div class="p-8 mb-8 bg-white border border-gray-200 rounded-lg shadow-sm">
    <div class="mb-8 text-center">
        <div class="flex items-center justify-center w-24 h-24 mx-auto mb-4 rounded-full bg-gradient-to-br from-blue-500 to-purple-600">
            <i class="text-4xl text-white fas fa-chart-line"></i>
        </div>
        <h3 class="mb-4 text-2xl font-bold text-gray-800">LinARK Analytics</h3>
        <p class="max-w-3xl mx-auto text-gray-600">
            LinARK adalah platform analisis sentimen real-time yang dirancang untuk menganalisis
            sentimen masyarakat terhadap Job Fair dan lowongan kerja. Platform ini menggunakan
            teknologi AI/ML untuk memberikan insight yang akurat dan real-time.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="text-center">
            <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full">
                <i class="text-2xl text-blue-600 fas fa-brain"></i>
            </div>
            <h4 class="mb-2 text-lg font-semibold text-gray-800">AI/ML Powered</h4>
            <p class="text-sm text-gray-600">
                Menggunakan model machine learning canggih untuk analisis sentimen yang akurat
            </p>
        </div>

        <div class="text-center">
            <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full">
                <i class="text-2xl text-green-600 fas fa-bolt"></i>
            </div>
            <h4 class="mb-2 text-lg font-semibold text-gray-800">Real-time Analysis</h4>
            <p class="text-sm text-gray-600">
                Analisis data real-time dengan WebSocket untuk update instan
            </p>
        </div>

        <div class="text-center">
            <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-purple-100 rounded-full">
                <i class="text-2xl text-purple-600 fas fa-chart-pie"></i>
            </div>
            <h4 class="mb-2 text-lg font-semibold text-gray-800">Data Visualization</h4>
            <p class="text-sm text-gray-600">
                Visualisasi data interaktif dengan Chart.js dan Word Cloud
            </p>
        </div>
    </div>
</div>

<!-- Technology Stack -->
<div class="p-8 mb-8 bg-white border border-gray-200 rounded-lg shadow-sm">
    <h3 class="mb-6 text-2xl font-bold text-center text-gray-800">
        <i class="mr-2 text-blue-600 fas fa-cogs"></i>
        Technology Stack
    </h3>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
        <!-- Frontend -->
        <div class="text-center">
            <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 rounded-lg bg-blue-50">
                <i class="text-3xl text-blue-600 fab fa-html5"></i>
            </div>
            <h4 class="mb-2 font-semibold text-gray-800">Frontend</h4>
            <ul class="space-y-1 text-sm text-gray-600">
                <li>• Laravel Blade</li>
                <li>• Tailwind CSS</li>
                <li>• Chart.js</li>
                <li>• Font Awesome</li>
            </ul>
        </div>

        <!-- Backend -->
        <div class="text-center">
            <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 rounded-lg bg-green-50">
                <i class="text-3xl text-green-600 fab fa-php"></i>
            </div>
            <h4 class="mb-2 font-semibold text-gray-800">Backend</h4>
            <ul class="space-y-1 text-sm text-gray-600">
                <li>• Laravel 12</li>
                <li>• PHP 8.2+</li>
                <li>• MySQL/PostgreSQL</li>
                <li>• RESTful API</li>
            </ul>
        </div>

        <!-- AI/ML -->
        <div class="text-center">
            <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 rounded-lg bg-purple-50">
                <i class="text-3xl text-purple-600 fas fa-robot"></i>
            </div>
            <h4 class="mb-2 font-semibold text-gray-800">AI/ML</h4>
            <ul class="space-y-1 text-sm text-gray-600">
                <li>• Python</li>
                <li>• TensorFlow/PyTorch</li>
                <li>• NLP Models</li>
                <li>• Sentiment Analysis</li>
            </ul>
        </div>

        <!-- Infrastructure -->
        <div class="text-center">
            <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 rounded-lg bg-yellow-50">
                <i class="text-3xl text-yellow-600 fas fa-server"></i>
            </div>
            <h4 class="mb-2 font-semibold text-gray-800">Infrastructure</h4>
            <ul class="space-y-1 text-sm text-gray-600">
                <li>• Docker</li>
                <li>• WebSocket</li>
                <li>• Redis</li>
                <li>• Queue System</li>
            </ul>
        </div>
    </div>
</div>

<!-- Features -->
<div class="p-8 mb-8 bg-white border border-gray-200 rounded-lg shadow-sm">
    <h3 class="mb-6 text-2xl font-bold text-center text-gray-800">
        <i class="mr-2 text-yellow-600 fas fa-star"></i>
        Fitur Utama
    </h3>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="space-y-4">
            <div class="flex items-start">
                <div class="flex items-center justify-center w-8 h-8 mt-1 mr-3 bg-green-100 rounded-full">
                    <i class="text-sm text-green-600 fas fa-check"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Real-time Monitoring</h4>
                    <p class="text-sm text-gray-600">Monitor sentimen masyarakat secara real-time dengan update otomatis</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex items-center justify-center w-8 h-8 mt-1 mr-3 bg-green-100 rounded-full">
                    <i class="text-sm text-green-600 fas fa-check"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Multi-Platform Support</h4>
                    <p class="text-sm text-gray-600">Analisis data dari berbagai platform sosial media</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex items-center justify-center w-8 h-8 mt-1 mr-3 bg-green-100 rounded-full">
                    <i class="text-sm text-green-600 fas fa-check"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Advanced Analytics</h4>
                    <p class="text-sm text-gray-600">Analisis mendalam dengan berbagai chart dan visualisasi</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex items-center justify-center w-8 h-8 mt-1 mr-3 bg-green-100 rounded-full">
                    <i class="text-sm text-green-600 fas fa-check"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Export & Reporting</h4>
                    <p class="text-sm text-gray-600">Export data dalam berbagai format untuk keperluan reporting</p>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="flex items-start">
                <div class="flex items-center justify-center w-8 h-8 mt-1 mr-3 bg-green-100 rounded-full">
                    <i class="text-sm text-green-600 fas fa-check"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">AI-Powered Sentiment</h4>
                    <p class="text-sm text-gray-600">Analisis sentimen menggunakan model AI yang terus belajar</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex items-center justify-center w-8 h-8 mt-1 mr-3 bg-green-100 rounded-full">
                    <i class="text-sm text-green-600 fas fa-check"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Customizable Dashboard</h4>
                    <p class="text-sm text-gray-600">Dashboard yang dapat disesuaikan dengan kebutuhan pengguna</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex items-center justify-center w-8 h-8 mt-1 mr-3 bg-green-100 rounded-full">
                    <i class="text-sm text-green-600 fas fa-check"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">API Integration</h4>
                    <p class="text-sm text-gray-600">API yang mudah diintegrasikan dengan sistem lain</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex items-center justify-center w-8 h-8 mt-1 mr-3 bg-green-100 rounded-full">
                    <i class="text-sm text-green-600 fas fa-check"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Scalable Architecture</h4>
                    <p class="text-sm text-gray-600">Arsitektur yang dapat diskalakan sesuai pertumbuhan bisnis</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Development Team -->
<div class="p-8 mb-8 bg-white border border-gray-200 rounded-lg shadow-sm">
    <h3 class="mb-6 text-2xl font-bold text-center text-gray-800">
        <i class="mr-2 text-purple-600 fas fa-users"></i>
        Tim Pengembangan
    </h3>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="text-center">
            <div class="flex items-center justify-center w-24 h-24 mx-auto mb-4 rounded-full bg-gradient-to-br from-blue-400 to-blue-600">
                <i class="text-3xl text-white fas fa-user-tie"></i>
            </div>
            <h4 class="mb-2 font-semibold text-gray-800">Project Manager</h4>
            <p class="mb-2 text-sm text-gray-600">Mengatur timeline dan koordinasi tim</p>
            <div class="flex justify-center space-x-2">
                <span class="px-2 py-1 text-xs text-blue-800 bg-blue-100 rounded-full">Leadership</span>
                <span class="px-2 py-1 text-xs text-blue-800 bg-blue-100 rounded-full">Planning</span>
            </div>
        </div>

        <div class="text-center">
            <div class="flex items-center justify-center w-24 h-24 mx-auto mb-4 rounded-full bg-gradient-to-br from-green-400 to-green-600">
                <i class="text-3xl text-white fas fa-code"></i>
            </div>
            <h4 class="mb-2 font-semibold text-gray-800">Full Stack Developer</h4>
            <p class="mb-2 text-sm text-gray-600">Pengembangan frontend dan backend</p>
            <div class="flex justify-center space-x-2">
                <span class="px-2 py-1 text-xs text-green-800 bg-green-100 rounded-full">Laravel</span>
                <span class="px-2 py-1 text-xs text-green-800 bg-green-100 rounded-full">JavaScript</span>
            </div>
        </div>

        <div class="text-center">
            <div class="flex items-center justify-center w-24 h-24 mx-auto mb-4 rounded-full bg-gradient-to-br from-purple-400 to-purple-600">
                <i class="text-3xl text-white fas fa-brain"></i>
            </div>
            <h4 class="mb-2 font-semibold text-gray-800">AI/ML Engineer</h4>
            <p class="mb-2 text-sm text-gray-600">Pengembangan model analisis sentimen</p>
            <div class="flex justify-center space-x-2">
                <span class="px-2 py-1 text-xs text-purple-800 bg-purple-100 rounded-full">Python</span>
                <span class="px-2 py-1 text-xs text-purple-800 bg-purple-100 rounded-full">NLP</span>
            </div>
        </div>
    </div>
</div>

<!-- Contact & Support -->
<div class="p-8 bg-white border border-gray-200 rounded-lg shadow-sm">
    <h3 class="mb-6 text-2xl font-bold text-center text-gray-800">
        <i class="mr-2 text-blue-600 fas fa-envelope"></i>
        Kontak & Dukungan
    </h3>

    <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
        <div>
            <h4 class="mb-4 text-lg font-semibold text-gray-800">Informasi Kontak</h4>
            <div class="space-y-3">
                <div class="flex items-center">
                    <i class="w-5 mr-3 text-blue-600 fas fa-envelope"></i>
                    <span class="text-gray-600">info@linark.com</span>
                </div>
                <div class="flex items-center">
                    <i class="w-5 mr-3 text-blue-600 fas fa-phone"></i>
                    <span class="text-gray-600">+62 21 1234 5678</span>
                </div>
                <div class="flex items-center">
                    <i class="w-5 mr-3 text-blue-600 fas fa-map-marker-alt"></i>
                    <span class="text-gray-600">Jakarta, Indonesia</span>
                </div>
                <div class="flex items-center">
                    <i class="w-5 mr-3 text-blue-600 fas fa-globe"></i>
                    <span class="text-gray-600">www.linark.com</span>
                </div>
            </div>
        </div>

        <div>
            <h4 class="mb-4 text-lg font-semibold text-gray-800">Jam Kerja</h4>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Senin - Jumat:</span>
                    <span class="font-medium">08:00 - 17:00 WIB</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Sabtu:</span>
                    <span class="font-medium">09:00 - 15:00 WIB</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Minggu:</span>
                    <span class="font-medium">Tutup</span>
                </div>
            </div>

            <div class="mt-6">
                <h5 class="mb-2 font-semibold text-gray-800">Dukungan Teknis</h5>
                <p class="text-sm text-gray-600">
                    Untuk dukungan teknis dan bug report, silakan hubungi tim development kami
                    melalui email atau sistem ticketing yang tersedia.
                </p>
            </div>
        </div>
    </div>

    <div class="mt-8 text-center">
        <button class="px-6 py-3 mr-4 text-white transition-colors bg-blue-600 rounded-lg hover:bg-blue-700">
            <i class="mr-2 fas fa-download"></i>
            Download Documentation
        </button>
        <button class="px-6 py-3 text-white transition-colors bg-gray-600 rounded-lg hover:bg-gray-700">
            <i class="mr-2 fas fa-book"></i>
            API Documentation
        </button>
    </div>
</div>

<!-- Technical Notes -->
<div class="p-4 mt-8 bg-gray-100 rounded-lg">
    <h4 class="mb-2 font-semibold text-gray-800">Catatan Teknis:</h4>
    <ul class="space-y-1 text-sm text-gray-600">
        <li>• Platform ini masih dalam tahap development dan testing</li>
        <li>• Fitur AI/ML akan diintegrasikan pada fase selanjutnya</li>
        <li>• WebSocket untuk real-time updates sedang dalam pengembangan</li>
        <li>• Data yang ditampilkan adalah dummy data untuk keperluan demo</li>
        <li>• Untuk informasi lebih lanjut, silakan hubungi tim development</li>
    </ul>
</div>
@endsection

@push('scripts')
<script>
// TODO: Implementasi fitur download documentation
// TODO: Implementasi fitur contact form
// TODO: Tambahkan animasi untuk section transitions

console.log('About page loaded');
console.log('TODO: Implementasi fitur kontak dan download');

// Smooth scroll untuk anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>
@endpush
