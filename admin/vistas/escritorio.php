<?php
//Activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION["login"])) {
    header("location: login.html");
} else {
    require 'header.php';
    require_once "../modelos/Asistencia.php";
    $asistencia = new Asistencia();

    // Obtener datos de asistencia
    $diaria = $asistencia->conteoAsistencia('daily');
    $semanal = $asistencia->conteoAsistencia('weekly');
    $mensual = $asistencia->conteoAsistencia('monthly');
echo $diaria;
echo $mensual;
    // Datos para gráficos
    $graficoDiario = $asistencia->graficoAsistencia('daily');
    $graficoSemanal = $asistencia->graficoAsistencia('weekly');
    $graficoMensual = $asistencia->graficoAsistencia('monthly');
?>

<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Asistencia Diaria</h3>
                    </div>
                    <div class="box-body">
                        <h4>Total: <?php echo $diaria; ?></h4>
                        <canvas id="graficoDiario"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Asistencia Semanal</h3>
                    </div>
                    <div class="box-body">
                        <h4>Total: <?php echo $semanal; ?></h4>
                        <canvas id="graficoSemanal"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="box box-danger">
                    <div class="box-header with-border">
                        <h3 class="box-title">Asistencia Mensual</h3>
                    </div>
                    <div class="box-body">
                        <h4>Total: <?php echo $mensual; ?></h4>
                        <canvas id="graficoMensual"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function renderChart(canvasId, data) {
        var ctx = document.getElementById(canvasId).getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.values,
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4CAF50', '#9C27B0']
                }]
            }
        });
    }
    
    renderChart('graficoDiario', <?php echo json_encode($graficoDiario); ?>);
    renderChart('graficoSemanal', <?php echo json_encode($graficoSemanal); ?>);
    renderChart('graficoMensual', <?php echo json_encode($graficoMensual); ?>);
</script>

<?php
}
require 'footer.php';
ob_end_flush();
?>
