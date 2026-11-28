@props(['action', 'message' => 'Delete this record?'])

<form action="{{ $action }}" method="POST">
    @csrf
    @method('DELETE')
    <button class="link-button danger" onclick="return confirm('{{ $message }}')">Delete</button>
</form>
