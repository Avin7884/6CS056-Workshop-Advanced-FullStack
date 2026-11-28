<div class="form-grid">
    <x-form-input name="name" label="Course name" :value="$course->name ?? ''" required />
    <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration ?? ''" required />
    <x-form-input name="fee" label="Fee" type="number" min="0" step="0.01" :value="$course->fee ?? ''" required />
    <label>Difficulty<select name="difficulty" required><option value="">Select a level</option>@foreach (['Beginner', 'Intermediate', 'Advanced'] as $level)<option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? '') === $level)>{{ $level }}</option>@endforeach</select></label>
    <x-form-textarea name="description" label="Description" rows="5" :value="$course->description ?? ''" required />
</div>
