@extends('layout')
@section('content')

    <!-- Hero -->
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                @auth
                    <h1>Welcome back, {{ Auth::user()->name }}.</h1>
                    <p class="lead">Your dashboard is ready. Jump back in and pick up where you left off.</p>
                    <div class="hero-cta">
                        <a href="/dashboard" class="btn btn-auto">Go to dashboard</a>
                    </div>
                @else
                    <h1>Sign in once, access everything.</h1>
                    <p class="lead">A lightweight auth system. Create an account, log in, and reach your dashboard in seconds.
                    </p>
                    <div class="hero-cta">
                        <a href="/register" class="btn btn-auto">Create an account</a>
                        <a href="/login" class="link-quiet">or log in</a>
                    </div>
                @endauth
            </div>
            <img class="hero-img" src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&q=80" alt="">
        </div>
    </section>

    <!-- Middle -->
    <section class="features">
        <div class="wrap feature-grid">
            <div class="card feature">
                <img src="https://images.unsplash.com/photo-1555421689-d68471e189f2?w=600&q=80" alt="" loading="lazy">
                <div class="card-body">
                    <h3>Quick registration</h3>
                    <p>Name, email, password. That's all it takes to create your account.</p>
                </div>
            </div>
            <div class="card feature">
                <img src="https://images.unsplash.com/photo-1510915228340-29c85a43dcfe?w=600&q=80" alt="" loading="lazy">
                <div class="card-body">
                    <h3>Secure sessions</h3>
                    <p>Your password is hashed and your session is protected on every request.</p>
                </div>
            </div>
            <div class="card feature">
                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&q=80" alt="" loading="lazy">
                <div class="card-body">
                    <h3>Private dashboard</h3>
                    <p>Only logged-in users can see the dashboard. Everyone else gets redirected.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom CTA -->
    <section class="cta-band">
        <div class="wrap">
            @auth
                <h2>You're all set.</h2>
                <p>Head to your dashboard to see your account.</p>
                <a href="/dashboard" class="btn btn-auto">Open dashboard</a>
            @else
                <h2>Ready to get started?</h2>
                <p>Create a free account and see for yourself.</p>
                <a href="/register" class="btn btn-auto">Sign up free</a>
            @endauth
        </div>
    </section>

    <footer>
        <div class="wrap footer-inner">
            <span>&copy; {{ date('Y') }} AUTH APP</span>
            <span>Built with Laravel</span>
        </div>
    </footer>
@endsection