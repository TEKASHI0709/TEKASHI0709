<?php
// submit_pqrs.php
session_start();
require_once 'config.php';

// 1. Verificar sesión y rol
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['rol'] !== 'usuario') {
    header("Location: login.php");
    exit;
}

// 2. Procesar el formulario solo si es un método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $link = connectDB();
    $usuario_id = $_SESSION['id']; // Usamos 'usuario_id' para coincidir con tu FK
    
    // 3. Obtener y sanear datos
    $tipo = mysqli_real_escape_string($link, $_POST['tipo'] ?? '');
    $descripcion = mysqli_real_escape_string($link, $_POST['descripcion'] ?? ''); // Tu tabla usa 'descripcion'
    $estado = 'Recibida'; // Estado inicial por defecto según tu ENUM

    // 4. Validación simple
    if (empty($tipo) || empty($descripcion)) {
        $_SESSION['submit_error'] = "Error: Tipo y Descripción Detallada son obligatorios.";
        header("Location: home.php");
        exit;
    }
    
    // 5. Preparar y ejecutar la consulta SQL
    $sql = "INSERT INTO pqrs (usuario_id, tipo, descripcion, estado) VALUES (?, ?, ?, ?)";
    
    if ($stmt = mysqli_prepare($link, $sql)) {
        // "isss" -> integer, string, string, string
        mysqli_stmt_bind_param($stmt, "isss", $usuario_id, $tipo, $descripcion, $estado);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['submit_success'] = "PQRS creada con éxito. Estado inicial: Recibida.";
        } else {
            $_SESSION['submit_error'] = "Error al crear la PQRS: " . mysqli_error($link);
        }

        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['submit_error'] = "Error interno: No se pudo preparar la consulta para la PQRS.";
    }

    mysqli_close($link);
    
    // 6. Redirigir a home.php
    header("Location: home.php");
    exit;
} else {
    header("Location: home.php");
    exit;
}
?>