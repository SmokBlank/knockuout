<?php include APP . '/views/layouts/header.php'; ?>

<div class="teachers-management-container">
    <!-- Header de Gestión -->
    <section class="management-header">
        <div class="header-content">
            <div class="header-main">
                <h1 class="page-title">
                    <i class="fas fa-user-edit"></i>
                    Editar Instructor
                </h1>
                <p class="page-subtitle">Modificar información del instructor</p>
            </div>
            <div class="header-actions">
                <a href="<?= BASE_URL ?>admin/teachers" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Volver a Instructores
                </a>
            </div>
        </div>
    </section>

    <!-- Formulario de Edición -->
    <section class="teachers-section">
        <div class="section-container">
            <div class="form-container">
                <form action="<?= BASE_URL ?>admin/teachers/update/<?= $teacher['id'] ?>" method="POST" class="teacher-form" enctype="multipart/form-data">
                    <div class="form-grid">
                        <!-- Información Básica -->
                        <div class="form-card">
                            <h3 class="card-title">
                                <i class="fas fa-user"></i>
                                Información Personal
                            </h3>
                            <div class="form-group">
                                <label for="first_name">Nombre *</label>
                                <input type="text" id="first_name" name="first_name" 
                                       value="<?= htmlspecialchars($teacher['first_name'] ?? '') ?>" 
                                       required>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Apellido *</label>
                                <input type="text" id="last_name" name="last_name" 
                                       value="<?= htmlspecialchars($teacher['last_name'] ?? '') ?>" 
                                       required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" 
                                       value="<?= htmlspecialchars($teacher['email'] ?? '') ?>" 
                                       required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Teléfono</label>
                                <input type="tel" id="phone" name="phone" 
                                       value="<?= htmlspecialchars($teacher['phone'] ?? '') ?>">
                            </div>
                        </div>

                        <!-- Información Adicional -->
                        <div class="form-card">
                            <h3 class="card-title">
                                <i class="fas fa-info-circle"></i>
                                Información Adicional
                            </h3>
                            <div class="form-group">
                                <label for="ci">Cédula de Identidad</label>
                                <input type="text" id="ci" name="ci" 
                                       value="<?= htmlspecialchars($teacher['ci'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="birth_date">Fecha de Nacimiento</label>
                                <input type="date" id="birth_date" name="birth_date" 
                                       value="<?= !empty($teacher['birth_date']) ? $teacher['birth_date'] : '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="gender">Género</label>
                                <select id="gender" name="gender">
                                    <option value="">Seleccionar</option>
                                    <option value="male" <?= ($teacher['gender'] ?? '') == 'male' ? 'selected' : '' ?>>Masculino</option>
                                    <option value="female" <?= ($teacher['gender'] ?? '') == 'female' ? 'selected' : '' ?>>Femenino</option>
                                    <option value="other" <?= ($teacher['gender'] ?? '') == 'other' ? 'selected' : '' ?>>Otro</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="address">Dirección</label>
                                <textarea id="address" name="address" rows="3"><?= htmlspecialchars($teacher['address'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <!-- Información Profesional -->
                        <div class="form-card">
                            <h3 class="card-title">
                                <i class="fas fa-briefcase"></i>
                                Información Profesional
                            </h3>
                            <div class="form-group">
                                <label for="specialty">Especialidad</label>
                                <input type="text" id="specialty" name="specialty" 
                                       value="<?= htmlspecialchars($teacher['specialty'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="experience">Años de Experiencia</label>
                                <input type="number" id="experience" name="experience" min="0" 
                                       value="<?= $teacher['experience'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="salary">Salario</label>
                                <input type="number" id="salary" name="salary" min="0" step="0.01" 
                                       value="<?= $teacher['salary'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="status">Estado</label>
                                <select id="status" name="status" required>
                                    <option value="active" <?= ($teacher['status'] ?? '') == 'active' ? 'selected' : '' ?>>Activo</option>
                                    <option value="inactive" <?= ($teacher['status'] ?? '') == 'inactive' ? 'selected' : '' ?>>Inactivo</option>
                                </select>
                            </div>
                        </div>

                        <!-- Foto y Observaciones -->
                        <div class="form-card">
                            <h3 class="card-title">
                                <i class="fas fa-camera"></i>
                                Foto y Observaciones
                            </h3>
                            <div class="form-group">
                                <label for="photo">Foto de Perfil</label>
                                <input type="file" id="photo" name="photo" accept="image/*">
                                <?php if (!empty($teacher['photo'])): ?>
                                    <div class="current-photo">
                                        <p>Foto actual:</p>
                                        <img src="<?= BASE_URL . 'uploads/teachers/' . htmlspecialchars($teacher['photo']) ?>" 
                                             alt="Foto actual" style="max-width: 100px; border-radius: 5px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label for="notes">Notas Adicionales</label>
                                <textarea id="notes" name="notes" rows="4"><?= htmlspecialchars($teacher['notes'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i>
                            Actualizar Instructor
                        </button>
                        <a href="<?= BASE_URL ?>admin/teachers" class="btn-secondary">
                            <i class="fas fa-times"></i>
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<style>
.form-container {
    max-width: 1200px;
    margin: 0 auto;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.form-card {
    background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
    border-radius: 15px;
    border: 2px solid #333;
    padding: 1.5rem;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    color: #D4AF37;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    background: #2A2A2A;
    border: 2px solid #333;
    border-radius: 8px;
    color: #FFFFFF;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #8B0000;
    outline: none;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    padding: 2rem 0;
}

.current-photo {
    margin-top: 0.5rem;
    padding: 0.5rem;
    background: #2A2A2A;
    border-radius: 5px;
}

.current-photo p {
    margin: 0 0 0.5rem 0;
    color: #888;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
    }
}
</style>

<?php include APP . '/views/layouts/footer.php'; ?>