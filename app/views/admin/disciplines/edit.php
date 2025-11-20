<?php include APP . '/views/layouts/header.php'; ?>

<div class="teachers-management-container">
    <!-- Header de Gestión -->
    <section class="management-header">
        <div class="header-content">
            <div class="header-main">
                <h1 class="page-title">
                    <i class="fas fa-edit"></i>
                    Editar Disciplina
                </h1>
                <p class="page-subtitle">Modifica los datos de la disciplina <?= htmlspecialchars($discipline['name'] ?? '') ?></p>
            </div>
            <div class="header-actions">
                <a href="<?= BASE_URL ?>admin/disciplines" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Volver
                </a>
            </div>
        </div>
    </section>

    <!-- Formulario de Edición -->
    <section class="form-section">
        <div class="form-container">
            <form action="<?= BASE_URL ?>admin/disciplines/update/<?= $discipline['id'] ?? '' ?>" method="POST" class="discipline-form">
                <div class="form-grid">
                    <!-- Información Básica -->
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="fas fa-fist-raised"></i>
                            Nombre de la Disciplina *
                        </label>
                        <input type="text" id="name" name="name" class="form-input" 
                               value="<?= htmlspecialchars($discipline['name'] ?? '') ?>" 
                               required placeholder="Ej: Karate, Judo, Taekwondo...">
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">
                            <i class="fas fa-file-alt"></i>
                            Descripción
                        </label>
                        <textarea id="description" name="description" class="form-textarea" 
                                  rows="4" placeholder="Describe la disciplina..."><?= htmlspecialchars($discipline['description'] ?? '') ?></textarea>
                    </div>

                    <!-- Precios y Estado -->
                    <div class="form-group">
                        <label for="price" class="form-label">
                            <i class="fas fa-money-bill-wave"></i>
                            Precio Mensual (Bs) *
                        </label>
                        <input type="number" id="price" name="price" class="form-input" 
                               step="0.01" min="0" value="<?= $discipline['price'] ?? 0 ?>" 
                               required placeholder="0.00">
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">
                            <i class="fas fa-circle"></i>
                            Estado *
                        </label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="active" <?= ($discipline['status'] ?? '') == 'active' ? 'selected' : '' ?>>Activa</option>
                            <option value="inactive" <?= ($discipline['status'] ?? '') == 'inactive' ? 'selected' : '' ?>>Inactiva</option>
                        </select>
                    </div>

                    <!-- Horarios -->
                    <div class="form-group full-width">
                        <label for="schedule" class="form-label">
                            <i class="fas fa-clock"></i>
                            Horarios
                        </label>
                        <textarea id="schedule" name="schedule" class="form-textarea" 
                                  rows="3" placeholder="Ej: Lunes y Miércoles 18:00-20:00, Martes y Jueves 19:00-21:00..."><?= htmlspecialchars($discipline['schedule'] ?? '') ?></textarea>
                    </div>

                    <!-- Imagen (opcional) -->
                    <div class="form-group full-width">
                        <label for="image" class="form-label">
                            <i class="fas fa-image"></i>
                            URL de la Imagen
                        </label>
                        <input type="url" id="image" name="image" class="form-input" 
                               value="<?= htmlspecialchars($discipline['image'] ?? '') ?>" 
                               placeholder="https://ejemplo.com/imagen.jpg">
                        <?php if (!empty($discipline['image'])): ?>
                            <div class="image-preview">
                                <img src="<?= htmlspecialchars($discipline['image']) ?>" alt="Vista previa" class="preview-img">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="history.back()">
                        <i class="fas fa-times"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i>
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>

<style>
    /* Estilos para el formulario de edición - CORREGIDOS */
    .form-section {
        padding: 2rem;
    }

    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: linear-gradient(145deg, #1e1e1e, #2a2a2a);
        border-radius: 20px;
        border: 2px solid #444;
        padding: 2rem;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
    }

    .discipline-form {
        width: 100%;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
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

    .form-input, .form-textarea, .form-select {
        padding: 1rem;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid #444;
        border-radius: 12px;
        color: #FFFFFF;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-input:focus, .form-textarea:focus, .form-select:focus {
        outline: none;
        border-color: #FFD700;
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 0 20px rgba(255, 215, 0, 0.2);
    }

    /* CORRECCIÓN: Texto negro para las opciones del select */
    .form-select option {
        background: #FFFFFF;
        color: #000000 !important;
        padding: 10px;
    }

    /* Para asegurar que el texto sea visible en todos los navegadores */
    .form-select {
        color: #FFFFFF;
    }

    .form-select option:checked {
        background: #FFD700;
        color: #000000 !important;
    }

    .form-select option:hover {
        background: #FFD700;
        color: #000000 !important;
    }

    .form-textarea {
        resize: vertical;
        min-height: 100px;
    }

    .image-preview {
        margin-top: 1rem;
        text-align: center;
    }

    .preview-img {
        max-width: 200px;
        max-height: 150px;
        border-radius: 10px;
        border: 2px solid #FFD700;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        padding-top: 2rem;
        border-top: 1px solid #444;
    }

    .btn-cancel {
        padding: 0.8rem 1.5rem;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid #555;
        border-radius: 10px;
        color: #FFFFFF;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-cancel:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .form-container {
            padding: 1.5rem;
            margin: 0 1rem;
        }
        
        .form-actions {
            flex-direction: column;
        }
    }
</style>

<script>
    // Vista previa de imagen en tiempo real
    document.getElementById('image').addEventListener('input', function(e) {
        const preview = document.querySelector('.image-preview');
        const img = document.querySelector('.preview-img');
        const url = e.target.value;
        
        if (url && isValidUrl(url)) {
            if (!preview) {
                const imagePreview = document.createElement('div');
                imagePreview.className = 'image-preview';
                imagePreview.innerHTML = `<img src="${url}" alt="Vista previa" class="preview-img" onerror="this.style.display='none'">`;
                e.target.parentNode.appendChild(imagePreview);
            } else {
                img.src = url;
                img.style.display = 'block';
            }
        } else if (preview && img) {
            img.style.display = 'none';
        }
    });

    function isValidUrl(string) {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    }

    // Validación del formulario
    document.querySelector('.discipline-form').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const price = document.getElementById('price').value;
        
        if (!name) {
            e.preventDefault();
            alert('El nombre de la disciplina es obligatorio');
            return;
        }
        
        if (price < 0) {
            e.preventDefault();
            alert('El precio no puede ser negativo');
            return;
        }
    });
</script>

<?php include APP . '/views/layouts/footer.php'; ?>