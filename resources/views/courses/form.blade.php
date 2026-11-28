<div class="form-grid">
    <label>Course name<input name="name" value="{{ old('name', $course->name ?? '') }}" required></label>
    <label>Duration (weeks)<input type="number" min="1" name="duration" value="{{ old('duration', $course->duration ?? '') }}" required></label>
    <label>Fee<input type="number" min="0" step="0.01" name="fee" value="{{ old('fee', $course->fee ?? '') }}" required></label>
    <label>Difficulty<select name="difficulty" required><option value="">Select a level</option>@foreach (['Beginner', 'Intermediate', 'Advanced'] as $level)<option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? '') === $level)>{{ $level }}</option>@endforeach</select></label>
    <label class="full-width">Description<textarea name="description" rows="5" required>{{ old('description', $course->description ?? '') }}</textarea></label>
</div>
