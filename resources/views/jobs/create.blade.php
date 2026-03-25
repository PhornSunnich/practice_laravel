<x-layout ptitle="Create Job">
    <x-slot:heading>Create Job</x-slot>
        <form method="POST" action="/jobs">
            @csrf
            <div class="space-y-12">
                <div class="border-b border-gray-900/10 pb-12">
                    <h2 class="text-base/7 font-semibold text-gray-900">Create New Job</h2>
                    <p class="mt-1 text-sm/6 text-gray-600">This information will be displayed publicly so be careful
                        what you share.</p>

                    <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                        <x-form-field>
                            <x-form-label for="position">
                                Job Position
                            </x-form-label>
                            <div class="mt-2">
                                <x-form-input id="position" name="position" placeholder="Khmer Teacher"
                                    value="{{old('position')}}" required></x-form-input>
                                <x-form-error name="position"></x-form-error>
                            </div>
                        </x-form-field>

                        <x-form-field>
                            <x-form-label for="salary">
                                Job Salary
                            </x-form-label>
                            <div class="mt-2">
                                <x-form-input id="salary" name="salary" placeholder="Khmer Teacher"
                                    value="{{old('salary')}}" required></x-form-input>
                                <x-form-error name="salary"></x-form-error>
                            </div>
                        </x-form-field>

                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-x-6">
                <a href="/jobs" class="text-sm/6 font-semibold text-gray-900">Cancel</a>
                <x-form-button >
                    Create Job
                </x-form-button>
            </div>
        </form>
</x-layout>