<x-app-layout>
    @section('title', 'Destination')
    @section('main')
        <form action="{{ route('destination.sumit') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="w-full max-w-3xl mx-auto p-8">
                <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md border dark:border-gray-700">
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Destination</h1>

                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-700 dark:text-white mb-2">Destination Form</h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-gray-700 dark:text-white mb-1">Name</label>
                                <input type="text" id="first_name"
                                    class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                    name="name" value="{{ old('name') }}">
                            </div>
                            <div>
                                <label for="slug" class="block text-gray-700 dark:text-white mb-1">slug</label>
                                <input type="text" id="last_name"
                                    class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                    name="slug" value="{{ old('slug') }}">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="Price" class="block text-gray-700 dark:text-white mb-1">Price</label>
                                <input type="text" id="first_name"
                                    class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                    name="price" value="{{ old('price') }}">
                            </div>
                            <div>
                                <label for="time" class="block text-gray-700 dark:text-white mb-1">time</label>
                                <input type="text" id="last_name"
                                    class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                    name="time" value="{{ old('time') }}">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="description" class="block text-gray-700 dark:text-white mb-1">Description</label>
                            <input type="text" id="address"
                                class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                name="description" value="{{ old('description') }}">
                        </div>

                        <div class="mt-4">
                            <label for="country" class="block text-gray-700 dark:text-white mb-1">country</label>
                            <input type="text" id="zip"
                                class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                name="country" value="{{ old('country') }}">
                        </div>
                        <div class="mt-4">
                            <label for="region" class="block text-gray-700 dark:text-white mb-1">Region</label>
                            <input type="text" id="zip"
                                class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                name="region" value="{{ old('region') }}">
                        </div>
                        <div class="mt-4">
                            <label for="image" class="block text-gray-700 dark:text-white mb-1">image</label>
                            <input type="file" id="zip"
                                class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                name="image" value="{{ old('image') }}">
                        </div>

                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit"
                            class="bg-teal-500 text-white px-4 py-2 rounded-lg hover:bg-teal-700 dark:bg-teal-600 dark:text-white dark:hover:bg-teal-900">Sumit</button>
                    </div>
                </div>
            </div>
        </form>
    @endsection
</x-app-layout>