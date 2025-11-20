<?php include APP . '/views/layouts/header.php'; ?>

<div class="teachers-management-container">
    <!-- Header de Gestión -->
    <section class="management-header">
        <div class="header-content">
            <div class="header-main">
                <h1 class="page-title">
                    <i class="fas fa-user-edit"></i>
                    Editar Estudiante
                </h1>
                <p class="page-subtitle">Actualiza la información del estudiante</p>
            </div>
            <div class="header-actions">
                <a href="<?php echo BASE_URL; ?>admin/students" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Volver a Estudiantes
                </a>
            </div>
        </div>
    </section>

    <!-- Formulario de Edición -->
    <section class="form-section">
        <div class="section-container">
            <div class="form-container">
                <form id="editStudentForm" action="<?php echo BASE_URL; ?>admin/students/update/<?= $student['id'] ?>" method="POST" enctype="multipart/form-data">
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
                                               value="<?= htmlspecialchars($student['ci'] ?? '') ?>"
                                               pattern="[0-9]{6,10}" title="La cédula debe contener solo números (6-10 dígitos)">
                                        <div class="form-error" id="ci_error"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="first_name" class="form-label">
                                            <i class="fas fa-signature"></i>
                                            Nombre *
                                        </label>
                                        <input type="text" id="first_name" name="first_name" class="form-input" required
                                               value="<?= htmlspecialchars($student['first_name'] ?? '') ?>">
                                        <div class="form-error" id="first_name_error"></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="last_name" class="form-label">
                                            <i class="fas fa-signature"></i>
                                            Apellido *
                                        </label>
                                        <input type="text" id="last_name" name="last_name" class="form-input" required
                                               value="<?= htmlspecialchars($student['last_name'] ?? '') ?>">
                                        <div class="form-error" id="last_name_error"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope"></i>
                                            Email *
                                        </label>
                                        <input type="email" id="email" name="email" class="form-input" required
                                               value="<?= htmlspecialchars($student['email'] ?? '') ?>">
                                        <div class="form-error" id="email_error"></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone"></i>
                                            Teléfono
                                        </label>
                                        <input type="tel" id="phone" name="phone" class="form-input"
                                               value="<?= htmlspecialchars($student['phone'] ?? '') ?>">
                                        <div class="form-error" id="phone_error"></div>
                                    </div>
                                    <div class="form-group">
                                        <label for="birth_date" class="form-label">
                                            <i class="fas fa-calendar-alt"></i>
                                            Fecha de Nacimiento
                                        </label>
                                        <input type="date" id="birth_date" name="birth_date" class="form-input"
                                               value="<?= htmlspecialchars($student['birth_date'] ?? '') ?>">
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
                                            <option value="male" <?= ($student['gender'] ?? '') == 'male' ? 'selected' : '' ?>>Masculino</option>
                                            <option value="female" <?= ($student['gender'] ?? '') == 'female' ? 'selected' : '' ?>>Femenino</option>
                                            <option value="other" <?= ($student['gender'] ?? '') == 'other' ? 'selected' : '' ?>>Otro</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="address" class="form-label">
                                            <i class="fas fa-map-marker-alt"></i>
                                            Dirección
                                        </label>
                                        <input type="text" id="address" name="address" class="form-input" 
                                               placeholder="Dirección completa"
                                               value="<?= htmlspecialchars($student['address'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información Académica -->
                        <div class="form-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-graduation-cap"></i>
                                    Información Académica
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="emergency_contact" class="form-label">
                                            <i class="fas fa-phone-alt"></i>
                                            Contacto de Emergencia
                                        </label>
                                        <input type="text" id="emergency_contact" name="emergency_contact" class="form-input"
                                               placeholder="Nombre y teléfono"
                                               value="<?= htmlspecialchars($student['emergency_contact'] ?? '') ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="medical_conditions" class="form-label">
                                            <i class="fas fa-heartbeat"></i>
                                            Condiciones Médicas
                                        </label>
                                        <input type="text" id="medical_conditions" name="medical_conditions" class="form-input"
                                               placeholder="Alergias, condiciones especiales..."
                                               value="<?= htmlspecialchars($student['medical_conditions'] ?? '') ?>">
                                    </div>
                                </div>

                                <div class="form-group full-width">
                                    <label for="notes" class="form-label">
                                        <i class="fas fa-sticky-note"></i>
                                        Notas Adicionales
                                    </label>
                                    <textarea id="notes" name="notes" class="form-textarea" 
                                              rows="4" placeholder="Observaciones adicionales sobre el estudiante..."><?= htmlspecialchars($student['notes'] ?? '') ?></textarea>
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
                                            <option value="active" <?= ($student['status'] ?? '') == 'active' ? 'selected' : '' ?>>Activo</option>
                                            <option value="inactive" <?= ($student['status'] ?? '') == 'inactive' ? 'selected' : '' ?>>Inactivo</option>
                                            <option value="suspended" <?= ($student['status'] ?? '') == 'suspended' ? 'selected' : '' ?>>Suspendido</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="join_date" class="form-label">
                                            <i class="fas fa-calendar-plus"></i>
                                            Fecha de Ingreso
                                        </label>
                                        <input type="date" id="join_date" name="join_date" class="form-input" 
                                               value="<?= htmlspecialchars($student['join_date'] ?? date('Y-m-d')) ?>">
                                    </div>
                                </div>

                                <div class="form-group full-width">
                                    <label class="form-label">
                                        <i class="fas fa-fist-raised"></i>
                                        Disciplinas Inscritas
                                    </label>
                                    <div class="checkbox-grid">
                                        <?php foreach ($disciplines as $discipline): ?>
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="disciplines[]" value="<?= $discipline['id'] ?>" 
                                                    <?= in_array($discipline['id'], $studentDisciplines ?? []) ? 'checked' : '' ?>>
                                                <span class="checkmark"></span>
                                                <?= htmlspecialchars($discipline['name']) ?>
                                            </label>
                                        <?php endforeach; ?>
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
                                        <?php if (!empty($student['photo'])): ?>
                                            <div class="current-photo">
                                                <p>Foto actual:</p>
                                                <img src="<?= BASE_URL . 'uploads/students/' . htmlspecialchars($student['photo']) ?>" 
                                                     alt="Foto actual" class="current-photo-img">
                                            </div>
                                        <?php endif; ?>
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
                            Actualizar Estudiante
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<style>
    /* Estilos del formulario (igual que create pero con foto actual) */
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

    .form-select option {
        background: #FFFFFF;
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

    /* Checkbox Grid */
    .checkbox-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 0.5rem;
    }

    .checkbox-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        color: #CCCCCC;
        transition: color 0.3s ease;
    }

    .checkbox-item:hover {
        color: #FFFFFF;
    }

    .checkbox-item input[type="checkbox"] {
        display: none;
    }

    .checkmark {
        width: 20px;
        height: 20px;
        border: 2px solid #333;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .checkbox-item input[type="checkbox"]:checked + .checkmark {
        background: #D4AF37;
        border-color: #D4AF37;
    }

    .checkbox-item input[type="checkbox"]:checked + .checkmark::after {
        content: '✓';
        color: #1A1A1A;
        font-weight: bold;
        font-size: 0.8rem;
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

    .current-photo {
        margin-top: 1rem;
        text-align: center;
    }

    .current-photo p {
        color: #CCCCCC;
        margin-bottom: 0.5rem;
    }

    .current-photo-img {
        max-width: 150px;
        max-height: 150px;
        border-radius: 10px;
        border: 2px solid #D4AF37;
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

        .checkbox-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-card .card-body {
            padding: 1.5rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('editStudentForm');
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

            if (!isValid) {
                e.preventDefault();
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
                } else {
                    clearError(this, errorElement);
                }
            });

            input.addEventListener('input', function() {
                const errorElement = document.getElementById(this.id + '_error');
                clearError(this, errorElement);
            });
        });

        // CI real-time validation (solo números)
        const ciField = document.getElementById('ci');
        ciField.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });
</script>

<?php include APP . '/views/layouts/footer.php'; ?>