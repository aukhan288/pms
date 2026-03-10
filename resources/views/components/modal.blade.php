@props([
    'name',
    'show' => false,
])

<div 
    id="{{ $name }}" 
    x-data="{ show: @js($show) }"
    x-show="show"
    x-cloak
    x-transition.opacity
    class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50"
>
    <div 
        class="bg-white dark:bg-gray-800 rounded-lg shadow-lg max-w-lg w-full p-6 relative"
        @click.away="show = false"
    >
        {{ $slot }}
    </div>
</div>
