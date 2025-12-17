<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<canvas id="bbmChart"></canvas>

<script>
var ctx = document.getElementById('bbmChart').getContext('2d');

var chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [<?php foreach($bbm as $b){ echo "'".$b->created_at."',"; } ?>],
        datasets: [{
            label: 'Pemakaian BBM (Liter)',
            data: [<?php foreach($bbm as $b){ echo $b->bbm_liter.","; } ?>]
        }]
    }
});
</script>
