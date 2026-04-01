<x-layout ptitle="Create Category">
    <x-slot:heading>Create New Category</x-slot>

    <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        <x-form-field>
            <x-form-label for="code">Code</x-form-label>
            <x-form-input id="code" name="code" required />
        </x-form-field>

        <x-form-field>
            <x-form-label for="name">Name</x-form-label>
            <x-form-input id="name" name="name" required />
        </x-form-field>

        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-md mt-6">Save Category</button>
    </form>
</x-layout>