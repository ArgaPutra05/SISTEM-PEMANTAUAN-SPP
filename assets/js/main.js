/**
 * Main JavaScript Handler
 * Sistem Pemantauan SPP Siswa PAUD Ceria
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Theme Switcher (Dark Mode / Light Mode)
    initThemeSwitcher();

    // 2. Real-time Clock & Date Widget in Indonesian
    initIndonesianClock();

    // 3. Mobile Sidebar Toggle Handler
    initSidebarToggle();

    // 4. Interactive Status Card & Pill Filtering
    initStatusCardFiltering();

    // 5. Modal Status Update Data Binding
    initStatusModal();

    // 6. Interactive Visual Analytics Charts (Chart.js)
    initDashboardCharts();
});

/**
 * Theme Switcher Toggle (Light Mode vs Dark Mode)
 */
function initThemeSwitcher() {
    const themeBtn = document.getElementById('themeToggleBtn');
    const themeIcon = document.getElementById('themeToggleIcon');

    // Retrieve stored theme or default to dark
    const savedTheme = localStorage.getItem('spp_theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme, themeIcon);

    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = (currentTheme === 'dark') ? 'light' : 'dark';

            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('spp_theme', newTheme);
            updateThemeIcon(newTheme, themeIcon);
            updateChartThemeColors(newTheme);
        });
    }
}

function updateThemeIcon(theme, iconEl) {
    if (!iconEl) return;
    if (theme === 'light') {
        iconEl.className = 'fa-solid fa-sun text-warning';
        iconEl.parentElement.setAttribute('title', 'Beralih ke Mode Gelap');
    } else {
        iconEl.className = 'fa-solid fa-moon text-indigo';
        iconEl.parentElement.setAttribute('title', 'Beralih ke Mode Terang');
    }
}

/**
 * Real-time Clock Widget Generator
 */
function initIndonesianClock() {
    const dateWidgetEl = document.getElementById('realtime-date');
    const timeWidgetEl = document.getElementById('realtime-clock');

    if (!dateWidgetEl && !timeWidgetEl) return;

    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const months = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    function updateClock() {
        const now = new Date();
        const dayName = days[now.getDay()];
        const dateNum = now.getDate();
        const monthName = months[now.getMonth()];
        const yearNum = now.getFullYear();

        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');

        if (dateWidgetEl) {
            dateWidgetEl.innerHTML = `📅 ${dayName}, ${dateNum} ${monthName} ${yearNum}`;
        }
        if (timeWidgetEl) {
            timeWidgetEl.innerHTML = `${hours}:${minutes}:${seconds} WIB`;
        }
    }

    updateClock();
    setInterval(updateClock, 1000);
}

/**
 * Mobile Sidebar Toggle
 */
function initSidebarToggle() {
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    const sidebar = document.querySelector('.sidebar');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            sidebar.classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function (e) {
            if (window.innerWidth < 992 && sidebar.classList.contains('show')) {
                if (!sidebar.contains(e.target) && e.target !== toggleBtn) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }
}

/**
 * Interactive Status Card & Table Filtering
 */
let currentStatusFilter = 'all';

function initStatusCardFiltering() {
    const statCards = document.querySelectorAll('.stat-card.clickable');
    const filterPills = document.querySelectorAll('.status-pill-btn');
    const searchInput = document.getElementById('tableSearchInput');

    // Click handler for Stat Cards
    statCards.forEach(card => {
        card.addEventListener('click', function () {
            const filterValue = this.getAttribute('data-status-filter');
            applyFilters(filterValue);
        });
    });

    // Click handler for Filter Pills
    filterPills.forEach(pill => {
        pill.addEventListener('click', function () {
            const filterValue = this.getAttribute('data-status-filter');
            applyFilters(filterValue);
        });
    });

    // Keyup handler for Search Bar
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            applyFilters(currentStatusFilter);
        });
    }
}

function applyFilters(statusFilter) {
    currentStatusFilter = statusFilter || 'all';

    const searchInput = document.getElementById('tableSearchInput');
    const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
    const tableBody = document.getElementById('monitoringTableBody');

    if (!tableBody) return;

    // 1. Update active states on Stat Cards
    document.querySelectorAll('.stat-card.clickable').forEach(card => {
        const filter = card.getAttribute('data-status-filter');
        if (filter === currentStatusFilter) {
            card.classList.add('active-filter');
        } else {
            card.classList.remove('active-filter');
        }
    });

    // 2. Update active states on Filter Pills
    document.querySelectorAll('.status-pill-btn').forEach(pill => {
        const filter = pill.getAttribute('data-status-filter');
        if (filter === currentStatusFilter) {
            pill.classList.add('active');
        } else {
            pill.classList.remove('active');
        }
    });

    // 3. Filter Table Rows
    const rows = tableBody.getElementsByTagName('tr');
    let visibleCount = 0;

    Array.from(rows).forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        if (!rowStatus) return; // Skip empty/no data rows

        const textContent = row.textContent.toLowerCase();
        const matchesSearch = (query === '' || textContent.includes(query));
        const matchesStatus = (currentStatusFilter === 'all' || rowStatus === currentStatusFilter);

        if (matchesSearch && matchesStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    // Handle empty search/filter result display
    let emptyRow = document.getElementById('noResultsRow');
    if (visibleCount === 0) {
        if (!emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.id = 'noResultsRow';
            emptyRow.innerHTML = `
                <td colspan="7" class="text-center py-5 text-muted">
                    <i class="fa-solid fa-filter-circle-xmark fa-3x mb-3 text-secondary opacity-50"></i>
                    <p class="mb-0 fw-semibold">Tidak ada data siswa yang cocok dengan filter status: <strong>${currentStatusFilter}</strong>.</p>
                </td>
            `;
            tableBody.appendChild(emptyRow);
        } else {
            emptyRow.style.display = '';
        }
    } else if (emptyRow) {
        emptyRow.style.display = 'none';
    }
}

/**
 * Dynamic Modal Binding for Status Update
 */
function initStatusModal() {
    const updateModalEl = document.getElementById('modalUpdateStatus');
    if (!updateModalEl) return;

    updateModalEl.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        if (!button) return;

        const id = button.getAttribute('data-id');
        const nama = button.getAttribute('data-nama');
        const kelas = button.getAttribute('data-kelas');
        const status = button.getAttribute('data-status');
        const catatan = button.getAttribute('data-catatan') || '';

        // Populate fields inside the modal
        document.getElementById('modal_spp_id').value = id;
        document.getElementById('modal_nama_siswa').textContent = nama;
        document.getElementById('modal_nama_kelas').textContent = kelas;
        document.getElementById('modal_status').value = status;
        document.getElementById('modal_catatan').value = catatan;
    });
}

/**
 * Interactive Visual Analytics Charts (Chart.js)
 */
let sppDonutChart = null;
let sppBarChart = null;

function initDashboardCharts() {
    const donutCtx = document.getElementById('statusDonutChart');
    const barCtx = document.getElementById('kelasBarChart');

    if (!donutCtx || !barCtx || !window.sppChartData || typeof Chart === 'undefined') {
        return;
    }

    const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
    const isDark = (currentTheme === 'dark');
    const textColor = isDark ? '#cbd5e1' : '#334155';
    const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.08)';

    const data = window.sppChartData;

    // 1. Donut Chart: Overall Payment Status Ratio
    sppDonutChart = new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: ['Lunas', 'Belum Bayar'],
            datasets: [{
                data: [data.totalLunas, data.totalBelum],
                backgroundColor: ['#10b981', '#f43f5e'],
                hoverBackgroundColor: ['#059669', '#e11d48'],
                borderWidth: 3,
                borderColor: isDark ? '#151c2c' : '#ffffff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: textColor,
                        padding: 16,
                        font: {
                            family: 'Plus Jakarta Sans',
                            size: 13,
                            weight: '600'
                        },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: isDark ? 'rgba(15, 23, 42, 0.95)' : 'rgba(255, 255, 255, 0.95)',
                    titleColor: isDark ? '#f8fafc' : '#0f172a',
                    bodyColor: isDark ? '#cbd5e1' : '#334155',
                    borderColor: isDark ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)',
                    borderWidth: 1,
                    padding: 12,
                    boxPadding: 6,
                    usePointStyle: true,
                    callbacks: {
                        label: function(context) {
                            const value = context.raw || 0;
                            const total = data.totalLunas + data.totalBelum;
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return ` ${context.label}: ${value} Siswa (${percentage}%)`;
                        }
                    }
                }
            },
            animation: {
                animateScale: true,
                animateRotate: true,
                duration: 1000
            }
        }
    });

    // 2. Bar Chart: Per-Class Payment Comparison
    sppBarChart = new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: data.kelasLabels,
            datasets: [
                {
                    label: 'Siswa Lunas',
                    data: data.kelasLunas,
                    backgroundColor: '#10b981',
                    hoverBackgroundColor: '#059669',
                    borderRadius: 8,
                    borderSkipped: false,
                    barPercentage: 0.65,
                    categoryPercentage: 0.7
                },
                {
                    label: 'Belum Bayar',
                    data: data.kelasBelum,
                    backgroundColor: '#f43f5e',
                    hoverBackgroundColor: '#e11d48',
                    borderRadius: 8,
                    borderSkipped: false,
                    barPercentage: 0.65,
                    categoryPercentage: 0.7
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        color: textColor,
                        padding: 14,
                        font: {
                            family: 'Plus Jakarta Sans',
                            size: 12,
                            weight: '600'
                        },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: isDark ? 'rgba(15, 23, 42, 0.95)' : 'rgba(255, 255, 255, 0.95)',
                    titleColor: isDark ? '#f8fafc' : '#0f172a',
                    bodyColor: isDark ? '#cbd5e1' : '#334155',
                    borderColor: isDark ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)',
                    borderWidth: 1,
                    padding: 12,
                    boxPadding: 6,
                    usePointStyle: true
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: textColor,
                        font: {
                            family: 'Plus Jakarta Sans',
                            size: 11,
                            weight: '600'
                        }
                    }
                },
                y: {
                    grid: {
                        color: gridColor
                    },
                    ticks: {
                        color: textColor,
                        stepSize: 1,
                        precision: 0,
                        font: {
                            family: 'Plus Jakarta Sans',
                            size: 11,
                            weight: '600'
                        }
                    },
                    beginAtZero: true
                }
            },
            animation: {
                duration: 1000
            }
        }
    });
}

/**
 * Update Chart theme colors dynamically when theme is switched
 */
function updateChartThemeColors(theme) {
    const isDark = (theme === 'dark');
    const textColor = isDark ? '#cbd5e1' : '#334155';
    const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.08)';

    if (sppDonutChart) {
        sppDonutChart.options.plugins.legend.labels.color = textColor;
        sppDonutChart.options.plugins.tooltip.backgroundColor = isDark ? 'rgba(15, 23, 42, 0.95)' : 'rgba(255, 255, 255, 0.95)';
        sppDonutChart.options.plugins.tooltip.titleColor = isDark ? '#f8fafc' : '#0f172a';
        sppDonutChart.options.plugins.tooltip.bodyColor = textColor;
        sppDonutChart.data.datasets[0].borderColor = isDark ? '#151c2c' : '#ffffff';
        sppDonutChart.update();
    }

    if (sppBarChart) {
        sppBarChart.options.plugins.legend.labels.color = textColor;
        sppBarChart.options.plugins.tooltip.backgroundColor = isDark ? 'rgba(15, 23, 42, 0.95)' : 'rgba(255, 255, 255, 0.95)';
        sppBarChart.options.plugins.tooltip.titleColor = isDark ? '#f8fafc' : '#0f172a';
        sppBarChart.options.plugins.tooltip.bodyColor = textColor;
        sppBarChart.options.scales.x.ticks.color = textColor;
        sppBarChart.options.scales.y.ticks.color = textColor;
        sppBarChart.options.scales.y.grid.color = gridColor;
        sppBarChart.update();
    }
}

