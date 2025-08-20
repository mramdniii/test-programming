<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Tambah Dataset</h2>
    </x-slot>

    <div class="p-6 max-w-7xl mx-auto mt-6">
        <form method="POST" action="{{ route('datasets.store') }}" enctype="multipart/form-data">
            @csrf
            <select name="id_topik" required>
                @foreach($topik as $t)
                <option value="{{ $t->id_topik }}">{{ $t->topik }}</option>
                @endforeach
            </select>
            
            <input type="text" name="nama_dataset" placeholder="Nama Dataset" required>
            <textarea name="metadata_info" placeholder="Meta info"></textarea>
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required>
            
            <button type="submit" class="bg-red-900 text-black px-10 py-10">Simpan</button>
        </form>
    </div>
</x-app-layout>
