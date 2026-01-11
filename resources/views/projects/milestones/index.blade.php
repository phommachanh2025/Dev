@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-3">
                <a href="{{ route('projects.show', $project) }}" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('Milestones') }}</h1>
                    <p class="text-gray-600 dark:text-gray-400">{{ $project->name }} ({{ $project->project_code }})</p>
                </div>
            </div>
            <button @click="$dispatch('open-milestone-modal')"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('ເພີ່ມ Milestone') }}
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('ທັງໝົດ') }}</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_milestones'] }}</p>
                </div>
                <div class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('ສຳເລັດແລ້ວ') }}</p>
                    <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['completed_milestones'] }}</p>
                </div>
                <div class="bg-green-100 dark:bg-green-900/30 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('ຊັກຊ້າ') }}</p>
                    <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $stats['overdue_milestones'] }}</p>
                </div>
                <div class="bg-red-100 dark:bg-red-900/30 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Milestones Timeline -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
        @forelse($milestones as $index => $milestone)
            <div class="flex gap-4 {{ !$loop->last ? 'pb-8' : '' }}">
                <!-- Timeline Line -->
                <div class="flex flex-col items-center">
                    <!-- Circle -->
                    <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $milestone->status === 'completed' ? 'bg-green-500' : ($milestone->status === 'in_progress' ? 'bg-blue-500' : ($milestone->status === 'delayed' ? 'bg-red-500' : 'bg-gray-300')) }}">
                        @if($milestone->status === 'completed')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        @else
                            <span class="text-white font-bold">{{ $index + 1 }}</span>
                        @endif
                    </div>

                    <!-- Vertical Line -->
                    @if(!$loop->last)
                        <div class="w-0.5 flex-1 bg-gray-300 dark:bg-gray-600 mt-2"></div>
                    @endif
                </div>

                <!-- Milestone Content -->
                <div class="flex-1 {{ !$loop->last ? 'pb-4' : '' }}">
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                        <!-- Header -->
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">
                                    {{ $milestone->name }}
                                </h3>
                                <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Due: {{ \Carbon\Carbon::parse($milestone->due_date)->format('M d, Y') }}</span>
                                    @if($milestone->completed_at)
                                        <span class="text-green-600 dark:text-green-400">
                                            • Completed: {{ \Carbon\Carbon::parse($milestone->completed_at)->format('M d, Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <span class="px-3 py-1 text-xs font-medium rounded-full
                                @if($milestone->status === 'completed') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                                @elseif($milestone->status === 'in_progress') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
                                @elseif($milestone->status === 'delayed') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
                                @else bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $milestone->status)) }}
                            </span>
                        </div>

                        <!-- Description -->
                        @if($milestone->description)
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                                {{ $milestone->description }}
                            </p>
                        @endif

                        <!-- Deliverables -->
                        @if($milestone->deliverables)
                            <div class="mb-3">
                                <p class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Deliverables:') }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $milestone->deliverables }}</p>
                            </div>
                        @endif

                        <!-- Progress Bar -->
                        @if($milestone->completion_percentage > 0 && $milestone->status !== 'completed')
                            <div class="mb-3">
                                <div class="flex items-center justify-between text-xs text-gray-600 dark:text-gray-400 mb-1">
                                    <span>{{ __('ຄວາມຄືບໜ້າ') }}</span>
                                    <span>{{ $milestone->completion_percentage }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $milestone->completion_percentage }}%"></div>
                                </div>
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex gap-2 pt-3 border-t border-gray-200 dark:border-gray-600">
                            @if($milestone->status !== 'completed')
                                <form action="{{ route('projects.milestones.complete', [$project, $milestone]) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-sm bg-green-100 hover:bg-green-200 dark:bg-green-900/30 dark:hover:bg-green-900/50 text-green-700 dark:text-green-400 px-4 py-1 rounded transition-colors">
                                        {{ __('ເຮັດສຳເລັດ') }}
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('projects.milestones.destroy', [$project, $milestone]) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('ແນ່ໃຈບໍ່?')" class="text-sm bg-red-100 hover:bg-red-200 dark:bg-red-900/30 dark:hover:bg-red-900/50 text-red-700 dark:text-red-400 px-4 py-1 rounded transition-colors">
                                    {{ __('ລຶບ') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="text-lg font-medium text-gray-500 dark:text-gray-400">{{ __('ຍັງບໍ່ມີ Milestones') }}</p>
                <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">{{ __('ກົດປຸ່ມ "ເພີ່ມ Milestone" ເພື່ອເລີ່ມຕົ້ນ') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Create Milestone Modal -->
    <div x-data="{ open: false }"
         @open-milestone-modal.window="open = true"
         @close-milestone-modal.window="open = false"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div @click="open = false" class="fixed inset-0 bg-black opacity-50"></div>

            <div class="relative bg-white dark:bg-gray-800 rounded-lg max-w-2xl w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ __('ເພີ່ມ Milestone ໃໝ່') }}</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form action="{{ route('projects.milestones.store', $project) }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            {{ __('ຊື່ Milestone') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" required
                               class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            {{ __('ລາຍລະອຽດ') }}
                        </label>
                        <textarea name="description" rows="3"
                                  class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>

                    <!-- Deliverables -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            {{ __('Deliverables') }}
                        </label>
                        <textarea name="deliverables" rows="2"
                                  class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Due Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('ວັນກຳນົດ') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="due_date" required
                                   class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('ສະຖານະ') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="status" required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="not_started">Not Started</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                                <option value="delayed">Delayed</option>
                            </select>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3 pt-4">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                            {{ __('ສ້າງ Milestone') }}
                        </button>
                        <button type="button" @click="open = false"
                                class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 px-6 py-2 rounded-lg font-medium transition-colors">
                            {{ __('ຍົກເລີກ') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
