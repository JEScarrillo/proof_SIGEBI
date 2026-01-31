<?php
require_once "../includes/conexion.php";
require_once "../includes/autoh.php";

$tipo_usuario = $_SESSION['tipo_usuario'];
$servicio_asig = $_SESSION['servicios_asig'];
$ubicacion_asig = $_SESSION['ubicaciones_asig'];

include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";

// -------------------------------
// 1. OBTENER MES SELECCIONADO
// -------------------------------
$mes_actual = date("n");
$mes_filtro = isset($_GET['mes']) ? intval($_GET['mes']) : $mes_actual;
$anio_actual = date("Y");

// -------------------------------
// 2. CONSULTA SQL OPTIMIZADA
// -------------------------------
//
// Calculamos los meses en que toca mantenimiento:
// ref_mtto, ref_mtto + periodicidad, ref_mtto + 2*periodicidad, etc.
//
// La fórmula SQL:
//
// ( (mes_filtro - ref_mtto) % periodicidad ) = 0
//
// Si es 0 → ese mes es mantenimiento.
// También validamos que mes_filtro >= ref_mtto
//
$sql = "
SELECT 
    e.id_equipo,
    e.nombre_equipo,
    e.marca,
    e.modelo,
    e.serie,
    e.activo,
    e.ref_mtto,
    e.periodicidad,
    
    -- Buscar si tiene reporte en este mes
    CASE 
        WHEN r.id_reporte IS NOT NULL THEN '✔ Realizado'
        ELSE '✘ No realizado'
    END AS estado_mtto

FROM bde_equipos e

LEFT JOIN reportes r 
ON r.id_equipo = e.id_equipo
AND MONTH(r.fecha) = $mes_filtro
AND YEAR(r.fecha) = $anio_actual

WHERE 
    -- Determina si el mes filtrado es uno de mantenimiento
    (
        $mes_filtro >= e.ref_mtto 
        AND (($mes_filtro - e.ref_mtto) % e.periodicidad) = 0
    )
ORDER BY e.nombre_equipo ASC
";

$result = $conexion->query($sql);
?>

<!-- ========================================= -->
<!--  FRONTEND DEL DASHBOARD  -->
<!-- ========================================= -->

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Mantenimientos Programados</h1>

        <!-- FILTRO DE MES -->
        <form method="GET" class="mb-3">
            <label>Selecciona un mes:</label>
            <select name="mes" class="form-select" style="max-width:300px" onchange="this.form.submit()">
                <?php 
                $meses = [
                    1=>"Enero",2=>"Febrero",3=>"Marzo",4=>"Abril",5=>"Mayo",6=>"Junio",
                    7=>"Julio",8=>"Agosto",9=>"Septiembre",10=>"Octubre",11=>"Noviembre",12=>"Diciembre"
                ];

                foreach ($meses as $num=>$nombre):
                ?>
                    <option value="<?= $num ?>" <?= ($num==$mes_filtro?'selected':'') ?>>
                        <?= $nombre ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-tools me-1"></i>
                Equipos con mantenimiento en <?= $meses[$mes_filtro] ?>
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Equipo</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>Serie</th>
                            <th>Activo</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id_equipo'] ?></td>
                                    <td><?= $row['nombre_equipo'] ?></td>
                                    <td><?= $row['marca'] ?></td>
                                    <td><?= $row['modelo'] ?></td>
                                    <td><?= $row['serie'] ?></td>
                                    <td><?= $row['activo'] ?></td>

                                    <td style="font-weight:bold; color:<?= $row['estado_mtto']=='✔ Realizado' ? 'green':'red' ?>">
                                        <?= $row['estado_mtto'] ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="9">No hay equipos programados para este mes.</td></tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>
<?php include "../includes/footer.php"; ?>
</div>


