@extends('public.layouts.master')
@section('img')
    src="https://www.maharanacab.com/wp-content/uploads/2018/09/india-tour-package.jpg"
@endsection
@section('main')
    <!-- Activities Section -->
    <section class="py-12">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold mb-8 text-center">Activities You’ll Enjoy</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($tour as $a )
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
                    <img src="{{ asset('storage/'.$a->featured_image_1) }}"
                    alt="Hiking" class="w-full h-48 object-cover">
                    <div class="p-5">
                        <h3 class="text-xl font-semibold mb-2">{{ $a->title }}</h3>
                        <p class="text-gray-600 mb-3">{{ $a->description }}</p>
                            <span class="text-blue-600 font-medium">Duration: {{ $a->time }}</span>
                        </div>
                    </div>
                    @endforeach
            </div>
        </div>
    </section>
@endsection