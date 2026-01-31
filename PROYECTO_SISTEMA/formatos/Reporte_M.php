<?php
    if (!isset($row)) {
    die("❌ Este archivo debe ser incluido desde generar_multiple_pdf.php");
    }

    $tipoCrudo = $row['tipo_mantenimiento'] ?? '';

    $tipoArray = explode(',', $tipoCrudo);

    // Normalizamos solo espacios
    $tipoNormalizado = array_map('trim', $tipoArray);

    // Marcadores
    $check_preventivo  = in_array('Preventivo',  $tipoNormalizado) ? 'X' : '';
    $check_correctivo  = in_array('Correctivo',  $tipoNormalizado) ? 'X' : '';
    $check_diagnostico = in_array('Diagnóstico', $tipoNormalizado) ? 'X' : '';


    $A_realizadas = htmlspecialchars($row["actividades"]);
    $A_realizadas = wordwrap($A_realizadas, 140, "\n", true);
    $lineas = explode("\n", $A_realizadas);
    for ($i = 0; $i < 8; $i++) {
        if (!isset($lineas[$i])) $lineas[$i] = "";
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
        *{
            box-sizing: border-box;
            font-size: 11px; 
            font-family: "Arial Narrow", Arial, sans-serif;
        }
        body{
            padding: 2px 5px;
            border:solid 3px
        }
        #header{
            text-align: center;
            font-size: 12px;
            color:#001F5F; 

        }
        #header td:nth-child(1){
            width: 10%;
            font-size:inherit; 
            border-color: black;
        }
        #header td:nth-child(2){
            width: 80%; 
            font-size:inherit; 
            border-color: black;
        }
        #header td:nth-child(3){
            width: 120px; 
            font-size:inherit; 
            border-color: black;
        }
        .SCO {
            width: 90px;
            height: auto;
        }
        .Datos{
            width: 100%;
            padding: 10px 0;
        }
        .Datos label{
            display: inline-block;
            width: 90px;
            color: white;
            background-color: #1F4E78;
            text-align: center; 
        }
        .Datos #input_Dat {
            display:inline-block;
            width: 120px;
            border-bottom:solid 1px; 
        }
        .Datos #input_Dat_1 {
            display:inline-block;
            width: 150px;
            border-bottom:solid 1px;

        }
        .Datos #SEDE {
            display:inline-block;
            width: 355px;
            border-bottom:solid 1px; 
        }
        .Datos div{
            padding: 5px 0;
        }
        .Datos_2 .Ticket{
            display: inline-block;
            width: 190px;
            color: white;
            background-color: #1F4E78;
            text-align: center;
            margin:5px; 
        }
        .Datos_2 #input_Dat {
            margin:0;
            display:inline-block;
            width: 120px;
            border-bottom:solid 1px; 
        }
        .Datos_2 .check {
            display:inline-block;
        }
        .Datos_2 .check table {
            border-collapse:collapse;
            border:solid 1px;
        }
        .Datos_2 .check table td {
            border:solid 1px;
        }
        .Datos_2 .check table td:nth-child(1) {
            background-color:#E1E1E1;
            width: 90px;
            height: 15px;
            text-align:center;
        }
        .Datos_2 .check table td:nth-child(2) {
            width: 15px;
            height: 15px;
            text-align:center;
        }
        #Lorem{
            height: 100px;
            word-wrap: break-word;
            white-space: pre-wrap;
        }
        .tabla{
            width: 100%;
            border-collapse: collapse;
            border: solid 1px;
        }
        .tabla td{
            border: solid 1px;
            text-align: center;
            height:20px;
        }
        .tabla th{
            border: black solid 1px;
            background-color: #1F4E78;
            color: white;
        }
        .tabla .ref{
            background-color: #E1E1E1;
            color: black;
        }
        .tabla #input_tb{
            Display:inline-block;
            width: 100%;
            height: 100%;
        }
        #Repuestos{
            height: 145px;
        }
        #Repuestos td:nth-child(1){
            width: 15%; 
        }
        #Repuestos td:nth-child(2){
            width: 15%; 
        }
        #Repuestos td:nth-child(3){
            width: 70%; 
        }
        .Firmas div{
            display: inline-block;
            width: 250px;
            height: 100px;
        }
        .Firmas div:nth-child(1){
            float: left;
        }
        .Firmas div:nth-child(2){
            float: right;
        }
        .tabla-firma{
            width:100%;
        }
        .tabla-firma th{
            background-color: #1F4E78;
            color: white;
        }
        .tabla-firma td{
            text-align: center;
            height:20px;
        }
        .tabla-firma td:nth-child(1){
            background-color:#E1E1E1;
        }
        .tabla-firma td:nth-child(2){
            border-bottom:solid 1px;
        }
        .tabla-firma .firma{
            background-color:white;
        }
</style>
</head>
<body class="contenedor">
    <div class="header">
        <table class="tabla" id="header">
            <tr><td rowspan="3"><img src="http://localhost/sistema/assets/img/SCO.png" class="SCO" alt="Logo"></td><td><b>SISTEMA DE GESTION DOCUMENTAL</b></td><td> <b>PAGINA:</b> 1 DE 1</td></tr>
            <tr>                                                    <td><b>CODIGO:</b> GT-FO-51 </td>            <td> <b>VERSION:</b> 2</td></tr>
            <tr><td><b>TITULO:</b> FORMATO DE REGISTRO DE  MANTENIMIENTO DE EQUIPOS BIOMEDICOS</td><td> <b>FECHA:</b> 09/09/2025</td></tr>
        </table>
    <div class="Datos" >
        <div>
            <label>FECHA:</label>
            <span id="input_Dat_1">
                <?= isset($row['fecha']) 
                    ? implode('/', array_reverse(explode('-', $row['fecha']))) 
                    : 'N/R' ?>
            </span>
        </div>
        <div><label>SEDE:</label>   <span id="SEDE"><?= isset($row['sede']) ? htmlspecialchars($row['sede']) : 'N/R' ?></span></div>
        <div>
            <label>EQUIPO:</label>  <span id="input_Dat_1"><?= isset($row['equipo']) ? htmlspecialchars($row['equipo']) : 'N/R' ?></span>
            <label>MARCA:</label>   <span id="input_Dat"><?= isset($row['marca']) ? htmlspecialchars($row['marca']) : 'N/R' ?></span>
            <label>MODELO:</label>  <span id="input_Dat"><?= isset($row['modelo']) ? htmlspecialchars($row['modelo']) : 'N/R' ?></span>
        </div>
        <div>
            <label>SERIE:</label>       <span id="input_Dat_1"><?= isset($row['serie']) ? htmlspecialchars($row['serie']) : 'N/R' ?></span>
            <label>ACTIVO FIJO:</label> <span id="input_Dat"><?= isset($row['activo_fijo']) ? htmlspecialchars($row['activo_fijo']) : 'N/R' ?></span>
            <label>UBICACIÓN:</label>   <span id="input_Dat"><?= isset($row['ubicacion']) ? htmlspecialchars($row['ubicacion']) : 'N/R' ?></span>
        </div>
    </div>
    <div class="Datos_2">
        <div>
            <h1>Marque con una "X" el tipo de mantenimiento:</h1>
            <label class="Ticket">TIPO DE MANTENIMIENTO:</label> 
            <div class="check"><table><tr><td>PREVENTIVO</td><td><?= $check_preventivo ?></td></tr></table></div>
            <div class="check"><table><tr><td>CORRECTIVO</td><td><?= $check_correctivo ?></td></tr></table></div>
            <div class="check"><table><tr><td>DIAGNOSTICO</td><td><?= $check_diagnostico ?></td></tr></table></div>
        </div>
        <label class="Ticket">QUIEN REPORTA:</label><span id="input_Dat"><?= isset($row['quien_reporta']) ? htmlspecialchars($row['quien_reporta']) : 'N/R' ?></span>
    </div>

    <div class="tablas">
        <table class="tabla">
            <tr><th>DAIGNOSTICO</th></tr>
            <tr>
                <td id="Lorem"><?= isset($row['diagnostico']) ? htmlspecialchars($row['diagnostico']) : 'N/R' ?></td>
            </tr>
        </table>
        <table class="tabla">
            <tr><th>ACTIVIDADES REALIZADAS</th></tr>
            <tr><td><?= $lineas[0] ?></td></tr>
            <tr><td><?= $lineas[1] ?></td></tr>
            <tr><td><?= $lineas[2] ?></td></tr>
            <tr><td><?= $lineas[3] ?></td></tr>
            <tr><td><?= $lineas[4] ?></td></tr>
            <tr><td><?= $lineas[5] ?></td></tr>
            <tr><td><?= $lineas[6] ?></td></tr>
            <tr><td><?= $lineas[7] ?></td></tr>
        </table>
        <table class="tabla">
            <tr><th>OBSERVACIONES</th></tr>
            <tr><td id="Lorem"><?= isset($row['observaciones']) ? htmlspecialchars($row['observaciones']) : 'N/R' ?></td>
            </tr>
        </table>
        <table class="tabla" id="Repuestos">
            <tr><th colspan="3">REPUESTOS USADOS</th></tr>
            <tr><th class="ref">CANT.</th><th class="ref">REF</th><th class="ref">DESCRIPCION</th></tr>
            <tr>
                <td><?= isset($row['CANT_1']) ? htmlspecialchars($row['CANT_1']) : 'N/A' ?></td>
                <td><?= isset($row['REF_1']) ? htmlspecialchars($row['REF_1']) : 'N/A' ?></td>
                <td><?= isset($row['DES_1']) ? htmlspecialchars($row['DES_1']) : 'N/A' ?></td>
            </tr>
            <tr>
                <td><?= isset($row['CANT_2']) ? htmlspecialchars($row['CANT_2']) : 'N/A' ?></td>
                <td><?= isset($row['REF_2']) ? htmlspecialchars($row['REF_2']) : 'N/A' ?></td>
                <td><?= isset($row['DES_2']) ? htmlspecialchars($row['DES_2']) : 'N/A' ?></td>
            </tr>
            <tr>
                <td><?= isset($row['CANT_3']) ? htmlspecialchars($row['CANT_3']) : 'N/A' ?></td>
                <td><?= isset($row['REF_3']) ? htmlspecialchars($row['REF_3']) : 'N/A' ?></td>
                <td><?= isset($row['DES_3']) ? htmlspecialchars($row['DES_3']) : 'N/A' ?></td>
            </tr>
            <tr>
                <td><?= isset($row['CANT_4']) ? htmlspecialchars($row['CANT_4']) : 'N/A' ?></td>
                <td><?= isset($row['REF_4']) ? htmlspecialchars($row['REF_4']) : 'N/A' ?></td>
                <td><?= isset($row['DES_4']) ? htmlspecialchars($row['DES_4']) : 'N/A' ?></td>
            </tr>
            
        </table>
        <div class="Firmas">
            <div>
                <table class="tabla-firma">
                    <tr><th colspan="2">REALIZADO</th></tr>
                    <tr><td colspan="2" class="firma" style="width:150px; height:70px;"><img src="<?= $firmaImg_1 ?>" alt="Firma" width="150" height="70"></td></tr>
                    <tr><td>NOMRE</td><td><?= isset($row['nombre_1']) ? htmlspecialchars($row['nombre_1']) : 'N/R' ?></td></tr>
                    <tr><td>CARGO</td><td><?= isset($row['cargo_1']) ? htmlspecialchars($row['cargo_1']) : 'N/R' ?></td></tr>
                </table>
            </div>
            <div>
                <table class="tabla-firma">
                    <tr><th colspan="2">RECIBIDO</th></tr>
                    <tr><td colspan="2" class="firma" style="width:150px; height:70px;"><img src="<?= $firmaImg ?>" alt="Firma" width="150" height="70"></td></tr>
                    <tr><td>NOMRE</td><td><?= isset($row['nombre']) ? htmlspecialchars($row['nombre']) : '' ?></td></tr>
                    <tr><td>CARGO</td><td><?= isset($row['cargo']) ? htmlspecialchars($row['cargo']) : '' ?></td></tr>
                </table>
            </div>
        </div>
        </div>
</body>
</html>
