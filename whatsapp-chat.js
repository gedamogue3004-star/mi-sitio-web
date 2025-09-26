// WhatsApp Widget Premium - Código completo en un solo archivo JS
(function() {
    'use strict';
    
    // Configuración mejorada con horarios personalizados
    const config = {
        phoneNumber: '51941722518',
        companyName: 'Gestión QHSEC',
        welcomeMessage: 'Hola 👋 Bienvenido a Gestión QHSEC. ¿En qué podemos ayudarte?',
        offlineMessage: 'Hola! En este momento no estamos atendiendo, pero recibiremos tu consulta y te responderemos en nuestro horario de atención.',
        defaultMessage: 'Hola, me comunico desde la web de Gestión QHSEC y me gustaría obtener más información.',
        notificationDelay: 4000,
        autoShowDelay: 8000,
        // URLs de las imágenes de perfil
        profileImages: {
            company: 'assets/img/logo-perfil.jpg',
            assistant: 'assets/img/logo-perfil.jpg'
        },
        colors: {
            primary: '#8cc053',
            secondary: '#6a9c3f',
            whatsapp: '#25D366',
            whatsappDark: '#1faa59',
            success: '#10B981',
            background: '#f8fafc'
        },
        animations: {
            enabled: true,
            duration: 400
        },
        // Horario de atención mejorado
        businessHours: {
            monday: { start: 8, end: 18 },
            tuesday: { start: 8, end: 18 },
            wednesday: { start: 8, end: 18 },
            thursday: { start: 8, end: 18 },
            friday: { start: 8, end: 18 },
            saturday: { start: 9, end: 13 },
            sunday: { start: 0, end: 0 } // Domingo cerrado
        },
        // Mensajes personalizados por día
        dayMessages: {
            sunday: '¡Hola! Hoy es domingo y nuestro equipo está descansando. Déjanos tu mensaje y te responderemos el lunes en horario de atención.',
            afterHours: '¡Hola! Fuera de nuestro horario de atención, pero nos pondremos en contacto contigo a la brevedad.'
        }
    };
    
    // Sistema de detección de dispositivos
    const deviceDetector = {
        isMobile: () => /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent),
        isTablet: () => /(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i.test(navigator.userAgent),
        isTouch: () => 'ontouchstart' in window || navigator.maxTouchPoints > 0
    };
    
    // Crear elementos del DOM con mejoras
    function createChatElements() {
        const qsecWidgetDiv = document.createElement('div');
        qsecWidgetDiv.className = 'qsec-whatsapp-widget';
        qsecWidgetDiv.innerHTML = `
            <div class="qsec-fab-container">
                <div class="qsec-pulse-rings">
                    <div class="qsec-pulse-ring"></div>
                    <div class="qsec-pulse-ring delay-1"></div>
                    <div class="qsec-pulse-ring delay-2"></div>
                </div>
                <button class="qsec-fab" aria-label="Abrir chat de WhatsApp">
                    <div class="qsec-fab-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.525 3.687"/>
                        </svg>
                    </div>
                    <div class="qsec-notification-badge" id="qsec-notification-badge">1</div>
                </button>
            </div>
            
            <div class="qsec-chat-widget" id="qsec-chat-widget">
                <div class="qsec-chat-header" id="qsec-chat-header">
                    <div class="qsec-header-content">
                        <div class="qsec-company-info">
                            <div class="qsec-company-avatar">
                                <img src="${config.profileImages.company}" alt="${config.companyName}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <svg style="display:none;" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 9V7L15 1H5C3.89 1 3 1.89 3 3V21C3 22.11 3.89 23 5 23H19C20.11 23 21 22.11 21 21V9H21ZM19 21H5V3H13V9H19V21Z"/>
                                </svg>
                            </div>
                            <div class="qsec-company-details">
                                <h3>${config.companyName}</h3>
                                <p class="qsec-online-status" id="qsec-online-status">
                                    <span class="qsec-status-indicator" id="qsec-status-indicator"></span>
                                    <span id="qsec-status-text">En línea</span>
                                </p>
                            </div>
                        </div>
                        <button class="qsec-close-button" id="qsec-close-chat" aria-label="Cerrar chat">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="qsec-schedule-info" id="qsec-schedule-info" style="display: none;">
                        <p>
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12,20A7,7 0 0,1 5,13A7,7 0 0,1 12,6A7,7 0 0,1 19,13A7,7 0 0,1 12,20M12,4A9,9 0 0,0 3,13A9,9 0 0,0 12,22A9,9 0 0,0 21,13A9,9 0 0,0 12,4M12.5,8H11V14L15.75,16.85L16.5,15.62L12.5,13.25V8M7.88,3.39L6.6,1.86L2,5.71L3.29,7.24L7.88,3.39M22,5.72L17.4,1.86L16.11,3.39L20.71,7.25L22,5.72Z"/>
                            </svg>
                            <span id="qsec-schedule-text"></span>
                        </p>
                    </div>
                </div>
                
                <div class="qsec-chat-body">
                    <div class="qsec-message-list" id="qsec-message-list">
                        <div class="qsec-message qsec-assistant-message">
                            <div class="qsec-message-avatar">
                                <img src="${config.profileImages.assistant}" alt="Asistente" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <svg style="display:none;" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12,19.2C9.5,19.2 7.29,17.92 6,16C6.03,14 10,12.9 12,12.9C14,12.9 17.97,14 18,16C16.71,17.92 14.5,19.2 12,19.2M12,5A3,3 0 0,1 15,8A3,3 0 0,1 12,11A3,3 0 0,1 9,8A3,3 0 0,1 12,5M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12C22,6.47 17.5,2 12,2Z"/>
                                </svg>
                            </div>
                            <div class="qsec-message-content">
                                <div class="qsec-message-text" id="qsec-welcome-message">${config.welcomeMessage}</div>
                                <div class="qsec-message-time" id="qsec-message-time">Justo ahora</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="qsec-typing-indicator" id="qsec-typing-indicator">
                        <div class="qsec-typing-dots">
                            <div class="qsec-dot"></div>
                            <div class="qsec-dot"></div>
                            <div class="qsec-dot"></div>
                        </div>
                        <span>Escribiendo...</span>
                    </div>
                </div>
                
                <div class="qsec-chat-footer">
                    <button class="qsec-whatsapp-action-btn" id="qsec-open-whatsapp">
                        <div class="qsec-btn-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.525 3.687"/>
                            </svg>
                        </div>
                        <span class="qsec-btn-text" id="qsec-btn-text">Iniciar conversación</span>
                        <div class="qsec-btn-arrow">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M8.59,16.58L13.17,12L8.59,7.41L10,6L16,12L10,18L8.59,16.58Z"/>
                            </svg>
                        </div>
                    </button>
                </div>
            </div>
        `;
        
        // Añadir estilos CSS
        const style = document.createElement('style');
        style.textContent = `
            .qsec-whatsapp-widget {
                --primary: #8cc053;
                --primary-dark: #6a9c3f;
                --whatsapp: #25D366;
                --whatsapp-dark: #1faa59;
                --success: #10B981;
                --offline: #9CA3AF;
                --bg: #f8fafc;
                --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.1);
                --shadow-md: 0 8px 25px rgba(0, 0, 0, 0.15);
                --shadow-lg: 0 20px 40px rgba(0, 0, 0, 0.2);
                --shadow-whatsapp: 0 8px 32px rgba(37, 211, 102, 0.3);
                --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
                --gradient-whatsapp: linear-gradient(135deg, var(--whatsapp) 0%, var(--whatsapp-dark) 100%);
                --gradient-offline: linear-gradient(135deg, var(--offline) 0%, #6B7280 100%);
                --ease-bounce: cubic-bezier(0.68, -0.55, 0.265, 1.55);
                --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
                font-synthesis: none;
                text-rendering: optimizeLegibility;
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }
            
            .qsec-fab-container {
                position: fixed;
                bottom: 24px;
                right: 24px;
                z-index: 999999;
            }
            
            .qsec-pulse-rings {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                pointer-events: none;
            }
            
            .qsec-pulse-ring {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 72px;
                height: 72px;
                border: 3px solid var(--whatsapp);
                border-radius: 50%;
                opacity: 0;
                animation: qsec-pulse-ring 2s infinite var(--ease-smooth);
            }
            
            .qsec-pulse-ring.delay-1 {
                animation-delay: 0.5s;
            }
            
            .qsec-pulse-ring.delay-2 {
                animation-delay: 1s;
            }
            
            @keyframes qsec-pulse-ring {
                0% {
                    transform: translate(-50%, -50%) scale(1);
                    opacity: 0.8;
                }
                100% {
                    transform: translate(-50%, -50%) scale(1.8);
                    opacity: 0;
                }
            }
            
            .qsec-fab {
                position: relative;
                width: 64px;
                height: 64px;
                background: var(--gradient-whatsapp);
                border: none;
                border-radius: 50%;
                cursor: pointer;
                box-shadow: var(--shadow-whatsapp);
                transition: all 0.3s var(--ease-bounce);
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .qsec-fab::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(45deg, rgba(255,255,255,0.2) 0%, transparent 50%, rgba(255,255,255,0.1) 100%);
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            
            .qsec-fab:hover::before {
                opacity: 1;
            }
            
            .qsec-fab:hover {
                transform: scale(1.1) rotate(-5deg);
                box-shadow: 0 12px 40px rgba(37, 211, 102, 0.4);
            }
            
            .qsec-fab:active {
                transform: scale(1.05);
            }
            
            .qsec-fab-icon {
                width: 32px;
                height: 32px;
                color: white;
                transition: transform 0.3s var(--ease-bounce);
            }
            
            .qsec-fab:hover .qsec-fab-icon {
                transform: scale(1.1);
            }
            
            .qsec-notification-badge {
                position: absolute;
                top: -6px;
                right: -6px;
                width: 24px;
                height: 24px;
                background: linear-gradient(135deg, #ff4757 0%, #ff3742 100%);
                color: white;
                border-radius: 50%;
                display: none;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                font-weight: 700;
                animation: qsec-badge-bounce 2s infinite;
                box-shadow: 0 3px 12px rgba(255, 71, 87, 0.4);
                border: 2px solid white;
            }
            
            @keyframes qsec-badge-bounce {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.2); }
            }
            
            .qsec-chat-widget {
                position: fixed;
                bottom: 100px;
                right: 24px;
                width: 380px;
                max-height: 600px;
                background: white;
                border-radius: 24px;
                box-shadow: var(--shadow-lg);
                display: none;
                flex-direction: column;
                z-index: 999998;
                overflow: hidden;
                opacity: 0;
                transform: scale(0.8) translateY(20px);
                transform-origin: bottom right;
                transition: all 0.4s var(--ease-bounce);
                border: 1px solid rgba(0, 0, 0, 0.08);
            }
            
            .qsec-chat-widget.show {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
            
            .qsec-chat-header {
                background: var(--gradient-primary);
                color: white;
                padding: 20px;
                position: relative;
                overflow: hidden;
            }
            
            .qsec-chat-header.offline {
                background: var(--gradient-offline);
            }
            
            .qsec-chat-header::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url('data:image/svg+xml,<svg viewBox="0 0 100 20" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="shine" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" style="stop-color:rgba(255,255,255,0);stop-opacity:1" /><stop offset="50%" style="stop-color:rgba(255,255,255,0.1);stop-opacity:1" /><stop offset="100%" style="stop-color:rgba(255,255,255,0);stop-opacity:1" /></linearGradient></defs><rect width="100" height="20" fill="url(%23shine)" /></svg>') repeat-x;
                animation: qsec-shine 3s ease-in-out infinite;
                opacity: 0.6;
            }
            
            @keyframes qsec-shine {
                0%, 100% { transform: translateX(-100%); }
                50% { transform: translateX(100%); }
            }
            
            .qsec-header-content {
                display: flex;
                justify-content: space-between;
                align-items: center;
                position: relative;
                z-index: 1;
            }
            
            .qsec-company-info {
                display: flex;
                align-items: center;
                gap: 12px;
            }
            
            .qsec-company-avatar {
                width: 48px;
                height: 48px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                backdrop-filter: blur(10px);
                border: 2px solid rgba(255, 255, 255, 0.3);
                overflow: hidden;
            }
            
            .qsec-company-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            
            .qsec-company-details h3 {
                margin: 0;
                font-size: 18px;
                font-weight: 700;
                letter-spacing: 0.5px;
            }
            
            .qsec-online-status {
                display: flex;
                align-items: center;
                gap: 6px;
                margin: 4px 0 0 0;
                font-size: 13px;
                opacity: 0.9;
            }
            
            .qsec-status-indicator {
                width: 8px;
                height: 8px;
                background: #ffffff;
                border-radius: 50%;
                animation: qsec-status-pulse 2s infinite;
            }
            
            .qsec-status-indicator.offline {
                background: #D1D5DB;
                animation: none;
            }
            
            @keyframes qsec-status-pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.5; }
            }
            
            .qsec-close-button {
                width: 36px;
                height: 36px;
                background: rgba(255, 255, 255, 0.1);
                border: none;
                border-radius: 50%;
                color: white;
                cursor: pointer;
                display: flex;  
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
                backdrop-filter: blur(10px);
            }
            
            .qsec-close-button svg {
                width: 20px;
                height: 20px;
            }
            
            .qsec-close-button:hover {
                background: rgba(255, 255, 255, 0.2);
                transform: rotate(90deg);
            }
            
            .qsec-chat-body {
                padding: 20px;
                background: var(--bg);
                flex: 1;
                overflow-y: auto;
                max-height: 400px;
            }
            
            .qsec-message-list {
                display: flex;
                flex-direction: column;
                gap: 16px;
            }
            
            .qsec-message {
                display: flex;
                gap: 12px;
                animation: qsec-message-appear 0.4s var(--ease-bounce);
            }
            
            @keyframes qsec-message-appear {
                0% {
                    opacity: 0;
                    transform: translateY(10px);
                }
                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .qsec-message-avatar {
                width: 36px;
                height: 36px;
                background: var(--gradient-primary);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                flex-shrink: 0;
                box-shadow: var(--shadow-sm);
                overflow: hidden;
            }
            
            .qsec-message-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            
            .qsec-message-content {
                flex: 1;
                max-width: calc(100% - 48px);
            }
            
            .qsec-message-text {
                background: white;
                padding: 16px;
                border-radius: 18px;
                border-bottom-left-radius: 6px;
                box-shadow: var(--shadow-sm);
                font-size: 14px;
                line-height: 1.5;
                color: #374151;
                position: relative;
                border: 1px solid rgba(0, 0, 0, 0.05);
            }
            
            .qsec-message-text::before {
                content: '';
                position: absolute;
                left: -8px;
                bottom: 0;
                width: 0;
                height: 0;
                border-right: 8px solid white;
                border-bottom: 8px solid transparent;
            }
            
            .qsec-message-time {
                margin-top: 8px;
                font-size: 12px;
                color: #9ca3af;
                font-weight: 500;
            }
            
            .qsec-typing-indicator {
                display: none;
                align-items: center;
                gap: 12px;
                margin-top: 16px;
                padding: 12px 16px;
                background: white;
                border-radius: 18px;
                box-shadow: var(--shadow-sm);
                font-size: 13px;
                color: #6b7280;
            }
            
            .qsec-typing-dots {
                display: flex;
                gap: 4px;
            }
            
            .qsec-dot {
                width: 8px;
                height: 8px;
                background: var(--primary);
                border-radius: 50%;
                animation: qsec-typing-bounce 1.4s infinite ease-in-out;
            }
            
            .qsec-dot:nth-child(2) {
                animation-delay: 0.2s;
            }
            
            .qsec-dot:nth-child(3) {
                animation-delay: 0.4s;
            }
            
            @keyframes qsec-typing-bounce {
                0%, 80%, 100% {
                    transform: scale(0.8);
                    opacity: 0.5;
                }
                40% {
                    transform: scale(1);
                    opacity: 1;
                }
            }
            
            .qsec-chat-footer {
                padding: 20px;
                background: white;
                border-top: 1px solid rgba(0, 0, 0, 0.05);
            }
            
            .qsec-whatsapp-action-btn {
                width: 100%;
                background: var(--gradient-whatsapp);
                color: white;
                border: none;
                border-radius: 16px;
                padding: 16px 20px;
                font-size: 15px;
                font-weight: 600;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: space-between;
                transition: all 0.3s var(--ease-bounce);
                box-shadow: var(--shadow-sm);
                position: relative;
                overflow: hidden;
            }
            
            .qsec-whatsapp-action-btn.offline {
                background: var(--gradient-offline);
            }
            
            .qsec-whatsapp-action-btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.6s ease;
            }
            
            .qsec-whatsapp-action-btn:hover::before {
                left: 100%;
            }
            
            .qsec-whatsapp-action-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 30px rgba(37, 211, 102, 0.4);
            }
            
            .qsec-whatsapp-action-btn.offline:hover {
                box-shadow: 0 8px 30px rgba(156, 163, 175, 0.4);
            }
            
            .qsec-whatsapp-action-btn:active {
                transform: translateY(0);
            }
            
            .qsec-btn-icon svg {
                width: 20px;
                height: 20px;
            }
            
            .qsec-btn-text {
                flex: 1;
                text-align: center;
                letter-spacing: 0.5px;
            }
            
            .qsec-btn-arrow {
                opacity: 0.8;
                transition: transform 0.3s ease;
            }
            
            .qsec-btn-arrow svg {
                width: 18px;
                height: 18px;
            }
            
            .qsec-whatsapp-action-btn:hover .qsec-btn-arrow {
                transform: translateX(4px);
                opacity: 1;
            }
            
            .qsec-schedule-info {
                background: rgba(255, 255, 255, 0.1);
                borderRadius: 12px;
                padding: 12px;
                margin-top: 12px;
                font-size: 12px;
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }
            
            .qsec-schedule-info p {
                margin: 0;
                display: flex;
                align-items: center;
                gap: 6px;
            }
            
            .qsec-schedule-info svg {
                width: 14px;
                height: 14px;
                flex-shrink: 0;
            }
            
            /* Responsive Design */
            @media (max-width: 768px) {
                .qsec-fab-container {
                    bottom: 20px;
                    right: 20px;
                }
                
                .qsec-chat-widget {
                    width: calc(100vw - 40px);
                    right: 20px;
                    bottom: 90px;
                    max-width: 360px;
                }
            }
            
            @media (max-width: 480px) {
                .qsec-fab {
                    width: 56px;
                    height: 56px;
                }
                
                .qsec-fab-icon {
                    width: 28px;
                    height: 28px;
                }
                
                .qsec-chat-widget {
                    width: calc(100vw - 20px);
                    right: 10px;
                    bottom: 80px;
                    border-radius: 20px;
                }
                
                .qsec-chat-header {
                    padding: 16px;
                }
                
                .qsec-company-avatar {
                    width: 40px;
                    height: 40px;
                }
                
                .qsec-company-details h3 {
                    font-size: 16px;
                }
                
                .qsec-chat-body {
                    padding: 16px;
                    max-height: 300px;
                }
                
                .qsec-chat-footer {
                    padding: 16px;
                }
                
                .qsec-whatsapp-action-btn {
                    padding: 14px 18px;
                    font-size: 14px;
                }
            }
            
            /* Accesibilidad */
            @media (prefers-reduced-motion: reduce) {
                .qsec-pulse-ring,
                .qsec-notification-badge,
                .qsec-status-indicator,
                .qsec-dot {
                    animation: none !important;
                }
                
                .qsec-fab,
                .qsec-chat-widget,
                .qsec-message {
                    transition: none !important;
                }
            }
        `;
        
        document.head.appendChild(style);
        document.body.appendChild(qsecWidgetDiv);
    }
    
    // Funciones de utilidad mejoradas
    const utils = {
        formatTime: () => {
            const now = new Date();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            return `${hours}:${minutes}`;
        },
        
        debounce: (func, wait) => {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        },
        
        getDayName: (dayIndex) => {
            const days = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
            return days[dayIndex];
        },
        
        isBusinessHours: () => {
            const now = new Date();
            const day = now.getDay(); // 0 = domingo, 6 = sábado
            const hour = now.getHours();
            const dayName = utils.getDayName(day);
            
            // Verificar si es domingo
            if (dayName === 'sunday') return false;
            
            // Verificar horario según el día
            const daySchedule = config.businessHours[dayName];
            return hour >= daySchedule.start && hour < daySchedule.end;
        },
        
        getNextBusinessDay: () => {
            const now = new Date();
            let nextDay = new Date(now);
            nextDay.setDate(now.getDate() + 1);
            
            // Saltar fines de semana
            while (nextDay.getDay() === 0 || nextDay.getDay() === 6) {
                nextDay.setDate(nextDay.getDate() + 1);
            }
            
            return nextDay;
        },
        
        getScheduleMessage: () => {
            const now = new Date();
            const day = now.getDay();
            const dayName = utils.getDayName(day);
            const hour = now.getHours();
            
            // Domingo
            if (dayName === 'sunday') {
                return {
                    message: config.dayMessages.sunday,
                    status: 'offline',
                    buttonText: 'Dejar mensaje',
                    scheduleInfo: 'Horario de atención: Lunes a Viernes 8:00 - 18:00, Sábados 9:00 - 13:00'
                };
            }
            
            // Fuera de horario
            const daySchedule = config.businessHours[dayName];
            if (hour < daySchedule.start || hour >= daySchedule.end) {
                let message = config.dayMessages.afterHours;
                
                // Si es después del horario pero aún es el mismo día
                if (hour >= daySchedule.end) {
                    const nextDay = utils.getNextBusinessDay();
                    const options = { weekday: 'long', hour: '2-digit', minute: '2-digit' };
                    message += ` Te responderemos el ${nextDay.toLocaleDateString('es-ES', { weekday: 'long' })} a partir de las ${daySchedule.start}:00.`;
                }
                
                return {
                    message: message,
                    status: 'offline',
                    buttonText: 'Dejar mensaje',
                    scheduleInfo: `Horario de hoy: ${daySchedule.start}:00 - ${daySchedule.end}:00`
                };
            }
            
            // En horario laboral
            return {
                message: config.welcomeMessage,
                status: 'online',
                buttonText: 'Iniciar conversación',
                scheduleInfo: `Abierto hasta las ${daySchedule.end}:00 hoy`
            };
        }
    };
    
    // Sistema de gestión de estado
    const state = {
        isOpen: false,
        hasInteracted: false,
        lastInteraction: null,
        messageCount: 0,
        isOnline: false,
        
        updateStatus: function() {
            const scheduleInfo = utils.getScheduleMessage();
            this.isOnline = scheduleInfo.status === 'online';
            
            const statusElement = document.getElementById('qsec-status-text');
            const statusIndicator = document.getElementById('qsec-status-indicator');
            const welcomeMessage = document.getElementById('qsec-welcome-message');
            const buttonText = document.getElementById('qsec-btn-text');
            const chatHeader = document.getElementById('qsec-chat-header');
            const whatsappButton = document.getElementById('qsec-open-whatsapp');
            const scheduleInfoElement = document.getElementById('qsec-schedule-info');
            const scheduleText = document.getElementById('qsec-schedule-text');
            
            if (statusElement && statusIndicator) {
                statusElement.textContent = this.isOnline ? 'En línea' : 'Fuera de horario';
                
                if (this.isOnline) {
                    statusIndicator.classList.remove('offline');
                    chatHeader.classList.remove('offline');
                    whatsappButton.classList.remove('offline');
                } else {
                    statusIndicator.classList.add('offline');
                    chatHeader.classList.add('offline');
                    whatsappButton.classList.add('offline');
                }
            }
            
            if (welcomeMessage) {
                welcomeMessage.textContent = scheduleInfo.message;
            }
            
            if (buttonText) {
                buttonText.textContent = scheduleInfo.buttonText;
            }
            
            if (scheduleInfoElement && scheduleText) {
                scheduleText.textContent = scheduleInfo.scheduleInfo;
                scheduleInfoElement.style.display = 'block';
            }
        }
    };
    
    // Funciones de manejo de eventos
    function handleFabClick(e) {
        e.preventDefault();
        e.stopPropagation();
        
        state.hasInteracted = true;
        state.lastInteraction = new Date();
        
        if (state.isOpen) {
            hideChat();
        } else {
            showChat();
            hideNotification();
        }
    }
    
    function handleCloseChat(e) {
        e.preventDefault();
        e.stopPropagation();
        hideChat();
    }
    
    function handleOpenWhatsApp(e) {
        e.preventDefault();
        
        // Agregar vibración en dispositivos móviles
        if (navigator.vibrate) {
            navigator.vibrate([50, 30, 50]);
        }
        
        // Mensaje personalizado según el estado
        let message = config.defaultMessage;
        if (!state.isOnline) {
            message = "Hola, me comunico desde la web de Gestión QHSEC fuera del horario de atención. Por favor, contáctenme cuando estén disponibles.";
        }
        
        const encodedMessage = encodeURIComponent(message);
        const whatsappUrl = deviceDetector.isMobile() 
            ? `whatsapp://send?phone=${config.phoneNumber}&text=${encodedMessage}`
            : `https://web.whatsapp.com/send?phone=${config.phoneNumber}&text=${encodedMessage}`;
        
        // Intentar abrir la app nativa primero en móviles
        if (deviceDetector.isMobile()) {
            const startTime = Date.now();
            window.location.href = whatsappUrl;
            
            // Si no se abre la app en 2 segundos, abrir web
            setTimeout(() => {
                if (Date.now() - startTime < 2100) {
                    window.open(`https://api.whatsapp.com/send?phone=${config.phoneNumber}&text=${encodedMessage}`, '_blank');
                }
            }, 2000);
        } else {
            window.open(whatsappUrl, '_blank');
        }
        
        // Analytics tracking (opcional)
        if (typeof gtag !== 'undefined') {
            gtag('event', 'whatsapp_click', {
                'event_category': 'engagement',
                'event_label': 'whatsapp_widget'
            });
        }
        
        hideChat();
    }
    
    function handleOutsideClick(e) {
        if (state.isOpen) {
            const chatWidget = document.getElementById('qsec-chat-widget');
            const fab = document.querySelector('.qsec-fab');
            
            if (chatWidget && !chatWidget.contains(e.target) && !fab.contains(e.target)) {
                hideChat();
            }
        }
    }
    
    // Funciones de UI
    function showChat() {
        const chatWidget = document.getElementById('qsec-chat-widget');
        if (chatWidget) {
            chatWidget.style.display = 'flex';
            // Force reflow
            chatWidget.offsetHeight;
            chatWidget.classList.add('show');
            state.isOpen = true;
            
            // Enfocar para accesibilidad
            chatWidget.setAttribute('aria-hidden', 'false');
        }
    }
    
    function hideChat() {
        const chatWidget = document.getElementById('qsec-chat-widget');
        if (chatWidget) {
            chatWidget.classList.remove('show');
            setTimeout(() => {
                chatWidget.style.display = 'none';
                chatWidget.setAttribute('aria-hidden', 'true');
            }, 400);
            state.isOpen = false;
        }
    }
    
    function showNotification() {
        const badge = document.getElementById('qsec-notification-badge');
        if (badge && !state.hasInteracted) {
            badge.style.display = 'flex';
        }
    }
    
    function hideNotification() {
        const badge = document.getElementById('qsec-notification-badge');
        if (badge) {
            badge.style.display = 'none';
        }
    }
    
    function addMessage(text) {
        const messageList = document.getElementById('qsec-message-list');
        if (!messageList) return;
        
        const messageDiv = document.createElement('div');
        messageDiv.className = 'qsec-message qsec-assistant-message';
        messageDiv.innerHTML = `
            <div class="qsec-message-avatar">
                <img src="${config.profileImages.assistant}" alt="Asistente" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <svg style="display:none;" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12,19.2C9.5,19.2 7.29,17.92 6,16C6.03,14 10,12.9 12,12.9C14,12.9 17.97,14 18,16C16.71,17.92 14.5,19.2 12,19.2M12,5A3,3 0 0,1 15,8A3,3 0 0,1 12,11A3,3 0 0,1 9,8A3,3 0 0,1 12,5M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12C22,6.47 17.5,2 12,2Z"/>
                </svg>
            </div>
            <div class="qsec-message-content">
                <div class="qsec-message-text">${text}</div>
                <div class="qsec-message-time">${utils.formatTime()}</div>
            </div>
        `;
        
        messageList.appendChild(messageDiv);
        
        // Scroll suave al último mensaje
        messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        
        state.messageCount++;
    }
    
    // Inicializar funcionalidad mejorada
    function initChat() {
        const elements = {
            fab: document.querySelector('.qsec-fab'),
            chatWidget: document.getElementById('qsec-chat-widget'),
            closeButton: document.getElementById('qsec-close-chat'),
            openWhatsApp: document.getElementById('qsec-open-whatsapp'),
            notificationBadge: document.getElementById('qsec-notification-badge'),
            messageTime: document.getElementById('qsec-message-time'),
            typingIndicator: document.getElementById('qsec-typing-indicator')
        };
        
        // Verificar elementos críticos
        if (!elements.fab || !elements.chatWidget) {
            console.error('WhatsApp Widget: Elementos críticos no encontrados');
            return;
        }
        
        // Actualizar hora del mensaje
        if (elements.messageTime) {
            elements.messageTime.textContent = utils.formatTime();
        }
        
        // Actualizar estado de conexión
        state.updateStatus();
        setInterval(() => state.updateStatus(), 60000); // Actualizar cada minuto
        
        // Event listeners optimizados
        elements.fab.addEventListener('click', handleFabClick);
        elements.closeButton?.addEventListener('click', handleCloseChat);
        elements.openWhatsApp?.addEventListener('click', handleOpenWhatsApp);
        
        // Cerrar chat al hacer clic fuera
        document.addEventListener('click', utils.debounce(handleOutsideClick, 100));
        
        // Detectar scroll para ocultar/mostrar widget en móviles
        if (deviceDetector.isMobile()) {
            let lastScrollY = window.scrollY;
            window.addEventListener('scroll', utils.debounce(() => {
                const currentScrollY = window.scrollY;
                const fabContainer = document.querySelector('.qsec-fab-container');
                
                if (currentScrollY > lastScrollY && currentScrollY > 100) {
                    // Scrolling down
                    fabContainer.style.transform = 'translateY(100px)';
                } else {
                    // Scrolling up
                    fabContainer.style.transform = 'translateY(0)';
                }
                
                lastScrollY = currentScrollY;
            }, 100));
        }
        
        // Auto-mostrar notificación
        setTimeout(showNotification, config.notificationDelay);
        
        // Auto-mostrar chat (opcional)
        if (config.autoShowDelay) {
            setTimeout(() => {
                if (!state.hasInteracted) {
                    showChat();
                    setTimeout(() => {
                        if (elements.typingIndicator) {
                            elements.typingIndicator.style.display = 'flex';
                            setTimeout(() => {
                                elements.typingIndicator.style.display = 'none';
                                addMessage('¿Te gustaría conocer más sobre nuestros servicios?');
                            }, 2000);
                        }
                    }, 1000);
                }
            }, config.autoShowDelay);
        }
    }
    
    // Verificar dependencias externas
    function checkDependencies() {
        // No usar Font Awesome, usar SVG inline en su lugar
        return true;
    }
    
    // Performance optimizations
    function optimizePerformance() {
        // Lazy loading de imágenes si las hubiera
        // Preload de recursos críticos
        const criticalCSS = document.head.querySelector('style');
        if (criticalCSS) {
            criticalCSS.setAttribute('data-critical', 'true');
        }
    }
    
    // Inicialización con detección de estado del DOM
    function init() {
        try {
            if (!checkDependencies()) {
                console.warn('WhatsApp Widget: Algunas dependencias no están disponibles');
            }
            
            createChatElements();
            optimizePerformance();
            
            // Pequeño delay para asegurar que los estilos se apliquen
            setTimeout(() => {
                initChat();
            }, 100);
            
            console.log('✅ WhatsApp Widget Premium cargado correctamente');
            
        } catch (error) {
            console.error('❌ Error al cargar WhatsApp Widget:', error);
        }
    }
    
    // Inicialización inteligente
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else if (document.readyState === 'interactive') {
        // DOM está listo pero recursos pueden estar cargando
        setTimeout(init, 0);
    } else {
        // DOM y recursos completamente cargados
        init();
    }
    
    // Exponer API pública para control externo (opcional)
    window.QSECWhatsAppWidget = {
        show: showChat,
        hide: hideChat,
        toggle: () => state.isOpen ? hideChat() : showChat(),
        addMessage: addMessage,
        getState: () => ({ ...state }),
        updateConfig: (newConfig) => {
            Object.assign(config, newConfig);
            console.log('WhatsApp Widget: Configuración actualizada');
        }
    };
    
})();