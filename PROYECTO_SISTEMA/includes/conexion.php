<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "sistema_biomedica";

$conexion = new mysqli ($servidor, $usuario, $clave, $baseDeDatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}
?>
