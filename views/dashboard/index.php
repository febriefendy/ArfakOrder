<!-- WELCOME HEADER -->
<div class="card bg-white border-0 shadow-sm mb-4" style="border-left: 5px solid var(--arfak-primary) !important;">
    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-success-subtle text-success border border-success-subtle">
                    <i class="bi bi-geo-alt-fill me-1"></i>Sentra Anyaman Jali Klampar
                </span>
                <span class="badge bg-secondary-subtle text-secondary">
                    Role: <strong class="text-capitalize"><?= htmlspecialchars($role) ?></strong>
                </span>
            </div>
            <h4 class="fw-bold mb-1 text-dark">Selamat Datang di ArfakOrder</h4>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                Sistem Informasi Manajemen Pesanan & Monitoring Produksi UMKM Arfak Craft (Dusun Temor Leke, Desa Klampar, Pamekasan).
            </p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($role === 'admin'): ?>
                <a href="index.php?page=orders_create" class="btn btn-primary btn-sm shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i>Buat Pesanan Baru
                </a>
            <?php endif; ?>
            <a href="index.php?page=production" class="btn btn-outline-success btn-sm">
                <i class="bi bi-gear-wide-connected me-1"></i>Monitoring Produksi
            </a>
        </div>
    </div>
</div>

<?php if ($role === 'pengrajin'): ?>
    <!-- SPECIAL WORKER STATS BANNER -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card" style="border-left: 4px solid #f59e0b;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label">Tugas Aktif Saya</div>
                        <div class="stat-value text-warning"><?= $myActiveJobs ?></div>
                        <small class="text-muted">Pekerjaan anyaman dalam antrean</small>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="border-left: 4px solid #10b981;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label">Pekerjaan Selesai</div>
                        <div class="stat-value text-success"><?= $myCompletedJobs ?></div>
                        <small class="text-muted">Tuntas dikerjakan</small>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-check2-all"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="border-left: 4px solid #3b82f6;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label">Estimasi Upah Borongan</div>
                        <div class="stat-value text-primary" style="font-size: 1.45rem;"><?= formatRupiah($myUnpaidWages) ?></div>
                        <small class="text-muted">Akumulasi upah belum dicairkan</small>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-cash-stack"></i></div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- PRIMARY KPI CARDS -->
<div class="row g-3 mb-4">
    <!-- Total Pelanggan -->
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Pelanggan</div>
                    <div class="stat-value"><?= $totalCustomers ?></div>
                </div>
                <div class="stat-icon bg-info-subtle text-info">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="mt-2 text-muted" style="font-size: 0.75rem;">
                <i class="bi bi-check-circle text-success me-1"></i>Terdaftar di database
            </div>
        </div>
    </div>

    <!-- Total Produk -->
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Katalog Produk</div>
                    <div class="stat-value"><?= $totalProducts ?></div>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-handbag-fill"></i>
                </div>
            </div>
            <div class="mt-2 text-muted" style="font-size: 0.75rem;">
                <i class="bi bi-stars text-warning me-1"></i>Model varian tali jali
            </div>
        </div>
    </div>

    <!-- Total Pesanan -->
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Total Pesanan</div>
                    <div class="stat-value"><?= $totalOrders ?></div>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-cart-check-fill"></i>
                </div>
            </div>
            <div class="mt-2 text-muted" style="font-size: 0.75rem;">
                <i class="bi bi-receipt text-primary me-1"></i>Keseluruhan transaksi
            </div>
        </div>
    </div>

    <!-- Total Pendapatan Masuk -->
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Pembayaran Masuk</div>
                    <div class="stat-value text-success" style="font-size: 1.35rem;"><?= formatRupiah($totalRevenue) ?></div>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
            <div class="mt-2 text-muted" style="font-size: 0.75rem;">
                <i class="bi bi-shield-check text-success me-1"></i>Total uang masuk tercatat
            </div>
        </div>
    </div>
</div>

<!-- ORDER STATUS BREAKDOWN CARDS -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="background-color: #fff9e6; border-left: 4px solid #f59e0b !important;">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-warning-emphasis fw-bold text-uppercase" style="font-size: 0.8rem;">Antrean / Belum Mulai</div>
                    <h3 class="fw-bold mb-0 text-dark"><?= $ordersWaiting ?></h3>
                    <small class="text-muted">Butuh konfirmasi & antrean bahan</small>
                </div>
                <i class="bi bi-hourglass-top fs-1 text-warning"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="background-color: #e6f7ff; border-left: 4px solid #0284c7 !important;">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-primary fw-bold text-uppercase" style="font-size: 0.8rem;">Sedang Dikerjakan</div>
                    <h3 class="fw-bold mb-0 text-dark"><?= $ordersInProduction ?></h3>
                    <small class="text-muted">Sedang dianyam oleh pengrajin</small>
                </div>
                <i class="bi bi-gear-fill fs-1 text-info"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="background-color: #ecfdf5; border-left: 4px solid #10b981 !important;">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-success fw-bold text-uppercase" style="font-size: 0.8rem;">Selesai / Diserahkan</div>
                    <h3 class="fw-bold mb-0 text-dark"><?= $ordersCompleted ?></h3>
                    <small class="text-muted">Produksi tuntas & diserahkan</small>
                </div>
                <i class="bi bi-check-circle-fill fs-1 text-success"></i>
            </div>
        </div>
    </div>
</div>

<!-- CHARTS ROW -->
<div class="row g-4 mb-4">
    <!-- Monthly Sales Chart -->
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-bar-chart-line-fill text-success"></i>
                    <span class="fw-bold">Grafik Pesanan & Penjualan Bulanan</span>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Pilih Metrik Grafik">
                    <button type="button" id="btnTabSales" class="btn btn-success fw-semibold px-3">
                        Pendapatan (Rp)
                    </button>
                    <button type="button" id="btnTabOrders" class="btn btn-outline-secondary fw-semibold px-3">
                        Jumlah Pesanan
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 260px; width: 100%;">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Doughnut Chart -->
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-pie-chart-fill text-primary"></i>
                    <span class="fw-bold">Status Pesanan</span>
                </div>
                <span class="badge bg-light text-muted border"><?= $totalOrders ?> Total</span>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div style="width: 100%; max-height: 220px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- RECENT ORDERS & ACTIVITY FEED ROW -->
<div class="row g-4">
    <!-- Recent Orders Table -->
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-success"></i>
                    <span class="fw-bold">Pesanan Terbaru Masuk</span>
                </div>
                <?php if ($role !== 'pengrajin'): ?>
                    <a href="index.php?page=orders" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentOrders)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada pesanan masuk.</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentOrders as $ro): ?>
                                    <tr>
                                        <td>
                                            <a href="index.php?page=orders_detail&id=<?= $ro['id'] ?>" class="fw-bold text-decoration-none text-dark">
                                                <?= htmlspecialchars($ro['order_number']) ?>
                                            </a>
                                            <div class="text-muted" style="font-size: 0.72rem;"><?= formatDate($ro['order_date']) ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold"><?= htmlspecialchars($ro['customer_name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($ro['customer_phone']) ?></small>
                                        </td>
                                        <td class="fw-bold text-success">
                                            <?= formatRupiah($ro['total_amount']) ?>
                                            <div style="font-size: 0.7rem;"><?= getPaymentStatusBadge($ro['payment_status']) ?></div>
                                        </td>
                                        <td><?= getOrderStatusBadge($ro['order_status']) ?></td>
                                        <td class="text-end text-nowrap">
                                            <a href="index.php?page=orders_detail&id=<?= $ro['id'] ?>" class="btn btn-sm btn-light border" title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Production Activity Logs -->
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-activity text-info"></i>
                    <span class="fw-bold">Aktivitas Produksi Terbaru</span>
                </div>
                <a href="index.php?page=production" class="btn btn-outline-success btn-sm">Monitoring</a>
            </div>
            <div class="card-body p-3">
                <?php if (empty($recentLogs)): ?>
                    <p class="text-muted text-center my-4">Belum ada riwayat aktivitas produksi.</p>
                <?php else: ?>
                    <div class="timeline">
                        <?php foreach ($recentLogs as $log): ?>
                            <div class="d-flex gap-3 mb-3 pb-2 border-bottom">
                                <div class="mt-1">
                                    <span class="badge bg-success-subtle text-success p-2 rounded-circle">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark" style="font-size: 0.85rem;">
                                            <?= htmlspecialchars($log['order_number']) ?>
                                        </span>
                                        <small class="text-muted" style="font-size: 0.72rem;">
                                            <?= formatDate($log['created_at'], true) ?>
                                        </small>
                                    </div>
                                    <div class="text-dark" style="font-size: 0.82rem;">
                                        <strong><?= htmlspecialchars($log['product_name']) ?></strong>: 
                                        <?= htmlspecialchars($log['remarks'] ?: "Status diubah ke {$log['new_status']}") ?>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        Oleh: <span class="fw-semibold text-secondary"><?= htmlspecialchars($log['user_name'] ?? 'Sistem') ?></span>
                                        <?php if (!empty($log['worker_name'])): ?>
                                            &bull; Pengrajin: <span class="text-dark"><?= htmlspecialchars($log['worker_name']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Initialization -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Monthly Single Bar Chart (6 Bulan Terakhir dengan Tab Switcher)
    const monthlyLabels = <?= json_encode(array_column($monthlyData, 'month_label')) ?>;
    const monthlyOrders = <?= json_encode(array_map('intval', array_column($monthlyData, 'total_orders'))) ?>;
    const monthlySales = <?= json_encode(array_map('floatval', array_column($monthlyData, 'total_sales'))) ?>;

    function formatShortRupiah(val) {
        if (!val || val === 0) return 'Rp 0';
        if (val >= 1000000) {
            const jt = (val / 1000000).toFixed(1).replace(/\.0$/, '').replace('.', ',');
            return 'Rp ' + jt + ' Jt';
        }
        if (val >= 1000) {
            return 'Rp ' + Math.round(val / 1000).toLocaleString('id-ID') + ' Rb';
        }
        return 'Rp ' + Number(val).toLocaleString('id-ID');
    }

    function formatFullRupiah(val) {
        return 'Rp ' + Math.round(val || 0).toLocaleString('id-ID');
    }

    let activeMetric = 'sales'; // 'sales' | 'orders'

    const barValueLabelsPlugin = {
        id: 'barValueLabels',
        afterDatasetsDraw(chart) {
            const { ctx } = chart;
            const meta = chart.getDatasetMeta(0);
            if (!meta || !meta.data) return;

            ctx.save();
            ctx.font = '600 11px "Plus Jakarta Sans", sans-serif';
            ctx.fillStyle = '#1e293b';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'bottom';

            meta.data.forEach((bar, index) => {
                const rawVal = chart.data.datasets[0].data[index] ?? 0;
                const labelText = activeMetric === 'sales'
                    ? formatShortRupiah(rawVal)
                    : (rawVal === 0 ? '0' : rawVal + ' Pesanan');
                ctx.fillText(labelText, bar.x, bar.y - 6);
            });
            ctx.restore();
        }
    };

    const ctxMonthly = document.getElementById('monthlyChart');
    let monthlyChart = null;

    if (ctxMonthly) {
        monthlyChart = new Chart(ctxMonthly, {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: monthlySales,
                    backgroundColor: '#1b4d3e',
                    hoverBackgroundColor: '#2d6a4f',
                    borderRadius: 6,
                    maxBarThickness: 42
                }]
            },
            plugins: [barValueLabelsPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        titleFont: { size: 13, weight: 'bold' },
                        bodyFont: { size: 14, weight: 'bold' },
                        displayColors: false,
                        callbacks: {
                            label: function (context) {
                                const val = context.parsed.y || 0;
                                if (activeMetric === 'sales') {
                                    return 'Pendapatan: ' + formatFullRupiah(val);
                                }
                                return 'Jumlah: ' + val + ' Pesanan';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { weight: '600' } }
                    },
                    y: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        grace: '20%',
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: {
                            callback: function (value) {
                                if (activeMetric === 'sales') {
                                    return formatShortRupiah(value);
                                }
                                return Number.isInteger(value) ? value + ' Pesanan' : '';
                            }
                        }
                    }
                }
            }
        });

        const btnTabSales = document.getElementById('btnTabSales');
        const btnTabOrders = document.getElementById('btnTabOrders');

        function switchMonthlyMetric(metric) {
            if (!monthlyChart || activeMetric === metric) return;
            activeMetric = metric;

            if (metric === 'sales') {
                btnTabSales.classList.replace('btn-outline-secondary', 'btn-success');
                btnTabOrders.classList.replace('btn-success', 'btn-outline-secondary');
                monthlyChart.data.datasets[0].label = 'Pendapatan (Rp)';
                monthlyChart.data.datasets[0].data = monthlySales;
                monthlyChart.options.scales.y.ticks.stepSize = undefined;
                monthlyChart.options.scales.y.ticks.precision = undefined;
            } else {
                btnTabOrders.classList.replace('btn-outline-secondary', 'btn-success');
                btnTabSales.classList.replace('btn-success', 'btn-outline-secondary');
                monthlyChart.data.datasets[0].label = 'Jumlah Pesanan';
                monthlyChart.data.datasets[0].data = monthlyOrders;
                monthlyChart.options.scales.y.ticks.stepSize = 1;
                monthlyChart.options.scales.y.ticks.precision = 0;
            }
            monthlyChart.update();
        }

        if (btnTabSales && btnTabOrders) {
            btnTabSales.addEventListener('click', () => switchMonthlyMetric('sales'));
            btnTabOrders.addEventListener('click', () => switchMonthlyMetric('orders'));
        }
    }

    // 2. Status Doughnut Chart
    const statusData = <?= json_encode($statusDistribution) ?>;
    const statusLabelMap = {
        'Menunggu': 'Antrean / Belum Mulai',
        'Dikonfirmasi': 'Siap Dikerjakan',
        'Dalam Produksi': 'Sedang Dikerjakan',
        'Selesai': 'Selesai',
        'Diserahkan': 'Diserahkan',
        'Dibatalkan': 'Dibatalkan'
    };
    const statusLabels = statusData.map(item => statusLabelMap[item.order_status] || item.order_status);
    const statusCounts = statusData.map(item => parseInt(item.count));

    const colorMap = {
        'Antrean / Belum Mulai': '#94a3b8',
        'Siap Dikerjakan': '#0284c7',
        'Sedang Dikerjakan': '#f59e0b',
        'Selesai': '#10b981',
        'Diserahkan': '#1b4332',
        'Dibatalkan': '#ef4444'
    };

    const statusColors = statusLabels.map(label => colorMap[label] || '#64748b');

    const ctxStatus = document.getElementById('statusChart');
    if (ctxStatus) {
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: statusLabels.length ? statusLabels : ['Tidak Ada Data'],
                datasets: [{
                    data: statusCounts.length ? statusCounts : [1],
                    backgroundColor: statusColors.length ? statusColors : ['#cbd5e1'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, font: { size: 11 } }
                    }
                }
            }
        });
    }
});
</script>
