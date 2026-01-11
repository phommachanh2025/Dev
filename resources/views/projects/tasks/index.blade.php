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
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('ຈັດການວຽກງານ') }}</h1>
                    <p class="text-gray-600 dark:text-gray-400">{{ $project->name }} ({{ $project->project_code }})</p>
                </div>
            </div>
            <button @click="$dispatch('open-task-modal')"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('ເພີ່ມວຽກໃໝ່') }}
            </button>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="flex gap-4 overflow-x-auto pb-4" x-data="kanbanBoard()">
        <!-- To Do Column -->
        <div class="flex-shrink-0 w-80">
            <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <span class="w-3 h-3 bg-gray-500 rounded-full"></span>
                        {{ __('To Do') }}
                        <span class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'todo')->count() }})</span>
                    </h3>
                </div>
                <div class="space-y-3 min-h-[200px]">
                    @foreach($tasks->where('status', 'todo') as $task)
                        @include('projects.tasks.partials.task-card', ['task' => $task])
                    @endforeach
                </div>
            </div>
        </div>

        <!-- In Progress Column -->
        <div class="flex-shrink-0 w-80">
            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                        {{ __('In Progress') }}
                        <span class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'in_progress')->count() }})</span>
                    </h3>
                </div>
                <div class="space-y-3 min-h-[200px]">
                    @foreach($tasks->where('status', 'in_progress') as $task)
                        @include('projects.tasks.partials.task-card', ['task' => $task])
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Review Column -->
        <div class="flex-shrink-0 w-80">
            <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <span class="w-3 h-3 bg-purple-500 rounded-full"></span>
                        {{ __('Review') }}
                        <span class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'review')->count() }})</span>
                    </h3>
                </div>
                <div class="space-y-3 min-h-[200px]">
                    @foreach($tasks->where('status', 'review') as $task)
                        @include('projects.tasks.partials.task-card', ['task' => $task])
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Testing Column -->
        <div class="flex-shrink-0 w-80">
            <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <span class="w-3 h-3 bg-yellow-500 rounded-full"></span>
                        {{ __('Testing') }}
                        <span class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'testing')->count() }})</span>
                    </h3>
                </div>
                <div class="space-y-3 min-h-[200px]">
                    @foreach($tasks->where('status', 'testing') as $task)
                        @include('projects.tasks.partials.task-card', ['task' => $task])
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Completed Column -->
        <div class="flex-shrink-0 w-80">
            <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                        {{ __('Completed') }}
                        <span class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'completed')->count() }})</span>
                    </h3>
                </div>
                <div class="space-y-3 min-h-[200px]">
                    @foreach($tasks->where('status', 'completed') as $task)
                        @include('projects.tasks.partials.task-card', ['task' => $task])
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Blocked Column -->
        <div class="flex-shrink-0 w-80">
            <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                        {{ __('Blocked') }}
                        <span class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'blocked')->count() }})</span>
                    </h3>
                </div>
                <div class="space-y-3 min-h-[200px]">
                    @foreach($tasks->where('status', 'blocked') as $task)
                        @include('projects.tasks.partials.task-card', ['task' => $task])
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Create/Edit Task Modal -->
    <div x-data="{ open: false }"
         @open-task-modal.window="open = true"
         @close-task-modal.window="open = false"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div @click="open = false" class="fixed inset-0 bg-black opacity-50"></div>

            <div class="relative bg-white dark:bg-gray-800 rounded-lg max-w-2xl w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ __('ເພີ່ມວຽກໃໝ່') }}</h3>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form action="{{ route('projects.tasks.store', $project) }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Title -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            {{ __('ຫົວຂໍ້ວຽກ') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" required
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

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('ສະຖານະ') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="status" required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="todo">To Do</option>
                                <option value="in_progress">In Progress</option>
                                <option value="review">Review</option>
                                <option value="testing">Testing</option>
                                <option value="completed">Completed</option>
                                <option value="blocked">Blocked</option>
                            </select>
                        </div>

                        <!-- Priority -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('ຄວາມສຳຄັນ') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="priority" required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>

                        <!-- Assigned To -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('ມອບໝາຍໃຫ້') }}
                            </label>
                            <select name="assigned_to"
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">{{ __('ເລືອກພະນັກງານ') }}</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->first_name }} {{ $employee->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Estimated Hours -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('ປະມານການຊົ່ວໂມງ') }}
                            </label>
                            <input type="number" name="estimated_hours" min="0" step="0.5"
                                   class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Start Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('ວັນເລີ່ມຕົ້ນ') }}
                            </label>
                            <input type="date" name="start_date"
                                   class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Due Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('ວັນກຳນົດສົ່ງ') }}
                            </label>
                            <input type="date" name="due_date"
                                   class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            {{ __('ໝາຍເຫດ') }}
                        </label>
                        <textarea name="notes" rows="2"
                                  class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3 pt-4">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                            {{ __('ສ້າງວຽກ') }}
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

<script>
function kanbanBoard() {
    return {
        // Future: Add drag and drop functionality
    }
}
</script>
@endsection
