<footer id="about" class="bg-gray-950 text-gray-400" role="contentinfo">
    {{-- Top section --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            {{-- Brand column --}}
            <div class="lg:col-span-2">
                <div class="flex items-center gap-2 mb-4">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Koopik Logo" class="w-12 h-12 rounded-xl object-contain flex-shrink-0">
                    <span class="text-xl font-bold text-white">Koop<span style="background: linear-gradient(135deg, #c084fc, #a855f7); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">ik</span></span>
                </div>
                <p class="text-sm leading-relaxed max-w-xs text-gray-400">
                    A digital platform designed to simplify school cooperative management for Malaysian schools. Empowering students and administrators alike.
                </p>
                <div class="flex gap-4 mt-6">
                    <a href="#" aria-label="Koopik on Facebook" class="w-9 h-9 rounded-lg bg-gray-800 hover:bg-koopik-700 flex items-center justify-center transition-colors duration-200 group">
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="#" aria-label="Koopik on Instagram" class="w-9 h-9 rounded-lg bg-gray-800 hover:bg-koopik-700 flex items-center justify-center transition-colors duration-200 group">
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="#" aria-label="Koopik on Twitter/X" class="w-9 h-9 rounded-lg bg-gray-800 hover:bg-koopik-700 flex items-center justify-center transition-colors duration-200 group">
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Navigation --}}
            <div>
                <h3 class="text-white font-semibold text-sm mb-4 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-3">
                    <li><a href="#home" class="text-sm hover:text-white hover:translate-x-1 transition-all duration-200 inline-block">Home</a></li>
                    <li><a href="#features" class="text-sm hover:text-white hover:translate-x-1 transition-all duration-200 inline-block">Features</a></li>
                    <li><a href="#how-it-works" class="text-sm hover:text-white hover:translate-x-1 transition-all duration-200 inline-block">How It Works</a></li>
                    <li><a href="#about" class="text-sm hover:text-white hover:translate-x-1 transition-all duration-200 inline-block">About</a></li>
                </ul>
            </div>

            {{-- Contact / Info --}}
            <div>
                <h3 class="text-white font-semibold text-sm mb-4 uppercase tracking-wider">Platform</h3>
                <ul class="space-y-3">
                    <li><a href="#students" class="text-sm hover:text-white hover:translate-x-1 transition-all duration-200 inline-block">For Students</a></li>
                    <li><a href="#administrators" class="text-sm hover:text-white hover:translate-x-1 transition-all duration-200 inline-block">For Administrators</a></li>
                    <li><a href="#features" class="text-sm hover:text-white hover:translate-x-1 transition-all duration-200 inline-block">All Features</a></li>
                    <li><a href="{{ route('login') }}" class="text-sm hover:text-white hover:translate-x-1 transition-all duration-200 inline-block">Get Started</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h3 class="text-white font-semibold text-sm mb-4 uppercase tracking-wider">Contact Us</h3>
                <ul class="space-y-3">
                    <li>
                        <a href="mailto:koopik26@yahoo.com" class="text-sm hover:text-white transition-colors duration-200 inline-flex items-center gap-2 group">
                            <svg class="w-4 h-4 text-gray-500 group-hover:text-koopik-400 flex-shrink-0 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                            koopik26@yahoo.com
                        </a>
                    </li>
                </ul>
            </div>
        </div>


        {{-- Divider --}}
        <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-gray-500">
                &copy; {{ date('Y') }} Koopik. All rights reserved.
            </p>
            <p class="text-sm text-gray-600">
                Empowering Malaysian School Cooperatives 🇲🇾
            </p>
        </div>
    </div>
</footer>
