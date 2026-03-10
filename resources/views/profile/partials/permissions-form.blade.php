<h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
    Permissions
</h3>

<div class="space-y-3">
    @foreach($permissions as $permission)
        <div class="flex items-center justify-between">
            <!-- Permission name -->
            <span class="text-sm text-gray-700 dark:text-gray-300">
                {{ $permission->name }}
            </span>

            <!-- Toggle -->
            <label class="relative inline-flex items-center cursor-pointer w-10 h-5">
                <input
                    type="checkbox"
                    class="sr-only peer"
                    {{ $user->hasPermission($permission->name) ? 'checked' : '' }}
                    onchange="togglePermission({{ $user->id }}, '{{ $permission->name }}', this.checked)"
                >

                <!-- Track -->
                <span class="block w-10 h-5 bg-gray-300 rounded-full
                             peer-checked:bg-green-500 transition-colors"></span>

                <!-- Knob -->
                <span class="absolute left-0 top-0.5 w-4 h-4 bg-white border border-gray-300 rounded-full
                             transition-transform duration-200 ease-in-out
                             peer-checked:translate-x-5"></span>
            </label>
        </div>
    @endforeach
</div>
