@extends('layouts.app')

@section('title', t('Manage work') . ' - ' . $project->name . ' - HRM Laos Management')

@section('content')
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-kanban mr-3"></i>{{ t('Manage work') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    {{ $project->name }} ({{ $project->project_code }})
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0 space-x-3">
                <a href="{{ route('projects.show', $project) }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                    <i class="bi bi-arrow-left mr-2"></i>
                    {{ t('Back to Project') }}
                </a>
                <button @click="$dispatch('open-task-modal')"
                    class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <i class="bi bi-plus-lg mr-2"></i>
                    {{ t('Add New Task') }}
                </button>
            </div>
        </div>

        <!-- Kanban Board -->
        <div
            class="bg-white dark:bg-dark-800 shadow-lg dark:shadow-2xl rounded-xl border border-slate-200 dark:border-dark-700 p-6">
            <div class="flex gap-4 overflow-x-auto pb-4" x-data="kanbanBoard()">
                <!-- To Do Column -->
                <div class="flex-shrink-0 w-80">
                    <div class="bg-gray-100 dark:bg-gray-800 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-list-check mr-1"></i>
                                <span class="w-3 h-3 bg-gray-500 rounded-full"></span>
                                {{ t('To Do') }}
                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'todo')->count() }})</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]"
                            data-status="todo"
                            @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'todo')">
                            @foreach ($tasks->where('status', 'todo') as $task)
                                @include('projects.tasks.partials.task-card', ['task' => $task])
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- In Progress Column -->
                <div class="flex-shrink-0 w-80">
                    <div class="bg-blue-50 dark:bg-blue-900/20 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-hourglass-split mr-1"></i>
                                <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                                {{ t('In Progress') }}
                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'in_progress')->count() }})</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]"
                            data-status="in_progress"
                            @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'in_progress')">
                            @foreach ($tasks->where('status', 'in_progress') as $task)
                                @include('projects.tasks.partials.task-card', ['task' => $task])
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Review Column -->
                <div class="flex-shrink-0 w-80">
                    <div
                        class="bg-purple-50 dark:bg-purple-900/20 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-search mr-1"></i>
                                <span class="w-3 h-3 bg-purple-500 rounded-full"></span>
                                {{ t('Review') }}
                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'review')->count() }})</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]"
                            data-status="review"
                            @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'review')">
                            @foreach ($tasks->where('status', 'review') as $task)
                                @include('projects.tasks.partials.task-card', ['task' => $task])
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Testing Column -->
                <div class="flex-shrink-0 w-80">
                    <div
                        class="bg-yellow-50 dark:bg-yellow-900/20 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-wrench mr-1"></i>
                                <span class="w-3 h-3 bg-yellow-500 rounded-full"></span>
                                {{ t('Testing') }}
                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'testing')->count() }})</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]"
                            data-status="testing"
                            @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'testing')">
                            @foreach ($tasks->where('status', 'testing') as $task)
                                @include('projects.tasks.partials.task-card', ['task' => $task])
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Completed Column -->
                <div class="flex-shrink-0 w-80">
                    <div
                        class="bg-green-50 dark:bg-green-900/20 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-check-circle-fill mr-1"></i>
                                <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                                {{ t('Completed') }}
                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'completed')->count() }})</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]"
                            data-status="completed"
                            @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'completed')">
                            @foreach ($tasks->where('status', 'completed') as $task)
                                @include('projects.tasks.partials.task-card', ['task' => $task])
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Blocked Column -->
                <div class="flex-shrink-0 w-80">
                    <div class="bg-red-50 dark:bg-red-900/20 border border-slate-200 dark:border-dark-700 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                <i class="bi bi-slash-circle-fill mr-1"></i>
                                <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                                {{ t('Blocked') }}
                                <span
                                    class="text-sm text-gray-500 dark:text-gray-400">({{ $tasks->where('status', 'blocked')->count() }})</span>
                            </h3>
                        </div>
                        <div class="space-y-3 min-h-[200px]"
                            data-status="blocked"
                            @dragover.prevent="handleDragOver($event)"
                            @dragleave="$event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10')"
                            @drop="handleDrop($event, 'blocked')">
                            @foreach ($tasks->where('status', 'blocked') as $task)
                                @include('projects.tasks.partials.task-card', ['task' => $task])
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Task Modal -->
        <div x-data="{ open: false }" @open-task-modal.window="open = true" @close-task-modal.window="open = false"
            x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div @click="open = false" class="fixed inset-0 bg-black opacity-50"></div>

                <div
                    class="relative bg-white dark:bg-dark-800 rounded-xl shadow-xl max-w-2xl w-full border border-slate-200 dark:border-dark-700">
                    <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                <i class="bi bi-plus-circle mr-2 text-primary-600 dark:text-primary-400"></i>
                                {{ t('New Task') }}
                            </h3>
                            <button @click="open = false"
                                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                                <i class="bi bi-x-lg w-5 h-5"></i>
                            </button>
                        </div>
                    </div>

                    <div class="p-6">
                        <form action="{{ route('projects.tasks.store', $project) }}" method="POST" class="space-y-4">
                            @csrf

                            <!-- Title -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Job title') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="title" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Description') }}
                                </label>
                                <textarea name="description" rows="3"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <!-- Status -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        {{ t('Status') }} <span class="text-red-500">*</span>
                                    </label>
                                    <select name="status" required
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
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
                                        {{ t('Priority') }} <span class="text-red-500">*</span>
                                    </label>
                                    <select name="priority" required
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>

                                <!-- Assigned To -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        {{ t('Assigned To') }}
                                    </label>
                                    <select name="assigned_to"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                        <option value="">{{ t('Select Employee') }}</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}">
                                                {{ $employee->first_name }} {{ $employee->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Estimated Hours -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        {{ t('Estimated Hours') }}
                                    </label>
                                    <input type="number" name="estimated_hours" min="0" step="0.5"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                </div>

                                <!-- Start Date -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        {{ t('Start date') }}
                                    </label>
                                    <input type="date" name="start_date"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                </div>

                                <!-- Due Date -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        {{ t('Due date') }}
                                    </label>
                                    <input type="date" name="due_date"
                                        class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                </div>
                            </div>

                            <!-- Notes -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ t('Notes') }}
                                </label>
                                <textarea name="notes" rows="2"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"></textarea>
                            </div>

                            <!-- Actions -->
                            <div class="flex gap-3 pt-4">
                                <button type="submit"
                                    class="bg-primary-600 hover:bg-primary-500 text-white px-6 py-2 rounded-md font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                    {{ t('Create Task') }}
                                </button>
                                <button type="button" @click="open = false"
                                    class="bg-white dark:bg-dark-800 border border-gray-300 dark:border-dark-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-dark-700 px-6 py-2 rounded-md font-medium shadow-sm">
                                    {{ t('Cancel') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function kanbanBoard() {
            return {
                draggedTaskId: null,

                handleDragOver(event) {
                    event.preventDefault();
                    event.currentTarget.classList.add('bg-blue-50', 'dark:bg-blue-900/10');
                },

                handleDrop(event, newStatus) {
                    event.preventDefault();
                    event.currentTarget.classList.remove('bg-blue-50', 'dark:bg-blue-900/10');

                    const taskId = event.dataTransfer.getData('text/plain');
                    if (!taskId) return;

                    // Find the task card element
                    const taskCard = document.querySelector(`[data-task-id="${taskId}"]`);
                    const oldStatus = taskCard.dataset.taskStatus;

                    // Don't update if status hasn't changed
                    if (oldStatus === newStatus) return;

                    // Send AJAX request to update task status
                    fetch(`{{ route('projects.tasks.index', $project) }}/${taskId}/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ status: newStatus })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Reload page to update counts and positions
                            window.location.reload();
                        } else {
                            alert('ເກີດຂໍ້ຜິດພາດໃນການອັບເດດສະຖານະ');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('ເກີດຂໍ້ຜິດພາດໃນການອັບເດດສະຖານະ');
                    });
                }
            }
        }
    </script>
@endsection
