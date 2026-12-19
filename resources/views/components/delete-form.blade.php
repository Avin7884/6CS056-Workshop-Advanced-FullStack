@props(['action', 'message' => 'Delete this record?'])

<form action="{{ $action }}" method="POST">
    @csrf
    @method('DELETE')
    <button class="cursor-pointer font-medium text-red-700 hover:text-red-900 hover:underline" onclick="return confirm('{{ $message }}')">Delete</button>
</form>
