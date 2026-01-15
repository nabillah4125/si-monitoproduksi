<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <title>ProductionQC | Quality Control System</title>
    <meta name="description" content="Sistem Monitoring Kualitas Produksi Terintegrasi">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/png">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css">
    <link rel="stylesheet" href="assets/css/bootstrap.4.5.2.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* MINIMAL STYLING - 50 LINES */
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
        }
        .hero-content {
            color: white;
            text-align: center;
        }
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .btn-hero {
            padding: 15px 40px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1.1rem;
            margin: 10px;
            transition: all 0.3s;
            display: inline-block;
            text-decoration: none;
        }
        .btn-primary-custom {
            background: white;
            color: #667eea;
            border: none;
        }
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            color: #667eea;
        }
        .btn-outline-custom {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        .btn-outline-custom:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .feature-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        .feature-box {
            padding: 40px 20px;
            text-align: center;
            background: white;
            border-radius: 10px;
            margin: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1rem;
        }
        .section-subtitle {
            color: #666;
            margin-bottom: 3rem;
        }
        .cta-section {
            background: #f8f9fa;
            padding: 80px 0;
        }
        footer {
            background: #333;
            color: white;
            padding: 30px 0;
            text-align: center;
        }
        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-subtitle { font-size: 1rem; }
            .btn-hero { padding: 12px 30px; }
        }
    </style>
</head>

<body>

    <div class="preloader">
        <div class="loader">
            <div class="ytp-spinner">
                <div class="ytp-spinner-container">
                    <div class="ytp-spinner-rotator">
                        <div class="ytp-spinner-left">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                        <div class="ytp-spinner-right">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="hero-content">
                        <h1 class="hero-title wow fadeInDown" data-wow-delay="0.2s">
                            ProductionQC
                        </h1>
                        <p class="hero-subtitle wow fadeInDown" data-wow-delay="0.4s">
                            Sistem monitoring kualitas produksi terintegrasi untuk meningkatkan efisiensi dan mengurangi defect
                        </p>
                        
                        <div class="wow fadeInUp" data-wow-delay="0.6s">
                            <a href="{{ route('login') }}" class="btn-hero btn-primary-custom">
                                <i class="lni lni-enter"></i> Login Sekarang
                            </a>
                            <a href="{{ route('register') }}" class="btn-hero btn-outline-custom">
                                <i class="lni lni-user"></i> Daftar Gratis
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <h2 class="section-title wow fadeInDown">Fitur Utama</h2>
                    <p class="section-subtitle wow fadeInDown" data-wow-delay="0.2s">
                        Kelola produksi dengan lebih efisien
                    </p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-box wow fadeInUp" data-wow-delay="0.2s">
                        <div class="feature-icon">
                            <i class="lni lni-pie-chart"></i>
                        </div>
                        <h4>Analisis Real-time</h4>
                        <p>Pantau kualitas produksi secara langsung dengan dashboard interaktif</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box wow fadeInUp" data-wow-delay="0.4s">
                        <div class="feature-icon">
                            <i class="lni lni-bug"></i>
                        </div>
                        <h4>Tracking Defect</h4>
                        <p>Identifikasi dan lacak defect produksi dengan sistem kategorisasi</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box wow fadeInUp" data-wow-delay="0.6s">
                        <div class="feature-icon">
                            <i class="lni lni-bar-chart"></i>
                        </div>
                        <h4>Reporting</h4>
                        <p>Generate laporan produksi otomatis untuk analisis mendalam</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="mb-4">Siap Tingkatkan Kualitas Produksi?</h2>
                    <p class="mb-4">Bergabung dengan sistem monitoring produksi terbaik</p>
                    <a href="{{ route('register') }}" class="btn-hero btn-primary-custom">
                        Mulai Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>© 2024 ProductionQC. Sistem Monitoring Kualitas Produksi.</p>
                    <p>
                        <a href="{{ route('login') }}" style="color: white; margin: 0 10px;">Login</a>
                        <a href="{{ route('register') }}" style="color: white; margin: 0 10px;">Register</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- SCRIPTS -->
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/vendor/modernizr-3.7.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.4.5.2.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/main.js"></script>

    <script>
        // SIMPLE SCRIPT - 15 LINES
        $(document).ready(function(){
            new WOW().init();
            
            $(window).on('load', function(){
                $('.preloader').fadeOut('slow');
            });
            
            // Smooth scroll untuk anchor links
            $('a[href^="#"]').on('click', function(e) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: $($(this).attr('href')).offset().top - 80
                }, 500);
            });
        });
    </script>

</body>
</html>