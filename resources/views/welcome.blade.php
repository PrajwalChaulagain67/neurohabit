<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NeuroHabit | Smart Habit Tracker</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">NeuroHabit</a>

        <div>
            <button class="btn btn-outline-light me-2"
                    data-bs-toggle="modal"
                    data-bs-target="#loginModal">
                Login
            </button>

            <button class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#registerModal">
                Register
            </button>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container text-center">
        <h1>Build Smarter Habits,<br>One Day at a Time</h1>
        <p class="mt-4">
            NeuroHabit helps you track habits, analyze behavior,
            and stay motivated using intelligent insights.
        </p>

        <button class="btn btn-primary btn-lg mt-4 px-5"
                data-bs-toggle="modal"
                data-bs-target="#registerModal">
            Get Started
        </button>
    </div>
</section>

<!-- FEATURES -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why NeuroHabit?</h2>
            <p class="text-muted">Designed for consistency and self-improvement</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card text-center p-4">
                    <h5 class="fw-bold">Habit Tracking</h5>
                    <p class="mt-3">
                        Track daily habits, streaks, and completion history
                        with ease.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card text-center p-4">
                    <h5 class="fw-bold">Smart Insights</h5>
                    <p class="mt-3">
                        Detect behavior patterns using intelligent,
                        rule-based analysis.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card text-center p-4">
                    <h5 class="fw-bold">Gamification</h5>
                    <p class="mt-3">
                        Stay motivated with XP, levels, badges,
                        and achievements.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold">About NeuroHabit</h2>
                <p class="mt-3">
                    NeuroHabit is a smart habit tracking web application
                    developed as a final-year academic project using
                    Laravel 12. It applies behavioral science concepts
                    and intelligent data analysis to help users
                    build better habits.
                </p>
            </div>

            <div class="col-md-6 text-center">
                <img src="https://images.unsplash.com/photo-1557804506-669a67965ba0"
                     class="img-fluid rounded shadow"
                     alt="Habit Tracking">
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container text-center">
        <p class="mb-0">© {{ date('Y') }} NeuroHabit | Academic Project</p>
    </div>
</footer>

<!-- LOGIN MODAL -->
<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content auth-modal">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Login to NeuroHabit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember">
                        <label class="form-check-label">Remember me</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- REGISTER MODAL -->
<div class="modal fade" id="registerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content auth-modal">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Create an Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success w-100">Register</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

{{-- Auto-open modal on validation error --}}
@if ($errors->any())
<script>
    new bootstrap.Modal(
        document.getElementById(
            @json($errors->has('email') ? 'loginModal' : 'registerModal')
        )
    ).show();
</script>
@endif

</body>
</html>
