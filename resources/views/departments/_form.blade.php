<label for="name">Department name</label>
<input id="name" name="name" value="{{ old('name', $department->name) }}" required maxlength="255">
@error('name') <div class="errors">{{ $message }}</div> @enderror
