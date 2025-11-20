<?php include APP . '/views/layouts/header.php'; ?>

<div class="students-management-container">
    <!-- Header de Gestión -->
    <section class="management-header">
        <div class="header-content">
            <div class="header-main">
                <h1 class="page-title">
                    <i class="fas fa-users"></i>
                    Gestión de Estudiantes
                </h1>
                <p class="page-subtitle">Administra y gestiona todos los estudiantes de la academia</p>
            </div>
            <div class="header-actions">
                <a href="<?php echo BASE_URL; ?>admin/users/create" class="btn-primary">
                    <i class="fas fa-user-plus"></i>
                    Nuevo Estudiante
                </a>
                <button class="btn-secondary" onclick="exportStudents()">
                    <i class="fas fa-download"></i>
                    Exportar
                </button>
            </div>
        </div>
        <div class="header-stats">
            <div class="stat-item">
                <span class="stat-number"><?php echo count($students); ?></span>
                <span class="stat-label">Total Estudiantes</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">
                    <?php 
                    $activeStudents = array_filter($students, function($student) {
                        return $student['status'] == 'active';
                    });
                    echo count($activeStudents);
                    ?>
                </span>
                <span class="stat-label">Activos</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">
                    <?php 
                    $newThisMonth = array_filter($students, function($student) {
                        return date('Y-m', strtotime($student['enrollment_date'])) == date('Y-m');
                    });
                    echo count($newThisMonth);
                    ?>
                </span>
                <span class="stat-label">Nuevos este mes</span>
            </div>
        </div>
    </section>

    <!-- Filtros y Búsqueda -->
    <section class="filters-section">
        <div class="filters-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="studentSearch" placeholder="Buscar estudiantes...">
            </div>
            <div class="filter-options">
                <select id="statusFilter">
                    <option value="">Todos los estados</option>
                    <option value="active">Activos</option>
                    <option value="inactive">Inactivos</option>
                </select>
                <select id="sortBy">
                    <option value="name">Ordenar por nombre</option>
                    <option value="date">Ordenar por fecha</option>
                    <option value="recent">Más recientes</option>
                </select>
            </div>
        </div>
    </section>

    <!-- Tabla de Estudiantes -->
    <section class="students-section">
        <div class="section-container">
            <?php if (!empty($students)): ?>
                <div class="students-table-container">
                    <table class="students-table">
                        <thead>
                            <tr>
                                <th class="student-col">
                                    <i class="fas fa-user"></i>
                                    Estudiante
                                </th>
                                <th class="contact-col">
                                    <i class="fas fa-envelope"></i>
                                    Contacto
                                </th>
                                <th class="info-col">
                                    <i class="fas fa-id-card"></i>
                                    Información
                                </th>
                                <th class="status-col">
                                    <i class="fas fa-circle"></i>
                                    Estado
                                </th>
                                <th class="actions-col">
                                    <i class="fas fa-cog"></i>
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr class="student-row" data-status="<?= $student['status'] ?>">
                                    <td class="student-info">
                                        <div class="student-avatar">
                                            <i class="fas fa-user-graduate"></i>
                                        </div>
                                        <div class="student-details">
                                            <h4 class="student-name"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></h4>
                                            <p class="student-email"><?= htmlspecialchars($student['email']) ?></p>
                                        </div>
                                    </td>
                                    <td class="contact-info">
                                        <div class="contact-item">
                                            <i class="fas fa-phone"></i>
                                            <span><?= htmlspecialchars($student['phone'] ?? 'No registrado') ?></span>
                                        </div>
                                        <div class="contact-item">
                                            <i class="fas fa-envelope"></i>
                                            <span><?= htmlspecialchars($student['email']) ?></span>
                                        </div>
                                    </td>
                                    <td class="student-meta">
                                        <div class="meta-item">
                                            <strong>Cédula:</strong>
                                            <span><?= htmlspecialchars($student['ci']) ?></span>
                                        </div>
                                        <div class="meta-item">
                                            <strong>Matrícula:</strong>
                                            <span><?= date('d/m/Y', strtotime($student['enrollment_date'])) ?></span>
                                        </div>
                                        <div class="meta-item">
                                            <strong>Experiencia:</strong>
                                            <span class="experience-level">
                                                <?= !empty($student['experience']) ? 'Con experiencia' : 'Principiante' ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="status-cell">
                                        <div class="status-badge <?= $student['status'] == 'active' ? 'status-active' : 'status-inactive' ?>">
                                            <i class="fas fa-circle"></i>
                                            <?= $student['status'] == 'active' ? 'Activo' : 'Inactivo' ?>
                                        </div>
                                        <?php if (date('Y-m', strtotime($student['enrollment_date'])) == date('Y-m')): ?>
                                            <div class="new-badge">
                                                <i class="fas fa-star"></i>
                                                Nuevo
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions-cell">
                                        <div class="actions-menu">
                                            <button class="action-btn view-btn" onclick="viewStudent(<?= $student['id'] ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="<?= BASE_URL ?>admin/students/edit/<?= $student['id'] ?>" 
                                               class="action-btn edit-btn">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="action-btn delete-btn" 
                                                    onclick="confirmDelete(<?= $student['id'] ?>, '<?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <div class="quick-actions">
                                            <a href="<?= BASE_URL ?>admin/payments/create?student=<?= $student['id'] ?>" 
                                               class="quick-btn payment-btn" title="Registrar pago">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </a>
                                            <a href="<?= BASE_URL ?>admin/students/profile/<?= $student['id'] ?>" 
                                               class="quick-btn profile-btn" title="Ver perfil">
                                                <i class="fas fa-id-card"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <!-- Estado vacío -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>No hay estudiantes registrados</h3>
                    <p>Comienza agregando el primer estudiante al sistema</p>
                    <a href="<?= BASE_URL ?>admin/users/create" class="btn-primary large">
                        <i class="fas fa-user-plus"></i>
                        Registrar Primer Estudiante
                    </a>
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
            <p>¿Estás seguro de que deseas eliminar al estudiante <strong id="studentName"></strong>?</p>
            <p class="warning-text">Esta acción no se puede deshacer.</p>
        </div>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Cancelar</button>
            <a href="#" id="confirmDelete" class="btn-danger">Eliminar Estudiante</a>
        </div>
    </div>
</div>

<style>
    /* === ESTILOS GESTIÓN DE ESTUDIANTES === */
    .students-management-container {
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
        display: flex;
        gap: 3rem;
    }

    .stat-item {
        text-align: center;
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
    }

    .filter-options select:focus {
        outline: none;
        border-color: #D4AF37;
    }

    /* Tabla de Estudiantes */
    .students-section {
        padding: 2rem;
    }

    .section-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .students-table-container {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 15px;
        border: 1px solid #333;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .students-table {
        width: 100%;
        border-collapse: collapse;
    }

    .students-table th {
        background: linear-gradient(135deg, #8B0000, #5A0000);
        color: #D4AF37;
        padding: 1.25rem 1rem;
        font-weight: 600;
        text-align: left;
        border-bottom: 2px solid #D4AF37;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .students-table th i {
        margin-right: 0.5rem;
    }

    .students-table td {
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #333;
        transition: background-color 0.3s ease;
    }

    .student-row:hover td {
        background: rgba(139, 0, 0, 0.1);
    }

    .student-row:last-child td {
        border-bottom: none;
    }

    /* Columnas específicas */
    .student-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .student-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: #1A1A1A;
    }

    .student-name {
        color: #D4AF37;
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0 0 0.25rem 0;
    }

    .student-email {
        color: #CCCCCC;
        font-size: 0.9rem;
        margin: 0;
    }

    .contact-info {
        font-size: 0.9rem;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .contact-item:last-child {
        margin-bottom: 0;
    }

    .contact-item i {
        color: #D4AF37;
        width: 16px;
    }

    .student-meta {
        font-size: 0.9rem;
    }

    .meta-item {
        margin-bottom: 0.5rem;
    }

    .meta-item:last-child {
        margin-bottom: 0;
    }

    .meta-item strong {
        color: #D4AF37;
    }

    .experience-level {
        color: #00D4AA;
        font-weight: 500;
    }

    .status-cell {
        text-align: center;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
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

    .new-badge {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .actions-cell {
        text-align: center;
    }

    .actions-menu {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
        margin-bottom: 0.5rem;
    }

    .action-btn {
        width: 35px;
        height: 35px;
        border: none;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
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

    .quick-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .quick-btn {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 0.8rem;
        transition: all 0.3s ease;
    }

    .payment-btn {
        background: rgba(34, 197, 94, 0.2);
        color: #22C55E;
    }

    .profile-btn {
        background: rgba(168, 85, 247, 0.2);
        color: #A855F7;
    }

    .quick-btn:hover {
        transform: scale(1.1);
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

    .warning-text {
        color: #EF4444;
        font-weight: 600;
        margin-top: 1rem;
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
            justify-content: space-around;
            gap: 1rem;
        }

        .filters-container {
            flex-direction: column;
            gap: 1rem;
        }

        .search-box {
            max-width: 100%;
        }

        .students-section {
            padding: 1rem;
        }

        .students-table-container {
            overflow-x: auto;
        }

        .students-table {
            min-width: 800px;
        }

        .modal-content {
            margin: 20% auto;
            width: 95%;
        }
    }
</style>

<script>
    function viewStudent(studentId) {
        window.location.href = `<?= BASE_URL ?>admin/students/profile/${studentId}`;
    }

    function confirmDelete(studentId, studentName) {
        const modal = document.getElementById('deleteModal');
        const studentNameElement = document.getElementById('studentName');
        const confirmLink = document.getElementById('confirmDelete');
        
        studentNameElement.textContent = studentName;
        confirmLink.href = `<?= BASE_URL ?>admin/students/delete/${studentId}`;
        
        modal.style.display = 'block';
    }

    function closeModal() {
        const modal = document.getElementById('deleteModal');
        modal.style.display = 'none';
    }

    function exportStudents() {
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
        const searchInput = document.getElementById('studentSearch');
        const statusFilter = document.getElementById('statusFilter');
        const studentRows = document.querySelectorAll('.student-row');

        function filterStudents() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusValue = statusFilter.value;

            studentRows.forEach(row => {
                const studentName = row.querySelector('.student-name').textContent.toLowerCase();
                const studentEmail = row.querySelector('.student-email').textContent.toLowerCase();
                const studentStatus = row.getAttribute('data-status');

                const matchesSearch = studentName.includes(searchTerm) || studentEmail.includes(searchTerm);
                const matchesStatus = !statusValue || studentStatus === statusValue;

                if (matchesSearch && matchesStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterStudents);
        statusFilter.addEventListener('change', filterStudents);
    });
</script>

<?php include APP . '/views/layouts/footer.php'; ?>