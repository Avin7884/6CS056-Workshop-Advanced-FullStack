@props(['name', 'label', 'type' => 'text', 'value' => '', 'wrapperClass' => ''])

<label class="{{ $wrapperClass }}">
    {{ $label }}
    <input name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $attributes }}>
    @error($name)<span class="field-error">{{ $message }}</span>@enderror
</label>
