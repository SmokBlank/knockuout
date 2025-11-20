<?php include APP . '/views/layouts/header.php'; ?>

<div class="teachers-management-container">
    <!-- Header de Gestión -->
    <section class="management-header">
        <div class="header-content">
            <div class="header-main">
                <h1 class="page-title">
                    <i class="fas fa-user-tie"></i>
                    Perfil de Instructor
                </h1>
                <p class="page-subtitle">Información detallada del instructor</p>
            </div>
            <div class="header-actions">
                <a href="<?= BASE_URL ?>admin/teachers" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Volver a Instructores
                </a>
                <a href="<?= BASE_URL ?>admin/teachers/edit/<?= $teacher['id'] ?>" class="btn-primary">
                    <i class="fas fa-edit"></i>
                    Editar Instructor
                </a>
            </div>
        </div>
    </section>

    <!-- Información del Instructor -->
    <section class="teachers-section">
        <div class="section-container">
            <div class="profile-container">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?php if (!empty($teacher['photo'])): ?>
                            <img src="<?= BASE_URL . 'uploads/teachers/' . htmlspecialchars($teacher['photo']) ?>" 
                                 alt="<?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?>">
                        <?php else: ?>
                            <i class="fas fa-user-tie"></i>
                        <?php endif; ?>
                    </div>
                    <div class="profile-info">
                        <h1 class="profile-name"><?= htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) ?></h1>
                        <p class="profile-email"><?= htmlspecialchars($teacher['email']) ?></p>
                        <p class="profile-specialty">Especialidad: <?= htmlspecialchars($teacher['specialty'] ?? 'No especificada') ?></p>
                        <div class="profile-status">
                            <span class="status-badge <?= $teacher['status'] == 'active' ? 'status-active' : 'status-inactive' ?>">
                                <i class="fas fa-circle"></i>
                                <?= $teacher['status'] == 'active' ? 'Activo' : 'Inactivo' ?>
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
                                <span class="detail-value"><?= !empty($teacher['phone']) ? htmlspecialchars($teacher['phone']) : 'No registrado' ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Cédula:</span>
                                <span class="detail-value"><?= !empty($teacher['ci']) ? htmlspecialchars($teacher['ci']) : 'No registrada' ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Fecha de Nacimiento:</span>
                                <span class="detail-value"><?= !empty($teacher['birth_date']) ? date('d/m/Y', strtotime($teacher['birth_date'])) : 'No registrada' ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Género:</span>
                                <span class="detail-value">
                                    <?php
                                    if (isset($teacher['gender']) && !empty($teacher['gender'])) {
                                        switch($teacher['gender']) {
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
                                <span class="detail-value"><?= !empty($teacher['address']) ? htmlspecialchars($teacher['address']) : 'No registrada' ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Información Profesional -->
                    <div class="profile-card">
                        <h3 class="card-title">
                            <i class="fas fa-briefcase"></i>
                            Información Profesional
                        </h3>
                        <div class="profile-details">
                            <div class="detail-row">
                                <span class="detail-label">Especialidad:</span>
                                <span class="detail-value"><?= !empty($teacher['specialty']) ? htmlspecialchars($teacher['specialty']) : 'No especificada' ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Título/Grado:</span>
                                <span class="detail-value"><?= !empty($teacher['degree']) ? htmlspecialchars($teacher['degree']) : 'No especificado' ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Años de Experiencia:</span>
                                <span class="detail-value"><?= isset($teacher['experience_years']) ? $teacher['experience_years'] . ' años' : 'No especificada' ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Tarifa por Hora:</span>
                                <span class="detail-value"><?= isset($teacher['hourly_rate']) ? '$' . number_format($teacher['hourly_rate'], 2) : 'No especificada' ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Club/Escuela:</span>
                                <span class="detail-value"><?= !empty($teacher['club_school']) ? htmlspecialchars($teacher['club_school']) : 'No especificado' ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Fecha de Ingreso:</span>
                                <span class="detail-value"><?= !empty($teacher['join_date']) ? date('d/m/Y', strtotime($teacher['join_date'])) : 'No registrada' ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Logros y Biografía -->
                    <div class="profile-card">
                        <h3 class="card-title">
                            <i class="fas fa-trophy"></i>
                            Logros y Biografía
                        </h3>
                        <div class="profile-details">
                            <div class="detail-row-full">
                                <span class="detail-label">Logros:</span>
                                <span class="detail-value"><?= !empty($teacher['achievements']) ? htmlspecialchars($teacher['achievements']) : 'No hay logros registrados' ?></span>
                            </div>
                            <div class="detail-row-full">
                                <span class="detail-label">Biografía:</span>
                                <span class="detail-value"><?= !empty($teacher['bio']) ? htmlspecialchars($teacher['bio']) : 'No hay biografía registrada' ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Disciplinas que Enseña -->
                    <div class="profile-card">
                        <h3 class="card-title">
                            <i class="fas fa-fist-raised"></i>
                            Disciplinas que Enseña
                        </h3>
                        <div class="profile-details">
                            <?php if (!empty($disciplines)): ?>
                                <div class="disciplines-grid">
                                    <?php foreach ($disciplines as $discipline): ?>
                                        <div class="discipline-badge">
                                            <i class="fas fa-<?= getDisciplineIcon($discipline['name'] ?? 'fist-raised') ?>"></i>
                                            <?= htmlspecialchars($discipline['name']) ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">El instructor no está asignado a ninguna disciplina</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Notas Adicionales -->
                    <?php if (!empty($teacher['notes'])): ?>
                    <div class="profile-card">
                        <h3 class="card-title">
                            <i class="fas fa-sticky-note"></i>
                            Notas Adicionales
                        </h3>
                        <div class="profile-details">
                            <div class="detail-row-full">
                                <span class="detail-value"><?= htmlspecialchars($teacher['notes']) ?></span>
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

.profile-specialty {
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

.detail-row-full {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    padding: 0.5rem 0;
    border-bottom: 1px solid #333;
}

.detail-row-full:last-child {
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

.detail-row-full .detail-value {
    background: rgba(255, 255, 255, 0.05);
    padding: 0.75rem;
    border-radius: 8px;
    border-left: 3px solid #8B0000;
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

    .profile-avatar {
        width: 100px;
        height: 100px;
        font-size: 2rem;
    }

    .profile-name {
        font-size: 1.5rem;
    }
}
</style>

<?php 
// Función auxiliar para obtener iconos de disciplinas
function getDisciplineIcon($disciplineName) {
    $icons = [
        'karate' => 'fist-raised',
        'taekwondo' => 'shoe-prints',
        'judô' => 'user-friends',
        'kung-fu' => 'dragon',
        'muay thai' => 'fist-raised',
        'jiu-jitsu' => 'hands',
        'boxeo' => 'fist-raised',
        'kickboxing' => 'shoe-prints',
        'aikido' => 'user-ninja',
        'capoeira' => 'music',
        'kendo' => 'sword',
        'wing chun' => 'hand-rock'
    ];
    
    $disciplineLower = strtolower($disciplineName);
    foreach ($icons as $key => $icon) {
        if (strpos($disciplineLower, $key) !== false) {
            return $icon;
        }
    }
    
    return 'fist-raised'; // Icono por defecto
}
?>

<?php include APP . '/views/layouts/footer.php'; ?>