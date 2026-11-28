@props(['name', 'label', 'value' => ''])

<label class="full-width">
    {{ $label }}
    <textarea name="{{ $name }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @error($name)<span class="field-error">{{ $message }}</span>@enderror
</label>
