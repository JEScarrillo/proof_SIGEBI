<?php 
session_start();

require "../includes/conexion.php";
include "../includes/autoh.php";

$currentPage = "Make_Report";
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
                <section class="form-box">
                    <section class="form-section">
                        <h2>Formulario de Reportes</h2>
                        <div class="form-section_card-wrapper">
                            <form action="../includes/guardar_reporte.php" method="POST">
                                <div class="form-section_card">
                                    <div>
                                        <label>Fecha:</label>
                                        <input type="date" name="fecha" class="form-section_imput" required>
                                    </div>
                                    <div>
                                        <label>Sede:</label>
                                        <select id="form_section" name="sede" class="form-section_select">
                                            <option value="">Sede</option>
                                            <option>SOCIEDAD DE CIRUGIA OCULAR TORRE 97</option>
                                            <option>SOCIEDAD DE CIRUGIA OCULAR S.A. (SEDE BOSQUE)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-section_card">
                                    <div>
                                        <label>Equipo:</label>
                                        <input type="text" name="equipo" placeholder="Nombre del equipo" class="form-section_imput" required>
                                    </div>
                                    <div>
                                        <label>Marca:</label>
                                        <input type="text" name="marca" placeholder="Marca" class="form-section_imput" required>
                                    </div>
                                </div>
                                <div class="form-section_card">
                                    <div>
                                        <label>Modelo:</label>
                                        <input type="text" name="modelo" placeholder="Modelo" class="form-section_imput" required>
                                    </div>
                                    <div>
                                        <label>Serie:</label>
                                        <input type="text" name="serie" placeholder="Serie" class="form-section_imput" required>
                                    </div>
                                </div>
                                <div class="form-section_card">
                                    <div>
                                        <label>Activo Fijo:</label>
                                        <input type="text" name="activo_fijo" id="activo_fijo" placeholder="Activo Fijo" class="form-section_imput" required>
                                        <button type="button" class="btn btn-secondary" id="btnScanQR">QR</button>
                                    </div>
                                    <div>
                                        <label>Ubicacion:</label>
                                        <input type="text" name="ubicacion" id="ubicacion" placeholder="Ubicacion" class="form-section_imput" required>
                                    </div>
                                </div>
                                <div class="report-form__card--full">
                                    <div class="report-form__checkbox-group">
                                        <div><label>Tipo de Mantenimiento</label></div>
                                        <div>
                                            <div class="form-checkbox"><input type="checkbox" name="tipo[]" value="Preventivo"><label>Preventivo</label></div>
                                            <div class="form-checkbox"><input type="checkbox" name="tipo[]" value="Correctivo"><label>Correctivo</label></div>
                                            <div class="form-checkbox"><input type="checkbox" name="tipo[]" value="Diagnostico"><label>Diagnostico</label></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="report-form__card--full">
                                    <div>
                                        <label>Quien Reporta:</label>
                                        <input type="text" name="Q_REPORT" placeholder="Nombre Quien reporta" class="form-section_imput" required>
                                    </div>
                                </div>
                                <div class="form-section_card--text">
                                    <label>Diagnostico:</label>
                                    <textarea name="Diagnostico" rows="3" class="input-text"></textarea>
                                </div>
                                <div class="form-section_card--text">
                                    <label>Actividades Realizadas:</label>
                                    <textarea name="A_realizadas" rows="3" maxlength="500" class="input-text"></textarea>
                                </div>
                                <div class="form-section_card--text">
                                    <label>Observaciones:</label>
                                    <textarea name="Observacion" rows="3" maxlength="300" class="input-text"></textarea>
                                </div>
                                <!-- REPUESTOS -->
                                <div class="report-form__card--full"">
                                    <label>¿Repuestos usados?</label><br>

                                    <div class="form-checkbox">
                                        <input type="radio" name="Repuesto" value="si" onclick="mostrarExtra(true)">
                                        <label>Sí</label>
                                    </div>

                                    <div class="form-checkbox">
                                        <input type="radio" name="Repuesto" value="no" onclick="mostrarExtra(false)" checked>
                                        <label>No</label>
                                    </div>
                                </div>
                                <!-- SECCIÓN EXTRA -->
                                <div id="extra-section" class="mb-3" style="display:none;">
                                    <h5 class="text-primary">Repuestos Instalados</h5>

                                    <div class="table-responsive">
                                        <table class="table table-bordered align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Cant.</th>
                                                    <th>Ref.</th>
                                                    <th>Descripción</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php for ($i = 1; $i <= 4; $i++): ?>
                                                <tr>
                                                    <td><input type="text" name="CANT_<?= $i ?>" class="form-control"></td>
                                                    <td><input type="text" name="REF_<?= $i ?>" class="form-control"></td>
                                                    <td><input type="text" name="DES_<?= $i ?>" class="form-control"></td>
                                                </tr>
                                                <?php endfor; ?>
                                            </tbody>

                                        </table>
                                    </div>
                                </div>

                                <button type="submit" name="enviar-mtto"> Enviar</button>
                            </form>
                    </section>
                    <div class="right-wrapper" >
                        <section class="form-section">
                            <h2>Seccion de info</h2>
                        </section>
                        <section class="form-section">
                            <h2>Seccion de info</h2>        
                        </section>
                        <section class="form-section">
                            <h2>Seccion de info</h2>        
                        </section>
                    </section>
                </section>               
            </main>
        </div>   
    </div>
    <script src="../JS/sidebar.js"></script>
    <script src="../JS/tables.js"></script>
</body>