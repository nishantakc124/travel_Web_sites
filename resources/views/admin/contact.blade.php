<x-app-layout>
    @section('title', 'Contact Overview')
    @section('link')
        <a href="{{ route('contactcreate') }}">
            <button class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">
                <i>+Create</i>
            </button>
        </a>
    @endsection
    @section('main')
        <table class="min-w-full divide-y divide-gray-200 overflow-x-auto">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Name
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Phone
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Email
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($contact as $a)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $a->name }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $a->email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span
                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                {{ $a->phone }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $a->email }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap  text-sm font-medium">
                            <a href="{{ route('contactedit', $a->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            <form action="{{ route('contactdel', $a->id) }}" method="post">
                                @csrf
                                @method('Delete')
                                <a  class="ml-2 text-red-600 hover:text-red-900">Delete</a>
                            </form>
                        </td>
                    </tr>

                @endforeach
            </tbody>
        </table>
    @endsection
</x-app-layout>