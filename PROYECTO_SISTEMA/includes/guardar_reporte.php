<?php
session_start();
require "conexion.php";

if (isset($_POST['enviar-mtto'])) {

    $Fecha        = $_POST["fecha"];
    $Sede         = $_POST["sede"];
    $Equipo       = $_POST["equipo"];
    $Marca        = $_POST["marca"];
    $Modelo       = $_POST["modelo"];
    $Serie        = trim($_POST["serie"]);
    $activo_fijo  = trim($_POST["activo_fijo"]);
    $Ubicacion    = $_POST["ubicacion"];
    $tipo         = isset($_POST["tipo"]) ? implode(", ", $_POST["tipo"]) : "";
    $Q_REPORT     = $_POST["Q_REPORT"];
    $Diagnostico  = $_POST["Diagnostico"];
    $A_realizadas = $_POST["A_realizadas"];
    $Observacion  = $_POST["Observacion"];
    $CANT_1       = $_POST["CANT_1"];
    $REF_1        = $_POST["REF_1"];
    $DES_1        = $_POST["DES_1"];
    $CANT_2       = $_POST["CANT_2"];
    $REF_2        = $_POST["REF_2"];
    $DES_2        = $_POST["DES_2"];
    $CANT_3       = $_POST["CANT_3"];
    $REF_3        = $_POST["REF_3"];
    $DES_3        = $_POST["DES_3"];
    $CANT_4       = $_POST["CANT_4"];
    $REF_4        = $_POST["REF_4"];
    $DES_4        = $_POST["DES_4"];

    $usuario_id = $_SESSION['id_usuario'] ?? null;
    $nombre_1   = $_SESSION['nombre'] ?? '';
    $cargo_1    = $_SESSION['cargo'] ?? '';
    $firma_1    = $_SESSION['firma'] ?? null;

    // Validación FK obligatoria
    if ($usuario_id === null) {
        die("❌ ERROR: No hay usuario autenticado (FK id_usuario vacía).");
    }

    /* ==========================
         NORMALIZAR N/R
    ========================== */
    $invalidos = ["N/R", "NR", "n/r", "nr", "", null];

    if (in_array($Serie, $invalidos)) {
        $Serie = null;
    }
    if (in_array($activo_fijo, $invalidos)) {
        $activo_fijo = null;
    }

    /* ==========================
        BUSCAR id_equipo
    ========================== */
    $id_equipo = null;

    // Buscar por serie
    if ($Serie !== null) {
        $sql1 = "SELECT id_equipo FROM bde_equipos WHERE serie = ? LIMIT 1";
        $stmt1 = $conexion->prepare($sql1);
        $stmt1->bind_param("s", $Serie);
        $stmt1->execute();
        $res1 = $stmt1->get_result();

        if ($res1->num_rows > 0) {
            $id_equipo = $res1->fetch_assoc()['id_equipo'];
        }
    }

    // Si no existe, buscar por activo fijo
    if ($id_equipo === null && $activo_fijo !== null) {
        $sql2 = "SELECT id_equipo FROM bde_equipos WHERE activo = ? LIMIT 1";
        $stmt2 = $conexion->prepare($sql2);
        $stmt2->bind_param("s", $activo_fijo);
        $stmt2->execute();
        $res2 = $stmt2->get_result();

        if ($res2->num_rows > 0) {
            $id_equipo = $res2->fetch_assoc()['id_equipo'];
        }
    }

    /* --------------------------------------------
       🚫 SI NO ENCUENTRA EQUIPO → DETENER INSERT
       (porque id_equipo es NOT NULL con FK)
    --------------------------------------------- */
    if ($id_equipo === null) {
        die("❌ ERROR: No se encontró equipo con la serie o el activo proporcionado.");
    }

    /* ==========================
        INSERTAR REPORTE
    ========================== */

    $sql = "INSERT INTO reportes (
        fecha, sede, equipo, marca, modelo, serie, activo_fijo, ubicacion,
        tipo_mantenimiento, quien_reporta, diagnostico, actividades, observaciones,
        CANT_1, REF_1, DES_1, CANT_2, REF_2, DES_2,
        CANT_3, REF_3, DES_3, CANT_4, REF_4, DES_4,
        nombre_1, cargo_1, firma_1, id_usuario, id_equipo
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "sssssssssssssssssssssssssssssi",
        $Fecha, $Sede, $Equipo, $Marca, $Modelo, $Serie, $activo_fijo, $Ubicacion,
        $tipo, $Q_REPORT, $Diagnostico, $A_realizadas, $Observacion,
        $CANT_1, $REF_1, $DES_1, $CANT_2, $REF_2, $DES_2,
        $CANT_3, $REF_3, $DES_3, $CANT_4, $REF_4, $DES_4,
        $nombre_1, $cargo_1, $firma_1, $usuario_id, $id_equipo
    );

    // Firma binaria
    if ($firma_1 !== null) {
        $stmt->send_long_data(28, $firma_1);
    }

    if (!$stmt->execute()) {
        die("❌ Error al insertar reporte: " . $stmt->error);
    }

    header("Location: ../pages/form_report.php");
    exit;
}
?>
