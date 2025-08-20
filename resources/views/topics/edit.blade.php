<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Topik</h2>
    </x-slot>

    <div class="p-6 mx-auto">
        <div class="py-8 px-4 mx-auto max-w-7xl lg:py-8">
            <h2 class="mb-6 text-2xl font-bold text-gray-900 dark:text-white">Edit Topik {{ $topik->topik }}</h2>
            <form action="{{ route('topics.update', $topik) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                    <div class="sm:col-span-2">
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Topik</label>
                        <input type="text" name="topik" id="name"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="" value="{{ $topik->topik }}" required="">
                    </div>
                </div>
                <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-primary-700 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-primary-800">
                    Submit
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
