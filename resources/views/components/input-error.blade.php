@props(['messages'])

@if ($messages)
    <p {{ $attributes->merge(['class' => 'text-sm text-red-600 mt-2']) }}>
        {{ $messages instanceof \Illuminate\Support\MessageBag ? $messages->first() : $messages }}
    </p>
@endif
