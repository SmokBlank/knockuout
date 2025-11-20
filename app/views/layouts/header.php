<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Knockout - Academia de Artes Marciales'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* === ESTILOS EXCLUSIVOS PARA HEADER === */
        :root {
            --wine-red: #8B0000;
            --dark-wine: #5A0000;
            --gold: #D4AF37;
            --text-light: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #0A0A0A;
            color: #FFFFFF;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* === HEADER CON FONDO ROJO === */
        .navbar {
            background: linear-gradient(135deg, var(--dark-wine) 0%, var(--wine-red) 100%);
            padding: 0;
            box-shadow: 0 4px 20px rgba(139, 0, 0, 0.4);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 3px solid var(--gold);
        }

        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 80px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--text-light);
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.3s ease;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            margin-right: auto;
        }

        .navbar-brand:hover {
            color: var(--gold);
            transform: scale(1.05);
        }

        .logo-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid var(--gold);
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            background: rgba(255, 255, 255, 0.1);
            display: block;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .logo-main {
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--text-light);
        }

        .logo-sub {
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .navbar-nav {
            display: flex;
            list-style: none;
            gap: 0.25rem;
            align-items: center;
            margin: 0;
            padding: 0;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            color: var(--text-light);
            text-decoration: none;
            font-weight: 600;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            white-space: nowrap;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .nav-link:hover::before {
            left: 100%;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: var(--gold);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .nav-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .nav-link:hover i {
            transform: scale(1.2);
        }

        /* Estilos específicos para el botón de Registrarse */
        .nav-link.register-link {
            background: linear-gradient(135deg, var(--gold) 0%, #FFD700 100%);
            color: #000 !important;
            font-weight: 700;
            border: 2px solid transparent;
            padding: 0.8rem 1.2rem;
        }

        .nav-link.register-link:hover {
            background: linear-gradient(135deg, #FFD700 0%, var(--gold) 100%);
            color: #000 !important;
            border-color: var(--text-light);
            transform: translateY(-3px) scale(1.05);
        }

        .nav-link.register-link i {
            color: #000;
        }

        /* DROPDOWN CON EFECTOS */
        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: rgba(26, 26, 26, 0.95);
            backdrop-filter: blur(10px);
            border: 2px solid var(--gold);
            border-radius: 10px;
            padding: 0.5rem 0;
            min-width: 220px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            display: none;
            animation: dropdownAppear 0.3s ease;
            z-index: 1001;
        }

        @keyframes dropdownAppear {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            border-left: 4px solid transparent;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, var(--wine-red) 0%, var(--dark-wine) 100%);
            color: var(--text-light);
            border-left-color: var(--gold);
            padding-left: 2rem;
            transform: translateX(5px);
        }

        .dropdown-item i {
            color: var(--gold);
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .dropdown-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            margin: 0.5rem 1rem;
        }

        /* BADGE DE NOTIFICACIONES */
        .nav-badge {
            background: var(--gold);
            color: #000;
            font-size: 0.6rem;
            padding: 0.15rem 0.4rem;
            border-radius: 10px;
            font-weight: 800;
            margin-left: 0.3rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* BOTÓN TOGGLER PARA MÓVIL */
        .navbar-toggler {
            display: none;
            background: none;
            border: 2px solid var(--gold);
            color: var(--gold);
            padding: 0.5rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.25rem;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .navbar-container {
                padding: 0 1rem;
            }
            
            .nav-link {
                padding: 0.7rem 0.8rem;
                font-size: 0.85rem;
            }
            
            .logo-main {
                font-size: 1.6rem;
            }
            
            .logo-image {
                width: 50px;
                height: 50px;
            }
        }

        @media (max-width: 768px) {
            .navbar-container {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .navbar-toggler {
                display: block;
            }

            .navbar-nav {
                display: none;
                flex-direction: column;
                gap: 0.5rem;
                width: 100%;
                background: rgba(139, 0, 0, 0.9);
                border-radius: 10px;
                padding: 1rem;
                margin-top: 1rem;
            }

            .navbar-nav.active {
                display: flex;
            }

            .nav-link {
                justify-content: center;
                width: 100%;
                border-radius: 5px;
                padding: 1rem;
                font-size: 1rem;
            }

            .dropdown-menu {
                position: static;
                width: 100%;
                margin-top: 0.5rem;
                background: rgba(0, 0, 0, 0.8);
            }
            
            .logo-image {
                width: 45px;
                height: 45px;
            }
            
            .logo-main {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 480px) {
            .navbar-brand {
                font-size: 1.4rem;
            }
            
            .logo-image {
                width: 40px;
                height: 40px;
            }
            
            .logo-main {
                font-size: 1.2rem;
            }
            
            .logo-sub {
                font-size: 0.6rem;
            }
        }

        /* EFECTO ACTIVO */
        .nav-link.active {
            background: var(--gold);
            color: #000;
            font-weight: 700;
        }

        .nav-link.active i {
            color: #000;
        }

        /* ALERTAS MEJORADAS */
        .alert-container {
            position: fixed;
            top: 90px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 999;
            width: 90%;
            max-width: 500px;
        }

        .alert-message {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #155724 0%, #1e7e34 100%);
            color: white;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border-left: 4px solid #ff6b7a;
        }
    </style>
</head>
<body>
    <!-- HEADER CON FONDO ROJO -->
    <nav class="navbar">
        <div class="navbar-container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>">
                <!-- RUTA CORREGIDA - USA ESTA -->
                <img src="/assets/images/gallery/logo_academia.jpeg" alt="Knockout Logo" class="logo-image">
                <div class="logo-text">
                    <span class="logo-main">KNOCKOUT</span>
                    <span class="logo-sub">Academia de Artes Marciales</span>
                </div>
            </a>

            <button class="navbar-toggler">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>home">
                        <i class="fas fa-home"></i>Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>about">
                        <i class="fas fa-info-circle"></i>Nosotros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>disciplines">
                        <i class="fas fa-fist-raised"></i>Disciplinas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>teachers">
                        <i class="fas fa-chalkboard-teacher"></i>Maestros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>contact">
                        <i class="fas fa-envelope"></i>Contacto
                    </a>
                </li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="navbarDropdown">
                            <i class="fas fa-user"></i>
                            <?php 
                                $name = $_SESSION['user_name'];
                                if (strlen($name) > 15) {
                                    $name = substr($name, 0, 12) . '...';
                                }
                                echo $name; 
                            ?>
                            <span class="nav-badge">PRO</span>
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="<?php echo BASE_URL . $_SESSION['role']; ?>/dashboard">
                                <i class="fas fa-tachometer-alt"></i>Dashboard
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?php echo BASE_URL; ?>logout">
                                <i class="fas fa-sign-out-alt"></i>Cerrar Sesión
                            </a>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>login">
                            <i class="fas fa-sign-in-alt"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link register-link" href="<?php echo BASE_URL; ?>register">
                            <i class="fas fa-user-plus"></i>Registrarse
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- ALERTAS MEJORADAS -->
    <div class="alert-container">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-message alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert-message alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <span><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></span>
            </div>
        <?php endif; ?>
    </div>

    <!-- MAIN CONTENT -->
    <main>

    <!-- CÓDIGO DE DEPURACIÓN -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const logo = document.querySelector('.logo-image');
        console.log('=== 🎯 DEPURACIÓN IMAGEN LOGO ===');
        console.log('📍 Ruta actual:', logo.src);
        console.log('🏠 BASE_URL:', '<?php echo BASE_URL; ?>');
        
        // Verificar si la imagen existe
        fetch(logo.src)
            .then(response => {
                if (response.ok) {
                    console.log('✅ ÉXITO: Imagen encontrada en:', logo.src);
                    console.log('🎉 ¡La imagen se está cargando correctamente!');
                } else {
                    console.log('❌ FALLO: Imagen NO encontrada en:', logo.src);
                    console.log('💡 RUTAS ALTERNATIVAS A PROBAR:');
                    console.log('1.', '<?php echo BASE_URL; ?>public/assets/images/gallery/logo_academia.jpeg');
                    console.log('2.', '/martial-arts-academy/assets/images/gallery/logo_academia.jpeg');
                    console.log('3.', 'assets/images/gallery/logo_academia.jpeg');
                }
            })
            .catch(error => {
                console.log('🚨 ERROR:', error);
            });
    });
    </script>

</body>
</html>