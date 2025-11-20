<?php include APP . '/views/layouts/header.php'; ?>

<div class="teachers-management-container">
    <!-- Header de Gestión -->
    <section class="management-header">
        <div class="header-content">
            <div class="header-main">
                <h1 class="page-title">
                    <i class="fas fa-user-graduate"></i>
                    Perfil de Estudiante
                </h1>
                <p class="page-subtitle">Información detallada del estudiante</p>
            </div>
            <div class="header-actions">
                <a href="<?= BASE_URL ?>admin/students" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Volver a Estudiantes
                </a>
                <a href="<?= BASE_URL ?>admin/students/edit/<?= $student['id'] ?>" class="btn-primary">
                    <i class="fas fa-edit"></i>
                    Editar Estudiante
                </a>
            </div>
        </div>
    </section>

    <!-- Información del Estudiante -->
    <section class="teachers-section">
        <div class="section-container">
            <div class="profile-container">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?php if (!empty($student['photo'])): ?>
                            <img src="<?= BASE_URL . 'uploads/students/' . htmlspecialchars($student['photo']) ?>" 
                                 alt="<?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>">
                        <?php else: ?>
                            <i class="fas fa-user-graduate"></i>
                        <?php endif; ?>
                    </div>
                    <div class="profile-info">
                        <h1 class="profile-name"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></h1>
                        <p class="profile-email"><?= htmlspecialchars($student['email']) ?></p>
                        <p class="profile-ci">CI: <?= htmlspecialchars($student['ci'] ?? 'No registrada') ?></p>
                        <div class="profile-status">
                            <span class="status-badge <?= $student['status'] == 'active' ? 'status-active' : 'status-inactive' ?>">
                                <i class="fas fa-circle"></i>
                                <?= $student['status'] == 'active' ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="profile-content">
                    <!-- Información Personal -->
                    <div class="profile-card">
                        <h3 class="card-title">
                            <i class="fas fa-user"></i>
                            Información Personal
                        </h3>
                        <div class="profile-details">
                            <div class="detail-row">
                                <span class="detail-label">Teléfono:</span>
                                <span class="detail-value"><?= htmlspecialchars($student['phone'] ?? 'No registrado') ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Fecha de Nacimiento:</span>
                                <span class="detail-value"><?= !empty($student['birth_date']) ? date('d/m/Y', strtotime($student['birth_date'])) : 'No registrada' ?></span>
                            </div>
                            <div class="detail-row">
    <span class="detail-label">Género:</span>
    <span class="detail-value">
        <?php
        if (isset($student['gender']) && !empty($student['gender'])) {
            switch($student['gender']) {
                case 'male':
                    echo 'Masculino';
                    break;
                case 'female':
                    echo 'Femenino';
                    break;
                case 'other':
                    echo 'Otro';
                    break;
                default:
                    echo 'No especificado';
            }
        } else {
            echo 'No especificado';
        }
        ?>
    </span>
</div>
                            <div class="detail-row">
                                <span class="detail-label">Dirección:</span>
                                <span class="detail-value"><?= htmlspecialchars($student['address'] ?? 'No registrada') ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Fecha de Ingreso:</span>
                                <span class="detail-value"><?= !empty($student['join_date']) ? date('d/m/Y', strtotime($student['join_date'])) : 'No registrada' ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Información de Contacto de Emergencia -->
                    <div class="profile-card">
                        <h3 class="card-title">
                            <i class="fas fa-phone-alt"></i>
                            Contacto de Emergencia
                        </h3>
                        <div class="profile-details">
                            <div class="detail-row">
                                <span class="detail-value"><?= htmlspecialchars($student['emergency_contact'] ?? 'No registrado') ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Condiciones Médicas -->
                    <div class="profile-card">
                        <h3 class="card-title">
                            <i class="fas fa-heartbeat"></i>
                            Condiciones Médicas
                        </h3>
                        <div class="profile-details">
                            <div class="detail-row">
                                <span class="detail-value"><?= htmlspecialchars($student['medical_conditions'] ?? 'Ninguna condición médica registrada') ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Disciplinas Inscritas -->
                    <div class="profile-card">
                        <h3 class="card-title">
                            <i class="fas fa-fist-raised"></i>
                            Disciplinas Inscritas
                        </h3>
                        <div class="profile-details">
                            <?php if (!empty($disciplines)): ?>
                                <div class="disciplines-grid">
                                    <?php foreach ($disciplines as $discipline): ?>
                                        <div class="discipline-badge">
                                            <i class="fas fa-<?= getDisciplineIcon($discipline['name']) ?>"></i>
                                            <?= htmlspecialchars($discipline['name']) ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">El estudiante no está inscrito en ninguna disciplina</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Notas Adicionales -->
                    <?php if (!empty($student['notes'])): ?>
                    <div class="profile-card">
                        <h3 class="card-title">
                            <i class="fas fa-sticky-note"></i>
                            Notas Adicionales
                        </h3>
                        <div class="profile-details">
                            <div class="detail-row">
                                <span class="detail-value"><?= htmlspecialchars($student['notes']) ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .profile-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 2rem;
        padding: 2rem;
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 20px;
        border: 2px solid #333;
        margin-bottom: 2rem;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #8B0000, #5A0000);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: #D4AF37;
        overflow: hidden;
        border: 4px solid #D4AF37;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .profile-info {
        flex: 1;
    }

    .profile-name {
        color: #D4AF37;
        font-size: 2rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
    }

    .profile-email {
        color: #CCCCCC;
        font-size: 1.1rem;
        margin: 0 0 0.5rem 0;
    }

    .profile-ci {
        color: #888;
        font-size: 0.9rem;
        margin: 0 0 1rem 0;
    }

    .profile-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 1.5rem;
    }

    .profile-card {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 15px;
        border: 2px solid #333;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }

    .profile-card:hover {
        border-color: #8B0000;
        transform: translateY(-2px);
    }

    .card-title {
        color: #D4AF37;
        font-size: 1.2rem;
        font-weight: 600;
        margin: 0 0 1rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border-bottom: 1px solid #333;
        padding-bottom: 0.5rem;
    }

    .profile-details {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid #333;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: #888;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .detail-value {
        color: #FFFFFF;
        font-weight: 500;
    }

    .disciplines-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .discipline-badge {
        background: rgba(212, 175, 55, 0.2);
        color: #D4AF37;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border: 1px solid rgba(212, 175, 55, 0.3);
    }

    .text-muted {
        color: #888;
        font-style: italic;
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

    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column;
            text-align: center;
        }

        .profile-content {
            grid-template-columns: 1fr;
        }

        .detail-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }
    }
</style>

<?php include APP . '/views/layouts/footer.php'; ?>