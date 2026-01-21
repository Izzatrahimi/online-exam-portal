<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Online Exam Portal</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            body {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }
            main {
                flex: 1;
            }
            .hero-section {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 100px 20px;
                text-align: center;
            }
            .hero-section h1 {
                font-size: 3rem;
                font-weight: bold;
                margin-bottom: 20px;
            }
            .hero-section p {
                font-size: 1.25rem;
                margin-bottom: 30px;
                opacity: 0.9;
            }
            .btn-group-custom {
                display: flex;
                gap: 15px;
                justify-content: center;
                flex-wrap: wrap;
            }
            .feature-card {
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                transition: transform 0.3s, box-shadow 0.3s;
                text-align: center;
            }
            .feature-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            }
            .feature-icon {
                font-size: 2.5rem;
                margin-bottom: 15px;
                color: #667eea;
            }
            footer {
                background-color: #f8f9fa;
                border-top: 1px solid #dee2e6;
                padding: 30px 0;
                text-align: center;
                color: #666;
            }
        </style>
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-light bg-white border-bottom">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ url('/') }}">Online Exam Portal</a>
                <div class="d-flex gap-2">
                    @auth
                        @if(auth()->user()->isLecturer())
                            <a href="{{ route('lecturer.dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
                        @else
                            <a href="{{ route('student.dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm">Register</a>
                    @endauth
                </div>
            </div>
        </nav>

        <main>
            <div class="hero-section">
                <h1>Welcome to Online Exam Portal</h1>
                <p>A modern platform for conducting and managing online examinations</p>
                <div class="btn-group-custom">
                    @auth
                        @if(auth()->user()->isLecturer())
                            <a href="{{ route('lecturer.exams.index') }}" class="btn btn-light btn-lg">View Exams</a>
                            <a href="{{ route('lecturer.classes.index') }}" class="btn btn-outline-light btn-lg">Manage Classes</a>
                        @else
                            <a href="{{ route('student.dashboard') }}" class="btn btn-light btn-lg">View Available Exams</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light btn-lg">Get Started</a>
                    @endauth
                </div>
            </div>

            <div class="container py-80">
                <div class="row g-4 py-5">
                    <div class="col-md-4">
                        <div class="feature-card bg-white">
                            <div class="feature-icon">📚</div>
                            <h3>Easy to Use</h3>
                            <p>Intuitive interface for both lecturers and students. Create and take exams with ease.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card bg-white">
                            <div class="feature-icon">⚡</div>
                            <h3>Real-time Grading</h3>
                            <p>Automatic grading for multiple choice and instant feedback for students.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card bg-white">
                            <div class="feature-icon">🔒</div>
                            <h3>Secure & Reliable</h3>
                            <p>Your data is safe with us. Built with enterprise-grade security standards.</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer>
            <div class="container">
                <p class="mb-0">&copy; {{ date('Y') }} Online Exam Portal. All rights reserved.</p>
            </div>
        </footer>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
