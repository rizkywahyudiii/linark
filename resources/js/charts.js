// TODO: Integrasi WebSocket/Pusher untuk update real-time chart data
// TODO: Integrasi backend untuk data statistik dan analytics
// TODO: Integrasi AI/ML untuk prediksi dan rekomendasi otomatis
// TODO: Integrasi crawling untuk data eksternal

// Chart.js configuration dan data dummy
class LinARKCharts {
    constructor() {
        this.charts = {};
        this.colors = {
            primary: '#3B82F6',
            secondary: '#10B981',
            accent: '#F59E0B',
            danger: '#EF4444',
            warning: '#F97316',
            info: '#06B6D4',
            purple: '#8B5CF6',
            pink: '#EC4899'
        };
        
        this.init();
    }

    init() {
        this.initSentimentChart();
        this.initJobTrendsChart();
        this.initApplicantStatsChart();
        this.initCompanyPerformanceChart();
        this.initSkillsChart();
        this.initGeographicChart();
    }

    // Chart Sentimen Analisis
    initSentimentChart() {
        const ctx = document.getElementById('sentimentChart');
        if (!ctx) return;

        this.charts.sentiment = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Positif', 'Netral', 'Negatif'],
                datasets: [{
                    data: [65, 25, 10],
                    backgroundColor: [
                        this.colors.secondary,
                        this.colors.accent,
                        this.colors.danger
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // Chart Trend Lowongan Kerja
    initJobTrendsChart() {
        const ctx = document.getElementById('jobTrendsChart');
        if (!ctx) return;

        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        
        this.charts.jobTrends = new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Lowongan Dibuka',
                    data: [120, 135, 150, 180, 200, 220, 250, 280, 300, 320, 350, 380],
                    borderColor: this.colors.primary,
                    backgroundColor: this.colors.primary + '20',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Lowongan Ditutup',
                    data: [100, 110, 125, 150, 170, 190, 220, 250, 270, 290, 320, 350],
                    borderColor: this.colors.secondary,
                    backgroundColor: this.colors.secondary + '20',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#E5E7EB'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                }
            }
        });
    }

    // Chart Statistik Pelamar
    initApplicantStatsChart() {
        const ctx = document.getElementById('applicantStatsChart');
        if (!ctx) return;

        this.charts.applicantStats = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Teknologi', 'Keuangan', 'Kesehatan', 'Pendidikan', 'Manufaktur', 'Retail', 'Lainnya'],
                datasets: [{
                    label: 'Jumlah Pelamar',
                    data: [450, 320, 280, 200, 180, 150, 120],
                    backgroundColor: [
                        this.colors.primary,
                        this.colors.secondary,
                        this.colors.accent,
                        this.colors.warning,
                        this.colors.info,
                        this.colors.purple,
                        this.colors.pink
                    ],
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Pelamar: ${context.parsed.y}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#E5E7EB'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Chart Performa Perusahaan
    initCompanyPerformanceChart() {
        const ctx = document.getElementById('companyPerformanceChart');
        if (!ctx) return;

        this.charts.companyPerformance = new Chart(ctx, {
            type: 'radar',
            data: {
                labels: ['Reputasi', 'Gaji', 'Kesejahteraan', 'Karir', 'Work-Life Balance', 'Teknologi'],
                datasets: [{
                    label: 'Perusahaan A',
                    data: [85, 80, 90, 75, 85, 95],
                    borderColor: this.colors.primary,
                    backgroundColor: this.colors.primary + '20',
                    borderWidth: 2,
                    pointBackgroundColor: this.colors.primary,
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: this.colors.primary
                }, {
                    label: 'Perusahaan B',
                    data: [70, 85, 75, 90, 80, 85],
                    borderColor: this.colors.secondary,
                    backgroundColor: this.colors.secondary + '20',
                    borderWidth: 2,
                    pointBackgroundColor: this.colors.secondary,
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: this.colors.secondary
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    }
                },
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            stepSize: 20
                        },
                        grid: {
                            color: '#E5E7EB'
                        },
                        pointLabels: {
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });
    }

    // Chart Skills yang Diminta
    initSkillsChart() {
        const ctx = document.getElementById('skillsChart');
        if (!ctx) return;

        this.charts.skills = new Chart(ctx, {
            type: 'horizontalBar',
            data: {
                labels: ['JavaScript', 'Python', 'Java', 'React', 'Node.js', 'SQL', 'AWS', 'Docker'],
                datasets: [{
                    label: 'Permintaan Skills',
                    data: [95, 88, 82, 90, 85, 78, 75, 70],
                    backgroundColor: [
                        this.colors.primary,
                        this.colors.secondary,
                        this.colors.accent,
                        this.colors.warning,
                        this.colors.info,
                        this.colors.purple,
                        this.colors.pink,
                        this.colors.danger
                    ],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Permintaan: ${context.parsed.x}%`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: '#E5E7EB'
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Chart Distribusi Geografis
    initGeographicChart() {
        const ctx = document.getElementById('geographicChart');
        if (!ctx) return;

        this.charts.geographic = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Semarang', 'Lainnya'],
                datasets: [{
                    data: [35, 25, 20, 10, 8, 2],
                    backgroundColor: [
                        this.colors.primary,
                        this.colors.secondary,
                        this.colors.accent,
                        this.colors.warning,
                        this.colors.info,
                        this.colors.purple
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value}% (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // Update data chart secara real-time (simulasi)
    updateCharts() {
        // Simulasi update data setiap 5 detik
        setInterval(() => {
            this.updateSentimentData();
            this.updateJobTrendsData();
        }, 5000);
    }

    // Update data sentimen
    updateSentimentData() {
        if (this.charts.sentiment) {
            const newData = [
                Math.floor(Math.random() * 20) + 60, // Positif: 60-80
                Math.floor(Math.random() * 15) + 20, // Netral: 20-35
                Math.floor(Math.random() * 10) + 5   // Negatif: 5-15
            ];
            
            this.charts.sentiment.data.datasets[0].data = newData;
            this.charts.sentiment.update('none');
        }
    }

    // Update data trend lowongan
    updateJobTrendsData() {
        if (this.charts.jobTrends) {
            const newOpenings = this.charts.jobTrends.data.datasets[0].data.map(value => 
                value + Math.floor(Math.random() * 10) - 5
            );
            const newClosings = this.charts.jobTrends.data.datasets[1].data.map(value => 
                value + Math.floor(Math.random() * 8) - 4
            );
            
            this.charts.jobTrends.data.datasets[0].data = newOpenings;
            this.charts.jobTrends.data.datasets[1].data = newClosings;
            this.charts.jobTrends.update('none');
        }
    }

    // Export chart sebagai gambar
    exportChart(chartName, format = 'png') {
        if (this.charts[chartName]) {
            const chart = this.charts[chartName];
            const url = chart.toBase64Image();
            
            const link = document.createElement('a');
            link.download = `${chartName}-chart.${format}`;
            link.href = url;
            link.click();
        }
    }

    // Destroy semua chart
    destroy() {
        Object.values(this.charts).forEach(chart => {
            if (chart && typeof chart.destroy === 'function') {
                chart.destroy();
            }
        });
        this.charts = {};
    }
}

// Inisialisasi chart ketika DOM ready
document.addEventListener('DOMContentLoaded', function() {
    // Pastikan Chart.js sudah dimuat
    if (typeof Chart !== 'undefined') {
        window.linarkCharts = new LinARKCharts();
        
        // Mulai update real-time
        window.linarkCharts.updateCharts();
        
        // Export functions untuk digunakan di HTML
        window.exportChart = function(chartName, format) {
            window.linarkCharts.exportChart(chartName, format);
        };
    } else {
        console.error('Chart.js tidak ditemukan. Pastikan library sudah dimuat.');
    }
});

// Cleanup ketika halaman unload
window.addEventListener('beforeunload', function() {
    if (window.linarkCharts) {
        window.linarkCharts.destroy();
    }
});
