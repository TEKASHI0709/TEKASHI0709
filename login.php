<?php
session_start();

// 1. OBTENER MENSAJES DE SESIÓN
$login_error      = $_SESSION['login_error']      ?? null;
$register_success = $_SESSION['register_success'] ?? null;
$register_error   = $_SESSION['register_error']   ?? null;

// Determinar qué vista mostrar (login por defecto o register si hubo error de registro)
$initial_view = ((isset($_GET['view']) && $_GET['view'] === 'register') || $register_error)
    ? 'register-view'
    : 'login-view';

// 2. LIMPIAR VARIABLES DE SESIÓN (para que no se muestren de nuevo)
unset($_SESSION['login_error'], $_SESSION['register_success'], $_SESSION['register_error']);

// 3. REDIRIGIR SI EL USUARIO YA ESTÁ LOGUEADO
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UniGo | Acceso</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style id="app-style">
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .card {
            transition: all 0.3s ease;
        }
        
        .input-field {
            transition: all 0.2s ease;
        }
        
        .input-field:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        
        .error-message {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 0.25rem;
            display: none;
        }
        
        .input-error {
            border-color: #dc2626;
        }
        
        .input-error:focus {
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.2);
        }
        
        .spinner {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .fade {
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .notification-error-bg {
            background-color: #fee2e2 !important;
            border-left: 5px solid #ef4444;
        }

        .notification-success-bg {
            background-color: #dcfce7 !important;
            border-left: 5px solid #22c55e;
        }

        .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 
                        0 2px 4px -2px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.5s, transform 0.5s;
            transform: translateX(100%);
        }

        .toast-show {
            opacity: 1;
            transform: translateX(0);
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Toasts de mensajes PHP -->
    <?php if ($login_error): ?>
        <div id="toast-error" class="toast-notification notification-error-bg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                <span class="text-sm text-red-700">
                    <?php echo htmlspecialchars($login_error); ?>
                </span>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($register_success): ?>
        <div id="toast-success" class="toast-notification notification-success-bg">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                <span class="text-sm text-green-700">
                    <?php echo htmlspecialchars($register_success); ?>
                </span>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($register_error): ?>
        <div id="toast-reg-error" class="toast-notification notification-error-bg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                <span class="text-sm text-red-700">
                    <?php echo htmlspecialchars($register_error); ?>
                </span>
            </div>
        </div>
    <?php endif; ?>

    <div class="w-full max-w-md mx-auto p-4">
        <!-- LOGIN -->
        <div id="login-view" class="card bg-white rounded-lg shadow-md p-8 fade <?php echo ($initial_view === 'login-view') ? '' : 'hidden'; ?>">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Iniciar Sesión</h2>
                <p class="text-gray-500 mt-2">Ingresa tus credenciales para acceder</p>
            </div>
            
            <form id="login-form" class="space-y-6" action="login_submit.php" method="POST">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                        Correo electrónico
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none" 
                        placeholder="Ingresa tu correo"
                        required
                    >
                    <p class="error-message" id="username-error">Este campo es obligatorio</p>
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none" 
                        placeholder="Ingresa tu contraseña" 
                        required
                    >
                    <p class="error-message" id="password-error">Este campo es obligatorio</p>
                </div>
                
                <div>
                    <button 
                        type="submit" 
                        id="login-button" 
                        class="w-full bg-indigo-600 text-white py-3 px-4 rounded-md hover:bg-indigo-700 transition duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <span>Iniciar Sesión</span>
                        <i class="fas fa-spinner spinner ml-2 hidden"></i>
                    </button>
                </div>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    ¿No tienes una cuenta? 
                    <a href="javascript:void(0)" id="show-register" class="text-indigo-600 hover:text-indigo-800 font-medium">
                        Registrarse
                    </a>
                </p>
            </div>
        </div>
        
        <!-- REGISTRO -->
        <div id="register-view" class="card bg-white rounded-lg shadow-md p-8 fade <?php echo ($initial_view === 'register-view') ? '' : 'hidden'; ?>">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Crear Cuenta</h2>
                <p class="text-gray-500 mt-2">Completa el formulario para registrarte</p>
            </div>
            
            <form id="register-form" class="space-y-5" action="register_submit.php" method="POST">
                <div>
                    <label for="reg-username" class="block text-sm font-medium text-gray-700 mb-1">Nombre de Usuario*</label>
                    <input 
                        type="text" 
                        id="reg-username" 
                        name="username" 
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none" 
                        placeholder="Crea un nombre de usuario" 
                        required
                    >
                    <p class="error-message" id="reg-username-error">Este campo es obligatorio</p>
                </div>

                <div>
                    <label for="reg-email" class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico*</label>
                    <input 
                        type="email" 
                        id="reg-email" 
                        name="email" 
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none" 
                        placeholder="Ingresa tu correo" 
                        required
                    >
                    <p class="error-message" id="reg-email-error">Debe ser un correo válido</p>
                </div>
                
                <div>
                    <label for="reg-password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña*</label>
                    <input 
                        type="password" 
                        id="reg-password" 
                        name="password" 
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none" 
                        placeholder="Crea una contraseña segura" 
                        required
                    >
                    <p class="error-message" id="reg-password-error">La contraseña es obligatoria (mín. 8 caracteres)</p>
                </div>
                
                <div>
                    <label for="reg-confirm-password" class="block text-sm font-medium text-gray-700 mb-1">Confirmar Contraseña*</label>
                    <input 
                        type="password" 
                        id="reg-confirm-password" 
                        name="confirm_password" 
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none" 
                        placeholder="Repite la contraseña" 
                        required
                    >
                    <p class="error-message" id="reg-confirm-password-error">Las contraseñas no coinciden</p>
                </div>

                <!-- Aquí irían más campos (rol, código admin, etc.) si los usas -->

                <div>
                    <button 
                        type="submit" 
                        id="register-button" 
                        class="w-full bg-indigo-600 text-white py-3 px-4 rounded-md hover:bg-indigo-700 transition duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <span>Registrarse</span>
                        <i class="fas fa-spinner spinner ml-2 hidden"></i>
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    ¿Ya tienes una cuenta?
                    <a href="javascript:void(0)" id="show-login" class="text-indigo-600 hover:text-indigo-800 font-medium">
                        Iniciar sesión
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
    // Toggle entre login y registro (JS)
    const loginView    = document.getElementById('login-view');
    const registerView = document.getElementById('register-view');
    const showRegister = document.getElementById('show-register');
    const showLogin    = document.getElementById('show-login');

    if (showRegister) {
        showRegister.addEventListener('click', () => {
            loginView.classList.add('hidden');
            registerView.classList.remove('hidden');
        });
    }

    if (showLogin) {
        showLogin.addEventListener('click', () => {
            registerView.classList.add('hidden');
            loginView.classList.remove('hidden');
        });
    }

    // Mostrar toasts si existen
    function showToast(id) {
        const el = document.getElementById(id);
        if (!el) return;
        setTimeout(() => {
            el.classList.add('toast-show');
        }, 100); // pequeño delay
        setTimeout(() => {
            el.classList.remove('toast-show');
        }, 4000);
    }

    showToast('toast-error');
    showToast('toast-success');
    showToast('toast-reg-error');
    </script>
</body>
</html>
