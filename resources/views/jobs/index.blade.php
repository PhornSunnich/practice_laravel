<x-layout ptitle="Jobs Page">
    <x-slot:heading>Jobs List</x-slot:heading>
    <ul class="list-desc ml-8">
        @foreach($jobs as $job)
        <li>Position : <b>{{$job['position']}}</b>
            Salary <b>{{$job['salary']}} USA</b> per month
            ( <a href="/jobs/{{$job['id']}}" class="text-blue-500 hover:underline">
                Detail
            </a> )
        </li>
        @endforeach
    </ul>


</x-layout>