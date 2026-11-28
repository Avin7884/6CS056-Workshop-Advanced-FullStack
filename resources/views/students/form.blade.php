<div class="form-grid">
    <label>Full name<input name="name" value="{{ old('name', $student->name ?? '') }}" required></label>
    <label>Email address<input type="email" name="email" value="{{ old('email', $student->email ?? '') }}" required></label>
    <label>Phone number<input name="phone" value="{{ old('phone', $student->phone ?? '') }}" required></label>
    <label>Date of birth<input type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth->format('Y-m-d') : '') }}" required></label>
    <label class="full-width">Address<input name="address" value="{{ old('address', $student->address ?? '') }}" required></label>
</div>
