<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-form-input name="name" label="Full name" :value="$student->name ?? ''" required />
    <x-form-input name="email" label="Email address" type="email" :value="$student->email ?? ''" required />
    <x-form-input name="phone" label="Phone number" :value="$student->phone ?? ''" required />
    <x-form-input name="date_of_birth" label="Date of birth" type="date" :value="isset($student) ? $student->date_of_birth->format('Y-m-d') : ''" required />
    <x-form-input wrapper-class="sm:col-span-2" name="address" label="Address" :value="$student->address ?? ''" required />
</div>
