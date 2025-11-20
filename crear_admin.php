<?php
// crear_admin.php
require_once 'config.php';

$link = connectDB();

// DATOS DEL ADMIN QUE QUIERES CREAR
$nombre_admin  = 'Administrador';
$email_admin   = 'admin1@gmail.com';   // <-- cámbialo si quieres
$clave_plana   = 'Admin1234';          // <-- contraseña que vas a usar para entrar
$rol_admin     = 'administrativo';

// Generar hash seguro de la contraseña
$hash = password_hash($clave_plana, PASSWORD_DEFAULT);

// Opcional: borrar si ya existe un usuario con ese correo
$sql_delete = "DELETE FROM usuarios WHERE email = ?";
if ($stmt_del = mysqli_prepare($link, $sql_delete)) {
    mysqli_stmt_bind_param($stmt_del, "s", $email_admin);
    mysqli_stmt_execute($stmt_del);
    mysqli_stmt_close($stmt_del);
}

// Insertar el nuevo admin
$sql_insert = "INSERT INTO usuarios (nombre, email, password_hash, rol)
               VALUES (?, ?, ?, ?)";

if ($stmt = mysqli_prepare($link, $sql_insert)) {
    mysqli_stmt_bind_param($stmt, "ssss", $nombre_admin, $email_admin, $hash, $rol_admin);

    if (mysqli_stmt_execute($stmt)) {
        echo "✅ Admin creado correctamente.<br>";
        echo "Email: " . htmlspecialchars($email_admin) . "<br>";
        echo "Contraseña: " . htmlspecialchars($clave_plana) . "<br>";
        echo "Rol: " . htmlspecialchars($rol_admin) . "<br>";
    } else {
        echo "❌ Error al insertar el admin: " . mysqli_error($link);
    }

    mysqli_stmt_close($stmt);
} else {
    echo "❌ Error al preparar la consulta: " . mysqli_error($link);
}

mysqli_close($link);