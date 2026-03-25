<x-layout ptitle="Job Detail Page">
    <x-slot:heading>Job Detail</x-slot:heading>
    <a href="/jobs/{{$job['id']}}/edit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
        Edit
    </a>
    <h1 class="text-3xl font-bold mb-4 text-blue-700">
        Position : <b>{{$job['position']}}</b>
    </h1>
    <p>
        Salary : <b>{{$job['salary']}} USA</b> per month
    </p>
</x-layout>