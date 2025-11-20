<?php include APP . '/views/layouts/header.php'; ?>

<div class="student-create-container">
    <!-- Header del Formulario -->
    <section class="form-header-section">
        <div class="header-container">
            <div class="header-content">
                <div class="back-navigation">
                    <a href="<?php echo BASE_URL; ?>admin/students" class="back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Volver a Estudiantes
                    </a>
                </div>
                <div class="header-main">
                    <h1 class="page-title">
                        <i class="fas fa-user-plus"></i>
                        Registrar Nuevo Estudiante
                    </h1>
                    <p class="page-subtitle">Completa la información para agregar un nuevo estudiante al sistema</p>
                </div>
                <div class="header-progress">
                    <div class="progress-steps">
                        <div class="step active" data-step="1">
                            <div class="step-number">1</div>
                            <span>Información Personal</span>
                        </div>
                        <div class="step" data-step="2">
                            <div class="step-number">2</div>
                            <span>Contacto & Seguridad</span>
                        </div>
                        <div class="step" data-step="3">
                            <div class="step-number">3</div>
                            <span>Confirmación</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulario Principal -->
    <section class="form-main-section">
        <div class="section-container">
            <div class="form-layout">
                <!-- Formulario -->
                <div class="form-container">
                    <form action="<?php echo BASE_URL; ?>admin/students/store" method="POST" id="studentForm" class="student-form">
                        <!-- Paso 1: Información Personal -->
                        <div class="form-step active" data-step="1">
                            <div class="step-header">
                                <div class="step-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="step-info">
                                    <h3>Información Personal</h3>
                                    <p>Datos básicos del estudiante</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="first_name" class="form-label">
                                        <i class="fas fa-signature"></i>
                                        Nombre *
                                    </label>
                                    <input type="text" id="first_name" name="first_name" required 
                                           placeholder="Ingresa el nombre">
                                    <div class="form-hint">Nombre legal del estudiante</div>
                                </div>

                                <div class="form-group">
                                    <label for="last_name" class="form-label">
                                        <i class="fas fa-signature"></i>
                                        Apellido *
                                    </label>
                                    <input type="text" id="last_name" name="last_name" required 
                                           placeholder="Ingresa el apellido">
                                    <div class="form-hint">Apellido legal del estudiante</div>
                                </div>

                                <div class="form-group">
                                    <label for="ci" class="form-label">
                                        <i class="fas fa-id-card"></i>
                                        Cédula de Identidad *
                                    </label>
                                    <input type="text" id="ci" name="ci" required 
                                           placeholder="Ej: 12345678">
                                    <div class="form-hint">Número de documento de identidad</div>
                                </div>

                                <div class="form-group">
                                    <label for="enrollment_date" class="form-label">
                                        <i class="fas fa-calendar-alt"></i>
                                        Fecha de Matrícula *
                                    </label>
                                    <input type="date" id="enrollment_date" name="enrollment_date" required>
                                    <div class="form-hint">Fecha de inicio en la academia</div>
                                </div>
                            </div>

                            <div class="step-actions">
                                <button type="button" class="btn-next" onclick="nextStep(2)">
                                    Siguiente
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Paso 2: Contacto & Seguridad -->
                        <div class="form-step" data-step="2">
                            <div class="step-header">
                                <div class="step-icon">
                                    <i class="fas fa-address-book"></i>
                                </div>
                                <div class="step-info">
                                    <h3>Contacto & Seguridad</h3>
                                    <p>Información de contacto y credenciales</p>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope"></i>
                                        Email *
                                    </label>
                                    <input type="email" id="email" name="email" required 
                                           placeholder="estudiante@ejemplo.com">
                                    <div class="form-hint">Será usado para el acceso al sistema</div>
                                </div>

                                <div class="form-group">
                                    <label for="phone" class="form-label">
                                        <i class="fas fa-phone"></i>
                                        Teléfono
                                    </label>
                                    <input type="tel" id="phone" name="phone" 
                                           placeholder="+591 700 000 000">
                                    <div class="form-hint">Número de contacto personal</div>
                                </div>

                                <div class="form-group">
                                    <label for="emergency_contact" class="form-label">
                                        <i class="fas fa-phone-alt"></i>
                                        Contacto de Emergencia
                                    </label>
                                    <input type="text" id="emergency_contact" name="emergency_contact" 
                                           placeholder="Nombre y teléfono de contacto">
                                    <div class="form-hint">Persona a contactar en caso de emergencia</div>
                                </div>

                                <div class="form-group">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock"></i>
                                        Contraseña Temporal *
                                    </label>
                                    <div class="password-input-group">
                                        <input type="password" id="password" name="password" required 
                                               placeholder="Contraseña temporal">
                                        <button type="button" class="password-toggle" onclick="togglePassword()">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-hint">El estudiante podrá cambiarla después</div>
                                </div>
                            </div>

                            <div class="step-actions">
                                <button type="button" class="btn-prev" onclick="prevStep(1)">
                                    <i class="fas fa-arrow-left"></i>
                                    Anterior
                                </button>
                                <button type="button" class="btn-next" onclick="nextStep(3)">
                                    Siguiente
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Paso 3: Información Adicional & Confirmación -->
                        <div class="form-step" data-step="3">
                            <div class="step-header">
                                <div class="step-icon">
                                    <i class="fas fa-file-medical"></i>
                                </div>
                                <div class="step-info">
                                    <h3>Información Adicional</h3>
                                    <p>Datos médicos y experiencia</p>
                                </div>
                            </div>

                            <div class="form-grid full-width">
                                <div class="form-group">
                                    <label for="experience" class="form-label">
                                        <i class="fas fa-fist-raised"></i>
                                        Experiencia Previa en Artes Marciales
                                    </label>
                                    <textarea id="experience" name="experience" rows="4" 
                                              placeholder="Describe la experiencia previa del estudiante en artes marciales, disciplinas practicadas, años de experiencia, etc."></textarea>
                                    <div class="form-hint">Opcional - Ayuda para ubicar al estudiante en el nivel adecuado</div>
                                </div>

                                <div class="form-group">
                                    <label for="medical_conditions" class="form-label">
                                        <i class="fas fa-heartbeat"></i>
                                        Condiciones Médicas
                                    </label>
                                    <textarea id="medical_conditions" name="medical_conditions" rows="3" 
                                              placeholder="Alergias, condiciones médicas, lesiones previas, medicamentos, etc."></textarea>
                                    <div class="form-hint">Opcional - Información importante para la seguridad durante el entrenamiento</div>
                                </div>
                            </div>

                            <div class="confirmation-section">
                                <div class="confirmation-card">
                                    <h4>Resumen del Registro</h4>
                                    <div class="confirmation-details">
                                        <div class="detail-row">
                                            <span class="detail-label">Nombre completo:</span>
                                            <span id="confirmName" class="detail-value">-</span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Cédula:</span>
                                            <span id="confirmCI" class="detail-value">-</span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Email:</span>
                                            <span id="confirmEmail" class="detail-value">-</span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Fecha matrícula:</span>
                                            <span id="confirmDate" class="detail-value">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="step-actions">
                                <button type="button" class="btn-prev" onclick="prevStep(2)">
                                    <i class="fas fa-arrow-left"></i>
                                    Anterior
                                </button>
                                <button type="submit" class="btn-submit">
                                    <i class="fas fa-check"></i>
                                    Registrar Estudiante
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Panel Lateral de Ayuda -->
                <div class="sidebar-help">
                    <div class="help-card">
                        <div class="help-header">
                            <i class="fas fa-info-circle"></i>
                            <h4>Guía de Registro</h4>
                        </div>
                        <div class="help-content">
                            <div class="help-item">
                                <div class="help-icon">
                                    <i class="fas fa-user-check"></i>
                                </div>
                                <div class="help-text">
                                    <strong>Información Verificada</strong>
                                    <p>Asegúrate de que todos los datos sean correctos y verificados.</p>
                                </div>
                            </div>
                            <div class="help-item">
                                <div class="help-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <div class="help-text">
                                    <strong>Seguridad de Datos</strong>
                                    <p>La información médica es confidencial y solo para uso interno.</p>
                                </div>
                            </div>
                            <div class="help-item">
                                <div class="help-icon">
                                    <i class="fas fa-envelope-open-text"></i>
                                </div>
                                <div class="help-text">
                                    <strong>Comunicación</strong>
                                    <p>El email será usado para notificaciones del sistema.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="requirements-card">
                        <h5>Requisitos</h5>
                        <ul class="requirements-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Cédula de identidad válida</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Email personal activo</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Fecha de matrícula actual</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Contraseña temporal segura</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    /* === ESTILOS FORMULARIO DE REGISTRO === */
    .student-create-container {
        background: linear-gradient(135deg, #0A0A0A 0%, #1A1A1A 100%);
        color: #FFFFFF;
        min-height: 100vh;
    }

    /* Header Section */
    .form-header-section {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.9) 0%, rgba(90, 0, 0, 0.8) 100%);
        padding: 2rem 0 1rem;
        border-bottom: 3px solid #D4AF37;
    }

    .header-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .back-navigation {
        margin-bottom: 1rem;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #D4AF37;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .back-btn:hover {
        transform: translateX(-3px);
    }

    .header-main {
        text-align: center;
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #D4AF37;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
    }

    .page-subtitle {
        color: #CCCCCC;
        font-size: 1.1rem;
        margin: 0;
    }

    /* Progress Steps */
    .progress-steps {
        display: flex;
        justify-content: center;
        gap: 2rem;
    }

    .step {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        opacity: 0.5;
        transition: all 0.3s ease;
    }

    .step.active {
        opacity: 1;
    }

    .step-number {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid #D4AF37;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #D4AF37;
    }

    .step.active .step-number {
        background: #D4AF37;
        color: #1A1A1A;
    }

    .step span {
        font-weight: 600;
        color: #FFFFFF;
    }

    /* Main Section */
    .form-main-section {
        padding: 3rem 0;
    }

    .section-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .form-layout {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 2rem;
        align-items: start;
    }

    /* Form Container */
    .form-container {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 20px;
        border: 1px solid #333;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .form-step {
        display: none;
    }

    .form-step.active {
        display: block;
    }

    .step-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #333;
    }

    .step-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #8B0000, #5A0000);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #D4AF37;
    }

    .step-info h3 {
        color: #D4AF37;
        font-size: 1.5rem;
        margin-bottom: 0.25rem;
        font-weight: 700;
    }

    .step-info p {
        color: #CCCCCC;
        margin: 0;
    }

    /* Form Grid */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .form-grid.full-width {
        grid-template-columns: 1fr;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #D4AF37;
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    .form-label i {
        width: 16px;
        text-align: center;
    }

    input, textarea {
        width: 100%;
        padding: 1rem 1.25rem;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid #333;
        border-radius: 10px;
        color: #FFFFFF;
        font-size: 1rem;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    input:focus, textarea:focus {
        outline: none;
        border-color: #D4AF37;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    }

    input::placeholder, textarea::placeholder {
        color: #888;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-hint {
        color: #888;
        font-size: 0.85rem;
        margin-top: 0.5rem;
        font-style: italic;
    }

    /* Password Input Group */
    .password-input-group {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #888;
        cursor: pointer;
        padding: 0.5rem;
        transition: color 0.3s ease;
    }

    .password-toggle:hover {
        color: #D4AF37;
    }

    /* Step Actions */
    .step-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #333;
    }

    .btn-prev, .btn-next, .btn-submit {
        padding: 1rem 2rem;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-prev {
        background: rgba(255, 255, 255, 0.1);
        color: #FFFFFF;
        border: 1px solid #333;
    }

    .btn-next, .btn-submit {
        background: linear-gradient(135deg, #8B0000, #5A0000);
        color: #FFFFFF;
    }

    .btn-submit {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
    }

    .btn-prev:hover, .btn-next:hover, .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    /* Confirmation Section */
    .confirmation-section {
        margin: 2rem 0;
    }

    .confirmation-card {
        background: rgba(139, 0, 0, 0.1);
        border: 1px solid rgba(139, 0, 0, 0.3);
        border-radius: 15px;
        padding: 1.5rem;
    }

    .confirmation-card h4 {
        color: #D4AF37;
        margin-bottom: 1rem;
        font-size: 1.2rem;
    }

    .confirmation-details {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: #CCCCCC;
        font-weight: 500;
    }

    .detail-value {
        color: #FFFFFF;
        font-weight: 600;
    }

    /* Sidebar Help */
    .sidebar-help {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .help-card, .requirements-card {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 15px;
        border: 1px solid #333;
        padding: 1.5rem;
    }

    .help-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .help-header i {
        color: #D4AF37;
        font-size: 1.2rem;
    }

    .help-header h4 {
        color: #D4AF37;
        margin: 0;
        font-size: 1.1rem;
    }

    .help-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #333;
    }

    .help-item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }

    .help-icon {
        width: 40px;
        height: 40px;
        background: rgba(139, 0, 0, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #D4AF37;
        flex-shrink: 0;
    }

    .help-text strong {
        color: #D4AF37;
        display: block;
        margin-bottom: 0.25rem;
    }

    .help-text p {
        color: #CCCCCC;
        font-size: 0.9rem;
        margin: 0;
        line-height: 1.4;
    }

    .requirements-card h5 {
        color: #D4AF37;
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }

    .requirements-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .requirements-list li {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        color: #CCCCCC;
        font-size: 0.9rem;
    }

    .requirements-list li:last-child {
        margin-bottom: 0;
    }

    .requirements-list i {
        color: #00D4AA;
    }

    /* Responsive */
    @media (max-width: 968px) {
        .form-layout {
            grid-template-columns: 1fr;
        }

        .progress-steps {
            flex-direction: column;
            gap: 1rem;
            align-items: center;
        }

        .step {
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .form-header-section {
            padding: 1.5rem 0;
        }

        .header-container {
            padding: 0 1rem;
        }

        .page-title {
            font-size: 1.8rem;
        }

        .section-container {
            padding: 0 1rem;
        }

        .form-container {
            padding: 1.5rem;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .step-actions {
            flex-direction: column;
            gap: 1rem;
        }

        .btn-prev, .btn-next, .btn-submit {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    let currentStep = 1;

    function showStep(step) {
        // Ocultar todos los pasos
        document.querySelectorAll('.form-step').forEach(formStep => {
            formStep.classList.remove('active');
        });

        // Mostrar paso actual
        document.querySelector(`.form-step[data-step="${step}"]`).classList.add('active');

        // Actualizar progreso
        document.querySelectorAll('.step').forEach(stepEl => {
            stepEl.classList.remove('active');
        });
        document.querySelector(`.step[data-step="${step}"]`).classList.add('active');

        // Actualizar confirmación en el paso 3
        if (step === 3) {
            updateConfirmation();
        }
    }

    function nextStep(next) {
        if (validateStep(currentStep)) {
            currentStep = next;
            showStep(currentStep);
        }
    }

    function prevStep(prev) {
        currentStep = prev;
        showStep(currentStep);
    }

    function validateStep(step) {
        const stepElement = document.querySelector(`.form-step[data-step="${step}"]`);
        const inputs = stepElement.querySelectorAll('input[required], textarea[required]');
        
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.style.borderColor = '#EF4444';
                isValid = false;
            } else {
                input.style.borderColor = '#333';
            }
        });

        if (!isValid) {
            alert('Por favor, completa todos los campos requeridos antes de continuar.');
        }

        return isValid;
    }

    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.querySelector('.password-toggle i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleButton.classList.remove('fa-eye');
            toggleButton.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleButton.classList.remove('fa-eye-slash');
            toggleButton.classList.add('fa-eye');
        }
    }

    function updateConfirmation() {
        document.getElementById('confirmName').textContent = 
            `${document.getElementById('first_name').value} ${document.getElementById('last_name').value}`;
        document.getElementById('confirmCI').textContent = document.getElementById('ci').value;
        document.getElementById('confirmEmail').textContent = document.getElementById('email').value;
        document.getElementById('confirmDate').textContent = document.getElementById('enrollment_date').value;
    }

    // Inicializar fecha actual como fecha de matrícula
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('enrollment_date').value = today;
        
        // Mostrar primer paso
        showStep(1);
    });

    // Validación del formulario antes de enviar
    document.getElementById('studentForm').addEventListener('submit', function(e) {
        if (!validateStep(3)) {
            e.preventDefault();
            alert('Por favor, completa todos los campos requeridos antes de enviar el formulario.');
        }
    });
</script>

<?php include APP . '/views/layouts/footer.php'; ?>