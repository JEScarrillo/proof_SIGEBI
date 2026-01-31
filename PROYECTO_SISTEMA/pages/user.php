<?php 
session_start();
$currentPage = "usuario";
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
            <h2>Usuarios</h2>
                <p>Contenido</p>
        </section>
        
    </main>
  </div>
    <script src="../JS/sidebar.js"></script>
    <script src="../JS/tables.js"></script>
</body>