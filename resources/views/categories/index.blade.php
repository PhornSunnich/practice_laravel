<x-layout ptitle="Categories">
    <x-slot:heading>Categories</x-slot>

    <div class="px-6 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-semibold text-gray-800">All Categories</h1>
            <a href="{{ route('categories.create') }}" 
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-medium flex items-center gap-2 transition">
                <span>+</span> New Category
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Code</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Name</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($categories as $category)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-5 text-gray-600">{{ $category->id }}</td>
                        <td class="px-6 py-5">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">
                                {{ $category->code }}
                            </span>
                        </td>
                        <td class="px-6 py-5 font-medium text-gray-800">{{ $category->name }}</td>
                        <td class="px-6 py-5 text-center">
                            <div class="flex justify-center gap-4 text-sm">
                                <a href="{{ route('categories.show', $category) }}" 
                                   class="text-blue-600 hover:text-blue-700 font-medium">View</a>
                                <a href="{{ route('categories.edit', $category) }}" 
                                   class="text-amber-600 hover:text-amber-700 font-medium">Edit</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Delete this category?')" 
                                            class="text-red-600 hover:text-red-700 font-medium">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layout>