@extends('public.layouts.master')
@section('img')
src="{{ asset('storage/'.$desti->image) }}"
@endsection
@section('main')
<body class="bg-gray-50 font-[Poppins] text-gray-800">

  <!-- Hero Section -->
   @section('img')
   src="{{ asset('storage/'.$desti->image) }}" alt=".."
   <section class="relative h-[60vh] overflow-hidden">
       <div class="absolute inset-0 flex flex-col justify-center items-center text-center text-white">
           <h1 class="text-4xl md:text-6xl font-bold mb-3">{{ $desti->name }}</h1>
           <p class="text-lg md:text-xl text-gray-200 max-w-2xl">{{$desti->description}}</p>
        </div>
    </section>
    @endsection

  <!-- Country Overview -->
  <section class="max-w-6xl mx-auto py-16 px-6">
    <h2 class="text-3xl font-bold mb-4 text-gray-900">About {{ $desti->name }}</h2>
    <p class="text-gray-600 leading-relaxed mb-6">
     {{ $desti->description }}
    </p>

    <div class="grid md:grid-cols-3 gap-6 mt-10">
      <div class="bg-white p-6 rounded-2xl shadow-md text-center">
        <h3 class="text-lg font-bold text-gray-900 mb-1">Best Time to Visit</h3>
        <p class="text-gray-500 text-sm">March – May (Spring) and September – November (Autumn)</p>
      </div>
      <div class="bg-white p-6 rounded-2xl shadow-md text-center">
        <h3 class="text-lg font-bold text-gray-900 mb-1">Average Temperature</h3>
        <p class="text-gray-500 text-sm">10°C – 25°C depending on season</p>
      </div>
      <div class="bg-white p-6 rounded-2xl shadow-md text-center">
        <h3 class="text-lg font-bold text-gray-900 mb-1">Currency</h3>
        <p class="text-gray-500 text-sm">Rupee (r)</p>
      </div>
    </div>
  </section>

  <!-- Travel Packages -->
  <section class="bg-white py-16 px-6">
    <div class="max-w-6xl mx-auto text-center mb-10">
      <h2 class="text-3xl font-bold text-gray-900">Travel Packages & Prices</h2>
      <p class="text-gray-500 mt-2">Choose a plan that fits your adventure style</p>
    </div>

    <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">

      <!-- Basic Plan -->
      <div class="bg-gray-50 p-8 rounded-3xl shadow hover:shadow-xl transition transform hover:-translate-y-2">
        <h3 class="text-xl font-bold text-gray-900 mb-3">Basic Plan</h3>
        <p class="text-gray-500 mb-6">Perfect for solo travelers and budget explorers</p>
        <ul class="text-gray-600 text-sm text-left mb-6 space-y-2">
          <li>✅ 4 Days / 3 Nights</li>
          <li>✅ 3-Star Hotel</li>
          <li>✅ Breakfast Included</li>
          <li>✅ City Tour Guide</li>
        </ul>
        <div class="text-3xl font-bold text-orange-500 mb-4">$699</div>
        <button onclick="location.href='{{ route('book') }}'" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-full font-semibold">Book Now</button>
      </div>

      <!-- Standard Plan -->
      <div class="bg-orange-500 text-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
        <h3 class="text-xl font-bold mb-3">Standard Plan</h3>
        <p class="opacity-90 mb-6">Best for couples and small families</p>
        <ul class="text-sm text-left mb-6 space-y-2">
          <li>✅ 6 Days / 5 Nights</li>
          <li>✅ 4-Star Hotel + Transport</li>
          <li>✅ All Meals Included</li>
          <li>✅ Local & Cultural Tours</li>
        </ul>
        <div class="text-3xl font-bold mb-4">$999</div>
        <button onclick="location.href='{{ route('book') }}'" class="bg-white text-orange-600 hover:bg-gray-100 px-8 py-3 rounded-full font-semibold">Book Now</button>
      </div>

      <!-- Premium Plan -->
      <div class="bg-gray-50 p-8 rounded-3xl shadow hover:shadow-xl transition transform hover:-translate-y-2">
        <h3 class="text-xl font-bold text-gray-900 mb-3">Premium Plan</h3>
        <p class="text-gray-500 mb-6">For those seeking a luxury experience</p>
        <ul class="text-gray-600 text-sm text-left mb-6 space-y-2">
          <li>✅ 8 Days / 7 Nights</li>
          <li>✅ 5-Star Luxury Hotel</li>
          <li>✅ Private Tours & Chauffeur</li>
          <li>✅ All-Inclusive Meals & Flights</li>
        </ul>
        <div class="text-3xl font-bold text-orange-500 mb-4">$1,499</div>
        <button onclick="location.href='{{ route('book') }}'" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-full font-semibold">Book Now</button>
      </div>
    </div>
  </section>

  <!-- Included Features -->
  <section class="max-w-6xl mx-auto py-16 px-6">
    <h2 class="text-3xl font-bold text-gray-900 text-center mb-10">What’s Included</h2>

    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8">
      <div class="flex items-start gap-4">
        <span class="text-orange-500 text-2xl">🏨</span>
        <p><span class="font-semibold">Accommodation:</span> Stay in comfortable hotels with great service.</p>
      </div>
      <div class="flex items-start gap-4">
        <span class="text-orange-500 text-2xl">🍱</span>
        <p><span class="font-semibold">Food:</span> Daily breakfast, lunch, and dinner included.</p>
      </div>
      <div class="flex items-start gap-4">
        <span class="text-orange-500 text-2xl">🚗</span>
        <p><span class="font-semibold">Transport:</span> Local transfers and guided tours included.</p>
      </div>
      <div class="flex items-start gap-4">
        <span class="text-orange-500 text-2xl">🎟️</span>
        <p><span class="font-semibold">Tickets:</span> Entry passes to major tourist attractions.</p>
      </div>
      <div class="flex items-start gap-4">
        <span class="text-orange-500 text-2xl">🧭</span>
        <p><span class="font-semibold">Guide:</span> English-speaking professional tour guide.</p>
      </div>
      <div class="flex items-start gap-4">
        <span class="text-orange-500 text-2xl">💬</span>
        <p><span class="font-semibold">Support:</span> 24/7 customer support for your journey.</p>
      </div>
    </div>
  </section>
@endsection