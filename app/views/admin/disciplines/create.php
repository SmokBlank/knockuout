<?php include APP . '/views/layouts/header.php'; ?>

<div class="teachers-management-container">
    <!-- Header de Gestión -->
    <section class="management-header">
        <div class="header-content">
            <div class="header-main">
                <h1 class="page-title">
                    <i class="fas fa-plus-circle"></i>
                    Crear Nueva Disciplina
                </h1>
                <p class="page-subtitle">Agrega una nueva disciplina de artes marciales a la academia</p>
            </div>
            <div class="header-actions">
                <a href="<?php echo BASE_URL; ?>admin/disciplines" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Volver al Listado
                </a>
            </div>
        </div>
    </section>

    <!-- Contenido Principal -->
    <section class="form-content-section">
        <div class="form-container-large">
            <div class="form-grid-layout">
                <!-- Formulario Principal -->
                <div class="main-form-section">
                    <div class="form-card">
                        <div class="form-card-header">
                            <h3>
                                <i class="fas fa-edit"></i>
                                Información de la Disciplina
                            </h3>
                            <p class="form-subtitle">Completa los datos básicos de la nueva disciplina</p>
                        </div>
                        
                        <div class="form-card-body">
                            <!-- Mensajes de error -->
                            <?php if (isset($_SESSION['error'])): ?>
                                <div class="alert-message error-message">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <div class="alert-content">
                                        <strong>Error:</strong>
                                        <span><?= $_SESSION['error']; ?></span>
                                    </div>
                                    <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <?php unset($_SESSION['error']); ?>
                            <?php endif; ?>

                            <!-- Mensajes de éxito -->
                            <?php if (isset($_SESSION['success'])): ?>
                                <div class="alert-message success-message">
                                    <i class="fas fa-check-circle"></i>
                                    <div class="alert-content">
                                        <strong>Éxito:</strong>
                                        <span><?= $_SESSION['success']; ?></span>
                                    </div>
                                    <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <?php unset($_SESSION['success']); ?>
                            <?php endif; ?>

                            <form action="<?php echo BASE_URL; ?>admin/disciplines/store" method="POST" class="discipline-form" id="createDisciplineForm">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="name" class="form-label">
                                            <i class="fas fa-fist-raised"></i>
                                            Nombre de la Disciplina *
                                        </label>
                                        <input type="text" class="form-input" id="name" name="name" required 
                                               placeholder="Ej: Karate, Judo, Taekwondo">
                                        <div class="form-hint">Nombre único y descriptivo de la disciplina</div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="price" class="form-label">
                                            <i class="fas fa-money-bill-wave"></i>
                                            Precio Mensual (Bs) *
                                        </label>
                                        <input type="number" class="form-input" id="price" name="price" 
                                               step="0.01" min="0" required placeholder="0.00">
                                        <div class="form-hint">Establece 0 para disciplinas gratuitas</div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="description" class="form-label">
                                        <i class="fas fa-file-alt"></i>
                                        Descripción
                                    </label>
                                    <textarea class="form-textarea" id="description" name="description" rows="4" 
                                              placeholder="Describe la disciplina, sus beneficios, características, técnicas principales..."></textarea>
                                    <div class="form-hint">Esta descripción será visible para los estudiantes</div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="schedule" class="form-label">
                                        <i class="fas fa-clock"></i>
                                        Horarios
                                    </label>
                                    <textarea class="form-textarea" id="schedule" name="schedule" rows="3" 
                                              placeholder="Ej: 
• Lunes y Miércoles: 18:00 - 19:30
• Martes y Jueves: 19:00 - 20:30
• Sábados: 10:00 - 11:30"></textarea>
                                    <div class="form-hint">Especifica los días y horarios de clases</div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="status" class="form-label">
                                            <i class="fas fa-circle"></i>
                                            Estado *
                                        </label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="active">Activa - Disponible para inscripciones</option>
                                            <option value="inactive">Inactiva - No disponible temporalmente</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="image" class="form-label">
                                            <i class="fas fa-image"></i>
                                            URL de Imagen (Opcional)
                                        </label>
                                        <input type="url" class="form-input" id="image" name="image" 
                                               placeholder="https://ejemplo.com/imagen-disciplina.jpg">
                                        <div class="form-hint">URL de una imagen representativa</div>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="button" class="btn-cancel" onclick="confirmCancel()">
                                        <i class="fas fa-times"></i>
                                        Cancelar
                                    </button>
                                    <button type="submit" class="btn-primary">
                                        <i class="fas fa-save"></i>
                                        Crear Disciplina
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Panel de Información -->
                <div class="info-panel-section">
                    <div class="info-card">
                        <div class="info-card-header">
                            <h5>
                                <i class="fas fa-info-circle"></i>
                                Información Importante
                            </h5>
                        </div>
                        <div class="info-card-body">
                            <div class="info-section">
                                <div class="info-title">
                                    <i class="fas fa-asterisk"></i>
                                    <span>Campos Obligatorios</span>
                                </div>
                                <ul class="info-list">
                                    <li>
                                        <i class="fas fa-check-circle"></i>
                                        <span><strong>Nombre:</strong> Identificador único</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check-circle"></i>
                                        <span><strong>Precio:</strong> Mensualidad en Bolivianos</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check-circle"></i>
                                        <span><strong>Estado:</strong> Disponibilidad de la disciplina</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="info-section">
                                <div class="info-title">
                                    <i class="fas fa-lightbulb"></i>
                                    <span>Recomendaciones</span>
                                </div>
                                <ul class="info-list">
                                    <li>
                                        <i class="fas fa-star"></i>
                                        <span>Usa nombres claros y descriptivos</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-star"></i>
                                        <span>Especifica horarios detallados</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-star"></i>
                                        <span>Incluye una descripción atractiva</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-star"></i>
                                        <span>Considera el nivel de los estudiantes</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="info-section">
                                <div class="info-title">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>Buenas Prácticas</span>
                                </div>
                                <ul class="info-list">
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span>Verifica que el nombre no exista</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span>Establece precios competitivos</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span>Planifica horarios realistas</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="quick-stats">
                                <div class="stat-mini">
                                    <div class="stat-mini-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="stat-mini-content">
                                        <span class="stat-mini-number">+5</span>
                                        <span class="stat-mini-label">minutos</span>
                                    </div>
                                </div>
                                <div class="stat-mini">
                                    <div class="stat-mini-icon">
                                        <i class="fas fa-steps"></i>
                                    </div>
                                    <div class="stat-mini-content">
                                        <span class="stat-mini-number">4</span>
                                        <span class="stat-mini-label">pasos</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal de Confirmación para Cancelar -->
<div id="cancelModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirmar Cancelación</h3>
            <button class="modal-close" onclick="closeCancelModal()">&times;</button>
        </div>
        <div class="modal-body">
            <i class="fas fa-exclamation-triangle warning-icon"></i>
            <p>¿Estás seguro de que deseas cancelar la creación de la disciplina?</p>
            <div class="warning-notice">
                <i class="fas fa-info-circle"></i>
                <span>Todos los datos ingresados se perderán permanentemente.</span>
            </div>
        </div>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeCancelModal()">Continuar Editando</button>
            <button class="btn-danger" onclick="redirectToDisciplines()">Sí, Cancelar</button>
        </div>
    </div>
</div>

<style>
    /* === ESTILOS PARA FORMULARIO DE CREACIÓN === */
    .form-content-section {
        padding: 2rem;
    }

    .form-container-large {
        max-width: 1400px;
        margin: 0 auto;
    }

    .form-grid-layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        align-items: start;
    }

    /* Tarjeta del Formulario */
    .form-card {
        background: linear-gradient(145deg, #1e1e1e, #2a2a2a);
        border-radius: 20px;
        border: 2px solid #444;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
    }

    .form-card-header {
        padding: 2rem 2rem 1rem;
        border-bottom: 1px solid #444;
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.1), transparent);
    }

    .form-card-header h3 {
        color: #FFD700;
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .form-subtitle {
        color: #CCCCCC;
        font-size: 0.95rem;
        margin: 0;
    }

    .form-card-body {
        padding: 2rem;
    }

    /* Alertas */
    .alert-message {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        animation: slideIn 0.3s ease;
    }

    .error-message {
        background: linear-gradient(135deg, rgba(244, 67, 54, 0.2), rgba(211, 47, 47, 0.1));
        border: 1px solid rgba(244, 67, 54, 0.3);
        color: #f44336;
    }

    .success-message {
        background: linear-gradient(135deg, rgba(76, 175, 80, 0.2), rgba(56, 142, 60, 0.1));
        border: 1px solid rgba(76, 175, 80, 0.3);
        color: #4CAF50;
    }

    .alert-content {
        flex: 1;
    }

    .alert-content strong {
        display: block;
        margin-bottom: 0.25rem;
    }

    .alert-close {
        background: none;
        border: none;
        color: inherit;
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .alert-close:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    /* Formulario */
    .discipline-form {
        width: 100%;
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

    .form-input, .form-textarea, .form-select {
        padding: 1rem;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid #444;
        border-radius: 12px;
        color: #FFFFFF;
        font-size: 1rem;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .form-input:focus, .form-textarea:focus, .form-select:focus {
        outline: none;
        border-color: #FFD700;
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 0 20px rgba(255, 215, 0, 0.2);
    }

    .form-textarea {
        resize: vertical;
        min-height: 120px;
        line-height: 1.5;
    }

    .form-hint {
        color: #888;
        font-size: 0.8rem;
        margin-top: 0.5rem;
        font-style: italic;
    }

    .form-select option {
        background: #FFFFFF;
        color: #000000 !important;
        padding: 12px;
    }

    /* Botones del Formulario */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        padding-top: 2rem;
        border-top: 1px solid #444;
        margin-top: 2rem;
    }

    .btn-cancel, .btn-primary {
        padding: 1rem 2rem;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1rem;
        text-decoration: none;
    }

    .btn-cancel {
        background: rgba(255, 255, 255, 0.1);
        color: #FFFFFF;
        border: 1px solid #555;
    }

    .btn-cancel:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    .btn-primary {
        background: linear-gradient(135deg, #FFD700, #FFA500);
        color: #8B0000;
        font-weight: 700;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
    }

    /* Panel de Información */
    .info-card {
        background: linear-gradient(145deg, #1e1e1e, #2a2a2a);
        border-radius: 20px;
        border: 2px solid #444;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        position: sticky;
        top: 2rem;
    }

    .info-card-header {
        padding: 1.5rem;
        border-bottom: 1px solid #444;
        background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), transparent);
    }

    .info-card-header h5 {
        color: #FFD700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.2rem;
    }

    .info-card-body {
        padding: 1.5rem;
    }

    .info-section {
        margin-bottom: 2rem;
    }

    .info-title {
        color: #FFD700;
        font-weight: 600;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1rem;
    }

    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .info-list li {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        color: #CCCCCC;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .info-list li i {
        color: #FFD700;
        margin-top: 0.1rem;
        flex-shrink: 0;
    }

    /* Stats Mini */
    .quick-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #444;
    }

    .stat-mini {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .stat-mini-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #8B0000, #FFD700);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
    }

    .stat-mini-content {
        display: flex;
        flex-direction: column;
    }

    .stat-mini-number {
        color: #FFD700;
        font-size: 1.2rem;
        font-weight: 700;
    }

    .stat-mini-label {
        color: #CCCCCC;
        font-size: 0.8rem;
    }

    /* Modal de Cancelación */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(5px);
    }

    .modal-content {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        margin: 10% auto;
        padding: 0;
        border-radius: 20px;
        border: 2px solid #8B0000;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    }

    .modal-header {
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #333;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        color: #FFD700;
        margin: 0;
        font-size: 1.3rem;
    }

    .modal-close {
        background: none;
        border: none;
        color: #CCCCCC;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-body {
        padding: 2rem;
        text-align: center;
    }

    .warning-icon {
        font-size: 3rem;
        color: #EF4444;
        margin-bottom: 1rem;
    }

    .warning-notice {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
        text-align: left;
    }

    .warning-notice i {
        color: #EF4444;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .warning-notice span {
        color: #CCCCCC;
        font-size: 0.9rem;
    }

    .modal-actions {
        padding: 1.5rem 2rem;
        border-top: 1px solid #333;
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
    }

    .btn-danger {
        background: #EF4444;
        color: #FFFFFF;
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-danger:hover {
        transform: translateY(-2px);
    }

    /* Animaciones */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .form-grid-layout {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .info-card {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .form-content-section {
            padding: 1rem;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .form-card-body {
            padding: 1.5rem;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-cancel, .btn-primary {
            justify-content: center;
        }

        .quick-stats {
            grid-template-columns: 1fr;
        }

        .modal-content {
            margin: 20% auto;
            width: 95%;
        }

        .modal-actions {
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .form-card-header {
            padding: 1.5rem 1.5rem 1rem;
        }

        .form-card-body {
            padding: 1rem;
        }

        .info-card-body {
            padding: 1rem;
        }

        .stat-mini {
            flex-direction: column;
            text-align: center;
            gap: 0.5rem;
        }
    }
</style>

<script>
    // Función para confirmar cancelación
    function confirmCancel() {
        const form = document.getElementById('createDisciplineForm');
        const formData = new FormData(form);
        let hasData = false;
        
        // Verificar si hay datos en el formulario
        for (let value of formData.values()) {
            if (value && value.trim() !== '') {
                hasData = true;
                break;
            }
        }
        
        if (hasData) {
            // Mostrar modal de confirmación si hay datos
            document.getElementById('cancelModal').style.display = 'block';
        } else {
            // Redirigir directamente si no hay datos
            redirectToDisciplines();
        }
    }
    
    // Función para cerrar el modal de cancelación
    function closeCancelModal() {
        document.getElementById('cancelModal').style.display = 'none';
    }
    
    // Función para redirigir al listado de disciplinas
    function redirectToDisciplines() {
        window.location.href = '<?php echo BASE_URL; ?>admin/disciplines';
    }
    
    // Validación del formulario antes de enviar
    document.getElementById('createDisciplineForm').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const price = document.getElementById('price').value;
        
        // Validar nombre
        if (!name) {
            e.preventDefault();
            showAlert('error', 'El nombre de la disciplina es obligatorio');
            document.getElementById('name').focus();
            return;
        }
        
        // Validar precio
        if (price < 0) {
            e.preventDefault();
            showAlert('error', 'El precio no puede ser negativo');
            document.getElementById('price').focus();
            return;
        }
        
        // Mostrar confirmación antes de enviar
        const confirmed = confirm('¿Estás seguro de que deseas crear esta disciplina?');
        if (!confirmed) {
            e.preventDefault();
        }
    });
    
    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
        const modal = document.getElementById('cancelModal');
        if (event.target == modal) {
            closeCancelModal();
        }
    }
    
    // Prevenir que el formulario se envíe con Enter accidentalmente
    document.getElementById('createDisciplineForm').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
        }
    });

    // Función para mostrar alertas
    function showAlert(type, message) {
        // Crear elemento de alerta
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert-message ${type}-message`;
        alertDiv.innerHTML = `
            <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'check-circle'}"></i>
            <div class="alert-content">
                <strong>${type === 'error' ? 'Error:' : 'Éxito:'}</strong>
                <span>${message}</span>
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        // Insertar al inicio del formulario
        const formBody = document.querySelector('.form-card-body');
        const firstChild = formBody.firstChild;
        formBody.insertBefore(alertDiv, firstChild);
        
        // Auto-eliminar después de 5 segundos
        setTimeout(() => {
            if (alertDiv.parentElement) {
                alertDiv.style.opacity = '0';
                setTimeout(() => alertDiv.remove(), 300);
            }
        }, 5000);
    }

    // Mejorar la experiencia del textarea de horarios
    document.getElementById('schedule').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            const cursorPos = this.selectionStart;
            const textBefore = this.value.substring(0, cursorPos);
            const textAfter = this.value.substring(cursorPos);
            
            // Agregar bullet point en nuevas líneas
            if (textBefore.endsWith('\n') || cursorPos === 0) {
                this.value = textBefore + '• ' + textAfter;
                this.selectionStart = this.selectionEnd = cursorPos + 2;
            } else {
                this.value = textBefore + '\n• ' + textAfter;
                this.selectionStart = this.selectionEnd = cursorPos + 3;
            }
        }
    });
</script>

<?php include APP . '/views/layouts/footer.php'; ?>