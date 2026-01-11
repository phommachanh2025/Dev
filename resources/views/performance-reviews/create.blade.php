@extends('layouts.app')

@section('title', __('ສ້າງການປະເມີນຜົນການເຮັດວຽກ'))

@section('content')
    <div class="space-y-6">
        <div class="dark:bg-dark-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3
                            class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                            <i class="bi bi-plus-circle mr-2"></i>
                            {{ __('ສ້າງການປະເມີນຜົນການເຮັດວຽກໃໝ່') }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            <i class="bi bi-info-circle mr-2"></i>
                            {{ __('ກະລຸນາຕື່ມຂໍ້ມູນການປະເມີນຜົນການເຮັດວຽກ') }}
                        </p>
                    </div>
                    <a href="{{ route('performance-reviews.index') }}"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-100 bg-primary-600 hover:bg-primary-700">
                        <i class="bi bi-arrow-left mr-2"></i>
                        {{ __('ກັບໄປ') }}
                    </a>
                </div>

                <form method="POST" action="{{ route('performance-reviews.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Employee Selection -->
                        <div>
                            <label for="employee_id" class="block text-sm font-medium text-gray-500">
                                {{ __('ພະນັກງານ') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="employee_id" id="employee_id" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('employee_id') border-red-300 @enderror">
                                <option value="">{{ __('ເລືອກພະນັກງານ') }}</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->employee_code }} - {{ $employee->first_name }}
                                        {{ $employee->last_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Reviewer Selection -->
                        <div>
                            <label for="reviewer_id" class="block text-sm font-medium text-gray-500">
                                {{ __('ຜູ້ປະເມີນ') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="reviewer_id" id="reviewer_id" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('reviewer_id') border-red-300 @enderror">
                                <option value="">{{ __('ເລືອກຜູ້ປະເມີນ') }}</option>
                                @foreach ($reviewers as $reviewer)
                                    <option value="{{ $reviewer->id }}"
                                        {{ old('reviewer_id') == $reviewer->id ? 'selected' : '' }}>
                                        {{ $reviewer->first_name }} {{ $reviewer->last_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('reviewer_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Review Period Start -->
                        <div>
                            <label for="overall_rating" class="block text-sm font-medium text-gray-500">
                                {{ __('ວັນທີເລີ່ມຕົ້ນ') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="review_period_start" id="review_period_start"
                                value="{{ old('review_period_start') }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('review_period_start') border-red-300 @enderror ">
                            @error('review_period_start')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Review Period End -->
                        <div>
                            <label for="overall_rating" class="block text-sm font-medium text-gray-500">
                                {{ __('ວັນທີສິ້ນສຸດ') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="review_period_end" id="review_period_end"
                                value="{{ old('review_period_end') }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 @error('review_period_end') border-red-300 @enderror ">
                            @error('review_period_end')
                                <p class="mt-1 text-sm text-gray-500">
                                    <i class="bi bi-exclamation-triangle-fill mr-2"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Rating Section -->
                    <div class="mt-8">
                        <h4
                            class="text-2xl font-bold leading-7 text-slate-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                            <i class="bi bi-star-fill mr-2"></i>
                            {{ __('ການປະເມີນຄະແນນ') }}
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Overall Rating -->
                            <div class="md:col-span-2">
                                <label for="overall_rating" class="block text-sm font-medium text-gray-500">
                                    <i class="bi bi-info-circle mr-2"></i>
                                    {{ __('ຄະແນນລວມ') }}
                                </label>
                                <select name="overall_rating" id="overall_rating"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 ">
                                    <option value="">{{ __('ເລືອກຄະແນນ') }}</option>
                                    <option value="1" {{ old('overall_rating') == '1' ? 'selected' : '' }}>1 -
                                        {{ __('ບໍ່ດີ') }}</option>
                                    <option value="2" {{ old('overall_rating') == '2' ? 'selected' : '' }}>2 -
                                        {{ __('ປານກາງ') }}</option>
                                    <option value="3" {{ old('overall_rating') == '3' ? 'selected' : '' }}>3 -
                                        {{ __('ດີ') }}</option>
                                    <option value="4" {{ old('overall_rating') == '4' ? 'selected' : '' }}>4 -
                                        {{ __('ດີຫຼາຍ') }}</option>
                                    <option value="5" {{ old('overall_rating') == '5' ? 'selected' : '' }}>5 -
                                        {{ __('ດີເລີດ') }}</option>
                                </select>
                            </div>

                            <!-- Goals Achievement -->
                            <div>
                                <label for="goals_achievement" class="block text-sm font-medium text-gray-500">
                                    {{ __('ການບັນລຸເປົ້າໝາຍ') }}
                                </label>
                                <select name="goals_achievement" id="goals_achievement"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value="">{{ __('ເລືອກຄະແນນ') }}</option>
                                    <option value="1" {{ old('goals_achievement') == '1' ? 'selected' : '' }}>1 -
                                        {{ __('ບໍ່ດີ') }}</option>
                                    <option value="2" {{ old('goals_achievement') == '2' ? 'selected' : '' }}>2 -
                                        {{ __('ປານກາງ') }}</option>
                                    <option value="3" {{ old('goals_achievement') == '3' ? 'selected' : '' }}>3 -
                                        {{ __('ດີ') }}</option>
                                    <option value="4" {{ old('goals_achievement') == '4' ? 'selected' : '' }}>4 -
                                        {{ __('ດີຫຼາຍ') }}</option>
                                    <option value="5" {{ old('goals_achievement') == '5' ? 'selected' : '' }}>5 -
                                        {{ __('ດີເລີດ') }}</option>
                                </select>
                            </div>

                            <!-- Technical Skills -->
                            <div>
                                <label for="technical_skills" class="block text-sm font-medium text-gray-500">
                                    {{ __('ທັກສະດ້ານເທັກນິກ') }}
                                </label>
                                <select name="technical_skills" id="technical_skills"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value="">{{ __('ເລືອກຄະແນນ') }}</option>
                                    <option value="1" {{ old('technical_skills') == '1' ? 'selected' : '' }}>1 -
                                        {{ __('ບໍ່ດີ') }}</option>
                                    <option value="2" {{ old('technical_skills') == '2' ? 'selected' : '' }}>2 -
                                        {{ __('ປານກາງ') }}</option>
                                    <option value="3" {{ old('technical_skills') == '3' ? 'selected' : '' }}>3 -
                                        {{ __('ດີ') }}</option>
                                    <option value="4" {{ old('technical_skills') == '4' ? 'selected' : '' }}>4 -
                                        {{ __('ດີຫຼາຍ') }}</option>
                                    <option value="5" {{ old('technical_skills') == '5' ? 'selected' : '' }}>5 -
                                        {{ __('ດີເລີດ') }}</option>
                                </select>
                            </div>

                            <!-- Communication Skills -->
                            <div>
                                <label for="communication_skills" class="block text-sm font-medium text-gray-500">
                                    {{ __('ທັກສະການສື່ສານ') }}
                                </label>
                                <select name="communication_skills" id="communication_skills"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value="">{{ __('ເລືອກຄະແນນ') }}</option>
                                    <option value="1" {{ old('communication_skills') == '1' ? 'selected' : '' }}>1 -
                                        {{ __('ບໍ່ດີ') }}</option>
                                    <option value="2" {{ old('communication_skills') == '2' ? 'selected' : '' }}>2 -
                                        {{ __('ປານກາງ') }}</option>
                                    <option value="3" {{ old('communication_skills') == '3' ? 'selected' : '' }}>3 -
                                        {{ __('ດີ') }}</option>
                                    <option value="4" {{ old('communication_skills') == '4' ? 'selected' : '' }}>4 -
                                        {{ __('ດີຫຼາຍ') }}</option>
                                    <option value="5" {{ old('communication_skills') == '5' ? 'selected' : '' }}>5 -
                                        {{ __('ດີເລີດ') }}</option>
                                </select>
                            </div>

                            <!-- Teamwork -->
                            <div>
                                <label for="teamwork" class="block text-sm font-medium text-gray-500">
                                    {{ __('ການເຮັດວຽກເປັນທີມ') }}
                                </label>
                                <select name="teamwork" id="teamwork"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value="">{{ __('ເລືອກຄະແນນ') }}</option>
                                    <option value="1" {{ old('teamwork') == '1' ? 'selected' : '' }}>1 -
                                        {{ __('ບໍ່ດີ') }}</option>
                                    <option value="2" {{ old('teamwork') == '2' ? 'selected' : '' }}>2 -
                                        {{ __('ປານກາງ') }}</option>
                                    <option value="3" {{ old('teamwork') == '3' ? 'selected' : '' }}>3 -
                                        {{ __('ດີ') }}</option>
                                    <option value="4" {{ old('teamwork') == '4' ? 'selected' : '' }}>4 -
                                        {{ __('ດີຫຼາຍ') }}</option>
                                    <option value="5" {{ old('teamwork') == '5' ? 'selected' : '' }}>5 -
                                        {{ __('ດີເລີດ') }}</option>
                                </select>
                            </div>

                            <!-- Leadership -->
                            <div>
                                <label for="leadership" class="block text-sm font-medium text-gray-500">
                                    {{ __('ຄວາມເປັນຜູ້ນຳ') }}
                                </label>
                                <select name="leadership" id="leadership"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value="">{{ __('ເລືອກຄະແນນ') }}</option>
                                    <option value="1" {{ old('leadership') == '1' ? 'selected' : '' }}>1 -
                                        {{ __('ບໍ່ດີ') }}</option>
                                    <option value="2" {{ old('leadership') == '2' ? 'selected' : '' }}>2 -
                                        {{ __('ປານກາງ') }}</option>
                                    <option value="3" {{ old('leadership') == '3' ? 'selected' : '' }}>3 -
                                        {{ __('ດີ') }}</option>
                                    <option value="4" {{ old('leadership') == '4' ? 'selected' : '' }}>4 -
                                        {{ __('ດີຫຼາຍ') }}</option>
                                    <option value="5" {{ old('leadership') == '5' ? 'selected' : '' }}>5 -
                                        {{ __('ດີເລີດ') }}</option>
                                </select>
                            </div>

                            <!-- Initiative -->
                            <div>
                                <label for="initiative" class="block text-sm font-medium text-gray-500">
                                    {{ __('ຄວາມກ້າວຫນ້າ') }}
                                </label>
                                <select name="initiative" id="initiative"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                    <option value="">{{ __('ເລືອກຄະແນນ') }}</option>
                                    <option value="1" {{ old('initiative') == '1' ? 'selected' : '' }}>1 -
                                        {{ __('ບໍ່ດີ') }}</option>
                                    <option value="2" {{ old('initiative') == '2' ? 'selected' : '' }}>2 -
                                        {{ __('ປານກາງ') }}</option>
                                    <option value="3" {{ old('initiative') == '3' ? 'selected' : '' }}>3 -
                                        {{ __('ດີ') }}</option>
                                    <option value="4" {{ old('initiative') == '4' ? 'selected' : '' }}>4 -
                                        {{ __('ດີຫຼາຍ') }}</option>
                                    <option value="5" {{ old('initiative') == '5' ? 'selected' : '' }}>5 -
                                        {{ __('ດີເລີດ') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Comments Section -->
                    <div class="mt-8 space-y-6">
                        <h4 class="text-lg font-medium text-gray-500">
                            <i class="bi bi-chat-dots-fill mr-2"></i>
                            {{ __('ຄຳເຫັນແລະຂໍ້ແນະນຳ') }}
                        </h4>

                        <div>
                            <label for="strengths" class="block text-sm font-medium text-gray-500">
                                {{ __('ຈຸດແຂງ') }}
                            </label>
                            <textarea name="strengths" id="strengths" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"
                                placeholder="{{ __('ຈຸດແຂງຂອງພະນັກງານ...') }}">{{ old('strengths') }}</textarea>
                        </div>

                        <div>
                            <label for="areas_for_improvement" class="block text-sm font-medium text-gray-500">
                                {{ __('ຈຸດທີ່ຄວນປັບປຸງ') }}
                            </label>
                            <textarea name="areas_for_improvement" id="areas_for_improvement" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"
                                placeholder="{{ __('ຈຸດທີ່ຄວນປັບປຸງ...') }}">{{ old('areas_for_improvement') }}</textarea>
                        </div>

                        <div>
                            <label for="goals_next_period" class="block text-sm font-medium text-gray-500">
                                {{ __('ເປົ້າໝາຍໄລຍະຕໍ່ໄປ') }}
                            </label>
                            <textarea name="goals_next_period" id="goals_next_period" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"
                                placeholder="{{ __('ເປົ້າໝາຍສຳລັບໄລຍະຕໍ່ໄປ...') }}">{{ old('goals_next_period') }}</textarea>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mt-8">
                        <label for="status" class="block text-sm font-medium text-gray-500">
                            {{ __('ສະຖານະ') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="status" id="status" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>{{ __('ຮ່າງ') }}
                            </option>
                            <option value="pending_employee" {{ old('status') == 'pending_employee' ? 'selected' : '' }}>
                                {{ __('ສົ່ງໃຫ້ພະນັກງານ') }}</option>
                            <option value="pending_manager" {{ old('status') == 'pending_manager' ? 'selected' : '' }}>
                                {{ __('ສົ່ງໃຫ້ຜູ້ຈັດການ') }}</option>
                        </select>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="mt-8 flex justify-end space-x-3">
                        <a href="{{ route('performance-reviews.index') }}"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-100 bg-primary-600 hover:bg-primary-700">
                            {{ __('ຍົກເລີກ') }}
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-100 bg-primary-600 hover:bg-primary-700">
                            <i class="bi bi-check-circle mr-2"></i>
                            {{ __('ບັນທຶກການປະເມີນ') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
