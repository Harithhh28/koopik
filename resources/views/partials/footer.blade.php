<footer id="about" class="bg-gray-950 text-gray-400" role="contentinfo">
    <div class="h-1 bg-koopik-700" aria-hidden="true"></div>
    {{-- Top section --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            {{-- Brand column --}}
            <div class="lg:col-span-2">
                <div class="flex items-center gap-2 mb-4">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Koopik Logo" class="w-12 h-12 rounded-xl object-contain flex-shrink-0">
                    <span class="text-xl font-bold text-white">Koop<span style="color: #c6a5e6;">ik</span></span>
                </div>
                <p class="text-sm leading-relaxed max-w-xs text-gray-400">
                    A digital platform designed to simplify school cooperative management for Malaysian schools. Empowering students and administrators alike.
                </p>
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
                    <li><a href="mailto:koopik26@yahoo.com" class="text-sm hover:text-white hover:translate-x-1 transition-all duration-200 inline-block">Get Started</a></li>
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
