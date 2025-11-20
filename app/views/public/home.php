<?php include APP . '/views/layouts/header.php'; ?>

<div class="home-container">
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <h1 class="hero-heading">KNOCKOUT ACADEMY</h1>
            <p class="hero-subtitle">Transforma tu cuerpo y mente a través de las artes marciales</p>
            <p class="hero-description">Descubre tu potencial en nuestra academia de elite. Entrenamiento profesional, maestros certificados y disciplina de campeones.</p>
            <div class="hero-buttons">
                <a href="<?= BASE_URL ?>register" class="custom-btn join-btn">
                    <i class="fas fa-user-plus"></i>Únete Ahora
                </a>
                <a href="<?= BASE_URL ?>disciplines" class="custom-btn disciplines-btn">
                    <i class="fas fa-fist-raised"></i>Ver Disciplinas
                </a>
            </div>
        </div>
    </div>

    <!-- Cards de Características -->
    <div class="features-section">
        <div class="section-container">
            <h2 class="section-title">¿Por Qué Elegir Knockout?</h2>
            <div class="features-grid">
                <!-- Card 1 -->
                <div class="feature-card-container">
                    <div class="custom-card">
                        <div class="card-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <p class="card-heading">Seguridad Primero</p>
                        <p>Instalaciones equipadas con lo último en seguridad y equipamiento profesional.</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="feature-card-container">
                    <div class="custom-card">
                        <div class="card-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <p class="card-heading">Maestros Certificados</p>
                        <p>Instructores con años de experiencia y certificaciones internacionales.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="feature-card-container">
                    <div class="custom-card">
                        <div class="card-icon">
                            <i class="fas fa-dumbbell"></i>
                        </div>
                        <p class="card-heading">Entrenamiento Integral</p>
                        <p>Desarrollo físico, mental y técnico para alcanzar tu máximo potencial.</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="feature-card-container">
                    <div class="custom-card">
                        <div class="card-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <p class="card-heading">Resultados Comprobados</p>
                        <p>Campeones formados en nuestra academia con trayectoria internacional.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección CTA -->
    <div class="cta-section">
        <div class="section-container">
            <div class="cta-card">
                <h2>¿Listo para Comenzar?</h2>
                <p>Únete a la familia Knockout y descubre el guerrero que hay en ti</p>
                <div class="cta-buttons">
                    <a href="<?= BASE_URL ?>register" class="custom-btn cta-primary">
                        <i class="fas fa-flag"></i>Iniciar Entrenamiento
                    </a>
                    <a href="<?= BASE_URL ?>contact" class="custom-btn cta-secondary">
                        <i class="fas fa-phone"></i>Contactar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* === ESTILOS PÁGINA DE INICIO === */
    .home-container {
        background-color: #0A0A0A;
        color: #FFFFFF;
        min-height: 100vh;
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.9) 0%, rgba(90, 0, 0, 0.8) 100%), 
                    url('https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 4rem 2rem;
    }

    .hero-content {
        max-width: 800px;
    }

    .hero-heading {
        font-size: 3.5rem;
        font-weight: 800;
        color: #D4AF37;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 1.5rem;
        text-shadow: 3px 3px 6px rgba(0,0,0,0.5);
    }

    .hero-subtitle {
        font-size: 1.5rem;
        font-weight: 600;
        color: #FFFFFF;
        margin-bottom: 1rem;
    }

    .hero-description {
        font-size: 1.1rem;
        color: #CCCCCC;
        margin-bottom: 2.5rem;
        line-height: 1.6;
    }

    /* Botones Personalizados */
    .custom-btn {
        padding: 1rem 2rem;
        font-weight: 700;
        background: rgb(255, 255, 255);
        cursor: pointer;
        border-radius: 0.5rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        font-size: 1rem;
        margin: 0 0.5rem;
    }

    .join-btn {
        color: #8B0000;
        border-bottom: 2px solid #8B0000;
        border-right: 2px solid #8B0000;
        border-top: 2px solid white;
        border-left: 2px solid white;
    }

    .join-btn:hover {
        border-top: 2px solid #8B0000;
        border-left: 2px solid #8B0000;
        border-bottom: 2px solid #D4AF37;
        border-right: 2px solid #D4AF37;
        box-shadow: rgba(139, 0, 0, 0.4) 5px 5px, 
                    rgba(139, 0, 0, 0.3) 10px 10px,
                    rgba(212, 175, 55, 0.2) 15px 15px;
        transform: translateY(-2px);
    }

    .disciplines-btn {
        color: #1a1a1a;
        border-bottom: 2px solid #1a1a1a;
        border-right: 2px solid #1a1a1a;
        border-top: 2px solid white;
        border-left: 2px solid white;
        background: #D4AF37;
    }

    .disciplines-btn:hover {
        border-top: 2px solid #1a1a1a;
        border-left: 2px solid #1a1a1a;
        border-bottom: 2px solid #8B0000;
        border-right: 2px solid #8B0000;
        box-shadow: rgba(212, 175, 55, 0.4) 5px 5px, 
                    rgba(212, 175, 55, 0.3) 10px 10px,
                    rgba(139, 0, 0, 0.2) 15px 15px;
        transform: translateY(-2px);
    }

    /* Features Section */
    .features-section {
        padding: 5rem 2rem;
        background: #0A0A0A;
    }

    .section-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #D4AF37;
        text-align: center;
        margin-bottom: 3rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }

    /* Cards Personalizadas */
    .custom-card {
        position: relative;
        width: 100%;
        height: 300px;
        background-color: #1A1A1A;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 2rem;
        gap: 1rem;
        border-radius: 8px;
        cursor: pointer;
        color: white;
        text-align: center;
        transition: all 0.3s ease;
    }

    .custom-card::before {
        content: '';
        position: absolute;
        inset: 0;
        left: -5px;
        margin: auto;
        width: calc(100% + 10px);
        height: calc(100% + 10px);
        border-radius: 10px;
        background: linear-gradient(-45deg, #8B0000 0%, #D4AF37 100% );
        z-index: -10;
        pointer-events: none;
        transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .custom-card::after {
        content: "";
        z-index: -1;
        position: absolute;
        inset: 0;
        background: linear-gradient(-45deg, #8B0000 0%, #D4AF37 100% );
        transform: translate3d(0, 0, 0) scale(0.95);
        filter: blur(20px);
        opacity: 0;
        transition: all 0.3s ease;
    }

    .card-icon {
        font-size: 3rem;
        color: #D4AF37;
        margin-bottom: 1rem;
    }

    .card-heading {
        font-size: 1.5rem;
        text-transform: capitalize;
        font-weight: 700;
        color: #FFFFFF;
        margin-bottom: 0.5rem;
    }

    .custom-card p:not(.card-heading) {
        font-size: 0.95rem;
        color: #CCCCCC;
        line-height: 1.5;
    }

    .custom-card:hover::after {
        filter: blur(30px);
        opacity: 0.7;
    }

    .custom-card:hover::before {
        transform: rotate(-90deg) scaleX(1.34) scaleY(0.77);
    }

    .custom-card:hover {
        transform: translateY(-5px);
    }

    /* CTA Section */
    .cta-section {
        padding: 4rem 2rem;
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    }

    .cta-card {
        background: #1A1A1A;
        padding: 3rem;
        border-radius: 15px;
        text-align: center;
        border: 2px solid #8B0000;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .cta-card h2 {
        font-size: 2.2rem;
        color: #D4AF37;
        margin-bottom: 1rem;
        font-weight: 700;
    }

    .cta-card p {
        font-size: 1.1rem;
        color: #CCCCCC;
        margin-bottom: 2rem;
    }

    .cta-primary {
        color: #FFFFFF;
        background: #8B0000;
        border: 2px solid #D4AF37;
    }

    .cta-primary:hover {
        background: #D4AF37;
        color: #1A1A1A;
        border-color: #8B0000;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(139, 0, 0, 0.4);
    }

    .cta-secondary {
        color: #1A1A1A;
        background: #D4AF37;
        border: 2px solid #8B0000;
    }

    .cta-secondary:hover {
        background: #8B0000;
        color: #FFFFFF;
        border-color: #D4AF37;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-heading {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1.2rem;
        }

        .hero-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .custom-btn {
            margin: 0;
            justify-content: center;
        }

        .features-grid {
            grid-template-columns: 1fr;
        }

        .cta-card {
            padding: 2rem 1.5rem;
        }

        .cta-card h2 {
            font-size: 1.8rem;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include APP . '/views/layouts/footer.php'; ?>