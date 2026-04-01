<x-layout ptitle="Edit Category">
    <x-slot:heading>Edit Category</x-slot>

    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf @method('PUT')
        <x-form-field>
            <x-form-label for="code">Code</x-form-label>
            <x-form-input id="code" name="code" value="{{ $category->code }}" required />
        </x-form-field>

        <x-form-field>
            <x-form-label for="name">Name</x-form-label>
            <x-form-input id="name" name="name" value="{{ $category->name }}" required />
        </x-form-field>

        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-md mt-6">Update Category</button>
    </form>
</x-layout>