@extends('layouts.app')

@section('title', t('Attendance Details') . ' - ' . t('Attendance Management'))

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-eye-fill mr-2 text-primary-600"></i>
                    {{ t('Attendance Details') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }} - {{ $attendance->attendance_date->format('d/m/Y') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0 space-x-3">
                <a href="{{ route('attendance.edit', $attendance) }}"
                    class="inline-flex items-center rounded-md bg-white dark:bg-dark-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-dark-600 hover:bg-gray-50 dark:hover:bg-dark-600">
                    <i class="bi bi-pencil-square mr-2"></i>
                    {{ t('Edit') }}
                </a>
                <a href="{{ route('attendance.index') }}"
                    class="inline-flex items-center rounded-md bg-white dark:bg-dark-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-dark-600 hover:bg-gray-50 dark:hover:bg-dark-600">
                    <i class="bi bi-arrow-left mr-2"></i>
                    {{ t('Back') }}
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg">
            <!-- Employee Information -->
            <div class="px-6 py-5 border-b border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-person-badge mr-2"></i>
                    {{ t('Employee Information') }}
                </h3>
            </div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Employee Code') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $attendance->employee->employee_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Employee Name') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Department') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->employee->department->name ?? t('No Department') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Position') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->employee->job_title ?? '-' }}
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Attendance Information -->
            <div class="px-6 py-5 border-t border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-calendar-check mr-2"></i>
                    {{ t('Attendance Information') }}
                </h3>
            </div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Attendance Date') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->attendance_date->format('d/m/Y') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Status') }}</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($attendance->status == 'present') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                @elseif($attendance->status == 'absent') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                @elseif($attendance->status == 'late') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                @elseif($attendance->status == 'half_day') bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200
                                @elseif($attendance->status == 'on_leave') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                @else bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200
                                @endif">
                                {{ t(ucfirst(str_replace('_', ' ', $attendance->status))) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Location') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->location ?? '-' }}
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Time Information -->
            <div class="px-6 py-5 border-t border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-clock-history mr-2"></i>
                    {{ t('Time Information') }}
                </h3>
            </div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Check In Time') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->check_in_time ? $attendance->check_in_time->format('H:i') : '-' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Check Out Time') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->check_out_time ? $attendance->check_out_time->format('H:i') : '-' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Break Start Time') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->break_start_time ? $attendance->break_start_time->format('H:i') : '-' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Break End Time') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $attendance->break_end_time ? $attendance->break_end_time->format('H:i') : '-' }}
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Work Hours Summary -->
            <div class="px-6 py-5 border-t border-gray-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-hourglass-split mr-2"></i>
                    {{ t('Work Hours Summary') }}
                </h3>
            </div>
            <div class="px-6 py-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-clock text-2xl text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Total Hours') }}</p>
                                <p class="text-2xl font-semibold text-blue-600 dark:text-blue-400">
                                    {{ $attendance->total_hours ?? '0.00' }} {{ t('hours') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-orange-50 dark:bg-orange-900/20 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-alarm text-2xl text-orange-600 dark:text-orange-400"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Overtime Hours') }}</p>
                                <p class="text-2xl font-semibold text-orange-600 dark:text-orange-400">
                                    {{ $attendance->overtime_hours ?? '0.00' }} {{ t('hours') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-calendar-event text-2xl text-green-600 dark:text-green-400"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Working Hours') }}</p>
                                <p class="text-2xl font-semibold text-green-600 dark:text-green-400">
                                    {{ $attendance->working_hours ?? '0.00' }} {{ t('hours') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($attendance->notes)
                <div class="px-6 py-5 border-t border-gray-200 dark:border-dark-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        <i class="bi bi-file-text mr-2"></i>
                        {{ t('Notes') }}
                    </h3>
                </div>
                <div class="px-6 py-4">
                    <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $attendance->notes }}</p>
                </div>
            @endif

            <!-- Metadata -->
            <div class="px-6 py-4 bg-gray-50 dark:bg-dark-700/50 border-t border-gray-200 dark:border-dark-700">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ t('Created At') }}</dt>
                        <dd class="mt-1 text-xs text-gray-700 dark:text-gray-300">
                            {{ $attendance->created_at->format('d/m/Y H:i') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ t('Last Updated') }}</dt>
                        <dd class="mt-1 text-xs text-gray-700 dark:text-gray-300">
                            {{ $attendance->updated_at->format('d/m/Y H:i') }}
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Actions -->
            <div class="px-6 py-4 bg-gray-50 dark:bg-dark-700 border-t border-gray-200 dark:border-dark-700 flex justify-between items-center">
                <form action="{{ route('attendance.destroy', $attendance) }}" method="POST"
                    onsubmit="return confirm('{{ t('Are you sure you want to delete this attendance record?') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <i class="bi bi-trash mr-2"></i>
                        {{ t('Delete') }}
                    </button>
                </form>

                <div class="flex space-x-3">
                    <a href="{{ route('attendance.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-700 hover:bg-gray-50 dark:hover:bg-dark-600">
                        {{ t('Back to List') }}
                    </a>
                    <a href="{{ route('attendance.edit', $attendance) }}"
                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        <i class="bi bi-pencil-square mr-2"></i>
                        {{ t('Edit Record') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
