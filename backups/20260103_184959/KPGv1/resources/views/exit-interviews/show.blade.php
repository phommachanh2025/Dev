@extends('layouts.app')

@section('title', 'Exit Interview Details - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
        <div class="border-b border-gray-200 dark:border-dark-700 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="h-20 w-20 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                            <i class="bi bi-person-check text-3xl text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $exitInterview->resignation->employee->full_name }}
                        </h1>
                        <p class="text-lg text-gray-600 dark:text-gray-300">{{ t('Exit Interview') }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ t('Interview Date') }}: {{ $exitInterview->interview_date->format('M d, Y') }}
                        </p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                        @if ($exitInterview->overall_experience === 'excellent') bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                        @elseif($exitInterview->overall_experience === 'good') bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300
                        @elseif($exitInterview->overall_experience === 'average') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300
                        @else bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300 @endif">
                        {{ ucfirst($exitInterview->overall_experience) }}
                    </span>
                    
                    <a href="{{ route('exit-interviews.edit', $exitInterview) }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm bg-white dark:bg-dark-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="bi bi-pencil-square mr-2"></i>
                        {{ t('Edit') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Interview Details -->
    <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ t('Interview Details') }}</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Interview Date') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exitInterview->interview_date->format('M d, Y') }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Interviewed By') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exitInterview->interviewer->full_name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Overall Experience') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ ucfirst($exitInterview->overall_experience) }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Would Rehire') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exitInterview->would_rehire ?: t('Not specified') }}</p>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Feedback') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exitInterview->feedback ?: t('No feedback provided') }}</p>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Suggestions') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $exitInterview->suggestions ?: t('No suggestions provided') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
