<!DOCTYPE html>
<html>
<head>
<title>Form BBM</title>
<link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/icon.ico') ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
  body { background:#f8f9fa; }
  .card { border-radius:12px; }
</style>
</head>

<body class="p-3">

<div class="container">

    <div class="card shadow-sm p-4">

        <h4 class="mb-3">Detail BBM</h4>

        <form action="<?= site_url('bbm/save'); ?>" method="post" enctype="multipart/form-data">

            <label>Nama Driver</label>
            <select name="driver_id" class="form-control mb-3" required>
                <option value="">Pilih Driver</option>
                <?php foreach($drivers as $d): ?>
                    <option value="<?= $d->driver_id ?>"><?= $d->driver_name ?></option>
                <?php endforeach; ?>
            </select>

            <label>BBM (Rupiah)</label>
            <input type="number" name="bbm_rp" class="form-control mb-3" required>

            <label>BBM (Liter)</label>
            <input type="number" step="0.1" name="bbm_liter" class="form-control mb-3" required>

            <label>Rute</label>
            <select name="rute" id="rute" class="form-control mb-3" required>
                <option value="Dalam Kota">Dalam Kota</option>
                <option value="Luar Kota">Luar Kota</option>
            </select>

            <label>Kendaraan</label>
            <select name="vehicle_id" class="form-control mb-3" required>
                <option value="">Pilih Kendaraan</option>
                <?php foreach($vehicles as $v): ?>
                    <option value="<?= $v->vehicle_id ?>"><?= $v->vehicle_name ?></option>
                <?php endforeach; ?>
            </select>

            <label>KM Awal</label>
            <input type="number" id="km_awal" name="km_awal" class="form-control mb-3" required>

            <label>KM Akhir</label>
            <input type="number" id="km_akhir" name="km_akhir" class="form-control mb-3" required>

            <label>KM Total</label>
            <input type="number" id="km_total" name="km_total" class="form-control mb-3" readonly>

            <label>Nota BBM</label>
            <input type="file" name="nota_bbm" class="form-control mb-3" required>

            <div id="nota_penginapan_div" style="display:none;">
                <label>Nota Penginapan (Luar Kota)</label>
                <input type="file" name="nota_penginapan" class="form-control mb-3">
            </div>

            <button class="btn btn-primary w-100 mt-3">SIMPAN</button>

        </form>

    </div>

</div>

<script>
$(document).ready(function(){

    // Kalkulasi KM Total
    function hitungKM(){
        let kmAwal = parseInt($('#km_awal').val()) || 0;
        let kmAkhir = parseInt($('#km_akhir').val()) || 0;
        if(kmAkhir >= kmAwal){
            $('#km_total').val(kmAkhir - kmAwal);
        } else {
            $('#km_total').val(0);
        }
    }

    $('#km_awal, #km_akhir').on('input', hitungKM);

    // Kondisikan Nota Penginapan
    $('#rute').on('change', function(){
        if($(this).val() === 'Luar Kota'){
            $('#nota_penginapan_div').slideDown();
        } else {
            $('#nota_penginapan_div').slideUp();
            $('#nota_penginapan_div input').val('');
        }
    });

    // Trigger initial check
    $('#rute').trigger('change');
});
</script>

</body>
</html>
