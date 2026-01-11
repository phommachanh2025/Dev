@extends('layouts.app')

@section('title', 'Deduction Details - HRM Laos Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
        <div class="border-b border-gray-200 dark:border-dark-700 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="h-20 w-20 rounded-full bg-gradient-to-r from-primary-500 to-purple-600 flex items-center justify-center">
                            <i class="bi bi-wallet-fill text-3xl text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $deduction->name }}
                        </h1>
                        <p class="text-lg text-gray-600 dark:text-gray-300">{{ $deduction->description }}</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                        @if ($deduction->is_active) bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300
                        @else bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300 @endif">
                        {{ $deduction->is_active ? t('Active') : t('Inactive') }}
                    </span>
                    
                    <a href="{{ route('deductions.edit', $deduction) }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm bg-white dark:bg-dark-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="bi bi-pencil-square mr-2"></i>
                        {{ t('Edit') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Deduction Details -->
    <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ t('Deduction Details') }}</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Type') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ ucfirst($deduction->type) }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Amount') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ number_format($deduction->amount, 2) }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Frequency') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ ucfirst($deduction->frequency) }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Effective Date') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $deduction->effective_from->format('M d, Y') }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Mandatory') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $deduction->is_mandatory ? t('Yes') : t('No') }}</p>
            </div>
             @if($deduction->calculation_rule)
            <div class="md:col-span-2">
                <label class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ t('Calculation Rule') }}</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $deduction->calculation_rule }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
