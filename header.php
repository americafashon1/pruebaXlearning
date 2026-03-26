<?php
// includes/header.php
// Header responsivo con menú de registro optimizado para móviles
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?php echo $titulo_pagina ?? 'Express Learning Online - Aprende Idiomas Online'; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hatton:wght@400;600;700&family=Montserrat:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-blue: #59d2ec;
            --light-blue: #8fe1f2;
            --lighter-blue: #d4f2f9;
            --dark-blue: #1a3a5f;
            --text-dark: #0d1b2a;
            --text-light: #1a3a5f;
            --white: #ffffff;
            --snow: #f8f9fa;
            --gris: #616160;
            --medium-gray: #a0a0a0;
            --black: #000000;
            --border-radius: 12px;
            --transition: all 0.3s ease;
            --blue-deep: #0B3D91;
            --blue-ocean: #1976D2;
            --blue-sky: #59d2ec;
            --blue-light: #8fe1f2;
            --blue-soft: #b3e5fc;
            --blue-midnight: #1a237e;
            --bg-light: #F7F8FA;
            --text-secondary: #4B5563;
            --success-green: #16A34A;
            --error-red: #E11D48;
            --neon-blue: #00f3ff;
            --neon-pink: #ff3e9c;
            --neon-purple: #b721ff;
            --neon-cyan: #21f3ff;
            --neon-green: #39ff14;
            --neon-yellow: #ffd700;
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        body {
            background-color: var(--white);
            color: var(--text-dark);
            line-height: 1.6;
            font-family: 'Montserrat', sans-serif;
            padding-top: 70px;
            overflow-x: hidden;
        }

        /* Estilos de navegación */
        .navbar-custom {
            background: linear-gradient(135deg, var(--white) 0%, var(--lighter-blue) 100%);
            box-shadow: 0 2px 20px rgba(89, 210, 236, 0.1);
            min-height: 70px;
        }

        .navbar-brand img {
            height: 55px;
            width: auto;
        }

        /* Estilos para móviles - Menú colapsado */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: linear-gradient(135deg, var(--white) 0%, var(--lighter-blue) 100%);
                position: fixed;
                top: 70px;
                left: 0;
                right: 0;
                bottom: 0;
                padding: 20px;
                overflow-y: auto;
                z-index: 1000;
                border-top: 2px solid var(--primary-blue);
            }
            
            .navbar-nav {
                width: 100%;
                margin: 0 !important;
            }
            
            .nav-item {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .nav-link {
                display: block;
                padding: 12px 20px !important;
                font-size: 16px;
                text-align: left;
                border-radius: 12px;
            }
            
            /* Estilos para dropdowns en móvil */
            .dropdown {
                width: 100%;
            }
            
            .dropdown-toggle {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .dropdown-toggle::after {
                margin-left: auto;
            }
            
            .dropdown-menu {
                position: static !important;
                transform: none !important;
                width: 100%;
                margin-top: 8px;
                margin-bottom: 8px;
                background: rgba(255, 255, 255, 0.95);
                border: 1px solid var(--lighter-blue);
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                display: none;
            }
            
            .dropdown-menu.show {
                display: block;
            }
            
            .dropdown-item {
                padding: 12px 20px;
                font-size: 14px;
            }
            
            /* Botón de registro en móvil */
            .btn-register-desktop {
                display: none;
            }
            
            .btn-register-mobile {
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%;
                background: linear-gradient(135deg, var(--dark-blue), #0d1b2a);
                color: var(--white);
                padding: 12px 20px;
                border-radius: 30px;
                font-weight: 600;
                font-size: 16px;
                border: none;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-top: 15px;
            }
            
            .btn-register-mobile span {
                display: flex;
                align-items: center;
                gap: 10px;
            }
            
            .btn-register-mobile i:last-child {
                transition: transform 0.3s ease;
            }
            
            .btn-register-mobile[aria-expanded="true"] i:last-child {
                transform: rotate(180deg);
            }
            
            /* Menú de registro en móvil */
            .dropdown-registro .dropdown-menu {
                background: rgba(10, 25, 47, 0.98);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(89, 210, 236, 0.3);
                margin-top: 10px;
            }
            
            .dropdown-registro .dropdown-menu .dropdown-item {
                color: white;
                padding: 14px 20px;
                margin: 4px 0;
                border-radius: 8px;
            }
            
            .dropdown-registro .dropdown-menu .dropdown-item i {
                color: var(--neon-blue);
                width: 28px;
            }
            
            .dropdown-registro .dropdown-menu .dropdown-item:hover {
                background: linear-gradient(90deg, rgba(89, 210, 236, 0.2), rgba(183, 33, 255, 0.2));
                transform: translateX(5px);
            }
        }
        
        /* Estilos para desktop */
        @media (min-width: 992px) {
            .navbar-nav {
                width: 100%;
                justify-content: center;
            }
            
            .ms-lg-2 {
                margin-left: 1rem !important;
            }
            
            .nav-link {
                color: var(--text-dark) !important;
                font-weight: 600;
                font-size: 15px;
                margin: 0 8px;
                border-radius: 30px;
                transition: var(--transition);
                padding: 8px 16px !important;
                text-align: center;
            }
            
            .nav-link:hover, .nav-link.active {
                background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
                color: var(--white) !important;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(89, 210, 236, 0.3);
            }
            
            .dropdown-menu {
                border: 1px solid var(--lighter-blue);
                border-radius: 12px;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                padding: 12px 0;
                text-align: center;
            }
            
            .dropdown-item {
                font-weight: 600;
                color: var(--text-dark);
                padding: 12px 25px;
                transition: var(--transition);
            }
            
            .dropdown-item:hover {
                background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
                color: var(--white);
            }
            
            .btn-register-mobile {
                display: none;
            }
            
            .btn-register-desktop {
                display: flex;
                align-items: center;
                gap: 8px;
                background: linear-gradient(135deg, var(--dark-blue), #0d1b2a);
                color: var(--white) !important;
                box-shadow: 0 4px 12px rgba(26, 58, 95, 0.2);
                padding: 8px 20px !important;
                font-size: 15px !important;
                border: none;
                border-radius: 30px;
                position: relative;
                overflow: hidden;
                z-index: 1;
                cursor: pointer;
            }
            
            .btn-register-desktop::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.5s ease;
                z-index: -1;
            }
            
            .btn-register-desktop:hover::before {
                left: 100%;
            }
            
            .btn-register-desktop:hover {
                transform: translateY(-2px);
                box-shadow: 0 0 20px var(--neon-blue), 0 8px 20px rgba(26, 58, 95, 0.3);
                background: linear-gradient(135deg, #0d1b2a, var(--dark-blue));
                color: white !important;
            }
            
            /* Menú desplegable con efectos neón */
            .dropdown-registro .dropdown-menu {
                background: rgba(10, 25, 47, 0.98);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(89, 210, 236, 0.3);
                border-radius: 15px;
                margin-top: 10px;
                padding: 10px 0;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 30px rgba(89, 210, 236, 0.3);
                animation: neonGlow 3s infinite alternate;
                min-width: 260px;
            }
            
            @keyframes neonGlow {
                0% { box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 30px rgba(89, 210, 236, 0.3); }
                100% { box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 60px rgba(89, 210, 236, 0.5); }
            }
            
            .dropdown-registro .dropdown-menu .dropdown-item {
                color: #ffffff;
                padding: 12px 30px;
                font-weight: 500;
                transition: all 0.3s ease;
                margin: 5px 10px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                gap: 12px;
            }
            
            .dropdown-registro .dropdown-menu .dropdown-item i {
                width: 24px;
                color: var(--neon-blue);
                font-size: 1.1rem;
            }
            
            .dropdown-registro .dropdown-menu .dropdown-item:hover {
                background: linear-gradient(90deg, rgba(89, 210, 236, 0.2), rgba(183, 33, 255, 0.2));
                transform: translateX(5px);
            }
        }
    </style>
</head>
<body>

    <!-- Barra de navegación -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="img/logo.png" class="img-fluid" alt="Logo X-Learning Online">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Menú de navegación">
                <i class="fas fa-bars" style="color: var(--dark-blue); font-size: 24px;"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="nuestroscursos.php">Immerse Hub</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Certificaciones</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="CENNI.php">CENNI</a></li>
                            <li><a class="dropdown-item" href="OPT.php">OXFORD OPT</a></li>
                            <li><a class="dropdown-item" href="OTE.php">OXFORD OTE</a></li>
                            <li><a class="dropdown-item" href="GESE.php">TRINITY GESE</a></li>
                            <li><a class="dropdown-item" href="ISE.php">TRINITY ISE</a></li>
                            <li><a class="dropdown-item" href="TOEFL.php">TOEFL</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Servicios</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="plataforma1.php">Plataforma 1</a></li>
                            <li><a class="dropdown-item" href="plataforma2.php">Plataforma 2</a></li>
                            <li><a class="dropdown-item" href="plataforma3.php">Plataforma 3</a></li>
                            <li><a class="dropdown-item" href="plataforma4.php">Plataforma 4</a></li>
                            <li><a class="dropdown-item" href="plataforma5.php">Plataforma 5</a></li>
                            <li><a class="dropdown-item" href="plataforma6.php">Plataforma 6</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="canjeregalo.php">Regalos</a></li>
                    <li class="nav-item"><a class="nav-link" href="blog.php">Trayectoria</a></li>
                </ul>
                
                <!-- MENÚ DE REGISTRO -->
                <ul class="navbar-nav ms-lg-2">
                    <li class="nav-item dropdown dropdown-registro">
                        <!-- Versión Desktop -->
                        <a class="nav-link dropdown-toggle btn-register-desktop" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-plus me-2"></i>Registrarme
                        </a>
                        <!-- Versión Móvil -->
                        <button class="btn-register-mobile" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span><i class="fas fa-user-plus"></i> Registrarme</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="nuevo-ingreso.php"><i class="fas fa-user-graduate"></i> Nuevo ingreso</a></li>
                            <li><a class="dropdown-item" href="https://es.surveymonkey.com/r/RT6KTJN" target="_blank"><i class="fas fa-file-signature"></i> Trámites CNNI</a></li>
                            <li><a class="dropdown-item" href="https://es.surveymonkey.com/r/HGY3LCL" target="_blank"><i class="fas fa-user-minus"></i> Bajas</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Script para manejar el menú móvil -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar todos los dropdowns de Bootstrap
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function(dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });
            
            // Cerrar el menú colapsado al hacer clic en un enlace
            var navLinks = document.querySelectorAll('.navbar-nav .nav-link');
            var navbarCollapse = document.querySelector('.navbar-collapse');
            var bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
            
            navLinks.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    // Verificar si es un dropdown toggle
                    if (!link.classList.contains('dropdown-toggle')) {
                        if (navbarCollapse.classList.contains('show')) {
                            bsCollapse.hide();
                        }
                    }
                });
            });
            
            // Manejar los dropdowns en móvil para que no cierren el menú principal
            var dropdownToggles = document.querySelectorAll('.navbar-nav .dropdown-toggle');
            dropdownToggles.forEach(function(toggle) {
                toggle.addEventListener('click', function(e) {
                    if (window.innerWidth <= 991.98) {
                        e.preventDefault();
                        var parent = this.closest('.dropdown');
                        var menu = parent.querySelector('.dropdown-menu');
                        
                        // Cerrar otros dropdowns abiertos
                        document.querySelectorAll('.dropdown-menu.show').forEach(function(openMenu) {
                            if (openMenu !== menu) {
                                openMenu.classList.remove('show');
                                var openToggle = openMenu.closest('.dropdown').querySelector('.dropdown-toggle');
                                if (openToggle) openToggle.setAttribute('aria-expanded', 'false');
                            }
                        });
                        
                        // Toggle del dropdown actual
                        if (menu.classList.contains('show')) {
                            menu.classList.remove('show');
                            this.setAttribute('aria-expanded', 'false');
                        } else {
                            menu.classList.add('show');
                            this.setAttribute('aria-expanded', 'true');
                        }
                    }
                });
            });
            
            // Cerrar dropdowns al hacer clic fuera
            document.addEventListener('click', function(event) {
                if (window.innerWidth <= 991.98) {
                    var isClickInsideDropdown = event.target.closest('.dropdown');
                    if (!isClickInsideDropdown) {
                        document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                            menu.classList.remove('show');
                            var toggle = menu.closest('.dropdown').querySelector('.dropdown-toggle');
                            if (toggle) toggle.setAttribute('aria-expanded', 'false');
                        });
                    }
                }
            });
            
            // Manejar el menú de registro específicamente
            var registroMobileBtn = document.querySelector('.btn-register-mobile');
            var registroMenu = document.querySelector('.dropdown-registro .dropdown-menu');
            
            if (registroMobileBtn && registroMenu) {
                registroMobileBtn.addEventListener('click', function(e) {
                    if (window.innerWidth <= 991.98) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        if (registroMenu.classList.contains('show')) {
                            registroMenu.classList.remove('show');
                            this.setAttribute('aria-expanded', 'false');
                        } else {
                            // Cerrar otros dropdowns
                            document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                                if (menu !== registroMenu) {
                                    menu.classList.remove('show');
                                    var toggle = menu.closest('.dropdown').querySelector('.dropdown-toggle');
                                    if (toggle) toggle.setAttribute('aria-expanded', 'false');
                                }
                            });
                            registroMenu.classList.add('show');
                            this.setAttribute('aria-expanded', 'true');
                        }
                    }
                });
            }
            
            // Prevenir que el clic dentro del dropdown cierre el menú
            document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
                menu.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            });
            
            // Cerrar menú principal al hacer clic fuera
            var navbarToggler = document.querySelector('.navbar-toggler');
            document.addEventListener('click', function(event) {
                var isClickInsideNavbar = event.target.closest('.navbar');
                if (!isClickInsideNavbar && navbarCollapse.classList.contains('show')) {
                    bsCollapse.hide();
                }
            });
            
            // Manejar cambio de tamaño de pantalla
            window.addEventListener('resize', function() {
                if (window.innerWidth > 991.98) {
                    // En desktop, asegurar que todos los dropdowns móviles estén cerrados
                    document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                        menu.classList.remove('show');
                    });
                    document.querySelectorAll('.dropdown-toggle').forEach(function(toggle) {
                        toggle.setAttribute('aria-expanded', 'false');
                    });
                }
            });
        });
    </script>