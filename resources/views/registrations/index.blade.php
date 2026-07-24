<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Pendaftaran</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-end mb-4">
                    <a href="{{ route('registrations.create') }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">+ Tambah Pendaftaran</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">Tanggal</th>
                                <th class="px-4 py-2 text-left">Pasien</th>
                                <th class="px-4 py-2 text-left">Poliklinik</th>
                                <th class="px-4 py-2 text-left">Keluhan</th>
                                <th class="px-4 py-2 text-left">Diagnosis</th>
                                <th class="px-4 py-2 text-left">Tindakan</th>
                                <th class="px-4 py-2 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($registrations as $registration)
                                <tr>
                                    <td class="px-4 py-2">{{ $registration->date }}</td>
                                    <td class="px-4 py-2">{{ $registration->patient->name }}</td>
                                    <td class="px-4 py-2">{{ $registration->polyclinic->name }}</td>
                                    <td class="px-4 py-2">{{ $registration->complaint }}</td>
                                    <td class="px-4 py-2">{{ $registration->diagnosis ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $registration->action ?? '-' }}</td>
                                    <td class="px-4 py-2 space-x-2 whitespace-nowrap">
                                        <a href="{{ route('registrations.show', $registration) }}" class="text-blue-600">Detail</a>
                                        <a href="{{ route('registrations.edit', $registration) }}" class="text-yellow-600">Edit</a>
                                        <form action="{{ route('registrations.destroy', $registration) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-4 text-center text-gray-500">Belum ada data pendaftaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $registrations->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
