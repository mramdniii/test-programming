<div class="flex space-x-2">
    <a href="{{ route('datasets.edit', $row->id) }}" 
       class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
       Edit
    </a>
    <form action="{{ route('datasets.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
        @csrf
        @method('DELETE')
        <button type="submit" 
            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
            Hapus
        </button>
    </form>
</div>
