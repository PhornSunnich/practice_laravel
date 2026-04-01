<x-layout ptitle="Create Product">
    <x-slot:heading>Create New Product</x-slot>

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="max-w-2xl">
        @csrf

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Category -->
        <x-form-field>
            <x-form-label for="cid">Category <span class="text-red-500">*</span></x-form-label>
            <select id="cid" name="cid" required 
                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Select Category</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->code }})</option>
                @endforeach
            </select>
        </x-form-field>

        <!-- Product Code -->
        <x-form-field>
            <x-form-label for="pcode">Product Code <span class="text-red-500">*</span></x-form-label>
            <x-form-input id="pcode" name="pcode" required placeholder="P001" />
        </x-form-field>

        <!-- Product Name -->
        <x-form-field>
            <x-form-label for="pname">Product Name <span class="text-red-500">*</span></x-form-label>
            <x-form-input id="pname" name="pname" required placeholder="iPhone 15" />
        </x-form-field>

        <!-- Unit -->
        <x-form-field>
            <x-form-label for="unit">Unit <span class="text-red-500">*</span></x-form-label>
            <x-form-input id="unit" name="unit" required placeholder="piece / pair / bottle" />
        </x-form-field>

        <!-- Cost -->
        <x-form-field>
            <x-form-label for="cost">Cost <span class="text-red-500">*</span></x-form-label>
            <x-form-input id="cost" name="cost" type="number" step="0.01" required placeholder="650.00" />
        </x-form-field>

        <!-- Price -->
        <x-form-field>
            <x-form-label for="price">Price <span class="text-red-500">*</span></x-form-label>
            <x-form-input id="price" name="price" type="number" step="0.01" required placeholder="899.00" />
        </x-form-field>

        <!-- Manager / Alert Qty / Note (optional) -->
        <x-form-field>
            <x-form-label for="mng">Manager</x-form-label>
            <x-form-input id="mng" name="mng" placeholder="John Doe" />
        </x-form-field>

        <x-form-field>
            <x-form-label for="alert_q">Alert Quantity</x-form-label>
            <x-form-input id="alert_q" name="alert_q" type="number" placeholder="10" />
        </x-form-field>

        <x-form-field>
            <x-form-label for="note">Note</x-form-label>
            <textarea id="note" name="note" rows="3"
                      class="block w-full rounded-md border-gray-300 shadow-sm"></textarea>
        </x-form-field>

        <!-- Image -->
        <x-form-field>
            <x-form-label for="image">Product Image</x-form-label>
            <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/jpg"
                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700">
        </x-form-field>

        <div class="mt-8">
            <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-medium transition">
                Save Product
            </button>
        </div>
    </form>
</x-layout>