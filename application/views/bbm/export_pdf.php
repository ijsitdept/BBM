<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 11px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #000;
    padding: 6px;
}
th {
    background: #f0f0f0;
}
img {
    max-width: 700px;
    height: auto;
    border: 1px solid #333;
}
.section {
    page-break-before: always;
    margin-top: 20px;
}
</style>
</head>

<body>

<h2 style="text-align:center">DATA PEMAKAIAN BBM</h2>
<p>
Periode :
<strong><?= date('d M Y', strtotime($start)) ?></strong>
s/d
<strong><?= date('d M Y', strtotime($end)) ?></strong>
</p>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Driver</th>
    <th>Kendaraan</th>
    <th>Plat</th>
    <th>BBM</th>
    <th>Liter</th>
    <th>Nominal</th>
</tr>
</thead>
<tbody>
<?php $no=1; foreach($bbm as $r): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= date('d-m-Y', strtotime($r->created_at)) ?></td>
    <td><?= $r->driver_name ?></td>
    <td><?= $r->vehicle_name ?></td>
    <td><?= $r->vehicle_code ?></td>
    <td><?= $r->bbm_type_name ?></td>
    <td align="right"><?= number_format($r->bbm_liter,2) ?></td>
    <td align="right">Rp <?= number_format($r->bbm_rp,0,',','.') ?></td>
</tr>
<?php endforeach ?>
</tbody>
</table>

<?php foreach($bbm as $r): ?>

<?php if(!empty($r->nota_bbm)): ?>
<div class="section">
<h4>Nota BBM</h4>
<p>
Kendaraan: <strong><?= $r->vehicle_code ?></strong><br>
Tanggal: <?= date('d-m-Y', strtotime($r->created_at)) ?>
</p>
<img src="data:image/jpeg;base64,<?= base64_encode($r->nota_bbm) ?>">
</div>
<?php endif; ?>

<?php if(!empty($r->nota_penginapan)): ?>
<div class="section">
<h4>Nota Penginapan</h4>
<p>
Kendaraan: <strong><?= $r->vehicle_code ?></strong>
</p>
<img src="data:image/jpeg;base64,<?= base64_encode($r->nota_penginapan) ?>">
</div>
<?php endif; ?>

<?php endforeach; ?>

</body>
</html>
