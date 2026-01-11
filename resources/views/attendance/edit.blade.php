@extends('layouts.app')

@section('title', t('Edit Attendance Record') . ' - ' . t('Attendance Management'))

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-pencil-square mr-2 text-primary-600"></i>
                    {{ t('Edit Attendance Record') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    {{ t('Edit') }}: {{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }} - {{ $attendance->attendance_date->format('d/m/Y') }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('attendance.index') }}"
                    class="inline-flex items-center rounded-md bg-white dark:bg-dark-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-dark-600 hover:bg-gray-50 dark:hover:bg-dark-600">
                    <i class="bi bi-arrow-left mr-2"></i>
                    {{ t('Back') }}
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg">
            <form action="{{ route('attendance.update', $attendance) }}" method="POST" class="space-y-6 p-6">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-info-circle mr-2"></i>
                        {{ t('Attendance Information') }}
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="employee_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Employee') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="employee_id" id="employee_id" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="">-- {{ t('Select') }} {{ t('Employee') }} --</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ old('employee_id', $attendance->employee_id) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->employee_code }} - {{ $employee->first_name }} {{ $employee->last_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="attendance_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Attendance Date') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="attendance_date" id="attendance_date"
                                value="{{ old('attendance_date', $attendance->attendance_date->format('Y-m-d')) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            @error('attendance_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Status') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="status" id="status" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                                <option value="present" {{ old('status', $attendance->status) == 'present' ? 'selected' : '' }}>{{ t('Present') }}</option>
                                <option value="absent" {{ old('status', $attendance->status) == 'absent' ? 'selected' : '' }}>{{ t('Absent') }}</option>
                                <option value="late" {{ old('status', $attendance->status) == 'late' ? 'selected' : '' }}>{{ t('Late') }}</option>
                                <option value="half_day" {{ old('status', $attendance->status) == 'half_day' ? 'selected' : '' }}>{{ t('Half Day') }}</option>
                                <option value="on_leave" {{ old('status', $attendance->status) == 'on_leave' ? 'selected' : '' }}>{{ t('On Leave') }}</option>
                                <option value="holiday" {{ old('status', $attendance->status) == 'holiday' ? 'selected' : '' }}>{{ t('Holiday') }}</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Location') }}
                            </label>
                            <input type="text" name="location" id="location"
                                value="{{ old('location', $attendance->location) }}"
                                placeholder="{{ t('Office') }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            @error('location')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Time Information -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-clock mr-2"></i>
                        {{ t('Time Information') }}
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="check_in_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Check In Time') }}
                            </label>
                            <input type="time" name="check_in_time" id="check_in_time"
                                value="{{ old('check_in_time', $attendance->check_in_time?->format('H:i')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            @error('check_in_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="check_out_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Check Out Time') }}
                            </label>
                            <input type="time" name="check_out_time" id="check_out_time"
                                value="{{ old('check_out_time', $attendance->check_out_time?->format('H:i')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            @error('check_out_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="break_start_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Break Start Time') }}
                            </label>
                            <input type="time" name="break_start_time" id="break_start_time"
                                value="{{ old('break_start_time', $attendance->break_start_time?->format('H:i')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            @error('break_start_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="break_end_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ t('Break End Time') }}
                            </label>
                            <input type="time" name="break_end_time" id="break_end_time"
                                value="{{ old('break_end_time', $attendance->break_end_time?->format('H:i')) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                            @error('break_end_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        <i class="bi bi-info-circle mr-1"></i>
                        {{ t('Total hours and overtime will be calculated automatically') }}
                    </p>

                    @if($attendance->total_hours)
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3">
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ t('Total Hours') }}</p>
                                <p class="text-lg font-semibold text-blue-600 dark:text-blue-400">{{ $attendance->total_hours }} {{ t('hours') }}</p>
                            </div>
                            <div class="bg-orange-50 dark:bg-orange-900/20 rounded-lg p-3">
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ t('Overtime Hours') }}</p>
                                <p class="text-lg font-semibold text-orange-600 dark:text-orange-400">{{ $attendance->overtime_hours }} {{ t('hours') }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Notes -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-file-text mr-2"></i>
                        {{ t('Notes') }}
                    </h3>
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ t('Notes') }}
                        </label>
                        <textarea name="notes" id="notes" rows="4"
                            placeholder="{{ t('Add any additional notes or comments') }}"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">{{ old('notes', $attendance->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Form actions -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('attendance.index') }}"
                            class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-dark-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-700 hover:bg-gray-50 dark:hover:bg-dark-600">
                            {{ t('Cancel') }}
                        </a>
                        <button type="submit"
                            class="inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            <i class="bi bi-save mr-2"></i>
                            {{ t('Save') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
