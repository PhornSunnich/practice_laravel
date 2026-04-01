<x-layout ptitle="Products">
    <x-slot:heading>Products</x-slot>

    <div class="px-6 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-semibold text-gray-800">All Products</h1>
            <a href="{{ route('products.create') }}" 
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-medium flex items-center gap-2 transition">
                <span>+</span> New Product
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Code</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Category</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600">Price</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-600">Image</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-5 text-gray-600">{{ $product->id }}</td>
                        <td class="px-6 py-5 font-mono text-gray-700">{{ $product->pcode }}</td>
                        <td class="px-6 py-5 font-medium text-gray-800">{{ $product->pname }}</td>
                        <td class="px-6 py-5 text-gray-600">
                            {{ $product->category->name ?? '—' }}
                        </td>
                        <td class="px-6 py-5 text-right font-medium text-emerald-600">
                            ${{ number_format($product->price, 2) }}
                        </td>
                        <td class="px-6 py-5 text-center">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->pname }}"
                                     class="w-14 h-14 object-cover rounded-xl shadow-sm mx-auto">
                            @else
                                <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 text-xs mx-auto">
                                    No image
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-5 text-center">
                            <div class="flex justify-center gap-4 text-sm">
                                <a href="{{ route('products.show', $product) }}" 
                                   class="text-blue-600 hover:text-blue-700">View</a>
                                <a href="{{ route('products.edit', $product) }}" 
                                   class="text-amber-600 hover:text-amber-700">Edit</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Delete this product?')" 
                                            class="text-red-600 hover:text-red-700">Delete</button>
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