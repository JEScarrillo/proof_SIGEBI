<?php
session_start();
require "../includes/conexion.php";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $usuario = $_POST["username"];
    $password = $_POST["password"];

    $sql ="SELECT id_usuario, password, nombre, tipo_usuario, cargo, firma, servicios_asig, ubicaciones_asig FROM usuarios
    WHERE usuario = '$usuario'";

    $resultado = $conexion -> query($sql);
    $num = $resultado -> num_rows;

    if($num > 0){
        $row = $resultado -> fetch_assoc();
        $password_bd = $row['password'];
        $pass_c = sha1($password);
        if($password_bd == $pass_c){
            $_SESSION['id_usuario'] = $row['id_usuario'];
            $_SESSION['nombre'] = $row['nombre'];
            $_SESSION['tipo_usuario'] = $row['tipo_usuario'];
            $_SESSION['cargo'] = $row['cargo'];
            $_SESSION['firma'] = $row['firma'];
            $_SESSION['servicios_asig'] = $row['servicios_asig'];
            $_SESSION['ubicaciones_asig'] = $row['ubicaciones_asig'];

            header("Location: dashboard.php");
        }
        else{
            $error = "usuario o contraseña incorrectos";
        }
    }
    else{
        $error = "no existe usuario";
    }

}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - SIGEBI</title>
    <link rel="stylesheet" href="../CSS/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <h1>SIGEBI</h1>
            <p class="subtitle">sistema de Gestion Biomedica</p>

            <?php if ($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif?>

            <form method="POST">
                <input type="text" name="username" placeholder="Usuario" required>
                <input type="password" name="password" placeholder="Contraseña" required>
                <button type="submit"> Iniciar Sesion</button>
            </form>
        </div>
    </div>
</body>
</html>