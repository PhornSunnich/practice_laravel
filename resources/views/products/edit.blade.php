<x-layout ptitle="Edit Product">
    <x-slot:heading>Edit Product</x-slot>

    <form method="POST" 
          action="{{ route('products.update', $product) }}" 
          enctype="multipart/form-data">
        
        @csrf
        @method('PUT')

        <x-form-field>
            <x-form-label for="cid">Category</x-form-label>
            <select id="cid" name="cid" class="block w-full rounded-md border-gray-300">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" 
                            {{ $cat->id == $product->cid ? 'selected' : '' }}>
                        {{ $cat->name }} ({{ $cat->code }})
                    </option>
                @endforeach
            </select>
        </x-form-field>

        <x-form-field>
            <x-form-label for="pcode">Product Code</x-form-label>
            <x-form-input id="pcode" name="pcode" value="{{ $product->pcode }}" required />
        </x-form-field>

        <x-form-field>
            <x-form-label for="pname">Product Name</x-form-label>
            <x-form-input id="pname" name="pname" value="{{ $product->pname }}" required />
        </x-form-field>

        <x-form-field>
            <x-form-label for="unit">Unit</x-form-label>
            <x-form-input id="unit" name="unit" value="{{ $product->unit }}" required />
        </x-form-field>

        <x-form-field>
            <x-form-label for="cost">Cost</x-form-label>
            <x-form-input id="cost" name="cost" type="number" step="0.01" value="{{ $product->cost }}" required />
        </x-form-field>

        <x-form-field>
            <x-form-label for="price">Price</x-form-label>
            <x-form-input id="price" name="price" type="number" step="0.01" value="{{ $product->price }}" required />
        </x-form-field>

        <x-form-field>
            <x-form-label for="mng">Manager</x-form-label>
            <x-form-input id="mng" name="mng" value="{{ $product->mng }}" />
        </x-form-field>

        <x-form-field>
            <x-form-label for="alert_q">Alert Quantity</x-form-label>
            <x-form-input id="alert_q" name="alert_q" type="number" value="{{ $product->alert_q }}" />
        </x-form-field>

        <x-form-field>
            <x-form-label for="note">Note</x-form-label>
            <textarea id="note" name="note" class="block w-full rounded-md border-gray-300">{{ $product->note }}</textarea>
        </x-form-field>

        <x-form-field>
            <x-form-label for="image">Image</x-form-label>
            @if($product->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         alt="Current image" class="w-32 h-32 object-cover rounded">
                </div>
            @endif
            <input type="file" name="image" id="image" class="block w-full">
            <p class="text-sm text-gray-500">Leave empty to keep current image</p>
        </x-form-field>

        <button type="submit" 
                class="bg-indigo-600 text-white px-6 py-3 rounded-md mt-8">
            Update Product
        </button>
    </form>
</x-layout>