@php
    // Kelas ditulis utuh (bukan dirakit dinamis) supaya ikut ter-compile oleh Tailwind.
    $styles = [
        'success' => 'bg-green-50 border-green-300 text-green-800',
        'error' => 'bg-red-50 border-red-300 text-red-800',
        'warning' => 'bg-yellow-50 border-yellow-300 text-yellow-800',
    ];
@endphp

@foreach ($styles as $key => $class)
    @if (session($key))
        <div class="rounded-md border px-4 py-3 text-sm {{ $class }}" role="alert">
            {{ session($key) }}
        </div>
    @endif
@endforeach
