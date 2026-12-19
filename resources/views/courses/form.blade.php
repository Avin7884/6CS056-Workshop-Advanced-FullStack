<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-form-input name="name" label="Course name" :value="$course->name ?? ''" required />
    <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration ?? ''" required />
    <x-form-input name="fee" label="Fee" type="number" min="0" step="0.01" :value="$course->fee ?? ''" required />
    <label class="block text-sm font-medium text-gray-700">Difficulty<select class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" name="difficulty" required><option value="">Select a level</option>@foreach (['Beginner', 'Intermediate', 'Advanced'] as $level)<option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? '') === $level)>{{ $level }}</option>@endforeach</select>@error('difficulty')<span class="mt-1 block text-sm text-red-600">{{ $message }}</span>@enderror</label>
    <x-form-textarea name="description" label="Description" rows="5" :value="$course->description ?? ''" required />
</div>
