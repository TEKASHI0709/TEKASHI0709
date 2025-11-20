<?php
// register_submit.php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $link = connectDB();

    // En el formulario, "username" es el nombre visible del usuario
    $nombre           = trim($_POST['username'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password']         ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // --- Validación básica ---
    if (empty($nombre) || empty($email) || empty($password) || empty($confirm_password)) {
        $_SESSION['register_error'] = "Todos los campos con * son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = "El formato del correo electrónico es inválido.";
    } elseif (strlen($password) < 8) {
        $_SESSION['register_error'] = "La contraseña debe tener al menos 8 caracteres.";
    } elseif ($password !== $confirm_password) {
        $_SESSION['register_error'] = "Las contraseñas no coinciden.";
    } else {
        // Verificar si el email ya existe
        $sql_check = "SELECT id FROM usuarios WHERE email = ?";
        if ($stmt_check = mysqli_prepare($link, $sql_check)) {
            mysqli_stmt_bind_param($stmt_check, "s", $email);
            
            if (mysqli_stmt_execute($stmt_check)) {
                mysqli_stmt_store_result($stmt_check);
                if (mysqli_stmt_num_rows($stmt_check) > 0) {
                    $_SESSION['register_error'] = "El correo ya está en uso.";
                } else {
                    // --- Insertar nuevo usuario (nombre -> columna 'nombre') ---
                    $sql_insert = "INSERT INTO usuarios (nombre, email, password_hash, rol) 
                                   VALUES (?, ?, ?, 'usuario')";
                    
                    if ($stmt_insert = mysqli_prepare($link, $sql_insert)) {
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                        mysqli_stmt_bind_param(
                            $stmt_insert,
                            "sss",
                            $nombre,
                            $email,
                            $hashed_password
                        );
                        
                        if (mysqli_stmt_execute($stmt_insert)) {
                            $_SESSION['register_success'] = "¡Registro exitoso! Ya puedes iniciar sesión.";
                        } else {
                            $_SESSION['register_error'] = "Error al intentar registrar el usuario.";
                        }
                        mysqli_stmt_close($stmt_insert);
                    } else {
                        $_SESSION['register_error'] = "Error interno al preparar el registro.";
                    }
                }
            } else {
                $_SESSION['register_error'] = "Error interno al validar el correo.";
            }
            mysqli_stmt_close($stmt_check);
        } else {
            $_SESSION['register_error'] = "Error interno al preparar la verificación de usuario.";
        }
    }
    
    mysqli_close($link);
    
    // Redirige a login.php, manteniendo la vista de registro si hubo un error
    $redirect_url = isset($_SESSION['register_error']) ? "login.php?view=register" : "login.php";
    header("Location: " . $redirect_url);
    exit;
}
?>
