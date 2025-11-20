<?php include APP . '/views/layouts/header.php'; ?>

<div class="teachers-management-container">
    <!-- Header de Gestión -->
    <section class="management-header">
        <div class="header-content">
            <div class="header-main">
                <h1 class="page-title">
                    <i class="fas fa-user-plus"></i>
                    Nuevo Maestro
                </h1>
                <p class="page-subtitle">Registra un nuevo instructor en la academia</p>
            </div>
            <div class="header-actions">
                <a href="<?php echo BASE_URL; ?>admin/teachers" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Volver a Maestros
                </a>
            </div>
        </div>
    </section>

    <!-- Formulario de Creación -->
    <section class="form-section">
        <div class="section-container">
            <div class="form-container">
                <form id="createTeacherForm" action="<?php echo BASE_URL; ?>admin/teachers/store" method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <!-- Información Personal -->
                        <div class="form-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-user"></i>
                                    Información Personal
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="ci" class="form-label">
                                            <i class="fas fa-id-card"></i>
                                            Cédula de Identidad *
                                        </label>
                                        <input type="text" id="ci" name="ci" class="form-input" required 
                                               pattern="[0-9]{6,10}" title="La cédula debe contener solo números (6-10 dígitos)">
                                        <div class="form-error" id="ci_error"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="first_name" class="form-label">
                                            <i class="fas fa-signature"></i>
                                            Nombre *
                                        </label>
                                        <input type="text" id="first_name" name="first_name" class="form-input" required>
                                        <div class="form-error" id="first_name_error"></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="last_name" class="form-label">
                                            <i class="fas fa-signature"></i>
                                            Apellido *
                                        </label>
                                        <input type="text" id="last_name" name="last_name" class="form-input" required>
                                        <div class="form-error" id="last_name_error"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope"></i>
                                            Email *
                                        </label>
                                        <input type="email" id="email" name="email" class="form-input" required>
                                        <div class="form-error" id="email_error"></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone"></i>
                                            Teléfono
                                        </label>
                                        <input type="tel" id="phone" name="phone" class="form-input">
                                        <div class="form-error" id="phone_error"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="birth_date" class="form-label">
                                            <i class="fas fa-calendar-alt"></i>
                                            Fecha de Nacimiento
                                        </label>
                                        <input type="date" id="birth_date" name="birth_date" class="form-input">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="gender" class="form-label">
                                            <i class="fas fa-venus-mars"></i>
                                            Género
                                        </label>
                                        <select id="gender" name="gender" class="form-select">
                                            <option value="">Seleccionar</option>
                                            <option value="male">Masculino</option>
                                            <option value="female">Femenino</option>
                                            <option value="other">Otro</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="address" class="form-label">
                                            <i class="fas fa-map-marker-alt"></i>
                                            Dirección
                                        </label>
                                        <input type="text" id="address" name="address" class="form-input" 
                                               placeholder="Dirección completa">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="password" class="form-label">
                                            <i class="fas fa-lock"></i>
                                            Contraseña *
                                        </label>
                                        <input type="password" id="password" name="password" class="form-input" required 
                                               minlength="6" placeholder="Mínimo 6 caracteres">
                                        <div class="form-error" id="password_error"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="confirm_password" class="form-label">
                                            <i class="fas fa-lock"></i>
                                            Confirmar Contraseña *
                                        </label>
                                        <input type="password" id="confirm_password" name="confirm_password" class="form-input" required 
                                               placeholder="Repite la contraseña">
                                        <div class="form-error" id="confirm_password_error"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información Profesional -->
                        <div class="form-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-graduation-cap"></i>
                                    Información Profesional
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="specialty" class="form-label">
                                            <i class="fas fa-fist-raised"></i>
                                            Especialidad Principal *
                                        </label>
                                        <select id="specialty" name="specialty" class="form-select" required>
                                            <option value="">Seleccionar especialidad</option>
                                            <option value="Karate">Karate</option>
                                            <option value="Taekwondo">Taekwondo</option>
                                            <option value="Jiu-Jitsu">Jiu-Jitsu</option>
                                            <option value="Muay Thai">Muay Thai</option>
                                            <option value="Kung Fu">Kung Fu</option>
                                            <option value="Boxeo">Boxeo</option>
                                            <option value="Judo">Judo</option>
                                            <option value="Aikido">Aikido</option>
                                            <option value="Krav Maga">Krav Maga</option>
                                        </select>
                                        <div class="form-error" id="specialty_error"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="degree" class="form-label">
                                            <i class="fas fa-award"></i>
                                            Grado/Certificación
                                        </label>
                                        <input type="text" id="degree" name="degree" class="form-input" 
                                               placeholder="Ej: Cinturón Negro 3er Dan">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="experience" class="form-label">
                                            <i class="fas fa-star"></i>
                                            Años de Experiencia *
                                        </label>
                                        <input type="number" id="experience" name="experience" class="form-input" 
                                               min="0" max="50" required placeholder="Ej: 5">
                                        <div class="form-error" id="experience_error"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="hourly_rate" class="form-label">
                                            <i class="fas fa-money-bill-wave"></i>
                                            Tarifa por Hora ($)
                                        </label>
                                        <input type="number" id="hourly_rate" name="hourly_rate" class="form-input" 
                                               min="0" step="0.01" placeholder="0.00">
                                    </div>
                                </div>

                                <div class="form-group full-width">
                                    <label for="bio" class="form-label">
                                        <i class="fas fa-file-alt"></i>
                                        Biografía/Descripción
                                    </label>
                                    <textarea id="bio" name="bio" class="form-textarea" 
                                              rows="4" placeholder="Describe la experiencia y especialidades del maestro..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Configuración de Cuenta -->
                        <div class="form-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-cog"></i>
                                    Configuración de Cuenta
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="status" class="form-label">
                                            <i class="fas fa-circle"></i>
                                            Estado *
                                        </label>
                                        <select id="status" name="status" class="form-select" required>
                                            <option value="active">Activo</option>
                                            <option value="inactive">Inactivo</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="join_date" class="form-label">
                                            <i class="fas fa-calendar-plus"></i>
                                            Fecha de Ingreso
                                        </label>
                                        <input type="date" id="join_date" name="join_date" class="form-input" 
                                               value="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                </div>

                                <div class="form-group full-width">
                                    <label for="photo" class="form-label">
                                        <i class="fas fa-camera"></i>
                                        Foto de Perfil
                                    </label>
                                    <div class="file-upload-container">
                                        <input type="file" id="photo" name="photo" class="file-input" 
                                               accept="image/*">
                                        <div class="file-upload-area" id="fileUploadArea">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <p>Haz clic para subir una foto o arrastra y suelta</p>
                                            <span>PNG, JPG, JPEG (Max. 5MB)</span>
                                        </div>
                                        <div class="file-preview" id="filePreview"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones del Formulario -->
                    <div class="form-actions">
                        <button type="button" class="btn-cancel" onclick="window.history.back()">
                            <i class="fas fa-times"></i>
                            Cancelar
                        </button>
                        <button type="submit" class="btn-primary large">
                            <i class="fas fa-save"></i>
                            Crear Maestro
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<style>
    /* Estilos específicos para el formulario */
    .form-section {
        padding: 2rem;
    }

    .form-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .form-card {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 20px;
        border: 2px solid #333;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .form-card:hover {
        border-color: #8B0000;
        box-shadow: 0 10px 25px rgba(139, 0, 0, 0.2);
    }

    .form-card .card-header {
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #333;
        background: rgba(139, 0, 0, 0.1);
    }

    .card-title {
        color: #D4AF37;
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .form-card .card-body {
        padding: 2rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        color: #D4AF37;
        font-weight: 600;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
    }

    .form-input, .form-select, .form-textarea {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid #333;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        color: #FFFFFF;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none;
        border-color: #D4AF37;
        box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.2);
    }

    /* Estilos para los select con texto negro en las opciones */
    .form-select option {
        background: #FFFFFF;
        color: #000000 !important;
        padding: 10px;
    }

    .form-select {
        color: #FFFFFF;
    }

    .form-select:focus {
        color: #FFFFFF;
    }

    /* Forzar texto negro en las opciones del select */
    select.form-select option {
        background: #FFFFFF !important;
        color: #000000 !important;
        padding: 10px;
    }

    .form-textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-error {
        color: #EF4444;
        font-size: 0.8rem;
        margin-top: 0.5rem;
        display: none;
    }

    /* File Upload */
    .file-upload-container {
        margin-top: 0.5rem;
    }

    .file-input {
        display: none;
    }

    .file-upload-area {
        border: 2px dashed #333;
        border-radius: 10px;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.02);
    }

    .file-upload-area:hover {
        border-color: #D4AF37;
        background: rgba(212, 175, 55, 0.05);
    }

    .file-upload-area i {
        font-size: 2rem;
        color: #D4AF37;
        margin-bottom: 1rem;
    }

    .file-upload-area p {
        color: #CCCCCC;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .file-upload-area span {
        color: #888;
        font-size: 0.8rem;
    }

    .file-preview {
        margin-top: 1rem;
        display: none;
    }

    .file-preview img {
        max-width: 150px;
        max-height: 150px;
        border-radius: 10px;
        border: 2px solid #D4AF37;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        padding-top: 2rem;
        border-top: 1px solid #333;
    }

    .btn-cancel {
        background: rgba(255, 255, 255, 0.1);
        color: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-cancel:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    .btn-primary.large {
        padding: 0.75rem 2rem;
        font-size: 1.1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-section {
            padding: 1rem;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-card .card-body {
            padding: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .card-title {
            font-size: 1.1rem;
        }

        .form-label {
            font-size: 0.9rem;
        }

        .file-upload-area {
            padding: 1.5rem;
        }

        .file-upload-area p {
            font-size: 0.9rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('createTeacherForm');
        const fileInput = document.getElementById('photo');
        const fileUploadArea = document.getElementById('fileUploadArea');
        const filePreview = document.getElementById('filePreview');

        // File upload handling
        fileUploadArea.addEventListener('click', () => fileInput.click());
        
        fileUploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileUploadArea.style.borderColor = '#D4AF37';
            fileUploadArea.style.background = 'rgba(212, 175, 55, 0.1)';
        });

        fileUploadArea.addEventListener('dragleave', () => {
            fileUploadArea.style.borderColor = '#333';
            fileUploadArea.style.background = 'rgba(255, 255, 255, 0.02)';
        });

        fileUploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            fileUploadArea.style.borderColor = '#333';
            fileUploadArea.style.background = 'rgba(255, 255, 255, 0.02)';
            
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                handleFileSelect(e.dataTransfer.files[0]);
            }
        });

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length) {
                handleFileSelect(e.target.files[0]);
            }
        });

        function handleFileSelect(file) {
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    filePreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                    filePreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }

        // Form validation
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');

            requiredFields.forEach(field => {
                const errorElement = document.getElementById(field.id + '_error');
                if (!field.value.trim()) {
                    showError(field, errorElement, 'Este campo es requerido');
                    isValid = false;
                } else {
                    clearError(field, errorElement);
                }
            });

            // CI validation
            const ciField = document.getElementById('ci');
            const ciError = document.getElementById('ci_error');
            if (ciField.value && !/^\d{6,10}$/.test(ciField.value)) {
                showError(ciField, ciError, 'La cédula debe contener solo números (6-10 dígitos)');
                isValid = false;
            }

            // Email validation
            const emailField = document.getElementById('email');
            const emailError = document.getElementById('email_error');
            if (emailField.value && !isValidEmail(emailField.value)) {
                showError(emailField, emailError, 'Ingresa un email válido');
                isValid = false;
            }

            // Password validation
            const passwordField = document.getElementById('password');
            const confirmPasswordField = document.getElementById('confirm_password');
            const passwordError = document.getElementById('password_error');
            const confirmPasswordError = document.getElementById('confirm_password_error');

            if (passwordField.value.length < 6) {
                showError(passwordField, passwordError, 'La contraseña debe tener al menos 6 caracteres');
                isValid = false;
            }

            if (passwordField.value !== confirmPasswordField.value) {
                showError(confirmPasswordField, confirmPasswordError, 'Las contraseñas no coinciden');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                // Scroll to first error
                const firstError = form.querySelector('.form-error[style*="display: block"]');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        function showError(field, errorElement, message) {
            field.style.borderColor = '#EF4444';
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }

        function clearError(field, errorElement) {
            field.style.borderColor = '#333';
            errorElement.style.display = 'none';
        }

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Real-time validation
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                const errorElement = document.getElementById(this.id + '_error');
                
                if (this.hasAttribute('required') && !this.value.trim()) {
                    showError(this, errorElement, 'Este campo es requerido');
                } else if (this.id === 'ci' && this.value && !/^\d{6,10}$/.test(this.value)) {
                    showError(this, errorElement, 'La cédula debe contener solo números (6-10 dígitos)');
                } else if (this.type === 'email' && this.value && !isValidEmail(this.value)) {
                    showError(this, errorElement, 'Ingresa un email válido');
                } else if (this.id === 'password' && this.value && this.value.length < 6) {
                    showError(this, errorElement, 'La contraseña debe tener al menos 6 caracteres');
                } else if (this.id === 'confirm_password' && this.value !== document.getElementById('password').value) {
                    showError(this, errorElement, 'Las contraseñas no coinciden');
                } else {
                    clearError(this, errorElement);
                }
            });

            input.addEventListener('input', function() {
                const errorElement = document.getElementById(this.id + '_error');
                clearError(this, errorElement);
            });
        });

        // Confirm password real-time validation
        const confirmPasswordField = document.getElementById('confirm_password');
        const passwordField = document.getElementById('password');
        
        confirmPasswordField.addEventListener('input', function() {
            const errorElement = document.getElementById('confirm_password_error');
            if (this.value !== passwordField.value) {
                showError(this, errorElement, 'Las contraseñas no coinciden');
            } else {
                clearError(this, errorElement);
            }
        });

        // CI real-time validation (solo números)
        const ciField = document.getElementById('ci');
        ciField.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });
</script>

<?php include APP . '/views/layouts/footer.php'; ?>