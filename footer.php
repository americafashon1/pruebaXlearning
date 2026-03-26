<?php
// includes/footer.php
// Footer responsivo unificado
?>

<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-12">
                <div class="footer-section">
                    <h4>X-Learning Online</h4>
                    <p>Aprende idiomas efectivamente desde cualquier lugar con programas innovadores.</p>
                    <div class="mt-3">
                
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="footer-section">
                    <h4></h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div style="background: var(--white); padding: 18px; border-radius: 10px; border-left: 3px solid var(--primary-blue);">
                                <h5 style="font-size: 1.05rem; color: var(--dark-blue); margin-bottom: 6px;">
                                    <i class="fas fa-bullseye"></i> Misión
                                </h5>
                                <p style="font-size: 0.9rem; margin: 0;">Potenciar el aprendizaje con ambientes virtuales inmersivos.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="background: var(--white); padding: 18px; border-radius: 10px; border-left: 3px solid var(--primary-blue);">
                                <h5 style="font-size: 1.05rem; color: var(--dark-blue); margin-bottom: 6px;">
                                    <i class="fas fa-eye"></i> Visión
                                </h5>
                                <p style="font-size: 0.9rem; margin: 0;">Líderes en enseñanza de idiomas en línea.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <div class="footer-section">
                    <h4>Enlaces</h4>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
                        <li><a href="nuestroscursos.php"><i class="fas fa-book"></i> Immerse Hub</a></li>
                        <li><a href="CENNI.php"><i class="fas fa-certificate"></i> Certificaciones</a></li>
                        <li><a href="servicios.php"><i class="fas fa-cogs"></i> Servicios</a></li>
                        <li><a href="canjeregalo.php"><i class="fas fa-gift"></i> Regalos</a></li>
                        <li><a href="blog.php"><i class="fas fa-chart-line"></i> Trayectoria</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="footer-section">
                    <h4 style="text-align: center;">Síguenos</h4>
                    <div class="social-buttons-grid">
                        <a href="https://www.facebook.com/profile.php?id=61555920905204" class="social-btn btn-fb" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/x_learningonline" class="social-btn btn-ig" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.tiktok.com/@x_learningonline" class="social-btn btn-tt" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-tiktok"></i>
                        </a>
                        <a href="https://www.youtube.com/@XLearningOnline" class="social-btn btn-yt" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="https://www.elon.school/index.html" class="social-btn btn-li" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://whatsapp.com/channel/0029Vb5zjsB4SpkKKjmsh90u" class="social-btn btn-wa" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                </div>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2026 X-Learning Online. Todos los derechos reservados.</p>
            <p style="font-size: 0.8rem;">
            </p>
        </div>
    </div>
</footer>

<!-- Scripts comunes -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .footer-section h4 {
        font-size: 1.2rem;
        margin-bottom: 15px;
        color: var(--black);
        font-family: 'Hatton', serif;
    }

    .footer-section p {
        font-size: 0.95rem;
        margin-bottom: 12px;
        color: var(--black);
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 10px;
    }

    .footer-links a {
        color: var(--black);
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        display: inline-block;
    }

    .footer-links a i {
        width: 20px;
        margin-right: 5px;
        font-size: 0.8rem;
    }

    .footer-links a:hover {
        color: var(--primary-blue);
        padding-left: 5px;
        transform: translateX(3px);
    }

    .social-buttons-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        max-width: 250px;
        margin: 0 auto;
    }

    .social-btn {
        position: relative;
        width: 100%;
        padding-bottom: 100%;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .social-btn i {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 1.5rem;
    }

    .social-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    }

    .btn-fb { background: linear-gradient(135deg, #1877F2, #105bb5); }
    .btn-ig { background: linear-gradient(45deg, #f09433, #dc2743); }
    .btn-tt { background: linear-gradient(135deg, #000000, #25F4EE); }
    .btn-yt { background: linear-gradient(135deg, #FF0000, #cc0000); }
    .btn-li { background: linear-gradient(135deg, #0A66C2, #004182); }
    .btn-wa { background: linear-gradient(135deg, #25D366, #128C7E); }

    .copyright {
        text-align: center;
        padding-top: 25px;
        margin-top: 30px;
        border-top: 1px solid rgba(89, 210, 236, 0.2);
        color: var(--black);
        font-size: 0.9rem;
    }

    .copyright a {
        color: var(--dark-blue);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .copyright a:hover {
        color: var(--primary-blue);
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .social-buttons-grid {
            max-width: 200px;
        }
        .footer-links {
            text-align: center;
        }
        .footer-section {
            text-align: center;
        }
    }
</style>