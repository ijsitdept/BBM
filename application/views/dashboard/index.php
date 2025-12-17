<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard BBM</title>

    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/icon.ico') ?>">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(140deg, #e4daf7, #26006a);
            min-height: 100vh;
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.25);
        }

        .navbar-custom .nav-link,
        .navbar-custom .navbar-brand {
            color: #fff !important;
            font-weight: 600;
        }

        .navbar-custom .nav-link:hover {
            text-decoration: underline;
        }

        .navbar-toggler {
            border: none;
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        .pie-wrapper {
            max-width: 650px;
            /* setengah dari default */
            margin: 0 auto;
            /* center */
        }


        .container-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            color: #111827;
        }

        .kpi-card {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #fff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
        }

        .kpi-card i {
            font-size: 28px;
            opacity: .9;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top px-4">
        <a class="navbar-brand fw-bold" href="<?= site_url('dashboard') ?>">
            <i class="fa-solid fa-gas-pump me-2"></i>IJS - MONITORING BBM
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarBBM">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarBBM">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link <?= ($menu == 'dashboard') ? 'text-warning' : '' ?>" href="<?= site_url('dashboard') ?>">
                        <i class="fa fa-chart-line me-1"></i>Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= ($menu == 'bbm_list') ? 'text-warning' : '' ?>" href="<?= site_url('bbm/list') ?>">
                        <i class="fa fa-list me-1"></i>Data BBM
                    </a>
                </li>

                <!-- Admin Menu: Navigasi ke halaman User, Vehicle, Area -->
                <?php if ($this->session->userdata('role') === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($menu == 'users') ? 'text-warning' : '' ?>" href="<?= site_url('user/list') ?>">
                            <i class="fa fa-users me-1"></i>User
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($menu == 'vehicles') ? 'text-warning' : '' ?>" href="<?= site_url('vehicle/list') ?>">
                            <i class="fa fa-truck me-1"></i>Vehicles
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($menu == 'areas') ? 'text-warning' : '' ?>" href="<?= site_url('area/list') ?>">
                            <i class="fa fa-map-location-dot me-1"></i>Area
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('auth/logout') ?>">
                        <i class="fa fa-right-from-bracket me-1"></i>Logout
                    </a>
                </li>

            </ul>
        </div>

    </nav>

    <div class="container-fluid px-4 py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Dashboard Pemakaian BBM</h4>
                <small class="text-secondary">Monitoring pemakaian BBM per kendaraan</small>
            </div>
        </div>

        <div class="container-card">
            <form method="get" class="row g-3 align-items-end">
                <?php if ($this->session->userdata('role') == 'admin'): ?>
                    <div class="col-md-4">
                        <label class="form-label">Area</label>
                        <select name="area_id" class="form-select">
                            <option value="">Semua Area</option>
                            <?php foreach ($areas as $a): ?>
                                <option value="<?= $a->area_id ?>" <?= ($area_id == $a->area_id) ? 'selected' : '' ?>>
                                    <?= $a->area_name ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start" value="<?= $start ?>" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end" value="<?= $end ?>" class="form-control">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">
                        <i class="fa fa-filter me-1"></i>Tampilkan
                    </button>
                </div>
            </form>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="kpi-card">
                    <i class="fa fa-truck mb-2"></i>
                    <h6>Total Kendaraan</h6>
                    <h3><?= count($chart_data) ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="kpi-card" style="background:linear-gradient(135deg,#065f46,#10b981)">
                    <i class="fa fa-droplet mb-2"></i>
                    <h6>Total Liter</h6>
                    <h3><?= array_sum(array_column($chart_data, 'total_liter')) ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="kpi-card" style="background:linear-gradient(135deg,#7c2d12,#ea580c)">
                    <i class="fa fa-rupiah-sign mb-2"></i>
                    <h6>Total Rupiah</h6>
                    <h3><?= number_format(array_sum(array_column($chart_data, 'total_rp'))) ?></h3>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="container-card">
                    <h6 class="fw-bold mb-3">Total BBM (Rupiah)</h6>
                    <canvas id="chartRp" height="140"></canvas>
                </div>
            </div>
            <div class="col-md-6">
                <div class="container-card">
                    <h6 class="fw-bold mb-3">Total BBM (Liter)</h6>
                    <canvas id="chartLiter" height="140"></canvas>
                </div>
            </div>
        </div>

        <div class="container-card mt-4">
            <h5>Komposisi Penggunaan BBM</h5>

            <div class="pie-wrapper">
                <canvas id="pieBBM"></canvas>
            </div>
        </div>


        <div class="container-card mt-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5>Detail Pemakaian BBM per Kendaraan</h5>

                <a href="<?= site_url('dashboard/export_bbm_excel?start=' . $start . '&end=' . $end . '&area_id=' . $area_id) ?>"
                    class="btn btn-sm btn-success">
                    ⬇ Export Excel
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Driver</th>
                            <th>Kendaraan</th>
                            <th>Plat</th>
                            <th>Jenis BBM</th>
                            <th>KM Awal</th>
                            <th>KM Akhir</th>
                            <th>KM Total</th>
                            <th>Liter</th>
                            <th>Nominal</th>
                            <th>Area</th>
                            <th>Nota BBM</th>
                            <th>Penginapan</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bbm_table_detail as $r): ?>
                            <tr>
                                <td><?= date('d-m-Y', strtotime($r->created_at)) ?></td>
                                <td><?= $r->driver_name ?></td>
                                <td><?= $r->vehicle_name ?></td>
                                <td><strong><?= $r->vehicle_code ?></strong></td>
                                <td><?= $r->bbm_type_name ?></td>

                                <td><?= number_format($r->km_awal) ?></td>
                                <td><?= number_format($r->km_akhir) ?></td>
                                <td><strong><?= number_format($r->km_total) ?></strong></td>

                                <td><?= number_format($r->bbm_liter, 2) ?></td>
                                <td>Rp <?= number_format($r->bbm_rp, 0, ',', '.') ?></td>

                                <td><?= $r->area_name ?></td>

                                <td class="text-center">
                                    <?= $r->has_nota_bbm ? '✔️' : '-' ?>
                                </td>

                                <td class="text-center">
                                    <?= $r->has_nota_penginapan ? '✔️' : '-' ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>

                </table>
            </div>
        </div>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const chartData = <?= json_encode($chart_data) ?>;
        const pieData = <?= json_encode($bbm_pie) ?>;

        // Chart BBM Rupiah
        new Chart(document.getElementById('chartRp'), {
            type: 'bar',
            data: {
                labels: chartData.map(d => d.vehicle_code),
                datasets: [{
                    label: 'Rp',
                    data: chartData.map(d => Number(d.total_rp) || 0),
                    backgroundColor: '#2563eb'
                }]
            },
            options: {
                responsive: true
            }
        });

        // Chart BBM Liter
        new Chart(document.getElementById('chartLiter'), {
            type: 'bar',
            data: {
                labels: chartData.map(d => d.vehicle_code),
                datasets: [{
                    label: 'Liter',
                    data: chartData.map(d => Number(d.total_liter) || 0),
                    backgroundColor: '#10b981'
                }]
            },
            options: {
                responsive: true
            }
        });

        // Pie Chart Komposisi BBM
        new Chart(document.getElementById('pieBBM'), {
            type: 'pie',
            data: {
                labels: pieData.map(d => d.bbm_name ?? 'Tidak Diketahui'),
                datasets: [{
                    data: pieData.map(d => Number(d.total_liter) || 0),
                    backgroundColor: ['#2563EB', '#16A34A', '#F59E0B', '#EF4444', '#8B5CF6']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const idx = context.dataIndex;
                                const data = pieData[idx];
                                const name = data.bbm_name ?? 'Tidak Diketahui';
                                const liter = Number(data.total_liter) || 0;
                                const rp = Number(data.total_rp) || 0;
                                return `${name}: ${liter.toLocaleString('id-ID')} L - Rp ${rp.toLocaleString('id-ID')}`;
                            }
                        }
                    },
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
    </script>

</body>

</html>