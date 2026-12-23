<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $category->exists ? 'Edit Kategori' : 'Tambah Kategori' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <x-card>
                <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="space-y-5">
                    @csrf
                    @if ($category->exists)
                        @method('PUT')
                    @endif

                    <div>
                        <x-input-label for="name" value="Nama Kategori" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $category->name)" maxlength="100" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Deskripsi (opsional)" />
                        <x-textarea name="description" class="mt-1">{{ old('description', $category->description) }}</x-textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-btn type="submit">Simpan</x-btn>
                        <x-btn :href="route('admin.categories.index')" variant="secondary">Batal</x-btn>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>
