<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NextPakistan - Empowering AI Future</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Bootstrap CSS (CDN for landing page simplicity or use app.css if available) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #10b981;    /* Emerald 500 */
            --primary-dark: #059669; /* Emerald 600 */
            --primary-light: #ecfdf5; /* Emerald 50 */
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            background-color: #ffffff;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            padding: 1.5rem 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary-dark) !important;
            letter-spacing: -0.5px;
        }

        .nav-link {
            font-weight: 600;
            color: var(--text-dark);
            margin: 0 1rem;
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: var(--primary);
        }

        .btn-primary-custom {
            background-color: var(--primary);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 50rem;
            transition: all 0.3s ease;
            color: white;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary-custom:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.3);
            color: white;
        }
        
        .btn-outline-custom {
            background-color: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 50rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-outline-custom:hover {
            background-color: var(--primary-light);
            color: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            padding: 6rem 0 4rem;
            position: relative;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #1e293b 0%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hero-text {
            font-size: 1.25rem;
            color: var(--text-muted);
            margin-bottom: 2.5rem;
            max-width: 600px;
        }

        /* Mission Section */
        .mission-section {
            background-color: var(--primary-light);
            padding: 5rem 0;
        }

        .section-title {
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        /* Features */
        .features-section {
            padding: 5rem 0;
        }

        .feature-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 1.5rem;
            padding: 2rem;
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            border-color: var(--primary);
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            background-color: var(--primary-light);
            color: var(--primary);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }

        /* Footer */
        .footer {
            padding: 3rem 0;
            border-top: 1px solid #e2e8f0;
            background: #fff;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-cpu-fill me-2"></i>NextPakistan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <li class="nav-item">
                            <a href="{{ url('/dashboard') }}" class="btn-primary-custom">Go to Dashboard</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a href="{{ route('register') }}" class="btn-primary-custom">Get Started</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section mt-5">
        <div class="container text-center d-flex flex-col items-center">
            <div class="row w-100 justify-content-center">
                <div class="col-lg-10">
                    <span class="badge bg-green-100 text-green-700 px-3 py-2 rounded-pill mb-4 border border-green-200" style="background-color: var(--primary-light); color: var(--primary-dark);">
                        <i class="bi bi-stars me-1"></i> The Premier AI Community
                    </span>
                    <h1 class="hero-title mx-auto">Empowering Pakistan's<br>Artificial Intelligence Future</h1>
                    <div class="d-flex justify-content-center">
                         <p class="hero-text">
                        Connect with students, teachers, and organizations. Access free datasets, share resources, and build the next generation of AI solutions together.
                        </p>
                    </div>
                   
                    <div class="d-flex gap-3 justify-content-center">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-primary-custom px-5 py-3"> <i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                        @else
                            <a href="{{ route('register') }}" class="btn-primary-custom px-5 py-3">Join the Community</a>
                            <a href="{{ route('login') }}" class="btn-outline-custom px-5 py-3">Sign In</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="feature-icon mb-4">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <h2 class="section-title">Our Mission</h2>
                    <p class="lead text-muted mb-4">
                        To democratize access to Artificial Intelligence education and resources across Pakistan. We believe that by fostering collaboration between students, educators, and industry leaders, we can unlock the nation's true potential.
                    </p>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-3 fs-5" style="color: var(--primary) !important;"></i>
                            <span class="fw-semibold">Free access to local datasets</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-3 fs-5" style="color: var(--primary) !important;"></i>
                            <span class="fw-semibold">Community-driven mentorship</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-3 fs-5" style="color: var(--primary) !important;"></i>
                            <span class="fw-semibold">Industry-aligned projects</span>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-5 ms-auto">
                    <div class="card border-0 shadow-lg p-4 rounded-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                        <div class="card-body text-center py-5">
                            <h3 class="fw-bold mb-3">Dedication to Users</h3>
                            <p class="mb-4 opacity-75">
                                "We are dedicated to building a platform where every aspiring AI engineer in Pakistan has the tools, guidance, and community they need to succeed."
                            </p>
                            <div class="d-flex justify-content-center align-items-center gap-3">
                                <div class="bg-white rounded-circle p-2" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-heart-fill text-danger fs-4"></i>
                                </div>
                                <div class="text-start">
                                    <h6 class="mb-0 fw-bold">Built with Passion</h6>
                                    <small class="opacity-75">For the youth of Pakistan</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Why Join NextPakistan?</h2>
                <p class="text-muted">Explore the features that make our platform unique</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Vibrant Community</h4>
                        <p class="text-muted">
                            Engage in discussions, ask questions, and share your knowledge with a growing network of AI enthusiasts.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-database"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Curated Datasets</h4>
                        <p class="text-muted">
                            Access a library of localized datasets perfect for research and training models relevant to Pakistan's context.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Learning Resources</h4>
                        <p class="text-muted">
                            Find tutorials, lecture notes, and guides uploaded by expert teachers to accelerate your learning journey.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <h5 class="fw-bold mb-3" style="color: var(--primary-dark);">NextPakistan</h5>
            <p class="text-muted mb-4 small">
                © {{ date('Y') }} NextPakistan. All rights reserved. <br>
                Building the future of AI, one line of code at a time.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="#" class="text-muted text-decoration-none hover-primary">Privacy Policy</a>
                <span class="text-muted">|</span>
                <a href="#" class="text-muted text-decoration-none hover-primary">Terms of Service</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
