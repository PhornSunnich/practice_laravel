<x-layout ptitle="Category Detail">
    <x-slot:heading>Category Detail</x-slot>
    <p><strong>Code:</strong> {{ $category->code }}</p>
    <p><strong>Name:</strong> {{ $category->name }}</p>
    <a href="{{ route('categories.index') }}">Back</a>
</x-layout>