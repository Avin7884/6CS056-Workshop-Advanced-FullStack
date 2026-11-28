@props(['message' => session('success')])

@if ($message)
    <p class="notice" role="status">{{ $message }}</p>
@endif
