@extends('layouts.app')

@section('title', 'QR Generator')
@section('page-title', 'QR Generator')
@section('page-description', 'Buat dan kelola QR code untuk berbagai keperluan')

@section('content')
<div class="space-y-6">
    <!-- QR Code Generator -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Buat QR Code</h3>
            <form id="qrForm" class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="qrType" class="block text-sm font-medium text-gray-700">Tipe QR Code</label>
                        <select name="type" id="qrType" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="url">URL/Website</option>
                            <option value="text">Teks</option>
                            <option value="email">Email</option>
                            <option value="phone">Nomor Telepon</option>
                            <option value="wifi">WiFi</option>
                            <option value="vcard">Kartu Nama (vCard)</option>
                        </select>
                    </div>
                    <div>
                        <label for="qrSize" class="block text-sm font-medium text-gray-700">Ukuran QR Code</label>
                        <select name="size" id="qrSize" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="200">200x200 px</option>
                            <option value="300" selected>300x300 px</option>
                            <option value="400">400x400 px</option>
                            <option value="500">500x500 px</option>
                        </select>
                    </div>
                </div>

                <!-- URL Input -->
                <div id="urlInput" class="qr-input">
                    <label for="qrUrl" class="block text-sm font-medium text-gray-700">URL Website</label>
                    <input type="url" name="url" id="qrUrl" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="https://example.com">
                </div>

                <!-- Text Input -->
                <div id="textInput" class="qr-input hidden">
                    <label for="qrText" class="block text-sm font-medium text-gray-700">Teks</label>
                    <textarea name="text" id="qrText" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Masukkan teks yang ingin di-encode"></textarea>
                </div>

                <!-- Email Input -->
                <div id="emailInput" class="qr-input hidden">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="qrEmail" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="qrEmail" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="email@example.com">
                        </div>
                        <div>
                            <label for="qrSubject" class="block text-sm font-medium text-gray-700">Subjek (Opsional)</label>
                            <input type="text" name="subject" id="qrSubject" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Subjek email">
                        </div>
                    </div>
                </div>

                <!-- Phone Input -->
                <div id="phoneInput" class="qr-input hidden">
                    <label for="qrPhone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                    <input type="tel" name="phone" id="qrPhone" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="+62 812-3456-7890">
                </div>

                <!-- WiFi Input -->
                <div id="wifiInput" class="qr-input hidden">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="qrSsid" class="block text-sm font-medium text-gray-700">Nama WiFi (SSID)</label>
                            <input type="text" name="ssid" id="qrSsid" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Nama WiFi">
                        </div>
                        <div>
                            <label for="qrPassword" class="block text-sm font-medium text-gray-700">Password WiFi</label>
                            <input type="password" name="password" id="qrPassword" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Password WiFi">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 mt-4">
                        <div>
                            <label for="qrEncryption" class="block text-sm font-medium text-gray-700">Enkripsi</label>
                            <select name="encryption" id="qrEncryption" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option value="WPA">WPA/WPA2/WPA3</option>
                                <option value="WEP">WEP</option>
                                <option value="nopass">Tidak Ada Password</option>
                            </select>
                        </div>
                        <div>
                            <label for="qrHidden" class="block text-sm font-medium text-gray-700">WiFi Tersembunyi</label>
                            <select name="hidden" id="qrHidden" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option value="false">Tidak</option>
                                <option value="true">Ya</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- vCard Input -->
                <div id="vcardInput" class="qr-input hidden">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="qrFirstName" class="block text-sm font-medium text-gray-700">Nama Depan</label>
                            <input type="text" name="firstName" id="qrFirstName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Nama Depan">
                        </div>
                        <div>
                            <label for="qrLastName" class="block text-sm font-medium text-gray-700">Nama Belakang</label>
                            <input type="text" name="lastName" id="qrLastName" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Nama Belakang">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 mt-4">
                        <div>
                            <label for="qrVcardEmail" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="vcardEmail" id="qrVcardEmail" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="email@example.com">
                        </div>
                        <div>
                            <label for="qrVcardPhone" class="block text-sm font-medium text-gray-700">Telepon</label>
                            <input type="tel" name="vcardPhone" id="qrVcardPhone" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="+62 812-3456-7890">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label for="qrCompany" class="block text-sm font-medium text-gray-700">Perusahaan</label>
                        <input type="text" name="company" id="qrCompany" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Nama Perusahaan">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fas fa-qrcode mr-2"></i>Generate QR Code
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- QR Code Preview -->
    <div id="qrPreview" class="bg-white shadow rounded-lg hidden">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Preview QR Code</h3>
            <div class="text-center">
                <div id="qrCodeContainer" class="inline-block p-4 bg-white border-2 border-gray-200 rounded-lg">
                    <div id="qrCodeImage" class="mx-auto"></div>
                </div>
                <div class="mt-4 space-y-2">
                    <p class="text-sm text-gray-600" id="qrCodeInfo">QR Code berhasil dibuat!</p>
                    <div class="flex justify-center space-x-3">
                        <button onclick="downloadQR()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            <i class="fas fa-download mr-2"></i>Download
                        </button>
                        <button onclick="printQR()" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
                            <i class="fas fa-print mr-2"></i>Print
                        </button>
                        <button onclick="shareQR()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <i class="fas fa-share mr-2"></i>Share
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- QR Code History -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Riwayat QR Code</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Konten</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Dibuat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">URL</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">https://linark.com</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-15 10:30</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <button onclick="viewHistoryQR(1)" class="text-blue-600 hover:text-blue-900">Lihat</button>
                                <button onclick="deleteHistoryQR(1)" class="text-red-600 hover:text-red-900">Hapus</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Email</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">info@linark.com</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-14 15:45</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <button onclick="viewHistoryQR(2)" class="text-blue-600 hover:text-blue-900">Lihat</button>
                                <button onclick="deleteHistoryQR(2)" class="text-red-600 hover:text-red-900">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
// TODO: Integrasi WebSocket/Pusher untuk update real-time QR code
// TODO: Integrasi backend untuk menyimpan riwayat QR code
// TODO: Integrasi sistem sharing dan analytics QR code
// TODO: Integrasi AI untuk analisis penggunaan QR code

// Show/hide input fields based on QR type
document.getElementById('qrType').addEventListener('change', function() {
    const type = this.value;
    const inputs = document.querySelectorAll('.qr-input');
    
    // Hide all inputs first
    inputs.forEach(input => input.classList.add('hidden'));
    
    // Show relevant input
    if (type === 'url') {
        document.getElementById('urlInput').classList.remove('hidden');
    } else if (type === 'text') {
        document.getElementById('textInput').classList.remove('hidden');
    } else if (type === 'email') {
        document.getElementById('emailInput').classList.remove('hidden');
    } else if (type === 'phone') {
        document.getElementById('phoneInput').classList.remove('hidden');
    } else if (type === 'wifi') {
        document.getElementById('wifiInput').classList.remove('hidden');
    } else if (type === 'vcard') {
        document.getElementById('vcardInput').classList.remove('hidden');
    }
});

// Generate QR Code
document.getElementById('qrForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const type = document.getElementById('qrType').value;
    const size = parseInt(document.getElementById('qrSize').value);
    let content = '';
    
    // Generate content based on type
    switch(type) {
        case 'url':
            content = document.getElementById('qrUrl').value;
            if (!content) {
                alert('Masukkan URL yang valid!');
                return;
            }
            break;
        case 'text':
            content = document.getElementById('qrText').value;
            if (!content) {
                alert('Masukkan teks!');
                return;
            }
            break;
        case 'email':
            const email = document.getElementById('qrEmail').value;
            const subject = document.getElementById('qrSubject').value;
            if (!email) {
                alert('Masukkan email yang valid!');
                return;
            }
            content = `mailto:${email}${subject ? `?subject=${encodeURIComponent(subject)}` : ''}`;
            break;
        case 'phone':
            content = document.getElementById('qrPhone').value;
            if (!content) {
                alert('Masukkan nomor telepon!');
                return;
            }
            content = `tel:${content}`;
            break;
        case 'wifi':
            const ssid = document.getElementById('qrSsid').value;
            const password = document.getElementById('qrPassword').value;
            const encryption = document.getElementById('qrEncryption').value;
            const hidden = document.getElementById('qrHidden').value;
            
            if (!ssid) {
                alert('Masukkan nama WiFi!');
                return;
            }
            
            content = `WIFI:T:${encryption};S:${ssid};P:${password};H:${hidden};;`;
            break;
        case 'vcard':
            const firstName = document.getElementById('qrFirstName').value;
            const lastName = document.getElementById('qrLastName').value;
            const vcardEmail = document.getElementById('qrVcardEmail').value;
            const vcardPhone = document.getElementById('qrVcardPhone').value;
            const company = document.getElementById('qrCompany').value;
            
            if (!firstName || !lastName) {
                alert('Masukkan nama lengkap!');
                return;
            }
            
            content = `BEGIN:VCARD\nVERSION:3.0\nFN:${firstName} ${lastName}\nEMAIL:${vcardEmail}\nTEL:${vcardPhone}\nORG:${company}\nEND:VCARD`;
            break;
    }
    
    // Generate QR Code
    generateQRCode(content, size);
    
    // Show preview
    document.getElementById('qrPreview').classList.remove('hidden');
    
    // TODO: Simpan ke riwayat
    console.log('Generated QR Code:', { type, content, size });
});

function generateQRCode(content, size) {
    const container = document.getElementById('qrCodeImage');
    container.innerHTML = '';
    
    QRCode.toCanvas(container, content, {
        width: size,
        margin: 2,
        color: {
            dark: '#000000',
            light: '#FFFFFF'
        }
    }, function(error) {
        if (error) {
            console.error('Error generating QR code:', error);
            alert('Gagal membuat QR code!');
        }
    });
}

function downloadQR() {
    const canvas = document.querySelector('#qrCodeImage canvas');
    if (canvas) {
        const link = document.createElement('a');
        link.download = 'qr-code.png';
        link.href = canvas.toDataURL();
        link.click();
    }
}

function printQR() {
    const canvas = document.querySelector('#qrCodeImage canvas');
    if (canvas) {
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Print QR Code</title>
                    <style>
                        body { text-align: center; padding: 20px; }
                        img { max-width: 100%; height: auto; }
                    </style>
                </head>
                <body>
                    <h2>QR Code</h2>
                    <img src="${canvas.toDataURL()}" alt="QR Code">
                    <script>window.print();</script>
                </body>
            </html>
        `);
        printWindow.document.close();
    }
}

function shareQR() {
    if (navigator.share) {
        navigator.share({
            title: 'QR Code LinARK',
            text: 'QR Code yang dibuat dengan LinARK',
            url: window.location.href
        });
    } else {
        // Fallback: copy to clipboard
        const canvas = document.querySelector('#qrCodeImage canvas');
        if (canvas) {
            canvas.toBlob(function(blob) {
                const item = new ClipboardItem({ 'image/png': blob });
                navigator.clipboard.write([item]).then(function() {
                    alert('QR Code berhasil disalin ke clipboard!');
                });
            });
        }
    }
}

function viewHistoryQR(id) {
    // TODO: Tampilkan QR code dari riwayat
    alert(`Melihat QR Code dengan ID: ${id}`);
}

function deleteHistoryQR(id) {
    if (confirm('Apakah Anda yakin ingin menghapus QR Code ini dari riwayat?')) {
        // TODO: Hapus dari riwayat
        alert(`QR Code dengan ID: ${id} berhasil dihapus!`);
    }
}

// Initialize with URL input visible
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('urlInput').classList.remove('hidden');
});
</script>
@endpush
