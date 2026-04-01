<x-layout ptitle="Product Detail">
    <x-slot:heading>Product Detail</x-slot>

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" 
                 alt="{{ $product->pname }}" 
                 class="w-full max-h-96 object-contain mb-6 rounded">
        @endif

        <p><strong>Product Code:</strong> {{ $product->pcode }}</p>
        <p><strong>Name:</strong> {{ $product->pname }}</p>
        <p><strong>Category:</strong> {{ $product->category->name ?? 'N/A' }} ({{ $product->category->code ?? '' }})</p>
        <p><strong>Unit:</strong> {{ $product->unit }}</p>
        <p><strong>Cost:</strong> ${{ number_format($product->cost, 2) }}</p>
        <p><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
        <p><strong>Manager:</strong> {{ $product->mng ?? 'N/A' }}</p>
        <p><strong>Alert Quantity:</strong> {{ $product->alert_q ?? 'N/A' }}</p>
        <p><strong>Note:</strong> {{ $product->note ?? 'No note' }}</p>

        <div class="mt-10">
            <a href="{{ route('products.edit', $product) }}" 
               class="bg-yellow-500 text-white px-6 py-2 rounded-md mr-4">
                Edit
            </a>
            <a href="{{ route('products.index') }}" 
               class="bg-gray-600 text-white px-6 py-2 rounded-md">
                Back to List
            </a>
        </div>
    </div>
</x-layout>