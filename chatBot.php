<?php
// includes/chatBot.php
// Chatbot Responsivo - Diseño Conversacional Moderno
?>

<style>
/* ===== CHATBOT RESPONSIVO - DISEÑO CONVERSACIONAL MODERNO ===== */
:root {
    --chat-primary: #59d2ec;
    --chat-primary-dark: #2c9bb8;
    --chat-dark: #1a3a5f;
    --chat-dark-light: #2c4a6f;
    --chat-light: #d4f2f9;
    --chat-white: #ffffff;
    --chat-gray: #f8f9fa;
    --chat-gray-dark: #e9ecef;
    --chat-text: #0d1b2a;
    --chat-success: #25D366;
    --chat-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

/* Contenedor principal - Posicionamiento mejorado */
.chatbot-container {
    position: fixed;
    bottom: 25px;
    right: 25px;
    z-index: 9999;
    font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}

/* Botón flotante - Más arriba y con efecto mejorado */
.chatbot-toggle {
    width: 68px;
    height: 68px;
    background: linear-gradient(145deg, var(--chat-primary), var(--chat-dark));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: var(--chat-shadow);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    border: 3px solid rgba(255, 255, 255, 0.3);
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
}

.chatbot-toggle i {
    font-size: 32px;
    color: white;
    transition: all 0.3s ease;
}

.chatbot-toggle:hover {
    transform: scale(1.08) rotate(8deg);
    box-shadow: 0 15px 40px rgba(89, 210, 236, 0.5);
}

.chatbot-toggle:hover i {
    transform: rotate(15deg);
}

/* Badge de notificación */
.chatbot-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: linear-gradient(135deg, #ff6b6b, #ff3e9c);
    color: white;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    animation: pulse-badge 2s infinite;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

@keyframes pulse-badge {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.15); opacity: 0.9; }
}

/* Ventana del chat - Diseño moderno */
.chatbot-window {
    position: fixed;
    bottom: 110px;
    right: 20px;
    width: 400px;
    max-width: calc(100vw - 40px);
    height: 620px;
    max-height: calc(100vh - 130px);
    background: var(--chat-white);
    border-radius: 28px;
    box-shadow: var(--chat-shadow);
    display: none;
    flex-direction: column;
    overflow: hidden;
    z-index: 10000;
    animation: slideUp 0.35s cubic-bezier(0.34, 1.2, 0.64, 1);
    border: 1px solid rgba(89, 210, 236, 0.2);
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.chatbot-window.active {
    display: flex;
}

/* Header del chat - Más atractivo */
.chatbot-header {
    background: linear-gradient(135deg, var(--chat-dark), var(--chat-primary-dark));
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    cursor: pointer;
    backdrop-filter: blur(10px);
    flex-shrink: 0;
}

.chatbot-avatar {
    width: 52px;
    height: 52px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    animation: rotateAvatar 20s linear infinite;
}

@keyframes rotateAvatar {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.chatbot-avatar i {
    font-size: 28px;
    color: white;
    animation: counterRotate 20s linear infinite;
}

@keyframes counterRotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(-360deg); }
}

.chatbot-header-info {
    flex: 1;
}

.chatbot-header-info h3 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 700;
    color: white;
}

.chatbot-status {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 4px;
}

.chatbot-status i {
    font-size: 8px;
    color: #4caf50;
    animation: blink 1.5s infinite;
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.chatbot-status p {
    margin: 0;
    font-size: 0.7rem;
    color: rgba(255, 255, 255, 0.9);
}

.chatbot-close {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    flex-shrink: 0;
    z-index: 10;
    position: relative;
}

.chatbot-close i {
    color: white;
    font-size: 18px;
    pointer-events: none;
}

.chatbot-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
}

/* Área de mensajes */
.chatbot-messages {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    background: linear-gradient(135deg, #f5f7fa 0%, #f8f9fa 100%);
    display: flex;
    flex-direction: column;
    gap: 12px;
}

/* Scrollbar personalizado */
.chatbot-messages::-webkit-scrollbar {
    width: 6px;
}

.chatbot-messages::-webkit-scrollbar-track {
    background: #e0e0e0;
    border-radius: 10px;
}

.chatbot-messages::-webkit-scrollbar-thumb {
    background: var(--chat-primary);
    border-radius: 10px;
}

/* Mensajes */
.chatbot-message {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    max-width: 85%;
    animation: messageFadeIn 0.4s ease;
}

@keyframes messageFadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.chatbot-message.bot {
    align-self: flex-start;
}

.chatbot-message.user {
    align-self: flex-end;
    flex-direction: row-reverse;
}

.message-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.bot .message-avatar {
    background: linear-gradient(135deg, var(--chat-primary), var(--chat-dark));
    color: white;
    box-shadow: 0 2px 8px rgba(89, 210, 236, 0.3);
}

.user .message-avatar {
    background: var(--chat-dark);
    color: white;
}

.message-avatar i {
    font-size: 16px;
}

.message-bubble {
    background: white;
    padding: 12px 16px;
    border-radius: 20px;
    font-size: 0.85rem;
    line-height: 1.5;
    color: var(--chat-text);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    word-wrap: break-word;
}

.bot .message-bubble {
    border-bottom-left-radius: 5px;
    background: white;
}

.user .message-bubble {
    background: linear-gradient(135deg, var(--chat-primary), var(--chat-primary-dark));
    color: white;
    border-bottom-right-radius: 5px;
}

/* Grupo de botones de opciones - Estilo mensaje */
.options-group {
    background: white;
    border-radius: 20px;
    padding: 12px;
    margin-top: 5px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.options-title {
    font-size: 0.75rem;
    color: var(--chat-dark);
    margin-bottom: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.options-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 8px;
}

.option-message-btn {
    background: linear-gradient(135deg, var(--chat-gray), white);
    border: 1px solid rgba(89, 210, 236, 0.3);
    padding: 10px 12px;
    border-radius: 14px;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--chat-dark);
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
    display: flex;
    align-items: center;
    gap: 8px;
    justify-content: center;
}

.option-message-btn i {
    font-size: 14px;
    color: var(--chat-primary);
}

.option-message-btn:hover {
    background: linear-gradient(135deg, var(--chat-primary), var(--chat-dark));
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(89, 210, 236, 0.3);
}

.option-message-btn:hover i {
    color: white;
}

/* Indicador de escritura */
.typing-indicator {
    display: flex;
    gap: 5px;
    padding: 5px 0;
}

.typing-indicator span {
    width: 8px;
    height: 8px;
    background: var(--chat-primary);
    border-radius: 50%;
    animation: typing 1.4s infinite ease-in-out;
}

.typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
.typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

@keyframes typing {
    0%, 60%, 100% { transform: translateY(0); opacity: 0.6; }
    30% { transform: translateY(-8px); opacity: 1; }
}

/* Input area mejorado */
.chatbot-input-area {
    display: flex;
    padding: 15px;
    background: white;
    border-top: 1px solid #e0e0e0;
    gap: 12px;
    align-items: center;
    flex-shrink: 0;
}

.chatbot-input {
    flex: 1;
    padding: 12px 18px;
    border: 2px solid #e0e0e0;
    border-radius: 30px;
    font-size: 0.85rem;
    font-family: inherit;
    outline: none;
    transition: all 0.3s ease;
    background: var(--chat-gray);
}

.chatbot-input:focus {
    border-color: var(--chat-primary);
    background: white;
    box-shadow: 0 0 0 4px rgba(89, 210, 236, 0.1);
}

.chatbot-send {
    width: 46px;
    height: 46px;
    background: linear-gradient(135deg, var(--chat-primary), var(--chat-dark));
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.chatbot-send i {
    color: white;
    font-size: 18px;
}

.chatbot-send:hover {
    transform: scale(1.08);
    box-shadow: 0 5px 15px rgba(89, 210, 236, 0.5);
}

/* Footer del chat */
.chatbot-footer {
    padding: 12px 20px;
    background: white;
    border-top: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-around;
    align-items: center;
    flex-shrink: 0;
}

.chatbot-footer a {
    color: var(--chat-dark);
    text-decoration: none;
    font-size: 0.75rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s ease;
    padding: 5px 10px;
    border-radius: 20px;
}

.chatbot-footer a:hover {
    color: var(--chat-primary);
    background: rgba(89, 210, 236, 0.1);
    transform: translateY(-2px);
}

/* Estilos para contenido especial */
.course-info-card {
    background: linear-gradient(135deg, #f0f7ff, #e8f0fe);
    border-radius: 16px;
    padding: 12px;
    margin: 8px 0;
    border-left: 4px solid var(--chat-primary);
}

.course-title {
    font-weight: 700;
    color: var(--chat-dark);
    margin-bottom: 6px;
    font-size: 0.9rem;
}

.course-detail {
    font-size: 0.8rem;
    color: #616160;
    line-height: 1.4;
}

.promo-code-box {
    background: linear-gradient(135deg, #fff3cd, #ffe69b);
    border-radius: 16px;
    padding: 12px;
    text-align: center;
    margin: 8px 0;
    border: 2px dashed #ffc107;
}

.promo-code {
    font-family: monospace;
    font-size: 1.2rem;
    font-weight: bold;
    color: var(--chat-dark);
    letter-spacing: 2px;
    margin: 8px 0;
}

.convocatoria-img {
    width: 100%;
    max-width: 280px;
    border-radius: 16px;
    margin: 8px 0;
    border: 2px solid var(--chat-primary);
    cursor: pointer;
    transition: all 0.3s ease;
}

.convocatoria-img:hover {
    transform: scale(1.02);
    box-shadow: 0 5px 20px rgba(89, 210, 236, 0.4);
}

.btn-info {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 18px;
    background: linear-gradient(135deg, var(--chat-primary), var(--chat-dark));
    color: white;
    text-decoration: none;
    border-radius: 25px;
    font-size: 0.75rem;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-info:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(89, 210, 236, 0.4);
    color: white;
}

/* Modal para imagen */
.chatbot-modal {
    display: none;
    position: fixed;
    z-index: 10001;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.95);
    cursor: pointer;
}

.chatbot-modal-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 90%;
    border-radius: 20px;
    border: 3px solid var(--chat-primary);
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    box-shadow: 0 0 50px rgba(89, 210, 236, 0.3);
}

/* ===== RESPONSIVE PARA MÓVILES ===== */
@media (max-width: 768px) {
    .chatbot-container {
        bottom: 20px;
        right: 20px;
    }
    
    .chatbot-toggle {
        width: 58px;
        height: 58px;
    }
    
    .chatbot-toggle i {
        font-size: 26px;
    }
    
    .chatbot-window {
        width: calc(100vw - 30px);
        max-width: 380px;
        right: 15px;
        bottom: 95px;
        height: 550px;
        max-height: calc(100vh - 115px);
        border-radius: 24px;
    }
    
    .chatbot-header {
        padding: 14px 16px;
    }
    
    .chatbot-avatar {
        width: 44px;
        height: 44px;
    }
    
    .chatbot-avatar i {
        font-size: 22px;
    }
    
    .chatbot-header-info h3 {
        font-size: 0.95rem;
    }
    
    .chatbot-messages {
        padding: 15px;
    }
    
    .chatbot-message {
        max-width: 90%;
    }
    
    .message-bubble {
        font-size: 0.8rem;
        padding: 10px 14px;
    }
    
    .options-container {
        grid-template-columns: 1fr;
        gap: 8px;
    }
    
    .option-message-btn {
        padding: 8px 12px;
        font-size: 0.75rem;
        justify-content: flex-start;
    }
    
    .chatbot-input {
        padding: 10px 15px;
        font-size: 0.8rem;
    }
    
    .chatbot-send {
        width: 42px;
        height: 42px;
    }
    
    .chatbot-footer a {
        font-size: 0.7rem;
        padding: 4px 8px;
    }
}

/* Móviles muy pequeños */
@media (max-width: 480px) {
    .chatbot-window {
        height: 500px;
        max-height: calc(100vh - 100px);
        bottom: 85px;
    }
    
    .chatbot-messages {
        padding: 12px;
    }
}

/* Landscape mode */
@media (max-width: 850px) and (orientation: landscape) {
    .chatbot-window {
        height: 380px;
        max-height: calc(100vh - 90px);
        bottom: 85px;
    }
    
    .chatbot-messages {
        max-height: 220px;
    }
    
    .options-container {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<!-- HTML del Chatbot -->
<div class="chatbot-container">
    <button class="chatbot-toggle" id="chatbotToggle">
        <i class="fas fa-comment-dots"></i>
        <span class="chatbot-badge" id="chatbotBadge">✨</span>
    </button>
    
    <div class="chatbot-window" id="chatbotWindow">
        <div class="chatbot-header" id="chatbotHeader">
            <div class="chatbot-avatar">
                <i class="fas fa-robot"></i>
            </div>
            <div class="chatbot-header-info">
                <h3>Asistente X-Learning</h3>
                <div class="chatbot-status">
                    <i class="fas fa-circle"></i>
                    <p>En línea 24/7</p>
                </div>
            </div>
            <button class="chatbot-close" id="chatbotClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="chatbot-messages" id="chatbotMessages">
            <!-- Los mensajes se agregarán dinámicamente -->
        </div>
        
        <div class="chatbot-input-area">
            <input type="text" class="chatbot-input" id="chatbotInput" placeholder="Escribe tu mensaje..." autocomplete="off">
            <button class="chatbot-send" id="chatbotSend">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
        
        <div class="chatbot-footer">
            <a href="https://wa.me/525611470824" target="_blank">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
            <a href="mailto:info@expresslearningonline.com">
                <i class="far fa-envelope"></i> Email
            </a>
            <a href="index.php#faq">
                <i class="fas fa-question-circle"></i> FAQ
            </a>
        </div>
    </div>
</div>

<!-- Modal para imágenes -->
<div id="chatbotImageModal" class="chatbot-modal">
    <span class="chatbot-modal-close" id="chatbotModalClose">&times;</span>
    <img class="chatbot-modal-content" id="chatbotModalImage">
</div>

<script>
// ===== CHATBOT JAVASCRIPT - VERSIÓN CORREGIDA =====
(function() {
    // Elementos DOM
    const toggleBtn = document.getElementById('chatbotToggle');
    const windowChat = document.getElementById('chatbotWindow');
    const closeBtn = document.getElementById('chatbotClose');
    const header = document.getElementById('chatbotHeader');
    const messagesContainer = document.getElementById('chatbotMessages');
    const inputField = document.getElementById('chatbotInput');
    const sendBtn = document.getElementById('chatbotSend');
    const badge = document.getElementById('chatbotBadge');
    
    let isOpen = false;
    let conversationStarted = false;
    
    // Base de conocimiento (misma que antes)
    const knowledgeBase = {
        cursos: `📚 <strong>Immerse Hub - Programas disponibles:</strong><br><br>
        <div class="course-info-card">
            <div class="course-title"><i class="fas fa-users"></i> Social Hub (SH)</div>
            <div class="course-detail">📅 Fines de semana • 🕐 7 semanas • 💰 $2,000/módulo</div>
        </div>
        <div class="course-info-card">
            <div class="course-title"><i class="fas fa-user"></i> Private Hub (PH)</div>
            <div class="course-detail">📅 Horario flexible • 🕐 2 semanas • 💰 $3,000/módulo</div>
        </div>
        <div class="course-info-card">
            <div class="course-title"><i class="fas fa-flag-checkered"></i> 🇫🇷 Curso de Francés</div>
            <div class="course-detail">📅 1 año 8 meses • 👨‍🏫 Profesores nativos • 💰 $1,800/módulo</div>
        </div>
        <a href="nuestroscursos.php" class="btn-info">Ver todos los cursos →</a>`,
        
        socialhub: `<div class="course-info-card">
            <div class="course-title"><i class="fas fa-users"></i> Social Hub (SH)</div>
            <div class="course-detail">
                📍 Modalidad grupal<br>
                📅 Fines de semana<br>
                🕐 Duración: 1 año 8 meses<br>
                💰 $2,000 por módulo (cada 6 semanas)<br><br>
                ⏰ Turnos disponibles:<br>
                • 7:00 AM - 11:00 AM<br>
                • 11:00 AM - 3:00 PM
            </div>
            <a href="inglesgrupal.php" class="btn-info">Más información →</a>
        </div>`,
        
        privatehub: `<div class="course-info-card">
            <div class="course-title"><i class="fas fa-user"></i> Private Hub (PH)</div>
            <div class="course-detail">
                📍 Modalidad personalizada<br>
                📅 Horario flexible<br>
                🕐 Duración: 1 año 8 meses<br>
                💰 $3,500 cada 6 semanas<br>
                ⏰ Atención: Lunes a Domingo 5:00 AM - 9:00 PM
            </div>
            <a href="inglespersonalizado.php" class="btn-info">Más información →</a>
        </div>`,
        
        frances: `<div class="course-info-card">
            <div class="course-title"><i class="fas fa-flag-checkered"></i> 🇫🇷 Curso de Francés</div>
            <div class="course-detail">
                🕐 Duración: 1 año 8 meses<br>
                👨‍🏫 Profesores nativos<br>
                💻 Modalidad online<br>
                🎓 Ideal para certificación internacional<br><br>
                💰 Inscripción única: $500<br>
                💰 Colegiatura (cada 6 semanas): $1,800
            </div>
            <a href="frances.php" class="btn-info">Más información →</a>
        </div>`,
        
        certificaciones: `🎓 <strong>Certificaciones internacionales:</strong><br><br>
        • <strong>CENNI</strong> - Certificado Nacional de Nivel de Idioma (SEP)<br>
        • <strong>OXFORD OPT/OTE</strong> - Certificaciones Oxford<br>
        • <strong>TRINITY GESE/ISE</strong> - Certificaciones Trinity College<br>
        • <strong>TOEFL</strong> - Examen de inglés para fines académicos<br>
        • <strong>CAMBRIDGE</strong> - PET, FCE, CAE, CPE<br><br>
        <a href="nuestroscursos.php" class="btn-info">Ver certificaciones →</a>`,
        
        precios: `<div class="promo-code-box">
            <i class="fas fa-tag" style="font-size: 28px; color: #1a3a5f;"></i>
            <div class="promo-code">🎁 ¡Códigos activos!</div>
            <p>Contáctanos para conocer nuestras promociones actuales</p>
        </div>
        <a href="https://wa.me/525535678120" class="btn-info">Solicitar promo →</a>`,
        
        horarios: `⏰ <strong>Horarios disponibles:</strong><br><br>
        📌 <strong>Grupal (Social Hub):</strong><br>
        • Sábados: 7:00-11:00 AM / 11:00 AM-3:00 PM<br>
        • Domingos: 7:00-11:00 AM / 11:00 AM-3:00 PM<br><br>
        📌 <strong>Personalizado (Private Hub):</strong><br>
        • Lunes a domingo: 5:00 AM - 9:00 PM<br>
        • Tú eliges el día y horario<br><br>
        📌 <strong>Atención a clientes:</strong><br>
        • WhatsApp: Lunes a domingo 9:00 AM - 7:00 PM`,
        
        inicios: `📅 <strong>Próximos inicios de cursos:</strong><br><br>
        <div style="text-align: center;">
            <img src="img/convocatoria.jpeg" alt="Convocatoria" class="convocatoria-img" onclick="openChatbotImage('img/convocatoria.jpeg')">
            <div class="img-caption">
                <i class="fas fa-search-plus"></i> Haz clic en la imagen para ampliar
            </div>
        </div>
        📞 ¿Tienes dudas? <a href="https://wa.me/525535678120" class="chatbot-link">Contacta a un asesor</a>`,
        
        contacto: `📞 <strong>Canales de contacto:</strong><br><br>
        👩‍🏫 Maestra Angélica Romero<br><br>
        📱 <strong>WhatsApp:</strong> <a href="https://wa.me/525535678120" class="chatbot-link">+525535678120</a><br>
        📧 <strong>Email:</strong> info@expresslearningonline.com<br>
        📍 <strong>Oficina:</strong> AV. CAYUCO 12, ZIBATÁ, QRO.<br><br>
        📱 Síguenos en redes sociales para enterarte de las últimas noticias!`,
        
        inscripcion: `📝 <strong>Proceso de inscripción:</strong><br><br>
        1️⃣ Contacta por WhatsApp o formulario<br>
        2️⃣ Evaluación de nivel gratuita<br>
        3️⃣ Elige horario y modalidad<br>
        4️⃣ Realiza el pago<br>
        5️⃣ ¡Comienza a aprender!<br><br>
        <a href="registro.php" class="btn-info">Inscribirme ahora →</a>`,
        
        default: `❓ No entendí tu pregunta. ¿Puedes ser más específico?<br><br>
        Puedo ayudarte con estos temas:<br><br>
        ${getOptionsButtons()}<br>
        <div style="background: #f0f7ff; padding: 12px; border-radius: 12px; margin-top: 10px;">
            💬 ¿Necesitas ayuda personalizada?<br>
            <a href="https://wa.me/525535678120" target="_blank" class="btn-info" style="margin-top: 8px;">
                <i class="fab fa-whatsapp"></i> Chat con asesor
            </a>
        </div>`
    };
    
    // Generar botones de opciones como HTML
    function getOptionsButtons() {
        return `<div class="options-group">
            <div class="options-title">📌 Temas de ayuda:</div>
            <div class="options-container">
                <button class="option-message-btn" data-opt="cursos"><i class="fas fa-book"></i> Immerse Hub</button>
                <button class="option-message-btn" data-opt="certificaciones"><i class="fas fa-certificate"></i> Certificaciones</button>
                <button class="option-message-btn" data-opt="precios"><i class="fas fa-tag"></i> Precios</button>
                <button class="option-message-btn" data-opt="horarios"><i class="fas fa-clock"></i> Horarios</button>
                <button class="option-message-btn" data-opt="inicios"><i class="fas fa-calendar"></i> Inicios</button>
                <button class="option-message-btn" data-opt="contacto"><i class="fas fa-headset"></i> Contacto</button>
            </div>
        </div>`;
    }
    
    // Mensaje de bienvenida con opciones
    function showWelcomeMessage() {
        const welcomeText = `<strong>✨ ¡Hola! Soy el Asistente de X-Learning Online</strong><br><br>
        👋 Estoy aquí para ayudarte con todas tus dudas.<br><br>
        ${getOptionsButtons()}<br>
        💡 <strong>Tip:</strong> También puedes escribir tu pregunta directamente.`;
        
        addMessage(welcomeText, true, true);
        conversationStarted = true;
    }
    
    // Función para obtener respuesta
    function getResponse(query) {
        const q = query.toLowerCase().trim();
        
        // Saludos
        if (q.match(/^(hola|buenos|buenas|hello|hi|hey|qué tal|que tal)/)) {
            return `👋 ¡Hola! ¿En qué puedo ayudarte?<br><br>${getOptionsButtons()}`;
        }
        
        // Despedidas
        if (q.match(/^(gracias|adios|adiós|chao|bye|ok|ok gracias)/)) {
            return "¡De nada! 😊 ¿Hay algo más en lo que pueda ayudarte? Estoy aquí para ti.<br><br>¡Que tengas un excelente día! 🌟";
        }
        
        // Cursos en general
        if (q.includes('curso') || q.includes('immerse') || q.includes('hub') || q.includes('clase') || q.includes('sesion') || q.includes('oferta')) {
            return knowledgeBase.cursos;
        }
        
        // Social Hub
        if (q.includes('social hub') || q.includes('socialhub') || q.includes('sh') || (q.includes('grupal') && !q.includes('private'))) {
            return knowledgeBase.socialhub;
        }
        
        // Private Hub
        if (q.includes('private hub') || q.includes('privatehub') || q.includes('ph') || q.includes('personalizado')) {
            return knowledgeBase.privatehub;
        }
        
        // Francés
        if (q.includes('frances') || q.includes('francés') || q.includes('frances')) {
            return knowledgeBase.frances;
        }
        
        // Certificaciones
        if (q.includes('certi') || q.includes('titulo') || q.includes('diploma') || q.includes('cenni') || q.includes('oxford') || q.includes('toefl') || q.includes('trinity')) {
            return knowledgeBase.certificaciones;
        }
        
        // Precios y descuentos
        if (q.includes('precio') || q.includes('costo') || q.includes('descuento') || q.includes('promo') || q.includes('codigo') || q.includes('pagar') || q.includes('mensualidad') || q.includes('cuesta')) {
            return knowledgeBase.precios;
        }
        
        // Horarios
        if (q.includes('horario') || q.includes('hora') || q.includes('disponibilidad') || q.includes('cuándo') || q.includes('cuando')) {
            return knowledgeBase.horarios;
        }
        
        // Inicios / fechas
        if (q.includes('inicio') || q.includes('inicios') || q.includes('convoca') || q.includes('fecha') || q.includes('proximo') || q.includes('próximo') || q.includes('inician')) {
            return knowledgeBase.inicios;
        }
        
        // Contacto
        if (q.includes('contacto') || q.includes('whatsapp') || q.includes('whats') || q.includes('telefono') || q.includes('teléfono') || q.includes('email') || q.includes('correo') || q.includes('asesor') || q.includes('hablar')) {
            return knowledgeBase.contacto;
        }
        
        // Inscripción
        if (q.includes('inscrip') || q.includes('registro') || q.includes('apuntar') || q.includes('matricular') || q.includes('como me inscribo')) {
            return knowledgeBase.inscripcion;
        }
        
        return knowledgeBase.default;
    }
    
    // Agregar mensaje al chat
    function addMessage(text, isBot = true, isHtml = true) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `chatbot-message ${isBot ? 'bot' : 'user'}`;
        
        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.innerHTML = isBot ? '<i class="fas fa-robot"></i>' : '<i class="fas fa-user"></i>';
        
        const bubble = document.createElement('div');
        bubble.className = 'message-bubble';
        
        if (isHtml) {
            bubble.innerHTML = text;
        } else {
            bubble.textContent = text;
        }
        
        messageDiv.appendChild(avatar);
        messageDiv.appendChild(bubble);
        messagesContainer.appendChild(messageDiv);
        
        // Scroll al final
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
        
        // Si el mensaje contiene botones, agregar event listeners
        if (isBot && text.includes('option-message-btn')) {
            attachButtonListeners();
        }
    }
    
    // Adjuntar event listeners a los botones dinámicos
    function attachButtonListeners() {
        document.querySelectorAll('.option-message-btn').forEach(btn => {
            btn.removeEventListener('click', handleOptionClick);
            btn.addEventListener('click', handleOptionClick);
        });
    }
    
    // Manejador de clic en opciones
    function handleOptionClick(e) {
        e.stopPropagation();
        const option = this.getAttribute('data-opt');
        const optionText = this.textContent.trim();
        
        // Mostrar la opción seleccionada como mensaje del usuario
        addMessage(optionText, false, false);
        
        // Mostrar indicador de escritura
        showTyping();
        
        // Responder según la opción
        setTimeout(() => {
            hideTyping();
            const responses = {
                'cursos': knowledgeBase.cursos,
                'certificaciones': knowledgeBase.certificaciones,
                'precios': knowledgeBase.precios,
                'horarios': knowledgeBase.horarios,
                'inicios': knowledgeBase.inicios,
                'contacto': knowledgeBase.contacto
            };
            
            let response = responses[option];
            if (!response) {
                response = getResponse(optionText);
            }
            addMessage(response, true, true);
        }, 500);
    }
    
    // Mostrar indicador de escritura
    let typingIndicator = null;
    function showTyping() {
        if (typingIndicator) return;
        typingIndicator = document.createElement('div');
        typingIndicator.className = 'chatbot-message bot';
        typingIndicator.id = 'typingIndicator';
        typingIndicator.innerHTML = `
            <div class="message-avatar"><i class="fas fa-robot"></i></div>
            <div class="message-bubble">
                <div class="typing-indicator"><span></span><span></span><span></span></div>
            </div>
        `;
        messagesContainer.appendChild(typingIndicator);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    function hideTyping() {
        if (typingIndicator) {
            typingIndicator.remove();
            typingIndicator = null;
        }
    }
    
    // Enviar mensaje
    function sendMessage() {
        const userText = inputField.value.trim();
        if (userText === '') return;
        
        addMessage(userText, false, false);
        inputField.value = '';
        showTyping();
        
        setTimeout(() => {
            hideTyping();
            const response = getResponse(userText);
            addMessage(response, true, true);
        }, 600);
    }
    
    // Función para cerrar el chat
    function closeChat() {
        isOpen = false;
        windowChat.classList.remove('active');
        if (badge) badge.style.display = 'flex';
    }
    
    // Función para abrir el chat
    function openChat() {
        isOpen = true;
        windowChat.classList.add('active');
        if (badge) badge.style.display = 'none';
        if (!conversationStarted) {
            setTimeout(() => showWelcomeMessage(), 300);
        } else {
            setTimeout(() => inputField.focus(), 350);
        }
    }
    
    // Función para toggle del chat
    function toggleChat() {
        if (isOpen) {
            closeChat();
        } else {
            openChat();
        }
    }
    
    // CORRECCIÓN PRINCIPAL: Manejador específico para el botón de cerrar
    // Evitar que el evento se propague al header
    if (closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            e.stopPropagation(); // IMPORTANTE: Evita que el evento llegue al header
            e.preventDefault();
            console.log('Botón cerrar clickeado'); // Para debugging
            closeChat();
        });
    }
    
    // Manejador para el header - solo abre/cierra si el clic NO fue en el botón de cerrar
    if (header) {
        header.addEventListener('click', function(e) {
            // Si el clic fue en el botón de cerrar o en sus hijos, no hacer nada
            if (closeBtn && (e.target === closeBtn || closeBtn.contains(e.target))) {
                return;
            }
            // Si el clic fue en el avatar o en el área de info, abrir/cerrar
            toggleChat();
        });
    }
    
    // Manejador para el botón de toggle principal
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleChat();
        });
    }
    
    // Manejador para el botón de enviar
    if (sendBtn) {
        sendBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            sendMessage();
        });
    }
    
    // Manejador para input con Enter
    if (inputField) {
        inputField.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.stopPropagation();
                sendMessage();
            }
        });
    }
    
    // Inicialización
    conversationStarted = false;
    
    // Ocultar badge después de 3 segundos si no se abre
    setTimeout(() => {
        if (!isOpen && badge) {
            badge.style.display = 'flex';
        }
    }, 3000);
    
    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
        const modal = document.getElementById('chatbotImageModal');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
})();

// Función para abrir modal de imagen
function openChatbotImage(imgSrc) {
    const modal = document.getElementById('chatbotImageModal');
    const modalImg = document.getElementById('chatbotModalImage');
    if (modal && modalImg) {
        modal.style.display = "block";
        modalImg.src = imgSrc;
    }
}

// Cerrar modal de imagen
document.getElementById('chatbotModalClose')?.addEventListener('click', function() {
    document.getElementById('chatbotImageModal').style.display = "none";
});
</script>