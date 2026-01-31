<?php
require_once "conexion.php";

header("Content-Type: application/json; charset=UTF-8");

$res = ["ok" => false];

if (!isset($_GET['activo']) || $_GET['activo'] === '') {
    $res["error"] = "Falta parámetro 'activo'.";
    echo json_encode($res);
    exit;
}

$activo = trim($_GET['activo']);

$stmt = $conexion->prepare("
    SELECT 
        e.nombre_equipo AS equipo,
        e.marca,
        e.modelo,
        e.serie,
        u.nombre_ubicacion AS ubicacion
    FROM bde_equipos e
    LEFT JOIN bde_ubicaciones u ON e.id_ubicacion = u.id_ubicacion
    WHERE e.activo = ?
    LIMIT 1
");

$stmt->bind_param("s", $activo);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    echo json_encode(["ok" => true] + $result->fetch_assoc());
} else {
    echo json_encode(["ok" => false]);
}
