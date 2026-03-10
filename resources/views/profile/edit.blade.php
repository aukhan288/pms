@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 shadow sm:rounded-lg bg-white">

        <!-- Tabs -->
        <div class="mb-6 border-b border-gray-200 dark:border-gray-700">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button id="tab-profile" 
                        class="tab-btn text-gray-900 dark:text-gray-200 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-indigo-500">
                    Profile Info
                </button>
                <button id="tab-permissions" 
                        class="tab-btn text-gray-500 dark:text-gray-400 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-transparent hover:text-gray-700 hover:border-gray-300">
                    Permissions
                </button>
            </nav>
        </div>

        <!-- Tab content -->
        <div>
            <!-- Profile Info Tab -->
            <div id="content-profile" class="tab-content">
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Permissions Tab -->
            <div id="content-permissions" class="tab-content hidden">
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    @include('profile.partials.permissions-form')
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    // Simple Tabs
    const profileTab = document.getElementById('tab-profile');
    const permissionsTab = document.getElementById('tab-permissions');
    const profileContent = document.getElementById('content-profile');
    const permissionsContent = document.getElementById('content-permissions');

    profileTab.addEventListener('click', () => {
        profileTab.classList.add('border-indigo-500', 'text-gray-900', 'dark:text-gray-200');
        profileTab.classList.remove('text-gray-500', 'dark:text-gray-400', 'border-transparent');

        permissionsTab.classList.remove('border-indigo-500', 'text-gray-900', 'dark:text-gray-200');
        permissionsTab.classList.add('text-gray-500', 'dark:text-gray-400', 'border-transparent');

        profileContent.classList.remove('hidden');
        permissionsContent.classList.add('hidden');
    });

    permissionsTab.addEventListener('click', () => {
        permissionsTab.classList.add('border-indigo-500', 'text-gray-900', 'dark:text-gray-200');
        permissionsTab.classList.remove('text-gray-500', 'dark:text-gray-400', 'border-transparent');

        profileTab.classList.remove('border-indigo-500', 'text-gray-900', 'dark:text-gray-200');
        profileTab.classList.add('text-gray-500', 'dark:text-gray-400', 'border-transparent');

        permissionsContent.classList.remove('hidden');
        profileContent.classList.add('hidden');
    });
</script>
@endpush
@endsection
