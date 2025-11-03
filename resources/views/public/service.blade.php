@extends('public.layouts.master')
@section('img')
    src="https://static.vecteezy.com/system/resources/thumbnails/042/193/163/small_2x/ai-generated-ocean-sunset-background-free-photo.jpg"
@endsection
@section('main')
    <div>
        <!-- Services Section -->
        <section class="py-16">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-bold mb-10 text-center">What We Offer</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($service as $a)
                        <!-- Service 1 -->
                        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
                            <div class="text-blue-600 text-4xl mb-4">🏨</div>
                            <h3 class="text-xl font-semibold mb-2">{{ $a->name }}</h3>
                            <p class="text-gray-600">{{ $a->description }}</p>
                        </div>

                    @endforeach
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="bg-blue-600 text-white py-12 text-center">
            <h3 class="text-2xl font-semibold mb-4">Ready to plan your next trip?</h3>
            <a href="book-tour.html"
                class="bg-white text-blue-600 px-6 py-3 rounded-lg font-medium hover:bg-gray-200 transition">
                Book Your Tour Now
            </a>
        </section>

    </div>

@endsection