<?php include APP . '/views/layouts/header.php'; ?>

<div class="register-container">
    <div class="register-card">
        <!-- Header del Registro -->
        <div class="register-header">
            <div class="logo-container">
                <div class="logo-icon">
                    <i class="fas fa-fist-raised"></i>
                </div>
                <h1>UNETE A KNOCKOUT</h1>
                <p class="register-subtitle">Comienza tu journey en artes marciales</p>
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

        <form action="<?= BASE_URL ?>register" method="POST" class="register-form" id="registerForm">
            <!-- Información Personal -->
            <div class="form-section">
                <div class="section-header">
                    <i class="fas fa-user"></i>
                    <h3>Información Personal</h3>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name" class="form-label">
                            <i class="fas fa-signature"></i>
                            Nombre *
                        </label>
                        <input type="text" id="first_name" name="first_name" class="form-input" required
                               value="<?= isset($_SESSION['form_data']['first_name']) ? htmlspecialchars($_SESSION['form_data']['first_name']) : '' ?>"
                               placeholder="Ingresa tu nombre">
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="form-label">
                            <i class="fas fa-signature"></i>
                            Apellido *
                        </label>
                        <input type="text" id="last_name" name="last_name" class="form-input" required
                               value="<?= isset($_SESSION['form_data']['last_name']) ? htmlspecialchars($_SESSION['form_data']['last_name']) : '' ?>"
                               placeholder="Ingresa tu apellido">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i>
                            Email *
                        </label>
                        <input type="email" id="email" name="email" class="form-input" required
                               value="<?= isset($_SESSION['form_data']['email']) ? htmlspecialchars($_SESSION['form_data']['email']) : '' ?>"
                               placeholder="tu@email.com">
                    </div>
                    <div class="form-group">
                        <label for="ci" class="form-label">
                            <i class="fas fa-id-card"></i>
                            Cédula *
                        </label>
                        <input type="text" id="ci" name="ci" class="form-input" required
                               value="<?= isset($_SESSION['form_data']['ci']) ? htmlspecialchars($_SESSION['form_data']['ci']) : '' ?>"
                               placeholder="Número de cédula">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="phone" class="form-label">
                        <i class="fas fa-phone"></i>
                        Teléfono
                    </label>
                    <input type="tel" id="phone" name="phone" class="form-input"
                           value="<?= isset($_SESSION['form_data']['phone']) ? htmlspecialchars($_SESSION['form_data']['phone']) : '' ?>"
                           placeholder="Número de teléfono">
                </div>

                <div class="form-group">
                    <label for="experience" class="form-label">
                        <i class="fas fa-history"></i>
                        Experiencia Previa
                    </label>
                    <textarea id="experience" name="experience" class="form-textarea" rows="3"
                              placeholder="¿Tienes experiencia previa? ¿En qué disciplinas?"><?= isset($_SESSION['form_data']['experience']) ? htmlspecialchars($_SESSION['form_data']['experience']) : '' ?></textarea>
                </div>
            </div>

            <!-- Contraseñas -->
            <div class="form-section">
                <div class="section-header">
                    <i class="fas fa-lock"></i>
                    <h3>Seguridad</h3>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-key"></i>
                            Contraseña *
                        </label>
                        <div class="input-container">
                            <input type="password" id="password" name="password" class="form-input" required
                                   placeholder="Mínimo 6 caracteres">
                            <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password" class="form-label">
                            <i class="fas fa-key"></i>
                            Confirmar Contraseña *
                        </label>
                        <div class="input-container">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-input" required
                                   placeholder="Repite tu contraseña">
                            <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Términos y condiciones -->
            <div class="form-section">
                <div class="terms-container">
                    <label class="checkbox-container">
                        <input type="checkbox" id="terms" name="terms" required>
                        <span class="checkmark"></span>
                        <span class="terms-text">
                            Acepto los <a href="javascript:void(0)" class="terms-link" onclick="showTermsModal()">términos y condiciones</a>
                        </span>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn register-btn">
                <i class="fas fa-user-plus"></i>
                Crear Cuenta
            </button>

            <div class="register-footer">
                <p class="login-text">
                    ¿Ya tienes cuenta? 
                    <a href="<?= BASE_URL ?>login" class="login-link">
                        Inicia sesión aquí
                    </a>
                </p>
            </div>
        </form>

        <?php 
        if (isset($_SESSION['form_data'])) {
            unset($_SESSION['form_data']);
        }
        ?>
    </div>
</div>

<!-- Modal de Términos y Condiciones -->
<div id="termsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Términos y Condiciones</h2>
            <span class="close" onclick="closeTermsModal()">&times;</span>
        </div>
        <div class="modal-body">
            <div class="terms-content">
                <h3>Bienvenido a Knockout Martial Arts Academy</h3>
                
                <h4>1. Aceptación de los Términos</h4>
                <p>Al registrarte en nuestra academia, aceptas cumplir con estos términos y condiciones.</p>
                
                <h4>2. Membresía y Pagos</h4>
                <p>• Las membresías son mensuales y se renuevan automáticamente.<br>
                   • El pago debe realizarse antes del día 5 de cada mes.<br>
                   • No se realizan reembolsos por clases no tomadas.</p>
                
                <h4>3. Asistencia y Conducta</h4>
                <p>• Se requiere puntualidad en todas las clases.<br>
                   • El uniforme debe estar limpio y en buen estado.<br>
                   • Respeto hacia instructores y compañeros en todo momento.<br>
                   • No se tolerará comportamiento violento o irrespetuoso.</p>
                
                <h4>4. Seguridad y Salud</h4>
                <p>• Debes informar cualquier condición médica preexistente.<br>
                   • La academia no se hace responsable por lesiones durante la práctica.<br>
                   • Se recomienda seguro médico personal.</p>
                
                <h4>5. Cancelación de Membresía</h4>
                <p>• La cancelación requiere 15 días de anticipación.<br>
                   • Debes notificar por escrito la cancelación.</p>
                
                <h4>6. Propiedad Intelectual</h4>
                <p>• Las técnicas y métodos de enseñanza son propiedad de la academia.<br>
                   • No está permitida la grabación de clases sin autorización.</p>
                
                <p class="terms-note">Al hacer clic en "Aceptar", confirmas que has leído y comprendido estos términos y condiciones.</p>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn accept-btn" onclick="acceptTerms()">
                <i class="fas fa-check"></i>
                Aceptar Términos
            </button>
        </div>
    </div>
</div>

<style>
    /* === ESTILOS PARA REGISTRO PROFESIONAL === */
    .register-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 50%, #2a1a1a 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .register-card {
        background: #1e1e1e;
        border-radius: 16px;
        border: 2px solid #333;
        padding: 2.5rem;
        width: 100%;
        max-width: 550px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        margin: 2rem 0;
    }

    .register-header {
        text-align: center;
        margin-bottom: 2rem;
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
        font-size: 2rem;
        font-weight: 800;
        margin: 0;
        letter-spacing: 1px;
    }

    .register-subtitle {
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

    /* Secciones del formulario */
    .form-section {
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 12px;
        border: 1px solid #333;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #333;
    }

    .section-header i {
        color: #FFD700;
        font-size: 1.2rem;
    }

    .section-header h3 {
        color: #FFD700;
        font-size: 1.2rem;
        margin: 0;
        font-weight: 600;
    }

    /* Formulario */
    .register-form {
        width: 100%;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .form-group {
        margin-bottom: 1rem;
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

    .form-input, .form-textarea {
        width: 100%;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid #333;
        border-radius: 8px;
        color: #FFFFFF;
        font-size: 1rem;
        transition: border-color 0.3s ease;
        font-family: inherit;
    }

    .form-input:focus, .form-textarea:focus {
        outline: none;
        border-color: #FFD700;
    }

    .form-input::placeholder, .form-textarea::placeholder {
        color: #888;
    }

    .form-textarea {
        resize: vertical;
        min-height: 80px;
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

    /* Términos y condiciones */
    .terms-container {
        display: flex;
        justify-content: center;
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: #CCCCCC;
        cursor: pointer;
        font-size: 0.95rem;
    }

    .checkbox-container input {
        display: none;
    }

    .checkmark {
        width: 20px;
        height: 20px;
        border: 2px solid #555;
        border-radius: 4px;
        position: relative;
        transition: all 0.3s ease;
        flex-shrink: 0;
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

    .terms-link {
        color: #FFD700;
        text-decoration: none;
        cursor: pointer;
    }

    .terms-link:hover {
        text-decoration: underline;
    }

    /* Botón con el estilo específico */
    .btn {
        width: 100%;
        height: 3.5em;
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
        margin: 1.5rem 0;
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

    /* Footer del registro */
    .register-footer {
        text-align: center;
        padding-top: 1.5rem;
        border-top: 1px solid #333;
    }

    .login-text {
        color: #CCCCCC;
        font-size: 0.95rem;
        margin: 0;
    }

    .login-link {
        color: #FFD700;
        text-decoration: none;
        font-weight: 600;
    }

    .login-link:hover {
        text-decoration: underline;
    }

    /* Modal de Términos y Condiciones */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(5px);
    }

    .modal-content {
        background: #1e1e1e;
        margin: 5% auto;
        border-radius: 16px;
        border: 2px solid #333;
        width: 90%;
        max-width: 700px;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #333;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 16px 16px 0 0;
    }

    .modal-header h2 {
        color: #FFD700;
        margin: 0;
        font-size: 1.5rem;
    }

    .close {
        color: #aaa;
        font-size: 2rem;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .close:hover {
        color: #FFD700;
    }

    .modal-body {
        padding: 2rem;
    }

    .terms-content {
        color: #CCCCCC;
        line-height: 1.6;
    }

    .terms-content h3 {
        color: #FFD700;
        margin-bottom: 1.5rem;
        text-align: center;
    }

    .terms-content h4 {
        color: #FFD700;
        margin: 1.5rem 0 0.5rem 0;
        font-size: 1.1rem;
    }

    .terms-content p {
        margin-bottom: 1rem;
    }

    .terms-content ul {
        margin-left: 1.5rem;
        margin-bottom: 1rem;
    }

    .terms-note {
        background: rgba(255, 215, 0, 0.1);
        padding: 1rem;
        border-radius: 8px;
        border-left: 4px solid #FFD700;
        margin-top: 2rem;
        font-weight: 600;
    }

    .modal-footer {
        padding: 1.5rem 2rem;
        border-top: 1px solid #333;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 0 0 16px 16px;
    }

    .accept-btn {
        margin: 0;
        background: #4CAF50;
    }

    .accept-btn:hover {
        color: white;
        background: #45a049;
    }

    .accept-btn:after {
        background: #2E7D32;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .register-container {
            padding: 1rem;
        }

        .register-card {
            padding: 2rem 1.5rem;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            font-size: 1.8rem;
        }

        .logo-container h1 {
            font-size: 1.8rem;
        }

        .modal-content {
            width: 95%;
            margin: 10% auto;
        }

        .modal-header, .modal-body, .modal-footer {
            padding: 1rem 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .register-card {
            padding: 1.5rem 1rem;
        }

        .form-section {
            padding: 1rem;
        }

        .logo-container h1 {
            font-size: 1.6rem;
        }

        .register-subtitle {
            font-size: 0.9rem;
        }

        .modal-content {
            margin: 5% auto;
            width: 98%;
        }
    }
</style>

<script>
// Toggle password visibility
function togglePassword(fieldId) {
    const passwordInput = document.getElementById(fieldId);
    const toggleIcon = passwordInput.nextElementSibling.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.className = 'fas fa-eye-slash';
    } else {
        passwordInput.type = 'password';
        toggleIcon.className = 'fas fa-eye';
    }
}

// Modal de términos y condiciones
function showTermsModal() {
    const modal = document.getElementById('termsModal');
    modal.style.display = 'block';
}

function closeTermsModal() {
    const modal = document.getElementById('termsModal');
    modal.style.display = 'none';
}

function acceptTerms() {
    const termsCheckbox = document.getElementById('terms');
    termsCheckbox.checked = true;
    closeTermsModal();
}

// Cerrar modal al hacer clic fuera del contenido
window.onclick = function(event) {
    const modal = document.getElementById('termsModal');
    if (event.target === modal) {
        closeTermsModal();
    }
}

// Auto-focus en el primer campo
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('first_name').focus();
});

// Validación del formulario
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const terms = document.getElementById('terms').checked;
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Las contraseñas no coinciden');
        return false;
    }
    
    if (password.length < 6) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 6 caracteres');
        return false;
    }
    
    if (!terms) {
        e.preventDefault();
        alert('Debes aceptar los términos y condiciones');
        return false;
    }
});
</script>

<?php include APP . '/views/layouts/footer.php'; ?>