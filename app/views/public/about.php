<?php include dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="about-container">
    <!-- Hero Section Nosotros -->
    <section class="about-hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1 class="hero-title">SOBRE NOSOTROS</h1>
                <p class="hero-subtitle">Más de 20 años forjando carácter y excelencia marcial</p>
                <div class="hero-decoration">
                    <div class="decoration-line"></div>
                    <i class="fas fa-fist-raised decoration-icon"></i>
                    <div class="decoration-line"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Misión y Visión -->
    <section class="mission-vision-section">
        <div class="section-container">
            <div class="mv-grid">
                <!-- Misión -->
                <div class="mv-card mission-card">
                    <div class="card-header">
                        <div class="icon-container mission-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h2 class="card-title">NUESTRA MISIÓN</h2>
                        <div class="title-underline"></div>
                    </div>
                    <div class="card-content">
                        <p>Proveer el mejor y más completo entrenamiento de artes marciales, desarrollando en cada estudiante las virtudes, potencialidades, criterio, carácter y un accionar íntegro y benevolente dentro y fuera de la escuela.</p>
                        <div class="values-grid">
                            <span class="value-tag">• Mente</span>
                            <span class="value-tag">• Cuerpo</span>
                            <span class="value-tag">• Corazón</span>
                            <span class="value-tag">• Espíritu</span>
                        </div>
                        <p>Abarcando por otro lado los niveles técnicos en una continua evolución de sus destrezas, buscando experimentar la alegría del progreso para aplicarla en beneficio del prójimo.</p>
                    </div>
                    <div class="card-glow"></div>
                </div>

                <!-- Visión -->
                <div class="mv-card vision-card">
                    <div class="card-header">
                        <div class="icon-container vision-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h2 class="card-title">NUESTRA VISIÓN</h2>
                        <div class="title-underline"></div>
                    </div>
                    <div class="card-content">
                        <p>Forjar seres humanos equilibrados y artistas marciales, íntegros. Personas apasionadas, responsables, comprometidas. Líderes en su propia investigación para adaptarse rápidamente a cualquier cambio que pueda haber en el plano técnico y vivencial de la vida, con un alto grado de riqueza en sus pensamientos.</p>
                        <div class="vision-highlight">
                            <i class="fas fa-star"></i>
                            <span>Inspirando al mundo para innovar el futuro</span>
                        </div>
                        <p>Aspiramos a convertirnos en guías y centro de desarrollo global de las artes marciales por nuestra efectividad, profesionalismo y dedicación, siendo capaces de enseñar a la población e inspirando al mundo para innovar el futuro.</p>
                    </div>
                    <div class="card-glow"></div>
                </div>
            </div>

            <!-- Línea de tiempo -->
            <div class="timeline-section">
                <h3 class="timeline-title">Nuestra Trayectoria</h3>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-year">2003</div>
                        <div class="timeline-content">
                            <h4>Fundación</h4>
                            <p>Iniciamos nuestro camino en las artes marciales</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2010</div>
                        <div class="timeline-content">
                            <h4>Expansión</h4>
                            <p>Nos convertimos en referencia regional</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2020</div>
                        <div class="timeline-content">
                            <h4>Excelencia</h4>
                            <p>Reconocidos por nuestra metodología única</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2024</div>
                        <div class="timeline-content">
                            <h4>Liderazgo</h4>
                            <p>Formando campeones dentro y fuera del dojo</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    /* === ESTILOS PÁGINA ABOUT === */
    .about-container {
        background-color: #0A0A0A;
        color: #FFFFFF;
        min-height: 100vh;
    }

    /* Hero Section */
    .about-hero {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.85) 0%, rgba(90, 0, 0, 0.75) 100%), 
                    url('https://images.unsplash.com/photo-1599058917765-a780eda07a3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
        min-height: 60vh;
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
        font-size: 3.5rem;
        font-weight: 800;
        color: #D4AF37;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 1rem;
        text-shadow: 3px 3px 6px rgba(0,0,0,0.5);
    }

    .hero-subtitle {
        font-size: 1.3rem;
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

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Misión y Visión Section */
    .mission-vision-section {
        padding: 5rem 2rem;
        background: #0A0A0A;
    }

    .section-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .mv-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
        gap: 3rem;
        margin-bottom: 4rem;
    }

    /* Cards de Misión y Visión */
    .mv-card {
        position: relative;
        background: #1A1A1A;
        padding: 3rem 2.5rem;
        border-radius: 15px;
        border: 2px solid transparent;
        transition: all 0.4s ease;
        overflow: hidden;
    }

    .mission-card {
        border-color: #8B0000;
    }

    .vision-card {
        border-color: #D4AF37;
    }

    .mv-card::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(45deg, #8B0000, #D4AF37, #8B0000);
        z-index: -1;
        border-radius: 16px;
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .mv-card:hover::before {
        opacity: 1;
    }

    .mv-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(139, 0, 0, 0.3);
    }

    .card-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .icon-container {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2rem;
        transition: all 0.3s ease;
    }

    .mission-icon {
        background: linear-gradient(135deg, #8B0000, #5A0000);
        color: #FFFFFF;
    }

    .vision-icon {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
    }

    .mv-card:hover .icon-container {
        transform: scale(1.1) rotate(5deg);
    }

    .card-title {
        font-size: 2rem;
        font-weight: 700;
        color: #D4AF37;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .title-underline {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #8B0000, #D4AF37);
        margin: 0 auto;
        border-radius: 2px;
    }

    .card-content {
        color: #CCCCCC;
        line-height: 1.8;
        font-size: 1.05rem;
    }

    .card-content p {
        margin-bottom: 1.5rem;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.5rem;
        margin: 1.5rem 0;
    }

    .value-tag {
        background: rgba(139, 0, 0, 0.2);
        color: #D4AF37;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        text-align: center;
        font-weight: 600;
        border: 1px solid rgba(212, 175, 55, 0.3);
    }

    .vision-highlight {
        background: rgba(212, 175, 55, 0.1);
        border: 1px solid rgba(212, 175, 55, 0.3);
        border-radius: 10px;
        padding: 1rem;
        margin: 1.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: #D4AF37;
        font-weight: 600;
    }

    .vision-highlight i {
        color: #D4AF37;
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

    .mv-card:hover .card-glow {
        opacity: 1;
    }

    /* Timeline Section */
    .timeline-section {
        margin-top: 4rem;
        padding: 2rem;
        background: #1A1A1A;
        border-radius: 15px;
        border: 1px solid #333;
    }

    .timeline-title {
        font-size: 2rem;
        color: #D4AF37;
        text-align: center;
        margin-bottom: 2rem;
        font-weight: 700;
    }

    .timeline {
        position: relative;
        max-width: 800px;
        margin: 0 auto;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #8B0000, #D4AF37, #8B0000);
        transform: translateX(-50%);
    }

    .timeline-item {
        display: flex;
        align-items: center;
        margin-bottom: 3rem;
        position: relative;
    }

    .timeline-item:nth-child(odd) {
        flex-direction: row-reverse;
    }

    .timeline-year {
        flex: 0 0 100px;
        background: #8B0000;
        color: #FFFFFF;
        padding: 0.75rem 1rem;
        border-radius: 25px;
        text-align: center;
        font-weight: 700;
        font-size: 1.1rem;
        z-index: 2;
        box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
    }

    .timeline-content {
        flex: 1;
        background: #2A2A2A;
        padding: 1.5rem;
        border-radius: 10px;
        margin: 0 2rem;
        border: 1px solid #333;
    }

    .timeline-content h4 {
        color: #D4AF37;
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .timeline-content p {
        color: #CCCCCC;
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }

        .mv-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .mv-card {
            padding: 2rem 1.5rem;
        }

        .card-title {
            font-size: 1.5rem;
        }

        .values-grid {
            grid-template-columns: 1fr;
        }

        .timeline::before {
            left: 30px;
        }

        .timeline-item {
            flex-direction: row !important;
            align-items: flex-start;
        }

        .timeline-year {
            flex: 0 0 80px;
            margin-right: 1rem;
        }

        .timeline-content {
            margin: 0;
            margin-left: 1rem;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: 2rem;
        }

        .mv-card {
            padding: 1.5rem 1rem;
        }

        .icon-container {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }
    }
</style>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>