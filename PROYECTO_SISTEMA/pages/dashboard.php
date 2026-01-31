<?php 
session_start();

require "../includes/conexion.php";
include "../includes/autoh.php";

$tipo_usuario = $_SESSION['tipo_usuario'];
$servicio_asig = $_SESSION['servicios_asig'];
$ubicacion_asig = $_SESSION['ubicaciones_asig'];


$currentPage = "dashboard";

$query = "
    SELECT 
        e.id_equipo,
        e.nombre_equipo,
        e.marca,
        e.modelo,
        e.serie,
        e.activo,
        e.ref_mtto,
        e.periodicidad,
        s.nombre_servicio AS servicio,
        u.nombre_ubicacion AS ubicacion,
        p.proveedor,

        /* Mes de mantenimiento calculado */
        (((e.ref_mtto + (FLOOR((12 - e.ref_mtto) / e.periodicidad) * e.periodicidad) - 1) % 12) + 1) AS mes_mtto,

        /* Estado del mantenimiento (según el mes actual) */
        (
            SELECT CASE WHEN COUNT(*) > 0 THEN '✔' ELSE '✘' END
            FROM reportes r
            WHERE r.id_equipo = e.id_equipo
            AND MONTH(r.fecha) = MONTH(CURDATE())
        ) AS estado_mtto

    FROM bde_equipos e
    LEFT JOIN bde_servicios s ON e.id_servicio = s.id_servicio
    LEFT JOIN bde_ubicaciones u ON e.id_ubicacion = u.id_ubicacion
    LEFT JOIN bde_proveedores p ON e.id_proveedor = p.id_proveedor

    ORDER BY e.id_equipo DESC
";

$result = $conexion->query($query);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/Variables.css">
    <link rel="stylesheet" href="../CSS/components.css">
    <link rel="stylesheet" href="../CSS/layouts.css">
</head>
<body>
  <div class="app">

    <?php include "../components/sidebar.php"?>

    <div class="main-area">
      <?php include "../components/header.php" ?>

    <main class="content">
        <section class="box">
            <h2>Dashboard</h2>
                <p>Contenido</p>
        </section>
        <section class="box">
                <div class="table-header">
                    <h2>CRONOGRAMA DE EQUIPOS</h2>
                    <div class="Table-actions">
                        <input type="text" placeholder="Buscar...." id="table-filter" class="filter-search">
                        <select id="status-filter" class="filter-status">
                            <option value="">Estado</option>
                            <option>Abierto</option>
                            <option>En proceso</option>
                            <option>Cerrado</option>
                        </select>
                        <button class="btn-clear" id="clear-filters"> Limpiar</button>
                    </div>
                </div>
                <section class="table-wrapper">
                        <table class="data-table">
                        <thead>
                            <tr>
                                <th>Equipo</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                                <th>Serie</th>
                                <th>Activo</th>
                                <th>Servicio</th>
                                <th>Ubicación</th>
                                <th>Proveedor</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <?php while ($r = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $r['nombre_equipo'] ?></td>
                                    <td><?= $r['marca'] ?></td>
                                    <td><?= $r['modelo'] ?></td>
                                    <td><?= $r['serie'] ?></td>
                                    <td><?= $r['activo'] ?></td>
                                    <td><?= $r['servicio'] ?></td>
                                    <td><?= $r['ubicacion'] ?></td>
                                    <td><?= $r['proveedor'] ?></td>

                                    <td style="font-weight:bold; color: <?= ($r['estado_mtto'] == '✔' ? 'green' : 'red') ?>">
                                        <?= $r['estado_mtto'] ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table> 
                </section>
                <div class="table-pagination">
                        <div class="table-rpp">
                            <select id="rows-per-page" class="filter-pages">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="15">15</option>
                                <option value="20">20</option>
                                <option value="50">50</option>
                            </select>
                            <div><span id="row-counter"></span></div>
                        </div>
                        <div class="table-moving">
                            <button id="prev-page">«</button>
                            <span id="page-info"></span>
                            <button id="next-page">»</button>
                        </div>
                    </div>
        </section>
    </main>
  </div>
    <script src="../JS/sidebar.js"></script>
    <script src="../JS/tables.js"></script>
</body>