<?php include APP . '/views/layouts/header.php'; ?>

<div class="login-container">
    <div class="login-card">
        <!-- Header del Login -->
        <div class="login-header">
            <div class="logo-container">
                <div class="logo-icon">
                    <i class="fas fa-fist-raised"></i>
                </div>
                <h1>KNOCKOUT</h1>
                <p class="login-subtitle">Sistema de Gestión de Artes Marciales</p>
            </div>
        </div>

        <!-- Mensajes de error -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert-message error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <div class="alert-content">
                    <span><?= $_SESSION['error']; ?></span>
                </div>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Mensajes de éxito -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-message success-message">
                <i class="fas fa-check-circle"></i>
                <div class="alert-content">
                    <span><?= $_SESSION['success']; ?></span>
                </div>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>login" method="POST" class="login-form">
            <!-- Campo oculto para el role -->
            <input type="hidden" name="role" value="student">
            
            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope"></i>
                    Correo Electrónico
                </label>
                <div class="input-container">
                    <input type="email" id="email" name="email" class="form-input" 
                           placeholder="tu@email.com" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-lock"></i>
                    Contraseña
                </label>
                <div class="input-container">
                    <input type="password" id="password" name="password" class="form-input" 
                           placeholder="••••••••" required>
                    <button type="button" class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-options">
                <label class="checkbox-container">
                    <input type="checkbox" id="remember" name="remember" <?= isset($_POST['remember']) ? 'checked' : '' ?>>
                    <span class="checkmark"></span>
                    Recordar sesión
                </label>
                <a href="<?= BASE_URL ?>forgot-password" class="forgot-link">
                    ¿Olvidaste tu contraseña?
                </a>
            </div>

            <button type="submit" class="btn login-btn">
                <i class="fas fa-sign-in-alt"></i>
                Iniciar Sesión
            </button>

            <div class="login-footer">
                <p class="register-text">
                    ¿No tienes cuenta? 
                    <a href="<?= BASE_URL ?>register" class="register-link">
                        Regístrate aquí
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>

<style>
    /* === ESTILOS PARA LOGIN LIMPIO === */
    .login-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 50%, #2a1a1a 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .login-card {
        background: #1e1e1e;
        border-radius: 16px;
        border: 2px solid #333;
        padding: 3rem 2.5rem;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .login-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .logo-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }

    .logo-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #8B0000, #FFD700);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: #FFFFFF;
    }

    .logo-container h1 {
        color: #FFD700;
        font-size: 2.5rem;
        font-weight: 800;
        margin: 0;
        letter-spacing: 2px;
    }

    .login-subtitle {
        color: #CCCCCC;
        font-size: 1rem;
        margin: 0.5rem 0 0 0;
        font-weight: 300;
    }

    /* Alertas */
    .alert-message {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        border: 1px solid;
    }

    .error-message {
        background: rgba(244, 67, 54, 0.1);
        border-color: rgba(244, 67, 54, 0.3);
        color: #f44336;
    }

    .success-message {
        background: rgba(76, 175, 80, 0.1);
        border-color: rgba(76, 175, 80, 0.3);
        color: #4CAF50;
    }

    .alert-content {
        flex: 1;
        font-size: 0.9rem;
    }

    /* Formulario */
    .login-form {
        width: 100%;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        color: #FFD700;
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
    }

    .input-container {
        position: relative;
        display: flex;
        align-items: center;
    }

    .form-input {
        width: 100%;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid #333;
        border-radius: 8px;
        color: #FFFFFF;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }

    .form-input:focus {
        outline: none;
        border-color: #FFD700;
    }

    .form-input::placeholder {
        color: #888;
    }

    .password-toggle {
        position: absolute;
        right: 1rem;
        background: none;
        border: none;
        color: #888;
        cursor: pointer;
        padding: 0.25rem;
    }

    .password-toggle:hover {
        color: #FFD700;
    }

    /* Opciones del formulario */
    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        font-size: 0.9rem;
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #CCCCCC;
        cursor: pointer;
    }

    .checkbox-container input {
        display: none;
    }

    .checkmark {
        width: 18px;
        height: 18px;
        border: 2px solid #555;
        border-radius: 4px;
        position: relative;
        transition: all 0.3s ease;
    }

    .checkbox-container input:checked + .checkmark {
        background: #FFD700;
        border-color: #FFD700;
    }

    .checkbox-container input:checked + .checkmark::after {
        content: '✓';
        position: absolute;
        color: #8B0000;
        font-size: 12px;
        font-weight: bold;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .forgot-link {
        color: #FFD700;
        text-decoration: none;
    }

    .forgot-link:hover {
        text-decoration: underline;
    }

    /* Botón con el estilo específico */
    .btn {
        width: 100%;
        height: 3em;
        background: #8B0000;
        color: white;
        border: none;
        border-radius: 0.625em;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        position: relative;
        z-index: 1;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: color 0.3s ease;
    }

    .btn:hover {
        color: #8B0000;
    }

    .btn:after {
        content: "";
        background: #FFD700;
        position: absolute;
        z-index: -1;
        left: -20%;
        right: -20%;
        top: 0;
        bottom: 0;
        transform: skewX(-45deg) scale(0, 1);
        transition: all 0.5s;
    }

    .btn:hover:after {
        transform: skewX(-45deg) scale(1, 1);
    }

    /* Footer del login */
    .login-footer {
        text-align: center;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #333;
    }

    .register-text {
        color: #CCCCCC;
        font-size: 0.95rem;
        margin: 0;
    }

    .register-link {
        color: #FFD700;
        text-decoration: none;
        font-weight: 600;
    }

    .register-link:hover {
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .login-container {
            padding: 1rem;
        }

        .login-card {
            padding: 2rem 1.5rem;
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            font-size: 1.8rem;
        }

        .logo-container h1 {
            font-size: 2.2rem;
        }

        .form-options {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 1.5rem 1rem;
        }

        .logo-container h1 {
            font-size: 2rem;
        }

        .login-subtitle {
            font-size: 0.9rem;
        }
    }
</style>

<script>
    // Toggle password visibility
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.querySelector('.password-toggle i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.className = 'fas fa-eye-slash';
        } else {
            passwordInput.type = 'password';
            toggleIcon.className = 'fas fa-eye';
        }
    }

    // Auto-focus en el primer campo
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('email').focus();
    });
</script>

<?php include APP . '/views/layouts/footer.php'; ?>