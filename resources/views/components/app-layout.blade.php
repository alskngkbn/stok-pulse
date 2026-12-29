@props(['title' => 'Dashboard'])

@section('title', $title)

@section('content')
    @if (isset($header))
        <div class="mb-6">
            {{ $header }}
        </div>
    @endif

    {{ $slot }}
@endsection

@include('layouts.main')