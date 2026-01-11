@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4 py-6">
        <!-- Project Header -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-start mb-4">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <a href="{{ route('projects.index') }}"
                            class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $project->name }}</h1>
                        <span
                            class="px-3 py-1 rounded text-sm font-medium
                        @if ($project->status === 'active') bg-green-100 text-green-800
                        @elseif($project->status === 'completed') bg-purple-100 text-purple-800
                        @elseif($project->status === 'on_hold') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($project->status) }}
                        </span>
                        @if ($project->priority === 'urgent')
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">URGENT</span>
                        @elseif($project->priority === 'high')
                            <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded text-xs">HIGH</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-4 text-sm text-gray-600 dark:text-gray-400">
                        <span class="font-mono">{{ $project->project_code }}</span>
                        @if ($project->department)
                            <span>• {{ $project->department->name }}</span>
                        @endif
                        @if ($project->client_name)
                            <span>• {{ __('ລູກຄ້າ') }}: {{ $project->client_name }}</span>
                        @endif
                    </div>

                    @if ($project->description)
                        <p class="text-gray-700 dark:text-gray-300 mt-3">{{ $project->description }}</p>
                    @endif
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('projects.edit', $project) }}"
                        class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        {{ __('ແກ້ໄຂ') }}
                    </a>
                    <button onclick="if(confirm('ຕ້ອງການລຶບໂຄງການນີ້?')) document.getElementById('delete-form').submit()"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        {{ __('ລຶບ') }}
                    </button>
                    <form id="delete-form" action="{{ route('projects.destroy', $project) }}" method="POST"
                        class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="mt-4">
                <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400 mb-2">
                    <span class="font-medium">{{ __('ຄວາມຄືບໜ້າໂຄງການ') }}</span>
                    <span class="font-semibold">{{ $project->progress_percentage }}%</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4">
                    <div class="bg-gradient-to-r from-primary-500 to-primary-600 h-4 rounded-full transition-all flex items-center justify-end px-2"
                        style="width: {{ $project->progress_percentage }}%">
                        @if ($project->progress_percentage > 10)
                            <span class="text-white text-xs font-semibold">{{ $project->progress_percentage }}%</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Tasks -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('ວຽກງານ') }}</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                            {{ $stats['completed_tasks'] }}/{{ $stats['total_tasks'] }}
                        </p>
                        <p class="text-xs text-green-600 mt-1">
                            {{ $stats['total_tasks'] > 0 ? round(($stats['completed_tasks'] / $stats['total_tasks']) * 100) : 0 }}%
                            {{ __('ສຳເລັດ') }}
                        </p>
                    </div>
                    <div class="bg-primary-100 dark:bg-primary-900 p-3 rounded-full">
                        <svg class="w-6 h-6 text-primary-600 dark:text-primary-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Team -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('ທີມງານ') }}</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['team_size'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ __('ສະມາຊິກ') }}</p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900 p-3 rounded-full">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Time Logged -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('ເວລາທີ່ບັນທຶກ') }}</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                            {{ number_format($stats['total_hours_logged']) }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ __('ຊົ່ວໂມງ') }}</p>
                    </div>
                    <div class="bg-purple-100 dark:bg-purple-900 p-3 rounded-full">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Budget -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('ງົບປະມານ') }}</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                            {{ number_format($stats['total_expenses'] / 1000000, 1) }}M
                        </p>
                        <p class="text-xs {{ $project->is_over_budget ? 'text-red-600' : 'text-green-600' }} mt-1">
                            {{ $project->budget > 0 ? round(($stats['total_expenses'] / $project->budget) * 100) : 0 }}%
                            {{ __('ຂອງ') }} {{ number_format($project->budget / 1000000, 1) }}M
                        </p>
                    </div>
                    <div class="bg-yellow-100 dark:bg-yellow-900 p-3 rounded-full">
                        <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column (2/3) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Recent Tasks -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                    <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between items-center">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('ວຽກງານລ່າສຸດ') }}</h2>
                            <a href="{{ route('projects.tasks.index', $project) }}"
                                class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                                {{ __('ເບິ່ງທັງໝົດ') }} →
                            </a>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($project->tasks->take(5) as $task)
                            <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="px-2 py-0.5 rounded text-xs font-medium
                                            @if ($task->status === 'completed') bg-green-100 text-green-800
                                            @elseif($task->status === 'in_progress') bg-primary-100 text-primary-800
                                            @elseif($task->status === 'blocked') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                                {{ $task->status }}
                                            </span>
                                            @if ($task->priority === 'high' || $task->priority === 'urgent')
                                                <span class="text-red-500 text-xs">!</span>
                                            @endif
                                        </div>
                                        <h3 class="font-medium text-gray-900 dark:text-white mt-1">{{ $task->title }}
                                        </h3>
                                        @if ($task->assignedEmployee)
                                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                                {{ __('ມອບໝາຍໃຫ້') }}: {{ $task->assignedEmployee->first_name }}
                                                {{ $task->assignedEmployee->last_name }}
                                            </p>
                                        @endif
                                    </div>
                                    @if ($task->due_date)
                                        <div class="text-xs text-gray-500">
                                            {{ $task->due_date->format('d/m/Y') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-500">
                                {{ __('ຍັງບໍ່ມີວຽກງານ') }}
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Activities / Comments -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                    <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('ກິດຈະກຳຫຼ້າສຸດ') }}</h2>
                    </div>

                    <div class="p-5 space-y-4">
                        @forelse($project->comments->take(5) as $comment)
                            <div class="flex gap-3">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                        <span
                                            class="text-xs font-medium text-gray-700">{{ substr($comment->user->name, 0, 2) }}</span>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="font-medium text-sm text-gray-900 dark:text-white">{{ $comment->user->name }}</span>
                                        <span
                                            class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">{{ $comment->comment }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-500 py-4">{{ __('ຍັງບໍ່ມີຄຳເຫັນ') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Column (1/3) -->
            <div class="space-y-6">
                <!-- Project Info -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('ຂໍ້ມູນໂຄງການ') }}</h2>

                    <dl class="space-y-3 text-sm">
                        @if ($project->projectManager)
                            <div>
                                <dt class="text-gray-600 dark:text-gray-400">{{ __('ຜູ້ຈັດການໂຄງການ') }}</dt>
                                <dd class="text-gray-900 dark:text-white font-medium mt-1">
                                    {{ $project->projectManager->first_name }} {{ $project->projectManager->last_name }}
                                </dd>
                            </div>
                        @endif

                        <div>
                            <dt class="text-gray-600 dark:text-gray-400">{{ __('ວັນເລີ່ມຕົ້ນ') }}</dt>
                            <dd class="text-gray-900 dark:text-white font-medium mt-1">
                                {{ $project->start_date->format('d/m/Y') }}</dd>
                        </div>

                        <div>
                            <dt class="text-gray-600 dark:text-gray-400">{{ __('ວັນສິ້ນສຸດ') }}</dt>
                            <dd class="text-gray-900 dark:text-white font-medium mt-1">
                                {{ $project->end_date->format('d/m/Y') }}</dd>
                        </div>

                        @if ($project->days_remaining !== null)
                            <div>
                                <dt class="text-gray-600 dark:text-gray-400">{{ __('ເວລາທີ່ເຫຼືອ') }}</dt>
                                <dd class="text-gray-900 dark:text-white font-medium mt-1">
                                    @if ($project->days_remaining > 0)
                                        {{ $project->days_remaining }} {{ __('ວັນ') }}
                                    @elseif($project->days_remaining == 0)
                                        {{ __('ມື້ນີ້') }}
                                    @else
                                        <span class="text-red-600">{{ __('ເກີນກຳນົດ') }}
                                            {{ abs($project->days_remaining) }} {{ __('ວັນ') }}</span>
                                    @endif
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <!-- Team Members -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('ທີມງານ') }}</h2>

                    <div class="space-y-3">
                        @forelse($project->activeTeamMembers as $member)
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-sm font-medium text-gray-700">
                                        {{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
                                    </span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                        {{ $member->first_name }} {{ $member->last_name }}
                                    </p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">
                                        {{ $member->pivot->role }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-4">{{ __('ຍັງບໍ່ມີທີມງານ') }}</p>
                        @endforelse
                    </div>
                </div>

                <!-- Milestones -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Milestones') }}</h2>

                    <div class="space-y-3">
                        @forelse($project->milestones->take(5) as $milestone)
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 mt-1">
                                    @if ($milestone->status === 'completed')
                                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    @else
                                        <div class="w-5 h-5 border-2 border-gray-300 rounded-full"></div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $milestone->name }}
                                    </p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                        {{ $milestone->due_date->format('d/m/Y') }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-4">{{ __('ຍັງບໍ່ມີ milestones') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
