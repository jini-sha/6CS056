@props(['action'])

<form action="{{ $action }}" method="POST" class="inline-block"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="rounded bg-red-100 px-3 py-2 text-sm text-red-700 hover:bg-red-200">Delete</button>
</form>
