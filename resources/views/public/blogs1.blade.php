@extends('public.layouts.master')
@section('img')
    src="{{ asset('storage/' . $blogs->featured_image_1) }}" class="w-full h-full object-cover opacity-70"
@endsection
@section('main')
    <div class="bg-slate-900 text-slate-100 min-h-screen py-12">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Article column -->
                <article class="lg:col-span-2 space-y-6">
                    <!-- Hero -->
                    <header class="relative rounded-xl overflow-hidden shadow-lg">
                        <img src="{{ asset('storage/' . $blogs->featured_image_1) }}" alt="{{ $blogs->short_description }}"
                            class="w-full h-80 md:h-[420px] object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 right-6 flex items-end justify-between">
                            <div class="flex items-center gap-4">
                                <img src="{{ asset('storage/' . $blogs->featured_image_1) }}" alt="author"
                                    class="w-12 h-12 rounded-full object-cover ring-2 ring-white/20">
                                <div>
                                    <div class="font-semibold text-white">Niahan</div>
                                    <div class="text-sm text-slate-300">Oct 17, 2025 • 8 min read</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="inline-block bg-black/30 px-3 py-1 rounded text-sm text-slate-200">
                                    {{ Str::limit($blogs->description, 80) }}</div>
                            </div>
                        </div>
                        <div class="absolute left-6 top-6">
                            <h1 class="text-2xl md:text-3xl lg:text-4xl font-serif text-white leading-tight max-w-2xl">
                                {{ $blogs->short_description }}</h1>
                        </div>
                    </header>

                    <!-- Body -->
                    <main class="prose prose-invert max-w-none mt-4">
                        <p class="lead text-slate-200">{{ $blogs->description }}</p>

                        <nav class="bg-slate-800/40 p-4 rounded mb-4">
                            <strong class="block text-sm text-slate-300 mb-2">On this page</strong>
                            <ol class="list-decimal list-inside text-slate-300 text-sm space-y-1">
                                <li><a href="#why" class="text-slate-200 hover:underline">Why immersion matters</a></li>
                                <li><a href="#routine" class="text-slate-200 hover:underline">Designing an effective
                                        routine</a></li>
                                <li><a href="#tools" class="text-slate-200 hover:underline">Top tools & apps</a></li>
                                <li><a href="#plan" class="text-slate-200 hover:underline">30-day micro-plan</a></li>
                            </ol>
                        </nav>

                        <article>
                            <h2 id="why">Why immersion matters</h2>
                            <p>The fastest way to get better at German is to increase meaningful exposure — listening,
                                reading, speaking, and writing. That doesn’t always mean moving countries. You can build
                                immersion into your day with targeted activities that force recall and production.</p>

                            <blockquote class="border-l-4 border-sky-500 pl-4 text-slate-300 italic">Tip: If you can speak
                                or type for 5 minutes every day about anything in German, you will improve faster than doing
                                30 minutes of passive study once a week.</blockquote>

                            <h2 id="routine">Designing an effective routine</h2>
                            <h3 class="text-lg">Daily micro-habits</h3>
                            <p>Make small, concrete actions: 10 new words with spaced repetition, 5 minutes of shadowing a
                                podcast, 5 minutes of speaking to an AI or language partner. The consistency is what
                                matters.</p>

                            <h3>Weekly review</h3>
                            <p>At the end of the week, produce something longer: write a short journal entry in German or
                                record a 2–3 minute voice note summarizing your week.</p>

                            <h2 id="tools">Top tools & apps</h2>
                            <p>Use a mix of structured lessons, conversation partners, and SRS for vocabulary. Examples:
                                Babbel, Langua (AI speaking practice), Tandem (language exchange), Anki or Memrise for SRS.
                            </p>

                            <h2 id="plan">30-day micro-plan</h2>
                            <ol class="list-decimal list-inside space-y-2">
                                <li>Days 1–10: Focus on high-frequency vocabulary & basic grammar (20–30 minutes/day).</li>
                                <li>Days 11–20: Add speaking practice — 5–10 minutes/day with AI or partner.</li>
                                <li>Days 21–30: Start producing longer output (journals, voice notes) and review weaknesses.
                                </li>
                            </ol>

                            <h2>Conclusion</h2>
                            <p>Use the structure above as a template for a single in-depth blog article. Replace images,
                                tweak copy, and add your own examples to make it personal and actionable.</p>

                            <footer class="flex items-center justify-between mt-8">
                                <div class="text-sm text-slate-300">Liked this article? Share it — or save it for later.
                                </div>
                                <div class="flex items-center gap-2">
                                    <button class="px-3 py-1 rounded bg-slate-800 text-slate-200">Share</button>
                                    <button class="px-3 py-1 rounded bg-slate-800 text-slate-200">Save</button>
                                </div>
                            </footer>
                        </article>

                        <section class="mt-8">
                            <h3 class="text-lg font-semibold text-slate-100 mb-3">Comments</h3>
                            <div class="space-y-4">
                                <div class="p-4 bg-slate-800 rounded">
                                    <div class="font-semibold">Lena <small class="text-sm text-slate-400">• Oct 16,
                                            2025</small></div>
                                    <p class="mt-2 text-slate-300">Great tips — the 5-minute speaking trick really works!
                                    </p>
                                </div>
                                <div class="p-4 bg-slate-800 rounded">
                                    <div class="font-semibold">Markus <small class="text-sm text-slate-400">• Oct 12,
                                            2025</small></div>
                                    <p class="mt-2 text-slate-300">Could you add recommended podcasts for A2 level?</p>
                                </div>
                            </div>
                        </section>
                    </main>
                </article>

                <!-- Sidebar -->
                <aside class="space-y-6">
                    <div class="bg-slate-800 rounded-xl p-4 sticky top-24">
                        <div class="text-sm text-slate-400">About the author</div>
                        <div class="mt-2 font-semibold text-white">Niahan</div>
                        <div class="text-sm text-slate-300 mt-2">Language learner & front-end tinkerer. I make small,
                            practical guides for people learning German.</div>
                        <div class="flex flex-wrap gap-2 mt-3">
                            <span class="text-xs bg-slate-700 px-2 py-1 rounded">German</span>
                            <span class="text-xs bg-slate-700 px-2 py-1 rounded">Study</span>
                            <span class="text-xs bg-slate-700 px-2 py-1 rounded">AI</span>
                        </div>
                    </div>

                    <div class="bg-slate-800 rounded-xl p-4">
                        <div class="text-sm text-slate-400">Suggested reads</div>
                        <div class="mt-3 space-y-3">
                            <a href="#" class="flex items-center gap-3">
                                <img src="{{ asset('storage/' . $blogs->featured_image_1) }}" alt="post"
                                    class="w-16 h-12 object-cover rounded">
                                <div class="text-sm text-slate-200">5 Quick Ways to Practice Speaking</div>
                            </a>
                            <a href="#" class="flex items-center gap-3">
                                <img src="{{ asset('storage/' . $blogs->featured_image_1) }}" alt="post"
                                    class="w-16 h-12 object-cover rounded">
                                <div class="text-sm text-slate-200">Best Podcasts for A2–B1 Learners</div>
                            </a>
                        </div>
                    </div>

                    <div class="bg-slate-800 rounded-xl p-4">
                        <div class="text-sm text-slate-400">Subscribe</div>
                        <form class="mt-3 flex gap-2">
                            <input placeholder="Email"
                                class="flex-1 px-3 py-2 rounded bg-slate-700 text-slate-100 border border-slate-700 focus:outline-none" />
                            <button type="button" class="px-4 py-2 bg-yellow-500 text-slate-900 rounded">Subscribe</button>
                        </form>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection