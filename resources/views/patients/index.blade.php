<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Pasien
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-4">
                    <form method="GET" class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nama / no. RM"
                               class="border-gray-300 rounded-md shadow-sm text-sm">
                        <button type="submit" class="px-4 py-2 bg-gray-700 text-white rounded-md text-sm">Cari</button>
                    </form>
                    <a href="{{ route('patients.create') }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">+ Tambah Pasien</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">No. RM</th>
                                <th class="px-4 py-2 text-left">Foto</th>
                                <th class="px-4 py-2 text-left">Nama</th>
                                <th class="px-4 py-2 text-left">Gender</th>
                                <th class="px-4 py-2 text-left">Umur</th>
                                <th class="px-4 py-2 text-left">Alamat</th>
                                <th class="px-4 py-2 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($patients as $patient)
                                <tr>
                                    <td class="px-4 py-2">{{ $patient->no }}</td>
                                    <td class="px-4 py-2">
                                        @if ($patient->photo)
                                            <img src="{{ Storage::url($patient->photo) }}" class="w-10 h-10 rounded-full object-cover">
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2">{{ $patient->name }}</td>
                                    <td class="px-4 py-2">{{ $patient->gender }}</td>
                                    <td class="px-4 py-2">{{ $patient->age }}</td>
                                    <td class="px-4 py-2">{{ $patient->address }}</td>
                                    <td class="px-4 py-2 space-x-2 whitespace-nowrap">
                                        <a href="{{ route('patients.show', $patient) }}" class="text-blue-600">Detail</a>
                                        <a href="{{ route('patients.edit', $patient) }}" class="text-yellow-600">Edit</a>
                                        <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-4 text-center text-gray-500">Belum ada data pasien.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $patients->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
