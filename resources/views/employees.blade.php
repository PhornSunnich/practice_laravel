<x-layout ptitle="Employees Page">

    <x-slot:heading>Employees List</x-slot:heading>

    <a href="/" class="text-blue-600">← Back to Homepage</a>

    @if($employees->isNotEmpty())
        <ul class="list-none mt-4">
            @foreach($employees as $employee)
                <li class="mb-4 pb-3 border-b">
                    <strong>{{ $employee->name }}</strong><br>
                    Gender: {{ $employee->gender === 'M' ? 'Male' : 'Female' }}
                    • Phone: {{ $employee->phone }}<br>
                    <a href="/employees/{{ $employee->id }}" class="text-blue-600 text-sm">
                        (Detail)
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <p>No employees yet.</p>
    @endif

</x-layout>