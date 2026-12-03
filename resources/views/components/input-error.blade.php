@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'field-error mt-1 space-y-0.5']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif

