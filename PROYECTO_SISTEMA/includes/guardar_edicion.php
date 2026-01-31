<?php
require_once "../includes/conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$id_reporte = intval($_POST['id']);

$Fecha              = $_POST["fecha"];
$Sede               = $_POST["sede"];
$Equipo             = $_POST["equipo"];
$Marca              = $_POST["marca"];
$Modelo             = $_POST["modelo"];
$Serie              = $_POST["serie"];
$activo_fijo        = $_POST["activo_fijo"];
$Ubicacion          = $_POST["ubicacion"];
$tipo_mantenimiento = isset($_POST["tipo"]) ? implode(", ", $_POST["tipo"]) : "";
$Q_REPORT           = $_POST["Q_REPORT"];
$Diagnostico        = $_POST["Diagnostico"];
$A_realizadas       = $_POST["A_realizadas"];
$Observacion        = $_POST["Observacion"];

$CANT_1 = $_POST["CANT_1"];  $REF_1 = $_POST["REF_1"];  $DES_1 = $_POST["DES_1"];
$CANT_2 = $_POST["CANT_2"];  $REF_2 = $_POST["REF_2"];  $DES_2 = $_POST["DES_2"];
$CANT_3 = $_POST["CANT_3"];  $REF_3 = $_POST["REF_3"];  $DES_3 = $_POST["DES_3"];
$CANT_4 = $_POST["CANT_4"];  $REF_4 = $_POST["REF_4"];  $DES_4 = $_POST["DES_4"];

// ---------------------------------------------
// PREPARE DEL UPDATE
// ---------------------------------------------

$stmt = $conexion->prepare("
    UPDATE reportes SET
        fecha = ?, 
        sede = ?, 
        equipo = ?, 
        marca = ?, 
        modelo = ?, 
        serie = ?, 
        activo_fijo = ?, 
        ubicacion = ?, 
        tipo_mantenimiento = ?, 
        quien_reporta = ?, 
        diagnostico = ?, 
        actividades = ?, 
        observaciones = ?, 
        CANT_1 = ?, REF_1 = ?, DES_1 = ?, 
        CANT_2 = ?, REF_2 = ?, DES_2 = ?, 
        CANT_3 = ?, REF_3 = ?, DES_3 = ?, 
        CANT_4 = ?, REF_4 = ?, DES_4 = ?
        WHERE id_reporte = ?
");

if (!$stmt) {
    die("Error al preparar statement: " . $conexion->error);
}

$stmt->bind_param(
    "sssssssssssssssssssssssssi",  
    $Fecha,
    $Sede,
    $Equipo,
    $Marca,
    $Modelo,
    $Serie,
    $activo_fijo,
    $Ubicacion,
    $tipo_mantenimiento,
    $Q_REPORT,
    $Diagnostico,
    $A_realizadas,
    $Observacion,
    $CANT_1, $REF_1, $DES_1,
    $CANT_2, $REF_2, $DES_2,
    $CANT_3, $REF_3, $DES_3,
    $CANT_4, $REF_4, $DES_4,
    $id_reporte
);

// Ejecutar el UPDATE
if ($stmt->execute()) {
    header("Location: ../pages/li_reportes.php?edit=ok");
    exit;
} else {
    echo "❌ Error al ejecutar el UPDATE: " . $stmt->error;
}

$stmt->close();
$conexion->close();

}
?>
