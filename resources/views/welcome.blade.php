<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InvestorOS | Investorga Kunlik Vosita</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --secondary: #8b5cf6;
            --bg-dark: #0f172a;
            --bg-card: #1e293b;
            --bg-card-light: #334155;
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --border: #475569;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --accent: #06b6d4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .welcome-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Styles */
        .header {
            background-color: rgba(30, 41, 59, 0.9);
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-icon {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-text {
            font-size: 1.75rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
        }

        .nav-links a {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: var(--text-primary);
        }

        .auth-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--text-primary);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background-color: var(--bg-card-light);
            transform: translateY(-2px);
        }

        .btn-accent {
            background-color: var(--accent);
            color: white;
        }

        .btn-accent:hover {
            background-color: #0891b2;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
        }

        /* Hero Section */
        .hero {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 6rem 2rem;
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
            z-index: -1;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.25rem;
            color: var(--text-secondary);
            margin-bottom: 2.5rem;
            max-width: 700px;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .hero-stats {
            display: flex;
            gap: 3rem;
            margin-top: 2rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .hero-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            width: 100%;
            margin-top: 4rem;
        }

        .feature-card {
            background-color: var(--bg-card);
            border-radius: 12px;
            padding: 2rem;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .feature-description {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
        }

        .feature-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: gap 0.2s ease;
        }

        .feature-link:hover {
            gap: 0.75rem;
        }

        /* Demo Section */
        .demo-section {
            padding: 6rem 2rem;
            background-color: var(--bg-card);
            position: relative;
        }

        .demo-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            text-align: center;
            color: var(--text-secondary);
            font-size: 1.2rem;
            margin-bottom: 4rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .demo-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .demo-text {
            padding-right: 2rem;
        }

        .demo-text h3 {
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
        }

        .demo-text p {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
        }

        .demo-features {
            list-style: none;
            margin-bottom: 2rem;
        }

        .demo-features li {
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .demo-features i {
            color: var(--success);
        }

        .demo-image {
            background: linear-gradient(135deg, var(--bg-card-light), var(--bg-dark));
            border-radius: 16px;
            padding: 2rem;
            border: 1px solid var(--border);
            height: 450px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        .demo-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(139, 92, 246, 0.1));
            z-index: 1;
        }

        .demo-placeholder {
            background-color: var(--bg-dark);
            border-radius: 12px;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            padding: 2rem;
            position: relative;
            z-index: 2;
        }

        .demo-placeholder i {
            font-size: 4rem;
            color: var(--primary);
        }

        .demo-tabs {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .demo-tab {
            padding: 0.75rem 1.5rem;
            background-color: var(--bg-card-light);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .demo-tab.active {
            background-color: var(--primary);
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 6rem 2rem;
        }

        .testimonials-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .testimonial-card {
            background-color: var(--bg-card);
            border-radius: 12px;
            padding: 2rem;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            color: var(--text-secondary);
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
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .author-info h4 {
            margin-bottom: 0.25rem;
        }

        .author-info p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* Pricing Section */
        .pricing-section {
            padding: 6rem 2rem;
            background-color: var(--bg-card);
        }

        .pricing-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .pricing-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .pricing-card {
            background-color: var(--bg-dark);
            border-radius: 16px;
            padding: 2.5rem;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
            position: relative;
        }

        .pricing-card.featured {
            border-color: var(--primary);
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.2);
        }

        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .pricing-card.featured:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .pricing-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .pricing-name {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .pricing-price {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .pricing-period {
            color: var(--text-secondary);
        }

        .pricing-features {
            list-style: none;
            margin-bottom: 2rem;
        }

        .pricing-features li {
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .pricing-features i {
            color: var(--success);
        }

        /* CTA Section */
        .cta-section {
            padding: 6rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(139, 92, 246, 0.1));
            z-index: -1;
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .cta-content h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .cta-content p {
            color: var(--text-secondary);
            font-size: 1.25rem;
            margin-bottom: 2.5rem;
        }

        /* Footer */
        .footer {
            background-color: var(--bg-card);
            padding: 4rem 2rem 2rem;
            border-top: 1px solid var(--border);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
        }

        .footer-column h3 {
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            color: var(--text-primary);
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--text-secondary);
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-links a {
            color: var(--text-secondary);
            font-size: 1.25rem;
            transition: color 0.2s ease;
        }

        .social-links a:hover {
            color: var(--text-primary);
        }

        /* Responsive Styles */
        @media (max-width: 1024px) {
            .nav-links {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero-buttons {
                flex-direction: column;
                width: 100%;
                max-width: 300px;
            }
            
            .hero-buttons .btn {
                width: 100%;
                justify-content: center;
            }
            
            .hero-stats {
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .demo-container {
                grid-template-columns: 1fr;
            }
            
            .demo-text {
                padding-right: 0;
            }
            
            .pricing-card.featured {
                transform: none;
            }
            
            .footer-bottom {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .auth-buttons {
                width: 100%;
                justify-content: center;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.8s ease;
        }

        .delay-1 {
            animation-delay: 0.2s;
        }

        .delay-2 {
            animation-delay: 0.4s;
        }

        .delay-3 {
            animation-delay: 0.6s;
        }

        /* Ripple effect styles */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.7);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
        }
        
        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        .btn {
            position: relative;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <!-- Header -->
        <header class="header">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="logo-text">InvestorOS</div>
            </div>
            <nav class="nav-links">
                <a href="#features">Imkoniyatlar</a>
                <a href="#demo">Qanday Ishlaydi</a>
                <a href="#pricing">Narxlar</a>
                <a href="#testimonials">Fikrlar</a>
            </nav>
            <div class="auth-buttons">
                <button class="btn btn-secondary"><a href="/login" style="color:grey; text-decoration:none;">Kirish</a></button>
                <button class="btn btn-primary"><a href="/register"  style="color:white; text-decoration:none;">Boshlash</a></button>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="hero">
            <h1 class="fade-in">Aqlli Investitsiya Qilish Uchun Kunlik Vositangiz</h1>
            <p class="fade-in delay-1">InvestorOS - bu bitimlarni kuzatish, due diligence, portfel boshqaruvi va professional tarmoq uchun barcha investitsiya vositalaringizni bitta kuchli platformada birlashtiradi.</p>
            <div class="hero-buttons fade-in delay-2">
                <button class="btn btn-primary">
                    <i class="fas fa-rocket"></i>
                    Bepul Sinovni Boshlash
                </button>
                <button class="btn btn-secondary">
                    <i class="fas fa-play-circle"></i>
                    Demoni Ko'rish
                </button>
                <button class="btn btn-accent">
                    <i class="fas fa-calendar"></i>
                    Demo Sifatida Ro'yxatdan O'tish
                </button>
            </div>
            <div class="hero-stats fade-in delay-3">
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Faol Investorlar</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">$2.5B+</div>
                    <div class="stat-label">Boshqariladigan Aktivlar</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1200+</div>
                    <div class="stat-label">Kuzatilayotgan Bitimlar</div>
                </div>
            </div>
            <div class="hero-features" id="features">
                <div class="feature-card fade-in delay-1">
                    <div class="feature-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 class="feature-title">Bitimlar Oqimi</h3>
                    <p class="feature-description">Investitsiya jarayoningizni bosqichma-bosqich kuzating. Loyihalarni turli bosqichlar bo'yicha guruhlang va ularning holatini real vaqt rejimida ko'ring.</p>
                    <a href="#" class="feature-link">
                        Batafsil <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="feature-card fade-in delay-2">
                    <div class="feature-icon">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <h3 class="feature-title">Due Diligence</h3>
                    <p class="feature-description">Barcha tadqiqotlar, qaydlar va hujjatlaringizni bitta joyda tashkil eting. Shablonlar va avtomatlashtirilgan hisobotlar bilan vaqtingizni tejang.</p>
                    <a href="#" class="feature-link">
                        Batafsil <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="feature-card fade-in delay-3">
                    <div class="feature-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3 class="feature-title">Portfel Boshqaruvi</h3>
                    <p class="feature-description">Investitsiya portfelingizning samaradorligini kuzating, asosiy ko'rsatkichlarni tahlil qiling va bir bosishda professional hisobotlar yarating.</p>
                    <a href="#" class="feature-link">
                        Batafsil <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Demo Section -->
        <section class="demo-section" id="demo">
            <h2 class="section-title">InvestorOS Qanday Ishlaydi</h2>
            <p class="section-subtitle">Platformamiz investitsiya jarayoningizni soddalashtirish va samaradorligini oshirish uchun qanday ishlashini ko'ring</p>
            <div class="demo-container">
                <div class="demo-text">
                    <h3>Investitsiya Jarayoningizni Takomillashtiring</h3>
                    <p>InvestorOS barcha investitsiya vositalaringizni bitta kuchli platformada birlashtiradi, vaqtingizni tejaydi va yaxshiroq qarorlar qabul qilishga yordam beradi.</p>
                    <ul class="demo-features">
                        <li><i class="fas fa-check-circle"></i> Markazlashtirilgan bitim kuzatish va boshqaruv</li>
                        <li><i class="fas fa-check-circle"></i> Avtomatlashtirilgan due diligence tekshiruv ro'yxatlari</li>
                        <li><i class="fas fa-check-circle"></i> Real vaqt portfel samaradorligi ko'rsatkichlari</li>
                        <li><i class="fas fa-check-circle"></i> Professional tarmoq vizualizatsiyasi</li>
                        <li><i class="fas fa-check-circle"></i> Bir bosishda hisobotlar va eksport qilish</li>
                    </ul>
                    <div class="demo-tabs">
                        <div class="demo-tab active">Dashboard</div>
                        <div class="demo-tab">Bitimlar Oqimi</div>
                        <div class="demo-tab">Portfel</div>
                    </div>
                </div>
                <div class="demo-image">
                    <div class="demo-placeholder">
                        <i class="fas fa-chart-line"></i>
                        <h3>InvestorOS Dashboard</h3>
                        <p>Asosiy ilova interfeysining interaktiv ko'rgazmasi</p>
                        <button class="btn btn-secondary">
                            <i class="fas fa-expand"></i>
                            To'liq Ko'rinish
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="testimonials-section" id="testimonials">
            <div class="testimonials-container">
                <h2 class="section-title">Investorlar Nima Deyishadi</h2>
                <p class="section-subtitle">Dunyo bo'ylab investorlar InvestorOS yordamida qanday yaxshiroq natijalarga erishayotganini biling</p>
                <div class="testimonials-grid">
                    <div class="testimonial-card fade-in">
                        <div class="testimonial-text">
                            "InvestorOS bizning bitim boshqaruv jarayonimizni butunlay o'zgartirdi. Endi biz loyihalarni ancha samarali kuzatishimiz va due diligence jarayonini 40% qisqartirishimiz mumkin."
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">AS</div>
                            <div class="author-info">
                                <h4>Akmal Saidov</h4>
                                <p>Vencha Capital, Boshqaruvchi Hamkor</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card fade-in delay-1">
                        <div class="testimonial-text">
                            "Portfelimni boshqarish va tahlil qilish usulim butunlay o'zgardi. InvestorOS yordamida men investitsiyalarimning samaradorligini real vaqt rejimida ko'rishim va ma'lumotlar asosida qarorlar qabul qilishim mumkin."
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">NZ</div>
                            <div class="author-info">
                                <h4>Nigora Zokirova</h4>
                                <p>Angel Investor</p>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card fade-in delay-2">
                        <div class="testimonial-text">
                            "Tarmoq vizualizatsiyasi xususiyati bizning professional aloqalarimizni yaxshiroq tushunishimizga yordam berdi. Bu bizga strategik hamkorliklar va yangi investitsiya imkoniyatlarini topishda katta yordam berdi."
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">RR</div>
                            <div class="author-info">
                                <h4>Rashid Rahimov</h4>
                                <p>TechVentures, Investment Director</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Section -->
        <section class="pricing-section" id="pricing">
            <div class="pricing-container">
                <h2 class="section-title">Oson Narxlar, Katta Qadriyat</h2>
                <p class="section-subtitle">Har qanday hajmdagi investor uchun mo'ljallangan narxlar</p>
                <div class="pricing-cards">
                    <div class="pricing-card fade-in">
                        <div class="pricing-header">
                            <h3 class="pricing-name">Starter</h3>
                            <div class="pricing-price">$49</div>
                            <div class="pricing-period">oyiga</div>
                        </div>
                        <ul class="pricing-features">
                            <li><i class="fas fa-check"></i> 10 tagacha faol bitim</li>
                            <li><i class="fas fa-check"></i> Asosiy due diligence vositalari</li>
                            <li><i class="fas fa-check"></i> 5 portfel kompaniyasi</li>
                            <li><i class="fas fa-check"></i> Standart hisobotlar</li>
                            <li><i class="fas fa-times"></i> Tarmoq vizualizatsiyasi</li>
                        </ul>
                        <button class="btn btn-secondary" style="width: 100%;">Boshlash</button>
                    </div>
                    <div class="pricing-card featured fade-in delay-1">
                        <div class="pricing-header">
                            <h3 class="pricing-name">Professional</h3>
                            <div class="pricing-price">$99</div>
                            <div class="pricing-period">oyiga</div>
                        </div>
                        <ul class="pricing-features">
                            <li><i class="fas fa-check"></i> Cheksiz faol bitimlar</li>
                            <li><i class="fas fa-check"></i> Kengaytirilgan due diligence vositalari</li>
                            <li><i class="fas fa-check"></i> Cheksiz portfel kompaniyalari</li>
                            <li><i class="fas fa-check"></i> Maxsus hisobotlar</li>
                            <li><i class="fas fa-check"></i> Tarmoq vizualizatsiyasi</li>
                        </ul>
                        <button class="btn btn-primary" style="width: 100%;">Boshlash</button>
                    </div>
                    <div class="pricing-card fade-in delay-2">
                        <div class="pricing-header">
                            <h3 class="pricing-name">Enterprise</h3>
                            <div class="pricing-price">$199</div>
                            <div class="pricing-period">oyiga</div>
                        </div>
                        <ul class="pricing-features">
                            <li><i class="fas fa-check"></i> Professional reja imkoniyatlari</li>
                            <li><i class="fas fa-check"></i> API kirish</li>
                            <li><i class="fas fa-check"></i> Shaffof portfel hisobotlari</li>
                            <li><i class="fas fa-check"></i> Kengaytirilgan tarmoq tahlili</li>
                            <li><i class="fas fa-check"></i> Shaxsiy qo'llab-quvvatlash</li>
                        </ul>
                        <button class="btn btn-secondary" style="width: 100%;">Aloqa</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="cta-content">
                <h2>Investitsiya Jarayoningizni O'zgartirishga Tayyormisiz?</h2>
                <p>Vaqtni tejash, tartibli bo'lish va ma'lumotlar asosida qarorlar qabul qilish uchun InvestorOS dan foydalanayotgan yuzlab investorlarga qo'shiling.</p>
                <button class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">
                    <i class="fas fa-rocket"></i>
                    Bepul Sinovni Boshlash
                </button>
                <p style="margin-top: 1rem; font-size: 0.9rem;">Kredit karta talab qilinmaydi • 14 kunlik bepul sinov</p>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>InvestorOS</h3>
                    <p style="color: var(--text-secondary);">Zamonaviy investorlar uchun kunlik vositangiz, ish jarayoningizni soddalashtirish va qarorlar qabul qilishni yaxshilash uchun mo'ljallangan.</p>
                </div>
                <div class="footer-column">
                    <h3>Mahsulot</h3>
                    <ul class="footer-links">
                                               <li><a href="#">Imkoniyatlar</a></li>
                        <li><a href="#">Narxlar</a></li>
                        <li><a href="#">Foydalanish Holatlari</a></li>
                        <li><a href="#">Demo</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Resurslar</h3>
                    <ul class="footer-links">
                        <li><a href="#">Hujjatlar</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Qo'llab-quvvatlash</a></li>
                        <li><a href="#">API</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Kompaniya</h3>
                    <ul class="footer-links">
                        <li><a href="#">Biz Haqimizda</a></li>
                        <li><a href="#">Karyera</a></li>
                        <li><a href="#">Aloqa</a></li>
                        <li><a href="#">Maxfiylik Siyosati</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <div>© 2023 InvestorOS. Barcha huquqlar himoyalangan.</div>
                <div class="social-links">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </footer>
    </div>

    <script>
        // Simple animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation class to elements when they come into view
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in');
                    }
                });
            }, observerOptions);

            // Observe elements that should animate on scroll
            const elementsToAnimate = document.querySelectorAll('.feature-card, .demo-text, .demo-image, .testimonial-card, .pricing-card');
            elementsToAnimate.forEach(el => {
                observer.observe(el);
            });

            // Button interactions
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Add a ripple effect
                    const ripple = document.createElement('span');
                    const rect = button.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size/2;
                    const y = e.clientY - rect.top - size/2;
                    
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

            // Demo tabs functionality
            const demoTabs = document.querySelectorAll('.demo-tab');
            demoTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    demoTabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    // In a real app, this would change the demo content
                    const demoPlaceholder = document.querySelector('.demo-placeholder h3');
                    if (this.textContent === 'Dashboard') {
                        demoPlaceholder.textContent = 'InvestorOS Dashboard';
                    } else if (this.textContent === 'Bitimlar Oqimi') {
                        demoPlaceholder.textContent = 'Bitimlar Oqimi';
                    } else if (this.textContent === 'Portfel') {
                        demoPlaceholder.textContent = 'Portfel Boshqaruvi';
                    }
                });
            });

            // Smooth scrolling for navigation links
            const navLinks = document.querySelectorAll('.nav-links a');
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetSection = document.querySelector(targetId);
                    
                    if (targetSection) {
                        window.scrollTo({
                            top: targetSection.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Header background on scroll
            window.addEventListener('scroll', function() {
                const header = document.querySelector('.header');
                if (window.scrollY > 100) {
                    header.style.backgroundColor = 'rgba(30, 41, 59, 0.95)';
                } else {
                    header.style.backgroundColor = 'rgba(30, 41, 59, 0.9)';
                }
            });

            // CTA button animation
            const ctaButton = document.querySelector('.cta-section .btn');
            setInterval(() => {
                ctaButton.style.transform = 'scale(1.05)';
                setTimeout(() => {
                    ctaButton.style.transform = 'scale(1)';
                }, 500);
            }, 3000);
        });

        // Add ripple effect styles
        const style = document.createElement('style');
        style.textContent = `
            .ripple {
                position: absolute;
                border-radius: 50%;
                background-color: rgba(255, 255, 255, 0.7);
                transform: scale(0);
                animation: ripple-animation 0.6s linear;
            }
            
            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
            
            .btn {
                position: relative;
                overflow: hidden;
            }

            /* Additional animations */
            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-10px); }
            }

            .feature-card:hover .feature-icon {
                animation: float 2s ease-in-out infinite;
            }

            /* Loading animation for demo placeholder */
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.7; }
            }

            .demo-placeholder {
                animation: pulse 3s ease-in-out infinite;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>