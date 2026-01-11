@extends('layouts.app')

@section('title', __('ການປະເມີນຜົນການເຮັດວຽກ'))

@section('content')
    <div class="space-y-6">
        <div class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">

            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-700">
                            <i class="bi bi-graph-up mr-2"></i>
                            {{ __('ການປະເມີນຜົນການເຮັດວຽກ') }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            <i class="bi bi-info-circle mr-2"></i>
                            {{ __('ຈັດການການປະເມີນຜົນການເຮັດວຽກຂອງພະນັກງານ') }}
                        </p>
                    </div>
                    @if (auth()->user() && in_array(auth()->user()->role, ['admin', 'hr_manager', 'hr_staff', 'manager']))
                        <div class="flex space-x-3">
                            <a href="{{ route('performance-reviews.create') }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                <i class="bi bi-plus-circle mr-2"></i>
                                {{ __('ສ້າງການປະເມີນໃໝ່') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg p-4">
            <div class="px-2 py-3 sm:p-4">
                <form method="GET" action="{{ route('performance-reviews.index') }}"
                    class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="employee_id"
                            class="block text-sm font-medium text-gray-500">{{ __('ພະນັກງານ') }}</label>
                        <select name="employee_id" id="employee_id"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ __('ທັງໝົດ') }}</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->employee_code }} - {{ $employee->first_name }}
                                    {{ $employee->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-500">{{ __('ສະຖານະ') }}</label>
                        <select name="status" id="status"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ __('ທັງໝົດ') }}</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                                {{ __('ຮ່າງ') }}</option>
                            <option value="pending_employee"
                                {{ request('status') == 'pending_employee' ? 'selected' : '' }}>{{ __('ລໍຖ້າພະນັກງານ') }}
                            </option>
                            <option value="pending_manager" {{ request('status') == 'pending_manager' ? 'selected' : '' }}>
                                {{ __('ລໍຖ້າຜູ້ຈັດການ') }}</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                {{ __('ສຳເລັດແລ້ວ') }}</option>
                        </select>
                    </div>

                    <div>
                        <label for="period" class="block text-sm font-medium text-gray-500">{{ __('ປີ') }}</label>
                        <select name="period" id="period"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="">{{ __('ທັງໝົດ') }}</option>
                            @for ($year = date('Y'); $year >= 2020; $year--)
                                <option value="{{ $year }}" {{ request('period') == $year ? 'selected' : '' }}>
                                    {{ $year }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gray-600 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            <i class="bi bi-search mr-2"></i>
                            {{ __('ຄົ້ນຫາ') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Reviews List -->
        <div class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 ">
            <ul role="list" class="divide-y divide-gray-200">
                @forelse($reviews as $review)
                    <li>
                        <div class="px-4 py-4 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center">
                                        <i class="bi bi-person-check text-primary-600"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="flex items-center">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $review->employee->first_name }} {{ $review->employee->last_name }}
                                        </p>
                                        <span
                                            class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    @if ($review->status === 'completed') bg-green-100 text-green-800
                                    @elseif($review->status === 'pending_employee') bg-yellow-100 text-yellow-800
                                    @elseif($review->status === 'pending_manager') bg-orange-100 text-orange-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                            @if ($review->status === 'draft')
                                                {{ __('ຮ່າງ') }}
                                            @elseif($review->status === 'pending_employee')
                                                {{ __('ລໍຖ້າພະນັກງານ') }}
                                            @elseif($review->status === 'pending_manager')
                                                {{ __('ລໍຖ້າຜູ້ຈັດການ') }}
                                            @else
                                                {{ __('ສຳເລັດແລ້ວ') }}
                                            @endif
                                        </span>
                                    </div>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500">
                                            {{ __('ໄລຍະເວລາ') }}: {{ $review->review_period }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ __('ຜູ້ປະເມີນ') }}: {{ $review->reviewer->first_name }}
                                            {{ $review->reviewer->last_name }}
                                        </p>
                                        @if ($review->average_rating > 0)
                                            <div class="flex items-center mt-1">
                                                <span class="text-sm text-gray-500 mr-2">{{ __('ຄະແນນສະເລ່ຍ') }}:</span>
                                                <div class="flex items-center">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i
                                                            class="bi bi-star{{ $i <= $review->average_rating ? '-fill text-yellow-400' : ' text-gray-300' }} text-sm"></i>
                                                    @endfor
                                                    <span
                                                        class="ml-1 text-sm text-gray-600">{{ number_format($review->average_rating, 1) }}/5</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('performance-reviews.show', $review) }}"
                                    class="text-primary-600 hover:text-primary-900 text-sm font-medium">
                                    {{ __('ເບິ່ງລາຍລະອຽດ') }}
                                </a>
                                @if (auth()->user() && (auth()->user()->role !== 'employee' || $review->employee_id == auth()->user()->employee->id))
                                    @if ($review->status !== 'completed')
                                        <a href="{{ route('performance-reviews.edit', $review) }}"
                                            class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                            {{ __('ແກ້ໄຂ') }}
                                        </a>
                                    @endif
                                @endif

                                @if (auth()->user() && in_array(auth()->user()->role, ['admin', 'hr_manager', 'hr_staff', 'manager']))
                                    @if ($review->status !== 'completed')
                                        <form method="POST" action="{{ route('performance-reviews.destroy', $review) }}"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('{{ __('ທ່ານແນ່ໃຈບໍ່ວ່າຕ້ອງການລຶບການປະເມີນນີ້?') }}')"
                                                class="text-red-600 hover:text-red-900 text-sm font-medium">
                                                {{ __('ລຶບ') }}
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="px-4 py-8 text-center">
                        <div class="text-gray-500">
                            <i class="bi bi-inbox text-4xl mb-4"></i>
                            <p>{{ __('ບໍ່ມີການປະເມີນຜົນການເຮັດວຽກ') }}</p>
                        </div>
                    </li>
                @endforelse
            </ul>
        </div>

        <!-- Pagination -->
        @if ($reviews->hasPages())
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $reviews->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection
