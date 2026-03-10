@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">

    <div class="rounded-xl border border-gray-200 p-6 dark:border-gray-800 bg-white dark:bg-gray-900"
         x-data="{ activeTab: 'overview' }">

        <!-- Tabs -->
        <div class="border-b border-gray-200 dark:border-gray-800">
            <nav class="-mb-px flex space-x-4 overflow-x-auto">

                @php
                    $tabs = [
                        'overview' => 'Overview',
                        'sprints' => 'Sprint',
                        'files' => 'Files',
                        'activity' => 'Activity',  
                    ];
                @endphp

                @foreach($tabs as $key => $label)
                    <button
                        class="whitespace-nowrap border-b-2 px-3 py-2 text-sm font-medium transition"
                        :class="activeTab === '{{ $key }}'
                            ? 'border-brand-500 text-brand-500'
                            : 'border-transparent text-gray-500 hover:text-gray-700'"
                        @click="activeTab = '{{ $key }}'">
                        {{ $label }}
                    </button>
                @endforeach

            </nav>
        </div>

        <!-- Tab Content -->
        <div class="pt-6">

            <div x-show="activeTab === 'overview'" x-cloak>
         
            </div>

            <div x-show="activeTab === 'sprints'" x-cloak>
                @include('pages.projects.sprints', ['project' => $project])
            </div>

            </div>

            <div x-show="activeTab === 'files'" x-cloak>
              @include('pages.projects.files', ['project' => $project])
            </div>

            <div x-show="activeTab === 'discussions'" x-cloak>
      
            </div>

            <div x-show="activeTab === 'tickets'" x-cloak>
             
            </div>

            <div x-show="activeTab === 'contracts'" x-cloak>
             
            </div>

            <div x-show="activeTab === 'expenses'" x-cloak>
      
            </div>

            <div x-show="activeTab === 'notes'" x-cloak>

            </div>

            <div x-show="activeTab === 'activity'" x-cloak>
       
            </div>

            <div x-show="activeTab === 'submission'" x-cloak>
      
            </div>

            <div x-show="activeTab === 'audit'" x-cloak>
   
            </div>

        </div>

    </div>
</div>
@endsection
