<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent" role="navigation" aria-label="Main navigation">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-20">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2 group" aria-label="Koopik Home">
                <img src="{{ asset('images/logo.jpg') }}" alt="Koopik Logo" class="w-12 h-12 rounded-xl object-contain group-hover:scale-105 transition-transform duration-200">
                <span class="text-xl font-bold text-gray-900">Koop<span class="gradient-text">ik</span></span>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="#home" id="nav-home" class="nav-link text-sm font-medium text-gray-600 hover:text-koopik-700 transition-colors duration-200">Home</a>
                <a href="#features" id="nav-features" class="nav-link text-sm font-medium text-gray-600 hover:text-koopik-700 transition-colors duration-200">Features</a>
                <a href="#how-it-works" id="nav-how-it-works" class="nav-link text-sm font-medium text-gray-600 hover:text-koopik-700 transition-colors duration-200">How It Works</a>
                <a href="#about" id="nav-about" class="nav-link text-sm font-medium text-gray-600 hover:text-koopik-700 transition-colors duration-200">About</a>
                <a href="mailto:koopik26@yahoo.com" id="nav-get-started" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-xl">Get Started</a>
            </div>



            {{-- Mobile hamburger --}}
            <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-gray-600 hover:text-koopik-700 hover:bg-koopik-50 transition-colors duration-200" aria-label="Toggle mobile menu" aria-expanded="false">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="md:hidden bg-white border-t border-gray-100 shadow-lg">
        <div class="px-4 py-4 space-y-1">
            <a href="#home" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-koopik-700 hover:bg-koopik-50 rounded-xl transition-colors duration-200">Home</a>
            <a href="#features" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-koopik-700 hover:bg-koopik-50 rounded-xl transition-colors duration-200">Features</a>
            <a href="#how-it-works" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-koopik-700 hover:bg-koopik-50 rounded-xl transition-colors duration-200">How It Works</a>
            <a href="#about" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-koopik-700 hover:bg-koopik-50 rounded-xl transition-colors duration-200">About</a>

        </div>
    </div>
</nav>
