@extends('layouts.app')

@section('title', __('ລາຍລະອຽດການປະເມີນຜົນການເຮັດວຽກ'))

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Header -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            {{ __('ການປະເມີນຜົນການເຮັດວຽກ') }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $performanceReview->employee->first_name }} {{ $performanceReview->employee->last_name }}
                            ({{ $performanceReview->employee->employee_code }})
                        </p>
                    </div>
                    <div class="flex items-center space-x-3">
                        @if ($performanceReview->status === 'completed')
                            <a href="{{ route('performance-reviews.export-pdf', $performanceReview) }}"
                                class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                <i class="bi bi-download mr-2"></i>
                                {{ __('ດາວໂຫຼດ PDF') }}
                            </a>
                        @endif
                        @if (auth()->user() &&
                                (in_array(auth()->user()->role, ['admin', 'hr_manager', 'hr_staff', 'manager']) ||
                                    ($performanceReview->employee->user_id == auth()->id() && $performanceReview->status !== 'completed')))
                            @if ($performanceReview->status !== 'completed')
                                <a href="{{ route('performance-reviews.edit', $performanceReview) }}"
                                    class="inline-flex items-center px-3 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
                                    <i class="bi bi-pencil mr-2"></i>
                                    {{ __('ແກ້ໄຂ') }}
                                </a>
                            @endif
                        @endif
                        <a href="{{ route('performance-reviews.index') }}"
                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            <i class="bi bi-arrow-left mr-2"></i>
                            {{ __('ກັບໄປ') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Basic Information -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h4 class="text-lg font-medium text-gray-900 mb-4">{{ __('ຂໍ້ມູນພື້ນຖານ') }}</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">{{ __('ພະນັກງານ') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $performanceReview->employee->first_name }} {{ $performanceReview->employee->last_name }}
                            <span class="text-gray-500">({{ $performanceReview->employee->employee_code }})</span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">{{ __('ຜູ້ປະເມີນ') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $performanceReview->reviewer->first_name }} {{ $performanceReview->reviewer->last_name }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">{{ __('ໄລຍະເວລາປະເມີນ') }}</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $performanceReview->review_period }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">{{ __('ສະຖານະ') }}</dt>
                        <dd class="mt-1">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            @if ($performanceReview->status === 'completed') bg-green-100 text-green-800
                            @elseif($performanceReview->status === 'pending_employee') bg-yellow-100 text-yellow-800
                            @elseif($performanceReview->status === 'pending_manager') bg-orange-100 text-orange-800
                            @else bg-gray-100 text-gray-800 @endif">
                                @if ($performanceReview->status === 'draft')
                                    {{ __('ຮ່າງ') }}
                                @elseif($performanceReview->status === 'pending_employee')
                                    {{ __('ລໍຖ້າພະນັກງານ') }}
                                @elseif($performanceReview->status === 'pending_manager')
                                    {{ __('ລໍຖ້າຜູ້ຈັດການ') }}
                                @else
                                    {{ __('ສຳເລັດແລ້ວ') }}
                                @endif
                            </span>
                        </dd>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Ratings -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h4 class="text-lg font-medium text-gray-900 mb-4">{{ __('ການປະເມີນຄະແນນ') }}</h4>

                @if ($performanceReview->average_rating > 0)
                    <div class="mb-6 text-center">
                        <div class="text-3xl font-bold text-gray-900">
                            {{ number_format($performanceReview->average_rating, 1) }}/5</div>
                        <div class="flex justify-center items-center mt-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <i
                                    class="bi bi-star{{ $i <= $performanceReview->average_rating ? '-fill text-yellow-400' : ' text-gray-300' }} text-lg"></i>
                            @endfor
                        </div>
                        <p class="text-sm text-gray-500 mt-1">{{ __('ຄະແນນສະເລ່ຍ') }}</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if ($performanceReview->goals_achievement)
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-700">{{ __('ການບັນລຸເປົ້າໝາຍ') }}</span>
                            <div class="flex items-center">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="bi bi-star{{ $i <= $performanceReview->goals_achievement ? '-fill text-yellow-400' : ' text-gray-300' }} text-sm"></i>
                                @endfor
                                <span
                                    class="ml-2 text-sm text-gray-600">{{ $performanceReview->goals_achievement }}/5</span>
                            </div>
                        </div>
                    @endif

                    @if ($performanceReview->technical_skills)
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-700">{{ __('ທັກສະດ້ານເທັກນິກ') }}</span>
                            <div class="flex items-center">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="bi bi-star{{ $i <= $performanceReview->technical_skills ? '-fill text-yellow-400' : ' text-gray-300' }} text-sm"></i>
                                @endfor
                                <span
                                    class="ml-2 text-sm text-gray-600">{{ $performanceReview->technical_skills }}/5</span>
                            </div>
                        </div>
                    @endif

                    @if ($performanceReview->communication_skills)
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-700">{{ __('ທັກສະການສື່ສານ') }}</span>
                            <div class="flex items-center">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="bi bi-star{{ $i <= $performanceReview->communication_skills ? '-fill text-yellow-400' : ' text-gray-300' }} text-sm"></i>
                                @endfor
                                <span
                                    class="ml-2 text-sm text-gray-600">{{ $performanceReview->communication_skills }}/5</span>
                            </div>
                        </div>
                    @endif

                    @if ($performanceReview->teamwork)
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-700">{{ __('ການເຮັດວຽກເປັນທີມ') }}</span>
                            <div class="flex items-center">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="bi bi-star{{ $i <= $performanceReview->teamwork ? '-fill text-yellow-400' : ' text-gray-300' }} text-sm"></i>
                                @endfor
                                <span class="ml-2 text-sm text-gray-600">{{ $performanceReview->teamwork }}/5</span>
                            </div>
                        </div>
                    @endif

                    @if ($performanceReview->leadership)
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-700">{{ __('ຄວາມເປັນຜູ້ນຳ') }}</span>
                            <div class="flex items-center">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="bi bi-star{{ $i <= $performanceReview->leadership ? '-fill text-yellow-400' : ' text-gray-300' }} text-sm"></i>
                                @endfor
                                <span class="ml-2 text-sm text-gray-600">{{ $performanceReview->leadership }}/5</span>
                            </div>
                        </div>
                    @endif

                    @if ($performanceReview->initiative)
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-700">{{ __('ຄວາມກ້າວຫນ້າ') }}</span>
                            <div class="flex items-center">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="bi bi-star{{ $i <= $performanceReview->initiative ? '-fill text-yellow-400' : ' text-gray-300' }} text-sm"></i>
                                @endfor
                                <span class="ml-2 text-sm text-gray-600">{{ $performanceReview->initiative }}/5</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        @if ($performanceReview->strengths || $performanceReview->areas_for_improvement || $performanceReview->goals_next_period)
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">{{ __('ຄຳເຫັນແລະຂໍ້ແນະນຳ') }}</h4>

                    @if ($performanceReview->strengths)
                        <div class="mb-6">
                            <dt class="text-sm font-medium text-gray-500 mb-2">{{ __('ຈຸດແຂງ') }}</dt>
                            <dd class="text-sm text-gray-900 bg-green-50 p-3 rounded-md">
                                {{ $performanceReview->strengths }}
                            </dd>
                        </div>
                    @endif

                    @if ($performanceReview->areas_for_improvement)
                        <div class="mb-6">
                            <dt class="text-sm font-medium text-gray-500 mb-2">{{ __('ຈຸດທີ່ຄວນປັບປຸງ') }}</dt>
                            <dd class="text-sm text-gray-900 bg-orange-50 p-3 rounded-md">
                                {{ $performanceReview->areas_for_improvement }}
                            </dd>
                        </div>
                    @endif

                    @if ($performanceReview->goals_next_period)
                        <div class="mb-6">
                            <dt class="text-sm font-medium text-gray-500 mb-2">{{ __('ເປົ້າໝາຍໄລຍະຕໍ່ໄປ') }}</dt>
                            <dd class="text-sm text-gray-900 bg-primary-50 p-3 rounded-md">
                                {{ $performanceReview->goals_next_period }}
                            </dd>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Employee Comments -->
        @if ($performanceReview->employee_comments)
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">{{ __('ຄຳເຫັນຂອງພະນັກງານ') }}</h4>
                    <div class="bg-gray-50 p-3 rounded-md">
                        <p class="text-sm text-gray-900">{{ $performanceReview->employee_comments }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Status Update Section -->
        @if (
            $performanceReview->status !== 'completed' &&
                (auth()->user()->employee->id === $performanceReview->employee_id ||
                    auth()->user()->employee->id === $performanceReview->reviewer_id ||
                    auth()->user()->hasAnyRole(['admin', 'hr_manager'])))
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">{{ __('ອັບເດດສະຖານະ') }}</h4>

                    <form method="POST" action="{{ route('performance-reviews.update-status', $performanceReview) }}">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="status"
                                    class="block text-sm font-medium text-gray-700">{{ __('ສະຖານະໃໝ່') }}</label>
                                <select name="status" id="status"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500">
                                    <option value="draft" {{ $performanceReview->status === 'draft' ? 'selected' : '' }}>
                                        {{ __('ຮ່າງ') }}</option>
                                    <option value="pending_employee"
                                        {{ $performanceReview->status === 'pending_employee' ? 'selected' : '' }}>
                                        {{ __('ລໍຖ້າພະນັກງານ') }}</option>
                                    <option value="pending_manager"
                                        {{ $performanceReview->status === 'pending_manager' ? 'selected' : '' }}>
                                        {{ __('ລໍຖ້າຜູ້ຈັດການ') }}</option>
                                    <option value="completed"
                                        {{ $performanceReview->status === 'completed' ? 'selected' : '' }}>
                                        {{ __('ສຳເລັດແລ້ວ') }}</option>
                                </select>
                            </div>

                            <div>
                                <label for="comments"
                                    class="block text-sm font-medium text-gray-700">{{ __('ຄຳເຫັນເພີ່ມເຕີມ') }}</label>
                                <input type="text" name="comments" id="comments"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                                    placeholder="{{ __('ຄຳເຫັນ (ຖ້າມີ)') }}">
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
                                <i class="bi bi-check-circle mr-2"></i>
                                {{ __('ອັບເດດສະຖານະ') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
