<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($bbm) && $bbm ? 'Edit' : 'Tambah' ?> Data BBM - IJS</title>

<link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/icon.ico') ?>">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{
    font-family:'Inter',sans-serif;
    background:linear-gradient(135deg,#6b73ff,#000dff);
    min-height:100vh;
}
.form-container{
    max-width:900px;
    margin:60px auto;
    background:#fff;
    border-radius:25px;
    box-shadow:0 15px 40px rgba(0,0,0,.25);
    padding:40px;
    display:flex;
    gap:40px;
}
.form-left{flex:1;}
.form-right{
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
}
.form-control,.form-select{
    border-radius:12px;
    padding:12px 14px;
    margin-bottom:14px;
}
.btn-submit{
    background:linear-gradient(90deg,#6b73ff,#000dff);
    color:#fff;
    font-weight:600;
    border-radius:12px;
    padding:12px;
    width:100%;
}
.btn-submit:hover{opacity:.9}
#preview_nota_bbm img,
#preview_nota_penginapan img{
    max-width:180px;
    border-radius:10px;
    margin-top:8px;
}
@media(max-width:992px){
    .form-container{flex-direction:column;}
}

/* ===== NAVBAR ===== */
.navbar-custom{
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);
    border-bottom:1px solid rgba(255,255,255,0.25);
}
.navbar-custom .nav-link,
.navbar-custom .navbar-brand{
    color:#fff !important;
    font-weight:600;
}
.navbar-custom .nav-link:hover{
    text-decoration:underline;
}
.navbar-toggler{
    border:none;
}
.navbar-toggler-icon{
    filter:invert(1);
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
    
<div class="form-container">

<!-- ================= LEFT FORM ================= -->
<div class="form-left">
<h4 class="mb-3 fw-bold">Detail BBM</h4>

<form action="<?= site_url('bbm/save') ?>" method="post" enctype="multipart/form-data">
<?php if(isset($bbm) && $bbm): ?>
    <input type="hidden" name="bbm_id" value="<?= $bbm->bbm_id ?>">
<?php endif; ?>

<!-- ===== AREA ===== -->
<?php if ($this->session->userdata('role') === 'admin'): ?>
<select name="area_id" id="area_id" class="form-select" required>
    <option value="">-- Pilih Area --</option>
    <?php foreach ($areas as $a): ?>
    <option value="<?= $a->area_id ?>" <?= (isset($bbm) && $bbm->area_id==$a->area_id)?'selected':(($selected_area==$a->area_id)?'selected':'') ?>>
        <?= $a->area_name ?>
    </option>
    <?php endforeach; ?>
</select>
<?php else: ?>
<input type="text" class="form-control" value="<?= $selected_area_name ?>" readonly>
<input type="hidden" name="area_id" id="area_id" value="<?= $selected_area ?>">
<?php endif; ?>

<!-- ===== DRIVER ===== -->
<select name="driver_id" id="driver_id" class="form-select" required>
    <option value="">Pilih Driver</option>
</select>

<!-- ===== VEHICLE ===== -->
<select name="vehicle_id" id="vehicle_id" class="form-select" required>
    <option value="">Pilih Kendaraan</option>
</select>
<input type="hidden" name="vehicle_code" id="vehicle_code">

<!-- ===== JENIS BBM ===== -->
<select name="bbm_type_id" class="form-select bbm-select" required>
    <option value="">-- Pilih Jenis BBM --</option>
    <?php foreach ($bbm_types as $b):
        $name = strtolower($b->bbm_name);
        $color = '#6B7280';
        $icon  = '⛽';
        if(strpos($name,'pertamax')!==false){ $color='#2563EB'; $icon='⚡'; }
        elseif(strpos($name,'pertalite')!==false){ $color='#16A34A'; $icon='🔥'; }
        elseif(strpos($name,'solar')!==false){ $color='#111827'; $icon='🚛'; }
        elseif(strpos($name,'dex')!==false){ $color='#065F46'; $icon='🏎️'; }
    ?>
    <option value="<?= $b->bbm_type_id ?>" style="color:<?= $color ?>;font-weight:600"
        <?= isset($bbm) && $bbm->bbm_type_id==$b->bbm_type_id?'selected':'' ?>>
        <?= $icon ?> <?= $b->brand ?> - <?= $b->bbm_name ?> (<?= $b->ron_cn ?>)
    </option>
    <?php endforeach; ?>
</select>

<!-- ===== RUTE ===== -->
<select name="rute" class="form-select" required>
    <option value="Dalam Kota" <?= isset($bbm) && $bbm->rute=='Dalam Kota'?'selected':'' ?>>Dalam Kota</option>
    <option value="Luar Kota" <?= isset($bbm) && $bbm->rute=='Luar Kota'?'selected':'' ?>>Luar Kota</option>
</select>

<!-- ===== BBM ===== -->
<input type="number" name="bbm_rp" class="form-control" placeholder="BBM (Rp)" value="<?= $bbm->bbm_rp ?? '' ?>" required>
<input type="number" step="0.1" name="bbm_liter" class="form-control" placeholder="BBM (Liter)" value="<?= $bbm->bbm_liter ?? '' ?>" required>

<!-- ===== KM ===== -->
<input type="number" id="km_awal" name="km_awal" class="form-control" placeholder="KM Awal" value="<?= $bbm->km_awal ?? '' ?>" required>
<input type="number" id="km_akhir" name="km_akhir" class="form-control" placeholder="KM Akhir" value="<?= $bbm->km_akhir ?? '' ?>" required>
<input type="number" id="km_total" class="form-control" placeholder="KM Total" readonly value="<?= isset($bbm)?($bbm->km_akhir-$bbm->km_awal):'' ?>">

<!-- ===== FILE ===== -->
<input type="file" name="nota_bbm" id="nota_bbm" class="form-control" accept="image/*,.pdf">

<div id="preview_nota_bbm" class="mt-2">
<?php if (!empty($bbm) && !empty($bbm->has_nota_bbm)): ?>
    <small class="text-muted">Nota BBM sebelumnya:</small><br>
    <img
        src="<?= site_url('bbm/file/nota_bbm/'.$bbm->bbm_id) ?>"
        class="img-thumbnail"
        style="max-height:180px"
    >
<?php endif; ?>
</div>


<input type="file" name="nota_penginapan" id="nota_penginapan" class="form-control" accept="image/*,.pdf">

<div id="preview_nota_penginapan" class="mt-2">
<?php if (!empty($bbm) && !empty($bbm->has_nota_penginapan)): ?>
    <small class="text-muted">Nota Penginapan sebelumnya:</small><br>
    <img
        src="<?= site_url('bbm/file/nota_penginapan/'.$bbm->bbm_id) ?>"
        class="img-thumbnail"
        style="max-height:180px"
    >
<?php endif; ?>
</div>


<button class="btn btn-submit mt-3"><?= isset($bbm) && $bbm ? 'UPDATE' : 'SIMPAN' ?></button>
</form>
</div>

<!-- ================= RIGHT PANEL ================= -->
<div class="form-right">
<img src="<?= base_url('assets/img/ilustrasi.jpg') ?>" class="img-fluid" style="max-width:260px">
<p class="text-muted mt-3">
Form Monitoring Penggunaan BBM Kendaraan Anda.
</p>
</div>

</div>

<script>
const selectedDriver  = <?= isset($bbm) ? (int)$bbm->driver_id : 'null' ?>;
const selectedVehicle = <?= isset($bbm) ? (int)$bbm->vehicle_id : 'null' ?>;
</script>
<script>
$(function(){

function loadDriverVehicle(area_id){
    if(!area_id) return;

    $.getJSON(
        "<?= site_url('bbm/get_drivers_vehicles') ?>",
        { area_id: area_id }
    ).done(function(res){

        // ===== DRIVER =====
        let d = '<option value="">Pilih Driver</option>';
        if(res.drivers && res.drivers.length){
            res.drivers.forEach(x=>{
                let sel = (x.driver_id == selectedDriver) ? 'selected' : '';
                d += `<option value="${x.driver_id}" ${sel}>${x.driver_name}</option>`;
            });
        }
        $('#driver_id').html(d);

        // ===== VEHICLE =====
        let v = '<option value="">Pilih Kendaraan</option>';
        if(res.vehicles && res.vehicles.length){
            res.vehicles.forEach(x=>{
                let sel = (x.vehicle_id == selectedVehicle) ? 'selected' : '';
                v += `<option value="${x.vehicle_id}" data-code="${x.vehicle_code}" ${sel}>
                        [${x.vehicle_code}] ${x.vehicle_name}
                      </option>`;
            });
        }
        $('#vehicle_id').html(v);

        $('#vehicle_code').val($('#vehicle_id').find(':selected').data('code'));
    });
}



// load pertama
loadDriverVehicle($('#area_id').val());

// admin ganti area
$('#area_id').on('change',function(){
    loadDriverVehicle(this.value);
});

// set vehicle code
$('#vehicle_id').on('change',function(){
    $('#vehicle_code').val($(this).find(':selected').data('code'));
});

// hitung km
$('#km_awal,#km_akhir').on('input',function(){
    let a=parseInt($('#km_awal').val())||0;
    let b=parseInt($('#km_akhir').val())||0;
    $('#km_total').val(b>=a?b-a:0);
});

// preview nota
function preview(input,target){
    target.innerHTML='';
    if(!input.files[0]) return;
    let f=input.files[0];
    if(f.type.startsWith('image/')){
        let r=new FileReader();
        r.onload=e=>target.innerHTML=`<img src="${e.target.result}">`;
        r.readAsDataURL(f);
    }else{
        target.innerHTML=`<div class="text-muted">${f.name}</div>`;
    }
}
$('#nota_bbm').on('change',()=>preview(nota_bbm,preview_nota_bbm));
$('#nota_penginapan').on('change',()=>preview(nota_penginapan,preview_nota_penginapan));

});
</script>


</body>
</html>
