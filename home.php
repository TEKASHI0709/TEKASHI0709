<?php
// home.php
require_once 'config.php'; // Incluye connectDB(), getAppointments() y getPqrsList()

// **********************************************
// 1. LÓGICA DE SESIÓN Y OBTENCIÓN DE DATOS
// **********************************************
session_start();

// Redirige si el usuario no está logueado
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// Obtener datos de la sesión
$user_id  = $_SESSION['id'];
$username = $_SESSION['username'];
$user_rol = $_SESSION['rol']; // 'usuario' o 'administrativo'

$link = connectDB();

// Las funciones getAppointments y getPqrsList deben adaptarse para filtrar por ID si es 'usuario' o traer todo si es 'administrativo'
if ($user_rol === 'administrativo') {
    // Si es admin, puede ver todas las PQRS y Citas.
    $citasList = getAppointments($link, null);
    $pqrsList  = getPqrsList($link, null);
} else {
    // Si es usuario, solo ve sus PQRS y Citas.
    $citasList = getAppointments($link, $user_id);
    $pqrsList  = getPqrsList($link, $user_id);
}

mysqli_close($link);

// Función de codificación segura para JSON (para evitar errores con caracteres especiales)
if (!function_exists('safe_json_encode')) {
    function safe_json_encode($value, $options = 0, $depth = 512) {
        $json = json_encode($value, $options, $depth);
        if ($json === false) {
            return '[]';
        }
        return $json;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Gestión de Citas y PQRS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <style id="app-style">
        :root {
            --primary: #0056b3;
            --secondary: #6c757d;
            --background-light: #f9f9f9;
            --background-dark: #121212;
            --surface-light: white;
            --surface-dark: #1e1e1e;
            --text-light: #212529;
            --text-dark: #f8f9fa;
            --border-light: #dee2e6;
            --border-dark: #444;
            --light: #f8f9fa;
            --dark: #212529;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--background-light);
            color: var(--text-light);
            transition: background-color 0.3s, color 0.3s;
        }

        .dark-mode {
            background-color: var(--background-dark) !important;
            color: var(--text-dark) !important;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: var(--surface-light);
            transition: background-color 0.3s;
        }

        .dark-mode .navbar {
            background-color: var(--surface-dark);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }
        
        .tab-content {
            padding: 30px;
            background-color: var(--surface-light);
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: background-color 0.3s;
        }
        
        .dark-mode .tab-content {
            background-color: var(--surface-dark);
        }

        .form-control, .form-select {
            border-radius: 6px;
            padding: 10px 15px;
            border: 1px solid #266cb3;
            transition: border-color 0.3s ease, box-shadow 0.3s ease, background-color 0.3s, color 0.3s;
            background-color: var(--surface-light);
            color: var(--text-light);
        }
        
        .dark-mode .form-control, .dark-mode .form-select {
            background-color: #2e2e2e;
            color: var(--text-dark);
            border-color: #555;
        }
        
        .table {
            color: var(--text-light);
        }
        
        .dark-mode .table {
            color: var(--text-dark);
        }

        .table thead th {
            background-color: var(--light);
            border-bottom: 2px solid var(--border-light);
            color: var(--dark);
            font-weight: 600;
            transition: background-color 0.3s, color 0.3s;
        }
        
        .dark-mode .table thead th {
            background-color: #2e2e2e;
            border-bottom: 2px solid var(--border-dark);
            color: var(--text-dark);
        }
        
        .dark-mode .modal-content {
            background-color: var(--surface-dark);
            color: var(--text-dark);
        }
        
        .dark-mode .modal-header, .dark-mode .modal-footer {
            border-color: var(--border-dark);
        }
        
        .dark-mode .modal-header .btn-close {
            filter: invert(1); /* Hace que la X sea visible en fondo oscuro */
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="javascript:void(0)">
                <i class="fas fa-hospital-user me-2"></i>
                Sistema de Gestión de PQRS Y Agendamiento de Citas
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <p class="float-end text-muted">
            Bienvenido, <strong><?php echo htmlspecialchars($username); ?></strong>
            (Rol: <strong><?php echo htmlspecialchars($user_rol); ?></strong>)
        </p>
        <a href="logout.php" class="btn btn-outline-danger mb-3 float-end me-3">
            <i class="fas fa-sign-out-alt me-1"></i>Cerrar Sesión
        </a>
        <button id="toggle-dark-mode" class="btn btn-outline-primary mb-3 me-3">
            <i class="fas fa-moon me-1"></i>Modo Oscuro
        </button>
    </div>
    
    <div class="container mt-4">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="citas-tab" data-bs-toggle="tab" data-bs-target="#citas" type="button" role="tab" aria-controls="citas" aria-selected="true">
                    <i class="fas fa-calendar-alt me-1"></i> Citas Agendadas
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pqrs-tab" data-bs-toggle="tab" data-bs-target="#pqrs" type="button" role="tab" aria-controls="pqrs" aria-selected="false">
                    <i class="fas fa-file-alt me-1"></i> Peticiones, Quejas y Reclamos
                </button>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            <!-- TAB Citas -->
            <div class="tab-pane fade show active" id="citas" role="tabpanel" aria-labelledby="citas-tab">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Gestión de Citas</h4>
                    <?php if ($user_rol === 'usuario'): ?>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#citaModal">
                            <i class="fas fa-plus me-1"></i> Agendar Nueva Cita
                        </button>
                    <?php endif; ?>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tipo de Servicio</th>
                                <th>Ubicación</th>
                                <th>Fecha y Hora</th>
                                <th>Estado</th>
                                <?php if ($user_rol === 'administrativo') echo '<th>Usuario ID</th>'; ?>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="citas-list">
                            <?php if (!empty($citasList)): ?>
                                <?php foreach ($citasList as $cita): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($cita['id']); ?></td>
                                        <td><?php echo htmlspecialchars($cita['tipo_servicio']); ?></td>
                                        <td><?php echo htmlspecialchars($cita['ubicacion']); ?></td>
                                        <td><?php echo htmlspecialchars($cita['fecha_hora']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                $badge_color = 'secondary';
                                                if ($cita['estado'] == 'Programada') $badge_color = 'info';
                                                if ($cita['estado'] == 'Completada') $badge_color = 'success';
                                                if ($cita['estado'] == 'Cancelada')  $badge_color = 'danger';
                                                if ($cita['estado'] == 'Reagendada') $badge_color = 'warning';
                                                echo $badge_color;
                                            ?>">
                                                <?php echo htmlspecialchars($cita['estado']); ?>
                                            </span>
                                        </td>
                                        <?php 
                                        if ($user_rol === 'administrativo') {
                                            echo '<td>' . htmlspecialchars($cita['usuario_id'] ?? 'N/A') . '</td>';
                                        }
                                        ?>
                                        <td>
                                            <!-- Aquí puedes agregar botones de acción -->
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?php echo ($user_rol === 'administrativo') ? 7 : 6; ?>" class="text-center">
                                        No hay citas registradas.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB PQRS -->
            <div class="tab-pane fade" id="pqrs" role="tabpanel" aria-labelledby="pqrs-tab">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Gestión de PQRS</h4>
                    <?php if ($user_rol === 'usuario'): ?>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#pqrsModal">
                            <i class="fas fa-plus me-1"></i> Crear Nueva PQRS
                        </button>
                    <?php endif; ?>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tipo</th>
                                <th>Descripción</th>
                                <th>Fecha Creación</th>
                                <th>Estado</th>
                                <?php if ($user_rol === 'administrativo') echo '<th>Usuario ID</th>'; ?>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="pqrs-list">
                            <?php if (!empty($pqrsList)): ?>
                                <?php foreach ($pqrsList as $pqrs): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($pqrs['id']); ?></td>
                                        <td><?php echo htmlspecialchars($pqrs['tipo']); ?></td>
                                        <td>
                                            <?php 
                                                $desc = $pqrs['descripcion'];
                                                $corta = substr($desc, 0, 50);
                                                if (strlen($desc) > 50) {
                                                    $corta .= '...';
                                                }
                                                echo htmlspecialchars($corta);
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($pqrs['fecha_creacion']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                $badge_color = 'secondary';
                                                if ($pqrs['estado'] == 'Recibida')   $badge_color = 'warning';
                                                if ($pqrs['estado'] == 'En proceso') $badge_color = 'info';
                                                if ($pqrs['estado'] == 'Finalizada') $badge_color = 'success';
                                                if ($pqrs['estado'] == 'Rechazada')  $badge_color = 'danger';
                                                echo $badge_color;
                                            ?>">
                                                <?php echo htmlspecialchars($pqrs['estado']); ?>
                                            </span>
                                        </td>
                                        <?php 
                                        if ($user_rol === 'administrativo') {
                                            echo '<td>' . htmlspecialchars($pqrs['usuario_id'] ?? 'N/A') . '</td>';
                                        }
                                        ?>
                                        <td>
                                            <!-- Aquí puedes agregar botones de acción -->
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?php echo ($user_rol === 'administrativo') ? 7 : 6; ?>" class="text-center">
                                        No hay PQRS registradas.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php require_once 'modals.php'; // Incluimos un archivo separado para los modals ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar Flatpickr (Selector de Fecha y Hora)
        flatpickr("#cita-datetime", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            minDate: "today",
            minuteIncrement: 30, // Citas cada 30 minutos
        });

        // 1. LÓGICA DEL MODO OSCURO
        const darkModeToggle = document.getElementById('toggle-dark-mode');
        const isDarkMode = localStorage.getItem('darkMode') === 'true';

        if (isDarkMode) {
            document.body.classList.add('dark-mode');
            darkModeToggle.innerHTML = '<i class="fas fa-sun me-1"></i>Modo Claro';
        }

        darkModeToggle.addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');
            const newMode = document.body.classList.contains('dark-mode');
            localStorage.setItem('darkMode', newMode);
            
            if (newMode) {
                this.innerHTML = '<i class="fas fa-sun me-1"></i>Modo Claro';
            } else {
                this.innerHTML = '<i class="fas fa-moon me-1"></i>Modo Oscuro';
            }
        });

        // 2. VALIDACIÓN BÁSICA DE FORMULARIOS
        function setupFormValidation(formId) {
            const form = document.getElementById(formId);
            if (!form) return;

            form.addEventListener('submit', function(e) {
                let isValid = true;
                const requiredInputs = form.querySelectorAll('[required]');

                requiredInputs.forEach(input => {
                    if (!input.value.trim()) {
                        isValid = false;
                        input.classList.add('is-invalid');
                    } else {
                        input.classList.remove('is-invalid');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    alert('Por favor, complete todos los campos obligatorios.');
                }
            });
        }

        setupFormValidation('citaForm');
        setupFormValidation('pqrsForm');
    });
    </script>
</body>
</html>
