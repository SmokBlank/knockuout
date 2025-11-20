<?php include APP . '/views/layouts/header.php'; ?>

<div class="disciplines-container">
    <!-- Hero Section Disciplinas -->
    <section class="disciplines-hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1 class="hero-title">NUESTRAS DISCIPLINAS</h1>
                <p class="hero-subtitle">Descubre el arte marcial que se adapte a tu espíritu guerrero</p>
                <div class="hero-decoration">
                    <div class="decoration-line"></div>
                    <i class="fas fa-fist-raised decoration-icon"></i>
                    <div class="decoration-line"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Grid de Disciplinas -->
    <section class="disciplines-section">
        <div class="section-container">
            <?php if (!empty($disciplines)): ?>
                <div class="disciplines-grid">
                    <?php foreach ($disciplines as $discipline): ?>
                        <div class="discipline-card">
                            <div class="card-inner">
                                <div class="card-front">
                                    <div class="card-icon">
                                        <?php 
                                        $icon = 'fas fa-fist-raised';
                                        switch(strtolower($discipline['name'])) {
                                            case 'karate': $icon = 'fas fa-hand-rock'; break;
                                            case 'taekwondo': $icon = 'fas fa-shoe-prints'; break;
                                            case 'jiu-jitsu': $icon = 'fas fa-people-carry'; break;
                                            case 'muay thai': $icon = 'fas fa-fist-raised'; break;
                                            case 'kung fu': $icon = 'fas fa-dragon'; break;
                                            case 'boxeo': $icon = 'fas fa-boxing-glove'; break;
                                            default: $icon = 'fas fa-fist-raised';
                                        }
                                        ?>
                                        <i class="<?php echo $icon; ?>"></i>
                                    </div>
                                    <h3 class="discipline-name"><?php echo htmlspecialchars($discipline['name']); ?></h3>
                                    <div class="price-tag">
                                        $<?php echo number_format($discipline['price'], 0); ?>/mes
                                    </div>
                                    <div class="card-hover-indicator">
                                        <span>Ver detalles</span>
                                        <i class="fas fa-chevron-right"></i>
                                    </div>
                                </div>
                                <div class="card-back">
                                    <div class="card-content">
                                        <h4><?php echo htmlspecialchars($discipline['name']); ?></h4>
                                        <p class="discipline-description"><?php echo htmlspecialchars($discipline['description']); ?></p>
                                        
                                        <div class="discipline-details">
                                            <div class="detail-item">
                                                <i class="fas fa-clock"></i>
                                                <div>
                                                    <strong>Horario</strong>
                                                    <span><?php echo htmlspecialchars($discipline['schedule']); ?></span>
                                                </div>
                                            </div>
                                            <div class="detail-item">
                                                <i class="fas fa-user-tie"></i>
                                                <div>
                                                    <strong>Instructor</strong>
                                                    <span>Maestro Certificado</span>
                                                </div>
                                            </div>
                                            <div class="detail-item">
                                                <i class="fas fa-chart-line"></i>
                                                <div>
                                                    <strong>Nivel</strong>
                                                    <span>Todos los niveles</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card-actions">
                                            <button class="btn-inscribirse" onclick="location.href='<?= BASE_URL ?>register'">
                                                <i class="fas fa-user-plus"></i>
                                                Inscribirse
                                            </button>
                                            <button class="btn-info" onclick="toggleCard(this)">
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
                        <i class="fas fa-fist-raised"></i>
                    </div>
                    <h3>Próximamente más disciplinas</h3>
                    <p>Estamos trabajando para traerte las mejores artes marciales</p>
                    <a href="<?= BASE_URL ?>contact" class="custom-btn contact-btn">
                        <i class="fas fa-envelope"></i>
                        Contáctanos
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="disciplines-cta">
        <div class="cta-container">
            <div class="cta-content">
                <h2>¿No encuentras tu disciplina ideal?</h2>
                <p>Contáctanos y te ayudaremos a elegir la mejor opción para ti</p>
                <a href="<?= BASE_URL ?>contact" class="cta-button">
                    <i class="fas fa-comments"></i>
                    Consultar Disponibilidad
                </a>
            </div>
        </div>
    </section>
</div>

<style>
    /* === ESTILOS PÁGINA DISCIPLINAS === */
    .disciplines-container {
        background-color: #0A0A0A;
        color: #FFFFFF;
        min-height: 100vh;
    }

    /* Hero Section */
    .disciplines-hero {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.85) 0%, rgba(90, 0, 0, 0.75) 100%), 
                    url('https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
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

    /* Disciplines Grid */
    .disciplines-section {
        padding: 5rem 2rem;
        background: #0A0A0A;
    }

    .section-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .disciplines-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
    }

    /* Discipline Cards */
    .discipline-card {
        position: relative;
        height: 400px;
        perspective: 1000px;
        cursor: pointer;
    }

    .card-inner {
        position: relative;
        width: 100%;
        height: 100%;
        transition: transform 0.8s;
        transform-style: preserve-3d;
    }

    .discipline-card.flipped .card-inner {
        transform: rotateY(180deg);
    }

    .card-front, .card-back {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        border-radius: 15px;
        padding: 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .card-front {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border: 2px solid #333;
        transition: all 0.3s ease;
    }

    .card-back {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border: 2px solid #8B0000;
        transform: rotateY(180deg);
        justify-content: flex-start;
    }

    .discipline-card:hover .card-front {
        border-color: #8B0000;
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(139, 0, 0, 0.3);
    }

    .card-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #8B0000, #5A0000);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        font-size: 2rem;
        color: #D4AF37;
        transition: all 0.3s ease;
    }

    .discipline-card:hover .card-icon {
        transform: scale(1.1) rotate(5deg);
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
    }

    .discipline-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: #D4AF37;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .price-tag {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
        padding: 0.5rem 1.5rem;
        border-radius: 25px;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 1.5rem;
    }

    .card-hover-indicator {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #CCCCCC;
        font-size: 0.9rem;
        opacity: 0;
        transition: all 0.3s ease;
    }

    .discipline-card:hover .card-hover-indicator {
        opacity: 1;
        transform: translateY(5px);
    }

    /* Card Back Styles */
    .card-content {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card-content h4 {
        font-size: 1.5rem;
        color: #D4AF37;
        margin-bottom: 1rem;
        text-align: center;
    }

    .discipline-description {
        color: #CCCCCC;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        flex-grow: 1;
    }

    .discipline-details {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.75rem;
        background: rgba(139, 0, 0, 0.1);
        border-radius: 8px;
        border: 1px solid rgba(139, 0, 0, 0.3);
    }

    .detail-item i {
        color: #D4AF37;
        font-size: 1.1rem;
        width: 20px;
    }

    .detail-item div {
        display: flex;
        flex-direction: column;
        text-align: left;
    }

    .detail-item strong {
        color: #FFFFFF;
        font-size: 0.9rem;
    }

    .detail-item span {
        color: #CCCCCC;
        font-size: 0.85rem;
    }

    .card-actions {
        display: flex;
        gap: 1rem;
        margin-top: auto;
    }

    .btn-inscribirse, .btn-info {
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

    .btn-inscribirse {
        background: linear-gradient(135deg, #8B0000, #5A0000);
        color: #FFFFFF;
    }

    .btn-inscribirse:hover {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
        transform: translateY(-2px);
    }

    .btn-info {
        background: transparent;
        color: #CCCCCC;
        border: 1px solid #666;
    }

    .btn-info:hover {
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
    .disciplines-cta {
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

    .cta-button {
        background: linear-gradient(135deg, #8B0000, #5A0000);
        color: #FFFFFF;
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

    .cta-button:hover {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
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
        border-radius: 15px;
    }

    .discipline-card:hover .card-glow {
        opacity: 1;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }

        .disciplines-grid {
            grid-template-columns: 1fr;
        }

        .discipline-card {
            height: 350px;
        }

        .card-actions {
            flex-direction: column;
        }

        .cta-content h2 {
            font-size: 1.8rem;
        }
    }
</style>

<script>
    function toggleCard(element) {
        const card = element.closest('.discipline-card');
        card.classList.toggle('flipped');
    }

    // Auto-flip on click for front side
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.discipline-card');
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