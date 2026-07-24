<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Poliklinik</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-end mb-4">
                    <a href="{{ route('polyclinics.create') }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">+ Tambah Poliklinik</a>
                </div>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Nama</th>
                            <th class="px-4 py-2 text-left">Biaya</th>
                            <th class="px-4 py-2 text-left">Deskripsi</th>
                            <th class="px-4 py-2 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($polyclinics as $poly)
                            <tr>
                                <td class="px-4 py-2">{{ $poly->name }}</td>
                                <td class="px-4 py-2">Rp {{ number_format($poly->cost, 0, ',', '.') }}</td>
                                <td class="px-4 py-2">{{ $poly->description }}</td>
                                <td class="px-4 py-2 space-x-2 whitespace-nowrap">
                                    <a href="{{ route('polyclinics.edit', $poly) }}" class="text-yellow-600">Edit</a>
                                    <form action="{{ route('polyclinics.destroy', $poly) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-4 text-center text-gray-500">Belum ada data poliklinik.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $polyclinics->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
