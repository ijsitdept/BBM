<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicles - Monitoring BBM</title>

    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/icon.ico') ?>">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #6b73ff, #000dff);
            min-height: 100vh;
        }

        /* ===== NAVBAR ===== */
        .navbar-custom {
            background: rgba(255, 255, 255, .12);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, .25);
        }

        .navbar-custom .nav-link,
        .navbar-custom .navbar-brand {
            color: #fff !important;
            font-weight: 600;
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        /* ===== CARD ===== */
        .container-card {
            background: rgba(255, 255, 255, .95);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .2);
            color: #111827;
        }

        /* ===== TABLE ENTERPRISE ===== */
        .table thead th {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #475569;
            white-space: nowrap;
        }

        .table tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        .table-hover tbody tr:hover {
            background: #eef2ff;
            transition: .15s;
        }

        .td-plate {
            font-weight: 700;
            color: #1e293b;
        }

        .td-num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        /* ===== BADGE BBM ===== */
        .bbm-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .bbm-pertamax {
            background: #e0e7ff;
            color: #1e40af;
        }

        .bbm-pertalite {
            background: #dcfce7;
            color: #166534;
        }

        .bbm-solar {
            background: #f1f5f9;
            color: #0f172a;
        }

        .bbm-dex {
            background: #d1fae5;
            color: #065f46;
        }

        /* ===== EXPORT BUTTON ===== */
        .dt-buttons .btn-success {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            border: none;
            font-weight: 600;
            padding: 8px 18px;
            box-shadow: 0 6px 18px rgba(34, 197, 94, .35);
            transition: .3s;
        }

        .dt-buttons .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 26px rgba(34, 197, 94, .45);
        }

        /* ===== ACTION BUTTONS ===== */
        .btn-action {
            transition: .3s;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, .15);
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
            <h4 class="fw-bold mb-0 text-white">Edit Vehicle</h4>
            <a href="<?= site_url('vehicle/list') ?>" class="btn btn-secondary"><i class="fa fa-arrow-left me-1"></i>Kembali</a>
        </div>

        <div class="container-card">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Vehicle Code</label>
                    <input type="text" name="vehicle_code" class="form-control" value="<?= $vehicle->vehicle_code ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vehicle Name</label>
                    <input type="text" name="vehicle_name" class="form-control" value="<?= $vehicle->vehicle_name ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Area</label>
                    <select name="area_id" class="form-select" required>
                        <option value="">Pilih Area</option>
                        <?php foreach ($areas as $a): ?>
                            <option value="<?= $a->area_id ?>" <?= $vehicle->area_id == $a->area_id ? 'selected' : '' ?>><?= $a->area_name ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <hr>
                <h6 class="fw-bold">Foto Kendaraan</h6>

                <div class="row text-center">
                    <?php
                    $photos = [
                        'front' => 'Tampak Depan',
                        'back'  => 'Tampak Belakang',
                        'left'  => 'Tampak Kiri',
                        'right' => 'Tampak Kanan'
                    ];
                    foreach ($photos as $key => $label):
                    ?>
                        <div class="col-md-3 mb-3">
                            <label class="form-label"><?= $label ?></label><br>

                            <img src="<?= site_url("vehicle/image/$key/" . $vehicle->vehicle_id) ?>"
                                class="img-fluid rounded border mb-2"
                                style="height:120px;object-fit:cover"
                                onerror="this.src='<?= base_url('assets/img/no-image.png') ?>'">

                            <input type="file" name="photo_<?= $key ?>" class="form-control mt-2" accept="image/*">
                        </div>
                    <?php endforeach ?>
                </div>


                <button class="btn btn-primary"><i class="fa fa-save me-1"></i>Update</button>
            </form>
        </div>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>