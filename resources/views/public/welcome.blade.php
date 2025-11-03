@extends('public.layouts.master')
@section('img')
    src="https://www.skyjetairtravel.co.uk/wp-content/uploads/2017/01/flight.jpg" alt="Australia beach sunset" class="w-full
    h-full object-cover opacity-70"
@endsection
@section('hero')
    <div class="relative container mx-auto px-4 flex items-center justify-start h-full min-h-72 md:min-h-screen z-10">
        <div class="max-w-2xl text-white mt-16 md:mt-0 md:pt-20 lg:pt-0">
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold leading-tight mb-4">
                Discover the magic<br>of Country
            </h1>
            <p class="text-xl md:text-2xl mb-8">Where adventure meets wonder in the land down under.</p>
            <a href="#"
                class="inline-block bg-yellow-500 hover:bg-yellow-600 text-blue-900 font-bold px-8 py-4 rounded-full transition text-lg">Start
                Your Journey</a>
        </div>
    </div>

    <!-- "Adventure awaits" Text -->
    <div class="absolute bottom-10 md:bottom-16 left-4 md:left-8 lg:left-16 z-0">
        <div class="cursive-text text-yellow-300 text-3xl md:text-5xl lg:text-6xl opacity-80">
            adventure<br>awaits<br>you
        </div>
    </div>
@endsection
@section('main')
    <title>Aussie Adventures - Explore the Land Down Under</title>

    <body class="overflow-x-hidden" x-data="{ lockScroll: false }" :class="{ 'overflow-hidden': lockScroll }">
        <!-- Explore Australia Section -->
        <section class="py-16 md:py-24">
            <div class="container mx-auto px-4">
                <div class="flex flex-col lg:flex-row items-center gap-12">
                    <!-- Text Content -->
                    <div class="w-full lg:w-1/2">
                        <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-8">Explore the wonders of Australia</h2>
                        <p class="text-lg text-gray-600 mb-8">
                            From the iconic Sydney Opera House to the breathtaking Great Barrier Reef, Australia offers
                            unforgettable experiences for every traveler. Plan your perfect Australian adventure with our
                            expert guides.
                        </p>
                        <ul class="space-y-6 mb-8">
                            <li class="flex items-center gap-4">
                                <div class="w-8 h-8 rounded-full bg-yellow-200 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-600"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <span class="text-gray-700">Iconic cities & landmarks</span>
                            </li>
                            <li class="flex items-center gap-4">
                                <div class="w-8 h-8 rounded-full bg-yellow-200 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-600"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path
                                            d="M13.24 7.289l-5.942 5.942a1.5 1.5 0 01-2.121 0l-2.121-2.121a1.5 1.5 0 012.121-2.121l1.061 1.061 4.882-4.882a1.5 1.5 0 012.121 2.121z" />
                                    </svg>
                                </div>
                                <span class="text-gray-700">Natural wonders & wildlife</span>
                            </li>
                            <li class="flex items-center gap-4">
                                <div class="w-8 h-8 rounded-full bg-yellow-200 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-600"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path
                                            d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z" />
                                    </svg>
                                </div>
                                <span class="text-gray-700">Cultural experiences & local cuisine</span>
                            </li>
                        </ul>
                        <a href="#"
                            class="inline-block border-2 border-gray-800 text-gray-800 hover:bg-gray-800 hover:text-white px-8 py-3 rounded-full transition duration-300">
                            View Destinations
                        </a>
                    </div>

                    <!-- Image and Decorative Elements -->
                    <div class="w-full lg:w-1/2 relative">
                        <div class="relative z-10">
                            <img src="https://images.pexels.com/photos/995765/pexels-photo-995765.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                                alt="Sydney Opera House" class="w-full rounded-lg shadow-xl">
                        </div>

                        <!-- Decorative Elements -->
                        <div class="absolute -right-4 -bottom-8 -z-10">
                            <div class="grid grid-cols-6 gap-2">
                                <div class="h-16 w-3 bg-blue-300 rounded-full"></div>
                                <div class="h-8 w-3 bg-green-500 rounded-full"></div>
                                <div class="h-12 w-3 bg-red-500 rounded-full"></div>
                                <div class="h-16 w-3 bg-yellow-500 rounded-full"></div>
                                <div class="h-10 w-3 bg-blue-500 rounded-full"></div>
                                <div class="h-6 w-3 bg-yellow-600 rounded-full"></div>

                                <div class="h-8 w-3 bg-blue-300 rounded-full"></div>
                                <div class="h-16 w-3 bg-green-500 rounded-full"></div>
                                <div class="h-10 w-3 bg-red-500 rounded-full"></div>
                                <div class="h-6 w-3 bg-yellow-500 rounded-full"></div>
                                <div class="h-12 w-3 bg-blue-500 rounded-full"></div>
                                <div class="h-8 w-3 bg-yellow-600 rounded-full"></div>

                                <div class="h-10 w-3 bg-blue-300 rounded-full"></div>
                                <div class="h-6 w-3 bg-green-500 rounded-full"></div>
                                <div class="h-12 w-3 bg-red-500 rounded-full"></div>
                                <div class="h-8 w-3 bg-yellow-500 rounded-full"></div>
                                <div class="h-16 w-3 bg-blue-500 rounded-full"></div>
                                <div class="h-10 w-3 bg-yellow-600 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <!-- Popular section -->
        <section class="py-16 bg-blue-50">
            <div class="text-center mb-12">
                <p class="text-orange-500 font-semibold uppercase tracking-wide">Uncover Place</p>
                <h2 class="text-4xl font-extrabold text-gray-800 mt-2">Popular Destination</h2>
                <p class="text-gray-500 mt-2">We offer a wide range of tour packages with various options and programs.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-10 max-w-7xl mx-auto px-6">
                <!-- Dubai Card -->
                <div class="relative rounded-[25px] overflow-hidden shadow-lg group">
                    <img src="https://www.agoda.com/wp-content/uploads/2024/07/dubai-uae-featured.jpg" alt="Dubai"
                        class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-300 rounded-[25px]" />
                    <div class="absolute bottom-0 left-0 right-0 p-5 bg-white/90 backdrop-blur-sm rounded-t-[25px] m-4">
                        <div
                            class="absolute top-[-16px] right-6 bg-orange-500 text-white text-xs font-semibold py-1 px-3 rounded-full">
                            ★★★★★</div>
                        <h3 class="text-lg font-extrabold text-gray-800">DUBAI</h3>
                        <p class="text-gray-600 text-sm mt-1">Dubai is a dynamic and modern city located in the United Arab
                            Emirates (UAE) on the southeast coast of the Persian Gulf.</p>
                    </div>
                </div>

                <!-- Nepal Card -->
                <div class="relative rounded-[25px] overflow-hidden shadow-lg group">
                    <img src="https://1.bp.blogspot.com/-Uj0gyfT1ib8/UVmginJTAuI/AAAAAAAAfvw/LNMkZ_1kr_o/s1600/Nepal+1.jpg"
                        alt="Nepal"
                        class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-300 rounded-[25px]" />
                    <div class="absolute bottom-0 left-0 right-0 p-5 bg-white/90 backdrop-blur-sm rounded-t-[25px] m-4">
                        <div
                            class="absolute top-[-16px] right-6 bg-orange-500 text-white text-xs font-semibold py-1 px-3 rounded-full">
                            ★★★★★</div>
                        <h3 class="text-lg font-extrabold text-gray-800">NEPAL</h3>
                        <p class="text-gray-600 text-sm mt-1">Nepal, a country of Asia, lies along the southern slopes of
                            the Himalayan mountain ranges.</p>
                    </div>
                </div>

                <!-- Malaysia Card -->
                <div class="relative rounded-[25px] overflow-hidden shadow-lg group">
                    <img src="https://cdn-imgix.headout.com/media/images/48588f1bb2cad675c99cc7b3dbf4a799-21008-kuala-lumpur-petronas-twin-towers-guided-tour-evening-experience-02.jpg"
                        alt="Malaysia"
                        class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-300 rounded-[25px]" />
                    <div class="absolute bottom-0 left-0 right-0 p-5 bg-white/90 backdrop-blur-sm rounded-t-[25px] m-4">
                        <div
                            class="absolute top-[-16px] right-6 bg-orange-500 text-white text-xs font-semibold py-1 px-3 rounded-full">
                            ★★★★★</div>
                        <h3 class="text-lg font-extrabold text-gray-800">MALAYSIA</h3>
                        <p class="text-gray-600 text-sm mt-1">Malaysia, in Southeast Asia, lies just north of the Equator
                            and is composed of two noncontiguous regions.</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <button onclick="location.href='{{ route('desti') }}'"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-full font-semibold text-sm tracking-wide">More
                    Destination</button>
            </div>
        </section>


        <!-- Steps Section -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-5xl font-bold text-gray-800 mb-4">Plan Your Country Adventure</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Follow these simple steps to create your perfect trip
                        to the land down under.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Step 1 -->
                    <div class="bg-white p-8 rounded-lg shadow-lg text-center relative">
                        <div
                            class="w-16 h-16 bg-yellow-500 text-blue-900 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">
                            1</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Choose Your Destinations</h3>
                        <p class="text-gray-600">Select from our curated list of must-see Australian locations and
                            attractions.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="bg-white p-8 rounded-lg shadow-lg text-center relative">
                        <div
                            class="w-16 h-16 bg-yellow-500 text-blue-900 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">
                            2</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Customize Your Experience</h3>
                        <p class="text-gray-600">Tailor your trip with experiences that match your interests and travel
                            style.</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="bg-white p-8 rounded-lg shadow-lg text-center relative">
                        <div
                            class="w-16 h-16 bg-yellow-500 text-blue-900 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">
                            3</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Book With Confidence</h3>
                        <p class="text-gray-600">Secure your adventure with our flexible booking options and price
                            guarantee.</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="bg-white p-8 rounded-lg shadow-lg text-center relative">
                        <div
                            class="w-16 h-16 bg-yellow-500 text-blue-900 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">
                            4</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Enjoy Australia</h3>
                        <p class="text-gray-600">Relax and enjoy your trip with 24/7 support from our local Australian
                            experts.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Compare Table Section -->
        <section class="py-16 bg-blue-50">
            <div class="text-center mb-12">
                <p class="text-orange-500 font-semibold uppercase tracking-wide">Offer & Discount</p>
                <h2 class="text-4xl font-extrabold text-gray-800 mt-2">Explore International Tour</h2>
                <p class="text-gray-500 mt-2">Explore the world with us. Begin your vacation with our curated tour packages
                    to different corners of the world.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto px-6">
                <!-- Destination Card -->
                <div class="relative rounded-2xl overflow-hidden shadow-lg group">
                    <img src="https://kongres-magazine.eu/wp-content/uploads/2013/10/bangkok_city.jpg" alt="Bangkok"
                        class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 p-5 text-white">
                        <p class="text-sm flex items-center space-x-2 opacity-80">
                            <span>🕒 5 Days</span>
                            <span>👥 Pax: 2 Min</span>
                            <span>📍 Thailand</span>
                        </p>
                        <h3 class="text-2xl font-bold mt-2">Bangkok and Pattaya</h3>
                        <p class="text-orange-400 font-semibold mt-1">Price: 69,999</p>
                    </div>
                </div>

                <!-- Maldives Card -->
                <div class="relative rounded-2xl overflow-hidden shadow-lg group">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=60"
                        alt="Maldives"
                        class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 p-5 text-white">
                        <p class="text-sm flex items-center space-x-2 opacity-80">
                            <span>🕒 4 Days</span>
                            <span>👥 Pax: 2 Min</span>
                            <span>📍 Maldives</span>
                        </p>
                        <h3 class="text-2xl font-bold mt-2">Trip to Maldives</h3>
                        <p class="text-orange-400 font-semibold mt-1">Price: 75,000</p>
                    </div>
                </div>

                <!-- Paris Card -->
                <div class="relative rounded-2xl overflow-hidden shadow-lg group">
                    <img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=800&q=60"
                        alt="Paris"
                        class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 p-5 text-white">
                        <p class="text-sm flex items-center space-x-2 opacity-80">
                            <span>🕒 6 Days</span>
                            <span>👥 Pax: 2 Min</span>
                            <span>📍 France</span>
                        </p>
                        <h3 class="text-2xl font-bold mt-2">Romantic Paris Tour</h3>
                        <p class="text-orange-400 font-semibold mt-1">Price: 89,000</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <button onclick="location.href='{{ route('activities') }}'" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-full font-semibold">View All
                    Packages</button>
            </div>
        </section>


        <!-- CTA Section -->
        <section class="py-16 bg-blue-900 text-white relative overflow-hidden">
            <!-- Decorative elements -->
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden opacity-10">
                <img src="/api/placeholder/1920/600?text=Australia+Map+Outline" alt="" class="w-full h-full object-cover">
            </div>

            <div class="container mx-auto px-4 relative z-10">
                <div class="max-w-3xl mx-auto text-center">
                    <h2 class="text-3xl md:text-5xl font-bold mb-6">Ready for the Adventure of a Lifetime?</h2>
                    <p class="text-xl mb-8">Book your Australian journey today and save up to 20% on selected tours when you
                        book before June.</p>
                    <a href="#"
                        class="inline-block bg-yellow-500 hover:bg-yellow-600 text-blue-900 font-bold text-xl px-10 py-4 rounded-full transition">
                        Book Your Adventure Now
                    </a>
                    <p class="mt-6 text-blue-200">No booking fees • Free cancellation • Best price guarantee</p>
                </div>
            </div>
        </section>


        <!-- Blogs Section -->
        <section class="blog-section">
            <div class="blog-header">
                <h2 class="blog-title">Latest Blogs</h2>
                <p class="blog-subtitle">Discover our latest insights, stories, and updates to help you stay informed
                    and inspired.</p>
            </div>

            <div class="blog-posts">
                <!-- Blog Post 1 - Technology -->
                <article class="blog-card">
                    <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                        alt="Circuit board with technology components" class="blog-card-image">
                    <div class="blog-card-content">
                        <span class="blog-card-category">Technology</span>
                        <h3 class="blog-card-title">The Future of Web Development in 2023</h3>
                        <p class="blog-card-excerpt">Explore the emerging trends and technologies that are shaping the
                            future of web development this year.</p>
                        <div class="blog-card-meta">
                            <span class="blog-card-date">June 15, 2023</span>
                            <span class="blog-card-author">
                                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=688&q=80"
                                    alt="Sarah Johnson" class="author-avatar">
                                Sarah Johnson
                            </span>
                        </div>
                    </div>
                </article>

                <!-- Blog Post 2 - Business -->
                <article class="blog-card">
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                        alt="Business team meeting" class="blog-card-image">
                    <div class="blog-card-content">
                        <span class="blog-card-category" style="background: #48bb78;">Business</span>
                        <h3 class="blog-card-title">5 Strategies for Growing Your Online Business</h3>
                        <p class="blog-card-excerpt">Learn proven strategies to scale your online business and reach new
                            customers effectively.</p>
                        <div class="blog-card-meta">
                            <span class="blog-card-date">June 10, 2023</span>
                            <span class="blog-card-author">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80"
                                    alt="Michael Chen" class="author-avatar">
                                Michael Chen
                            </span>
                        </div>
                    </div>
                </article>

                <!-- Blog Post 3 - Design -->
                <article class="blog-card">
                    <img src="https://images.unsplash.com/photo-1541462608143-67571c6738dd?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                        alt="Designer working on wireframes" class="blog-card-image">
                    <div class="blog-card-content">
                        <span class="blog-card-category" style="background: #9f7aea;">Design</span>
                        <h3 class="blog-card-title">UX Design Principles for Better Conversions</h3>
                        <p class="blog-card-excerpt">How applying fundamental UX principles can significantly improve
                            your website's conversion rates.</p>
                        <div class="blog-card-meta">
                            <span class="blog-card-date">June 5, 2023</span>
                            <span class="blog-card-author">
                                <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=761&q=80"
                                    alt="Emma Rodriguez" class="author-avatar">
                                Emma Rodriguez
                            </span>
                        </div>
                    </div>
                </article>
            </div>

            <div class="view-all-container">
                <a href="{{ route('blogs') }}" class="view-all-btn">View All Articles</a>
            </div>
        </section>

        <!-- Feedback Form Section -->
        <section class="bg-blue-50 dark:bg-slate-800" id="contact">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                <div class="mb-4">
                    <div class="mb-6 max-w-3xl text-center sm:text-center md:mx-auto md:mb-12">
                        <p class="text-base font-semibold uppercase tracking-wide text-blue-600 dark:text-blue-200">
                            Contact
                        </p>
                        <h2
                            class="font-heading mb-4 font-bold tracking-tight text-gray-900 dark:text-white text-3xl sm:text-5xl">
                            Get in Touch
                        </h2>
                        <p class="mx-auto mt-4 max-w-3xl text-xl text-gray-600 dark:text-slate-400">In hac habitasse platea
                            dictumst
                        </p>
                    </div>
                </div>
                <div class="flex items-stretch justify-center">
                    <div class="grid md:grid-cols-2">
                        <div class="h-full pr-6">
                            <p class="mt-3 mb-12 text-lg text-gray-600 dark:text-slate-400">
                                Class aptent taciti sociosqu ad
                                litora torquent per conubia nostra, per inceptos himenaeos. Duis nec ipsum orci. Ut
                                scelerisque
                                sagittis ante, ac tincidunt sem venenatis ut.
                            </p>
                            <ul class="mb-6 md:mb-0">
                                <li class="flex">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded bg-blue-900 text-gray-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="h-6 w-6">
                                            <path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"></path>
                                            <path
                                                d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div class="ml-4 mb-4">
                                        <h3 class="mb-2 text-lg font-medium leading-6 text-gray-900 dark:text-white">Our
                                            Address
                                        </h3>
                                        <p class="text-gray-600 dark:text-slate-400">1230 Maecenas Street Donec Road</p>
                                        <p class="text-gray-600 dark:text-slate-400">New York, EEUU</p>
                                    </div>
                                </li>
                                <li class="flex">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded bg-blue-900 text-gray-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="h-6 w-6">
                                            <path
                                                d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2">
                                            </path>
                                            <path d="M15 7a2 2 0 0 1 2 2"></path>
                                            <path d="M15 3a6 6 0 0 1 6 6"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4 mb-4">
                                        <h3 class="mb-2 text-lg font-medium leading-6 text-gray-900 dark:text-white">Contact
                                        </h3>
                                        <p class="text-gray-600 dark:text-slate-400">Mobile: +1 (123) 456-7890</p>
                                        <p class="text-gray-600 dark:text-slate-400">Mail: tailnext@gmail.com</p>
                                    </div>
                                </li>
                                <li class="flex">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded bg-blue-900 text-gray-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="h-6 w-6">
                                            <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path>
                                            <path d="M12 7v5l3 3"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4 mb-4">
                                        <h3 class="mb-2 text-lg font-medium leading-6 text-gray-900 dark:text-white">Working
                                            hours</h3>
                                        <p class="text-gray-600 dark:text-slate-400">Monday - Friday: 08:00 - 17:00</p>
                                        <p class="text-gray-600 dark:text-slate-400">Saturday &amp; Sunday: 08:00 - 12:00
                                        </p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="card h-fit max-w-6xl p-5 md:p-12" id="form">
                            <h2 class="mb-4 text-2xl font-bold dark:text-white">Ready to Get Started?</h2>
                            <form id="contactForm" action="{{ route('contact.sumit') }}" method="POST">
                                @csrf
                                <div class="mb-6">
                                    <div class="mx-0 mb-1 sm:mb-4">
                                        <div class="mx-0 mb-1 sm:mb-4">
                                            <label for="name" class="pb-1 text-xs uppercase tracking-wider"></label><input
                                                type="text" id="name" autocomplete="given-name" placeholder="Your name"
                                                class="mb-2 w-full rounded-md border border-gray-400 py-2 pl-2 pr-4 shadow-md dark:text-gray-300 sm:mb-0"
                                                name="name">
                                        </div>
                                        <div class="mx-0 mb-1 sm:mb-4">
                                            <label for="email" class="pb-1 text-xs uppercase tracking-wider"></label><input
                                                type="email" id="email" autocomplete="email"
                                                placeholder="Your email address"
                                                class="mb-2 w-full rounded-md border border-gray-400 py-2 pl-2 pr-4 shadow-md dark:text-gray-300 sm:mb-0"
                                                name="email">
                                        </div>
                                        <div class="mx-0 mb-1 sm:mb-4">
                                            <label for="text" class="pb-1 text-xs uppercase tracking-wider"></label><input
                                                type="text" id="phone" autocomplete=""
                                                placeholder="Your phone number"
                                                class="mb-2 w-full rounded-md border border-gray-400 py-2 pl-2 pr-4 shadow-md dark:text-gray-300 sm:mb-0"
                                                name="phone">
                                        </div>
                                    </div>
                                    <div class="mx-0 mb-1 sm:mb-4">
                                        <label for="textarea"
                                            class="pb-1 text-xs uppercase tracking-wider"></label><textarea id="textarea"
                                            name="message" cols="30" rows="5" placeholder="Write your message..."
                                            class="mb-2 w-full rounded-md border border-gray-400 py-2 pl-2 pr-4 shadow-md dark:text-gray-300 sm:mb-0"></textarea>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="submit"
                                        class="w-full bg-blue-800 text-white px-6 py-3 font-xl rounded-md sm:mb-0">Send
                                        Message</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </body>
@endsection