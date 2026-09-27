<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Koopik is a digital platform designed to simplify school cooperative management, student registration, product management, sales transactions and administrative operations.')">
    <meta name="keywords" content="school cooperative, digital cooperative, koperasi sekolah, Malaysia, school management">
    <meta name="author" content="Koopik">
    <meta property="og:title" content="@yield('title', 'Koopik — Digital School Cooperative Platform')">
    <meta property="og:description" content="@yield('meta_description', 'Koopik modernises your school cooperative with digital tools for students and administrators.')">
    <meta property="og:type" content="website">

    <title>@yield('title', 'Koopik — Digital School Cooperative Platform')</title>

    {{-- Tailwind CSS v4 via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        koopik: {
                            50:  '#f5f0fb',
                            100: '#ece1f7',
                            200: '#d9c3ef',
                            300: '#bf97e3',
                            400: '#a46bd4',
                            500: '#8b4fc5',
                            600: '#7235ab',
                            700: '#5B2A86',
                            800: '#4c2370',
                            900: '#3d1c5a',
                            950: '#260d3b',
                        },
                        accent: {
                            light: '#e9d5ff',
                            DEFAULT: '#c084fc',
                            dark: '#a855f7',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.6s ease-out forwards',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(24px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-12px)' },
                        }
                    }
                }
            }
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* Smooth scrolling & base reset */
        html { font-family: 'Inter', sans-serif; }

        /* Gradient text utility */
        .gradient-text {
            background: linear-gradient(135deg, #5B2A86 0%, #a855f7 50%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Hero background */
        .hero-bg {
            background: linear-gradient(135deg, #faf8ff 0%, #f5f0fb 40%, #ede9fe 100%);
        }

        /* Purple gradient button */
        .btn-primary {
            background: linear-gradient(135deg, #5B2A86 0%, #7c3aed 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(91, 42, 134, 0.35);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(91, 42, 134, 0.5);
        }

        /* Ghost button */
        .btn-ghost {
            border: 2px solid #5B2A86;
            color: #5B2A86;
            transition: all 0.3s ease;
        }
        .btn-ghost:hover {
            background: #5B2A86;
            color: white;
            transform: translateY(-2px);
        }

        /* Feature card hover */
        .feature-card {
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(91, 42, 134, 0.12);
        }

        /* Step number glow */
        .step-number {
            background: linear-gradient(135deg, #5B2A86 0%, #a855f7 100%);
            box-shadow: 0 8px 24px rgba(91, 42, 134, 0.4);
        }

        /* Navbar scroll effect via JS */
        .navbar-scrolled {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(16px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
        }

        /* Icon wrapper */
        .icon-wrapper {
            background: linear-gradient(135deg, #f5f0fb 0%, #ede9fe 100%);
        }

        /* Mobile menu */
        #mobile-menu { display: none; }
        #mobile-menu.open { display: block; }

        /* Scroll animations */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }
        .reveal-delay-5 { transition-delay: 0.5s; }
        .reveal-delay-6 { transition-delay: 0.6s; }
    </style>

    @stack('head')
</head>
<body class="bg-white text-gray-800 antialiased">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Global JS --}}
    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        // Mobile menu toggle
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('open');
            });
            // Close when clicking a link
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => mobileMenu.classList.remove('open'));
            });
        }

        // Intersection Observer for scroll reveals
        const revealEls = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
        revealEls.forEach(el => observer.observe(el));
    </script>

    @stack('scripts')
</body>
</html>
