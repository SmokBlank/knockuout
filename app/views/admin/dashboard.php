<?php include APP . '/views/layouts/header.php'; ?>

<div class="dashboard-container">
    <!-- Header del Dashboard -->
    <section class="dashboard-header">
        <div class="header-content">
            <h1 class="dashboard-title">Panel de Control</h1>
            <p class="dashboard-subtitle">Gestión completa de Knockout Academy</p>
            <div class="admin-badge">
                <i class="fas fa-shield-alt"></i>
                <span>Administrador</span>
            </div>
        </div>
        <div class="header-stats">
            <div class="stat-pill">
                <i class="fas fa-sync-alt"></i>
                Actualizado hace 5 min
            </div>
        </div>
    </section>

    <!-- Tarjetas de Métricas Principales -->
    <section class="metrics-section">
        <div class="section-container">
            <div class="metrics-grid">
                <!-- Estudiantes -->
                <div class="metric-card students">
                    <a href="<?php echo BASE_URL; ?>admin/students" class="card-link">
                        <div class="card-icon">
                            <i class="fas fa-users"></i>
                            <div class="icon-glow"></div>
                        </div>
                        <div class="card-content">
                            <h3 class="metric-value"><?php echo $stats['total_students']; ?></h3>
                            <p class="metric-label">Estudiantes</p>
                            <div class="metric-trend">
                                <i class="fas fa-arrow-up"></i>
                                <span>+12% este mes</span>
                            </div>
                        </div>
                        <div class="card-action">
                            <span>Gestionar</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="card-glow"></div>
                    </a>
                </div>

                <!-- Maestros -->
                <div class="metric-card teachers">
                    <a href="<?php echo BASE_URL; ?>admin/teachers" class="card-link">
                        <div class="card-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <div class="icon-glow"></div>
                        </div>
                        <div class="card-content">
                            <h3 class="metric-value"><?php echo $stats['total_teachers']; ?></h3>
                            <p class="metric-label">Maestros</p>
                            <div class="metric-trend">
                                <i class="fas fa-check"></i>
                                <span>Todos activos</span>
                            </div>
                        </div>
                        <div class="card-action">
                            <span>Gestionar</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="card-glow"></div>
                    </a>
                </div>

                <!-- Disciplinas -->
                <div class="metric-card disciplines">
                    <a href="<?php echo BASE_URL; ?>admin/disciplines" class="card-link">
                        <div class="card-icon">
                            <i class="fas fa-fist-raised"></i>
                            <div class="icon-glow"></div>
                        </div>
                        <div class="card-content">
                            <h3 class="metric-value"><?php echo $stats['total_disciplines']; ?></h3>
                            <p class="metric-label">Disciplinas</p>
                            <div class="metric-trend">
                                <i class="fas fa-star"></i>
                                <span>6 populares</span>
                            </div>
                        </div>
                        <div class="card-action">
                            <span>Gestionar</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="card-glow"></div>
                    </a>
                </div>

                <!-- Solicitudes Pendientes -->
                <div class="metric-card requests">
                    <a href="<?php echo BASE_URL; ?>admin/access-requests" class="card-link">
                        <div class="card-icon">
                            <i class="fas fa-clock"></i>
                            <div class="icon-glow"></div>
                        </div>
                        <div class="card-content">
                            <h3 class="metric-value"><?php echo $stats['pending_requests']; ?></h3>
                            <p class="metric-label">Solicitudes</p>
                            <div class="metric-trend urgent">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>Pendientes</span>
                            </div>
                        </div>
                        <div class="card-action">
                            <span>Revisar</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <div class="card-glow"></div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Financiera -->
    <section class="financial-section">
        <div class="section-container">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-chart-line"></i>
                    Análisis Financiero
                </h2>
                <a href="<?php echo BASE_URL; ?>admin/reports" class="view-all">
                    Ver Reportes Completos
                    <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
            
            <div class="financial-grid">
                <!-- Ingresos del Mes -->
                <div class="financial-card revenue-month">
                    <a href="<?php echo BASE_URL; ?>admin/payments" class="card-link">
                        <div class="financial-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="financial-content">
                            <h3 class="financial-value">$<?php echo number_format($stats['revenue_month'], 2); ?></h3>
                            <p class="financial-label">Ingresos del Mes</p>
                            <div class="financial-details">
                                <div class="detail-item">
                                    <span class="detail-label">Meta:</span>
                                    <span class="detail-value">$15,000</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo min(($stats['revenue_month'] / 15000) * 100, 100); ?>%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="financial-badge success">
                            <i class="fas fa-trending-up"></i>
                            En crecimiento
                        </div>
                    </a>
                </div>

                <!-- Ingresos del Año -->
                <div class="financial-card revenue-year">
                    <a href="<?php echo BASE_URL; ?>admin/reports" class="card-link">
                        <div class="financial-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div class="financial-content">
                            <h3 class="financial-value">$<?php echo number_format($stats['revenue_year'], 2); ?></h3>
                            <p class="financial-label">Ingresos del Año</p>
                            <div class="financial-details">
                                <div class="detail-item">
                                    <span class="detail-label">Proyección:</span>
                                    <span class="detail-value">$180,000</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo min(($stats['revenue_year'] / 180000) * 100, 100); ?>%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="financial-badge info">
                            <i class="fas fa-chart-line"></i>
                            Estable
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Acciones Rápidas -->
    <section class="quick-actions-section">
        <div class="section-container">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-bolt"></i>
                    Acciones Rápidas
                </h2>
                <p class="section-subtitle">Tareas frecuentes del sistema</p>
            </div>
            
            <div class="actions-grid">
                <a href="<?php echo BASE_URL; ?>admin/users/create" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="action-content">
                        <h4>Registrar Usuario</h4>
                        <p>Agregar nuevo estudiante o maestro</p>
                    </div>
                    <div class="action-badge new">
                        <i class="fas fa-plus"></i>
                    </div>
                </a>

                <a href="<?php echo BASE_URL; ?>admin/disciplines/create" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div class="action-content">
                        <h4>Nueva Disciplina</h4>
                        <p>Crear nueva arte marcial</p>
                    </div>
                    <div class="action-badge hot">
                        <i class="fas fa-fire"></i>
                    </div>
                </a>

                <a href="<?php echo BASE_URL; ?>admin/payments/create" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <div class="action-content">
                        <h4>Registrar Pago</h4>
                        <p>Procesar mensualidad</p>
                    </div>
                    <div class="action-badge urgent">
                        <i class="fas fa-clock"></i>
                    </div>
                </a>

                <a href="<?php echo BASE_URL; ?>admin/access-requests" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="action-content">
                        <h4>Revisar Solicitudes</h4>
                        <p>Gestionar acceso de maestros</p>
                    </div>
                    <div class="action-badge warning">
                        <i class="fas fa-exclamation"></i>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Sistema Info -->
    <section class="system-info-section">
        <div class="section-container">
            <div class="system-card">
                <div class="system-header">
                    <div class="system-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="system-content">
                        <h3>Sistema Knockout</h3>
                        <p>Gestión completa de tu academia de artes marciales</p>
                    </div>
                </div>
                <div class="system-stats">
                    <div class="system-stat">
                        <span class="stat-value">99.9%</span>
                        <span class="stat-label">Uptime</span>
                    </div>
                    <div class="system-stat">
                        <span class="stat-value">256</span>
                        <span class="stat-label">Usuarios Activos</span>
                    </div>
                    <div class="system-stat">
                        <span class="stat-value">24/7</span>
                        <span class="stat-label">Soporte</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    /* === ESTILOS DASHBOARD PROFESIONAL === */
    .dashboard-container {
        background: linear-gradient(135deg, #0A0A0A 0%, #1A1A1A 100%);
        color: #FFFFFF;
        min-height: 100vh;
        padding: 0;
    }

    /* Header del Dashboard */
    .dashboard-header {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.9) 0%, rgba(90, 0, 0, 0.8) 100%);
        padding: 3rem 2rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 3px solid #D4AF37;
    }

    .header-content {
        flex: 1;
    }

    .dashboard-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #D4AF37;
        margin-bottom: 0.5rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .dashboard-subtitle {
        color: #FFFFFF;
        font-size: 1.1rem;
        margin-bottom: 1rem;
        opacity: 0.9;
    }

    .admin-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(212, 175, 55, 0.2);
        color: #D4AF37;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        border: 1px solid rgba(212, 175, 55, 0.3);
        font-weight: 600;
    }

    .header-stats {
        text-align: right;
    }

    .stat-pill {
        background: rgba(255, 255, 255, 0.1);
        color: #CCCCCC;
        padding: 0.5rem 1rem;
        border-radius: 15px;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Secciones */
    .section-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .metrics-section, .financial-section, .quick-actions-section, .system-info-section {
        padding: 3rem 0;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.8rem;
        color: #D4AF37;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 700;
    }

    .section-subtitle {
        color: #CCCCCC;
        margin-top: 0.5rem;
    }

    .view-all {
        color: #D4AF37;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }

    .view-all:hover {
        color: #FFFFFF;
        transform: translateX(3px);
    }

    /* Grid de Métricas */
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .metric-card {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 20px;
        border: 2px solid #333;
        padding: 2rem;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .metric-card:hover {
        transform: translateY(-8px);
        border-color: #8B0000;
        box-shadow: 0 15px 35px rgba(139, 0, 0, 0.3);
    }

    .card-link {
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }

    .card-icon {
        position: relative;
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #8B0000, #5A0000);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: #D4AF37;
        margin-bottom: 1.5rem;
    }

    .icon-glow {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at center, rgba(212, 175, 55, 0.3) 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .metric-card:hover .icon-glow {
        opacity: 1;
    }

    .metric-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: #D4AF37;
        margin-bottom: 0.5rem;
        line-height: 1;
    }

    .metric-label {
        color: #FFFFFF;
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .metric-trend {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #00D4AA;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .metric-trend.urgent {
        color: #FF6B6B;
    }

    .card-action {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid #333;
        color: #D4AF37;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .metric-card:hover .card-action {
        transform: translateX(5px);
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
    }

    .metric-card:hover .card-glow {
        opacity: 1;
    }

    /* Sección Financiera */
    .financial-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 1.5rem;
    }

    .financial-card {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 20px;
        border: 2px solid #333;
        padding: 2rem;
        transition: all 0.4s ease;
        position: relative;
    }

    .financial-card:hover {
        transform: translateY(-5px);
        border-color: #D4AF37;
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.2);
    }

    .financial-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #1A1A1A;
        margin-bottom: 1.5rem;
    }

    .financial-value {
        font-size: 2.2rem;
        font-weight: 800;
        color: #D4AF37;
        margin-bottom: 0.5rem;
    }

    .financial-label {
        color: #FFFFFF;
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    .financial-details {
        margin-bottom: 1.5rem;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .detail-label {
        color: #CCCCCC;
        font-size: 0.9rem;
    }

    .detail-value {
        color: #FFFFFF;
        font-weight: 600;
    }

    .progress-bar {
        width: 100%;
        height: 6px;
        background: #333;
        border-radius: 3px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #D4AF37, #8B0000);
        border-radius: 3px;
        transition: width 1s ease;
    }

    .financial-badge {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        padding: 0.5rem 1rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .financial-badge.success {
        background: rgba(0, 212, 170, 0.2);
        color: #00D4AA;
        border: 1px solid rgba(0, 212, 170, 0.3);
    }

    .financial-badge.info {
        background: rgba(59, 130, 246, 0.2);
        color: #3B82F6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }

    /* Acciones Rápidas */
    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .action-card {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 15px;
        border: 2px solid #333;
        padding: 1.5rem;
        text-decoration: none;
        color: inherit;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .action-card:hover {
        transform: translateY(-5px);
        border-color: #8B0000;
        box-shadow: 0 10px 25px rgba(139, 0, 0, 0.2);
    }

    .action-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #8B0000, #5A0000);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #D4AF37;
        margin-bottom: 1rem;
    }

    .action-content h4 {
        color: #D4AF37;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .action-content p {
        color: #CCCCCC;
        font-size: 0.9rem;
        margin: 0;
    }

    .action-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
    }

    .action-badge.new { background: #00D4AA; color: #1A1A1A; }
    .action-badge.hot { background: #FF6B6B; color: #FFFFFF; }
    .action-badge.urgent { background: #FFD93D; color: #1A1A1A; }
    .action-badge.warning { background: #FFA726; color: #1A1A1A; }

    /* Sistema Info */
    .system-card {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 20px;
        border: 2px solid #333;
        padding: 2rem;
        text-align: center;
    }

    .system-header {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .system-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #8B0000, #5A0000);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #D4AF37;
    }

    .system-content h3 {
        color: #D4AF37;
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }

    .system-content p {
        color: #CCCCCC;
        margin: 0;
    }

    .system-stats {
        display: flex;
        justify-content: center;
        gap: 3rem;
    }

    .system-stat {
        text-align: center;
    }

    .stat-value {
        display: block;
        font-size: 1.8rem;
        font-weight: 800;
        color: #D4AF37;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        color: #CCCCCC;
        font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
            padding: 2rem 1rem;
        }

        .dashboard-title {
            font-size: 2rem;
        }

        .section-container {
            padding: 0 1rem;
        }

        .metrics-grid, .financial-grid, .actions-grid {
            grid-template-columns: 1fr;
        }

        .section-header {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .system-stats {
            flex-direction: column;
            gap: 1.5rem;
        }

        .financial-badge {
            position: static;
            margin-top: 1rem;
            justify-content: center;
        }
    }
</style>

<?php include APP . '/views/layouts/footer.php'; ?>