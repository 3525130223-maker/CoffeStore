<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - StoreCoffee</title>
    <link rel="stylesheet" href="styles.css">
    <!-- Iconos de Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>

        /* Fuentes y configuración general */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    /* Fondo oscuro temático tomado de la imagen */
    background: linear-gradient(135deg, #1f0e11 0%, #2a1418 50%, #15090b 100%);
    padding: 20px;
}

/* Tarjeta del Login */
.login-container {
    margin-top:100px;
    background-color: #271215;
    width: 100%;
    max-width: 420px;
    padding: 40px;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.05);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6),
                0 0 25px rgba(255, 159, 0, 0.1); /* Brillo suave naranja */
    
}

/* Encabezado y Logo */
.login-header {
    text-align: center;
    margin-bottom: 30px;
}

.login-header .logo {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 26px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 15px;
}

.login-header .logo i {
    color: #ff9f00; /* Naranja principal del botón de la interfaz */
}

.login-header h2 {
    color: #ffffff;
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 8px;
}

.login-header p {
    color: #bfa8a8;
    font-size: 13px;
}

/* Formulario y campos de entrada */
.login-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.input-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.input-group label {
    color: #e0d0d0;
    font-size: 14px;
    font-weight: 500;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 15px;
    color: #8c7373;
    font-size: 16px;
    transition: color 0.3s;
}

.input-wrapper input {
    width: 100%;
    padding: 14px 15px 14px 45px;
    background-color: #1a0b0d;
    border: 1px solid #3d2125;
    border-radius: 12px;
    color: #ffffff;
    font-size: 14px;
    outline: none;
    transition: all 0.3s ease;
}

.input-wrapper input::placeholder {
    color: #665050;
}

/* Foco en los inputs */
.input-wrapper input:focus {
    border-color: #ff9f00;
    box-shadow: 0 0 10px rgba(255, 159, 0, 0.2);
}

.input-wrapper input:focus + .input-icon,
.input-wrapper:focus-within .input-icon {
    color: #ff9f00;
}

/* Opciones (Recordar / Olvidé) */
.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
}

.remember-me {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #bfa8a8;
    cursor: pointer;
}

.remember-me input[type="checkbox"] {
    accent-color: #ff9f00;
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.forgot-password {
    color: #ff9f00;
    text-decoration: none;
    transition: opacity 0.3s;
}

.forgot-password:hover {
    text-decoration: underline;
    opacity: 0.85;
}

/* Botón Principal */
.btn-login {
    width: 100%;
    padding: 14px;
    background-color: #ff9f00; /* Botón naranja idéntico a "Order Now" */
    border: none;
    border-radius: 30px;
    color: #1f0e11;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(255, 159, 0, 0.4);
    transition: all 0.3s ease;
    margin-top: 10px;
}

.btn-login:hover {
    background-color: #e68f00;
    box-shadow: 0 6px 20px rgba(255, 159, 0, 0.6);
    transform: translateY(-2px);
}

.btn-login:active {
    transform: translateY(0);
}

/* Pie / Registro */
.login-footer {
    text-align: center;
    margin-top: 10px;
}

.login-footer p {
    color: #bfa8a8;
    font-size: 13px;
}

.login-footer a {
    color: #ff9f00;
    text-decoration: none;
    font-weight: 600;
}

.login-footer a:hover {
    text-decoration: underline;
}
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Encabezado del Formulario -->
        <div class="login-header">
            <div class="logo">
                <i class="fa-solid fa-mug-hot"></i>
                <span>Coffee</span>
            </div>
            <h2>¡Bienvenido de nuevo!</h2>
            <p>Ingresa tus credenciales para acceder a tu cuenta</p>
        </div>

        <!-- Formulario -->
        <form class="login-form"  method="POST">
            
            <!-- Campo Correo -->
            <div class="input-group">
                <label for="email">Correo electrónico</label>
                <div class="input-wrapper">
                    <i class="fa-regular fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" placeholder="ejemplo@correo.com" required>
                </div>
            </div>

            <!-- Campo Contraseña -->
            <div class="input-group">
                <label for="password">Contraseña</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>
            </div>

            <!-- Opciones extra -->
            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember">
                    <span>Recordarme</span>
                </label>
                <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a>
            </div>

            <!-- Botón de Inicio de Sesión -->
            <button type="submit" class="btn-login">Iniciar Sesión</button>

            <!-- Registro -->
            <div class="login-footer">
                <p>¿No tienes una cuenta? <a href="#">Regístrate aquí</a></p>
            </div>
        </form>
  
    </div>
 
         
</body>
</html>