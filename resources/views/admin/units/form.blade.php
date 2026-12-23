<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $unit->exists ? 'Edit Satuan' : 'Tambah Satuan' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <x-card>
                <form method="POST" action="{{ $unit->exists ? route('admin.units.update', $unit) : route('admin.units.store') }}" class="space-y-5">
                    @csrf
                    @if ($unit->exists)
                        @method('PUT')
                    @endif

                    <div>
                        <x-input-label for="name" value="Nama Satuan (mis. Pcs, Box, Kilogram)" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $unit->name)" maxlength="50" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="symbol" value="Simbol (mis. pcs, bx, kg)" />
                        <x-text-input id="symbol" name="symbol" type="text" class="mt-1 block w-full" :value="old('symbol', $unit->symbol)" maxlength="10" required />
                        <x-input-error :messages="$errors->get('symbol')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-btn type="submit">Simpan</x-btn>
                        <x-btn :href="route('admin.units.index')" variant="secondary">Batal</x-btn>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>
