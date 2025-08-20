<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Daftar Topik</h2>
    </x-slot>

    <div class="p-6 max-w-7xl mx-auto mt-6">
        <a href="{{ route('topics.create') }}" class="bg-blue-500 text-white px-3 py-2 rounded">Tambah Topik</a>
        
        @if(session('ok'))
            <div class="mt-2 bg-green-100 text-green-800 p-2 rounded">
                {{ session('ok') }}
            </div>
        @endif

        <table class="min-w-full mt-4 border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">No.</th>
                    <th class="p-2 border">Nama Topik</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topik as $t)
                <tr>
                    <td class="border p-2 text-center">{{ $loop->iteration }}</td>
                    <td class="border p-2">{{ $t->topik }}</td>
                    <td class="border p-2 text-center">
                        <a href="{{ route('topics.edit', $t) }}" class="text-blue-600">Edit</a> |
                        <form action="{{ route('topics.destroy', $t) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
