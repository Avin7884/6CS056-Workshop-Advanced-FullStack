@props(['name', 'label', 'value' => ''])
<label class="block text-sm font-medium text-gray-700 sm:col-span-2">
    {{ $label }}
    <textarea name="{{ $name }}" {{ $attributes->class(['mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200']) }}>{{ old($name, $value) }}</textarea>
    @error($name)<span class="mt-1 block text-sm text-red-600">{{ $message }}</span>@enderror
</label>
