@extends('public.layouts.master')
@section('img')
src="https://pix4free.org/assets/library/2021-01-20/originals/destinations.jpg"

@endsection
@section('main')
<body class="bg-gray-50 font-[Poppins] text-gray-900">

  <!-- Destination Section -->
  <section class="py-20" id="destination-sites">
    <div class="text-center mb-12">
      <p class="text-orange-500 font-semibold uppercase tracking-widest">Explore The World</p>
      <h2 class="text-4xl font-extrabold text-gray-900 mt-2">Our Top Destinations</h2>
      <p class="text-gray-500 mt-3 max-w-2xl mx-auto">
        Discover the most popular destinations around the world with exclusive travel plans and affordable prices.
      </p>
    </div>

    <!-- Destination Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 px-6 md:px-16 lg:px-24">
      @foreach ($desti as $a)
      <!-- Card 1 -->
      <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition transform hover:-translate-y-2">
        <img src="{{ asset('storage/'.$a->image) }}" alt="Dubai" class="w-full h-56 object-cover">
        <div class="p-6">
          <div class="flex justify-between items-center mb-2">
            <h3 class="text-lg font-bold text-gray-900">{{ $a->name }}</h3>
            <span class="text-orange-500 font-semibold">{{ $a->price }}</span>
          </div>
          <p class="text-gray-600 text-sm mb-4">{{ $a->time }}</p>
          <div class="flex justify-between items-center text-sm text-gray-500">
            <span>★★★★★ (4.9)</span>
            <button onclick="location.href='{{ route('detail',$a->id) }}'"  class="bg-orange-500 hover:bg-orange-600 text-white text-xs font-medium px-4 py-2 rounded-full">Book Now</button>
          </div>
        </div>
      </div>
      @endforeach

    </div>

    <!-- More Button -->
    <div class="mt-16 text-center">
      <button class="bg-orange-500 hover:bg-orange-600 text-white px-10 py-3 rounded-full font-semibold shadow-md transition">
        More Destinations
      </button>
    </div>
  </section>
@endsection