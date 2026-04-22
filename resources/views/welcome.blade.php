<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>College Notice Board | Digital Campus Hub</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.scss', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.05) 0%, transparent 40%),
                        radial-gradient(circle at bottom left, rgba(14, 165, 233, 0.05) 0%, transparent 40%);
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -0.02em;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .feature-card {
            border: none;
            border-radius: 1.5rem;
            padding: 2.5rem;
            background: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .navbar {
            padding: 1.5rem 0;
        }

        .btn-hero {
            padding: 1rem 2.5rem;
            border-radius: 1rem;
            font-weight: 700;
            font-size: 1.125rem;
            transition: all 0.3s;
        }

        .btn-hero-primary {
            background-color: #6366f1;
            color: white;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
            border: none;
        }

        .btn-hero-primary:hover {
            background-color: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(99, 102, 241, 0.4);
            color: white;
        }

        .floating-notice {
            position: absolute;
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            max-width: 250px;
            z-index: 10;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .hero-img-container {
            position: relative;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg position-absolute w-100 z-3">
        <div class="container px-4">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/">
                <div class="bg-primary text-white rounded-3 px-2 py-1 fw-black">N</div>
                <span class="fw-bold tracking-tight fs-4 text-dark">NoticeBoard</span>
            </a>
            <div class="ms-auto d-flex align-items-center gap-3">
                @auth
                    <a href="{{ route('notices.index') }}" class="btn btn-outline-dark fw-bold rounded-pill px-4 py-2">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-dark text-decoration-none fw-bold small text-uppercase tracking-wider me-3">Login</a>
                    <a href="{{ route('login') }}" class="btn btn-primary fw-bold rounded-pill px-4 py-2 shadow-sm">Get Started</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container px-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 fw-bold small text-uppercase mb-4">
                        Digital Campus Transformation
                    </div>
                    <h1 class="hero-title mb-4">Never Miss a <br>College Update Again.</h1>
                    <p class="lead text-muted mb-5 fs-4 fw-medium pe-lg-5">
                        The modern digital notice board for colleges. Centralized, real-time, and accessible from anywhere. 
                        Stay informed about exams, events, and campus news.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('notices.index') }}" class="btn btn-hero btn-hero-primary">Browse Notices</a>
                        <a href="#" class="btn btn-hero btn-outline-dark border-2">Learn More</a>
                    </div>
                    <div class="mt-5 d-flex align-items-center gap-4 py-3">
                        <div class="d-flex -space-x-2">
                            <div class="bg-light rounded-circle border border-white p-1" style="width: 40px; height: 40px; border-width: 3px !important; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: bold; background: #e0e7ff; color: #4338ca; margin-right: -10px;">JD</div>
                            <div class="bg-light rounded-circle border border-white p-1" style="width: 40px; height: 40px; border-width: 3px !important; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: bold; background: #fef3c7; color: #b45309; margin-right: -10px;">AS</div>
                            <div class="bg-light rounded-circle border border-white p-1" style="width: 40px; height: 40px; border-width: 3px !important; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: bold; background: #d1fae5; color: #047857;">RK</div>
                        </div>
                        <span class="small fw-bold text-muted">Trusted by 2,000+ Students & Faculty</span>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="hero-img-container text-center">
                        <div class="floating-notice" style="top: -40px; right: 0;">
                            <div class="badge bg-danger rounded-pill small mb-2">URGENT</div>
                            <div class="fw-bold small">Exam results are out!</div>
                            <div class="text-muted" style="font-size: 0.65rem;">Check your portal now</div>
                        </div>
                        <div class="floating-notice" style="bottom: -20px; left: -40px; animation-delay: -2s;">
                            <div class="badge bg-success rounded-pill small mb-2">EVENT</div>
                            <div class="fw-bold small">Annual Tech Fest 2026</div>
                            <div class="text-muted" style="font-size: 0.65rem;">Registrations open next week</div>
                        </div>
                        <div class="card border-0 shadow-lg rounded-5 overflow-hidden p-2 bg-white rotate-3 translate-x-4">
                             <div class="bg-light rounded-4 p-5 text-center">
                                 <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex p-4 mb-4">
                                     <svg width="48" height="48" fill="currentColor" viewBox="0 0 16 16"><path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z"/></svg>
                                 </div>
                                 <h4 class="fw-black mb-1">Smart Notifications</h4>
                                 <p class="text-muted small">Stay ahead of the curve</p>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5 mb-5">
        <div class="container">
            <div class="row g-4 jh-5">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="text-primary mb-4">
                            <svg width="32" height="32" fill="currentColor" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/></svg>
                        </div>
                        <h4 class="fw-bold mb-3">Roles & Groups</h4>
                        <p class="text-muted mb-0">Specific notices for students, faculty, or individual departments. Content tailored to you.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="text-primary mb-4">
                            <svg width="32" height="32" fill="currentColor" viewBox="0 0 16 16"><path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.033l-.457.457a.5.5 0 0 0-.12.213l-.8 3.4a.5.5 0 0 0 .596.596l3.4-.8a.5.5 0 0 0 .213-.12l.457-.457z"/></svg>
                        </div>
                        <h4 class="fw-bold mb-3">Easy Publishing</h4>
                        <p class="text-muted mb-0">Faculty and staff can publish notices in seconds with rich text and multi-file attachments.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="text-primary mb-4">
                            <svg width="32" height="32" fill="currentColor" viewBox="0 0 16 16"><path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/></svg>
                        </div>
                        <h4 class="fw-bold mb-3">Admin Oversight</h4>
                        <p class="text-muted mb-0">Powerful admin dashboard to manage approvals, users, and audit every communication.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-5 bg-white border-top">
        <div class="container text-center">
            <p class="text-muted small fw-bold text-uppercase tracking-widest mb-0">© 2026 Digital College Notice Board • Build with Bootstrap & Laravel</p>
        </div>
    </footer>
</body>
</html>
