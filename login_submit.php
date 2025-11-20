<?php
// login_submit.php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $link = connectDB();

    // Tomamos el correo: si el input se llama "email" o "username"
    $email    = trim($_POST['email'] ?? $_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $_SESSION['login_error'] = "Por favor, ingrese el correo y la contraseña.";
        header("Location: login.php");
        exit;
    }

    $sql = "SELECT id, email, password_hash, rol FROM usuarios WHERE email = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $email);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) == 1) {
                mysqli_stmt_bind_result($stmt, $id, $db_email, $hashed_password, $rol);

                if (mysqli_stmt_fetch($stmt)) {
                    // Aquí ya sabemos (por el debug) que password_verify funciona
                    if (password_verify($password, $hashed_password)) {
                        // ✅ LOGIN CORRECTO → iniciamos sesión y redirigimos
                        $_SESSION['loggedin'] = true;
                        $_SESSION['id']       = $id;
                        $_SESSION['username'] = $db_email; // Lo muestras en home.php
                        $_SESSION['rol']      = $rol;

                        mysqli_stmt_close($stmt);
                        mysqli_close($link);

                        header("Location: home.php");
                        exit;
                    } else {
                        // Contraseña incorrecta
                        $_SESSION['login_error'] = "Credenciales incorrectas.";
                    }
                }
            } else {
                // No hay usuario con ese email
                $_SESSION['login_error'] = "Credenciales incorrectas.";
            }
        } else {
            $_SESSION['login_error'] = "Error interno del sistema.";
        }

        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['login_error'] = "Error al preparar la consulta.";
    }

    mysqli_close($link);

    // Algo falló → volvemos al login
    header("Location: login.php");
    exit;
} else {
    // Si intentan entrar directo al script sin POST
    header("Location: login.php");
    exit;
}
