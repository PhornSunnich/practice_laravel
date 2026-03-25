<x-layout ptitle="Employee Detail">

    <x-slot:heading>Employee Detail</x-slot:heading>

    <div class="mt-4">
        <a href="/employees" class="text-blue-600">← Back to Employees List</a>
    </div>

    @if(!$employee)
        <p class="mt-8 text-red-600">Employee not found.</p>
    @else
        <div class="mt-6 bg-white p-6 border rounded shadow-sm max-w-2xl">

            <h2 class="text-2xl font-bold mb-4">{{ $employee->name }}</h2>

            <p><strong>Gender:</strong> {{ $employee->gender === 'M' ? 'Male' : 'Female' }}</p>
            <p><strong>Phone:</strong> {{ $employee->phone }}</p>
            <p><strong>Email:</strong> {{ $employee->email }}</p>
            <p><strong>Address:</strong> {{ $employee->address }}</p>
            <p class="mt-4"><strong>Note:</strong><br>{{ $employee->note ?: '—' }}</p>

        </div>
    @endif

</x-layout>