<x-layout ptitle="Register">
    <x-slot:heading>Register</x-slot>
        <form method="POST" action="/register">
            @csrf
            <div class="space-y-12">
                <div class="border-b border-gray-900/10 pb-12">
                    <h2 class="text-base/7 font-semibold text-gray-900">Register</h2>
                    <p class="mt-1 text-sm/6 text-gray-600">Please enter your details to create an account.</p>

                    <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                        <x-form-field>
                            <x-form-label for="full_name">
                                Full Name
                            </x-form-label>
                            <div class="mt-2">
                                <x-form-input id="full_name" name="full_name" placeholder="John Doe"
                                    value="{{old('full_name')}}" required></x-form-input>
                                <x-form-error name="full_name"></x-form-error>
                            </div>
                        </x-form-field>

                        <x-form-field>
                            <x-form-label for="email">
                                Email
                            </x-form-label>
                            <div class="mt-2">
                                <x-form-input id="email" name="email" type="email" placeholder="you@example.com"
                                    value="{{old('email')}}" required></x-form-input>
                                <x-form-error name="email"></x-form-error>
                            </div>
                        </x-form-field>

                        <x-form-field>
                            <x-form-label for="password">
                                Password
                            </x-form-label>
                            <div class="mt-2">
                                <x-form-input id="password" name="password" type="password" placeholder="••••••••"
                                    value="{{old('password')}}" required></x-form-input>
                                <x-form-error name="password"></x-form-error>
                            </div>
                        </x-form-field>

                        <x-form-field>
                            <x-form-label for="confirm_password">
                                Confirm Password
                            </x-form-label>
                            <div class="mt-2">
                                <x-form-input id="confirm_password" name="password_confirmation" type="password" placeholder="••••••••"
                                    value="{{old('confirm_password')}}" required></x-form-input>
                                <x-form-error name="confirm_password"></x-form-error>
                            </div>
                        </x-form-field>


                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-x-6">
                <a href="/jobs" class="text-sm/6 font-semibold text-gray-900">Cancel</a>
                <x-form-button >
                    Register
                </x-form-button>
            </div>
        </form>
</x-layout>