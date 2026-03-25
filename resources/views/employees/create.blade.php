<x-layout ptitle="Create Employee">
    <x-slot:heading>Create Employee</x-slot>

    <form method="POST" action="/employees">
        @csrf

        <h2>Create New Employee</h2>
        <p>Be careful what you share.</p>

        <div style="margin: 20px 0;">
            <label for="name">Name *</label><br>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required style="width: 100%; padding: 8px; margin-top: 5px;">
            @error('name')
                <p style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin: 20px 0;">
            <label for="email">Email *</label><br>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required style="width: 100%; padding: 8px; margin-top: 5px;">
            @error('email')
                <p style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin: 20px 0;">
            <label for="gender">Gender</label><br>
            <select id="gender" name="gender" style="width: 100%; padding: 8px; margin-top: 5px;">
                <option value="">Select</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <div style="margin: 20px 0;">
            <label for="phone">Phone</label><br>
            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>

        <div style="margin-top: 30px; text-align: right;">
            <a href="/employees" style="margin-right: 20px; color: #333; text-decoration: none;">Cancel</a>
            <button type="submit" style="padding: 10px 20px; background: #4f46e5; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Save
            </button>
        </div>
    </form>
</x-layout>