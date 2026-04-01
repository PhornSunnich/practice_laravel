<x-nav href="/">Homepage</x-nav>
<x-nav href="/about" :active="request()->is('about')">About</x-nav>
<x-nav href="/jobs" :active="request()->is('jobs')">Jobs</x-nav>
<x-nav href="/products" :active="request()->is('products')">Products</x-nav>
<x-nav href="/categories" :active="request()->is('categories')">Categories</x-nav>
<x-nav href="/project" :active="request()->is('project')">Project</x-nav>
<x-nav href="/employees" :active="request()->is('employees')">Employee</x-nav>



