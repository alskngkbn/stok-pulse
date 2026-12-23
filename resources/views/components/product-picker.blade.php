@props(['selected' => null, 'name' => 'product_id'])

@php
    $initial = $selected
        ? [
            'id' => $selected->id,
            'sku' => $selected->sku,
            'name' => $selected->name,
            'stock' => $selected->stock,
            'unit' => $selected->unit->symbol,
        ]
        : null;
@endphp

{{--
    Pencarian produk: ketik nama / SKU, atau scan barcode lalu tekan Enter (scanner USB/Bluetooth
    biasanya mengirim Enter otomatis). SKU yang persis sama langsung terpilih.
    Event 'product-selected' (detail = produk atau null) bisa didengarkan komponen induk.
--}}
<div
    x-data="productPicker(@js($initial), '{{ route('products.search') }}')"
    @click.outside="open = false"
    class="relative"
>
    <input type="hidden" name="{{ $name }}" :value="product ? product.id : ''">

    <x-input-label for="product_q" value="Produk (ketik nama atau scan barcode SKU)" />
    <input
        id="product_q"
        x-ref="q"
        x-model="query"
        @input="onType()"
        @keydown.enter.prevent="enter()"
        @keydown.escape="open = false"
        type="text"
        autocomplete="off"
        placeholder="Cari produk..."
        {{ $attributes->merge(['class' => 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm']) }}
    >

    <ul
        x-show="open && results.length"
        x-cloak
        class="absolute z-20 mt-1 w-full max-h-64 overflow-auto rounded-md border border-gray-200 bg-white shadow-lg"
    >
        <template x-for="p in results" :key="p.id">
            <li @click="choose(p)" class="cursor-pointer px-3 py-2 text-sm hover:bg-indigo-50">
                <span class="font-medium" x-text="p.name"></span>
                <span class="text-gray-400" x-text="' · ' + p.sku"></span>
                <span class="float-right text-gray-500" x-text="'Stok ' + p.stock + ' ' + p.unit"></span>
            </li>
        </template>
    </ul>

    <p x-show="notFound" x-cloak class="mt-1 text-sm text-amber-600">Produk tidak ditemukan.</p>

    <div x-show="product" x-cloak class="mt-2 rounded-md bg-gray-50 border border-gray-200 px-3 py-2 text-sm">
        <span class="font-semibold" x-text="product ? product.name : ''"></span>
        <span class="text-gray-500" x-text="product ? ' (' + product.sku + ')' : ''"></span>
        <div class="text-gray-600">
            Stok saat ini:
            <span class="font-semibold" x-text="product ? product.stock + ' ' + product.unit : ''"></span>
        </div>
    </div>

    <x-input-error :messages="$errors->get($name)" class="mt-2" />
</div>

@once
    @push('scripts')
        <style>[x-cloak] { display: none !important; }</style>
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('productPicker', (initial, searchUrl) => ({
                    product: initial,
                    query: initial ? initial.sku + ' - ' + initial.name : '',
                    results: [],
                    open: false,
                    notFound: false,
                    timer: null,

                    onType() {
                        // Mengetik ulang = batal memilih.
                        if (this.product) {
                            this.product = null;
                            this.$dispatch('product-selected', null);
                        }
                        clearTimeout(this.timer);
                        this.timer = setTimeout(() => this.fetchResults(), 300);
                    },

                    async fetchResults() {
                        const q = this.query.trim();
                        this.notFound = false;
                        if (q === '') { this.results = []; return; }

                        try {
                            const res = await fetch(searchUrl + '?q=' + encodeURIComponent(q), {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            });
                            this.results = res.ok ? await res.json() : [];
                        } catch (e) {
                            this.results = [];
                        }

                        if (this.product) { return; } // sudah dipilih selagi menunggu
                        this.open = true;
                        this.notFound = this.results.length === 0;
                    },

                    async enter() {
                        clearTimeout(this.timer);
                        await this.fetchResults();

                        const q = this.query.trim().toLowerCase();
                        const exact = this.results.find(p => p.sku.toLowerCase() === q);

                        if (exact) { this.choose(exact); }
                        else if (this.results.length === 1) { this.choose(this.results[0]); }
                    },

                    choose(p) {
                        this.product = p;
                        this.query = p.sku + ' - ' + p.name;
                        this.results = [];
                        this.open = false;
                        this.notFound = false;
                        this.$dispatch('product-selected', p);
                    },
                }));
            });
        </script>
    @endpush
@endonce
