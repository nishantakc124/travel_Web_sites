<x-app-layout>
    @section('head', 'tour Edit')
    @section('main')
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('tour.update',$tour->id) }}" method="post"
                        style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px;align-items:start">
                        @csrf
                        <div style="display:flex;flex-direction:column;gap:6px">
                            <label for="status">status</label>
                            <input type="text" name="status" id="order" value="{{ old('status',$tour->status) }}">
                        </div>

                        <div style="display:flex;flex-direction:column;gap:6px">
                            <label for="title">Title</label>
                            <input type="text" name="title" value="{{ old('title',$tour->title) }}">

                            <label for="slug">slug</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug',$tour->slug) }}"
                                placeholder="">
                        </div>

                        <div style="display:flex;flex-direction:column;gap:6px">
                            <label for="description">description</label>
                            <input type="text" name="description"  value="{{ old('description',$tour->description) }}">

                            <label for="short_description">short_description</label>
                            <input type="text" name="short_description" id="short_description" value="{{ old('short_description',$tour->short_description) }}"
                                placeholder="">
                        </div>

                        <div style="display:flex;flex-direction:column;gap:6px">
                            <label for="published">published</label>
                            <input type="text" name="published"  value="{{ old('published',$tour->published) }}">

                            <label for="image_1">featured_image_1</label>
                            <input type="file" name="featured_image_1" id="image_1" value="{{ old('featured_image_1',$tour->featured_image_1) }}"
                                placeholder="">
                        </div>

                        <div style="display:flex;flex-direction:column;gap:6px">
                            <label for="time">time</label>
                            <input type="text" name="time"  value="{{ old('time',$tour->time) }}">

                            <label for="people">people</label>
                            <input type="text" name="people" id="people" value="{{ old('people',$tour->people) }}"
                                placeholder="">
                        </div>

                        <div style="display:flex;flex-direction:column;gap:6px">
                             <button type="submit"
                            style="background:#2563eb;color:white;padding:10px 14px;border-radius:8px;border:0;font-weight:700">Save</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>