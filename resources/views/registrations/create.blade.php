<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Pendaftaran</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('registrations.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pasien</label>
                        <select name="patient_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Pilih Pasien --</option>
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->no }} - {{ $patient->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Poliklinik</label>
                        <select name="polyclinic_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Pilih Poliklinik --</option>
                            @foreach ($polyclinics as $poly)
                                <option value="{{ $poly->id }}" {{ old('polyclinic_id') == $poly->id ? 'selected' : '' }}>
                                    {{ $poly->name }} (Rp {{ number_format($poly->cost, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('polyclinic_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                        <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('date') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keluhan</label>
                        <input type="text" name="complaint" value="{{ old('complaint') }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('complaint') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Diagnosis</label>
                        <input type="text" name="diagnosis" value="{{ old('diagnosis') }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('diagnosis') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tindakan</label>
                        <input type="text" name="action" value="{{ old('action') }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('action') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Simpan</button>
                        <a href="{{ route('registrations.index') }}" class="px-4 py-2 bg-gray-200 rounded-md">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
