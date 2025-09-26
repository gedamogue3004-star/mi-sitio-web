<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Gestión QHSEC, tu aliado en consultoría y capacitación en seguridad, salud ocupacional, calidad y medio ambiente en Lima, Perú.">
    <meta name="keywords" content="Gestión QHSEC, seguridad, salud ocupacional, calidad, consultoría, capacitación, medio ambiente, Lima, Perú">
    <meta name="author" content="Gestión QHSEC">
    <meta property="og:title" content="Gestión QHSEC - Seguridad y Salud Ocupacional">
    <meta property="og:description" content="Líderes en soluciones integrales para seguridad, salud ocupacional, calidad y medio ambiente en Perú.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.gestionqhsec.com">
    <meta property="og:image" content="assets/img/Logo-Gestion-Qhsec-1-1-300x139.png">
    <title>Gestión QHSEC - Seguridad y Salud Ocupacional</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet" integrity="sha512-TyY4q7Kz5u6Kq+0Wq1eK5XwXbFz2b4/2L4nU4N0Ikae2y0oD+5uNN8FQwTE3uQbU6lRjux0yXbo1iX0+5eZQ==" crossorigin="anonymous">

    <!-- Custom Styles -->
    <style>
        :root {
            --primary-color: #454394;
            --secondary-color: #8cc053;
            --secondary-dark: #6a9c3f;
            --text-dark: #1a1a1a;
            --text-muted: #6c757d;
            --bg-light: #f8f9fa;
            --bg-gradient: linear-gradient(135deg, #ffffff 0%, #f0f4f8 100%);
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s ease-in-out;
            --navbar-height: 80px;
            --white: #ffffff;
            --black: #000000;
        }

        p {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        /* Section Divider */
        .section-divider {
            width: 100px;
            height: 5px;
            background: linear-gradient(to right, var(--secondary-color), #a0d468);
            margin: 2rem auto;
            border-radius: 5px;
        }

        /* Icon Circle for Section Headers */
        .icon-circle {
            background: var(--secondary-color);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .icon-circle i {
            color: #fff;
            font-size: 2rem;
        }

        /* Hero Section */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero {
            background-size: cover;
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem 0;
            overflow: hidden;
            position: relative;
            background: url('assets/img/carousel/8-scaled.jpg') no-repeat center center;
            margin-top: var(--navbar-height);
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 50%, rgba(69, 67, 148, 0.4) 0%, rgba(52, 50, 118, 0.8) 100%);
            z-index: 1;
        }

        .hero .container {
            position: relative;
            z-index: 10;
            max-width: 1200px;
            padding: 0 1.5rem;
        }

        /* Título principal */
        .hero h1 {
            font-size: 4.5rem;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 1.5rem;
            line-height: 1.1;
            text-shadow: 0 2px 15px rgba(0, 0, 0, 0.3);
            letter-spacing: -0.5px;
            animation: fadeInUp 1.2s ease-out;
        }

        /* Subtítulo */
        .hero .lead {
            font-size: 1.8rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 3rem;
            font-weight: 400;
            line-height: 1.5;
            animation: fadeInUp 1.2s ease-out 0.3s both;
        }

        .highlight {
            color: var(--secondary-color);
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        .highlight::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            z-index: -1;
            transform: skewX(-15deg);
        }

        /* Botón CTA */
        .btn-primary {
            background-color: #454394;   /* morado corporativo */
            border-color: #454394;
            color: #ffffff;              /* texto blanco */
            font-weight: 600;
            padding: 1rem 2.5rem;
            font-size: 1.2rem;
            border-radius: 50px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
            box-shadow: 0 5px 20px rgba(69, 67, 148, 0.4); /* sombra morada */
            animation: fadeInUp 1.2s ease-out 0.6s both;
        }

        .btn-primary:hover {
            background-color: #8cc053;   /* verde corporativo */
            border-color: #8cc053;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(140, 192, 83, 0.5); /* sombra verde */
            color: #ffffff;
        }

        .btn-primary:active {
            transform: translateY(-2px);
        }

        /* Efecto de ripple al hacer clic */
        .btn-primary::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.3);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
            z-index: -1;
        }

        .btn-primary:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }

        /* Líneas decorativas */
        .line {
            position: absolute;
            background: linear-gradient(to right, transparent, rgba(140, 192, 83, 0.3), transparent);
            z-index: 2;
        }

        .line-1 {
            width: 100%;
            height: 1px;
            top: 30%;
            left: 0;
            animation: lineAnim 20s infinite linear;
        }

        .line-2 {
            width: 1px;
            height: 100%;
            top: 0;
            right: 30%;
            animation: lineAnim 15s infinite linear reverse;
        }

        @keyframes float {
            0%, 100% { 
                transform: translate(0, 0) rotate(0deg) scale(1); 
                opacity: 0.7;
            }
            25% { 
                transform: translate(20px, 15px) rotate(5deg) scale(1.05); 
                opacity: 0.9;
            }
            50% { 
                transform: translate(10px, 30px) rotate(0deg) scale(1.1); 
                opacity: 0.7;
            }
            75% { 
                transform: translate(30px, 20px) rotate(-5deg) scale(1.05); 
                opacity: 0.9;
            }
        }

        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(30, 30);
                opacity: 0;
            }
        }

        @keyframes lineAnim {
            0% {
                opacity: 0;
            }
            50% {
                opacity: 0.5;
            }
            100% {
                opacity: 0;
            }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }


        /* Efecto de recorte de texto para el título */
        .text-clip {
            background: linear-gradient(135deg, var(--white) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .hero h1 {
                font-size: 4rem;
            }
            
            .hero .lead {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 992px) {
            .hero {
                min-height: 90vh;
            }
            
            .hero h1 {
                font-size: 3.5rem;
            }
            
            .hero .lead {
                font-size: 1.4rem;
            }
            
            .btn-primary {
                padding: 0.875rem 2rem;
                font-size: 1.1rem;
            }
        }

        @media (max-width: 768px) {
            .hero {
                min-height: 85vh;
                background-attachment: scroll;
            }
            
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .hero .lead {
                font-size: 1.3rem;
            }
            
            .btn-primary {
                padding: 0.75rem 1.8rem;
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .hero {
                min-height: 80vh;
            }
            
            .hero h1 {
                font-size: 2.3rem;
            }
            
            .hero .lead {
                font-size: 1.1rem;
            }
            
            .btn-primary {
                padding: 0.65rem 1.5rem;
                font-size: 0.95rem;
            }
        }

        .scroll-down-link {
            color: white;
            font-size: 1.5rem;
            animation: bounce 2s infinite;
            display: block;
            width: 50px;
            height: 50px;
            line-height: 50px;
            text-align: center;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-20px); }
            60% { transform: translateY(-10px); }
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: #fff;
            font-weight: 600;
            padding: 0.75rem 2.5rem;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: var(--transition);
            display: inline-block;
        }

        .btn-primary:hover {
            background-color: var(--secondary-dark);
            border-color: var(--secondary-dark);
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(140, 192, 83, 0.3);
        }

        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-outline-light:hover {
            color: var(--primary-color);
        }

        /* Botón flotante para subir */
        .scroll-to-top {
            position: fixed;
            left: 20px;
            bottom: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #8cc053;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(140, 192, 83, 0.3);
            transition: var(--transition);
            opacity: 0;
            visibility: hidden;
        }

        .scroll-to-top.show {
            opacity: 1;
            visibility: visible;
        }

        .scroll-to-top:hover {
            background-color: var(--secondary-dark);
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(140, 192, 83, 0.4);
        }

        /* Modal */
        .modal-content {
            border-radius: 12px;
            border: none;
            background-color: #ffffff;
            box-shadow: var(--shadow-lg);
        }

        .modal-header {
            background: var(--primary-color);
            color: #ffffff;
            padding: 1.5rem;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            border-bottom: none;
        }

        .modal-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .modal-body {
            padding: 2rem;
            background-color: #ffffff;
        }

        .form-control {
            border: 1px solid var(--text-muted);
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            padding: 0.75rem;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(69, 67, 148, 0.25);
            outline: none;
        }

        .form-floating > label {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            font-size: 0.95rem;
            padding: 1rem 0.75rem;
        }

        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            color: var(--primary-color);
        }

        .invalid-feedback {
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            color: #dc3545;
        }

        .modal-footer .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: var(--transition);
        }

        .modal-footer .btn-primary:hover {
            background-color: #ffffff;
            border-color: var(--primary-color);
            color: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(69, 67, 148, 0.3);
        }

        .btn-close {
            filter: invert(1);
            opacity: 0.8;
            width: 1.5em;
            height: 1.5em;
            transition: var(--transition);
        }

        .btn-close:hover {
            opacity: 1;
            transform: scale(1.1);
        }

        #submitSuccessMessage, #submitErrorMessage {
            padding: 1rem;
            border-radius: 8px;
            background-color: #f8f9fa;
            border: 1px solid var(--text-muted);
            font-family: 'Inter', sans-serif;
        }

        #submitSuccessMessage .text-success {
            font-weight: 600;
            font-size: 1rem;
        }

        #submitErrorMessage .text-danger {
            font-weight: 600;
            font-size: 1rem;
        }

        /* Footer */
        .footer {
            font-family: 'Arial', sans-serif;
        }

        .footer h4 {
            margin-bottom: 0.5rem;
        }

        .footer ul {
            padding-left: 0;
        }

        .footer li {
            margin-bottom: 0.3rem;
        }

        .gq-navbar__collapse {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .gq-navbar__nav .nav-item {
            margin-right: 1.5rem;
        }
        
        .navbar.scrolled .nav-item {
            margin-right: 1rem;
        }
        
        @media (max-width: 991.98px) {
            .gq-navbar__collapse {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: var(--bg-light);
                padding: 1rem;
                border-radius: 0 0 10px 10px;
                box-shadow: var(--shadow-sm);
                flex-direction: column;
                gap: 0;
                display: none;
            }
            
            .gq-navbar__collapse.gq-show {
                display: flex;
            }
            
            .gq-navbar__nav {
                flex-direction: column;
                width: 100%;
                gap: 0;
            }
            
            .gq-navbar__nav-link {
                padding: 0.75rem 1rem;
                text-align: center;
                font-size: 0.95rem;
                width: 100%;
            }
            
            .gq-navbar__actions {
                flex-direction: column;
                align-items: center;
                gap: 1rem;
                margin-left: 0;
                padding-top: 1rem;
                width: 100%;
            }
            
            .gq-navbar__btn-contact {
                width: 100%;
                padding: 0.75rem 1.5rem;
                font-size: 0.9rem;
                justify-content: center;
            }
        }

        /* Responsive */
        @media (max-width: 991px) {
            .mission-vision, .image-carousel, .stats-testimonials, .cta, .services, .why-us {
                padding: 3rem 0;
            }

            .carousel-slide {
                height: 45vh;
                min-height: 300px;
            }

            .carousel-content h3 {
                font-size: 2rem;
            }

            .carousel-content .lead {
                font-size: 1.1rem;
            }

            h2 {
                font-size: 2.5rem;
            }

            .lead {
                font-size: 1.1rem;
            }

            .modal-body {
                padding: 1.5rem;
            }

            .modal-title {
                font-size: 1.25rem;
            }

            .form-control {
                font-size: 0.95rem;
                padding: 0.65rem;
            }

            .form-floating > label {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 767px) {
            .carousel-slide {
                height: 40vh;
                min-height: 250px;
            }

            .carousel-content h3 {
                font-size: 1.5rem;
            }

            .carousel-content .lead {
                font-size: 1rem;
            }

            .carousel-content {
                padding: 0.5rem;
            }

            .carousel-slide {
                align-items: center;
            }

            .carousel-content {
                justify-content: center;
                height: 100%;
            }

            .footer .grid {
                grid-template-columns: 1fr;
            }

            .footer .mt-6 .flex {
                flex-direction: column;
                align-items: center;
            }

            .footer .mt-6 .flex div {
                margin-top: 1rem;
            }
        }

        @media (max-width: 575px) {
            .carousel-slide {
                height: 35vh;
                min-height: 200px;
            }

            .carousel-content h3 {
                font-size: 1.2rem;
            }

            .carousel-content .lead {
                font-size: 0.9rem;
            }

            .mission-vision .card, .stats-testimonials .card {
                padding: 1rem;
            }

            h2 {
                font-size: 2rem;
            }

            .section-divider {
                width: 60px;
            }

            .icon-circle {
                width: 50px;
                height: 50px;
            }

            .icon-circle i {
                font-size: 1.5rem;
            }

            .stats-testimonials .counter-value {
                font-size: 2rem;
            }

            .modal-body {
                padding: 1rem;
            }

            .modal-title {
                font-size: 1.1rem;
            }

            .form-control {
                font-size: 0.9rem;
                padding: 0.5rem;
            }

            .form-floating > label {
                font-size: 0.85rem;
            }

            .modal-footer .btn-primary {
                padding: 0.6rem 1.5rem;
                font-size: 0.95rem;
            }
        }
        
        /* Contenedor CTA */
        .d-flex.flex-wrap.justify-content-center.gap-3 {
            margin-top: 2rem;
            gap: 1.5rem !important; /* Espaciado uniforme entre botones */
        }

        /* Botón CTA primario - Morado */
        .d-flex.flex-wrap.justify-content-center.gap-3 .btn-primary {
            background-color: #454394;   /* morado */
            border-color: #454394;
            color: #ffffff;              /* texto blanco */
            font-weight: 600;
            padding: 0.9rem 2.2rem;
            font-size: 1.1rem;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .d-flex.flex-wrap.justify-content-center.gap-3 .btn-primary:hover {
            background-color: #373580;   /* morado más oscuro */
            border-color: #373580;
            transform: translateY(-3px);
        }

        /* Botón CTA secundario - Verde */
        .d-flex.flex-wrap.justify-content-center.gap-3 .btn-secondary {
            background-color: #8cc053;   /* verde */
            border-color: #8cc053;
            color: #ffffff;              /* texto blanco */
            font-weight: 600;
            padding: 0.9rem 2.2rem;
            font-size: 1.1rem;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .d-flex.flex-wrap.justify-content-center.gap-3 .btn-secondary:hover {
            background-color: #75a842;   /* verde más oscuro */
            border-color: #75a842;
            transform: translateY(-3px);
        }

        /* Íconos dentro de los botones */
        .d-flex.flex-wrap.justify-content-center.gap-3 .btn i {
            font-size: 1.2rem;
            margin-right: 0.5rem;
        }

        /* Enhanced Services Section Styles */
        .enhanced-services {
            position: relative;
            padding: 5rem 0;
            background-color: var(--white);
            overflow: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            isolation: isolate;
        }

        .enhanced-services .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            position: relative;
            z-index: 10;
        }

        /* Section Header */
        .section-header {
            text-align: center;
            margin-bottom: 0rem;
            position: relative;
        }

        .header-badge {
            width: 90px;
            height: 90px;
            margin: 0 auto 2rem;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .badge-circle {
            position: absolute;
            width: 100%;
            height: 100%;
            border: 2px solid var(--secondary-color);
            border-radius: 50%;
            animation: rotate 15s linear infinite;
        }

        .header-badge i {
            font-size: 2.5rem;
            color: var(--secondary-color);
            z-index: 2;
        }

        .badge-pulse {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(140, 192, 83, 0.3) 0%, transparent 70%);
            animation: pulse 4s infinite alternate;
        }

        .section-header h2 {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .section-header span {
            color: var(--secondary-color);
            position: relative;
            display: inline-block;
        }

        .section-header span::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            z-index: -1;
            transform: skewX(-15deg);
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: var(--text-muted);
            max-width: 700px;
            margin: 0 auto 1.5rem;
            line-height: 1.6;
        }

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            position: relative;
            z-index: 5;
        }

        .service-card {
            position: relative;
            background: var(--white);
            border-radius: 12px;
            padding: 2.5rem 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(69, 67, 148, 0.1);
            transition: all 0.4s ease;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(69, 67, 148, 0.15);
        }

        .card-icon {
            width: 70px;
            height: 70px;
            background: rgba(140, 192, 83, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            color: var(--secondary-color);
            transition: all 0.3s ease;
        }

        .service-card:hover .card-icon {
            background: var(--secondary-color);
            color: var(--white);
            transform: scale(1.1);
        }

        .service-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .service-card p {
            color: var(--text-muted);
            margin-bottom: 1.5rem;
            line-height: 1.6;
            flex-grow: 1;
            text-align: left;
        }

        .card-footer {
            margin-top: auto;
        }

        .service-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--secondary-color);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .service-btn i {
            transition: transform 0.3s ease;
        }

        .service-card:hover .service-btn {
            color: var(--primary-color);
        }

        .service-card:hover .service-btn i {
            transform: translateX(5px);
        }

        .card-hover {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, rgba(140, 192, 83, 0.05) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
        }

        .service-card:hover .card-hover {
            opacity: 1;
        }

        /* Floating Background Elements */
        .bg-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            overflow: hidden;
        }

        .element {
            position: absolute;
            border-radius: 50%;
            background: rgba(69, 67, 148, 0.03);
            border: 1px solid rgba(69, 67, 148, 0.05);
            filter: blur(1px);
            animation: float 20s infinite ease-in-out;
        }

        .circle-1 {
            width: 300px;
            height: 300px;
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }

        .circle-2 {
            width: 200px;
            height: 200px;
            bottom: -50px;
            right: -50px;
            animation-delay: 5s;
            animation-direction: reverse;
        }

        .circle-3 {
            width: 150px;
            height: 150px;
            top: 30%;
            right: 10%;
            animation-delay: 2s;
        }

        /* Animations */
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0% { opacity: 0.3; }
            100% { opacity: 0.8; }
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(10px, 10px) rotate(5deg); }
            50% { transform: translate(20px, 5px) rotate(0deg); }
            75% { transform: translate(10px, 15px) rotate(-5deg); }
        }

        /* Responsive Design */
        @media (max-width: 1199px) {
            .services-grid {
                gap: 1.5rem;
            }
            
            .service-card {
                padding: 2rem 1.5rem;
                text-align: left;
            }
        }

        @media (max-width: 991px) {
            .section-header {
                margin-bottom: 3rem;
            }
            
            .header-badge {
                width: 80px;
                height: 80px;
                margin-bottom: 1.5rem;
            }
            
            .header-badge i {
                font-size: 2.2rem;
            }
            
            .section-header h2 {
                font-size: 2.4rem;
            }
            
            .section-subtitle {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 767px) {
            .enhanced-services {
                padding: 4rem 0;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
                max-width: 500px;
                margin: 0 auto;
            }
            
            .section-header h2 {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 575px) {
            .enhanced-services {
                padding: 3rem 0;
            }
            
            .container {
                padding: 0 1rem;
            }
            
            .header-badge {
                width: 70px;
                height: 70px;
            }
            
            .header-badge i {
                font-size: 2rem;
            }
            
            .section-header h2 {
                font-size: 1.8rem;
            }
            
            .section-subtitle {
                font-size: 1rem;
            }
            
            .service-card {
                padding: 1.8rem 1.5rem;
            }
            
            .card-icon {
                width: 60px;
                height: 60px;
                font-size: 1.6rem;
                margin-bottom: 1.2rem;
            }
            
            .service-card h3 {
                font-size: 1.3rem;
            }
        }

        /* Enhanced Carousel Styles */
        .enhanced-carousel-section {
            position: relative;
            padding: 0rem;
            background: var(--white);
            overflow: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            isolation: isolate;
        }

        .enhanced-carousel-container {
            position: relative;
            width: 100%;
            height: 70vh;
            min-height: 500px;
            margin: 0 auto;
            perspective: 1000px;
            overflow: hidden;
        }

        .carousel-track {
            position: absolute;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            transition: transform 1s cubic-bezier(0.25, 1, 0.5, 1);
        }

        /* Slides */
        .carousel-slide {
            position: absolute;
            width: 70%;
            height: 80%;
            left: 15%;
            top: 10%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            transition: all 0.8s ease;
            transform-style: preserve-3d;
            overflow: hidden;
            opacity: 0;
            z-index: 1;
            transform: translateX(120%) scale(0.85);
        }

        .carousel-slide.active {
            opacity: 1;
            transform: translateX(0) scale(1);
            z-index: 10;
        }

        .carousel-slide.prev {
            opacity: 0.8;
            transform: translateX(-80%) scale(0.9);
            z-index: 5;
            filter: brightness(0.8);
        }

        .carousel-slide.next {
            opacity: 0.8;
            transform: translateX(80%) scale(0.9);
            z-index: 5;
            filter: brightness(0.8);
        }

        .carousel-slide.far-prev {
            opacity: 0;
            transform: translateX(-120%) scale(0.85);
            z-index: 1;
        }

        .carousel-slide.far-next {
            opacity: 0;
            transform: translateX(120%) scale(0.85);
            z-index: 1;
        }

        .slide-overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent 40%, rgba(0, 0, 0, 0.7) 100%);
        }

        .slide-content {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 2rem;
            z-index: 3;
        }

        .content-wrapper {
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.5s ease 0.3s;
        }

        .carousel-slide.active .content-wrapper {
            transform: translateY(0);
            opacity: 1;
        }

        .slide-number {
            position: absolute;
            top: -50px;
            right: 0;
            font-size: 5rem;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.1);
            line-height: 1;
            z-index: -1;
        }

        .slide-content h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .slide-content p {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 1.5rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
            text-align: left;
        }

        .slide-btn {
            display: inline-block;
            padding: 0.6rem 1.5rem;
            background: var(--white);
            color: var(--primary-color);
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .slide-btn:hover {
            background: var(--secondary-color);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(140, 192, 83, 0.4);
        }

        .slide-glow {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background: radial-gradient(circle at center, rgba(140, 192, 83, 0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .carousel-slide.active .slide-glow {
            opacity: 1;
        }

        /* Controls */
        .carousel-controls {
            position: absolute;
            bottom: 30px;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2rem;
            z-index: 20;
        }

        .control-btn {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            color: var(--primary-color);
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .control-btn:hover {
            background: var(--secondary-color);
            color: var(--white);
            transform: scale(1.1);
        }

        .pagination-dots {
            display: flex;
            gap: 12px;
        }

        .pagination-dots .dot {
            width: 12px;
            height: 12px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .pagination-dots .dot.active {
            background: var(--white);
            transform: scale(1.3);
        }

        /* Mejoras para la sección de estadísticas en móviles */
@media (max-width: 768px) {
    .enhanced-stats {
        padding: 3rem 0 !important;
        scroll-margin-top: 100px; /* Para asegurar visibilidad */
    }
    
    .stats-grid {
        grid-template-columns: 1fr !important;
        gap: 2rem !important;
    }
    
    .stat-item {
        padding: 2rem 1.5rem !important;
        min-height: 200px;
        display: flex !important;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    
    .stat-number {
        font-size: 2.5rem !important;
        margin-bottom: 0.5rem !important;
    }
    
    .stat-plus {
        font-size: 1.5rem !important;
    }
    
    .stat-label {
        font-size: 1rem !important;
        text-align: center !important;
        margin-top: 0.5rem !important;
    }
    
    .stat-icon {
        width: 60px !important;
        height: 60px !important;
        margin-bottom: 1rem !important;
    }
    
    .stat-icon i {
        font-size: 1.5rem !important;
    }
}

        /* Enhanced Stats Section */
        .enhanced-stats {
            position: relative;
            padding: 5rem 0;
            background-color: var(--white);
            overflow: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            isolation: isolate;
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            position: relative;
            z-index: 10;
        }

        .stats-header {
            text-align: center;
            margin-bottom: 4rem;
            position: relative;
        }

        .stats-title {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .stats-subtitle {
            font-size: 1.2rem;
            color: var(--text-muted);
            max-width: 700px;
            margin: 0 auto 1.5rem;
            line-height: 1.6;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            position: relative;
            z-index: 5;
        }

        .stat-item {
            position: relative;
            background: var(--white);
            border-radius: 12px;
            padding: 2.5rem 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(69, 67, 148, 0.1);
            transition: all 0.4s ease;
            overflow: hidden;
        }

        .stat-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(69, 67, 148, 0.15);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            background: rgba(140, 192, 83, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.8rem;
            color: var(--secondary-color);
            transition: all 0.3s ease;
        }

        .stat-item:hover .stat-icon {
            background: var(--secondary-color);
            color: var(--white);
            transform: scale(1.1);
        }

        .stat-number-wrapper {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary-color);
            line-height: 1;
            transition: all 0.3s ease;
        }

        .stat-plus {
            font-size: 2rem;
            font-weight: 700;
            color: var(--secondary-color);
            margin-left: 5px;
            line-height: 1;
            opacity: 0.8;
        }

        .stat-line {
            height: 4px;
            width: 60px;
            margin: 0 auto 1.5rem;
            background: var(--secondary-color);
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .stat-item:hover .stat-line {
            width: 80px;
            height: 5px;
        }

        .stat-label {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 1rem;
            transition: all 0.3s ease;
        }

        .stat-item:hover .stat-label {
            color: var(--primary-color);
        }

        .stat-hover {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, rgba(140, 192, 83, 0.05) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
        }

        .stat-item:hover .stat-hover {
            opacity: 1;
        }

        /* Team Section */
        .team-section-enhanced {
            position: relative;
            padding: 5rem 0;
            background-color: var(--white);
            overflow: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        .team-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center; /* Este centra los elementos cuando hay menos en la fila */
            gap: 2rem;
        }

        /* Tarjeta del miembro del equipo */
.team-member {
    background: var(--white);
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* Efecto hover */
.team-member:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
}

/* Contenedor de la imagen */
.member-image-container {
    width: 100%;
    margin-bottom: 1.5rem;

    display: flex;
    justify-content: center;
}

/* Imagen circular */
.circular-image-wrapper {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    overflow: hidden;

    border: 4px solid var(--white);
    outline: 2px solid var(--secondary-color);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

/* Imagen del miembro */
.member-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.team-member:hover .member-image {
    transform: scale(1.05);
}

/* Info textual del miembro */
.member-info {
    text-align: center;
}

.member-info h3 {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.position {
    font-size: 0.95rem;
    color: var(--text-muted);
    margin-bottom: 0;
}


        /* Why Us Section */
        .holo-why-us {
            position: relative;
            padding: 6rem 0;
            background: #ffffff;
            color: var(--text-dark);
            overflow: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        .holo-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 2;
        }

        .holo-header {
            text-align: center;
            margin-bottom: 4rem;
            position: relative;
        }

        .holo-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
            color: var(--primary-color);
        }

        .text-gradient {
            background: #8cc053;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            position: relative;
            display: inline-block;
        }

        .holo-subtitle {
            font-size: 1.2rem;
            color: var(--text-muted);
            max-width: 700px;
            margin: 0 auto 1.5rem;
            line-height: 1.6;
            font-weight: 400;
        }

        .holo-divider {
            width: 80px;
            height: 4px;
            background: var(--secondary-color);
            margin: 2rem auto 0;
            border-radius: 2px;
        }

        /* Zigzag Features */
        .zigzag-features {
            position: relative;
            margin: 4rem 0;
        }

        .zigzag-item {
            display: flex;
            align-items: center;
            margin-bottom: 6rem;
            position: relative;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .zigzag-item:last-child {
            margin-bottom: 0;
        }

        .zigzag-circle {
            min-width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            box-shadow: 0 10px 30px rgba(140, 192, 83, 0.3);
            transition: var(--transition);
            flex-shrink: 0;
        }

        .zigzag-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--white);
        }

        .zigzag-content {
            background: var(--white);
            border-radius: 12px;
            padding: 2.5rem;
            border: 1px solid rgba(69, 67, 148, 0.1);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 1;
            transition: var(--transition);
            flex: 1;
            min-height: 220px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .zigzag-right {
            flex-direction: row;
        }

        .zigzag-left {
            flex-direction: row-reverse;
        }

        .zigzag-right .zigzag-circle {
            margin-right: -30px;
        }

        .zigzag-left .zigzag-circle {
            margin-left: -30px;
        }

        .zigzag-content h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
            position: relative;
            line-height: 1.3;
        }

        .zigzag-right .zigzag-content h3::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--secondary-color);
            transition: width 0.3s ease;
        }

        .zigzag-left .zigzag-content h3::after {
            content: '';
            position: absolute;
            bottom: -5px;
            right: 0;
            width: 50px;
            height: 2px;
            background: var(--secondary-color);
            transition: width 0.3s ease;
        }

        .zigzag-content p {
            font-size: 1.1rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-top: 1rem;
            margin-bottom: 0;
            text-align: justify;
        }

        .zigzag-content strong {
            color: var(--primary-color);
            font-weight: 600;
        }

        .zigzag-glow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 100%;
            height: 80%;
            background: radial-gradient(ellipse at center, rgba(140, 192, 83, 0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.5s ease;
            pointer-events: none;
            z-index: 0;
        }

        .zigzag-right .zigzag-glow {
            left: 60px;
        }

        .zigzag-left .zigzag-glow {
            right: 60px;
        }

        /* Consultancy Section */
        .consultancy-section {
            background-image: url('assets/img/cta/cta.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: var(--white);
            padding: 6rem 2rem;
            font-family: 'Inter', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .consultancy-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(69, 67, 148, 0.85);
            z-index: 1;
        }

        .consultancy-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 2rem;
        }

        .consultancy-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .consultancy-title {
            font-size: clamp(2.2rem, 5vw, 3.2rem);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .title-highlight {
            color: var(--secondary-color);
            position: relative;
        }

        .title-highlight::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--secondary-color);
            z-index: -1;
            transform: skewX(-15deg);
        }

        .consultancy-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 700px;
            margin: 0 auto;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .navbar-actions {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .btn-contact {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-dark) 100%);
            color: var(--white);
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(140, 192, 83, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-contact:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(140, 192, 83, 0.4);
            color: var(--white);
        }

        .btn-contact:active {
            transform: translateY(-1px);
        }

        .btn-pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(140, 192, 83, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(140, 192, 83, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(140, 192, 83, 0);
            }
        }

        /* Responsive adjustments for all sections */
        @media (max-width: 1199px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
        }

        @media (max-width: 992px) {
            .team-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
            
            .circular-image-wrapper {
                width: 180px;
                height: 180px;
            }
        }

        @media (max-width: 768px) {
            .enhanced-carousel-container {
                height: 60vh;
            }
            
            .carousel-slide {
                width: 80%;
                left: 10%;
            }
            
            .team-section-enhanced {
                padding: 4rem 0;
            }
            
            .holo-why-us {
                padding: 4rem 0;
            }

            .holo-title {
                font-size: 2.2rem;
            }

            .holo-subtitle {
                font-size: 1rem;
            }

            .zigzag-circle {
                width: 100px;
                height: 100px;
                min-width: 100px;
            }

            .zigzag-number {
                font-size: 2rem;
            }

            .zigzag-content {
                padding: 1.8rem;
            }

            .zigzag-content h3 {
                font-size: 1.3rem;
            }
            
            .zigzag-content p {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .team-grid {
                grid-template-columns: 1fr;
                max-width: 350px;
                margin: 0 auto;
            }
            
            .circular-image-wrapper {
                width: 160px;
                height: 160px;
            }
            
            .holo-container {
                padding: 0 1.5rem;
            }

            .holo-title {
                font-size: 1.8rem;
            }

            .holo-subtitle {
                font-size: 0.95rem;
            }

            .zigzag-circle {
                width: 80px;
                height: 80px;
                min-width: 80px;
            }

            .zigzag-number {
                font-size: 1.8rem;
            }

            .zigzag-content {
                padding: 1.5rem;
            }

            .zigzag-content h3 {
                font-size: 1.2rem;
            }

            .zigzag-content p {
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body id="page-top">

<!-- Botón flotante para subir -->
    <div class="scroll-to-top" id="scrollToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- Navbar Placeholder -->
    <div id="navbar-placeholder"></div>

    <!-- Hero Section -->
    <header class="hero">
        <div class="overlay"></div>
        <div class="container px-4 px-lg-5 text-center">
            
            <!-- Título principal -->
            <h1 class="mb-4 animate-hero-title">Gestión QHSEC</h1>
            
            <!-- Subtítulo breve -->
            <p class="lead mb-5 animate-hero-title" style="text-align: center;">
                Cuidamos a tu <span class="highlight">equipo</span>,<br>
                fortalecemos tu <span class="highlight">empresa</span>
            </p>
            
            <!-- CTA -->
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="#contactModal" class="btn btn-primary btn-lg animate-hero-title" 
                data-bs-toggle="modal" data-bs-target="#contactModal">
                    <i class="fas fa-envelope me-2"></i> Contáctanos
                </a>
            </div>
        </div>
    </header>

    <!-- Enhanced Services Section -->
    <section class="enhanced-services" id="servicios">
        <div class="container"> 
            <!-- Section Header -->
            <div class="section-header">
                <div class="header-badge">
                    <div class="badge-circle"></div>
                    <i class="fas fa-handshake"></i>
                </div>
                <h2>Nuestros <span>Servicios</span></h2>
                <p class="section-subtitle text-center">Soluciones integrales para garantizar la seguridad, salud, sostenibilidad y cumplimiento normativo en tu organización</p>
                <div class="section-divider"></div>
            </div>

            <!-- Services Grid -->
            <div class="services-grid">
                <!-- Seguridad en el trabajo -->
                <div class="service-card">
                    <div class="card-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Seguridad en el Trabajo</h3>
                    <p>Diseñamos e implementamos estrategias y medidas para prevenir accidentes laborales y proteger a tu equipo.</p>
                    <div class="card-footer">
                        <a href="servicios.html#services-section" class="service-btn">
                            Explorar <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="card-hover"></div>
                </div>

                <!-- Salud y Vigilancia Ocupacional -->
                <div class="service-card">
                    <div class="card-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3>Salud y Vigilancia Ocupacional</h3>
                    <p>Monitoreamos y controlamos la salud de tus trabajadores para prevenir enfermedades ocupacionales.</p>
                    <div class="card-footer">
                        <a href="servicios.html#services-section" class="service-btn">Explorar <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-hover"></div>
                </div>

                <!-- Medio Ambiente -->
                <div class="service-card">
                    <div class="card-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Medio Ambiente</h3>
                    <p>Implementamos planes y medidas para el cuidado ambiental y el cumplimiento de normativas vigentes.</p>
                    <div class="card-footer">
                        <a href="servicios.html#services-section" class="service-btn">Explorar <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-hover"></div>
                </div>

                <!-- Asesoría y Gestión Integral ITSE -->
                <div class="service-card">
                    <div class="card-icon">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <h3>Asesoría y Gestión ITSE</h3>
                    <p>Brindamos acompañamiento y gestión integral para el trámite del Certificado de Inspección Técnica de Seguridad en Edificaciones (ITSE).</p>
                    <div class="card-footer">
                        <a href="servicios.html#services-section" class="service-btn">Explorar <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-hover"></div>
                </div>

                <!-- Implementación de Medidas de Seguridad -->
                <div class="service-card">
                    <div class="card-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Implementación de Medidas de Seguridad</h3>
                    <p class="text-left">Instalamos y optimizamos sistemas, equipos y protocolos para cumplir las normas de seguridad.</p>
                    <div class="card-footer">
                        <a href="servicios.html#services-section" class="service-btn">Explorar <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-hover"></div>
                </div>

                <!-- Capacitación al Personal -->
                <div class="service-card">
                    <div class="card-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3>Capacitación al Personal</h3>
                    <p>Formamos a tus colaboradores en seguridad, salud, medio ambiente y normativas vigentes.</p>
                    <div class="card-footer">
                        <a href="servicios.html#services-section" class="service-btn">Explorar <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-hover"></div>
                </div>

                <!-- Monitoreos Ocupacionales -->
                <div class="service-card">
                    <div class="card-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Monitoreos Ocupacionales</h3>
                    <p>Realizamos mediciones y evaluaciones periódicas para garantizar condiciones laborales seguras.</p>
                    <div class="card-footer">
                        <a href="servicios.html#services-section" class="service-btn">Explorar <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-hover"></div>
                </div>

                <!-- Certificación y Acreditación Corporativa (Nuevo Servicio) -->
                <div class="service-card">
                    <div class="card-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>Certificación</h3>
                    <p>Ofrecemos evaluaciones especializadas que destacan tu excelencia en la gestión de la seguridad y salud en el trabajo, fortaleciendo la competitividad de tu empresa y el bienestar de tus trabajadores.</p>
                    <div class="card-footer">
                        <a href="servicios.html#services-section" class="service-btn">Explorar <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-hover"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced 3D Carousel with Visual Impact -->
    <section class="enhanced-carousel-section">
        <div class="container-fluid px-0">
            <div class="section-header text-center py-5">
                <h2>Nuestras <span>Soluciones Estratégicas</span></h2>
                <p class="section-subtitle text-center">Innovación en gestión de calidad, seguridad y sostenibilidad</p>
                <div class="section-divider"></div>
            </div>


            <div class="enhanced-carousel-container">
                <div class="carousel-track">
                    <!-- Slide 1 -->
                    <div class="carousel-slide active" style="background-image: url('assets/img/carousel/8-scaled.jpg');">
                        <div class="slide-content">
                            <div class="content-wrapper">
                                <div class="slide-number">01</div>
                                <h3>Consultoría en Sistemas de Gestión</h3>
                                <p>Implementación y auditorías en sistemas de gestión como salud ocupacional, calidad y medio ambiente.</p>
                            </div>
                        </div>
                        <div class="slide-overlay"></div>
                        <div class="slide-glow"></div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="carousel-slide" style="background-image: url('assets/img/carousel/4-scaled.jpg');">
                        <div class="slide-content">
                            <div class="content-wrapper">
                                <div class="slide-number">02</div>
                                <h3>Capacitación Técnica</h3>
                                <p>Capacitaciones en sistemas de gestión y cumplimiento normativo en salud ocupacional.</p>
                            </div>
                        </div>
                        <div class="slide-overlay"></div>
                        <div class="slide-glow"></div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="carousel-slide" style="background-image: url('assets/img/carousel/6-scaled.jpg');">
                        <div class="slide-content">
                            <div class="content-wrapper">
                                <div class="slide-number">03</div>
                                <h3>Auditorías y Monitoreos</h3>
                                <p>Auditorías técnicas especializadas y monitoreos en salud ocupacional y calidad.</p>
                            </div>
                        </div>
                        <div class="slide-overlay"></div>
                        <div class="slide-glow"></div>
                    </div>

                    <!-- Slide 4 -->
                    <div class="carousel-slide" style="background-image: url('assets/img/carousel/1-1-scaled.jpg');">
                        <div class="slide-content">
                            <div class="content-wrapper">
                                <div class="slide-number">04</div>
                                <h3>Bienestar Laboral</h3>
                                <p>Programas integrales de bienestar, inducciones y charlas de seguridad.</p>
                            </div>
                        </div>
                        <div class="slide-overlay"></div>
                        <div class="slide-glow"></div>
                    </div>

                    <!-- Slide 5 -->
                    <div class="carousel-slide" style="background-image: url('assets/img/carousel/7-scaled.jpg');">
                        <div class="slide-content">
                            <div class="content-wrapper">
                                <div class="slide-number">05</div>
                                <h3>Protección Organizacional</h3>
                                <p>Soluciones prácticas en conflictos laborales, prevención y protección del recurso humano.</p>
                            </div>
                        </div>
                        <div class="slide-overlay"></div>
                        <div class="slide-glow"></div>
                    </div>
                </div>

                <div class="carousel-controls">
                    <button class="control-btn prev-btn" aria-label="Anterior">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div class="pagination-dots"></div>
                    <button class="control-btn next-btn" aria-label="Siguiente">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section - Enhanced Design -->
    <section class="enhanced-stats">
        <div class="stats-container">
            <!-- Header Section -->
            <div class="stats-header">
                <div class="header-badge">
                    <div class="badge-circle"></div>
                    <i class="fas fa-chart-line"></i>
                </div>
                <h2 class="stats-title">Nuestro <span class="highlight">Impacto</span></h2>
                <p class="stats-subtitle">Más de una década de excelencia en consultoría y servicios especializados</p>
                <div class="section-divider"></div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <!-- Años de Experiencia -->
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i> <!-- Icono más profesional -->
                    </div>
                    <div class="stat-number-wrapper">
                        <span class="stat-number" data-count="13">0</span>
                    </div>
                    <div class="stat-line"></div>
                    <h3 class="stat-label">Años de Experiencia</h3>
                    <div class="stat-hover"></div>
                </div>

                <!-- Clientes Satisfechos -->
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-handshake"></i> <!-- Icono de confianza/clientes -->
                    </div>
                    <div class="stat-number-wrapper">
                        <span class="stat-number" data-count="800">0</span>
                    </div>
                    <div class="stat-line"></div>
                    <h3 class="stat-label">Clientes Satisfechos</h3>
                    <div class="stat-hover"></div>
                </div>

                <!-- Capacitaciones Completadas -->
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-chalkboard-teacher"></i> <!-- Icono de capacitación -->
                    </div>
                    <div class="stat-number-wrapper">
                        <span class="stat-number" data-count="6000">0</span>
                    </div>
                    <div class="stat-line"></div>
                    <h3 class="stat-label">Capacitaciones Completadas</h3>
                    <div class="stat-hover"></div>
                </div>

                <!-- Tasa de Satisfacción -->
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-smile-beam"></i> <!-- Icono de satisfacción -->
                    </div>
                    <div class="stat-number-wrapper">
                        <span class="stat-number" data-count="98">0</span>
                    </div>
                    <div class="stat-line"></div>
                    <h3 class="stat-label">Tasa de Satisfacción</h3>
                    <div class="stat-hover"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Holographic Team Section -->
    <section class="team-section-enhanced" id="equipo">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header text-center">
                <div class="header-badge">
                    <div class="badge-circle"></div>
                    <i class="fas fa-users"></i>
                </div>
                <h2>Nuestro <span>Equipo</span></h2>
                <p class="section-subtitle text-center">Expertos comprometidos con tu seguridad integral</p>
                <div class="section-divider"></div>
            </div>

            <!-- Team Grid -->
            <div class="team-grid">
                <!-- Member 1 -->
                <div class="team-member">
                    <div class="member-image-container">
                        <div class="circular-image-wrapper">
                            <img src="assets/img/mauricio-velazquez.jpg" alt="Mauricio Velázquez" class="member-image">
                        </div>
                    </div>
                    <div class="member-info">
                        <h3>Ing. Mauricio Velázquez</h3>
                        <p class="position">Gerente General</p>
                    </div>
                </div>

                <!-- Member 2 -->
                <div class="team-member">
                    <div class="member-image-container">
                        <div class="circular-image-wrapper">
                            <img src="assets/img/leyla-apaza.jpg" alt="Leyla Apaza" class="member-image">
                        </div>
                    </div>
                    <div class="member-info">
                        <h3>Ing. Leyla Apaza</h3>
                        <p class="position">Jefa de Operaciones</p>
                    </div>
                </div>

                <!-- Member 3 -->
                <div class="team-member">
                    <div class="member-image-container">
                        <div class="circular-image-wrapper">
                            <img src="assets/img/tatiana-lloclla.jpg" alt="Tatiana Lloclla" class="member-image">
                        </div>
                    </div>
                    <div class="member-info">
                        <h3>Ing. Tatiana Lloclla</h3>
                        <p class="position">Jefa de Administración</p>
                    </div>
                </div>

                <!-- Member 4 -->
                <div class="team-member">
                    <div class="member-image-container">
                        <div class="circular-image-wrapper">
                            <img src="assets/img/jose-meneses.jpg" alt="José Meneses" class="member-image">
                        </div>
                    </div>
                    <div class="member-info">
                        <h3>Ing. José Meneses</h3>
                        <p class="position">Asesor en ISOS</p>
                    </div>
                </div>

                <!-- Member 5 -->
                <div class="team-member">
                    <div class="member-image-container">
                        <div class="circular-image-wrapper">
                            <img src="assets/img/luzmireya-santana.jpg" alt="Luzmireya Santana" class="member-image">
                        </div>
                    </div>
                    <div class="member-info">
                        <h3>Ing. Luzmireya Santana</h3>
                        <p class="position">Especialista en Gestión</p>
                    </div>
                </div>

                <!-- Member 6 -->
                <div class="team-member">
                    <div class="member-image-container">
                        <div class="circular-image-wrapper">
                            <img src="assets/img/miguel-atuncar.jpg" alt="Miguel Atuncar" class="member-image">
                        </div>
                    </div>
                    <div class="member-info">
                        <h3>Miguel Atuncar</h3>
                        <p class="position">Especialista en Ventas</p>
                    </div>
                </div>
                <!-- Member 7 -->
                <div class="team-member team-last-row">
                    <div class="member-image-container">
                        <div class="circular-image-wrapper">
                            <img src="assets/img/diego-cornejo.jpg" alt="Miguel Atuncar" class="member-image">
                        </div>
                    </div>
                    <div class="member-info">
                        <h3>Ing. Diego Cornejo</h3>
                        <p class="position">Área de Operaciones</p>
                    </div>
                </div>
                <!-- Member 8 -->
                <div class="team-member team-last-row">
                    <div class="member-image-container">
                        <div class="circular-image-wrapper">
                            <img src="assets/img/diane-mena.jpg" alt="Miguel Atuncar" class="member-image">
                        </div>
                    </div>
                    <div class="member-info">
                        <h3>Lic. Diane Mena</h3>
                        <p class="position">Enfermera Ocupacional</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section class="holo-why-us">
        <div class="holo-container">
            <!-- Encabezado holográfico -->
            <div class="holo-header">
                <h2 class="holo-title">¿POR QUÉ ELEGIR <span class="text-gradient">GESTIÓN QHSEC</span>?</h2>
                <p class="holo-subtitle text-center">Nuestro diferencial que nos convierte en tu mejor aliado estratégico</p>
                <div class="holo-divider"></div>
            </div>

            <!-- Sistema de tarjetas en zigzag -->
            <div class="zigzag-features">
                <!-- Tarjeta 1 -->
                <div class="zigzag-item zigzag-right">
                    <div class="zigzag-circle">
                        <span class="zigzag-number">01</span>
                    </div>
                    <div class="zigzag-content">
                        <h3>EXPERIENCIA COMPROBADA</h3>
                        <p>Más de <strong>13 años</strong> brindando soluciones integrales en seguridad, salud ocupacional, medio ambiente y calidad, respaldados por un equipo de profesionales altamente calificados.</p>
                    </div>
                    <div class="zigzag-glow"></div>
                </div>

                <!-- Tarjeta 2 -->
                <div class="zigzag-item zigzag-left">
                    <div class="zigzag-circle">
                        <span class="zigzag-number">02</span>
                    </div>
                    <div class="zigzag-content">
                        <h3>CUMPLIMIENTO NORMATIVO GARANTIZADO</h3>
                        <p>Te aseguramos la correcta aplicación de la <strong>Ley N.° 29783 de Seguridad y Salud en el Trabajo</strong>, SUNAFIL y demás normas vigentes, reduciendo riesgos legales y sanciones.</p>
                    </div>
                    <div class="zigzag-glow"></div>
                </div>

                <!-- Tarjeta 3 -->
                <div class="zigzag-item zigzag-right">
                    <div class="zigzag-circle">
                        <span class="zigzag-number">03</span>
                    </div>
                    <div class="zigzag-content">
                        <h3>SOLUCIONES A LA MEDIDA</h3>
                        <p>Cada empresa es única. Adaptamos nuestros servicios a las necesidades específicas de tu organización, sin enfoques genéricos.</p>
                    </div>
                    <div class="zigzag-glow"></div>
                </div>

                <!-- Tarjeta 4 -->
                <div class="zigzag-item zigzag-left">
                    <div class="zigzag-circle">
                        <span class="zigzag-number">04</span>
                    </div>
                    <div class="zigzag-content">
                        <h3>REDUCCIÓN DE RIESGOS</h3>
                        <p>Implementamos estrategias preventivas y correctivas que disminuyen accidentes laborales, enfermedades ocupacionales y daños ambientales.</p>
                    </div>
                    <div class="zigzag-glow"></div>
                </div>

                <!-- Tarjeta 5 -->
                <div class="zigzag-item zigzag-right">
                    <div class="zigzag-circle">
                        <span class="zigzag-number">05</span>
                    </div>
                    <div class="zigzag-content">
                        <h3>INNOVACIÓN Y TECNOLOGÍA</h3>
                        <p>Usamos herramientas digitales y metodologías modernas para auditorías, capacitaciones virtuales e informes en tiempo real.</p>
                    </div>
                    <div class="zigzag-glow"></div>
                </div>

                <!-- Tarjeta 6 -->
                <div class="zigzag-item zigzag-left">
                    <div class="zigzag-circle">
                        <span class="zigzag-number">06</span>
                    </div>
                    <div class="zigzag-content">
                        <h3>CAPACITACIÓN ESPECIALIZADA</h3>
                        <p>Programas de formación prácticos, dinámicos y con enfoque en el cumplimiento, para que tus colaboradores trabajen de forma segura y eficiente.</p>
                    </div>
                    <div class="zigzag-glow"></div>
                </div>

                <!-- Tarjeta 7 -->
                <div class="zigzag-item zigzag-right">
                    <div class="zigzag-circle">
                        <span class="zigzag-number">07</span>
                    </div>
                    <div class="zigzag-content">
                        <h3>ENFOQUE INTEGRAL QHSEC</h3>
                        <p>Integramos <strong>Calidad, Salud, Seguridad, Medio Ambiente y Cumplimiento</strong> en un solo sistema de gestión, asegurando coherencia y eficacia.</p>
                    </div>
                    <div class="zigzag-glow"></div>
                </div>

                <!-- Tarjeta 8 -->
                <div class="zigzag-item zigzag-left">
                    <div class="zigzag-circle">
                        <span class="zigzag-number">08</span>
                    </div>
                    <div class="zigzag-content">
                        <h3>ACOMPAÑAMIENTO PERMANENTE</h3>
                        <p>No solo damos un servicio, nos convertimos en aliados estratégicos, acompañándote en todo el proceso de mejora continua.</p>
                    </div>
                    <div class="zigzag-glow"></div>
                </div>

                <!-- Tarjeta 9 -->
                <div class="zigzag-item zigzag-right">
                    <div class="zigzag-circle">
                        <span class="zigzag-number">09</span>
                    </div>
                    <div class="zigzag-content">
                        <h3>COMPROMISO CON LA SOSTENIBILIDAD</h3>
                        <p>Promovemos prácticas responsables que protegen el medio ambiente y fortalecen la reputación corporativa de tu empresa.</p>
                    </div>
                    <div class="zigzag-glow"></div>
                </div>

                <!-- Tarjeta 10 -->
                <div class="zigzag-item zigzag-left">
                    <div class="zigzag-circle">
                        <span class="zigzag-number">10</span>
                    </div>
                    <div class="zigzag-content">
                        <h3>RESULTADOS MEDIBLES</h3>
                        <p>Garantizamos indicadores claros de mejora en productividad, reducción de accidentes, optimización de procesos y ahorros significativos.</p>
                    </div>
                    <div class="zigzag-glow"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Consultancy Section - Premium Design with Animated Icons -->
    <section class="consultancy-section" id="consultoria-qhsec">
        <div class="consultancy-container">
            <!-- Header Section -->
            <div class="consultancy-header">
                <h2 class="consultancy-title">
                    <span style="color:#fff;">¿Listo para</span> 
                    <span class="title-highlight">Transformar</span> 
                    <span style="color:#fff;">tu Empresa?</span>
                </h2>
                <p class="consultancy-subtitle">
                    Déjanos ser tu aliado estratégico en consultoría QHSEC
                </p>
                <div class="header-divider"></div>
                
                <!-- Botón Escríbenos añadido aquí -->
                <div class="navbar-actions mt-4">
                    <button class="btn-contact btn-pulse d-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#contactModal" aria-label="Abrir formulario de contacto">
                        <i class="fas fa-comment-alt"></i>
                        <span>Escríbenos</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Modal -->
    <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" id="contactModalContent">
                <!-- Content will be loaded dynamically via AJAX -->
            </div>
        </div>
    </div>

    <!-- Footer Placeholder -->
    <div id="footer-placeholder"></div>

    <!-- Scripts -->
    <script src="whatsapp-chat.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" integrity="sha512-7eHRwcbYkK4d9g/6tD/mhkf++eoTHwpNM9woBxtPUBWm67zeAfFC+HrdoE2GanKeocly/VxeLvIqwvCdk7qScg==" crossorigin="anonymous"></script>
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" integrity="sha512-onMTRKJBKz8M1TnqqDuGBlowlH0ohFzMXYRNebz+yOcc5TQr/zAKsthzhuv0hiyUKEiQEQXEynnXCvNTOk50dg==" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Load Navbar
            fetch('navbar.html')
                .then(response => {
                    if (!response.ok) throw new Error('Error al cargar navbar.html');
                    return response.text();
                })
                .then(html => {
                    document.getElementById('navbar-placeholder').innerHTML = html;
                    const tooltipTriggerList = document.querySelectorAll('.navbar [data-bs-toggle="tooltip"]');
                    tooltipTriggerList.forEach(el => new bootstrap.Tooltip(el));
                    const nav = document.querySelector('.navbar#mainNav');
                    window.addEventListener('scroll', () => {
                        if (window.scrollY > 50) nav.classList.add('scrolled');
                        else nav.classList.remove('scrolled');
                    });
                    const navLinks = document.querySelectorAll('.navbar .nav-link-custom');
                    const currentPath = window.location.pathname.split('/').pop() || 'index.php';
                    navLinks.forEach(link => {
                        const href = link.getAttribute('href').split('/').pop();
                        if (href === currentPath || (href === 'index.php' && currentPath === '')) {
                            link.classList.add('active');
                        }
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('navbar-placeholder').innerHTML = '<div class="alert alert-danger text-center m-3" role="alert">Error al cargar la barra de navegación.</div>';
                });

            // Load Footer
            fetch('footer.html')
                .then(response => {
                    if (!response.ok) throw new Error('Error al cargar footer.html');
                    return response.text();
                })
                .then(html => {
                    document.getElementById('footer-placeholder').innerHTML = html;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('footer-placeholder').innerHTML = '<div class="alert alert-danger text-center m-3" role="alert">Error al cargar el pie de página.</div>';
                });

            // GSAP Animations
            if (typeof gsap !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);

                gsap.from('.animate-section', {
                    opacity: 0,
                    y: 30,
                    duration: 1,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: '.animate-section',
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    }
                });

                gsap.utils.toArray('.animate-card').forEach((card, i) => {
                    gsap.from(card, {
                        opacity: 0,
                        y: 30,
                        duration: 0.8,
                        delay: i * 0.15,
                        ease: 'power3.out',
                        scrollTrigger: {
                            trigger: card,
                            start: 'top 85%',
                            toggleActions: 'play none none none'
                        }
                    });
                });
            }
            // Botón para subir
            const scrollToTopBtn = document.getElementById('scrollToTop');
            
            // Mostrar/ocultar botón al hacer scroll
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    scrollToTopBtn.classList.add('show');
                } else {
                    scrollToTopBtn.classList.remove('show');
                }
            });
            
            // Función para subir al principio
            scrollToTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Counter animation - VERSIÓN MEJORADA PARA MÓVILES
const animateValue = (el, start, end, duration, suffix = '') => {
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        el.textContent = Math.floor(progress * (end - start) + start) + suffix;
        if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
};

const counters = document.querySelectorAll('.stat-number');
const statsSection = document.querySelector('.enhanced-stats');
let hasAnimated = false;

// Función mejorada para IntersectionObserver con mejor configuración para móviles
const initStatsCounter = () => {
    if (counters.length === 0) return;

    // Configuración optimizada para diferentes dispositivos
    const observerOptions = {
        threshold: 0.3, // Reducido para móviles
        rootMargin: '0px 0px -50% 0px' // Más permisivo para viewport móvil
    };

    // Fallback para dispositivos muy antiguos que no soportan IntersectionObserver
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !hasAnimated) {
                    // Asegurar que todos los contadores se animen
                    counters.forEach(counter => {
                        const target = parseInt(counter.dataset.count);
                        const suffix = counter.textContent.includes('%') ? '%' : '+';
                        animateValue(counter, 0, target, 2000, suffix);
                    });
                    hasAnimated = true;
                    observer.unobserve(statsSection); // Desconectar después de animar
                }
            });
        }, observerOptions);

        if (statsSection) {
            observer.observe(statsSection);
        } else {
            // Fallback si no encuentra la sección
            counters.forEach(counter => {
                const target = parseInt(counter.dataset.count);
                const suffix = counter.textContent.includes('%') ? '%' : '+';
                animateValue(counter, 0, target, 2000, suffix);
            });
        }
    } else {
        // Fallback completo para navegadores muy antiguos
        counters.forEach(counter => {
            const target = parseInt(counter.dataset.count);
            const suffix = counter.textContent.includes('%') ? '%' : '+';
            animateValue(counter, 0, target, 2000, suffix);
        });
    }

    // Fallback adicional: animar después de 2 segundos si no se detecta scroll
    setTimeout(() => {
        if (!hasAnimated) {
            counters.forEach(counter => {
                const target = parseInt(counter.dataset.count);
                const suffix = counter.textContent.includes('%') ? '%' : '+';
                animateValue(counter, 0, target, 2000, suffix);
            });
            hasAnimated = true;
        }
    }, 2000);

    // Resetear animación si se hace resize (útil para cambiar de desktop a móvil)
    window.addEventListener('resize', () => {
        if (window.innerWidth < 768) {
            // En móviles, asegurar que se animen inmediatamente
            setTimeout(() => {
                if (!hasAnimated) {
                    counters.forEach(counter => {
                        const target = parseInt(counter.dataset.count);
                        const suffix = counter.textContent.includes('%') ? '%' : '+';
                        animateValue(counter, 0, target, 2000, suffix);
                    });
                    hasAnimated = true;
                }
            }, 500);
        }
    });
};

// Inicializar contadores mejorados
initStatsCounter();

            // Carousel functionality
            const track = document.querySelector('.carousel-track');
            const slides = document.querySelectorAll('.carousel-slide');
            const dotsContainer = document.querySelector('.pagination-dots');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            
            if (track && slides.length > 0) {
                let currentIndex = 0;
                const totalSlides = slides.length;
                let autoRotateInterval;
                let isAnimating = false;

                // Create pagination dots
                slides.forEach((_, index) => {
                    const dot = document.createElement('div');
                    dot.classList.add('dot');
                    if (index === 0) dot.classList.add('active');
                    dot.addEventListener('click', () => goToSlide(index));
                    dotsContainer.appendChild(dot);
                });

                const dots = document.querySelectorAll('.pagination-dots .dot');

                // Initialize carousel
                updateCarousel();
                startAutoRotation();

                // Navigation functions
                function goToSlide(index) {
                    if (isAnimating || index === currentIndex) return;
                    isAnimating = true;

                    currentIndex = index;
                    updateCarousel();
                    resetAutoRotation();

                    setTimeout(() => {
                        isAnimating = false;
                    }, 1000);
                }

                function goToPrev() {
                    if (isAnimating) return;
                    const newIndex = (currentIndex - 1 + totalSlides) % totalSlides;
                    goToSlide(newIndex);
                }

                function goToNext() {
                    if (isAnimating) return;
                    const newIndex = (currentIndex + 1) % totalSlides;
                    goToSlide(newIndex);
                }

                function updateCarousel() {
                    slides.forEach((slide, index) => {
                        slide.classList.remove('active', 'prev', 'next', 'far-prev', 'far-next');
                        if (index === currentIndex) {
                            slide.classList.add('active');
                        } else if (index === (currentIndex - 1 + totalSlides) % totalSlides) {
                            slide.classList.add('prev');
                        } else if (index === (currentIndex + 1) % totalSlides) {
                            slide.classList.add('next');
                        } else if (index === (currentIndex - 2 + totalSlides) % totalSlides) {
                            slide.classList.add('far-prev');
                        } else if (index === (currentIndex + 2) % totalSlides) {
                            slide.classList.add('far-next');
                        }
                    });

                    dots.forEach((dot, index) => {
                        dot.classList.toggle('active', index === currentIndex);
                    });
                }

                function startAutoRotation() {
                    autoRotateInterval = setInterval(goToNext, 5000);
                }

                function resetAutoRotation() {
                    clearInterval(autoRotateInterval);
                    startAutoRotation();
                }

                // Event listeners for buttons
                prevBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    goToPrev();
                });

                nextBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    goToNext();
                });

                // Keyboard navigation
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowLeft') goToPrev();
                    if (e.key === 'ArrowRight') goToNext();
                });

                // Touch support for mobile
                let touchStartX = 0;
                let touchEndX = 0;

                track.addEventListener('touchstart', (e) => {
                    touchStartX = e.changedTouches[0].screenX;
                }, { passive: true });

                track.addEventListener('touchend', (e) => {
                    touchEndX = e.changedTouches[0].screenX;
                    handleSwipe();
                }, { passive: true });

                function handleSwipe() {
                    if (isAnimating) return;
                    if (touchEndX < touchStartX - 50) {
                        goToNext();
                    } else if (touchEndX > touchStartX + 50) {
                        goToPrev();
                    }
                }

                // Pause auto-rotation on hover
                const carousel = document.querySelector('.enhanced-carousel-container');
                carousel.addEventListener('mouseenter', () => {
                    clearInterval(autoRotateInterval);
                });

                carousel.addEventListener('mouseleave', () => {
                    startAutoRotation();
                });

                // Preload images for better performance
                function preloadImages() {
                    slides.forEach(slide => {
                        const imgUrl = slide.style.backgroundImage.replace(/url\(['"]?(.*?)['"]?\)/i, '$1');
                        const img = new Image();
                        img.src = imgUrl;
                    });
                }

                preloadImages();
            }

            // Modal content loading
            const contactModal = document.getElementById('contactModal');
            if (contactModal) {
                contactModal.addEventListener('show.bs.modal', () => {
                    fetch('contacto.php')
                        .then(response => {
                            if (!response.ok) throw new Error(`Error al cargar el formulario: ${response.statusText}`);
                            return response.text();
                        })
                        .then(html => {
                            const modalContent = document.getElementById('contactModalContent');
                            modalContent.innerHTML = html;

                            const sourcePageInput = document.getElementById('source_page');
                            if (sourcePageInput) {
                                sourcePageInput.value = window.location.pathname.split('/').pop() || 'index.php';
                            }
                        })
                        .catch(err => {
                            console.error('Error al cargar el formulario:', err);
                            document.getElementById('contactModalContent').innerHTML = 
                                '<div class="modal-body text-center text-danger">Error al cargar el formulario de contacto: ' + err.message + '</div>';
                        });
                });

                contactModal.addEventListener('hidden.bs.modal', () => {
                    document.getElementById('contactModalContent').innerHTML = '';
                });
            }

            // Zigzag animation
            const zigzagItems = document.querySelectorAll('.zigzag-item');
            if (zigzagItems.length > 0) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry, index) => {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                entry.target.style.opacity = '1';
                                entry.target.style.transform = 'translateY(0)';
                            }, index * 200);
                        }
                    });
                }, { threshold: 0.2 });

                zigzagItems.forEach(item => {
                    observer.observe(item);
                });
            }

            // Add smooth hover effects for touch devices
            function setupTouchDevices() {
                if ('ontouchstart' in window || navigator.maxTouchPoints) {
                    const cards = document.querySelectorAll('.service-card');
                    
                    cards.forEach(card => {
                        card.addEventListener('touchstart', function() {
                            this.classList.add('hover-effect');
                        });
                        
                        document.addEventListener('touchstart', function(e) {
                            if (!card.contains(e.target)) {
                                card.classList.remove('hover-effect');
                            }
                        });
                    });
                }
            }
            
            setupTouchDevices();
        });
    </script>
</body>
</html>