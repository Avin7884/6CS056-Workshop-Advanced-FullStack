@props(['message' => session('success')])
@if ($message)
    <p class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-green-800" role="status">{{ $message }}</p>
@endif
