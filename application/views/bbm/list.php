<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data BBM</title>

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

<!-- ===== MAIN ===== -->
<div class="container-fluid px-4 py-4">

<div class="mb-4">
    <h4 class="fw-bold mb-0 text-white">Data Pemakaian BBM</h4>
    <small class="text-light">Daftar detail transaksi BBM kendaraan</small>
</div>

<!-- ===== FILTER ===== -->
<div class="container-card mb-4">
<form method="get" class="row g-3 align-items-end">

    <!-- AREA -->
    <div class="col-md-4">
        <label class="form-label fw-semibold">Area</label>
        <select name="area_id" class="form-select">
            <option value="">Semua Area</option>
            <?php if($areas): foreach($areas as $a): ?>
            <option value="<?= $a->area_id ?>"
                <?= ($this->input->get('area_id')==$a->area_id)?'selected':'' ?>>
                <?= $a->area_name ?>
            </option>
            <?php endforeach; endif ?>
        </select>
    </div>

    <!-- DATE FROM -->
    <div class="col-md-3">
        <label class="form-label fw-semibold">Dari Tanggal</label>
        <input type="date" name="start" class="form-control"
               value="<?= $start ?>">
    </div>

    <!-- DATE TO -->
    <div class="col-md-3">
        <label class="form-label fw-semibold">Sampai</label>
        <input type="date" name="end" class="form-control"
               value="<?= $end ?>">
    </div>

    <!-- BUTTON -->
    <div class="col-md-2 d-grid">
        <button class="btn btn-primary fw-semibold">
            <i class="fa fa-filter me-1"></i>Filter
        </button>
    </div>
    
        
    
    
    <a href="<?= site_url('bbm/tambah') ?>" class="btn btn-warning fw-semibold btn-action">
        <i class="fa fa-plus me-1"></i>Tambah Data
    </a>
    <a href="<?= site_url('bbm/export_pdf?start='.$start.'&end='.$end.'&area_id='.$area_id) ?>"
   class="btn btn-danger fw-semibold">
   <i class="fa fa-file-pdf me-1"></i> Export PDF
</a>


</form>
</div>

<div class="container-card">
<div class="table-responsive">
<table id="bbmTable" class="table table-hover align-middle w-100">
<thead>
<tr>
    <th>Tanggal</th>
    <th>Driver</th>
    <th>Kendaraan</th>
    <th>Plat</th>
    <th>Jenis BBM</th>
    <th>Rute</th>
    <th>KM Awal</th>
    <th>KM Akhir</th>
    <th>KM Total</th>
    <th>Liter</th>
    <th>Nominal</th>
    <th>User</th>
    <th>Area</th>
    <th>Nota BBM</th>
    <th>Penginapan</th>
    <th class="text-center">Aksi</th>
</tr>
</thead>

<tbody>
<?php foreach($bbm as $r): ?>
<?php
$name = strtolower($r->bbm_type_name);
$cls='bbm-dex'; $icon='⛽';
if(strpos($name,'pertamax')!==false){$cls='bbm-pertamax';$icon='⚡';}
elseif(strpos($name,'pertalite')!==false){$cls='bbm-pertalite';$icon='🔥';}
elseif(strpos($name,'solar')!==false){$cls='bbm-solar';$icon='🚛';}
?>
<tr>
    <td><?= date('d M Y',strtotime($r->created_at)) ?></td>
    <td><?= $r->driver_name ?: '-' ?></td>
    <td><?= $r->vehicle_name ?: '-' ?></td>
    <td class="td-plate"><?= $r->vehicle_code ?></td>
    <td><span class="bbm-badge <?= $cls ?>"><?= $icon ?> <?= $r->bbm_type_name ?></span></td>
    <td><?= $r->rute ?></td>
    <td class="td-num"><?= number_format($r->km_awal) ?></td>
    <td class="td-num"><?= number_format($r->km_akhir) ?></td>
    <td class="td-num"><?= number_format($r->km_total) ?></td>
    <td class="td-num"><?= number_format($r->bbm_liter,2) ?></td>
    <td class="td-num fw-semibold">Rp <?= number_format($r->bbm_rp,0,',','.') ?></td>
    <td><?= $r->user_name ?: '-' ?></td>
    <td><?= $r->area_name ?: '-' ?></td>

    <!-- PREVIEW NOTA MODAL -->
    <td class="text-center">
    <?php if(isset($r->nota_bbm) && $r->nota_bbm): ?>
        <button class="btn btn-outline-primary btn-sm"
            onclick="previewNota('<?= site_url('bbm/file/nota_bbm/'.$r->bbm_id) ?>')">
            <i class="fa fa-receipt"></i>
        </button>
    <?php else: ?>
        -
    <?php endif; ?>
    </td>
    <td class="text-center">
    <?php if(isset($r->nota_penginapan) && $r->nota_penginapan): ?>
        <button class="btn btn-outline-secondary btn-sm"
            onclick="previewNota('<?= site_url('bbm/file/nota_penginapan/'.$r->bbm_id) ?>')">
            <i class="fa fa-hotel"></i>
        </button>
    <?php else: ?>
        -
    <?php endif; ?>
    </td>

    <td class="text-center">
    <div class="btn-group btn-group-sm">
        <a href="<?= site_url('bbm/edit/'.$r->bbm_id) ?>" class="btn btn-outline-warning btn-action" title="Edit">
            <i class="fa fa-pen"></i>
        </a>
        <a href="<?= site_url('bbm/delete/'.$r->bbm_id) ?>" class="btn btn-outline-danger btn-action"
           onclick="return confirm('Yakin ingin menghapus data BBM ini?')" title="Hapus">
            <i class="fa fa-trash"></i>
        </a>
    </div>
    </td>
</tr>
<?php endforeach ?>
</tbody>
</table>

</div>
</div>
</div>

<!-- ===== MODAL NOTA ===== -->
<div class="modal fade" id="notaModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Nota</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <iframe id="notaFrame" src="" frameborder="0" width="100%" height="600px"></iframe>
      </div>
    </div>
  </div>
</div>

<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script>
// PREVIEW NOTA
function previewNota(url){
    fetch(url, {method:'HEAD'})
    .then(res => {
        let ct = res.headers.get('Content-Type');
        let body = $('#notaModal .modal-body');
        body.empty();
        if(ct && ct.startsWith('image/')){
            body.html(`<img src="${url}" class="img-fluid">`);
        } else {
            body.html(`<iframe src="${url}" frameborder="0" width="100%" height="600px"></iframe>`);
        }
        var notaModal = new bootstrap.Modal(document.getElementById('notaModal'));
        notaModal.show();
    });
}



// DATATABLE
$('#bbmTable').DataTable({
    dom:'Bfrtip',
    buttons:[{
        extend:'excelHtml5',
        text:'<i class="fa fa-file-excel me-2"></i>Export Excel',
        className:'btn btn-success fw-semibold',
        titleAttr:'Export ke Excel'
    }],
    order:[[0,'desc']],
    pageLength:10
});
</script>

</body>
</html>
