@props([
    'name',
    'label' => null,
    'options',
    'value' => null,
    'placeholder' => 'Select option...'
])

<div>
    @if($label)
        <label class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-400">
            {{ $label }}
        </label>
    @endif

    <div x-data="{
        open: false,
        selected: {{ $value ?? 'null' }},
        options: {{ Js::from($options) }},

        setSelected(id) {
            this.selected = id;
            this.open = false;
        },

        getSelected() {
            return this.options.find(o => o.id === this.selected);
        },

        getSelectedName() {
            return this.getSelected()?.name || '{{ $placeholder }}';
        },

        getSelectedColor() {
            return this.getSelected()?.color || '#111827';
        },

        getSelectedBg() {
            return this.getSelected()?.background || '#ffffff';
        },

        getSelectedBorder() {
            return this.getSelected()?.color || '#d1d5db';
        }
    }" class="relative" @click.away="open = false">

        <!-- Hidden input for form submission -->
        <input type="hidden" name="{{ $name }}" :value="selected" />

        <!-- Small Select Input -->
        <div @click="open = !open"
            class="shadow-theme-xs flex items-center min-h-9 cursor-pointer gap-2 rounded-lg border px-2 py-1.5 transition
                   bg-white dark:bg-gray-900 text-xs"
            :style="`border-color: ${getSelectedBorder()}; background: ${getSelectedBg()}; color: ${getSelectedColor()}`">

            <div class="flex flex-1 items-center gap-2">
                <span class="text-xs" :style="`color: ${getSelectedColor()}`" x-text="getSelectedName()"></span>
            </div>

            <!-- Dropdown Arrow -->
            <div class="flex items-center">
                <svg class="h-4 w-4 shrink-0 text-gray-500 transition-transform dark:text-gray-400"
                    :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>

        <!-- Small Dropdown Options List -->
        <div x-show="open"
            class="absolute z-50 mt-1 w-full overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-900"
            style="max-height: 12rem">
            <div class="overflow-y-auto" style="max-height: 12rem">
                <template x-for="option in options" :key="option.id">
                    <div @click="setSelected(option.id)"
                        class="cursor-pointer border-b border-gray-200 px-3 py-2 text-xs transition last:border-b-0 dark:border-gray-800"
                        :style="`background: ${option.background}; color: ${option.color}; border-color: ${option.color}`">
                        <span class="text-xs" x-text="option.name"></span>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
