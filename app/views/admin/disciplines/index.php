<?php 
// Incluir header primero
include APP . '/views/layouts/header.php'; 

// Funciones helper para disciplinas
function getDisciplineIcon($disciplineName) {
    $icons = [
        'karate' => 'fist-raised',
        'judo' => 'user-ninja', 
        'taekwondo' => 'shoe-prints',
        'boxeo' => 'boxing-glove',
        'muay thai' => 'fist-raised',
        'jiu jitsu' => 'user-friends',
        'aikido' => 'peace',
        'kung fu' => 'dragon',
        'capoeira' => 'music',
        'krav maga' => 'shield-alt'
    ];
    
    $nameLower = strtolower($disciplineName);
    foreach ($icons as $key => $icon) {
        if (strpos($nameLower, $key) !== false) {
            return $icon;
        }
    }
    return 'fist-raised'; // icono por defecto
}

function getDisciplineStudentCount($disciplineId) {
    // Simulación - en producción conectarías a la base de datos
    return rand(5, 50);
}

function getDisciplineTeacherCount($disciplineId) {
    // Simulación - en producción conectarías a la base de datos
    return rand(1, 5);
}

// Asegurarse de que $disciplines esté definida
if (!isset($disciplines) || !is_array($disciplines)) {
    $disciplines = [];
}

// Verificar BASE_URL
if (!defined('BASE_URL')) {
    define('BASE_URL', '/');
}
?>

<div class="teachers-management-container">
    <!-- Header de Gestión -->
    <section class="management-header">
        <div class="header-content">
            <div class="header-main">
                <h1 class="page-title">
                    <i class="fas fa-fist-raised"></i>
                    Gestión de Disciplinas
                </h1>
                <p class="page-subtitle">Administra y gestiona las disciplinas de artes marciales</p>
            </div>
            <div class="header-actions">
                <a href="<?php echo BASE_URL; ?>admin/disciplines/create" class="btn-primary">
                    <i class="fas fa-plus"></i>
                    Nueva Disciplina
                </a>
                <button class="btn-secondary" onclick="exportDisciplines()">
                    <i class="fas fa-download"></i>
                    Exportar
                </button>
            </div>
        </div>
        <div class="header-stats">
            <div class="stat-item">
                <span class="stat-number"><?php echo count($disciplines); ?></span>
                <span class="stat-label">Total Disciplinas</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">
                    <?php 
                    $activeDisciplines = array_filter($disciplines, function($discipline) {
                        return isset($discipline['status']) && $discipline['status'] == 'active';
                    });
                    echo count($activeDisciplines);
                    ?>
                </span>
                <span class="stat-label">Activas</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">
                    <?php 
                    $premiumDisciplines = array_filter($disciplines, function($discipline) {
                        return isset($discipline['price']) && $discipline['price'] > 0;
                    });
                    echo count($premiumDisciplines);
                    ?>
                </span>
                <span class="stat-label">Premium</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">
                    <?php 
                    $scheduledDisciplines = array_filter($disciplines, function($discipline) {
                        return isset($discipline['schedule']) && !empty($discipline['schedule']);
                    });
                    echo count($scheduledDisciplines);
                    ?>
                </span>
                <span class="stat-label">Programadas</span>
            </div>
        </div>
    </section>

    <!-- Filtros y Búsqueda -->
    <section class="filters-section">
        <div class="filters-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="disciplineSearch" placeholder="Buscar disciplinas por nombre, descripción...">
            </div>
            <div class="filter-options">
                <select id="statusFilter">
                    <option value="">Todos los estados</option>
                    <option value="active">Activas</option>
                    <option value="inactive">Inactivas</option>
                </select>
                <select id="priceFilter">
                    <option value="">Todos los precios</option>
                    <option value="free">Gratuitas</option>
                    <option value="premium">De pago</option>
                </select>
                <select id="sortBy">
                    <option value="name">Ordenar por nombre</option>
                    <option value="price">Mayor precio</option>
                    <option value="recent">Más recientes</option>
                </select>
            </div>
        </div>
    </section>

    <!-- Grid de Disciplinas -->
    <section class="teachers-section">
        <div class="section-container">
            <?php if (!empty($disciplines)): ?>
                <div class="teachers-grid">
                    <?php foreach ($disciplines as $discipline): ?>
                        <?php 
                        // Validar datos de la disciplina
                        $disciplineId = isset($discipline['id']) ? $discipline['id'] : 0;
                        $disciplineName = isset($discipline['name']) ? htmlspecialchars($discipline['name']) : 'Sin nombre';
                        $disciplineDescription = isset($discipline['description']) ? htmlspecialchars($discipline['description']) : 'Sin descripción';
                        $disciplineStatus = isset($discipline['status']) ? $discipline['status'] : 'inactive';
                        $disciplinePrice = isset($discipline['price']) ? floatval($discipline['price']) : 0;
                        $disciplineSchedule = isset($discipline['schedule']) ? htmlspecialchars($discipline['schedule']) : 'Por definir';
                        $disciplineImage = isset($discipline['image']) ? htmlspecialchars($discipline['image']) : '';
                        ?>
                        <div class="teacher-card" data-status="<?= $disciplineStatus ?>" data-price="<?= $disciplinePrice > 0 ? 'premium' : 'free' ?>">
                            
                            <!-- BOTONES DE ACCIÓN EN LA PARTE SUPERIOR DERECHA - SIEMPRE VISIBLES -->
                            <div class="card-top-actions">
                                <div class="primary-actions">
                                    <a href="<?= BASE_URL ?>admin/disciplines/edit/<?= $disciplineId ?>" 
                                       class="action-btn edit-btn" title="Editar disciplina">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="action-btn view-btn" onclick="viewDiscipline(<?= $disciplineId ?>)" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="action-btn delete-btn" 
                                            onclick="confirmDelete(<?= $disciplineId ?>, '<?= addslashes($disciplineName) ?>')"
                                            title="Eliminar disciplina">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Imagen de la disciplina -->
                            <div class="discipline-image">
                                <?php if (!empty($disciplineImage)): ?>
                                    <img src="<?= $disciplineImage ?>" alt="<?= $disciplineName ?>" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <i class="fas fa-<?= getDisciplineIcon($disciplineName) ?>" style="display: none;"></i>
                                <?php else: ?>
                                    <i class="fas fa-<?= getDisciplineIcon($disciplineName) ?>"></i>
                                <?php endif; ?>
                            </div>

                            <div class="card-header">
                                <div class="teacher-basic-info">
                                    <h3 class="teacher-name"><?= $disciplineName ?></h3>
                                    <p class="teacher-email"><?= $disciplineDescription ?></p>
                                </div>
                                <?php if ($disciplineStatus == 'active'): ?>
                                    <div class="online-indicator-main" title="Disciplina Activa">
                                        <i class="fas fa-circle"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="card-body">
                                <div class="teacher-details">
                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div class="detail-content">
                                            <span class="detail-label">Precio Mensual</span>
                                            <span class="detail-value price-tag <?= $disciplinePrice > 0 ? 'price-premium' : 'price-free' ?>">
                                                <?= $disciplinePrice > 0 ? 'Bs ' . number_format($disciplinePrice, 2) : 'Gratuita' ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div class="detail-content">
                                            <span class="detail-label">Horarios</span>
                                            <span class="detail-value">
                                                <?= $disciplineSchedule ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <div class="detail-content">
                                            <span class="detail-label">Estudiantes</span>
                                            <span class="detail-value">
                                                <?= getDisciplineStudentCount($disciplineId) ?> inscritos
                                            </span>
                                        </div>
                                    </div>

                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="fas fa-chalkboard-teacher"></i>
                                        </div>
                                        <div class="detail-content">
                                            <span class="detail-label">Maestros</span>
                                            <span class="detail-value">
                                                <?= getDisciplineTeacherCount($disciplineId) ?> asignados
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="teacher-stats">
                                    <div class="stat">
                                        <span class="stat-number"><?= getDisciplineStudentCount($disciplineId) ?></span>
                                        <span class="stat-label">Estudiantes</span>
                                    </div>
                                    <div class="stat">
                                        <span class="stat-number"><?= getDisciplineTeacherCount($disciplineId) ?></span>
                                        <span class="stat-label">Maestros</span>
                                    </div>
                                    <div class="stat">
                                        <span class="stat-number"><?= $disciplinePrice > 0 ? 'Bs' : 'Free' ?></span>
                                        <span class="stat-label">Precio</span>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="status-section">
                                    <div class="status-badge <?= $disciplineStatus == 'active' ? 'status-active' : 'status-inactive' ?>">
                                        <i class="fas fa-circle"></i>
                                        <?= $disciplineStatus == 'active' ? 'Activa' : 'Inactiva' ?>
                                    </div>
                                    <?php if ($disciplinePrice > 0): ?>
                                        <div class="certified-badge" title="Disciplina Premium">
                                            <i class="fas fa-crown"></i>
                                            Premium
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="secondary-actions">
                                    <a href="<?= BASE_URL ?>admin/disciplines/schedule/<?= $disciplineId ?>" 
                                       class="quick-btn schedule-btn" title="Gestionar horarios">
                                        <i class="fas fa-calendar-alt"></i>
                                        Horarios
                                    </a>
                                    <a href="<?= BASE_URL ?>admin/disciplines/students/<?= $disciplineId ?>" 
                                       class="quick-btn students-btn" title="Ver estudiantes">
                                        <i class="fas fa-users"></i>
                                        Estudiantes
                                    </a>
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
                        <i class="fas fa-fist-raised"></i>
                    </div>
                    <h3>No hay disciplinas registradas</h3>
                    <p>Comienza agregando la primera disciplina a la academia</p>
                    <div class="empty-actions">
                        <a href="<?= BASE_URL ?>admin/disciplines/create" class="btn-primary large">
                            <i class="fas fa-plus"></i>
                            Crear Primera Disciplina
                        </a>
                        <a href="<?= BASE_URL ?>admin/teachers" class="btn-secondary">
                            <i class="fas fa-chalkboard-teacher"></i>
                            Gestionar Maestros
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
            <p>¿Estás seguro de que deseas eliminar la disciplina <strong id="disciplineName"></strong>?</p>
            <div class="warning-notice">
                <i class="fas fa-info-circle"></i>
                <span>Esta acción eliminará permanentemente todos los datos de la disciplina.</span>
            </div>
        </div>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Cancelar</button>
            <a href="#" id="confirmDelete" class="btn-danger">Eliminar Disciplina</a>
        </div>
    </div>
</div>

<style>
    /* === ESTILOS GESTIÓN DE DISCIPLINAS - CORREGIDO EFECTO HOVER === */
    .teachers-management-container {
        background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 50%, #2a1a1a 100%);
        color: #FFFFFF;
        min-height: 100vh;
        padding: 0;
    }

    /* Header de Gestión */
    .management-header {
        background: linear-gradient(135deg, #8B0000 0%, #600000 50%, #450000 100%);
        padding: 2.5rem 2rem 1.5rem;
        border-bottom: 3px solid #FFD700;
        box-shadow: 0 4px 20px rgba(139, 0, 0, 0.3);
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #FFFFFF;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    .page-title i {
        color: #FFD700;
        background: rgba(255, 255, 255, 0.1);
        padding: 0.8rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .page-subtitle {
        color: #E8E8E8;
        font-size: 1.2rem;
        margin: 0;
        font-weight: 300;
    }

    .header-actions {
        display: flex;
        gap: 1rem;
    }

    .btn-primary, .btn-secondary {
        padding: 0.8rem 1.8rem;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
        font-size: 0.95rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .btn-primary {
        background: linear-gradient(135deg, #FFD700, #FFA500);
        color: #8B0000;
        font-weight: 700;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
    }

    .btn-secondary {
        background: linear-gradient(135deg, #2a2a2a, #3a3a3a);
        color: #FFFFFF;
        border: 1px solid #555;
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #3a3a3a, #4a4a4a);
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(255, 255, 255, 0.1);
    }

    .header-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
    }

    .stat-item {
        text-align: center;
        padding: 1.5rem 1rem;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        background: rgba(255, 255, 255, 0.12);
        transform: translateY(-2px);
    }

    .stat-number {
        display: block;
        font-size: 2.5rem;
        font-weight: 800;
        color: #FFD700;
        margin-bottom: 0.5rem;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
    }

    .stat-label {
        color: #E8E8E8;
        font-size: 0.9rem;
        font-weight: 500;
    }

    /* Filtros */
    .filters-section {
        padding: 2rem;
        background: rgba(139, 0, 0, 0.1);
        border-bottom: 1px solid #333;
        backdrop-filter: blur(10px);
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
        left: 1.2rem;
        top: 50%;
        transform: translateY(-50%);
        color: #FFD700;
        z-index: 2;
    }

    .search-box input {
        width: 100%;
        padding: 1rem 1rem 1rem 3.5rem;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid #444;
        border-radius: 12px;
        color: #FFFFFF;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .search-box input:focus {
        outline: none;
        border-color: #FFD700;
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 0 20px rgba(255, 215, 0, 0.2);
    }

    .filter-options {
        display: flex;
        gap: 1rem;
    }

    .filter-options select {
        padding: 1rem 1.2rem;
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid #444;
        border-radius: 12px;
        color: #FFFFFF;
        font-size: 0.95rem;
        cursor: pointer;
        min-width: 160px;
        transition: all 0.3s ease;
    }

    .filter-options select:focus {
        outline: none;
        border-color: #FFD700;
        background: rgba(255, 255, 255, 0.15);
    }

    /* Grid de Disciplinas */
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
        gap: 2rem;
    }

    /* Tarjetas de Disciplinas - EFECTO HOVER CORREGIDO */
    .teacher-card {
        background: linear-gradient(145deg, #1e1e1e, #2a2a2a);
        border-radius: 20px;
        border: 2px solid #444;
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
        text-align: center;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
    }

    /* EFECTO HOVER MÁS SUAVE - SIN ESCALADO EXCESIVO */
    .teacher-card:hover {
        transform: translateY(-5px);
        border-color: #FFD700;
        box-shadow: 0 15px 40px rgba(139, 0, 0, 0.4);
    }

    /* BOTONES DE ACCIÓN EN LA PARTE SUPERIOR - SIEMPRE VISIBLES */
    .card-top-actions {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 10;
        display: flex;
        gap: 0.5rem;
        opacity: 1; /* SIEMPRE VISIBLES */
        transform: translateY(0); /* SIN ANIMACIÓN */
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
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(10px);
    }

    .view-btn {
        background: linear-gradient(135deg, #4CAF50, #45a049);
        color: #FFFFFF;
    }

    .edit-btn {
        background: linear-gradient(135deg, #2196F3, #1976D2);
        color: #FFFFFF;
    }

    .delete-btn {
        background: linear-gradient(135deg, #f44336, #d32f2f);
        color: #FFFFFF;
    }

    .action-btn:hover {
        transform: translateY(-3px) scale(1.1);
        box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    }

    /* Imagen de la disciplina */
    .discipline-image {
        width: 100%;
        height: 180px;
        background: linear-gradient(135deg, #8B0000, #600000, #450000);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .discipline-image::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(255,215,0,0.2), rgba(139,0,0,0.3));
        z-index: 1;
    }

    .discipline-image i {
        font-size: 4.5rem;
        color: #FFD700;
        z-index: 2;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
    }

    .discipline-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 2;
        position: relative;
    }

    .card-header {
        padding: 1.5rem 1.5rem 1rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.8rem;
        position: relative;
    }

    .teacher-basic-info {
        flex: 1;
        text-align: center;
        width: 100%;
    }

    .teacher-name {
        color: #FFD700;
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
        text-align: center;
        width: 100%;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
    }

    .teacher-email {
        color: #CCCCCC;
        font-size: 1rem;
        margin: 0 0 0.25rem 0;
        text-align: center;
        width: 100%;
        line-height: 1.5;
    }

    .online-indicator-main {
        color: #00FF00;
        font-size: 0.8rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(0, 255, 0, 0.1);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        border: 1px solid rgba(0, 255, 0, 0.3);
    }

    .card-body {
        padding: 1.5rem;
    }

    .teacher-details {
        display: flex;
        flex-direction: column;
        gap: 1.2rem;
        margin-bottom: 1.5rem;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        text-align: left;
        padding: 0.8rem;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .detail-item:hover {
        background: rgba(255, 255, 255, 0.08);
        transform: translateX(5px);
    }

    .detail-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #8B0000, #FFD700);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        font-size: 1.1rem;
        flex-shrink: 0;
        box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
    }

    .detail-content {
        flex: 1;
    }

    .detail-label {
        display: block;
        color: #AAAAAA;
        font-size: 0.8rem;
        margin-bottom: 0.3rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .detail-value {
        color: #FFFFFF;
        font-size: 1rem;
        font-weight: 600;
    }

    .price-tag {
        padding: 0.4rem 1rem;
        border-radius: 15px;
        font-size: 0.9rem;
        font-weight: 700;
        display: inline-block;
    }

    .price-premium {
        background: linear-gradient(135deg, #FFD700, #FFA500);
        color: #8B0000;
    }

    .price-free {
        background: linear-gradient(135deg, #00AA00, #008800);
        color: #FFFFFF;
    }

    .teacher-stats {
        display: flex;
        justify-content: space-around;
        padding: 1.2rem;
        background: rgba(139, 0, 0, 0.1);
        border-radius: 15px;
        border: 1px solid rgba(139, 0, 0, 0.3);
        margin-top: 1rem;
    }

    .stat {
        text-align: center;
        padding: 0.5rem;
    }

    .stat-number {
        display: block;
        font-size: 1.4rem;
        font-weight: 800;
        color: #FFD700;
        margin-bottom: 0.3rem;
    }

    .stat-label {
        color: #CCCCCC;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .card-footer {
        padding: 1.5rem;
        background: rgba(255, 255, 255, 0.03);
        border-top: 1px solid #444;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }

    .status-section {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        border-radius: 25px;
        font-size: 0.85rem;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .status-active {
        background: linear-gradient(135deg, #00AA00, #008800);
        color: #FFFFFF;
    }

    .status-inactive {
        background: linear-gradient(135deg, #FF4444, #CC0000);
        color: #FFFFFF;
    }

    .certified-badge {
        background: linear-gradient(135deg, #FFD700, #FFA500);
        color: #8B0000;
        padding: 0.6rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
    }

    .secondary-actions {
        display: flex;
        gap: 0.8rem;
    }

    .quick-btn {
        padding: 0.6rem 1rem;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #8B0000, #600000);
        color: #FFD700;
        box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
        gap: 0.5rem;
        font-weight: 600;
    }

    .quick-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
    }

    .card-glow {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at center, rgba(255, 215, 0, 0.15) 0%, transparent 70%);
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
        padding: 5rem 2rem;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        border: 2px dashed #444;
        margin: 2rem 0;
    }

    .empty-icon {
        font-size: 5rem;
        color: #FFD700;
        margin-bottom: 2rem;
        opacity: 0.7;
    }

    .empty-state h3 {
        color: #FFD700;
        margin-bottom: 1rem;
        font-size: 2rem;
        font-weight: 700;
    }

    .empty-state p {
        color: #CCCCCC;
        margin-bottom: 2.5rem;
        font-size: 1.2rem;
    }

    .empty-actions {
        display: flex;
        gap: 1.5rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-primary.large {
        padding: 1.2rem 2.5rem;
        font-size: 1.2rem;
    }

    /* Modal de Eliminación */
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
            padding: 2rem 1rem;
        }

        .header-content {
            flex-direction: column;
            gap: 1.5rem;
        }

        .page-title {
            font-size: 2rem;
        }

        .header-stats {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .filters-container {
            flex-direction: column;
            gap: 1.5rem;
        }

        .search-box {
            max-width: 100%;
        }

        .filter-options {
            flex-wrap: wrap;
            justify-content: center;
        }

        .teachers-section {
            padding: 1.5rem;
        }

        .teachers-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .empty-actions {
            flex-direction: column;
            align-items: center;
        }

        .card-footer {
            flex-direction: column;
            gap: 1rem;
        }

        .status-section, .secondary-actions {
            justify-content: center;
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
        .teacher-card {
            margin: 0 0.5rem;
        }
        
        .discipline-image {
            height: 160px;
        }

        .discipline-image i {
            font-size: 3.5rem;
        }

        .teacher-name {
            font-size: 1.6rem;
        }

        .status-section {
            flex-direction: column;
            gap: 1rem;
        }

        .action-btn {
            width: 35px;
            height: 35px;
            font-size: 0.9rem;
        }

        .quick-btn {
            padding: 0.5rem 0.8rem;
            font-size: 0.75rem;
        }
    }
</style>

<script>
    function viewDiscipline(disciplineId) {
        window.location.href = `<?= BASE_URL ?>admin/disciplines/view/${disciplineId}`;
    }

    function confirmDelete(disciplineId, disciplineName) {
        const modal = document.getElementById('deleteModal');
        const disciplineNameElement = document.getElementById('disciplineName');
        const confirmLink = document.getElementById('confirmDelete');
        
        disciplineNameElement.textContent = disciplineName;
        confirmLink.href = `<?= BASE_URL ?>admin/disciplines/delete/${disciplineId}`;
        
        modal.style.display = 'block';
    }

    function closeModal() {
        const modal = document.getElementById('deleteModal');
        modal.style.display = 'none';
    }

    function exportDisciplines() {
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
        const searchInput = document.getElementById('disciplineSearch');
        const statusFilter = document.getElementById('statusFilter');
        const priceFilter = document.getElementById('priceFilter');
        const disciplineCards = document.querySelectorAll('.teacher-card');

        function filterDisciplines() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusValue = statusFilter.value;
            const priceValue = priceFilter.value;

            disciplineCards.forEach(card => {
                const disciplineName = card.querySelector('.teacher-name').textContent.toLowerCase();
                const disciplineDescription = card.querySelector('.teacher-email').textContent.toLowerCase();
                const disciplineStatus = card.getAttribute('data-status');
                const disciplinePrice = card.getAttribute('data-price');

                const matchesSearch = disciplineName.includes(searchTerm) || 
                                    disciplineDescription.includes(searchTerm);
                const matchesStatus = !statusValue || disciplineStatus === statusValue;
                const matchesPrice = !priceValue || disciplinePrice === priceValue;

                if (matchesSearch && matchesStatus && matchesPrice) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterDisciplines);
        statusFilter.addEventListener('change', filterDisciplines);
        priceFilter.addEventListener('change', filterDisciplines);
    });

    // Manejo de errores en imágenes
    document.addEventListener('DOMContentLoaded', function() {
        const images = document.querySelectorAll('.discipline-image img');
        images.forEach(img => {
            img.addEventListener('error', function() {
                this.style.display = 'none';
                const icon = this.nextElementSibling;
                if (icon && icon.classList.contains('fa')) {
                    icon.style.display = 'flex';
                }
            });
        });
    });
</script>

<?php include APP . '/views/layouts/footer.php'; ?>