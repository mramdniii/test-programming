<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Dataset</h2>
    </x-slot>

    <div class="p-6 max-w-2xl mx-auto mt-6">
        <form action="{{ route('datasets.update', $dataset->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-2">Nama Dataset</label>
                <input type="text" name="nama_dataset" value="{{ $dataset->nama_dataset }}"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label class="block mb-2">Topik</label>
                <select name="id_topik" class="w-full border rounded p-2">
                    @foreach($topics as $topic)
                        <option value="{{ $topic->id_topik }}" @selected($topic->id_topik == $dataset->id_topik)>
                            {{ $topic->topik }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-2">File (kosongkan jika tidak diganti)</label>
                <input type="file" name="file" class="w-full border rounded p-2">
                <p class="text-sm text-gray-500">File saat ini: {{ $dataset->files }}</p>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('datasets.index') }}" class="bg-red-500 text-white px-4 py-2 rounded">Batal</a>
        </form>
    </div>
</x-app-layout>
