<?php
// index.php - Final Optimized Reconstruction with Official epitcorp.com Content
require_once 'includes/db_connect.php';
require_once 'includes/auth.php';
require_once 'includes/theme_toggle_loader.php';

$themeCfg = getThemeToggleConfig();
$themeOptions = $themeCfg['user_toggle_themes'] ?? ['violet', 'red'];
$themeDefault = $themeCfg['default_theme'] ?? $themeOptions[0];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIBAV EPIT Corp – Enliven. Stress-Free. Clutter-Free.</title>
    <script>
        window.BibavThemeOptions = <?= json_encode(array_values($themeOptions)) ?>;
        window.BibavThemeDefaultTheme = <?= json_encode($themeDefault) ?>;
        (function () {
            try {
                var savedTheme = localStorage.getItem('bibav_theme_mode');
                var allowed = window.BibavThemeOptions || ['violet', 'red'];
                var fallback = window.BibavThemeDefaultTheme || allowed[0];
                if (!allowed.includes(savedTheme)) savedTheme = fallback;
                document.documentElement.setAttribute('data-theme', savedTheme);
            } catch (e) {}
        })();
    </script>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <style>
        /* Specific overrides for index.php interactivity */
        .scrolled {
            top: 12px !important;
            height: 60px !important;
            background: rgba(5, 4, 20, 0.95) !important;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8) !important;
            border-radius: 30px !important;
        }
        
        body[data-theme="red-light"] .scrolled {
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.8) !important;
        }



        /* Hero v2 - Full Split Experience */
        .hero-v2 {
            min-height: 90vh;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 60px;
            align-items: center;
            padding-top: 100px;
        }

        .hero-slideshow {
            width: 100%;
            height: 550px;
            background: var(--glass-bg);
            border-radius: 50px;
            overflow: hidden;
            border: 1px solid var(--apple-glass-border);
            position: relative;
            box-shadow: var(--apple-glass-shadow);
        }

        .slide-track {
            display: flex;
            width: 300%;
            height: 100%;
            animation: slide-scroll 18s infinite ease-in-out;
        }

        .slide {
            width: 33.333%;
            height: 100%;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .slide::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, var(--bg-obsidian) 0%, transparent 60%);
        }

        @keyframes slide-scroll {

            0%,
            28% {
                transform: translateX(0);
            }

            33%,
            61% {
                transform: translateX(-33.333%);
            }

            66%,
            95% {
                transform: translateX(-66.666%);
            }

            100% {
                transform: translateX(0);
            }
        }

        .backlight-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(5, 217, 232, 0.1) 0%, transparent 70%);
            filter: blur(100px);
            z-index: -1;
        }

        /* Grid Pattern */
        .pattern-layer {
            position: fixed;
            inset: 0;
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 30px 30px;
            opacity: 0.15;
            /* Subtler grid */
            pointer-events: none;
            z-index: -8;
        }

        /* Corporate Reliability Slideshow */
        .status-beacon-v2 {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 20px;
            background: rgba(147, 51, 234, 0.1);
            border: 1px solid var(--neon-purple);
            border-radius: 30px;
            margin-bottom: 30px;
        }

        .slideshow-container {
            position: relative;
            max-width: 900px;
            margin: 20px auto;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .slide-content {
            position: absolute;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            text-align: center;
            width: 100%;
            pointer-events: none;
        }

        .slide-content.active {
            opacity: 1;
            pointer-events: auto;
            position: relative;
        }

        .slide-text {
            font-size: 1.2rem;
            line-height: 1.8;
            color: var(--text-primary);
        }

        .slideshow-dots {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 40px;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            cursor: pointer;
            transition: var(--transition-smooth);
            border: 1px solid var(--glass-border);
        }

        .dot.active {
            background: var(--neon-cyan);
            box-shadow: 0 0 10px var(--neon-cyan);
            transform: scale(1.2);
        }

        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: var(--transition-smooth);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body data-theme="<?= htmlspecialchars($themeDefault, ENT_QUOTES, 'UTF-8') ?>">
    <div class="scroll-shimmer"></div>
    <div class="nebula-bg"></div>
    <div class="pattern-layer"></div>
    <div class="blueprint-overlay"></div>

    <!-- MAIN NAVBAR (Apple styled) -->
    <header class="glass-nav" id="header">
        <div style="display:flex; align-items:center; gap:24px;">
            <a href="index.php" class="logo">
                <span class="logo-accent">BIBAV</span>
            </a>
        </div>

        <nav class="nav-links">
            <a href="#home">HOME</a>
            <a href="#services">SERVICES</a>
            <a href="#about">ABOUT</a>

        </nav>

        <div style="display: flex; gap: 16px;">
            <a href="login.php" class="btn btn-outline-glass"
                style="padding: 12px 24px; font-size: 0.85rem; border-radius:15px;">LOGIN</a>
            <a href="register.php" class="btn btn-primary"
                style="padding: 12px 24px; font-size: 0.85rem; border-radius:15px;">REGISTER</a>
        </div>
    </header>

    <!-- HERO SECTION (Content from epitcorp.com) -->
    <section id="home" class="container">
        <div class="hero-v2">
            <div class="reveal">
                <div class="backlight-glow"></div>
                <h1 class="hero-title" style="text-align:left; font-size: 5rem;">
                    Enliven.<br>
                    <span class="glow">Stress-Free.</span><br>
                    Clutter-Free.
                </h1>
                <p class="hero-subtitle" style="text-align:left; max-width:100%; margin-left:0; font-size:1.4rem;">
                    Your partner in warehouse efficiency. BIBAV EPIT Corp is a Philippine-based provider of heavy-duty,
                    high-quality shelves, racks, and storage solutions for professional quality.
                </p>
                <div style="display: flex; gap: 20px; margin-top: 40px;">
                    <a href="login.php" class="btn btn-primary"
                        style="padding: 18px 48px; font-size: 1.1rem; border-radius:16px;">REQUEST QUOTATION</a>
                </div>
            </div>

            <div class="hero-slideshow reveal reveal-delay-1">
                <div class="slide-track">
                    <div class="slide" style="background-image: url('assets/hero_warehouse_racks.png');"></div>
                    <div class="slide" style="background-image: url('assets/rack_installation.png');"></div>
                    <div class="slide" style="background-image: url('assets/custom_consultation_rack.png');"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- OFFICIAL SERVICES (Mimicked from epitcorp.com) -->
    <section id="services" class="section container" style="padding: 60px 0;">
        <div style="text-align:center; margin-bottom:60px;">
            <span class="hero-tag" style="border-color:var(--neon-blue); color:var(--neon-blue);">OPERATIONAL
                SUITE</span>
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle" style="margin-bottom:0;">End-to-end solutions designed by BIBAV EPIT Corp for
                operational excellence.</p>
        </div>

        <div class="services-grid"
            style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 40px; margin-top: 60px; padding: 0 20px; align-items: stretch;">
            <!-- Customization -->
            <div class="service-col reveal">
                <div class="service-card-img-wrapper" style="border-radius: 12px; height: 260px; margin-bottom: 24px;">
                    <img src="assets/custom_consultation_rack.png" class="service-card-img" alt="Customization">
                </div>
                <h3>Customization & Consultation</h3>
                <p><strong>EPIT Corp</strong> recognizes that every client has unique operational needs and space
                    limitations. Our experienced team offers personalized consultations to deliver tailored solutions
                    that maximize space and efficiency. From choosing the right shelving and racking to optimizing
                    layout for accessibility and safety, we guide you through every step</p>

            </div>

            <!-- Installation -->
            <div class="service-col reveal reveal-delay-1">
                <div class="service-card-img-wrapper" style="border-radius: 12px; height: 260px; margin-bottom: 24px;">
                    <img src="assets/rack_installation.png" class="service-card-img" alt="Installation">
                </div>
                <h3>Professional Installation Services</h3>
                <p>Our highly skilled technicians deliver professional installation services with a strong focus on
                    safety and quality. We ensure every setup meets the highest standards while minimizing disruption to
                    your daily operations</p>

            </div>

            <!-- After-Sales -->
            <div class="service-col reveal reveal-delay-2">
                <div class="service-card-img-wrapper" style="border-radius: 12px; height: 260px; margin-bottom: 24px;">
                    <img src="assets/after_sales_support.png" class="service-card-img" alt="Support">
                </div>
                <h3>Comprehensive After-Sales Support</h3>
                <p>At <strong>EPIT Corp.</strong>, we offer comprehensive after-sales service to ensure long-term
                    satisfaction. Our team provides regular maintenance checks, prompt repairs, and hands-on training
                    for your staff to maximize product use. With extensive support and easy communication, we’re
                    committed to keeping your systems running smoothly.</p>

            </div>
        </div>
    </section>

    <!-- CORPORATE BIO (Mimicked from epitcorp.com) -->
    <section id="about" class="section container" style="padding: 60px 0;">
        <div class="glass-card reveal" style="padding: 80px; border-radius: 60px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 100px; align-items: center;">
                <div>
                    <span class="hero-tag" style="border-color:var(--neon-magenta); color:var(--neon-magenta);">BIBAV
                        EPIT SOLUTIONS</span>
                    <h2 class="section-title">BIBAV EPIT Corp.</h2>
                    <p style="color:var(--text-primary); font-size:1.1rem; line-height:1.7; margin-bottom:28px;">
                        BIBAV EPIT Corp began as a small online shop offering mesh wires and various organizational
                        fixtures—fueled by a simple dream to bring smart, space-saving solutions to everyday consumers.
                        What started modestly has since grown into a globally competitive trading corporation
                        specializing in shelving and warehouse storage systems. Backed by IPO-registered trademarks,
                        patents and a reputation built on trust, BIBAV now supplies container-load orders and has served
                        thousands of both individual and business clients across industries.
                    </p>
                    <p style="color:var(--text-dim); font-size:0.95rem; line-height:1.7; margin-bottom:32px;">
                        Unlike typical products in the market, BIBAV's shelving and storage solutions are the result of
                        meticulous engineering, continuous research and development, and rigorous product testing. While
                        they may appear similar at first glance, every BIBAV product carries the mark of durability,
                        performance, and thoughtful design—making them a preferred choice for large enterprises and even
                        local government procurement. The commitment to quality and innovation is what sets BIBAV EPIT
                        Corp apart in a crowded market.
                    </p>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:32px;">
                        <div style="border-left: 3px solid var(--neon-cyan); padding-left:24px;">
                            <h4 style="font-family:'Orbitron'; font-size:1.1rem; color: #fff;">NATIONWIDE</h4>
                            <p style="color:var(--text-dim); font-size:0.9rem;">DURABLE STORAGE SOLUTIONS</p>
                        </div>
                        <div style="border-left: 3px solid var(--neon-purple); padding-left:24px;">
                            <h4 style="font-family:'Orbitron'; font-size:1.1rem; color: #fff;">ESTABLISHED</h4>
                            <p style="color:var(--text-dim); font-size:0.9rem;">OVER A DECADE OF GROWTH</p>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 style="color:var(--neon-blue); margin-bottom:24px; letter-spacing:1px; font-weight:700;">CORE
                        PRODUCT CAPABILITIES</h4>
                    <div class="product-grid" style="grid-template-columns: 1fr 1fr; gap:20px;">
                        <div class="glass-card" style="padding:24px; text-align:center; border-radius:20px;">
                            <h5 style="font-family:'Orbitron'; font-size:0.8rem; margin:0;">PALLET RACKING</h5>
                        </div>
                        <div class="glass-card" style="padding:24px; text-align:center; border-radius:20px;">
                            <h5 style="font-family:'Orbitron'; font-size:0.8rem; margin:0;">GONDOLA RACKS</h5>
                        </div>
                        <div class="glass-card" style="padding:24px; text-align:center; border-radius:20px;">
                            <h5 style="font-family:'Orbitron'; font-size:0.8rem; margin:0;">BOLTLESS SHELVES</h5>
                        </div>
                        <div class="glass-card" style="padding:24px; text-align:center; border-radius:20px;">
                            <h5 style="font-family:'Orbitron'; font-size:0.8rem; margin:0;">STAINLESS RACKS</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TRUSTED PARTNER NETWORK -->
    <section class="section container" style="text-align:center; padding: 60px 0;">
        <h2 class="section-title" style="font-size:2rem;">Trusted Partners</h2>
        <div class="partners-grid" style="display:grid; grid-template-columns: repeat(6, 1fr); gap:32px; margin-top:40px; opacity:0.6;">
            <div class="reveal partner-name" style="font-family:'Orbitron'; font-weight:900; font-size:1rem; color:var(--text-dim);">
                SHANGRI-LA</div>
            <div class="reveal reveal-delay-1 partner-name"
                style="font-family:'Orbitron'; font-weight:900; font-size:1rem; color:var(--text-dim);">AYALA MALLS
            </div>
            <div class="reveal reveal-delay-2 partner-name"
                style="font-family:'Orbitron'; font-weight:900; font-size:1rem; color:var(--text-dim);">DAVIES</div>
            <div class="reveal partner-name" style="font-family:'Orbitron'; font-weight:900; font-size:1rem; color:var(--text-dim);">
                KFC</div>
            <div class="reveal reveal-delay-1 partner-name"
                style="font-family:'Orbitron'; font-weight:900; font-size:1rem; color:var(--text-dim);">TOYOTA</div>
            <div class="reveal reveal-delay-2 partner-name"
                style="font-family:'Orbitron'; font-weight:900; font-size:1rem; color:var(--text-dim);">BOSSMAN</div>
        </div>
    </section>

    <!-- TESTIMONIAL (Mimicked from epitcorp.com) -->
    <section id="testimonials" class="section container" style="text-align:center; position:relative;">
        <div class="backlight-glow"
            style="width:1000px; height:600px; background:radial-gradient(circle, rgba(138, 43, 226, 0.08) 0%, transparent 70%);">
        </div>
        <div class="reveal" style="max-width:1000px; margin:0 auto;">
            <div
                style="font-size: 15rem; line-height: 0; color: var(--neon-cyan); opacity: 0.1; font-family: 'Orbitron'; position: absolute; top: 120px; left: 0;">
                “</div>
            <p class="testimonial-quote"
                style="font-size: 1.8rem; color: #fff; line-height: 1.8; font-style: italic; margin-bottom: 60px; position:relative; z-index:5;">
                BIBAV delivered exceptionsal service—from customized design to seamless supply, installation, and
                after-sales. Their efficiency, professionalism, and attention to detail made managing our warehouses
                remarkably smooth and stress-free.
            </p>
            <div
                style="display: flex; align-items: center; justify-content: center; gap: 24px; position:relative; z-index:5;">
                <div
                    style="width: 70px; height: 70px; border-radius: 50%; background: linear-gradient(135deg, var(--neon-blue), var(--neon-cyan)); display: flex; align-items: center; justify-content: center; font-family: 'Orbitron'; font-weight:900; font-size:1.4rem; box-shadow: 0 0 30px rgba(0, 210, 255, 0.4);">
                    KB</div>
                <div style="text-align: left;">
                    <h4 class="testimonial-author" style="margin: 0; color: #fff; font-size:1.4rem;">Kristoff B.</h4>
                    <p class="testimonial-role" style="margin: 8px 0 0 0; color: var(--text-dim); font-size: 1rem; letter-spacing:1px;">CEO –
                        CERAMIC & FIXTURES GLOBAL</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT CENTER -->
    <section id="contact" class="section container" style="padding: 80px 0 100px 0;">
        <div class="glass-card reveal" style="text-align:center; padding: 100px 80px; border-radius:80px;">
            <div class="status-beacon-v2">
                <div
                    style="width:8px; height:8px; background:var(--neon-purple); border-radius:50%; box-shadow:0 0 10px var(--neon-purple);">
                </div>
                <span id="office-location"
                    style="font-family:'Orbitron'; font-size:0.75rem; font-weight:900; letter-spacing:2px; color:var(--text-primary);">OFFICE
                    LOCATION: BIBAV EPIT CORP TAYTAY</span>
            </div>

            <h2 class="section-title" style="margin-bottom:10px;">Get in Touch</h2>

            <div class="slideshow-container">
                <!-- Slide 1 -->
                <div class="slide-content active">
                    <p class="slide-text">We are a trusted and accredited vendor of major corporations and government
                        agencies, reflecting our compliance with procurement standards, technical specifications, and
                        long-term service reliability. Our experienced team delivers end-to-end solutions, including
                        site assessment, engineering consultation, customization, and installation.</p>
                </div>
                <!-- Slide 2 -->
                <div class="slide-content">
                    <p class="slide-text">BIBAV EPIT Corp. conducts regular quality inspections with partner factories
                        abroad and actively exports racking and shelving systems worldwide, ensuring products meet
                        international performance and safety requirements. We serve as a one-stop solutions provider
                        driven by operational efficiency and technical expertise.</p>
                </div>
                <!-- Slide 3 -->
                <div class="slide-content">
                    <p class="slide-text">We are not just a racks provider; we are a one-stop solution for warehouse,
                        office, business, and household needs. We maintain regular quality checks with partner factories
                        abroad and actively export to international markets, setting BIBAV apart from ordinary racks
                        companies.</p>
                </div>

                <!-- Manual Navigation Overlays -->
                <div onclick="setSlide((currentSlide - 1 + slides.length) % slides.length)"
                    style="position:absolute; left:-60px; top:50%; transform:translateY(-50%); cursor:pointer; color:var(--text-dim); font-size:2rem; opacity:0.3; transition:opacity 0.3s;"
                    onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.3'">❮</div>
                <div onclick="setSlide((currentSlide + 1) % slides.length)"
                    style="position:absolute; right:-60px; top:50%; transform:translateY(-50%); cursor:pointer; color:var(--text-dim); font-size:2rem; opacity:0.3; transition:opacity 0.3s;"
                    onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.3'">❯</div>
            </div>

            <div class="slideshow-dots">
                <div class="dot active" onclick="setSlide(0)"></div>
                <div class="dot" onclick="setSlide(1)"></div>
                <div class="dot" onclick="setSlide(2)"></div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer style="padding: 120px 0; border-top: 1px solid var(--glass-border); text-align: center; position:relative;">
        <div class="container">
            <div class="logo" style="justify-content: center; margin-bottom: 40px; font-size:2.5rem;">
                <span class="logo-accent">BIBAV</span> EPIT CORP
            </div>
            <p
                style="color: var(--text-dim); font-size: 1.1rem; max-width: 1000px; margin: 0 auto 60px auto; line-height: 2;">
                The flagship trademark of Escovilla Pagulayan International Trading Corp. (EPIT Corp.), a
                Philippine-based provider of heavy-duty, high-quality shelves, racks, and storage solutions for
                industrial and retail applications worldwide.
            </p>

            <p class="footer-system-note" style="color: rgba(255,255,255,0.2); font-size: 0.9rem; letter-spacing: 2px; font-family:'Orbitron';">
                © 2026 EPIT CORP. NATIONWIDE QUALITY DELIVERY.
            </p>
        </div>
    </footer>

    <script src="js/theme_toggle.js?v=<?= time() ?>"></script>
    <script src="js/script.js"></script>
    <script>
        // Smooth Observer & Sticky Logic
        const reveals = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('active');
            });
        }, { threshold: 0.1 });

        reveals.forEach(r => observer.observe(r));

        window.addEventListener('scroll', () => {
            const header = document.getElementById('header');
            if (window.scrollY > 100) header.classList.add('scrolled');
            else header.classList.remove('scrolled');

            // Update scroll shimmer property
            document.documentElement.style.setProperty('--scroll-y', window.scrollY);
        });

        // Text Slideshow Logic
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide-content');
        const dots = document.querySelectorAll('.dot');
        const locationSpan = document.getElementById('office-location');
        const locations = [
            "BIBAV EPIT CORP TAYTAY",
            "BIBAV EPIT PASIG"
        ];

        let autoInterval = setInterval(autoCycle, 10000);

        function setSlide(index) {
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');

            currentSlide = index;

            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
            locationSpan.innerText = `OFFICE LOCATION: ${locations[currentSlide]}`;

            // Reset interval on manual interaction
            clearInterval(autoInterval);
            autoInterval = setInterval(autoCycle, 10000);
        }

        function autoCycle() {
            let next = (currentSlide + 1) % slides.length;
            setSlide(next);
        }

        // Swipe Functionality
        let touchstartX = 0;
        let touchendX = 0;
        const slider = document.querySelector('.slideshow-container');

        slider.addEventListener('touchstart', e => {
            touchstartX = e.changedTouches[0].screenX;
        });

        slider.addEventListener('touchend', e => {
            touchendX = e.changedTouches[0].screenX;
            handleGesture();
        });

        function handleGesture() {
            if (touchendX < touchstartX - 50) {
                // Swipe Left (Next)
                setSlide((currentSlide + 1) % slides.length);
            }
            if (touchendX > touchstartX + 50) {
                // Swipe Right (Prev)
                setSlide((currentSlide - 1 + slides.length) % slides.length);
            }
        }
    </script>
</body>

</html>