<!-- Header with Navigation and Hero Section -->
<header x-data="{ mobileMenuOpen: false }" x-effect="lockScroll = mobileMenuOpen"
    class="relative min-h-72 md:min-h-screen">
    <!-- Background Image -->
    <div class="absolute inset-0 bg-blue-900 overflow-hidden">
        <img @yield('img') alt="Background Image" class="w-full
    h-full object-cover opacity-70">
    </div>
    <!-- Navigation -->
    <nav class="container mx-auto px-4 py-6 flex justify-between items-center relative z-20">
        <!-- Logo -->
        <a href="{{ route('/') }}" class="text-white text-3xl font-bold z-20">
            <span class="text-yellow-300">aussie</span>adventures
        </a>

        <!-- Desktop Menu -->
        <div class="hidden md:flex space-x-10 text-white text-lg">
            <a href="{{ route('desti') }}" class="hover:text-yellow-300 transition font-medium">Destinations</a>
            <a href="{{ route('tour') }}" class="hover:text-yellow-300 transition font-medium">Tours</a>
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="hover:text-yellow-300 transition flex items-center font-medium">
                    Experiences
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform -translate-y-2"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform -translate-y-2" @click.away="open = false"
                    class="absolute mt-2 w-64 bg-white text-gray-800 rounded-lg shadow-lg py-3 z-50">
                    <a href="{{ route('activities') }}"
                        class="block px-6 py-3 text-base hover:bg-gray-100">Experiences</a>
                    <a href="{{ route('service') }}" class="block px-6 py-3 text-base hover:bg-gray-100">Service</a>
                    <a href="#" class="block px-6 py-3 text-base hover:bg-gray-100">Wine Tasting</a>
                </div>
            </div>
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="hover:text-yellow-300 transition flex items-center font-medium">
                    Info
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform -translate-y-2"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform -translate-y-2" @click.away="open = false"
                    class="absolute mt-2 w-64 bg-white text-gray-800 rounded-lg shadow-lg py-3 z-50">
                    <a href="#" class="block px-6 py-3 text-base hover:bg-gray-100">Visa Requirements</a>
                    <a href="#" class="block px-6 py-3 text-base hover:bg-gray-100">Weather Guide</a>
                    <a href="#" class="block px-6 py-3 text-base hover:bg-gray-100">Travel Tips</a>
                </div>
            </div>
            <a href="#" class="hover:text-yellow-300 transition font-medium">Gallery</a>
            <a href="#" class="hover:text-yellow-300 transition font-medium">Blog</a>
        </div>

        <!-- Contact Button -->
        <a href="{{ route('book') }}"
            class="hidden md:block bg-yellow-500 hover:bg-yellow-600 text-blue-900 px-8 py-3 rounded-full transition font-medium text-lg">Book
            Now</a>

        <!-- Animated Mobile Menu Button (Stays in the same position) -->
        <button @click="mobileMenuOpen = !mobileMenuOpen"
            class="md:hidden text-white z-40 p-2 fixed top-6 right-4 focus:outline-none" aria-label="Toggle menu">
            <div class="w-8 h-8 relative flex justify-center items-center">
                <!-- Top line -->
                <span class="absolute h-1 w-8 bg-white rounded-full transform transition-all duration-300"
                    :class="mobileMenuOpen ? 'rotate-45 translate-y-0' : '-translate-y-2'"></span>

                <!-- Middle line (disappears on open) -->
                <span class="absolute h-1 w-8 bg-white rounded-full transition-all duration-300"
                    :class="mobileMenuOpen ? 'opacity-0' : 'opacity-100'"></span>

                <!-- Bottom line -->
                <span class="absolute h-1 w-8 bg-white rounded-full transform transition-all duration-300"
                    :class="mobileMenuOpen ? '-rotate-45 translate-y-0' : 'translate-y-2'"></span>
            </div>
        </button>

        <!-- Enhanced Mobile Menu with Submenus -->
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform scale-95"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-95"
            class="md:hidden fixed inset-0 bg-blue-900 bg-opacity-95 flex flex-col items-center justify-center z-30">

            <div
                class="flex flex-col space-y-2 text-white text-2xl text-center w-full px-6 max-h-screen overflow-y-auto py-12">
                <a href="{{ route('desti') }}" @click="mobileMenuOpen = false"
                    class="py-4 hover:text-yellow-300 transition border-b border-blue-800">Destinations</a>
                <a href="#" @click="mobileMenuOpen = false"
                    class="py-4 hover:text-yellow-300 transition border-b border-blue-800">Tours</a>

                <!-- Experiences Mobile Submenu -->
                <div x-data="{ submenuOpen: false }" class="border-b border-blue-800">
                    <button @click="submenuOpen = !submenuOpen"
                        class="py-4 w-full text-left flex items-center justify-between hover:text-yellow-300 transition">
                        <span>Experiences</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform transition-transform"
                            :class="submenuOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="submenuOpen" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform translate-y-0"
                        x-transition:leave-end="opacity-0 transform -translate-y-2"
                        class="bg-blue-800 rounded-lg py-3 my-2">
                        <a href="{{ route('activities') }}" @click="mobileMenuOpen = false"
                            class="block py-3 px-4 text-lg hover:text-yellow-300 transition">Experiences</a>
                        <a href="{{ route('service') }}" @click="mobileMenuOpen = false"
                            class="block py-3 px-4 text-lg hover:text-yellow-300 transition">Service</a>
                        <a href="#" @click="mobileMenuOpen = false"
                            class="block py-3 px-4 text-lg hover:text-yellow-300 transition">Wine Tasting</a>
                    </div>
                </div>

                <!-- Info Mobile Submenu -->
                <div x-data="{ submenuOpen: false }" class="border-b border-blue-800">
                    <button @click="submenuOpen = !submenuOpen"
                        class="py-4 w-full text-left flex items-center justify-between hover:text-yellow-300 transition">
                        <span>Travel Info</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform transition-transform"
                            :class="submenuOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="submenuOpen" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform -translate-y-2"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 transform translate-y-0"
                        x-transition:leave-end="opacity-0 transform -translate-y-2"
                        class="bg-blue-800 rounded-lg py-3 my-2">
                        <a href="#" @click="mobileMenuOpen = false"
                            class="block py-3 px-4 text-lg hover:text-yellow-300 transition">Visa Requirements</a>
                        <a href="#" @click="mobileMenuOpen = false"
                            class="block py-3 px-4 text-lg hover:text-yellow-300 transition">Weather Guide</a>
                        <a href="#" @click="mobileMenuOpen = false"
                            class="block py-3 px-4 text-lg hover:text-yellow-300 transition">Travel Tips</a>
                    </div>
                </div>

                <a href="#" @click="mobileMenuOpen = false"
                    class="py-4 hover:text-yellow-300 transition border-b border-blue-800">Gallery</a>
                <a href="#" @click="mobileMenuOpen = false"
                    class="py-4 hover:text-yellow-300 transition border-b border-blue-800">Travel Blog</a>
                <a href="{{ route('book') }}" @click="mobileMenuOpen = false"
                    class="bg-yellow-500 text-blue-900 font-bold text-xl px-8 py-4 rounded-full transition mt-6 w-64 mx-auto">Book
                    Now</a>
            </div>
        </div>
    </nav>

    @yield('hero')
    <!-- Hero Content -->

</header>