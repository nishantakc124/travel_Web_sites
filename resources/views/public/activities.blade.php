@extends('public.layouts.master')
@section('main')

  <body class="bg-gray-50 font-[Poppins] text-gray-800">

    @section('img')
      src="https://images.unsplash.com/photo-1506744038136-46273834b3fb"
    @endsection

    <section class="max-w-7xl mx-auto py-16 px-6">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900">Top Experiences</h2>
        <p class="text-gray-500 mt-2">From mountains to markets — choose your next unforgettable memory</p>
      </div>

      <div class="grid md:grid-cols-3 sm:grid-cols-2 gap-10">
        @foreach ($act as $a)
          <!-- Experience Card 1 -->
          <div
            class="bg-white rounded-2xl shadow hover:shadow-xl overflow-hidden transition transform hover:-translate-y-2">
            <img src="{{ asset('storage/'.$a->image) }}" class="w-full h-56 object-cover"
              alt="Beach Paradise">
            <div class="p-6">
              <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $a->name }}</h3>
              <p class="text-gray-500 text-sm mb-4">{{ $a->description }}</p>
              <div class="flex justify-between items-center">
                <span class="text-orange-500 font-semibold">$250 / day</span>
                <span class="text-yellow-400">⭐ 4.9</span>
              </div>
            </div>
          </div>
        @endforeach
    </section>

@endsection