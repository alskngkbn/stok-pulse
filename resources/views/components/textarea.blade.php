@props(['name', 'rows' => 3])

<textarea name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->merge(['id' => $name, 'class' => 'textarea mt-1 block w-full']) }}>{{ $slot }}</textarea>
