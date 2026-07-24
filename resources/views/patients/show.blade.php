<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pasien</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center gap-4 mb-4">
                    @if ($patient->photo)
                        <img src="{{ Storage::url($patient->photo) }}" class="w-20 h-20 rounded-full object-cover">
                    @endif
                    <div>
                        <h3 class="text-lg font-semibold">{{ $patient->name }}</h3>
                        <p class="text-gray-500">No. RM: {{ $patient->no }}</p>
                    </div>
                </div>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-500">Jenis Kelamin</dt><dd>{{ $patient->gender }}</dd></div>
                    <div><dt class="text-gray-500">Umur</dt><dd>{{ $patient->age }}</dd></div>
                    <div class="col-span-2"><dt class="text-gray-500">Alamat</dt><dd>{{ $patient->address }}</dd></div>
                </dl>
                <a href="{{ route('patients.index') }}" class="inline-block mt-4 px-4 py-2 bg-gray-200 rounded-md">Kembali</a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Riwayat Pendaftaran</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr>
                            <th class="px-2 py-2 text-left">Tanggal</th>
                            <th class="px-2 py-2 text-left">Poliklinik</th>
                            <th class="px-2 py-2 text-left">Keluhan</th>
                            <th class="px-2 py-2 text-left">Diagnosis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($patient->registrations as $registration)
                            <tr>
                                <td class="px-2 py-2">{{ $registration->date }}</td>
                                <td class="px-2 py-2">{{ $registration->polyclinic->name }}</td>
                                <td class="px-2 py-2">{{ $registration->complaint }}</td>
                                <td class="px-2 py-2">{{ $registration->diagnosis ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-2 py-4 text-center text-gray-500">Belum ada riwayat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
