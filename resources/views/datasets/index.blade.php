<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Daftar Dataset</h2>
    </x-slot>

    <div class="p-6 max-w-7xl mx-auto mt-6">
        <a href="{{ route('datasets.create') }}" class="bg-blue-500 text-white px-3 py-2 rounded inline-block mb-6">Tambah Dataset</a>

        <table id="datasetsTable" class="min-w-full mt-8 border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Nama Dataset</th>
                    <th class="p-2 border">Topik</th>
                    <th class="p-2 border">Update Terakhir</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- DataTables akan isi otomatis --}}
            </tbody>
        </table>
    </div>

    @push('scripts')
        {{-- load jQuery dulu, baru DataTables --}}
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

        <script>
            $(document).ready(function() {
                $('#datasetsTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('datasets.data') }}',
                    columns: [
                        { data: 'id', name: 'id' },
                        { data: 'nama_dataset', name: 'nama_dataset' },
                        { data: 'topic', name: 'topic' },
                        { 
                            data: 'last_update', 
                            name: 'last_update',
                            render: function(data) {
                                // kalau null jangan error
                                if (!data) return '-';
                                return new Date(data).toLocaleString();
                            }
                        },
                        { 
                            data: 'aksi', 
                            name: 'aksi',
                            orderable: false, 
                            searchable: false,
                            render: function(data) {
                                // render tombol edit/hapus
                                return data;
                            }
                        },
                    ]
                });
            });
        </script>
    @endpush
</x-app-layout>
