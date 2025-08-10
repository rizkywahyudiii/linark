/**
 * Dashboard Analitik Sentimen - JavaScript Functions
 * TODO: Integrasikan dengan backend untuk data real-time
 */

class DashboardManager {
    constructor() {
        this.charts = {};
        this.updateInterval = null;
        this.websocket = null;
        this.isConnected = false;

        this.init();
    }

    init() {
        console.log('Initializing Dashboard Manager...');
        this.setupEventListeners();
        this.setupCharts();
        this.startRealTimeUpdates();

        // TODO: Integrasikan dengan WebSocket backend
        this.setupWebSocket();
    }

    setupEventListeners() {
        // Refresh button
        const refreshBtn = document.getElementById('refreshBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => this.refreshData());
        }

        // Auto-refresh toggle
        const autoRefreshToggle = document.getElementById('autoRefreshToggle');
        if (autoRefreshToggle) {
            autoRefreshToggle.addEventListener('change', (e) => {
                if (e.target.checked) {
                    this.startAutoRefresh();
                } else {
                    this.stopAutoRefresh();
                }
            });
        }
    }

    setupCharts() {
        // Chart sudah diinisialisasi di dashboard.blade.php
        // TODO: Tambahkan referensi chart untuk update data
        console.log('Charts initialized');
    }

    setupWebSocket() {
        // TODO: Implementasi WebSocket connection
        // TODO: Tambahkan error handling dan reconnection logic
        console.log('WebSocket setup - TODO: Integrasikan dengan backend');

        // Simulasi koneksi WebSocket
        this.simulateWebSocketConnection();
    }

    simulateWebSocketConnection() {
        // Simulasi untuk demo purposes
        setInterval(() => {
            this.updateRealTimeData();
        }, 5000); // Update setiap 5 detik
    }

    updateRealTimeData() {
        // TODO: Ganti dengan data real dari WebSocket
        const mockData = this.generateMockData();
        this.updateDashboard(mockData);
    }

    generateMockData() {
        return {
            timestamp: new Date().toLocaleTimeString('id-ID'),
            newTweets: Math.floor(Math.random() * 200) + 50,
            sentimentChanges: {
                positive: (Math.random() * 4 - 2).toFixed(1),
                negative: (Math.random() * 4 - 2).toFixed(1),
                neutral: (Math.random() * 4 - 2).toFixed(1)
            },
            trendingKeywords: ['inflasi', 'pertumbuhan', 'ekonomi', 'investasi'][Math.floor(Math.random() * 4)]
        };
    }

    updateDashboard(data) {
        // Update real-time status
        this.updateRealTimeStatus(data);

        // Update chart data
        this.updateCharts(data);

        // Log update
        console.log('Dashboard updated:', data);
    }

    updateRealTimeStatus(data) {
        const statusContainer = document.querySelector('.real-time-updates');
        if (statusContainer) {
            const newUpdate = document.createElement('div');
            newUpdate.className = 'flex items-center p-3 bg-blue-50 rounded-lg';
            newUpdate.innerHTML = `
                <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                <span class="text-blue-800 text-sm">
                    <strong>${data.timestamp}</strong> - ${data.newTweets} tweet baru dianalisis
                </span>
            `;

            // Tambahkan update baru di atas
            statusContainer.insertBefore(newUpdate, statusContainer.firstChild);

            // Hapus update lama jika terlalu banyak
            const updates = statusContainer.children;
            if (updates.length > 5) {
                statusContainer.removeChild(updates[updates.length - 1]);
            }
        }
    }

    updateCharts(data) {
        // TODO: Update chart data dengan data real
        // TODO: Implementasi smooth transition untuk chart updates
        console.log('Updating charts with new data:', data);
    }

    startRealTimeUpdates() {
        console.log('Starting real-time updates...');
        // TODO: Implementasi dengan WebSocket atau Server-Sent Events
    }

    startAutoRefresh() {
        console.log('Auto-refresh enabled');
        this.updateInterval = setInterval(() => {
            this.refreshData();
        }, 30000); // Refresh setiap 30 detik
    }

    stopAutoRefresh() {
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
            console.log('Auto-refresh disabled');
        }
    }

    refreshData() {
        console.log('Manual refresh triggered');
        // TODO: Implementasi refresh data dari backend
        this.updateRealTimeData();
    }

    // Error handling
    handleError(error) {
        console.error('Dashboard error:', error);

        // TODO: Tampilkan notifikasi error ke user
        // TODO: Implementasi retry mechanism
    }

    // Cleanup
    destroy() {
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
        }

        if (this.websocket) {
            this.websocket.close();
        }

        console.log('Dashboard Manager destroyed');
    }
}

// Export untuk penggunaan global
window.DashboardManager = DashboardManager;

// Auto-initialize jika DOM sudah ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new DashboardManager();
    });
} else {
    new DashboardManager();
}

// TODO: Tambahkan fitur export data
// TODO: Tambahkan fitur filter berdasarkan periode waktu
// TODO: Tambahkan fitur search dan filter kata kunci
// TODO: Tambahkan fitur notification untuk update penting
// TODO: Tambahkan fitur dark mode toggle
// TODO: Tambahkan fitur responsive design untuk mobile
