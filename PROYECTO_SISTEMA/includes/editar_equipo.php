<?php
require_once "../includes/conexion.php";
require_once "../includes/autoh.php";

// Validar ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID de equipo no válido");
}

$id = intval($_GET['id']);

// CONSULTAR DATOS DEL EQUIPO
$query = $conexion->prepare("SELECT * FROM bde_equipos WHERE id_equipo = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    die("Equipo no encontrado");
}

$equipo = $result->fetch_assoc();

// ACTUALIZAR REGISTRO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre_equipo'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $serie = $_POST['serie'];
    $activo = $_POST['activo'];

    $update = $conexion->prepare("
        UPDATE bde_equipos SET 
            nombre_equipo = ?, 
            marca = ?, 
            modelo = ?, 
            serie = ?, 
            activo = ?
        WHERE id_equipo = ?
    ");

    $update->bind_param(
        "sssssi",
        $nombre,
        $marca,
        $modelo,
        $serie,
        $activo,
        $id
    );

    if ($update->execute()) {
        header("Location: ../pages/edit_bd.php?msg=edit_success");
        exit;
    } else {
        $error = "Error al actualizar el equipo";
    }
}


include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    .table input.form-control {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        height: auto !important;
        width: 100%;
        text-align: center;
    }
    .table th{
        text-align: center;
    }
</style>
</head>
<div id="layoutSidenav_content">
<main class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-4">

                <div class="card-header bg-primary text-white text-center">
                    <h2 class="mt-4">Editar Equipo</h2>
                </div>

                <div class="card-body p-4">

                    <form method="POST" class="mt-3">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nombre del Equipo</label>
                    <input type="text" name="nombre_equipo" class="form-control" value="<?= $equipo['nombre_equipo'] ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Marca</label>
                    <input type="text" name="marca" class="form-control" value="<?= $equipo['marca'] ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Modelo</label>
                    <input type="text" name="modelo" class="form-control" value="<?= $equipo['modelo'] ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Serie</label>
                    <input type="text" name="serie" class="form-control" value="<?= $equipo['serie'] ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Activo</label>
                    <input type="text" name="activo" class="form-control" value="<?= $equipo['activo'] ?>" required>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            </div>
            <div class="text-center mt-3">
                <a href="../pages/edit_bd.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
                </div>
                <div class="card-footer text-center text-muted small">
                    Reporte de servicio técnico
                </div>

            </div>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>
