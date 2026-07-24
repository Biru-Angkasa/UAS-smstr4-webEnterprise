<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pendaftaran</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-500">Tanggal</dt><dd>{{ $registration->date }}</dd></div>
                    <div><dt class="text-gray-500">Pasien</dt><dd>{{ $registration->patient->name }} ({{ $registration->patient->no }})</dd></div>
                    <div><dt class="text-gray-500">Poliklinik</dt><dd>{{ $registration->polyclinic->name }}</dd></div>
                    <div><dt class="text-gray-500">Biaya</dt><dd>Rp {{ number_format($registration->polyclinic->cost, 0, ',', '.') }}</dd></div>
                    <div class="col-span-2"><dt class="text-gray-500">Keluhan</dt><dd>{{ $registration->complaint }}</dd></div>
                    <div class="col-span-2"><dt class="text-gray-500">Diagnosis</dt><dd>{{ $registration->diagnosis ?? '-' }}</dd></div>
                    <div class="col-span-2"><dt class="text-gray-500">Tindakan</dt><dd>{{ $registration->action ?? '-' }}</dd></div>
                </dl>
                <a href="{{ route('registrations.index') }}" class="inline-block mt-4 px-4 py-2 bg-gray-200 rounded-md">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>
