<x-app-layout>
    @section('title', 'Contact update')
    @section('main')
        <form action="{{ route('contact.update',$contact->id) }}" method="post">
            @csrf
                <div class="w-full max-w-3xl mx-auto p-8">
                    <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md border dark:border-gray-700">
                        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Contact</h1>

                        <div class="mb-6">
                            <h2 class="text-xl font-semibold text-gray-700 dark:text-white mb-2">Contact Update</h2>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="name" class="block text-gray-700 dark:text-white mb-1">Name</label>
                                    <input type="text" id="first_name"
                                        class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                        name="name" value="{{ old('name',$contact->name) }}">
                                </div>
                                <div>
                                    <label for="email" class="block text-gray-700 dark:text-white mb-1">Email</label>
                                    <input type="text" id="last_name"
                                        class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                        name="email" value="{{ old('email',$contact->email) }}">
                                </div>
                            </div>

                            <div class="mt-4">
                                <label for="Phone" class="block text-gray-700 dark:text-white mb-1">Phone</label>
                                <input type="text" id="address"
                                    class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                    name="phone" value={{ old('phone',$contact->phone) }}>
                            </div>

                            <div class="mt-4">
                                <div>
                                    <label for="message" class="block text-gray-700 dark:text-white mb-1">message</label>
                                    <input type="text" id="zip"
                                        class="w-full rounded-lg border py-2 px-3 dark:bg-gray-700 dark:text-white dark:border-none"
                                        name="message" value="{{ old('message',$contact->message) }}">
                                </div>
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