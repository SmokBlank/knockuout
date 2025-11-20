<?php include APP . '/views/layouts/header.php'; ?>

<div class="teachers-management-container">
    <!-- Header de Gestión -->
    <section class="management-header">
        <div class="header-content">
            <div class="header-main">
                <h1 class="page-title">
                    <i class="fas fa-chalkboard-teacher"></i>
                    Gestión de Maestros
                </h1>
                <p class="page-subtitle">Administra y gestiona el equipo de instructores de la academia</p>
            </div>
            <div class="header-actions">
                <a href="<?php echo BASE_URL; ?>admin/teachers/create" class="btn-primary">
                    <i class="fas fa-user-plus"></i>
                    Nuevo Maestro
                </a>
                <button class="btn-secondary" onclick="exportTeachers()">
                    <i class="fas fa-download"></i>
                    Exportar
                </button>
            </div>
        </div>
        <div class="header-stats">
            <div class="stat-item">
                <span class="stat-number"><?php echo count($teachers); ?></span>
                <span class="stat-label">Total Maestros</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">
                    <?php 
                    $activeTeachers = array_filter($teachers, function($teacher) {
                        return $teacher['status'] == 'active';
                    });
                    echo count($activeTeachers);
                    ?>
                </span>
                <span class="stat-label">Activos</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">
                    <?php 
                    $certifiedTeachers = array_filter($teachers, function($teacher) {
                        return !empty($teacher['degree']);
                    });
                    echo count($certifiedTeachers);
                    ?>
                </span>
                <span class="stat-label">Certificados</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">
                    <?php 
                    $specializedTeachers = array_filter($teachers, function($teacher) {
                        return !empty($teacher['specialty']);
                    });
                    echo count($specializedTeachers);
                    ?>
                </span>
                <span class="stat-label">Especializados</span>
            </div>
        </div>
    </section>

    <!-- Filtros y Búsqueda -->
    <section class="filters-section">
        <div class="filters-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="teacherSearch" placeholder="Buscar maestros por nombre, especialidad o grado...">
            </div>
            <div class="filter-options">
                <select id="statusFilter">
                    <option value="">Todos los estados</option>
                    <option value="active">Activos</option>
                    <option value="inactive">Inactivos</option>
                </select>
                <select id="specialtyFilter">
                    <option value="">Todas las especialidades</option>
                    <option value="Karate">Karate</option>
                    <option value="Taekwondo">Taekwondo</option>
                    <option value="Jiu-Jitsu">Jiu-Jitsu</option>
                    <option value="Muay Thai">Muay Thai</option>
                    <option value="Kung Fu">Kung Fu</option>
                    <option value="Boxeo">Boxeo</option>
                </select>
                <select id="sortBy">
                    <option value="name">Ordenar por nombre</option>
                    <option value="experience">Más experiencia</option>
                    <option value="recent">Más recientes</option>
                </select>
            </div>
        </div>
    </section>

    <!-- Grid de Maestros -->
    <section class="teachers-section">
        <div class="section-container">
            <?php if (!empty($teachers)): ?>
                <div class="teachers-grid">
                    <?php foreach ($teachers as $teacher): ?>
                        <div class="teacher-card" data-status="<?= $teacher['status'] ?>" data-specialty="<?= htmlspecialchars($teacher['specialty'] ?? '') ?>">
                            <!-- Foto en esquina superior izquierda -->
                            <div class="teacher-photo-corner">
                                <?php if (!empty($teacher['photo']) && file_exists(APP . '/uploads/teachers/' . $teacher['photo'])): ?>
                                    <img src="<?= BASE_URL . 'uploads/teachers/' . htmlspecialchars($teacher['photo']) ?>" 
                                         alt="<?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?>"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <i class="fas fa-user" style="display: none;"></i>
                                <?php else: ?>
                                    <i class="fas fa-user"></i>
                                <?php endif; ?>
                            </div>

                            <div class="card-header">
                                <div class="teacher-basic-info">
                                    <h3 class="teacher-name"><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></h3>
                                    <p class="teacher-email"><?= htmlspecialchars($teacher['email']) ?></p>
                                    <p class="teacher-ci">CI: <?= htmlspecialchars($teacher['ci'] ?? 'No registrada') ?></p>
                                </div>
                                <?php if ($teacher['status'] == 'active'): ?>
                                    <div class="online-indicator-main" title="Maestro Activo">
                                        <i class="fas fa-circle"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="card-body">
                                <div class="teacher-details">
                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                        <div class="detail-content">
                                            <span class="detail-label">Teléfono</span>
                                            <span class="detail-value"><?= htmlspecialchars($teacher['phone'] ?? 'No registrado') ?></span>
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-graduation-cap"></i>
                                        </div>
                                        <div class="detail-content">
                                            <span class="detail-label">Grado/Certificación</span>
                                            <span class="detail-value"><?= htmlspecialchars($teacher['degree'] ?? 'Por definir') ?></span>
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-fist-raised"></i>
                                        </div>
                                        <div class="detail-content">
                                            <span class="detail-label">Especialidad</span>
                                            <span class="detail-value specialty-tag"><?= htmlspecialchars($teacher['specialty'] ?? 'General') ?></span>
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <div class="detail-content">
                                            <span class="detail-label">Experiencia</span>
                                            <span class="detail-value experience-level">
                                                <?= !empty($teacher['experience']) ? $teacher['experience'] . ' años' : 'Por evaluar' ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="teacher-stats">
                                    <div class="stat">
                                        <span class="stat-number">15+</span>
                                        <span class="stat-label">Estudiantes</span>
                                    </div>
                                    <div class="stat">
                                        <span class="stat-number">95%</span>
                                        <span class="stat-label">Rating</span>
                                    </div>
                                    <div class="stat">
                                        <span class="stat-number"><?= $teacher['experience'] ?? '0' ?></span>
                                        <span class="stat-label">Años</span>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="status-section">
                                    <div class="status-badge <?= $teacher['status'] == 'active' ? 'status-active' : 'status-inactive' ?>">
                                        <i class="fas fa-circle"></i>
                                        <?= $teacher['status'] == 'active' ? 'Activo' : 'Inactivo' ?>
                                    </div>
                                    <?php if (!empty($teacher['degree'])): ?>
                                        <div class="certified-badge" title="Maestro Certificado">
                                            <i class="fas fa-award"></i>
                                            Certificado
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="actions-section">
                                    <div class="primary-actions">
                                        <a href="<?= BASE_URL ?>admin/teachers/edit/<?= $teacher['id'] ?>" 
                                           class="action-btn edit-btn" title="Editar maestro">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="action-btn view-btn" onclick="viewTeacher(<?= $teacher['id'] ?>)" title="Ver perfil">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="action-btn delete-btn" 
                                                onclick="confirmDelete(<?= $teacher['id'] ?>, '<?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?>')"
                                                title="Eliminar maestro">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    <div class="secondary-actions">
                                        <a href="<?= BASE_URL ?>admin/teachers/schedule/<?= $teacher['id'] ?>" 
                                           class="quick-btn schedule-btn" title="Ver horario">
                                            <i class="fas fa-calendar-alt"></i>
                                        </a>
                                        <a href="mailto:<?= htmlspecialchars($teacher['email']) ?>" 
                                           class="quick-btn email-btn" title="Enviar email">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-glow"></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <!-- Estado vacío -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>No hay maestros registrados</h3>
                    <p>Comienza agregando el primer maestro al equipo de instructores</p>
                    <div class="empty-actions">
                        <a href="<?= BASE_URL ?>admin/teachers/create" class="btn-primary large">
                            <i class="fas fa-user-plus"></i>
                            Registrar Primer Maestro
                        </a>
                        <a href="<?= BASE_URL ?>admin/access-requests" class="btn-secondary">
                            <i class="fas fa-list"></i>
                            Ver Solicitudes Pendientes
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<!-- Modal de Confirmación de Eliminación -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirmar Eliminación</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body">
            <i class="fas fa-exclamation-triangle warning-icon"></i>
            <p>¿Estás seguro de que deseas eliminar al maestro <strong id="teacherName"></strong>?</p>
            <div class="warning-notice">
                <i class="fas fa-info-circle"></i>
                <span>Esta acción eliminará permanentemente todos los datos del maestro.</span>
            </div>
        </div>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Cancelar</button>
            <a href="#" id="confirmDelete" class="btn-danger">Eliminar Maestro</a>
        </div>
    </div>
</div>

<style>
    /* === ESTILOS GESTIÓN DE MAESTROS === */
    .teachers-management-container {
        background: linear-gradient(135deg, #0A0A0A 0%, #1A1A1A 100%);
        color: #FFFFFF;
        min-height: 100vh;
        padding: 0;
    }

    /* Header de Gestión */
    .management-header {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.9) 0%, rgba(90, 0, 0, 0.8) 100%);
        padding: 2.5rem 2rem 1.5rem;
        border-bottom: 3px solid #D4AF37;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #D4AF37;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .page-subtitle {
        color: #CCCCCC;
        font-size: 1.1rem;
        margin: 0;
    }

    .header-actions {
        display: flex;
        gap: 1rem;
    }

    .btn-primary, .btn-secondary {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.1);
        color: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    .header-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
    }

    .stat-item {
        text-align: center;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .stat-number {
        display: block;
        font-size: 2rem;
        font-weight: 800;
        color: #D4AF37;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        color: #CCCCCC;
        font-size: 0.9rem;
    }

    /* Filtros */
    .filters-section {
        padding: 1.5rem 2rem;
        background: rgba(255, 255, 255, 0.02);
        border-bottom: 1px solid #333;
    }

    .filters-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        gap: 2rem;
        align-items: center;
    }

    .search-box {
        flex: 1;
        position: relative;
        max-width: 400px;
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
    }

    .search-box input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 3rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid #333;
        border-radius: 8px;
        color: #FFFFFF;
        font-size: 0.95rem;
    }

    .search-box input:focus {
        outline: none;
        border-color: #D4AF37;
    }

    .filter-options {
        display: flex;
        gap: 1rem;
    }

    .filter-options select {
        padding: 0.75rem 1rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid #333;
        border-radius: 8px;
        color: #FFFFFF;
        font-size: 0.95rem;
        cursor: pointer;
        min-width: 150px;
    }

    .filter-options select:focus {
        outline: none;
        border-color: #D4AF37;
    }

    /* Grid de Maestros */
    .teachers-section {
        padding: 2rem;
    }

    .section-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .teachers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
        gap: 1.5rem;
    }

    /* Tarjetas de Maestros */
    .teacher-card {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 20px;
        border: 2px solid #333;
        overflow: hidden;
        transition: all 0.4s ease;
        position: relative;
    }

    .teacher-card:hover {
        transform: translateY(-8px);
        border-color: #8B0000;
        box-shadow: 0 15px 35px rgba(139, 0, 0, 0.3);
    }

    /* Foto en esquina superior izquierda */
    .teacher-photo-corner {
        position: absolute;
        top: -15px;
        left: -15px;
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #8B0000, #5A0000);
        border-radius: 50%;
        border: 4px solid #1A1A1A;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #D4AF37;
        overflow: hidden;
        z-index: 10;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
    }

    .teacher-photo-corner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .teacher-photo-corner i {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .card-header {
        padding: 2.5rem 1.5rem 1rem;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        border-bottom: 1px solid #333;
        position: relative;
    }

    .teacher-basic-info {
        flex: 1;
    }

    .teacher-name {
        color: #D4AF37;
        font-size: 1.4rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
    }

    .teacher-email {
        color: #CCCCCC;
        font-size: 0.9rem;
        margin: 0 0 0.25rem 0;
    }

    .teacher-ci {
        color: #888;
        font-size: 0.8rem;
        margin: 0;
    }

    .online-indicator-main {
        color: #00D4AA;
        font-size: 0.8rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(0, 212, 170, 0.2);
        padding: 0.4rem 0.8rem;
        border-radius: 15px;
        border: 1px solid rgba(0, 212, 170, 0.3);
    }

    .card-body {
        padding: 1rem 1.5rem;
    }

    .teacher-details {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .detail-icon {
        width: 35px;
        height: 35px;
        background: rgba(139, 0, 0, 0.2);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #D4AF37;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .detail-content {
        flex: 1;
    }

    .detail-label {
        display: block;
        color: #888;
        font-size: 0.8rem;
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        color: #FFFFFF;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .specialty-tag {
        background: rgba(212, 175, 55, 0.2);
        color: #D4AF37;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .experience-level {
        color: #00D4AA;
        font-weight: 600;
    }

    .teacher-stats {
        display: flex;
        justify-content: space-around;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        border: 1px solid #333;
    }

    .stat {
        text-align: center;
    }

    .stat-number {
        display: block;
        font-size: 1.2rem;
        font-weight: 800;
        color: #D4AF37;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        color: #888;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .card-footer {
        padding: 1rem 1.5rem;
        background: rgba(255, 255, 255, 0.02);
        border-top: 1px solid #333;
    }

    .status-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .status-active {
        background: rgba(0, 212, 170, 0.2);
        color: #00D4AA;
        border: 1px solid rgba(0, 212, 170, 0.3);
    }

    .status-inactive {
        background: rgba(255, 107, 107, 0.2);
        color: #FF6B6B;
        border: 1px solid rgba(255, 107, 107, 0.3);
    }

    .certified-badge {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
        padding: 0.5rem 0.75rem;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .actions-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .primary-actions {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        width: 40px;
        height: 40px;
        border: none;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        font-size: 1rem;
    }

    .view-btn {
        background: rgba(59, 130, 246, 0.2);
        color: #3B82F6;
    }

    .edit-btn {
        background: rgba(34, 197, 94, 0.2);
        color: #22C55E;
    }

    .delete-btn {
        background: rgba(239, 68, 68, 0.2);
        color: #EF4444;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .secondary-actions {
        display: flex;
        gap: 0.5rem;
    }

    .quick-btn {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .schedule-btn {
        background: rgba(168, 85, 247, 0.2);
        color: #A855F7;
    }

    .email-btn {
        background: rgba(59, 130, 246, 0.2);
        color: #3B82F6;
    }

    .quick-btn:hover {
        transform: scale(1.1);
    }

    .card-glow {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at center, rgba(212, 175, 55, 0.1) 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.4s ease;
        pointer-events: none;
        border-radius: 20px;
    }

    .teacher-card:hover .card-glow {
        opacity: 1;
    }

    /* Estado Vacío */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        font-size: 4rem;
        color: #D4AF37;
        margin-bottom: 1.5rem;
        opacity: 0.5;
    }

    .empty-state h3 {
        color: #D4AF37;
        margin-bottom: 1rem;
        font-size: 1.5rem;
    }

    .empty-state p {
        color: #CCCCCC;
        margin-bottom: 2rem;
        font-size: 1.1rem;
    }

    .empty-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-primary.large {
        padding: 1rem 2rem;
        font-size: 1.1rem;
    }

    /* Modal */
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
        color: #D4AF37;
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

    .btn-cancel, .btn-danger {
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

    .btn-cancel {
        background: rgba(255, 255, 255, 0.1);
        color: #FFFFFF;
    }

    .btn-danger {
        background: #EF4444;
        color: #FFFFFF;
    }

    .btn-cancel:hover, .btn-danger:hover {
        transform: translateY(-2px);
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .teachers-grid {
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .management-header {
            padding: 1.5rem 1rem;
        }

        .header-content {
            flex-direction: column;
            gap: 1rem;
        }

        .page-title {
            font-size: 1.8rem;
        }

        .header-stats {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .filters-container {
            flex-direction: column;
            gap: 1rem;
        }

        .search-box {
            max-width: 100%;
        }

        .filter-options {
            flex-wrap: wrap;
        }

        .teachers-section {
            padding: 1rem;
        }

        .teachers-grid {
            grid-template-columns: 1fr;
        }

        .empty-actions {
            flex-direction: column;
            align-items: center;
        }

        .modal-content {
            margin: 20% auto;
            width: 95%;
        }

        .modal-actions {
            flex-direction: column;
        }

        .teacher-photo-corner {
            width: 70px;
            height: 70px;
            top: -12px;
            left: -12px;
        }
    }

    @media (max-width: 480px) {
        .card-header {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .actions-section {
            flex-direction: column;
            gap: 1rem;
        }

        .primary-actions, .secondary-actions {
            justify-content: center;
        }

        .teacher-photo-corner {
            width: 60px;
            height: 60px;
            top: -10px;
            left: -10px;
            font-size: 1.5rem;
        }
    }
</style>

<script>
    function viewTeacher(teacherId) {
        window.location.href = `<?= BASE_URL ?>admin/teachers/profile/${teacherId}`;
    }

    function confirmDelete(teacherId, teacherName) {
        const modal = document.getElementById('deleteModal');
        const teacherNameElement = document.getElementById('teacherName');
        const confirmLink = document.getElementById('confirmDelete');
        
        teacherNameElement.textContent = teacherName;
        confirmLink.href = `<?= BASE_URL ?>admin/teachers/delete/${teacherId}`;
        
        modal.style.display = 'block';
    }

    function closeModal() {
        const modal = document.getElementById('deleteModal');
        modal.style.display = 'none';
    }

    function exportTeachers() {
        // Implementar lógica de exportación
        alert('Funcionalidad de exportación en desarrollo');
    }

    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
        const modal = document.getElementById('deleteModal');
        if (event.target == modal) {
            closeModal();
        }
    }

    // Filtros y búsqueda
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('teacherSearch');
        const statusFilter = document.getElementById('statusFilter');
        const specialtyFilter = document.getElementById('specialtyFilter');
        const teacherCards = document.querySelectorAll('.teacher-card');

        function filterTeachers() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusValue = statusFilter.value;
            const specialtyValue = specialtyFilter.value;

            teacherCards.forEach(card => {
                const teacherName = card.querySelector('.teacher-name').textContent.toLowerCase();
                const teacherEmail = card.querySelector('.teacher-email').textContent.toLowerCase();
                const teacherSpecialty = card.querySelector('.specialty-tag').textContent.toLowerCase();
                const teacherStatus = card.getAttribute('data-status');
                const teacherSpecialtyAttr = card.getAttribute('data-specialty').toLowerCase();

                const matchesSearch = teacherName.includes(searchTerm) || 
                                    teacherEmail.includes(searchTerm) ||
                                    teacherSpecialty.includes(searchTerm);
                const matchesStatus = !statusValue || teacherStatus === statusValue;
                const matchesSpecialty = !specialtyValue || teacherSpecialtyAttr.includes(specialtyValue.toLowerCase());

                if (matchesSearch && matchesStatus && matchesSpecialty) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterTeachers);
        statusFilter.addEventListener('change', filterTeachers);
        specialtyFilter.addEventListener('change', filterTeachers);
    });
</script>

<?php include APP . '/views/layouts/footer.php'; ?>