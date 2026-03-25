<x-nav href="/">Homepage</x-nav>
<x-nav href="/about" :active="request()->is('about')">About</x-nav>
<x-nav href="/jobs" :active="request()->is('jobs')">Jobs</x-nav>
<x-nav href="/project" :active="request()->is('project')">Project</x-nav>
<x-nav href="/employees" :active="request()->is('employees')">Employee</x-nav>



