<x-layout ptitle="Register">
    <x-slot:heading>Create Account</x-slot>

    <form method="POST" action="/register" class="max-w-md mx-auto">
        @csrf

        @if (session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <h2 class="text-base/7 font-semibold text-gray-900">Register New Account</h2>
                <p class="mt-1 text-sm/6 text-gray-600">Fill in your details to create an account.</p>

                <div class="mt-10 grid grid-cols-1 gap-y-8">

                    <x-form-field>
                        <x-form-label for="name">Full Name</x-form-label>
                        <div class="mt-2">
                            <x-form-input 
                                id="name" 
                                name="name" 
                                placeholder="John Doe"
                                value="{{ old('name') }}" 
                                required>
                            </x-form-input>
                            <x-form-error name="name"></x-form-error>
                        </div>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="email">Email Address</x-form-label>
                        <div class="mt-2">
                            <x-form-input 
                                id="email" 
                                name="email" 
                                type="email" 
                                placeholder="you@example.com"
                                value="{{ old('email') }}" 
                                required>
                            </x-form-input>
                            <x-form-error name="email"></x-form-error>
                        </div>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="password">Password</x-form-label>
                        <div class="mt-2">
                            <x-form-input 
                                id="password" 
                                name="password" 
                                type="password" 
                                placeholder="••••••••"
                                required>
                            </x-form-input>
                            <x-form-error name="password"></x-form-error>
                        </div>
                    </x-form-field>

                    <x-form-field>
                        <x-form-label for="password_confirmation">Confirm Password</x-form-label>
                        <div class="mt-2">
                            <x-form-input 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                type="password" 
                                placeholder="••••••••"
                                required>
                            </x-form-input>
                            <x-form-error name="password_confirmation"></x-form-error>
                        </div>
                    </x-form-field>

                </div>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-x-6">
            <a href="/" class="text-sm font-semibold text-gray-600 hover:text-gray-900">Cancel</a>
            <x-form-button>Register</x-form-button>
        </div>
    </form>
</x-layout>