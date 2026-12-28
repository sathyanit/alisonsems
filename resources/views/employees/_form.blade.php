<div class="form-row">
    <div>
        <label for="name">Name</label>
        <input id="name" name="name" value="{{ old('name', $employee->name) }}" required maxlength="255">
        @error('name') <div class="errors">{{ $message }}</div> @enderror
    </div>
    <div>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $employee->email) }}" required maxlength="255">
        @error('email') <div class="errors">{{ $message }}</div> @enderror
    </div>
    <div>
        <label for="phone_number">Phone number</label>
        <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number', $employee->phone_number) }}" required maxlength="30">
        @error('phone_number') <div class="errors">{{ $message }}</div> @enderror
    </div>
    <div>
        <label for="department_id">Department</label>
        <select id="department_id" name="department_id" required>
            <option value="">Select a department</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected((string) old('department_id', $employee->department_id) === (string) $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id') <div class="errors">{{ $message }}</div> @enderror
    </div>
    <div>
        <label for="date_of_birth">Date of birth</label>
        <input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $employee->date_of_birth?->format('Y-m-d')) }}" max="{{ now()->subDay()->format('Y-m-d') }}" required>
        @error('date_of_birth') <div class="errors">{{ $message }}</div> @enderror
    </div>
    <div>
        <label for="gender">Gender</label>
        <select id="gender" name="gender" required>
            <option value="">Select</option>
            @foreach (['female' => 'Female', 'male' => 'Male', 'non-binary' => 'Non-binary', 'prefer-not-to-say' => 'Prefer not to say'] as $value => $label)
                <option value="{{ $value }}" @selected(old('gender', $employee->gender) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('gender') <div class="errors">{{ $message }}</div> @enderror
    </div>
</div>
<label for="address">Address</label>
<textarea id="address" name="address" rows="3" required maxlength="2000">{{ old('address', $employee->address) }}</textarea>
@error('address') <div class="errors">{{ $message }}</div> @enderror
<label for="profile_photo">Profile photo</label>
<input id="profile_photo" name="profile_photo" type="file" accept="image/jpeg,image/png,image/webp">
<p class="muted-help">JPEG, PNG, or WebP; maximum 2 MB. Leave blank to keep the current photo.</p>
@error('profile_photo') <div class="errors">{{ $message }}</div> @enderror
@if ($employee->profile_photo_path)
    <img class="photo" src="{{ asset('storage/'.$employee->profile_photo_path) }}" alt="Current profile photo">
@endif
