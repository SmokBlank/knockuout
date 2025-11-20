<?php include APP . '/views/layouts/header.php'; ?>

<div class="teachers-container">
    <!-- Hero Section Maestros -->
    <section class="teachers-hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1 class="hero-title">NUESTROS MAESTROS</h1>
                <p class="hero-subtitle">Guías expertos que forjan guerreros excepcionales</p>
                <div class="hero-decoration">
                    <div class="decoration-line"></div>
                    <i class="fas fa-chalkboard-teacher decoration-icon"></i>
                    <div class="decoration-line"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Grid de Maestros -->
    <section class="teachers-section">
        <div class="section-container">
            <?php if (!empty($teachers)): ?>
                <div class="teachers-grid">
                    <?php foreach ($teachers as $teacher): ?>
                        <div class="teacher-card">
                            <div class="card-inner">
                                <div class="card-front">
                                    <div class="teacher-image-container">
                                        <img src="<?php echo BASE_URL; ?>assets/images/teachers/teacher-<?php echo $teacher['id']; ?>.jpg" 
                                             alt="<?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?>" 
                                             class="teacher-image"
                                             onerror="this.src='https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                                        <div class="image-overlay"></div>
                                        <div class="teacher-badge">
                                            <i class="fas fa-award"></i>
                                        </div>
                                    </div>
                                    <div class="teacher-info">
                                        <h3 class="teacher-name"><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?></h3>
                                        <p class="teacher-title"><?php echo htmlspecialchars($teacher['degree'] ?? 'Maestro Certificado'); ?></p>
                                        <div class="teacher-specialty">
                                            <i class="fas fa-fist-raised"></i>
                                            <span>Especialista en Artes Marciales</span>
                                        </div>
                                    </div>
                                    <div class="card-hover-indicator">
                                        <span>Ver perfil completo</span>
                                        <i class="fas fa-chevron-down"></i>
                                    </div>
                                </div>
                                <div class="card-back">
                                    <div class="card-content">
                                        <div class="back-header">
                                            <h4><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?></h4>
                                            <p class="back-title"><?php echo htmlspecialchars($teacher['degree'] ?? 'Maestro Certificado'); ?></p>
                                        </div>
                                        
                                        <div class="teacher-bio">
                                            <p><?php echo htmlspecialchars($teacher['bio'] ?? 'Instructor con amplia experiencia en artes marciales y formación de estudiantes.'); ?></p>
                                        </div>

                                        <div class="teacher-stats">
                                            <div class="stat-item">
                                                <div class="stat-number">15+</div>
                                                <div class="stat-label">Años Exp.</div>
                                            </div>
                                            <div class="stat-item">
                                                <div class="stat-number">500+</div>
                                                <div class="stat-label">Estudiantes</div>
                                            </div>
                                            <div class="stat-item">
                                                <div class="stat-number">25+</div>
                                                <div class="stat-label">Certificaciones</div>
                                            </div>
                                        </div>

                                        <div class="teacher-expertise">
                                            <h5>Especialidades</h5>
                                            <div class="expertise-tags">
                                                <span class="expertise-tag">Karate</span>
                                                <span class="expertise-tag">Taekwondo</span>
                                                <span class="expertise-tag">Defensa Personal</span>
                                            </div>
                                        </div>

                                        <div class="card-actions">
                                            <button class="btn-contact" onclick="location.href='<?= BASE_URL ?>contact'">
                                                <i class="fas fa-envelope"></i>
                                                Contactar
                                            </button>
                                            <button class="btn-back" onclick="toggleTeacherCard(this)">
                                                <i class="fas fa-undo"></i>
                                                Volver
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-glow"></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>Nuestro equipo de maestros</h3>
                    <p>Estamos reclutando a los mejores instructores para ti</p>
                    <a href="<?= BASE_URL ?>contact" class="custom-btn contact-btn">
                        <i class="fas fa-user-tie"></i>
                        ¿Eres instructor?
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="teachers-cta">
        <div class="cta-container">
            <div class="cta-content">
                <h2>¿Quieres entrenar con los mejores?</h2>
                <p>Nuestros maestros están comprometidos con tu crecimiento marcial y personal</p>
                <div class="cta-buttons">
                    <a href="<?= BASE_URL ?>register" class="cta-button primary">
                        <i class="fas fa-user-plus"></i>
                        Inscribirse Ahora
                    </a>
                    <a href="<?= BASE_URL ?>disciplines" class="cta-button secondary">
                        <i class="fas fa-fist-raised"></i>
                        Ver Disciplinas
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    /* === ESTILOS PÁGINA MAESTROS === */
    .teachers-container {
        background-color: #0A0A0A;
        color: #FFFFFF;
        min-height: 100vh;
    }

    /* Hero Section */
    .teachers-hero {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.85) 0%, rgba(90, 0, 0, 0.75) 100%), 
                    url('https://images.unsplash.com/photo-1599058917765-a780eda07a3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
        min-height: 50vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
    }

    .hero-overlay {
        background: rgba(0, 0, 0, 0.6);
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    .hero-content {
        max-width: 800px;
        padding: 2rem;
    }

    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        color: #D4AF37;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 1rem;
        text-shadow: 3px 3px 6px rgba(0,0,0,0.5);
    }

    .hero-subtitle {
        font-size: 1.2rem;
        color: #FFFFFF;
        margin-bottom: 2rem;
        font-weight: 500;
    }

    .hero-decoration {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        margin-top: 2rem;
    }

    .decoration-line {
        width: 80px;
        height: 2px;
        background: linear-gradient(90deg, transparent, #D4AF37, transparent);
    }

    .decoration-icon {
        font-size: 1.5rem;
        color: #D4AF37;
        animation: pulse 2s infinite;
    }

    /* Teachers Grid */
    .teachers-section {
        padding: 5rem 2rem;
        background: #0A0A0A;
    }

    .section-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .teachers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
        gap: 2.5rem;
    }

    /* Teacher Cards */
    .teacher-card {
        position: relative;
        height: 500px;
        perspective: 1000px;
        cursor: pointer;
    }

    .card-inner {
        position: relative;
        width: 100%;
        height: 100%;
        transition: transform 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform-style: preserve-3d;
    }

    .teacher-card.flipped .card-inner {
        transform: rotateY(180deg);
    }

    .card-front, .card-back {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        border-radius: 20px;
        overflow: hidden;
    }

    .card-front {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border: 2px solid #333;
        transition: all 0.4s ease;
        display: flex;
        flex-direction: column;
    }

    .card-back {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border: 2px solid #8B0000;
        transform: rotateY(180deg);
        padding: 2rem;
    }

    .teacher-card:hover .card-front {
        border-color: #8B0000;
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(139, 0, 0, 0.4);
    }

    /* Front Card Styles */
    .teacher-image-container {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .teacher-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .teacher-card:hover .teacher-image {
        transform: scale(1.05);
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.8) 100%);
    }

    .teacher-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1A1A1A;
        font-size: 1.2rem;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .teacher-info {
        padding: 2rem;
        text-align: center;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .teacher-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: #D4AF37;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .teacher-title {
        color: #CCCCCC;
        font-size: 1rem;
        margin-bottom: 1rem;
        font-weight: 500;
    }

    .teacher-specialty {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        color: #999;
        font-size: 0.9rem;
    }

    .teacher-specialty i {
        color: #D4AF37;
    }

    .card-hover-indicator {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        color: #CCCCCC;
        font-size: 0.9rem;
        padding: 1rem;
        opacity: 0;
        transition: all 0.3s ease;
        border-top: 1px solid #333;
    }

    .teacher-card:hover .card-hover-indicator {
        opacity: 1;
        transform: translateY(-5px);
    }

    /* Back Card Styles */
    .back-header {
        text-align: center;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #333;
        padding-bottom: 1rem;
    }

    .back-header h4 {
        font-size: 1.4rem;
        color: #D4AF37;
        margin-bottom: 0.5rem;
    }

    .back-title {
        color: #CCCCCC;
        font-size: 1rem;
    }

    .teacher-bio {
        color: #CCCCCC;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
    }

    .teacher-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-item {
        text-align: center;
        padding: 1rem;
        background: rgba(139, 0, 0, 0.1);
        border-radius: 10px;
        border: 1px solid rgba(139, 0, 0, 0.3);
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: #D4AF37;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        font-size: 0.8rem;
        color: #CCCCCC;
    }

    .teacher-expertise {
        margin-bottom: 1.5rem;
    }

    .teacher-expertise h5 {
        color: #D4AF37;
        margin-bottom: 0.75rem;
        font-size: 1rem;
    }

    .expertise-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .expertise-tag {
        background: rgba(212, 175, 55, 0.1);
        color: #D4AF37;
        padding: 0.4rem 0.8rem;
        border-radius: 15px;
        font-size: 0.8rem;
        border: 1px solid rgba(212, 175, 55, 0.3);
    }

    .card-actions {
        display: flex;
        gap: 1rem;
        margin-top: auto;
    }

    .btn-contact, .btn-back {
        flex: 1;
        padding: 0.75rem 1rem;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-contact {
        background: linear-gradient(135deg, #8B0000, #5A0000);
        color: #FFFFFF;
    }

    .btn-contact:hover {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
        transform: translateY(-2px);
    }

    .btn-back {
        background: transparent;
        color: #CCCCCC;
        border: 1px solid #666;
    }

    .btn-back:hover {
        background: #333;
        color: #FFFFFF;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        font-size: 4rem;
        color: #D4AF37;
        margin-bottom: 1.5rem;
    }

    .empty-state h3 {
        color: #D4AF37;
        margin-bottom: 1rem;
        font-size: 1.8rem;
    }

    .empty-state p {
        color: #CCCCCC;
        margin-bottom: 2rem;
        font-size: 1.1rem;
    }

    .contact-btn {
        background: linear-gradient(135deg, #8B0000, #5A0000);
        color: #FFFFFF;
        padding: 1rem 2rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .contact-btn:hover {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
        transform: translateY(-2px);
    }

    /* CTA Section */
    .teachers-cta {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        padding: 4rem 2rem;
        border-top: 3px solid #8B0000;
    }

    .cta-container {
        max-width: 800px;
        margin: 0 auto;
        text-align: center;
    }

    .cta-content h2 {
        font-size: 2.2rem;
        color: #D4AF37;
        margin-bottom: 1rem;
    }

    .cta-content p {
        color: #CCCCCC;
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }

    .cta-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .cta-button {
        padding: 1rem 2rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .cta-button.primary {
        background: linear-gradient(135deg, #8B0000, #5A0000);
        color: #FFFFFF;
    }

    .cta-button.primary:hover {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
        transform: translateY(-2px);
    }

    .cta-button.secondary {
        background: transparent;
        color: #D4AF37;
        border: 2px solid #D4AF37;
    }

    .cta-button.secondary:hover {
        background: #D4AF37;
        color: #1A1A1A;
        transform: translateY(-2px);
    }

    /* Card Glow Effect */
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

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }

        .teachers-grid {
            grid-template-columns: 1fr;
        }

        .teacher-card {
            height: 450px;
        }

        .teacher-stats {
            grid-template-columns: 1fr;
        }

        .card-actions {
            flex-direction: column;
        }

        .cta-buttons {
            flex-direction: column;
            align-items: center;
        }

        .cta-button {
            width: 100%;
            max-width: 300px;
            justify-content: center;
        }
    }
</style>

<script>
    function toggleTeacherCard(element) {
        const card = element.closest('.teacher-card');
        card.classList.toggle('flipped');
    }

    // Auto-flip on click for front side
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.teacher-card');
        cards.forEach(card => {
            card.addEventListener('click', function(e) {
                if (!e.target.closest('.card-back')) {
                    this.classList.toggle('flipped');
                }
            });
        });
    });
</script>

<?php include APP . '/views/layouts/footer.php'; ?>