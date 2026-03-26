<?php
session_start();
$usuario_logueado = isset($_SESSION['usuario_id']);
$nombre_usuario = $usuario_logueado ? $_SESSION['usuario_nombre'] : '';
$rol_usuario = $usuario_logueado ? $_SESSION['usuario_rol'] : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Learning Online - Nuestros Cursos</title>
    
    <!-- BOOTSTRAP 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Importación de Fuentes: Hatton y Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hatton:wght@400;600;700&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            /* Colores Principales */
            --primary-blue: #59d2ec;
            --light-blue: #8fe1f2;
            --lighter-blue: #d4f2f9;
            --dark-blue: #1a3a5f;
            --text-dark: #0d1b2a;
            --text-light: #1a3a5f;
            --white: #ffffff;
            --snow: #f8f9fa;
            --dark-mint: #029e99;
            --gris: #616160;
            --medium-gray: #a0a0a0;
            --obscuro: #b4b4b4;
            --black: #000000;
            --border-radius: 20px;
            --transition: all 0.3s ease;
            --heading-font: 'Hatton', serif;
            --body-font: 'Montserrat', sans-serif;
            --cream: #f5f1e8;
            --light-gray: #e0e0e0;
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
            
            /* Nuevos colores neón */
            --neon-blue: #00f3ff;
            --neon-pink: #ff3e9c;
            --neon-purple: #b721ff;
            --neon-cyan: #21f3ff;
            --neon-green: #39ff14;
            --neon-yellow: #ffd700;
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
        }
        
        html, body {
            width: 100%;
            overflow-x: hidden;
        }
        
        body {
            background-color: var(--white);
            color: var(--text-dark);
            line-height: 1.4;
            font-family: 'Montserrat', sans-serif;
            padding-top: 80px;
            overflow-x: hidden;
            width: 100%;
        }
        
        /* --- HERO SECTION (Mejorado) --- */
        .hero {
            background: linear-gradient(135deg, #c6cbe05d 0%, #51d4ff 50%, #2F5177 100%);
            padding: 100px 0 95px;
            text-align: center;
            position: relative;
            overflow: hidden;
            width: 100%;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('img/imgcursos.jpeg');
            background-size: cover;
            background-position: center;
            opacity: 0.1;
            z-index: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
            width: 100%;
        }
        
        .hero h1 {
            font-size: 45px;
            margin-bottom: 20px;
            color: var(--black);
            font-family: 'Hatton', serif;
            text-shadow: 0 4px 12px rgba(0,0,0,0.2);
            line-height: 1.2;
            word-break: break-word;
        }
        
        .hero p {
            font-size: 40px;
            max-width: 800px;
            margin: 0 auto;
            color: var(--black);
            opacity: 0.95;
            line-height: 1.6;
        }

        @media (max-width: 992px) {
            body { padding-top: 70px; }
            .hero { padding: 80px 0 70px; }
            .hero h1 { font-size: 46px; }
            .hero p { font-size: 30px; }
        }

        @media (max-width: 768px) {
            body { padding-top: 65px; }
            .hero { padding: 70px 0 60px; }
            .hero h1 { font-size: 38px; }
            .hero p { font-size: 17px; }
        }

        @media (max-width: 576px) {
            body { padding-top: 60px; }
            .hero { padding: 60px 0 50px; }
            .hero h1 { font-size: 28px; }
            .hero p { font-size: 16px; }
        }

        /* --- COURSES SECTION (Mejorado) --- */
        .courses-section {
            padding: 90px 0;
            background-color: var(--cream);
            width: 100%;
        }
        
        .container {
            max-width: 1400px;
            padding: 0 25px;
            margin: 0 auto;
            width: 100%;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }
        }
        
        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }
        }
        
        .section-title {
            text-align: center;
            font-size: 40px;
            color: var(--black);
            margin-bottom: 20px;
            font-family: 'Hatton', serif;
            position: relative;
            padding-bottom: 25px;
            line-height: 1.2;
            word-break: break-word;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-blue), var(--dark-mint));
            border-radius: 3px;
        }
        
        .section-subtitle {
            text-align: center;
            color: var(--gris);
            font-size: 18px;
            max-width: 800px;
            margin: 0 auto 60px;
            line-height: 1.6;
        }

        @media (max-width: 992px) {
            .section-title { font-size: 42px; }
            .section-subtitle { font-size: 17px; }
        }

        @media (max-width: 768px) {
            .section-title { font-size: 32px; }
            .section-subtitle { font-size: 16px; margin-bottom: 40px; }
        }

        @media (max-width: 576px) {
            .section-title { font-size: 26px; }
            .section-subtitle { font-size: 15px; }
        }
        
        /* --- TARJETAS MEJORADAS CON TÍTULOS MÁS GRANDES --- */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 35px;
            margin-top: 30px;
            width: 100%;
        }
        
        @media (max-width: 768px) {
            .cards-container {
                gap: 25px;
            }
        }
        
        @media (max-width: 576px) {
            .cards-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
        
        .course-card {
            background-color: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(89, 210, 236, 0.1);
        }
        
        .course-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 50px rgba(89, 210, 236, 0.2);
            border-color: var(--primary-blue);
        }
        
        .course-image {
            width: 100%;
            overflow: hidden;
            background-color: var(--light-gray);
            position: relative;
        }
        
        .course-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }
        
        .course-card:hover .course-image img {
            transform: scale(1.05);
        }
        
        .course-category {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, #c6cbe05d 0%, #000000 50%, #2F5177 100%);
            color: white;
            padding: 10px 22px;
            border-radius: 40px;
            font-size: 36px;
            font-weight: 700;
            letter-spacing: 0.5px;
            box-shadow: 0 6px 15px rgba(2, 158, 153, 0.3);
            z-index: 2;
        }
        
    .course-info {
    padding: 35px 25px 40px;
            flex: 1;
            display: flex;
            flex-direction: column;
            text-align: center;
            justify-content: space-between;
        }
        
        @media (max-width: 576px) {
            .course-info {
                padding: 20px 15px 25px;
            }
        }
  .course-title {
   font-size: clamp(30px, 3vw, 52px);
    color: var(--dark-blue);
    font-family: 'Hatton', serif;
    letter-spacing: 1px;
    margin-bottom: 25px;
    line-height: 1.2;
    font-weight: 900;
}

/* PC grande */
@media (min-width: 1200px) {
    .course-title {
        font-size: 56px;
    }
}

/* laptop */
@media (max-width: 1199px) {
    .course-title {
        font-size: 40px;
    }
}

/* tablet */
@media (max-width: 768px) {
    .course-title {
        font-size: 28px;
    }
}

/* celular */
@media (max-width: 576px) {
    .course-title {
        font-size: 24px;
    }
}
       .info-btn {
    background: linear-gradient(135deg, #c6cbe05d 0%, #327db3 50%, #2F5177 100%);
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: 50px;
    font-size: 20px;
    font-weight: 700;
    font-family: 'Hatton', serif;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    box-shadow: 0 8px 20px rgba(89, 145, 236, 0.3);
    width: 100%;
    max-width: 200px;
    text-align: center;
    margin: 0 auto;
    letter-spacing: 0.5px;
}

.info-btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 11px 25px rgba(89, 158, 236, 0.4);
    color: white;
    background: linear-gradient(135deg, #c6cbe05d 0%, #327db3 50%, #2F5177 100%);
}

@media (max-width: 576px) {
    .info-btn {
        padding: 12px 20px;
        font-size: 14px;
        max-width: 180px;
    }
}
        
        /* --- LOCATION SECTION (Responsivo) --- */
        .location-section { 
            padding: 60px 0; 
            background: linear-gradient(135deg, #f5f5f5 0%, #e3f2fd 50%, #2F5177 100%); 
            color: #000000;
            width: 100%;
        }
        
        .location-container {
            width: 100%;
        }
        
        .location-info h2 { 
            font-size: 2rem; 
            font-family: 'Hatton', serif; 
            margin-bottom: 12px; 
            color: var(--black); 
            line-height: 1.1; 
            word-break: break-word;
        }
        
        .location-info p { 
            font-size: 1rem; 
            line-height: 1.4; 
            margin-bottom: 15px; 
            color: var(--black); 
        }
        
        .contact-info { 
            display: flex; 
            flex-direction: column; 
            gap: 10px; 
        }
        
        .contact-item { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            background: rgba(160, 160, 160, 0.6); 
            padding: 12px; 
            border-radius: 9px; 
            flex-wrap: wrap;
        }
        
        @media (max-width: 576px) {
            .contact-item {
                padding: 10px;
                gap: 10px;
            }
        }
        
        .contact-item span, 
        .contact-item h4 { 
            font-size: 1.1rem; 
            margin: 0; 
            word-break: break-word;
        }
        
        @media (max-width: 576px) {
            .contact-item span, 
            .contact-item h4 { 
                font-size: 0.95rem; 
            }
        }
        
        .contact-icon { 
            width: 36px; 
            height: 36px; 
            background: var(--gris); 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 1rem; 
            color: var(--snow); 
            flex-shrink: 0; 
        }
        
        .location-image { 
            position: relative; 
            border-radius: 20px; 
            overflow: hidden; 
            height: auto;
            min-height: 280px;
            box-shadow: 0 16px 30px #0d1b2a; 
            transition: transform 0.4s ease, box-shadow 0.4s ease; 
            margin-top: 25px; 
            width: 100%;
        }
        
        @media (min-width: 992px) { 
            .location-image { 
                margin-top: 0; 
            }
        }
        
        .location-image img { 
            width: 100%; 
            height: auto;
            min-height: 280px;
            object-fit: cover; 
            transition: transform 0.5s ease; 
            display: block;
        }
        
        .location-overlay { 
            position: absolute; 
            bottom: 0; 
            left: 0; 
            right: 0; 
            background: rgba(47, 81, 119, 0.85); 
            padding: 15px; 
            font-size: 0.9rem; 
            backdrop-filter: blur(3px); 
            color: #ffffff;
        }
        
        @media (max-width: 576px) {
            .location-overlay {
                padding: 10px;
            }
            .location-overlay h3 {
                font-size: 1rem;
            }
            .location-overlay p {
                font-size: 0.8rem;
            }
        }
        
        .location-overlay h3 { 
            font-family: 'Hatton', serif; 
            font-size: 1.3rem; 
            margin: 0; 
        }
        
        .btn-map { 
            display: inline-flex; 
            align-items: center; 
            gap: 6px; 
            padding: 6px 12px; 
            background: var(--dark-blue); 
            color: var(--lighter-blue); 
            border-radius: 25px; 
            font-size: 0.85rem; 
            font-weight: 700; 
            text-decoration: none; 
            margin-top: 8px; 
            transition: background 0.3s ease, transform 0.3s ease; 
            font-family: 'Montserrat', sans-serif; 
        }
        
        .btn-map:hover { 
            background: white; 
            color: var(--black); 
        }

        /* Botones flotantes */
        .floating-buttons {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .chatbot-button, .wa-button {
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .chatbot-icon, .wa-icon {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }
        
        .chatbot-icon {
            background: linear-gradient(135deg, var(--neon-purple), var(--neon-blue));
        }
        
        .chatbot-icon i {
            color: white;
            font-size: 28px;
        }
        
        .wa-icon {
            background: linear-gradient(135deg, #25D366, #128C7E);
        }
        
        .wa-icon i { 
            color: white; 
            font-size: 32px; 
        }
        
        .chatbot-button:hover .chatbot-icon,
        .wa-button:hover .wa-icon {
            transform: scale(1.1);
        }
        
        @media (max-width: 576px) {
            .chatbot-icon, .wa-icon {
                width: 48px;
                height: 48px;
            }
            .chatbot-icon i {
                font-size: 24px;
            }
            .wa-icon i {
                font-size: 28px;
            }
        }

        /* Utilidades responsivas */
        .text-center-mobile {
            text-align: center;
        }

        @media (max-width: 768px) {
            .text-md-left {
                text-align: left;
            }
            .text-md-center {
                text-align: center;
            }
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        /* Ajustes de contenedor para móviles */
        @media (max-width: 768px) {
            .row {
                margin-left: 0;
                margin-right: 0;
            }
            [class*="col-"] {
                padding-left: 0;
                padding-right: 0;
            }
        }
    </style>
</head>
<body id="index.php">

<?php if (isset($_GET['logged_out'])): ?>
<div class="alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-5" style="z-index: 9999; min-width: 300px;">
    <i class="fas fa-check-circle"></i> Sesión cerrada correctamente.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Incluir Header -->
<?php include 'includes/header.php'; ?>

<!-- Hero -->
<section class="hero">
    <div class="container hero-content">
        <h1>Immerse Hub</h1>
    </div>
</section>

<!-- Courses Section -->
<section class="courses-section">
    <div class="container">
        <h2 class="section-title">Explora Nuestros Programas</h2>
        
        <div class="cards-container">
            <!-- Card 1 - Inglés grupal -->
            <div class="course-card">
                <div class="course-image">
                    <img src="img/personalizado.png" alt="Curso de Inglés grupal">
                </div>
                <div class="course-info">
                    <a href="inglesgrupal.php" class="info-btn">Social Hub (SH)</a>
                </div>
            </div>
            
            <!-- Card 2 - Inglés personalizado -->
            <div class="course-card">
                <div class="course-image">
                    <img src="img/grupal.png" alt="Curso personalizado">
                </div>
                <div class="course-info">
                    <a href="inglespersonalizado.php" class="info-btn">Private Hub (PH)</a>
                </div>
            </div>
            
            <!-- Card 3 - Francés Súper Intensivo Para Adultos -->
            <div class="course-card">
                <div class="course-image">
                    <img src="img/frances.png" alt="Curso de Francés">
                </div>
                <div class="course-info">
                    <a href="frances.php" class="info-btn">Francés Grupal</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Ubicación y Contacto -->
<section class="location-section" id="ubicacion">
    <div class="container location-container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7 col-12">
                <div class="location-info">
                    <h2>Ubicación y Contacto</h2>

                    <div class="contact-info">
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="contact-text">
                                <h4>Dirección</h4>
                                <span>AV. CAYUCO 12, ZIBATÁ, QRO.</span>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <div class="contact-text">
                                <h4>Teléfono</h4>
                                <span>+52 55-3567-8120</span>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <div class="contact-text">
                                <h4>Email</h4>
                                <span>info@expresslearningonline.com</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-12">
                <div class="location-image">
                    <a href="https://www.google.com/maps?ll=20.683713,-100.341161&z=15&t=m&hl=es-ES&gl=US&mapclient=embed&cid=17444010535249429871" target="_blank">
                        <img src="img/imagen de zibata.jpeg" alt="Vista de Querétaro">
                    </a>
                    <div class="location-overlay">
                        <h3>Zibata, Querétaro</h3>
                        <p>México</p>
                        <a href="https://www.google.com/maps?ll=20.683713,-100.341161&z=15&t=m&hl=es-ES&gl=US&mapclient=embed&cid=17444010535249429871" target="_blank" class="btn-map">
                            <i class="fas fa-map-marker-alt"></i> Ver en Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<!-- BOTONES FLOTANTES - WhatsApp (abajo) y Chatbot (arriba) -->
<style>
    /* Contenedor de botones flotantes */
    .floating-buttons {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1050;
        display: flex;
        flex-direction: column;
        gap: 15px;
        align-items: flex-end;
    }
    
    /* Botón de WhatsApp */
    .wa-button {
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .wa-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #25D366, #128C7E);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
        transition: all 0.3s ease;
    }
    
    .wa-icon i {
        color: white;
        font-size: 32px;
    }
    
    .wa-button:hover .wa-icon {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6);
    }
    
    /* Sobrescribir posición del chatbot dentro del contenedor */
    .floating-buttons .chatbot-container {
        position: relative !important;
        bottom: auto !important;
        right: auto !important;
        left: auto !important;
        top: auto !important;
        margin-bottom: 0;
    }
    
    /* Ajustar ventana del chatbot cuando está dentro del contenedor */
    .floating-buttons .chatbot-window {
        position: fixed;
        bottom: 180px;
        right: 20px;
        left: auto;
        top: auto;
    }
    
    /* Ajustes responsivos */
    @media (max-width: 768px) {
        .floating-buttons {
            bottom: 15px;
            right: 15px;
            gap: 12px;
        }
        .wa-icon {
            width: 55px;
            height: 55px;
        }
        .wa-icon i {
            font-size: 28px;
        }
        .floating-buttons .chatbot-window {
            bottom: 150px;
            right: 15px;
            width: calc(100vw - 30px);
            max-width: 360px;
            height: 520px;
            max-height: calc(100vh - 180px);
        }
    }
    
    @media (max-width: 480px) {
        .floating-buttons {
            bottom: 12px;
            right: 12px;
            gap: 10px;
        }
        .wa-icon {
            width: 50px;
            height: 50px;
        }
        .wa-icon i {
            font-size: 24px;
        }
        .floating-buttons .chatbot-window {
            bottom: 130px;
            right: 12px;
            height: 480px;
            max-height: calc(100vh - 160px);
        }
    }
    
    @media (max-width: 850px) and (orientation: landscape) {
        .floating-buttons .chatbot-window {
            bottom: 100px;
            height: 350px;
            max-height: calc(100vh - 130px);
        }
    }
</style>

<div class="floating-buttons">
    <!-- Chatbot (ARRIBA) -->
    <?php include 'includes/chatBot.php'; ?>
    <!-- Botón de WhatsApp (ABAJO) -->
    <a href="https://wa.me/525535678120" class="wa-button" target="_blank">
        <div class="wa-icon"><i class="fab fa-whatsapp"></i></div>
    </a>
</div>
<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
   
    // Cerrar dropdowns al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });
    
    // Ajustar padding del body para el header dinámico
    function adjustBodyPadding() {
        const header = document.querySelector('header, .navbar-custom, nav');
        if (header) {
            const headerHeight = header.offsetHeight;
            document.body.style.paddingTop = headerHeight + 'px';
        }
    }
    
    window.addEventListener('load', adjustBodyPadding);
    window.addEventListener('resize', adjustBodyPadding);
</script>
</body>
</html>