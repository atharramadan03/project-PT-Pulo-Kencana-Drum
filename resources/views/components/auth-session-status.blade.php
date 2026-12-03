@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success text-xs font-medium']) }}>
        <x-icon name="circle-check" class="alert-icon h-4 w-4 shrink-0" />
        <span>{{ $status }}</span>
    </div>
@endif

