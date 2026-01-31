<?php 
session_start();
$currentPage = "Report_History";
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
                                <th>ID</th>
                                <th>TITULO</th>
                                <th>ESTADO</th>
                                <th>PRIORIDAD</th>
                                <th>ASIGNADO</th>
                                <th>FECHA</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <tr>
                                <td>#1023</td>
                                <td>Error de login</td>
                                <td><span class="badge open">Abierto</span></td>
                                <td>Alta</td>
                                <td>Jorge</td>
                                <td>12/01/2026</td>
                            </tr>
                            <tr>
                                <td>#1024</td>
                                <td>Error de login</td>
                                <td><span class="badge process">En Proceso</span></td>
                                <td>Alta</td>
                                <td>Jorge</td>
                                <td>12/01/2026</td>
                            </tr>
                            <tr>
                                <td>#1025</td>
                                <td>Error de login</td>
                                <td><span class="badge closed">cerrado</span></td>
                                <td>Alta</td>
                                <td>Jorge</td>
                                <td>12/01/2026</td>
                            </tr>
                            <tr>
                                <td>#1026</td>
                                <td>Error de login</td>
                                <td><span class="badge closed">cerrado</span></td>
                                <td>Alta</td>
                                <td>Jorge</td>
                                <td>12/01/2026</td>
                            </tr>
                            <tr>
                                <td>#1027</td>
                                <td>Error de login</td>
                                <td><span class="badge closed">cerrado</span></td>
                                <td>Alta</td>
                                <td>Jorge</td>
                                <td>12/01/2026</td>
                            </tr>
                            <tr>
                                <td>#1028</td>
                                <td>Error de login</td>
                                <td><span class="badge closed">cerrado</span></td>
                                <td>Alta</td>
                                <td>Jorge</td>
                                <td>12/01/2026</td>
                            </tr>
                                <tr>
                                    <td>#1029</td>
                                    <td>Error de login</td>
                                    <td><span class="badge closed">cerrado</span></td>
                                    <td>Alta</td>
                                    <td>Jorge</td>
                                    <td>12/01/2026</td>
                                </tr>
                                <tr>
                                    <td>#1030</td>
                                    <td>Error de login</td>
                                    <td><span class="badge closed">cerrado</span></td>
                                    <td>Alta</td>
                                    <td>Jorge</td>
                                    <td>12/01/2026</td>
                                </tr>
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