<?php
// submit_cita.php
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
    $tipo_servicio = mysqli_real_escape_string($link, $_POST['tipo_servicio'] ?? '');
    $ubicacion = mysqli_real_escape_string($link, $_POST['ubicacion'] ?? '');
    $fecha_hora = mysqli_real_escape_string($link, $_POST['fecha_hora'] ?? ''); // Campo del modal
    $estado = 'Programada'; // Estado inicial por defecto según tu ENUM
    
    // 4. Validación simple
    if (empty($tipo_servicio) || empty($ubicacion) || empty($fecha_hora)) {
        $_SESSION['submit_error'] = "Error: Todos los campos marcados con (*) son obligatorios para agendar la cita.";
        header("Location: home.php");
        exit;
    }
    
    // 5. Preparar y ejecutar la consulta SQL
    $sql = "INSERT INTO citas (usuario_id, fecha_hora, tipo_servicio, ubicacion, estado) VALUES (?, ?, ?, ?, ?)";
    
    if ($stmt = mysqli_prepare($link, $sql)) {
        // "issss" -> integer, string (fecha_hora), string, string, string
        mysqli_stmt_bind_param($stmt, "issss", $usuario_id, $fecha_hora, $tipo_servicio, $ubicacion, $estado);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['submit_success'] = "Cita agendada con éxito. Estado inicial: Programada.";
        } else {
            $_SESSION['submit_error'] = "Error al agendar la cita: " . mysqli_error($link);
        }

        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['submit_error'] = "Error interno: No se pudo preparar la consulta para la cita.";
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