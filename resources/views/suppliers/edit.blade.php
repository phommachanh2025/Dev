@extends('layouts.app')

@section('title', 'ແກ້ໄຂຜູ້ສະໜອງ - Asset Management')

@section('content')
    <div class="space-y-6">
        <!-- Page header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-pencil-square mr-2 text-primary-600"></i>
                    ແກ້ໄຂຜູ້ສະໜອງ
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    ແກ້ໄຂຂໍ້ມູນ: {{ $supplier->name }}
                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('suppliers.index') }}"
                    class="inline-flex items-center rounded-md bg-white dark:bg-dark-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-dark-600 hover:bg-gray-50 dark:hover:bg-dark-600">
                    <i class="bi bi-arrow-left mr-2"></i>
                    ກັບຄືນ
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg">
            <form action="{{ route('suppliers.update', $supplier) }}" method="POST" class="space-y-6 p-6">
                @csrf
                @method('PUT')

                <!-- Company Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-building mr-2"></i>
                        ຂໍ້ມູນບໍລິສັດ
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                ຊື່ບໍລິສັດ <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name"
                                value="{{ old('name', $supplier->name) }}" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100 @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact_person" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                ຜູ້ຕິດຕໍ່
                            </label>
                            <input type="text" name="contact_person" id="contact_person"
                                value="{{ old('contact_person', $supplier->contact_person) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="tax_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                ເລກທີ່ເສຍພາສີ
                            </label>
                            <input type="text" name="tax_id" id="tax_id"
                                value="{{ old('tax_id', $supplier->tax_id) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-telephone mr-2"></i>
                        ຂໍ້ມູນຕິດຕໍ່
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                ເບີໂທລະສັບ
                            </label>
                            <input type="text" name="phone" id="phone"
                                value="{{ old('phone', $supplier->phone) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                ອີເມວ
                            </label>
                            <input type="email" name="email" id="email"
                                value="{{ old('email', $supplier->email) }}"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="website" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                ເວັບໄຊທ໌
                            </label>
                            <input type="url" name="website" id="website"
                                value="{{ old('website', $supplier->website) }}" placeholder="https://"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                        </div>

                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                ທີ່ຢູ່
                            </label>
                            <textarea name="address" id="address" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">{{ old('address', $supplier->address) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="bi bi-info-circle mr-2"></i>
                        ຂໍ້ມູນເພີ່ມເຕີມ
                    </h3>
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            ໝາຍເຫດ
                        </label>
                        <textarea name="notes" id="notes" rows="3"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">{{ old('notes', $supplier->notes) }}</textarea>
                    </div>
                </div>

                <!-- Status -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            {{ old('is_active', $supplier->is_active) ? 'checked' : '' }}
                            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded dark:bg-dark-700 dark:border-dark-600">
                        <label for="is_active" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                            ເປີດໃຊ້ງານ
                        </label>
                    </div>
                </div>

                <!-- Form actions -->
                <div class="border-t border-gray-200 dark:border-dark-700 pt-6">
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('suppliers.index') }}"
                            class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-dark-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-700 hover:bg-gray-50 dark:hover:bg-dark-600">
                            ຍົກເລີກ
                        </a>
                        <button type="submit"
                            class="inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            <i class="bi bi-save mr-2"></i>
                            ບັນທຶກການແກ້ໄຂ
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
