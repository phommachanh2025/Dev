@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('ການຄຸ້ມຄອງໂຄງການ') }}</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">{{ __('ຈັດການ ແລະ ຕິດຕາມໂຄງການທັງໝົດ') }}</p>
        </div>
        <a href="{{ route('projects.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium inline-flex items-center gap-2 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            {{ __('ສ້າງໂຄງການໃໝ່') }}
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 mb-6">
        <form method="GET" action="{{ route('projects.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('ຄົ້ນຫາ') }}</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ __('ຊື່ໂຄງການ, ລະຫັດ, ລູກຄ້າ...') }}"
                       class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('ສະຖານະ') }}</label>
                <select name="status" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">{{ __('ທັງໝົດ') }}</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Priority -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('ຄວາມສຳຄັນ') }}</label>
                <select name="priority" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">{{ __('ທັງໝົດ') }}</option>
                    @foreach($priorities as $priority)
                        <option value="{{ $priority }}" {{ request('priority') == $priority ? 'selected' : '' }}>
                            {{ ucfirst($priority) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Department -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('ພະແນກ') }}</label>
                <select name="department_id" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">{{ __('ທັງໝົດ') }}</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Submit -->
            <div class="md:col-span-4 flex gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md font-medium transition-colors">
                    {{ __('ຄົ້ນຫາ') }}
                </button>
                <a href="{{ route('projects.index') }}" class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 px-6 py-2 rounded-md font-medium transition-colors">
                    {{ __('ລ້າງຕົວກອງ') }}
                </a>
            </div>
        </form>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-l-4 border-blue-500">
            <div class="text-sm text-gray-600 dark:text-gray-400">{{ __('ລວມທັງໝົດ') }}</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $projects->total() }}</div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-l-4 border-green-500">
            <div class="text-sm text-gray-600 dark:text-gray-400">{{ __('ກຳລັງດຳເນີນການ') }}</div>
            <div class="text-2xl font-bold text-green-600">{{ $projects->where('status', 'active')->count() }}</div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-l-4 border-yellow-500">
            <div class="text-sm text-gray-600 dark:text-gray-400">{{ __('ຢຸດຊົ່ວຄາວ') }}</div>
            <div class="text-2xl font-bold text-yellow-600">{{ $projects->where('status', 'on_hold')->count() }}</div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-l-4 border-purple-500">
            <div class="text-sm text-gray-600 dark:text-gray-400">{{ __('ສຳເລັດແລ້ວ') }}</div>
            <div class="text-2xl font-bold text-purple-600">{{ $projects->where('status', 'completed')->count() }}</div>
        </div>
    </div>

    <!-- Projects Grid -->
    @if($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                    <!-- Project Header -->
                    <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                <a href="{{ route('projects.show', $project) }}" class="hover:text-blue-600">
                                    {{ $project->name }}
                                </a>
                            </h3>
                            @if($project->priority === 'urgent')
                                <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded">URGENT</span>
                            @elseif($project->priority === 'high')
                                <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded">HIGH</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                            <span class="font-mono">{{ $project->project_code }}</span>
                            <span>•</span>
                            <span class="px-2 py-0.5 rounded text-xs
                                @if($project->status === 'active') bg-green-100 text-green-800
                                @elseif($project->status === 'completed') bg-purple-100 text-purple-800
                                @elseif($project->status === 'on_hold') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($project->status) }}
                            </span>
                        </div>

                        @if($project->description)
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2 line-clamp-2">
                                {{ $project->description }}
                            </p>
                        @endif
                    </div>

                    <!-- Progress Bar -->
                    <div class="px-5 py-3 bg-gray-50 dark:bg-gray-700/50">
                        <div class="flex justify-between text-xs text-gray-600 dark:text-gray-400 mb-1">
                            <span>{{ __('ຄວາມຄືບໜ້າ') }}</span>
                            <span class="font-semibold">{{ $project->progress_percentage }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $project->progress_percentage }}%"></div>
                        </div>
                    </div>

                    <!-- Project Stats -->
                    <div class="p-5 space-y-3">
                        <!-- Dates -->
                        <div class="flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-gray-600 dark:text-gray-400">
                                {{ $project->start_date->format('d/m/Y') }} - {{ $project->end_date->format('d/m/Y') }}
                            </span>
                        </div>

                        <!-- Budget -->
                        @if($project->budget > 0)
                            <div class="flex items-center gap-2 text-sm">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-gray-600 dark:text-gray-400">
                                    {{ number_format($project->actual_cost) }} / {{ number_format($project->budget) }} LAK
                                    <span class="text-xs {{ $project->is_over_budget ? 'text-red-600' : 'text-green-600' }}">
                                        ({{ $project->budget_utilization }}%)
                                    </span>
                                </span>
                            </div>
                        @endif

                        <!-- Team & Tasks -->
                        <div class="flex items-center justify-between text-sm pt-2 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span class="text-gray-600 dark:text-gray-400">{{ $project->activeTeamMembers->count() }} {{ __('ຄົນ') }}</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <span class="text-gray-600 dark:text-gray-400">
                                    {{ $project->completed_tasks_count }}/{{ $project->total_tasks_count }} {{ __('ວຽກ') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="px-5 py-3 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex gap-2">
                            <a href="{{ route('projects.show', $project) }}"
                               class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium transition-colors">
                                {{ __('ເບິ່ງລາຍລະອຽດ') }}
                            </a>
                            <a href="{{ route('projects.edit', $project) }}"
                               class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-300 px-4 py-2 rounded text-sm font-medium transition-colors">
                                {{ __('ແກ້ໄຂ') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $projects->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">{{ __('ຍັງບໍ່ມີໂຄງການ') }}</h3>
            <p class="text-gray-600 dark:text-gray-400 mb-4">{{ __('ເລີ່ມຕົ້ນໂດຍການສ້າງໂຄງການທຳອິດຂອງທ່ານ') }}</p>
            <a href="{{ route('projects.create') }}"
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('ສ້າງໂຄງການໃໝ່') }}
            </a>
        </div>
    @endif
</div>
@endsection
