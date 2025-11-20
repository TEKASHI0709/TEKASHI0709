<?php
// ======================================================
// 1. Función de conexión a la base de datos
// ======================================================

function connectDB() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "gestion";   // Nombre que tú creaste

    $link = mysqli_connect($host, $user, $pass, $db);

    if (!$link) {
        die("❌ Error al conectar a MySQL: " . mysqli_connect_error());
    }

    // Forzar UTF-8
    mysqli_set_charset($link, "utf8mb4");

    return $link;
}


// ======================================================
// 2. Obtener citas (para usuario o para admin)
// ======================================================

function getAppointments(mysqli $link, $user_id = null) {
    $citas = [];

    if ($user_id === null) {
        // ADMIN — obtiene todas las citas
        $sql = "SELECT id, usuario_id, tipo_servicio, ubicacion, fecha_hora, estado 
                FROM citas
                ORDER BY fecha_hora DESC";

        $stmt = mysqli_prepare($link, $sql);
    } else {
        // USUARIO — solo sus citas
        $sql = "SELECT id, usuario_id, tipo_servicio, ubicacion, fecha_hora, estado 
                FROM citas
                WHERE usuario_id = ?
                ORDER BY fecha_hora DESC";

        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
    }

    if ($stmt && mysqli_stmt_execute($stmt)) {
        mysqli_stmt_bind_result(
            $stmt,
            $id,
            $usuario_id,
            $tipo_servicio,
            $ubicacion,
            $fecha_hora,
            $estado
        );

        while (mysqli_stmt_fetch($stmt)) {
            $citas[] = [
                'id'           => $id,
                'usuario_id'   => $usuario_id,
                'tipo_servicio'=> $tipo_servicio,
                'ubicacion'    => $ubicacion,
                'fecha_hora'   => $fecha_hora,
                'estado'       => $estado
            ];
        }
    }

    if ($stmt) { mysqli_stmt_close($stmt); }

    return $citas;
}


// ======================================================
// 3. Obtener PQRS (para usuario o admin)
// ======================================================

function getPqrsList(mysqli $link, $user_id = null) {
    $pqrs = [];

    if ($user_id === null) {
        // ADMIN — todas las PQRS
        $sql = "SELECT id, usuario_id, tipo, descripcion, estado, fecha_creacion
                FROM pqrs
                ORDER BY fecha_creacion DESC";

        $stmt = mysqli_prepare($link, $sql);
    } else {
        // USUARIO — solo sus PQRS
        $sql = "SELECT id, usuario_id, tipo, descripcion, estado, fecha_creacion
                FROM pqrs
                WHERE usuario_id = ?
                ORDER BY fecha_creacion DESC";

        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
    }

    if ($stmt && mysqli_stmt_execute($stmt)) {
        mysqli_stmt_bind_result(
            $stmt,
            $id,
            $usuario_id,
            $tipo,
            $descripcion,
            $estado,
            $fecha_creacion
        );

        while (mysqli_stmt_fetch($stmt)) {
            $pqrs[] = [
                'id'             => $id,
                'usuario_id'     => $usuario_id,
                'tipo'           => $tipo,
                'descripcion'    => $descripcion,
                'estado'         => $estado,
                'fecha_creacion' => $fecha_creacion
            ];
        }
    }

    if ($stmt) { mysqli_stmt_close($stmt); }

    return $pqrs;
}

?>
