    <!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أكاديمية الثراء - خطوتك الأولى نحو الربح من انستجرام</title>
    <meta name="description" content="احصل على خارطة الطريق المجانية لتحويل حسابك على انستجرام إلى مصدر دخل حقيقي يحقق آلاف الدولارات شهرياً.">
    <meta name="author" content="أكاديمية الثراء">
    <meta name="robots" content="index, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ url('/') }}">

    <!-- Enhanced SEO Meta Tags -->
    <meta name="keywords" content="الربح من انستجرام, التسويق الرقمي, الثراء الرقمي, أكاديمية الثراء, كورس انستجرام, تسويق المؤثرين, الربح من الانترنت, تطوير الذات المالي">
    <meta name="theme-color" content="#FFD700">
    <meta name="msapplication-TileColor" content="#FFD700">

    <!-- Enhanced Open Graph Meta Tags -->
    <meta property="og:title" content="أكاديمية الثراء - خطوتك الأولى نحو الربح من انستجرام">
    <meta property="og:description" content="احصل على خارطة الطريق المجانية لتحويل حسابك على انستجرام إلى مصدر دخل حقيقي.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/pdf-mockup.png') }}">
    <meta property="og:image:alt" content="كتاب اصنع ثروتك الرقمية من الإنستجرام">
    <meta property="og:site_name" content="أكاديمية الثراء">
    <meta property="og:locale" content="ar_AR">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="أكاديمية الثراء - خطوتك الأولى نحو الربح من انستجرام">
    <meta name="twitter:description" content="احصل على خارطة الطريق المجانية لتحويل حسابك على انستجرام إلى مصدر دخل حقيقي.">
    <meta name="twitter:image" content="{{ asset('images/pdf-mockup.png') }}">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "EducationalOrganization",
      "name": "أكاديمية الثراء",
      "description": "رائدة في تعليم الثراء الرقمي والتسويق الإلكتروني في الوطن العربي",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('images/logo.png') }}",
      "offers": {
        "@type": "Offer",
        "name": "كتاب اصنع ثروتك الرقمية من الإنستجرام",
        "description": "خارطة الطريق الشاملة للربح من انستجرام",
        "price": "0",
        "priceCurrency": "USD"
      }
    }
    </script>

    <!-- Preload Critical Resources -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" as="style">
    <link rel="preload" href="{{ asset('images/logo.png') }}" as="image">
    <link rel="preload" href="{{ asset('images/pdf-mockup.png') }}" as="image">

    <!-- DNS Prefetch for External Resources -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//unpkg.com">

    <!-- Bootstrap 5 RTL with fallback -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet"
          onerror="this.onerror=null;this.href='{{ asset('css/bootstrap.rtl.min.css') }}';">

    <!-- Google Fonts - Cairo with fallback -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet" onerror="this.remove();">

    <!-- Font Awesome with fallback -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
          rel="stylesheet" onerror="this.onerror=null;this.href='{{ asset('css/fontawesome.min.css') }}';">

    <!-- AOS Animation with fallback -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css"
          rel="stylesheet" onerror="this.remove();">

    <!-- Critical CSS Inlined -->
    <style>
        /* Critical above-the-fold styles */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1A1A1A 0%, #2D2D2D 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .loading-overlay.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .luxury-loader {
            width: 60px;
            height: 60px;
            border: 3px solid rgba(255, 215, 0, 0.3);
            border-top: 3px solid #FFD700;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

    <!-- Fast Loading Script -->
    <script>
        // Hide loader immediately when DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const loader = document.getElementById('loadingOverlay');
                if (loader) {
                    loader.classList.add('hidden');
                    // Remove completely after transition
                    setTimeout(() => {
                        loader.style.display = 'none';
                    }, 300);
                }
            }, 500); // Reduced from 1500ms to 500ms
        });

        // Fallback for immediate hiding
        window.addEventListener('load', function() {
            const loader = document.getElementById('loadingOverlay');
            if (loader && !loader.classList.contains('hidden')) {
                loader.classList.add('hidden');
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 300);
            }
        });
    </script>

    <!-- Fallback Fonts -->
    <style>
        @font-face {
            font-family: 'Cairo-Fallback';
            src: local('Segoe UI'), local('Tahoma'), local('Arial');
            font-display: swap;
        }
        body {
            font-family: 'Cairo', 'Cairo-Fallback', 'Segoe UI', Tahoma, Arial, sans-serif !important;
        }
    </style>

    <style>
        :root {
            /* Enhanced Color System */
            --primary-gold: #FFD700;
            --rich-gold: #FFA500;
            --dark-gold: #DAA520;
            --light-gold: #FFFACD;

            --primary-dark: #1A1A1A;
            --secondary-dark: #2D2D2D;
            --accent-dark: #404040;

            --text-primary: #FFFFFF;
            --text-secondary: #E0E0E0;
            --text-muted: #B0B0B0;
            --text-dark: #1A1A1A;

            /* Background Colors */
            --bg-primary: linear-gradient(135deg, #1A1A1A 0%, #2D2D2D 100%);
            --bg-secondary: linear-gradient(135deg, #2D2D2D 0%, #404040 100%);
            --bg-gold: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            --bg-light: #FAFAFA;

            /* Enhanced Shadows */
            --shadow-soft: 0 2px 8px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 4px 16px rgba(0, 0, 0, 0.15);
            --shadow-strong: 0 8px 32px rgba(0, 0, 0, 0.2);
            --shadow-gold: 0 4px 16px rgba(255, 215, 0, 0.3);

            /* Typography */
            --font-primary: 'Cairo', 'Segoe UI', sans-serif;
            --font-weight-light: 300;
            --font-weight-normal: 400;
            --font-weight-medium: 500;
            --font-weight-semibold: 600;
            --font-weight-bold: 700;
            --font-weight-black: 800;

            /* Spacing System */
            --space-xs: 0.25rem;
            --space-sm: 0.5rem;
            --space-md: 1rem;
            --space-lg: 1.5rem;
            --space-xl: 2rem;
            --space-2xl: 3rem;
            --space-3xl: 4rem;

            /* Border Radius */
            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
            --radius-2xl: 24px;
            --radius-full: 50%;

            /* Transitions */
            --transition-fast: 0.15s ease;
            --transition-normal: 0.3s ease;
            --transition-slow: 0.5s ease;

            /* Z-index Scale */
            --z-dropdown: 1000;
            --z-sticky: 1020;
            --z-fixed: 1030;
            --z-modal: 1040;
            --z-popover: 1050;
            --z-tooltip: 1060;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: var(--font-primary);
            line-height: 1.7;
            color: var(--text-dark);
            background: var(--bg-light);
            font-weight: var(--font-weight-normal);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }

        /* Enhanced Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-light);
            border-radius: var(--radius-sm);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--bg-gold);
            border-radius: var(--radius-sm);
            transition: var(--transition-normal);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--dark-gold);
        }

        /* Enhanced Selection */
        ::selection {
            background: var(--primary-gold);
            color: var(--primary-dark);
        }

        ::-moz-selection {
            background: var(--primary-gold);
            color: var(--primary-dark);
        }

        /* Focus States */
        *:focus {
            outline: 2px solid var(--primary-gold);
            outline-offset: 2px;
        }

        /* Enhanced Typography */
        h1, h2, h3, h4, h5, h6 {
            font-weight: var(--font-weight-bold);
            line-height: 1.3;
            color: var(--text-dark);
            margin-bottom: var(--space-md);
        }

        h1 { font-size: clamp(2rem, 5vw, 4rem); }
        h2 { font-size: clamp(1.75rem, 4vw, 3rem); }
        h3 { font-size: clamp(1.5rem, 3vw, 2.25rem); }
        h4 { font-size: clamp(1.25rem, 2.5vw, 1.875rem); }
        h5 { font-size: clamp(1.125rem, 2vw, 1.5rem); }
        h6 { font-size: clamp(1rem, 1.5vw, 1.25rem); }

        p {
            margin-bottom: var(--space-md);
            color: var(--text-dark);
            font-size: clamp(1rem, 1.2vw, 1.125rem);
        }

        /* Enhanced Links */
        a {
            color: var(--primary-gold);
            text-decoration: none;
            transition: var(--transition-normal);
        }

        a:hover {
            color: var(--dark-gold);
            text-decoration: none;
        }
        }

        /* Typography */
        .text-gradient {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .text-gradient-success {
            background: var(--gradient-success);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Header */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: var(--shadow-md);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }

        .navbar-brand:hover {
            color: var(--secondary-color) !important;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            color: white;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: clamp(1.1rem, 2.5vw, 1.4rem);
            opacity: 0.9;
            margin-bottom: 2rem;
            max-width: 600px;
        }

        .pdf-mockup {
            max-width: 350px;
            margin: 0 auto;
            position: relative;
        }

        .pdf-mockup img {
            width: 100%;
            border-radius: 15px;
            box-shadow: var(--shadow-xl);
            transition: transform 0.3s ease;
        }

        .pdf-mockup:hover img {
            transform: translateY(-10px) scale(1.05);
        }

        /* Lead Form */
        .lead-form {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: var(--shadow-xl);
            margin-top: 3rem;
            border: 1px solid var(--border-color);
        }

        .form-title {
            color: var(--dark-color);
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        /* Enhanced Form Controls */
        .form-control {
            border: 2px solid rgba(255, 215, 0, 0.3);
            border-radius: var(--radius-lg);
            padding: var(--space-lg) var(--space-lg);
            font-size: clamp(1rem, 1.1vw, 1.125rem);
            transition: var(--transition-normal);
            margin-bottom: var(--space-lg);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            font-family: var(--font-primary);
            font-weight: var(--font-weight-medium);
        }

        .form-control::placeholder {
            color: var(--text-muted);
            font-weight: var(--font-weight-normal);
        }

        .form-control:focus {
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.2), var(--shadow-medium);
            outline: none;
            background: rgba(255, 255, 255, 1);
            transform: translateY(-2px);
        }

        .form-control:hover:not(:focus) {
            border-color: var(--dark-gold);
            transform: translateY(-1px);
        }

        /* Enhanced Button System */
        .btn-primary {
            background: var(--bg-gold);
            border: none;
            color: var(--primary-dark);
            padding: var(--space-lg) var(--space-2xl);
            font-size: clamp(1rem, 1.2vw, 1.25rem);
            font-weight: var(--font-weight-bold);
            border-radius: var(--radius-lg);
            transition: var(--transition-normal);
            width: 100%;
            box-shadow: var(--shadow-gold);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: var(--transition-slow);
        }

        .btn-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: var(--shadow-strong);
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:active {
            transform: translateY(-1px) scale(1.01);
        }

        /* Features Section */
        .features-section {
            padding: 6rem 0;
            background: white;
        }

        .section-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            text-align: center;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            text-align: center;
            color: var(--text-muted);
            font-size: 1.2rem;
            margin-bottom: 4rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .feature-card {
            background: white;
            padding: 2.5rem 2rem;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            height: 100%;
            box-shadow: var(--shadow-sm);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-color);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            display: block;
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--dark-color);
        }

        .feature-description {
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* Stats Section */
        .stats-section {
            background: var(--gradient-primary);
            padding: 4rem 0;
            color: white;
            text-align: center;
        }

        .stat-item {
            margin-bottom: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            display: block;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 6rem 0;
            background: var(--light-color);
        }

        .testimonial-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .testimonial-text {
            font-size: 1.1rem;
            line-height: 1.7;
            margin-bottom: 1.5rem;
            color: var(--text-color);
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
        }

        .author-name {
            font-weight: 600;
            color: var(--dark-color);
        }

        .author-title {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* CTA Section */
        .cta-section {
            background: var(--gradient-success);
            padding: 6rem 0;
            color: white;
            text-align: center;
        }

        .cta-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .cta-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-cta {
            background: var(--text-primary);
            color: var(--primary-dark);
            padding: var(--space-lg) var(--space-3xl);
            font-size: clamp(1.1rem, 1.3vw, 1.5rem);
            font-weight: var(--font-weight-bold);
            border-radius: var(--radius-xl);
            border: 3px solid var(--primary-gold);
            transition: var(--transition-normal);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: var(--shadow-strong);
        }

        .btn-cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: var(--bg-gold);
            transition: var(--transition-normal);
            z-index: -1;
        }

        .btn-cta:hover {
            transform: translateY(-4px) scale(1.05);
            color: var(--primary-dark);
            text-decoration: none;
            box-shadow: var(--shadow-gold), 0 10px 40px rgba(255, 215, 0, 0.4);
        }

        .btn-cta:hover::before {
            width: 100%;
        }

        /* Enhanced Animations & Effects */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }

        @keyframes glow {
            0% {
                box-shadow: 0 0 5px var(--primary-gold);
            }
            50% {
                box-shadow: 0 0 20px var(--primary-gold), 0 0 30px var(--primary-gold);
            }
            100% {
                box-shadow: 0 0 5px var(--primary-gold);
            }
        }

        /* Fade In Animation Class */
        .fade-in {
            animation: fadeInUp 0.8s ease-out;
        }

        .fade-in-right {
            animation: fadeInRight 0.8s ease-out;
        }

        .fade-in-left {
            animation: fadeInLeft 0.8s ease-out;
        }

        /* Hover Effects for Cards */
        .card {
            transition: var(--transition-normal);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-strong);
        }

        /* Enhanced Focus Effects */
        .form-control:focus {
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
            outline: none;
        }

        /* Parallax Effect */
        .parallax {
            will-change: transform;
        }

        /* Success Message */
        .success-message {
            background: var(--gradient-success);
            color: white;
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            margin: 1rem 0;
            display: none;
            box-shadow: var(--shadow-md);
        }

        .success-message.show {
            display: block;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-section {
                padding: 2rem 0;
                min-height: auto;
                text-align: center;
            }

            .lead-form {
                padding: 2rem;
                margin-top: 2rem;
            }

            .pdf-mockup {
                max-width: 220px;
                margin-bottom: 2rem;
            }

            .features-section,
            .testimonials-section,
            .cta-section {
                padding: 4rem 0;
            }

            .feature-card {
                margin-bottom: 2rem;
            }

            .section-title {
                margin-bottom: 2rem;
            }

            .section-subtitle {
                margin-bottom: 3rem;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .btn-primary,
            .btn-cta {
                font-size: 1rem;
                padding: 0.8rem 1.5rem;
            }

            .pdf-container {
                max-width: 200px;
            }

            .book-container {
                max-width: 180px;
            }

            .pdf-mockup {
                max-width: 180px;
            }

            .lead-form {
                padding: 1.5rem;
            }
        }

        /* Loading Animation */
        .loading {
            display: none;
        }

        .loading.show {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>

    <style>
        :root {
            --primary-gold: #FFD700;
            --secondary-gold: #F4D03F;
            --accent-gold: #B8860B;
            --rich-gold: #DAA520;
            --dark-gold: #996515;
            --accent-orange: #E67E22;
            --gradient-orange: linear-gradient(135deg, #FF6B6B, #E67E22, #D35400);
            --dark-bg: #0A0A0A;
            --dark-secondary: #1A1A1A;
            --dark-tertiary: #2A2A2A;
            --text-dark: #2C3E50;
            --text-light: #7F8C8D;
            --text-muted: #95A5A6;
            --success-green: #27AE60;
            --luxury-purple: #6C5CE7;
            --elegant-gray: #F8F9FA;
            --glassmorphism: rgba(255, 255, 255, 0.1);
            --glassmorphism-border: rgba(255, 255, 255, 0.2);
            --neon-blue: #00F5FF;
            --neon-purple: #8A2BE2;
            --premium-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Cairo', 'Tajawal', sans-serif;
            line-height: 1.7;
            color: var(--text-dark);
            overflow-x: hidden;
            background: linear-gradient(135deg, #0A0A0A 0%, #1A1A1A 50%, #2A2A2A 100%);
        }

        /* Modern Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold));
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(45deg, var(--rich-gold), var(--primary-gold));
            transform: scale(1.1);
        }

        /* Glassmorphism Effects */
        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
        }

        .glass-effect-strong {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 25px;
        }

        /* Particles Background */
        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
            pointer-events: none;
        }

        /* Header Styles */
        .header {
            background: linear-gradient(135deg, var(--dark-bg) 0%, var(--dark-secondary) 100%);
            padding: 15px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            margin: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--primary-gold);
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .header.scrolled {
            padding: 10px 0;
            box-shadow: 0 5px 30px rgba(0,0,0,0.3);
        }

        .header .logo {
            height: 45px;
            transition: all 0.3s ease;
        }

        .header.scrolled .logo {
            height: 35px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--primary-gold) !important;
            font-weight: 700;
            font-size: 1.4rem;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 30px;
            margin: 0;
            padding: 0;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            padding: 8px 0;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-gold);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: var(--primary-gold);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--dark-bg) 0%, var(--dark-secondary) 50%, var(--dark-tertiary) 100%);
            color: white;
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="0.8" fill="%23FFD700" opacity="0.1"/><circle cx="75" cy="75" r="0.8" fill="%23FFD700" opacity="0.1"/><circle cx="50" cy="10" r="0.4" fill="%23FFD700" opacity="0.1"/><circle cx="10" cy="60" r="0.4" fill="%23FFD700" opacity="0.1"/><circle cx="90" cy="40" r="0.4" fill="%23FFD700" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
            animation: twinkle 4s ease-in-out infinite alternate;
        }

        @keyframes twinkle {
            0% { opacity: 0.3; }
            100% { opacity: 0.6; }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-block;
            background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold));
            color: var(--dark-bg);
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3); }
            50% { transform: scale(1.05); box-shadow: 0 8px 25px rgba(255, 215, 0, 0.5); }
            100% { transform: scale(1); box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3); }
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, var(--primary-gold), var(--secondary-gold), var(--rich-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.6rem;
            margin-bottom: 2rem;
            color: #E8E8E8;
            font-weight: 400;
            line-height: 1.4;
        }

        .hero-description {
            font-size: 1.2rem;
            color: #BDC3C7;
            margin-bottom: 3rem;
            line-height: 1.6;
        }

        .pdf-mockup {
            max-width: 350px;
            margin: 0 auto;
            position: relative;
            transform: perspective(1000px) rotateY(-15deg) rotateX(5deg);
            transition: transform 0.3s ease;
        }

        .pdf-mockup:hover {
            transform: perspective(1000px) rotateY(-10deg) rotateX(2deg) scale(1.05);
        }

        .pdf-mockup img {
            width: 100%;
            border-radius: 20px;
            box-shadow:
                0 25px 50px rgba(0,0,0,0.4),
                0 0 0 1px rgba(255, 215, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        .pdf-glow {
            position: absolute;
            top: -20px;
            left: -20px;
            right: -20px;
            bottom: -20px;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.3) 0%, transparent 70%);
            border-radius: 30px;
            z-index: -1;
            animation: glow 3s ease-in-out infinite alternate;
        }

        @keyframes glow {
            0% { opacity: 0.3; transform: scale(1); }
            100% { opacity: 0.6; transform: scale(1.05); }
        }

        .lead-form {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 3rem;
            border-radius: 25px;
            box-shadow:
                0 25px 50px rgba(0,0,0,0.15),
                0 0 0 1px rgba(255, 215, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            margin-top: 3rem;
            border: 3px solid var(--primary-gold);
            position: relative;
            overflow: hidden;
        }

        .lead-form::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold), var(--secondary-gold));
            border-radius: 25px;
            z-index: -1;
            animation: borderGlow 3s ease-in-out infinite alternate;
        }

        @keyframes borderGlow {
            0% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        .form-control {
            border: 2px solid #E8E8E8;
            border-radius: 15px;
            padding: 18px 25px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .form-control:focus {
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 0.3rem rgba(255, 215, 0, 0.25);
            background: white;
            transform: translateY(-2px);
        }

        .cta-button {
            background: linear-gradient(45deg, var(--accent-orange), #D35400, var(--accent-orange));
            background-size: 200% 200%;
            border: none;
            color: white;
            padding: 20px 40px;
            font-size: 1.4rem;
            font-weight: 700;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow:
                0 10px 30px rgba(230, 126, 34, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            width: 100%;
            position: relative;
            overflow: hidden;
            animation: buttonPulse 2s infinite;
        }

        @keyframes buttonPulse {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow:
                0 15px 40px rgba(230, 126, 34, 0.5),
                0 0 0 1px rgba(255, 255, 255, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .cta-button:hover::before {
            left: 100%;
        }

        /* Features Section */
        .features-section {
            background: var(--elegant-gray);
            padding: 100px 0;
            position: relative;
        }

        .feature-card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 215, 0, 0.1);
            position: relative;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold));
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            border-color: var(--primary-gold);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            display: inline-block;
            padding: 20px;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.2));
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.2), rgba(255, 215, 0, 0.3));
        }

        /* What You'll Learn Section */
        .learn-section {
            background: linear-gradient(135deg, var(--dark-secondary) 0%, var(--dark-bg) 100%);
            color: white;
            padding: 100px 0;
            position: relative;
        }

        .learn-item {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            border: 1px solid rgba(255, 215, 0, 0.2);
            transition: all 0.3s ease;
        }

        .learn-item:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary-gold);
            transform: translateX(10px);
        }

        .learn-number {
            background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold));
            color: var(--dark-bg);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-left: 1.5rem;
            flex-shrink: 0;
        }

        /* Social Proof Section */
        .social-proof {
            background: white;
            padding: 100px 0;
            text-align: center;
            position: relative;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .stat-item {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.05), rgba(255, 215, 0, 0.1));
            border-radius: 20px;
            border: 1px solid rgba(255, 215, 0, 0.2);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(255, 215, 0, 0.2);
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            background: linear-gradient(45deg, var(--accent-orange), var(--primary-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.2rem;
            color: var(--text-light);
            font-weight: 600;
        }

        /* Testimonials Section */
        .testimonials-section {
            background: var(--elegant-gray);
            padding: 100px 0;
            position: relative;
        }

        .testimonial-card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            position: relative;
            border: 1px solid rgba(255, 215, 0, 0.1);
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: -10px;
            right: 20px;
            font-size: 4rem;
            color: var(--primary-gold);
            font-family: Georgia, serif;
        }

        .testimonial-text {
            font-size: 1.1rem;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark-bg);
            font-weight: 700;
            font-size: 1.2rem;
        }

        .author-info h6 {
            margin: 0;
            color: var(--text-dark);
            font-weight: 600;
        }

        .author-info small {
            color: var(--text-light);
        }

        /* FAQ Section */
        .faq-section {
            background: white;
            padding: 100px 0;
        }

        .faq-item {
            border: 1px solid #E8E8E8;
            border-radius: 15px;
            margin-bottom: 1rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            border-color: var(--primary-gold);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.1);
        }

        .faq-question {
            background: var(--elegant-gray);
            padding: 1.5rem;
            cursor: pointer;
            font-weight: 600;
            color: var(--text-dark);
            position: relative;
            transition: all 0.3s ease;
        }

        .faq-question::after {
            content: '+';
            position: absolute;
            left: 20px;
            font-size: 1.5rem;
            color: var(--primary-gold);
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-question::after {
            transform: rotate(45deg);
        }

        .faq-answer {
            padding: 0 1.5rem;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
        }

        .faq-item.active .faq-answer {
            padding: 1.5rem;
            max-height: 200px;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--dark-bg) 0%, var(--dark-secondary) 100%);
            color: white;
            padding: 80px 0 40px;
            position: relative;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-gold), var(--rich-gold), var(--primary-gold));
        }

        .footer-section {
            margin-bottom: 2rem;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 1.5rem;
        }

        .footer-logo img {
            height: 40px;
        }

        .footer-logo span {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-gold);
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: #BDC3C7;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--primary-gold);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 1.5rem;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark-bg);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            margin-top: 3rem;
            text-align: center;
            color: #95A5A6;
        }

        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .floating-elements::before,
        .floating-elements::after {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, var(--primary-gold) 0%, transparent 70%);
            border-radius: 50%;
            opacity: 0.1;
            animation: float 8s ease-in-out infinite;
        }

        .floating-elements::before {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-elements::after {
            top: 60%;
            right: 10%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            33% {
                transform: translateY(-30px) rotate(120deg);
            }
            66% {
                transform: translateY(15px) rotate(240deg);
            }
        }

        /* Success and Error States */
        .success-message {
            background: linear-gradient(45deg, var(--success-green), #2ECC71);
            color: white;
            padding: 2.5rem;
            border-radius: 20px;
            text-align: center;
            margin: 2rem 0;
            display: none;
            box-shadow: 0 15px 35px rgba(39, 174, 96, 0.3);
        }

        .success-message.show {
            display: block;
            animation: bounceIn 0.8s ease;
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.3rem;
            }

            .hero-description {
                font-size: 1.1rem;
            }

            .lead-form {
                padding: 2rem;
                margin-top: 2rem;
            }

            .pdf-mockup {
                max-width: 220px;
                margin-bottom: 2rem;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .nav-links {
                display: none;
            }

            .feature-card {
                margin-bottom: 1.5rem;
            }

            .learn-item {
                flex-direction: column;
                text-align: center;
            }

            .learn-number {
                margin: 0 0 1rem 0;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-section {
                padding: 100px 0 60px;
            }

            .cta-button {
                font-size: 1.2rem;
                padding: 16px 30px;
            }

            .pdf-container {
                max-width: 200px;
            }

            .book-container {
                max-width: 180px;
            }
        }

        /* Scroll Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .slide-in-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.6s ease;
        }

        .slide-in-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .slide-in-right {
            opacity: 0;
            transform: translateX(50px);
            transition: all 0.6s ease;
        }

        .slide-in-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        /* Hero Section - Redesigned for Lead Generation */
        .hero-section {
            background: linear-gradient(135deg, var(--dark-bg) 0%, var(--dark-secondary) 50%, var(--dark-tertiary) 100%);
            color: white;
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .pdf-features {
            margin: 2rem 0;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.8rem;
            font-size: 1rem;
            color: #E8E8E8;
        }

        .feature-item i {
            margin-left: 12px;
            font-size: 1.1rem;
        }

        /* Inline Lead Form */
        .lead-form-inline {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 2px solid var(--primary-gold);
            margin-top: 2rem;
        }

        .form-title {
            color: var(--text-dark);
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group-inline {
            display: flex;
            gap: 10px;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .form-control-inline {
            flex: 1;
            min-width: 300px;
            padding: 18px 20px;
            border: 2px solid #E8E8E8;
            border-radius: 12px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .form-control-inline:focus {
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
            outline: none;
        }

        .btn-get-gift {
            background: var(--bg-gold);
            color: var(--primary-dark);
            border: none;
            padding: var(--space-lg) var(--space-2xl);
            border-radius: var(--radius-lg);
            font-size: clamp(1rem, 1.2vw, 1.25rem);
            font-weight: var(--font-weight-bold);
            cursor: pointer;
            transition: var(--transition-normal);
            white-space: nowrap;
            box-shadow: var(--shadow-gold);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 2px solid transparent;
        }

        .btn-get-gift::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
            transition: var(--transition-slow);
            transform: translate(-50%, -50%);
            border-radius: 50%;
        }

        .btn-get-gift:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: var(--shadow-strong), 0 8px 25px rgba(255, 215, 0, 0.4);
            border-color: var(--dark-gold);
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
        }

        .btn-get-gift:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-get-gift:active {
            transform: translateY(-1px) scale(1.01);
        }

        .form-notice {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 1rem;
        }

        .form-notice i {
            margin-left: 8px;
            color: var(--success-green);
        }

        /* PDF Showcase */
        .pdf-showcase {
            position: relative;
            text-align: center;
        }

        .pdf-container {
            position: relative;
            display: inline-block;
            max-width: 300px;
        }

        .pdf-image {
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            transform: perspective(1000px) rotateY(-10deg);
            transition: transform 0.3s ease;
        }

        .pdf-image:hover {
            transform: perspective(1000px) rotateY(-5deg) scale(1.05);
        }

        .pdf-badge {
            position: absolute;
            top: -15px;
            right: -15px;
            background: linear-gradient(45deg, var(--success-green), #27AE60);
            color: white;
            padding: 12px;
            border-radius: 50%;
            font-weight: 700;
            box-shadow: 0 8px 25px rgba(39, 174, 96, 0.4);
            text-align: center;
            min-width: 80px;
            min-height: 80px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .badge-text {
            font-size: 0.8rem;
            margin-bottom: 2px;
        }

        .badge-value {
            font-size: 1.2rem;
        }

        .download-stats {
            margin-top: 2rem;
            color: #BDC3C7;
        }

        .stat-item {
            margin-bottom: 1rem;
        }

        .stat-number {
            color: var(--primary-gold);
            font-size: 1.8rem;
            font-weight: 800;
            display: block;
        }

        .stat-label {
            font-size: 0.9rem;
        }

        .rating-stars {
            color: var(--primary-gold);
            font-size: 1.2rem;
        }

        .rating-text {
            color: #BDC3C7;
            font-size: 0.9rem;
            margin-right: 10px;
        }

        /* Book Offer Section */
        .book-offer-section {
            background: var(--elegant-gray);
            padding: 100px 0;
            position: relative;
        }

        .book-showcase {
            text-align: center;
            position: relative;
        }

        .book-container {
            position: relative;
            display: inline-block;
            max-width: 280px;
        }

        .book-image {
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.2);
            transform: perspective(1000px) rotateY(15deg);
            transition: transform 0.3s ease;
        }

        .book-image:hover {
            transform: perspective(1000px) rotateY(10deg) scale(1.05);
        }

        .book-glow {
            position: absolute;
            top: -20px;
            left: -20px;
            right: -20px;
            bottom: -20px;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.3) 0%, transparent 70%);
            border-radius: 25px;
            z-index: -1;
            animation: bookGlow 3s ease-in-out infinite alternate;
        }

        @keyframes bookGlow {
            0% { opacity: 0.3; transform: scale(1); }
            100% { opacity: 0.6; transform: scale(1.05); }
        }

        .bestseller-badge {
            position: absolute;
            top: -10px;
            left: -10px;
            background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold));
            color: var(--dark-bg);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
        }

        .bestseller-badge i {
            margin-left: 5px;
        }

        /* Offer Content */
        .offer-content {
            padding: 0 2rem;
        }

        .offer-badge {
            background: linear-gradient(45deg, #FF6B6B, #E74C3C);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .offer-title {
            color: var(--text-dark);
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .offer-subtitle {
            color: var(--text-light);
            font-size: 1.3rem;
            margin-bottom: 2rem;
        }

        /* Book Features */
        .book-features {
            margin: 2rem 0;
        }

        .feature-highlight {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: 1px solid rgba(255, 215, 0, 0.1);
            transition: all 0.3s ease;
        }

        .feature-highlight:hover {
            transform: translateX(5px);
            border-color: var(--primary-gold);
        }

        .feature-highlight i {
            color: var(--primary-gold);
            font-size: 2rem;
            margin-left: 1rem;
            margin-top: 0.2rem;
        }

        .feature-highlight h4 {
            color: var(--text-dark);
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .feature-highlight p {
            color: var(--text-light);
            font-size: 0.95rem;
            margin: 0;
        }

        /* Pricing Section */
        .pricing-section {
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
            padding: 2rem;
            border-radius: 15px;
            border: 2px solid var(--primary-gold);
            margin: 2rem 0;
            text-align: center;
        }

        .price-comparison {
            margin-bottom: 1.5rem;
        }

        .original-price {
            margin-bottom: 1rem;
        }

        .price-label {
            display: block;
            color: var(--text-light);
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .old-price {
            color: var(--text-muted);
            font-size: 1.5rem;
            text-decoration: line-through;
            font-weight: 600;
        }

        .current-price {
            color: var(--accent-orange);
            font-size: 3rem;
            font-weight: 800;
            display: block;
        }

        .savings {
            background: var(--success-green);
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-right: 10px;
        }

        .urgency-timer {
            color: #E74C3C;
            font-weight: 600;
            animation: pulse 2s infinite;
        }

        .urgency-timer i {
            margin-left: 8px;
        }

        /* Payment Section */
        .payment-section {
            margin: 2rem 0;
        }

        .paypal-container {
            margin: 2rem 0;
            text-align: center;
        }

        .payment-security {
            text-align: center;
            margin: 1.5rem 0;
        }

        .security-badges {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .security-badges i {
            margin: 0 10px;
            color: #0070ba;
        }

        .payment-security p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .guarantee-badge {
            display: flex;
            align-items: center;
            background: rgba(39, 174, 96, 0.1);
            border: 2px solid var(--success-green);
            border-radius: 12px;
            padding: 1rem;
            margin-top: 1.5rem;
        }

        .guarantee-badge i {
            color: var(--success-green);
            font-size: 2rem;
            margin-left: 1rem;
        }

        .guarantee-badge strong {
            color: var(--text-dark);
            display: block;
            margin-bottom: 0.5rem;
        }

        .guarantee-badge p {
            color: var(--text-light);
            margin: 0;
            font-size: 0.9rem;
        }

        /* Book Testimonials */
        .book-testimonials {
            margin-top: 2rem;
        }

        .testimonial-quick {
            display: flex;
            align-items: center;
            background: white;
            padding: 1rem;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .testimonial-avatar img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-left: 1rem;
        }

        .testimonial-text p {
            color: var(--text-dark);
            font-style: italic;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .testimonial-text span {
            color: var(--text-light);
            font-size: 0.85rem;
        }

        /* Success Message Enhanced */
        .success-message {
            background: linear-gradient(45deg, var(--success-green), #27AE60);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            margin: 1.5rem 0;
            box-shadow: 0 15px 35px rgba(39, 174, 96, 0.3);
        }

        .success-content i {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        .success-content h4 {
            margin-bottom: 1rem;
            font-weight: 700;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .form-group-inline {
                flex-direction: column;
            }

            .form-control-inline {
                min-width: auto;
                margin-bottom: 1rem;
            }

            .btn-get-gift {
                width: 100%;
            }

            .offer-title {
                font-size: 2rem !important;
            }

            .current-price {
                font-size: 2.5rem !important;
            }

            .feature-highlight {
                flex-direction: column;
                text-align: center;
            }

            .feature-highlight i {
                margin: 0 0 1rem 0;
            }
        }
        .section-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-align: center;
        }

        .gradient-text {
            background: linear-gradient(45deg, var(--primary-gold), var(--secondary-gold), var(--rich-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% 200%;
            animation: gradientShift 3s ease-in-out infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .section-subtitle {
            font-size: 1.4rem;
            color: #BDC3C7;
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }

        /* How It Works Section - Redesigned */
        .how-it-works-section {
            background: linear-gradient(135deg, var(--dark-bg) 0%, var(--dark-secondary) 100%);
            padding: 120px 0;
            position: relative;
            overflow: hidden;
        }

        .step-circle {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .step-circle:hover {
            transform: translateY(-10px);
            background: rgba(255, 215, 0, 0.1);
            border-color: rgba(255, 215, 0, 0.3);
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.2);
        }

        .step-icon-wrapper {
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }

        .step-icon-large {
            font-size: 4rem;
            color: var(--primary-gold);
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.2), rgba(255, 215, 0, 0.1));
            padding: 30px;
            border-radius: 50%;
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.3);
            transition: all 0.3s ease;
        }

        .step-circle:hover .step-icon-large {
            transform: scale(1.1);
            box-shadow: 0 15px 40px rgba(255, 215, 0, 0.4);
        }

        .step-number-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 30px;
            height: 30px;
            background: linear-gradient(45deg, var(--accent-orange), #D35400);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 5px 15px rgba(230, 126, 34, 0.4);
        }

        .step-title {
            color: var(--primary-gold);
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .step-description {
            color: #BDC3C7;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .step-features-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .feature-tag {
            background: rgba(39, 174, 96, 0.2);
            color: var(--success-green);
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid rgba(39, 174, 96, 0.3);
        }

        .arrow-connector {
            color: var(--primary-gold);
            font-size: 2rem;
            animation: pulse 2s infinite;
        }

        .bonus-section {
            margin-top: 4rem;
        }

        .bonus-card {
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
            border: 2px solid var(--primary-gold);
            border-radius: 25px;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .bonus-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, var(--primary-gold), var(--accent-orange), var(--primary-gold));
            border-radius: 25px;
            z-index: -1;
            animation: borderGlow 3s ease-in-out infinite alternate;
        }

        .bonus-icon {
            font-size: 4rem;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
        }

        .bonus-card h3 {
            color: var(--primary-gold);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .bonus-card p {
            color: white;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .bonus-value {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .old-price {
            color: #95A5A6;
            text-decoration: line-through;
            font-size: 1rem;
        }

        .new-price {
            color: var(--accent-orange);
            font-size: 1.3rem;
            font-weight: 700;
        }

        /* Mobile Responsive for New Design */
        @media (max-width: 768px) {
            .arrow-connector {
                display: none !important;
            }

            .step-circle {
                margin-bottom: 2rem !important;
            }

            .bonus-card {
                padding: 2rem !important;
            }

            .step-icon-large {
                font-size: 3rem !important;
                padding: 20px !important;
            }
        }

        /* Complete Plan Section */
        .complete-plan-section {
            background: var(--elegant-gray);
            padding: 120px 0;
            position: relative;
        }

        .plan-card {
            padding: 2.5rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 215, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .plan-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(255, 215, 0, 0.2);
        }

        .plan-card.featured {
            border: 2px solid var(--primary-gold);
            transform: scale(1.05);
        }

        .featured-badge {
            position: absolute;
            top: -1px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(45deg, var(--accent-orange), #D35400);
            color: white;
            padding: 8px 20px;
            border-radius: 0 0 15px 15px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .plan-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .plan-icon {
            font-size: 3rem;
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }

        .plan-header h3 {
            color: var(--text-dark);
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .plan-header h4 {
            color: var(--text-light);
            font-size: 1.2rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .plan-duration {
            background: linear-gradient(45deg, var(--primary-gold), var(--secondary-gold));
            color: var(--dark-bg);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
        }

        .plan-features {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
        }

        .plan-features li {
            padding: 0.8rem 0;
            color: var(--text-dark);
            font-size: 1rem;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .plan-features i {
            color: var(--primary-gold);
            margin-left: 10px;
        }

        .plan-result {
            text-align: center;
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
            border-radius: 15px;
            border: 1px solid rgba(255, 215, 0, 0.2);
        }

        .result-amount {
            display: block;
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--accent-orange);
            margin-bottom: 0.5rem;
        }

        .result-label {
            color: var(--text-light);
            font-size: 0.9rem;
            font-weight: 600;
        }

        /* Success Stories Enhanced */
        .success-stories-section {
            background: linear-gradient(135deg, var(--dark-secondary) 0%, var(--dark-bg) 100%);
            padding: 120px 0;
            position: relative;
        }

        .success-story-card {
            padding: 2.5rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .success-story-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.1);
        }

        .story-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .story-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            overflow: hidden;
            margin-left: 1.5rem;
            border: 3px solid var(--primary-gold);
            flex-shrink: 0;
        }

        .story-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .story-info h4 {
            color: var(--primary-gold);
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .story-info span {
            color: #BDC3C7;
            font-size: 1rem;
        }

        .story-stats {
            display: flex;
            gap: 15px;
            margin-top: 0.8rem;
        }

        .story-stats .stat {
            background: rgba(255, 215, 0, 0.1);
            color: var(--primary-gold);
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .story-content p {
            color: white;
            font-size: 1.1rem;
            line-height: 1.7;
            margin-bottom: 1.5rem;
            font-style: italic;
        }

        .story-achievements {
            display: flex;
            gap: 20px;
        }

        .achievement {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--success-green);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .mini-success-card {
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .mini-success-card:hover {
            transform: translateY(-3px) scale(1.02);
        }

        .mini-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto 1rem;
            border: 2px solid var(--primary-gold);
        }

        .mini-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mini-content h5 {
            color: var(--primary-gold);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .mini-content p {
            color: #BDC3C7;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .mini-rating {
            color: var(--primary-gold);
            font-size: 0.8rem;
        }

        /* Luxury Loading Animation */
        .luxury-loader {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 215, 0, 0.3);
            border-top: 4px solid #FFD700;
            border-radius: 50%;
            animation: luxurySpin 1s linear infinite;
            position: relative;
        }

        .luxury-loader::before {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            border: 4px solid transparent;
            border-top: 4px solid rgba(255, 215, 0, 0.5);
            border-radius: 50%;
            animation: luxurySpin 2s linear infinite reverse;
        }

        @keyframes luxurySpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Mobile Responsive Enhancements */
        @media (max-width: 768px) {
            .section-title {
                font-size: 2.5rem !important;
            }

            .section-subtitle {
                font-size: 1.2rem !important;
            }

            .step-item {
                flex-direction: column !important;
                text-align: center !important;
                padding: 2rem 1.5rem !important;
            }

            .step-number {
                margin: 0 0 1.5rem 0 !important;
            }

            .step-connector {
                display: none !important;
            }

            .plan-card {
                margin-bottom: 2rem !important;
            }

            .success-story-card {
                padding: 2rem 1.5rem !important;
            }

            .story-header {
                flex-direction: column !important;
                text-align: center !important;
            }

            .story-avatar {
                margin: 0 0 1rem 0 !important;
            }
        }
    </style>
</head>
<body>
    <!-- Particles Background -->
    <div id="particles-js"></div>

    <!-- Loading Animation -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="luxury-loader"></div>
    </div>

    <!-- Header -->
    <header class="header" id="header">
        <div class="container-fluid px-4">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <a href="#" class="navbar-brand">
                        <img src="{{ asset('images/logo.png') }}" alt="أكاديمية الثراء" class="logo">
                        <span>أكاديمية الثراء</span>
                    </a>
                </div>
                <div class="col-lg-6">
                    <nav class="d-none d-lg-block">
                        <ul class="nav-links justify-content-end">
                            <li><a href="#home">الرئيسية</a></li>
                            <li><a href="#features">المميزات</a></li>
                            <li><a href="#testimonials">آراء العملاء</a></li>
                            <li><a href="#contact">تواصل معنا</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section - Free Gift -->
    <section class="hero-section" id="home">
        <div class="floating-elements"></div>
        <div class="container">
            <div class="row align-items-center hero-content">
                <div class="col-lg-6 text-center text-lg-start slide-in-left">
                    <div class="hero-badge">
                        🎁 هدية مجانية حصرية - لفترة محدودة!
                    </div>
                    <h1 class="hero-title">احصل على خارطة الطريق المجانية للربح من انستجرام</h1>
                    <p class="hero-subtitle">دليل حصري يكشف أسرار تحقيق 5,000$ شهرياً من انستجرام</p>
                    <p class="hero-description">
                        خارطة طريق مجانية تحتوي على استراتيجيات مجربة ومضمونة لتحويل حسابك على انستجرام إلى مصدر دخل حقيقي.
                        أكثر من 15,000 شخص طبقوا هذه الاستراتيجيات وحققوا نتائج مذهلة!
                    </p>

                    <!-- Free PDF Features -->
                    <div class="pdf-features mb-4">
                        <div class="feature-item">
                            <i class="fas fa-star text-warning"></i>
                            <span>35 صفحة من الاستراتيجيات المجربة</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle text-success"></i>
                            <span>خطة عمل جاهزة للتطبيق</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-users text-info"></i>
                            <span>قصص نجاح حقيقية ملهمة</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-chart-line text-primary"></i>
                            <span>أدوات مجانية لزيادة المتابعين</span>
                        </div>
                    </div>

                    <!-- Lead Capture Form -->
                    <div class="lead-form-inline">
                        <h3 class="form-title">👆 أدخل بريدك واحصل على الهدية فوراً!</h3>

                        <div class="success-message" id="successMessage" style="display: none;">
                            <div class="success-content">
                                <i class="fas fa-check-circle"></i>
                                <h4>🎉 تم إرسال هديتك بنجاح!</h4>
                                <p>تفقد بريدك الإلكتروني الآن للحصول على خارطة الطريق المجانية</p>
                            </div>
                        </div>

                        <form id="subscribeForm" method="POST" action="{{ route('subscribe') }}" class="email-form">
                            @csrf
                            <div class="form-group-inline">
                                <input type="email" class="form-control-inline" name="email" placeholder="أدخل بريدك الإلكتروني هنا..." required>
                                <button type="submit" class="btn-get-gift">
                                    <i class="fas fa-gift me-2"></i>احصل على الهدية مجاناً
                                </button>
                            </div>
                            <div class="form-notice">
                                <i class="fas fa-lock"></i>
                                <span>آمن 100% - لن نرسل لك رسائل مزعجة</span>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-6 slide-in-right">
                    <div class="pdf-showcase">
                        <div class="pdf-container">
                            <div class="pdf-glow"></div>
                            <img src="{{ asset('images/pdf-mockup.png') }}" alt="خارطة الطريق المجانية للربح من انستجرام" class="img-fluid pdf-image">
                            <div class="pdf-badge">
                                <span class="badge-text">مجاني</span>
                                <span class="badge-value">100%</span>
                            </div>
                        </div>
                        <div class="download-stats">
                            <div class="stat-item">
                                <span class="stat-number">15,247</span>
                                <span class="stat-label">تحميل هذا الأسبوع</span>
                            </div>
                            <div class="rating-stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span class="rating-text">(4.9/5 من 3,421 مراجعة)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Special Book Offer Section -->
    <section class="book-offer-section" id="book-offer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="book-showcase">
                        <div class="book-container">
                            <div class="book-glow"></div>
                            <img src="{{ asset('images/book-mockup.png') }}" alt="كتاب اصنع ثروتك الرقمية من الإنستجرام" class="img-fluid book-image">
                            <div class="bestseller-badge">
                                <i class="fas fa-crown"></i>
                                <span>الأكثر مبيعاً</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="offer-content">
                        <div class="offer-badge">
                            🔥 عرض خاص محدود - فقط للمشتركين الجدد!
                        </div>

                        <h2 class="offer-title">كتاب "اصنع ثروتك الرقمية من الإنستجرام"</h2>
                        <p class="offer-subtitle">الدليل الشامل الوحيد الذي تحتاجه لبناء إمبراطوريتك الرقمية</p>

                        <div class="book-features">
                            <div class="feature-highlight">
                                <i class="fas fa-book-open"></i>
                                <div>
                                    <h4>250+ صفحة من المحتوى الحصري</h4>
                                    <p>استراتيجيات متقدمة لم تُكشف من قبل</p>
                                </div>
                            </div>
                            <div class="feature-highlight">
                                <i class="fas fa-video"></i>
                                <div>
                                    <h4>12 فيديو تدريبي حصري</h4>
                                    <p>شرح عملي خطوة بخطوة</p>
                                </div>
                            </div>
                            <div class="feature-highlight">
                                <i class="fas fa-tools"></i>
                                <div>
                                    <h4>50+ أداة وتطبيق مجاني</h4>
                                    <p>كل ما تحتاجه لبدء رحلتك</p>
                                </div>
                            </div>
                            <div class="feature-highlight">
                                <i class="fas fa-users"></i>
                                <div>
                                    <h4>دخول لمجتمع VIP</h4>
                                    <p>شبكة حصرية من رواد الأعمال</p>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing -->
                        <div class="pricing-section">
                            <div class="price-comparison">
                                <div class="original-price">
                                    <span class="price-label">السعر العادي:</span>
                                    <span class="old-price">$197</span>
                                </div>
                                <div class="special-price">
                                    <span class="price-label">سعرك الخاص اليوم:</span>
                                    <span class="current-price">$97</span>
                                    <span class="savings">وفّر $100!</span>
                                </div>
                            </div>

                            <div class="urgency-timer">
                                <i class="fas fa-clock text-danger"></i>
                                <span>هذا العرض ينتهي خلال: <strong id="countdown">23:59:45</strong></span>
                            </div>
                        </div>

                        <!-- PayPal Payment Button -->
                        <div class="payment-section">
                            <div id="paypal-button-container" class="paypal-container"></div>

                            <div class="payment-security">
                                <div class="security-badges">
                                    <i class="fab fa-paypal"></i>
                                    <i class="fas fa-shield-alt"></i>
                                    <i class="fas fa-lock"></i>
                                </div>
                                <p>دفع آمن 100% محمي بواسطة PayPal</p>
                            </div>

                            <div class="guarantee-badge">
                                <i class="fas fa-medal"></i>
                                <div>
                                    <strong>ضمان استرداد الأموال لمدة 30 يوم</strong>
                                    <p>إذا لم تحقق النتائج المطلوبة، سنعيد لك أموالك كاملة</p>
                                </div>
                            </div>
                        </div>

                        <!-- Social Proof -->
                        <div class="book-testimonials">
                            <div class="testimonial-quick">
                                <div class="testimonial-avatar">
                                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIHZpZXdCb3g9IjAgMCA1MCA1MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjUiIGN5PSIyNSIgcj0iMjUiIGZpbGw9IiNGRkQ3MDAiLz4KPHRleHQgeD0iMjUiIHk9IjMwIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjMDAwIiBmb250LXNpemU9IjE4Ij7YudmF2YrZhDwvdGV4dD4KPC9zdmc+" alt="عميل">
                                </div>
                                <div class="testimonial-text">
                                    <p>"حققت 8,000$ في أول شهر من تطبيق استراتيجيات الكتاب!"</p>
                                    <span>- أحمد المحمد</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="features-section" id="features">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 style="font-size: 3rem; font-weight: 800; color: var(--text-dark); margin-bottom: 1rem;">
                    لماذا يختارنا أكثر من <span style="color: var(--accent-orange);">15,000</span> رائد أعمال؟
                </h2>
                <p style="font-size: 1.3rem; color: var(--text-light); max-width: 600px; margin: 0 auto;">
                    نقدم لك أفضل الاستراتيجيات والأدوات لتحقيق النجاح المالي من خلال وسائل التواصل الاجتماعي
                </p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4 style="color: var(--text-dark); margin-bottom: 1rem;">استراتيجيات مجربة ومضمونة</h4>
                        <p style="color: var(--text-light);">
                            خطط عمل مدروسة بناءً على تجارب حقيقية لأشخاص حققوا أرباح تزيد عن 50,000 دولار من انستجرام
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 style="color: var(--text-dark); margin-bottom: 1rem;">مجتمع داعم من الخبراء</h4>
                        <p style="color: var(--text-light);">
                            انضم لمجتمع من أكثر من 15,000 رائد أعمال ناجح يشاركون خبراتهم ويدعمون بعضهم البعض
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h4 style="color: var(--text-dark); margin-bottom: 1rem;">نتائج سريعة ومضمونة</h4>
                        <p style="color: var(--text-light);">
                            اتبع خطواتنا وابدأ في تحقيق أول دولاراتك خلال 30 يوم أو أقل. نضمن لك النتائج!
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h4 style="color: var(--text-dark); margin-bottom: 1rem;">تطوير المهارات الرقمية</h4>
                        <p style="color: var(--text-light);">
                            تعلم أحدث تقنيات التسويق الرقمي والذكاء الاصطناعي لزيادة أرباحك بشكل تلقائي
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4 style="color: var(--text-dark); margin-bottom: 1rem;">العمل من أي مكان</h4>
                        <p style="color: var(--text-light);">
                            كل ما تحتاجه هو هاتفك الذكي! ابدأ عملك الرقمي من المنزل أو أثناء السفر
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-infinity"></i>
                        </div>
                        <h4 style="color: var(--text-dark); margin-bottom: 1rem;">دخل سلبي مستمر</h4>
                        <p style="color: var(--text-light);">
                            ابني نظام يحقق لك المال حتى أثناء نومك. دخل سلبي يزيد مع الوقت دون جهد إضافي
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="learn-section">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 style="font-size: 3rem; font-weight: 800; margin-bottom: 1rem; color: white;">
                    ماذا ستتعلم في خارطة الطريق؟
                </h2>
                <p style="font-size: 1.3rem; color: #BDC3C7; max-width: 700px; margin: 0 auto;">
                    دليل شامل من 50+ صفحة يحتوي على كل ما تحتاجه لبناء إمبراطوريتك الرقمية
                </p>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="learn-item slide-in-left">
                        <div class="learn-number">1</div>
                        <div>
                            <h5 style="color: var(--primary-gold); margin-bottom: 0.5rem;">أسرار اختيار النيتش المربح</h5>
                            <p style="margin: 0; color: #BDC3C7;">اكتشف المجالات الأكثر ربحية والأقل منافسة في السوق العربي</p>
                        </div>
                    </div>
                    <div class="learn-item slide-in-left">
                        <div class="learn-number">2</div>
                        <div>
                            <h5 style="color: var(--primary-gold); margin-bottom: 0.5rem;">استراتيجيات المحتوى الفيرالي</h5>
                            <p style="margin: 0; color: #BDC3C7;">تعلم كيفية إنشاء محتوى يحصل على ملايين المشاهدات ويجذب العملاء</p>
                        </div>
                    </div>
                    <div class="learn-item slide-in-left">
                        <div class="learn-number">3</div>
                        <div>
                            <h5 style="color: var(--primary-gold); margin-bottom: 0.5rem;">قوة التسويق بالعمولة</h5>
                            <p style="margin: 0; color: #BDC3C7;">احصل على عمولات تصل إلى 70% من بيع منتجات الآخرين دون استثمار</p>
                        </div>
                    </div>
                    <div class="learn-item slide-in-left">
                        <div class="learn-number">4</div>
                        <div>
                            <h5 style="color: var(--primary-gold); margin-bottom: 0.5rem;">بناء علامة تجارية قوية</h5>
                            <p style="margin: 0; color: #BDC3C7;">اصنع هوية بصرية جذابة تميزك عن المنافسين وتجذب العملاء</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="learn-item slide-in-right">
                        <div class="learn-number">5</div>
                        <div>
                            <h5 style="color: var(--primary-gold); margin-bottom: 0.5rem;">أتمتة المبيعات والأرباح</h5>
                            <p style="margin: 0; color: #BDC3C7;">استخدم أدوات الذكاء الاصطناعي لأتمتة عملية البيع والمتابعة</p>
                        </div>
                    </div>
                    <div class="learn-item slide-in-right">
                        <div class="learn-number">6</div>
                        <div>
                            <h5 style="color: var(--primary-gold); margin-bottom: 0.5rem;">تحليل البيانات والنمو</h5>
                            <p style="margin: 0; color: #BDC3C7;">تعلم قراءة الإحصائيات وتحسين أداءك لزيادة الأرباح باستمرار</p>
                        </div>
                    </div>
                    <div class="learn-item slide-in-right">
                        <div class="learn-number">7</div>
                        <div>
                            <h5 style="color: var(--primary-gold); margin-bottom: 0.5rem;">قصص نجاح حقيقية</h5>
                            <p style="margin: 0; color: #BDC3C7;">تعلم من تجارب 50+ شخص حققوا دخل 6 أرقام من انستجرام</p>
                        </div>
                    </div>
                    <div class="learn-item slide-in-right">
                        <div class="learn-number">8</div>
                        <div>
                            <h5 style="color: var(--primary-gold); margin-bottom: 0.5rem;">خطة العمل لـ 90 يوم</h5>
                            <p style="margin: 0; color: #BDC3C7;">خطة مفصلة خطوة بخطوة لتحقيق أول 10,000 دولار</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- Success Stories Enhanced -->
    <section class="success-stories-section" data-aos="fade-up">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title gradient-text" data-aos="zoom-in">
                    قصص نجاح ملهمة من طلابنا
                </h2>
                <p class="section-subtitle" data-aos="fade-up" data-aos-delay="200">
                    أشخاص عاديون حققوا نتائج استثنائية
                </p>
            </div>

            <div class="row">
                <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
                    <div class="success-story-card glass-effect">
                        <div class="story-header">
                            <div class="story-avatar">
                                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTUwIiBoZWlnaHQ9IjE1MCIgdmlld0JveD0iMCAwIDE1MCAxNTAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxjaXJjbGUgY3g9Ijc1IiBjeT0iNzUiIHI9Ijc1IiBmaWxsPSIjRkZENzAwIi8+Cjx0ZXh0IHg9Ijc1IiB5PSI4NSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZmlsbD0iIzAwMCIgZm9udC1zaXplPSIyMCI+2YXYrdmF2K88L3RleHQ+Cjwvc3ZnPg==" alt="محمد العتيبي">
                            </div>
                            <div class="story-info">
                                <h4>محمد العتيبي</h4>
                                <span>مهندس برمجيات من الرياض</span>
                                <div class="story-stats">
                                    <span class="stat"><i class="fas fa-calendar"></i>3 أشهر</span>
                                    <span class="stat"><i class="fas fa-dollar-sign"></i>$15,000</span>
                                </div>
                            </div>
                        </div>
                        <div class="story-content">
                            <p>"كنت أعمل في وظيفة تقليدية براتب 8000 ريال. اليوم أحقق أكثر من 15,000 دولار شهرياً من انستجرام. خارطة الطريق غيرت حياتي تماماً!"</p>
                            <div class="story-achievements">
                                <div class="achievement">
                                    <i class="fas fa-users"></i>
                                    <span>250K متابع</span>
                                </div>
                                <div class="achievement">
                                    <i class="fas fa-chart-line"></i>
                                    <span>زيادة 1200%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="success-story-card glass-effect">
                        <div class="story-header">
                            <div class="story-avatar">
                                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTUwIiBoZWlnaHQ9IjE1MCIgdmlld0JveD0iMCAwIDE1MCAxNTAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxjaXJjbGUgY3g9Ijc1IiBjeT0iNzUiIHI9Ijc1IiBmaWxsPSIjMjdBRTYwIi8+Cjx0ZXh0IHg9Ijc1IiB5PSI4NSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZmlsbD0iI0ZGRiIgZm9udC1zaXplPSIyMCI+2YbZiNix2Kc8L3RleHQ+Cjwvc3ZnPg==" alt="نورا المالكي">
                            </div>
                            <div class="story-info">
                                <h4>نورا المالكي</h4>
                                <span>أم وربة منزل من جدة</span>
                                <div class="story-stats">
                                    <span class="stat"><i class="fas fa-calendar"></i>6 أشهر</span>
                                    <span class="stat"><i class="fas fa-dollar-sign"></i>$8,500</span>
                                </div>
                            </div>
                        </div>
                        <div class="story-content">
                            <p>"بدأت من المنزل بدون خبرة سابقة. الآن لدي عملي الخاص وأحقق دخل يفوق راتب زوجي. أصبحت مستقلة مالياً بفضل انستجرام!"</p>
                            <div class="story-achievements">
                                <div class="achievement">
                                    <i class="fas fa-home"></i>
                                    <span>عمل من المنزل</span>
                                </div>
                                <div class="achievement">
                                    <i class="fas fa-trophy"></i>
                                    <span>استقلال مالي</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="mini-success-card glass-effect">
                        <div class="mini-avatar">
                            <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHZpZXdCb3g9IjAgMCA4MCA4MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iNDAiIGN5PSI0MCIgcj0iNDAiIGZpbGw9IiMzQjgyRjYiLz4KPHRleHQgeD0iNDAiIHk9IjQ1IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjRkZGIiBmb250LXNpemU9IjE2Ij7Yp9it2YXYrzwvdGV4dD4KPC9zdmc+" alt="أحمد">
                        </div>
                        <div class="mini-content">
                            <h5>أحمد الشمري</h5>
                            <p>"$5,000 في أول شهر!"</p>
                            <div class="mini-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="mini-success-card glass-effect">
                        <div class="mini-avatar">
                            <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHZpZXdCb3g9IjAgMCA4MCA4MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iNDAiIGN5PSI0MCIgcj0iNDAiIGZpbGw9IiNFNjdFMjIiLz4KPHRleHQgeD0iNDAiIHk9IjQ1IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjRkZGIiBmb250LXNpemU9IjE2Ij7Ys9in2LHYqTwvdGV4dD4KPC9zdmc+" alt="سارة">
                        </div>
                        <div class="mini-content">
                            <h5>سارة القحطاني</h5>
                            <p>"تركت وظيفتي بعد 4 أشهر"</p>
                            <div class="mini-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="mini-success-card glass-effect">
                        <div class="mini-avatar">
                            <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHZpZXdCb3g9IjAgMCA4MCA4MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iNDAiIGN5PSI0MCIgcj0iNDAiIGZpbGw9IiM2QzVDRTciLz4KPHRleHQgeD0iNDAiIHk9IjQ1IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSIjRkZGIiBmb250LXNpemU9IjE2Ij7YrtmE2K/YtDwvdGV4dD4KPC9zdmc+" alt="خالد">
                        </div>
                        <div class="mini-content">
                            <h5>خالد الدوسري</h5>
                            <p>"من 0 إلى 100K متابع"</p>
                            <div class="mini-rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Proof Section -->
    <section class="social-proof" id="testimonials">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 style="font-size: 3rem; font-weight: 800; color: var(--text-dark); margin-bottom: 1rem;">
                    أرقام تتحدث عن نفسها
                </h2>
                <p style="font-size: 1.3rem; color: var(--text-light);">
                    إنجازات مجتمع أكاديمية الثراء حول العالم
                </p>
            </div>

            <div class="stats-container">
                <div class="stat-item fade-in">
                    <span class="stat-number">50K+</span>
                    <span class="stat-label">طالب نشط</span>
                </div>
                <div class="stat-item fade-in">
                    <span class="stat-number">$2.5M+</span>
                    <span class="stat-label">إجمالي الأرباح المحققة</span>
                </div>
                <div class="stat-item fade-in">
                    <span class="stat-number">5000+</span>
                    <span class="stat-label">قصة نجاح موثقة</span>
                </div>
                <div class="stat-item fade-in">
                    <span class="stat-number">99%</span>
                    <span class="stat-label">معدل الرضا</span>
                </div>
            </div>
        </div>
    </section>



    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 style="font-size: 3rem; font-weight: 800; color: var(--text-dark); margin-bottom: 1rem;">
                    الأسئلة الشائعة
                </h2>
                <p style="font-size: 1.3rem; color: var(--text-light);">
                    إجابات على أهم الأسئلة التي قد تدور في ذهنك
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="faq-item fade-in">
                        <div class="faq-question">
                            هل هذا المحتوى مناسب للمبتدئين؟
                        </div>
                        <div class="faq-answer">
                            <p>نعم تماماً! خارطة الطريق مصممة خصيصاً للمبتدئين. نبدأ معك من الصفر وحتى تحقيق أول أرباحك.</p>
                        </div>
                    </div>

                    <div class="faq-item fade-in">
                        <div class="faq-question">
                            كم من الوقت أحتاج لتحقيق النتائج؟
                        </div>
                        <div class="faq-answer">
                            <p>معظم طلابنا يحققون أول أرباحهم خلال 30-60 يوم من تطبيق الاستراتيجيات. النتائج تعتمد على مدى التزامك وتطبيقك للخطوات.</p>
                        </div>
                    </div>

                    <div class="faq-item fade-in">
                        <div class="faq-question">
                            هل أحتاج رأس مال كبير للبدء؟
                        </div>
                        <div class="faq-answer">
                            <p>لا على الإطلاق! يمكنك البدء بـ 0 دولار. خارطة الطريق تركز على الاستراتيجيات المجانية والتسويق بالعمولة.</p>
                        </div>
                    </div>

                    <div class="faq-item fade-in">
                        <div class="faq-question">
                            هل يعمل هذا في الدول العربية؟
                        </div>
                        <div class="faq-answer">
                            <p>نعم! المحتوى مخصص للسوق العربي ونحن لدينا طلاب ناجحين في جميع الدول العربية من المحيط إلى الخليج.</p>
                        </div>
                    </div>

                    <div class="faq-item fade-in">
                        <div class="faq-question">
                            هل سأحصل على الدعم بعد التحميل؟
                        </div>
                        <div class="faq-answer">
                            <p>بالطبع! ستنضم لمجتمعنا الخاص على تيليجرام حيث يمكنك طرح أسئلتك والحصول على الدعم من الفريق والأعضاء.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-section">
                        <div class="footer-logo">
                            <img src="{{ asset('images/logo.png') }}" alt="أكاديمية الثراء">
                            <span>أكاديمية الثراء</span>
                        </div>
                        <p style="color: #BDC3C7; line-height: 1.7;">
                            رائدة في تعليم الثراء الرقمي والتسويق الإلكتروني في الوطن العربي.
                            نساعدك على تحقيق الحرية المالية من خلال وسائل التواصل الاجتماعي.
                        </p>
                        <div class="social-links">
                            <a href="#" class="social-link">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-facebook"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="#" class="social-link">
                                <i class="fab fa-telegram"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="footer-section">
                        <h5 style="color: var(--primary-gold); margin-bottom: 1.5rem; font-weight: 700;">روابط سريعة</h5>
                        <ul class="footer-links">
                            <li><a href="#home">الرئيسية</a></li>
                            <li><a href="#features">المميزات</a></li>
                            <li><a href="#testimonials">آراء العملاء</a></li>
                            <li><a href="#contact">تواصل معنا</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-section">
                        <h5 style="color: var(--primary-gold); margin-bottom: 1.5rem; font-weight: 700;">خدماتنا</h5>
                        <ul class="footer-links">
                            <li><a href="#">التسويق بالعمولة</a></li>
                            <li><a href="#">إدارة حسابات انستجرام</a></li>
                            <li><a href="#">استشارات التسويق الرقمي</a></li>
                            <li><a href="#">دورات الثراء الرقمي</a></li>
                            <li><a href="#">مجتمع رواد الأعمال</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-section">
                        <h5 style="color: var(--primary-gold); margin-bottom: 1.5rem; font-weight: 700;">تواصل معنا</h5>
                        <div style="color: #BDC3C7;">
                            <div style="margin-bottom: 1rem;">
                                <i class="fas fa-envelope" style="color: var(--primary-gold); margin-left: 10px;"></i>
                                <span>info@wealth-academy.com</span>
                            </div>
                            <div style="margin-bottom: 1rem;">
                                <i class="fas fa-phone" style="color: var(--primary-gold); margin-left: 10px;"></i>
                                <span>+966 50 123 4567</span>
                            </div>
                            <div style="margin-bottom: 1rem;">
                                <i class="fas fa-map-marker-alt" style="color: var(--primary-gold); margin-left: 10px;"></i>
                                <span>الرياض، المملكة العربية السعودية</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 أكاديمية الثراء. جميع الحقوق محفوظة. |
                <a href="#" style="color: var(--primary-gold);">سياسة الخصوصية</a> |
                <a href="#" style="color: var(--primary-gold);">شروط الاستخدام</a></p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top" aria-label="العودة للأعلى">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Enhanced CSS for Back to Top -->
    <style>
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--bg-gold);
            color: var(--primary-dark);
            border: none;
            border-radius: var(--radius-full);
            font-size: 1.2rem;
            cursor: pointer;
            transition: var(--transition-normal);
            box-shadow: var(--shadow-gold);
            z-index: var(--z-fixed);
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .back-to-top:hover {
            background: var(--dark-gold);
            transform: translateY(-3px) scale(1.1);
            box-shadow: var(--shadow-strong);
        }

        .back-to-top:active {
            transform: translateY(-1px) scale(1.05);
        }

        @media (max-width: 768px) {
            .back-to-top {
                bottom: 20px;
                right: 20px;
                width: 45px;
                height: 45px;
            }
        }
    </style>

    <!-- Bootstrap JS with fallback -->
    <script>
    (function() {
        var script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js';
        script.onerror = function() {
            console.log('Bootstrap JS failed to load from CDN');
        };
        document.head.appendChild(script);
    })();
    </script>

    <!-- AOS Animation Library with fallback -->
    <script>
    (function() {
        var script = document.createElement('script');
        script.src = 'https://unpkg.com/aos@2.3.1/dist/aos.js';
        script.onerror = function() {
            // Create minimal AOS fallback
            window.AOS = {
                init: function() {},
                refresh: function() {}
            };
        };
        document.head.appendChild(script);
    })();
    </script>

    <!-- Particles.js Library with fallback -->
    <script>
    (function() {
        var script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js';
        script.onerror = function() {
            // Create minimal particles fallback
            window.particlesJS = function() {
                console.log('Particles.js not available - working offline');
            };
        };
        document.head.appendChild(script);
    })();
    </script>

    <!-- PayPal SDK with fallback -->
    <script>
    (function() {
        // Only load PayPal in production with valid client ID
        const paypalClientId = 'sandbox'; // Replace with actual client ID in production
        if (paypalClientId && paypalClientId !== 'YOUR_PAYPAL_CLIENT_ID') {
            var script = document.createElement('script');
            script.src = `https://www.paypal.com/sdk/js?client-id=${paypalClientId}&currency=USD`;
            script.onerror = function() {
                console.log('PayPal SDK failed to load - creating fallback');
                // Create minimal PayPal fallback
                window.paypal = {
                    Buttons: function() {
                        return {
                            render: function() {
                                console.log('PayPal SDK not available - working offline');
                                return Promise.resolve();
                            }
                        };
                    }
                };
            };
            document.head.appendChild(script);
        } else {
            // Create fallback when no valid client ID
            window.paypal = {
                Buttons: function() {
                    return {
                        render: function() {
                            console.log('PayPal client ID not configured - using fallback');
                            return Promise.resolve();
                        }
                    };
                }
            };
        }
    })();
    </script>

    <!-- Enhanced App JavaScript -->
    <script src="{{ asset('js/app-enhanced-new.js') }}"></script>

    <script>
        // Global error handling
        window.addEventListener('error', function(e) {
            if (e.message.includes('Could not establish connection')) {
                // Suppress browser extension errors
                e.preventDefault();
                return false;
            }
        });

        // Suppress unhandled promise rejection errors from extensions
        window.addEventListener('unhandledrejection', function(e) {
            if (e.reason && e.reason.message && e.reason.message.includes('Could not establish connection')) {
                e.preventDefault();
                return false;
            }
        });

        // Initialize with error handling
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize AOS with error handling
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 800,
                    offset: 100,
                    once: true,
                    easing: 'ease-out-cubic'
                });
            } else {
                console.log('AOS animations not available - working offline');
            }

            // Initialize PayPal with error handling
            if (typeof paypal !== 'undefined') {
                try {
                    paypal.Buttons({
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: '97.00'
                        },
                        description: 'كتاب اصنع ثروتك الرقمية من الإنستجرام'
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    // إرسال معلومات الدفع للخادم
                    fetch('{{ route("process.payment") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            order_id: data.orderID,
                            payer_email: details.payer.email_address,
                            payer_name: details.payer.name.given_name + ' ' + details.payer.name.surname,
                            amount: details.purchase_units[0].amount.value
                        })
                    }).then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // إظهار رسالة نجاح
                            showPurchaseSuccess();
                            // توجيه إلى صفحة التحميل
                            setTimeout(() => {
                                window.location.href = '{{ url("/") }}';
                            }, 3000);
                        }
                    });
                });
            },
            onError: function(err) {
                console.error('PayPal Error:', err);
                alert('حدث خطأ أثناء معالجة الدفع. يرجى المحاولة مرة أخرى.');
            }
        }).render('#paypal-button-container');
                } catch (error) {
                    console.log('PayPal buttons could not be rendered - working offline');
                    // Hide PayPal container if PayPal is not available
                    const paypalContainer = document.getElementById('paypal-button-container');
                    if (paypalContainer) {
                        paypalContainer.style.display = 'none';
                    }
                }
            } else {
                console.log('PayPal SDK not available - working offline');
                // Hide PayPal container if PayPal is not available
                const paypalContainer = document.getElementById('paypal-button-container');
                if (paypalContainer) {
                    paypalContainer.style.display = 'none';
                }
            }
        });

        // Countdown Timer
        function startCountdown() {
            const countdownElement = document.getElementById('countdown');
            let timeLeft = 24 * 60 * 60 - 1; // 23:59:59

            const timer = setInterval(() => {
                const hours = Math.floor(timeLeft / 3600);
                const minutes = Math.floor((timeLeft % 3600) / 60);
                const seconds = timeLeft % 60;

                countdownElement.textContent =
                    `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                timeLeft--;

                if (timeLeft < 0) {
                    clearInterval(timer);
                    countdownElement.textContent = "انتهى العرض!";
                }
            }, 1000);
        }

        // Start countdown
        startCountdown();

        // Show purchase success
        function showPurchaseSuccess() {
            const successHTML = `
                <div class="purchase-success" style="
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    background: linear-gradient(45deg, #27AE60, #2ECC71);
                    color: white;
                    padding: 3rem;
                    border-radius: 20px;
                    text-align: center;
                    z-index: 9999;
                    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                ">
                    <i class="fas fa-check-circle" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                    <h3>تم الدفع بنجاح! 🎉</h3>
                    <p>جاري توجيهك لصفحة تحميل الكتاب...</p>
                </div>
            `;

            document.body.insertAdjacentHTML('beforeend', successHTML);
        }

        // Initialize Particles.js with error handling
        if (typeof particlesJS !== 'undefined') {
            particlesJS('particles-js', {
            particles: {
                number: {
                    value: 50,
                    density: {
                        enable: true,
                        value_area: 800
                    }
                },
                color: {
                    value: "#FFD700"
                },
                shape: {
                    type: "circle",
                    stroke: {
                        width: 0,
                        color: "#000000"
                    }
                },
                opacity: {
                    value: 0.3,
                    random: true,
                    anim: {
                        enable: true,
                        speed: 1,
                        opacity_min: 0.1,
                        sync: false
                    }
                },
                size: {
                    value: 3,
                    random: true,
                    anim: {
                        enable: true,
                        speed: 2,
                        size_min: 0.1,
                        sync: false
                    }
                },
                line_linked: {
                    enable: true,
                    distance: 150,
                    color: "#FFD700",
                    opacity: 0.2,
                    width: 1
                },
                move: {
                    enable: true,
                    speed: 1,
                    direction: "none",
                    random: false,
                    straight: false,
                    out_mode: "out",
                    bounce: false,
                    attract: {
                        enable: false,
                        rotateX: 600,
                        rotateY: 1200
                    }
                }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: {
                        enable: true,
                        mode: "repulse"
                    },
                    onclick: {
                        enable: true,
                        mode: "push"
                    },
                    resize: true
                },
                modes: {
                    grab: {
                        distance: 140,
                        line_linked: {
                            opacity: 1
                        }
                    },
                    bubble: {
                        distance: 400,
                        size: 40,
                        duration: 2,
                        opacity: 8,
                        speed: 3
                    },
                    repulse: {
                        distance: 100,
                        duration: 0.4
                    },
                    push: {
                        particles_nb: 4
                    },
                    remove: {
                        particles_nb: 2
                    }
                }
            },
            retina_detect: true
        });
        } else {
            console.log('Particles.js not available - working offline');
            // Hide particles container if particles.js is not available
            const particlesContainer = document.getElementById('particles-js');
            if (particlesContainer) {
                particlesContainer.style.display = 'none';
            }
        }

        // Header Scroll Effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Enhanced Form Submission
        document.getElementById('subscribeForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const email = formData.get('email');

            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري الإرسال...';
            submitBtn.disabled = true;

            // Send AJAX request
            fetch('{{ route("subscribe") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Hide form and show success message
                    this.style.display = 'none';
                    document.getElementById('successMessage').style.display = 'block';

                    // Scroll to book offer after 3 seconds
                    setTimeout(() => {
                        document.getElementById('book-offer').scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }, 3000);

                    // Fire confetti effect
                    fireConfetti();

                } else {
                    alert('حدث خطأ، يرجى المحاولة مرة أخرى');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ، يرجى المحاولة مرة أخرى');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });

        // FAQ Toggle
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', function() {
                const faqItem = this.parentElement;
                const isActive = faqItem.classList.contains('active');

                // Close all FAQ items
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });

                // Open clicked item if it wasn't active
                if (!isActive) {
                    faqItem.classList.add('active');
                }
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const headerHeight = document.getElementById('header').offsetHeight;
                    const targetPosition = target.offsetTop - headerHeight - 20;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Scroll Animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        // Observe all animated elements
        document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right').forEach(el => {
            observer.observe(el);
        });

        // Parallax effect for floating elements
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.floating-elements');
            if (parallax) {
                const speed = scrolled * 0.2;
                parallax.style.transform = `translateY(${speed}px)`;
            }
        });

        // Confetti Animation for Success
        function fireConfetti() {
            // Create confetti elements
            for (let i = 0; i < 50; i++) {
                createConfettiPiece();
            }
        }

        function createConfettiPiece() {
            const confetti = document.createElement('div');
            confetti.style.position = 'fixed';
            confetti.style.width = '10px';
            confetti.style.height = '10px';
            confetti.style.backgroundColor = ['#FFD700', '#FF6B6B', '#4ECDC4', '#45B7D1'][Math.floor(Math.random() * 4)];
            confetti.style.left = Math.random() * 100 + 'vw';
            confetti.style.animationDuration = Math.random() * 2 + 3 + 's';
            confetti.style.opacity = Math.random();
            confetti.style.borderRadius = '50%';
            confetti.style.pointerEvents = 'none';
            confetti.style.zIndex = '9999';

            confetti.style.animation = 'confettiFall 4s linear forwards';

            document.body.appendChild(confetti);

            setTimeout(() => {
                confetti.remove();
            }, 4000);
        }

        // Add confetti animation keyframes
        const confettiStyle = document.createElement('style');
        confettiStyle.textContent = `
            @keyframes confettiFall {
                0% {
                    transform: translateY(-100vh) rotate(0deg);
                }
                100% {
                    transform: translateY(100vh) rotate(720deg);
                }
            }
        `;
        document.head.appendChild(confettiStyle);

        // Count up animation for stats
        function animateCountUp(element, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current) + (element.textContent.includes('K') ? 'K' :
                                     element.textContent.includes('M') ? 'M' :
                                     element.textContent.includes('%') ? '%' :
                                     element.textContent.includes('$') ? '' : '');
            }, 20);
        }

        // Trigger count up when stats section is visible
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statNumbers = entry.target.querySelectorAll('.stat-number');
                    statNumbers.forEach(statNumber => {
                        const text = statNumber.textContent;
                        let target = parseFloat(text);

                        if (text.includes('K')) target *= 1000;
                        if (text.includes('M')) target *= 1000000;

                        animateCountUp(statNumber, target);
                    });
                    statsObserver.unobserve(entry.target);
                }
            });
        });

        const statsSection = document.querySelector('.social-proof');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }

        // Add hover effects for feature cards
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Add typing effect for hero title
        function typeWriter(element, text, speed = 100) {
            let i = 0;
            element.innerHTML = '';

            function type() {
                if (i < text.length) {
                    element.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(type, speed);
                }
            }

            type();
        }

        // Initialize typing effect after page load
        setTimeout(() => {
            const heroTitle = document.querySelector('.hero-title');
            if (heroTitle) {
                const titleText = heroTitle.textContent;
                typeWriter(heroTitle, titleText, 80);
            }
        }, 1500);

        // Back to Top Button Functionality
        const backToTopButton = document.getElementById('backToTop');

        // Show/hide button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('show');
            } else {
                backToTopButton.classList.remove('show');
            }
        });

        // Smooth scroll to top when clicked
        backToTopButton.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Enhanced scroll animations
        function isElementInViewport(el) {
            const rect = el.getBoundingClientRect();
            return (
                rect.top >= 0 &&
                rect.left >= 0 &&
                rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
                rect.right <= (window.innerWidth || document.documentElement.clientWidth)
            );
        }

        // Add scroll animations to elements
        function animateOnScroll() {
            const elements = document.querySelectorAll('.fade-in:not(.animated)');
            elements.forEach(element => {
                if (isElementInViewport(element)) {
                    element.classList.add('animated');
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }
            });
        }

        // Initialize fade-in elements
        document.querySelectorAll('.fade-in').forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            element.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        });

        // Run animation check on scroll
        window.addEventListener('scroll', animateOnScroll);
        // Run on load
        window.addEventListener('load', animateOnScroll);

        // Enhanced Micro-interactions
        document.querySelectorAll('.btn-primary, .btn-cta, .btn-get-gift').forEach(button => {
            button.addEventListener('mousedown', function() {
                this.style.transform = 'scale(0.95)';
            });

            button.addEventListener('mouseup', function() {
                this.style.transform = '';
            });

            button.addEventListener('mouseleave', function() {
                this.style.transform = '';
            });
        });

        // Add ripple effect to buttons
        document.querySelectorAll('.btn-primary, .btn-cta, .btn-get-gift').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;

                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');

                this.appendChild(ripple);

                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add CSS for ripple effect
        const rippleCSS = `
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.6);
                transform: scale(0);
                animation: ripple 0.6s linear;
                pointer-events: none;
            }

            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;

        const rippleStyle = document.createElement('style');
        rippleStyle.textContent = rippleCSS;
        document.head.appendChild(rippleStyle);

    </script>
</body>
</html>

