<?php include APP . '/views/layouts/header.php'; ?>

<div class="contact-container">
    <!-- Hero Section Contacto -->
    <section class="contact-hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1 class="hero-title">CONTÁCTANOS</h1>
                <p class="hero-subtitle">Conecta con los maestros, forja tu camino marcial</p>
                <div class="hero-decoration">
                    <div class="decoration-line"></div>
                    <i class="fas fa-envelope decoration-icon"></i>
                    <div class="decoration-line"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Contact Section -->
    <section class="contact-main-section">
        <div class="section-container">
            <div class="contact-grid">
                <!-- Formulario de Contacto -->
                <div class="contact-form-container">
                    <div class="form-card">
                        <div class="form-header">
                            <div class="header-icon">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <h2>Envíanos un Mensaje</h2>
                            <p>¿Tienes preguntas? Estamos aquí para ayudarte</p>
                        </div>
                        
                        <form action="<?= BASE_URL ?>contact/send" method="POST" class="contact-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name" class="form-label">
                                        <i class="fas fa-user"></i>
                                        Nombre Completo *
                                    </label>
                                    <input type="text" id="name" name="name" required 
                                           placeholder="Tu nombre completo">
                                </div>
                                <div class="form-group">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope"></i>
                                        Email *
                                    </label>
                                    <input type="email" id="email" name="email" required 
                                           placeholder="tu@email.com">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="subject" class="form-label">
                                    <i class="fas fa-tag"></i>
                                    Asunto *
                                </label>
                                <input type="text" id="subject" name="subject" required 
                                       placeholder="Asunto de tu mensaje">
                            </div>
                            
                            <div class="form-group">
                                <label for="message" class="form-label">
                                    <i class="fas fa-comment"></i>
                                    Mensaje *
                                </label>
                                <textarea id="message" name="message" rows="6" required 
                                          placeholder="Escribe tu mensaje aquí..."></textarea>
                            </div>
                            
                            <button type="submit" class="submit-btn">
                                <i class="fas fa-paper-plane"></i>
                                Enviar Mensaje
                                <div class="btn-glow"></div>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Información de Contacto -->
                <div class="contact-info-container">
                    <div class="info-card">
                        <div class="info-header">
                            <div class="header-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <h3>Información de Contacto</h3>
                        </div>
                        
                        <div class="contact-details">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-content">
                                    <h4>Dirección</h4>
                                    <p>Av. Artes Marciales #123<br>Ciudad Deportiva</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="contact-content">
                                    <h4>Teléfono</h4>
                                    <p>+591 1234-5678</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-content">
                                    <h4>Email</h4>
                                    <p>info@knockout.academy</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="contact-content">
                                    <h4>Horarios</h4>
                                    <p>Lun-Vie: 6:00 - 22:00<br>Sáb: 8:00 - 20:00</p>
                                </div>
                            </div>
                        </div>

                        <!-- Redes Sociales -->
                        <div class="social-section">
                            <h4>Síguenos en Redes</h4>
                            <div class="social-grid">
                                <a href="#" class="social-btn facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="social-btn instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="social-btn whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="#" class="social-btn youtube">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                <a href="#" class="social-btn tiktok">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                                <a href="#" class="social-btn twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mapa de Ubicación -->
            <div class="map-section">
                <div class="map-card">
                    <div class="map-header">
                        <div class="header-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <h3>Nuestra Ubicación</h3>
                    </div>
                    <div class="map-container">
                        <div class="map-placeholder">
                            <div class="map-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h4>Dojo Central Knockout</h4>
                            <p>Av. Artes Marciales #123, Ciudad Deportiva</p>
                            <a href="#" class="map-btn">
                                <i class="fas fa-directions"></i>
                                Ver en Google Maps
                            </a>
                        </div>
                        <div class="map-overlay"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    /* === ESTILOS PÁGINA CONTACTO === */
    .contact-container {
        background-color: #0A0A0A;
        color: #FFFFFF;
        min-height: 100vh;
    }

    /* Hero Section */
    .contact-hero {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.85) 0%, rgba(90, 0, 0, 0.75) 100%), 
                    url('https://images.unsplash.com/photo-1560253023-3ec5d502959f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
        min-height: 40vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
    }

    .hero-overlay {
        background: rgba(0, 0, 0, 0.7);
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

    /* Main Section */
    .contact-main-section {
        padding: 4rem 2rem;
        background: #0A0A0A;
    }

    .section-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 3rem;
        margin-bottom: 3rem;
    }

    /* Cards Generales */
    .form-card, .info-card, .map-card {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 100%);
        border-radius: 20px;
        border: 2px solid #333;
        overflow: hidden;
        transition: all 0.4s ease;
        position: relative;
    }

    .form-card:hover, .info-card:hover, .map-card:hover {
        border-color: #8B0000;
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(139, 0, 0, 0.2);
    }

    .header-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #8B0000, #5A0000);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.5rem;
        color: #D4AF37;
    }

    /* Formulario */
    .form-header {
        padding: 2.5rem 2.5rem 1.5rem;
        text-align: center;
        border-bottom: 1px solid #333;
    }

    .form-header h2 {
        color: #D4AF37;
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
        font-weight: 700;
    }

    .form-header p {
        color: #CCCCCC;
        font-size: 1rem;
    }

    .contact-form {
        padding: 2rem 2.5rem 2.5rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #D4AF37;
        font-weight: 600;
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
    }

    .form-label i {
        width: 16px;
        text-align: center;
    }

    input, textarea {
        width: 100%;
        padding: 1rem 1.25rem;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid #333;
        border-radius: 10px;
        color: #FFFFFF;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    input:focus, textarea:focus {
        outline: none;
        border-color: #D4AF37;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    }

    input::placeholder, textarea::placeholder {
        color: #888;
    }

    textarea {
        resize: vertical;
        min-height: 120px;
    }

    .submit-btn {
        width: 100%;
        padding: 1.25rem 2rem;
        background: linear-gradient(135deg, #8B0000, #5A0000);
        color: #FFFFFF;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .submit-btn:hover {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
    }

    .btn-glow {
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        transition: left 0.5s ease;
    }

    .submit-btn:hover .btn-glow {
        left: 100%;
    }

    /* Información de Contacto */
    .info-header {
        padding: 2rem 2rem 1rem;
        text-align: center;
        border-bottom: 1px solid #333;
    }

    .info-header h3 {
        color: #D4AF37;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .contact-details {
        padding: 1.5rem 2rem;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem 0;
        border-bottom: 1px solid #333;
        transition: all 0.3s ease;
    }

    .contact-item:last-child {
        border-bottom: none;
    }

    .contact-item:hover {
        transform: translateX(5px);
    }

    .contact-icon {
        width: 50px;
        height: 50px;
        background: rgba(139, 0, 0, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #D4AF37;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .contact-content h4 {
        color: #D4AF37;
        font-size: 1rem;
        margin-bottom: 0.25rem;
        font-weight: 600;
    }

    .contact-content p {
        color: #CCCCCC;
        font-size: 0.9rem;
        margin: 0;
        line-height: 1.4;
    }

    /* Redes Sociales */
    .social-section {
        padding: 1.5rem 2rem;
        border-top: 1px solid #333;
        text-align: center;
    }

    .social-section h4 {
        color: #D4AF37;
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
    }

    .social-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
    }

    .social-btn {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        text-decoration: none;
        font-size: 1.2rem;
        transition: all 0.3s ease;
        margin: 0 auto;
    }

    .social-btn:hover {
        transform: translateY(-3px) scale(1.1);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .facebook { background: #1877F2; }
    .instagram { background: linear-gradient(45deg, #405DE6, #5851DB, #833AB4, #C13584, #E1306C, #FD1D1D); }
    .whatsapp { background: #25D366; }
    .youtube { background: #FF0000; }
    .tiktok { background: #000000; }
    .twitter { background: #1DA1F2; }

    /* Mapa */
    .map-section {
        margin-top: 2rem;
    }

    .map-header {
        padding: 2rem 2rem 1rem;
        text-align: center;
        border-bottom: 1px solid #333;
    }

    .map-header h3 {
        color: #D4AF37;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .map-container {
        position: relative;
        height: 300px;
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .map-placeholder {
        text-align: center;
        z-index: 2;
        position: relative;
    }

    .map-icon {
        font-size: 3rem;
        color: #D4AF37;
        margin-bottom: 1rem;
    }

    .map-placeholder h4 {
        color: #D4AF37;
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
    }

    .map-placeholder p {
        color: #CCCCCC;
        margin-bottom: 1.5rem;
    }

    .map-btn {
        background: linear-gradient(135deg, #8B0000, #5A0000);
        color: #FFFFFF;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .map-btn:hover {
        background: linear-gradient(135deg, #D4AF37, #B8860B);
        color: #1A1A1A;
        transform: translateY(-2px);
    }

    .map-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80') center/cover;
        opacity: 0.1;
    }

    /* Responsive */
    @media (max-width: 968px) {
        .contact-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }

        .contact-main-section {
            padding: 2rem 1rem;
        }

        .form-header, .contact-form {
            padding: 1.5rem;
        }

        .contact-details, .social-section {
            padding: 1rem 1.5rem;
        }

        .social-grid {
            grid-template-columns: repeat(6, 1fr);
        }

        .social-btn {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: 1.8rem;
        }

        .social-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 0.5rem;
        }
    }
</style>

<?php include APP . '/views/layouts/footer.php'; ?>