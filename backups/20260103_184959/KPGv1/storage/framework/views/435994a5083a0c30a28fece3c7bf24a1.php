<?php $__env->startSection('content'); ?>
    <div class="max-w-4xl mx-auto">
        <div class="bg-white dark:bg-dark-800 shadow-sm rounded-lg overflow-hidden">
            <!-- Header -->
            <div class="border-b border-gray-200 dark:border-dark-700 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            <?php echo e(t('Edit Employee')); ?>

                        </h1>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            <?php echo e(t('Update employee information')); ?>

                        </p>
                    </div>
                    <a href="<?php echo e(route('employees.show', $employee)); ?>"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm bg-white dark:bg-dark-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-dark-600">
                        <i class="bi bi-arrow-left mr-2"></i>
                        <?php echo e(t('Back')); ?>

                    </a>
                </div>
            </div>

            <!-- Form -->
            <form action="<?php echo e(route('employees.update', $employee)); ?>" method="POST" class="p-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <!-- Personal Information Section -->
                <div class="mb-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                        <?php echo e(t('Personal Information')); ?>

                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('First Name')); ?> <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="first_name" name="first_name"
                                value="<?php echo e(old('first_name', $employee->first_name)); ?>" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Last Name')); ?> <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="last_name" name="last_name"
                                value="<?php echo e(old('last_name', $employee->last_name)); ?>" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Email')); ?>

                            </label>
                            <input type="email" id="email" name="email"
                                value="<?php echo e(old('email', $employee->email)); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Phone')); ?> <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="phone" name="phone"
                                value="<?php echo e(old('phone', $employee->phone)); ?>" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="date_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Date of Birth')); ?>

                            </label>
                            <input type="date" id="date_of_birth" name="date_of_birth"
                                value="<?php echo e(old('date_of_birth', $employee->date_of_birth ? \Carbon\Carbon::parse($employee->date_of_birth)->format('Y-m-d') : '')); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['date_of_birth'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Gender')); ?>

                            </label>
                            <select id="gender" name="gender"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value=""><?php echo e(t('Select Gender')); ?></option>
                                <option value="male" <?php echo e(old('gender', $employee->gender) === 'male' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Male')); ?></option>
                                <option value="female"
                                    <?php echo e(old('gender', $employee->gender) === 'female' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Female')); ?></option>
                                <option value="other"
                                    <?php echo e(old('gender', $employee->gender) === 'other' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Other')); ?></option>
                            </select>
                            <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Address')); ?> <span class="text-red-500">*</span>
                            </label>
                            <textarea id="address" name="address" rows="3" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"><?php echo e(old('address', $employee->address)); ?></textarea>
                            <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Location Fields -->
                        <div>
                            <label for="country_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Country')); ?>

                            </label>
                            <select name="country_id" id="country_id" onchange="loadProvinces(this.value)"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value=""><?php echo e(t('Select Country')); ?></option>
                                <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($country->id); ?>"
                                        <?php echo e(old('country_id', $employee->country_id) == $country->id ? 'selected' : ''); ?>>
                                        <?php echo e($country->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['country_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="province_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Province')); ?>

                            </label>
                            <select name="province_id" id="province_id" onchange="loadDistricts(this.value)"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value=""><?php echo e(t('Select Province')); ?></option>
                                <?php $__currentLoopData = $provinces; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $province): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($province->id); ?>"
                                        <?php echo e(old('province_id', $employee->province_id) == $province->id ? 'selected' : ''); ?>>
                                        <?php echo e($province->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['province_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="district_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('District')); ?>

                            </label>
                            <select name="district_id" id="district_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value=""><?php echo e(t('Select District')); ?></option>
                                <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($district->id); ?>"
                                        <?php echo e(old('district_id', $employee->district_id) == $district->id ? 'selected' : ''); ?>>
                                        <?php echo e($district->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['district_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="national_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('National ID')); ?>

                            </label>
                            <input type="text" id="national_id" name="national_id"
                                value="<?php echo e(old('national_id', $employee->national_id)); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['national_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="passport_number"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Passport Number')); ?>

                            </label>
                            <input type="text" id="passport_number" name="passport_number"
                                value="<?php echo e(old('passport_number', $employee->passport_number)); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['passport_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="marital_status"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Marital Status')); ?>

                            </label>
                            <select id="marital_status" name="marital_status"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value=""><?php echo e(t('Select Status')); ?></option>
                                <option value="single"
                                    <?php echo e(old('marital_status', $employee->marital_status) === 'single' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Single')); ?></option>
                                <option value="married"
                                    <?php echo e(old('marital_status', $employee->marital_status) === 'married' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Married')); ?></option>
                                <option value="divorced"
                                    <?php echo e(old('marital_status', $employee->marital_status) === 'divorced' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Divorced')); ?></option>
                                <option value="widowed"
                                    <?php echo e(old('marital_status', $employee->marital_status) === 'widowed' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Widowed')); ?></option>
                            </select>
                            <?php $__errorArgs = ['marital_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact Section -->
                <div class="mb-8 border-t border-gray-200 dark:border-dark-600 pt-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                        <?php echo e(t('Emergency Contact')); ?>

                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="emergency_contact_name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Contact Name')); ?>

                            </label>
                            <input type="text" id="emergency_contact_name" name="emergency_contact_name"
                                value="<?php echo e(old('emergency_contact_name', $employee->emergency_contact_name)); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['emergency_contact_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="emergency_contact_phone"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Contact Phone')); ?>

                            </label>
                            <input type="text" id="emergency_contact_phone" name="emergency_contact_phone"
                                value="<?php echo e(old('emergency_contact_phone', $employee->emergency_contact_phone)); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['emergency_contact_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="emergency_contact_relationship"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Relationship')); ?>

                            </label>
                            <input type="text" id="emergency_contact_relationship"
                                name="emergency_contact_relationship"
                                value="<?php echo e(old('emergency_contact_relationship', $employee->emergency_contact_relationship)); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['emergency_contact_relationship'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                <!-- Employment Information Section -->
                <div class="mb-8 border-t border-gray-200 dark:border-dark-600 pt-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                        <?php echo e(t('Employment Information')); ?>

                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="job_title_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Job Title')); ?> <span class="text-red-500">*</span>
                            </label>
                            <select name="job_title_id" id="job_title_id" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['job_title_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value=""><?php echo e(t('Select Job Title')); ?></option>
                                <?php $__currentLoopData = $jobTitles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jobTitle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($jobTitle->id); ?>"
                                        <?php echo e(old('job_title_id', $employee->job_title_id) == $jobTitle->id ? 'selected' : ''); ?>>
                                        <?php echo e($jobTitle->title); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['job_title_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="department_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Department')); ?>

                            </label>
                            <select id="department_id" name="department_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value=""><?php echo e(t('Select Department')); ?></option>
                                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($department->id); ?>"
                                        <?php echo e(old('department_id', $employee->department_id) == $department->id ? 'selected' : ''); ?>>
                                        <?php echo e($department->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="manager_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Manager')); ?>

                            </label>
                            <select id="manager_id" name="manager_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value=""><?php echo e(t('Select Manager')); ?></option>
                                <?php $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($manager->id); ?>"
                                        <?php echo e(old('manager_id', $employee->manager_id) == $manager->id ? 'selected' : ''); ?>>
                                        <?php echo e($manager->full_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['manager_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="employment_type"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Employment Type')); ?> <span class="text-red-500">*</span>
                            </label>
                            <select id="employment_type" name="employment_type" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value=""><?php echo e(t('Select Type')); ?></option>
                                <option value="permanent"
                                    <?php echo e(old('employment_type', $employee->employment_type) === 'permanent' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Permanent')); ?></option>
                                <option value="contract"
                                    <?php echo e(old('employment_type', $employee->employment_type) === 'contract' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Contract')); ?></option>
                                <option value="part_time"
                                    <?php echo e(old('employment_type', $employee->employment_type) === 'part_time' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Part Time')); ?></option>
                                <option value="intern"
                                    <?php echo e(old('employment_type', $employee->employment_type) === 'intern' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Intern')); ?></option>
                                <option value="consultant"
                                    <?php echo e(old('employment_type', $employee->employment_type) === 'consultant' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Consultant')); ?></option>
                            </select>
                            <?php $__errorArgs = ['employment_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="hire_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Hire Date')); ?> <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="hire_date" name="hire_date"
                                value="<?php echo e(old('hire_date', $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : '')); ?>"
                                required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['hire_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="probation_end_date"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Probation End Date')); ?>

                            </label>
                            <input type="date" id="probation_end_date" name="probation_end_date"
                                value="<?php echo e(old('probation_end_date', $employee->probation_end_date ? \Carbon\Carbon::parse($employee->probation_end_date)->format('Y-m-d') : '')); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['probation_end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Status')); ?> <span class="text-red-500">*</span>
                            </label>
                            <select id="status" name="status" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="active"
                                    <?php echo e(old('status', $employee->status) === 'active' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Active')); ?></option>
                                <option value="inactive"
                                    <?php echo e(old('status', $employee->status) === 'inactive' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Inactive')); ?></option>
                                <option value="terminated"
                                    <?php echo e(old('status', $employee->status) === 'terminated' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Terminated')); ?></option>
                                <option value="resigned"
                                    <?php echo e(old('status', $employee->status) === 'resigned' ? 'selected' : ''); ?>>
                                    <?php echo e(t('Resigned')); ?></option>
                                <option value="on_leave"
                                    <?php echo e(old('status', $employee->status) === 'on_leave' ? 'selected' : ''); ?>>
                                    <?php echo e(t('On Leave')); ?></option>
                            </select>
                            <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <!-- Termination fields (show only if status is terminated/resigned) -->
                    <div id="termination-fields" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6"
                        style="display: none;">
                        <div>
                            <label for="termination_date"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Termination Date')); ?>

                            </label>
                            <input type="date" id="termination_date" name="termination_date"
                                value="<?php echo e(old('termination_date', $employee->termination_date)); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['termination_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="md:col-span-2">
                            <label for="termination_reason"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Termination Reason')); ?>

                            </label>
                            <textarea id="termination_reason" name="termination_reason" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"><?php echo e(old('termination_reason', $employee->termination_reason)); ?></textarea>
                            <?php $__errorArgs = ['termination_reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                <!-- Salary Information Section -->
                <div class="mb-8 border-t border-gray-200 dark:border-dark-600 pt-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                        <?php echo e(t('Salary Information')); ?>

                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="salary_amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Salary Amount')); ?>

                            </label>
                            <input type="number" id="salary_amount" name="salary_amount"
                                value="<?php echo e(old('salary_amount', $employee->salary_amount)); ?>" step="0.01"
                                min="0"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['salary_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="salary_currency"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Currency')); ?>

                            </label>
                            <select id="salary_currency" name="salary_currency"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                                <option value="LAK"
                                    <?php echo e(old('salary_currency', $employee->salary_currency) === 'LAK' ? 'selected' : ''); ?>>
                                    LAK (ກີບ)</option>
                                <option value="USD"
                                    <?php echo e(old('salary_currency', $employee->salary_currency) === 'USD' ? 'selected' : ''); ?>>
                                    USD ($)</option>
                                <option value="THB"
                                    <?php echo e(old('salary_currency', $employee->salary_currency) === 'THB' ? 'selected' : ''); ?>>
                                    THB (฿)</option>
                            </select>
                            <?php $__errorArgs = ['salary_currency'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="bank_account_number"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Bank Account Number')); ?>

                            </label>
                            <input type="text" id="bank_account_number" name="bank_account_number"
                                value="<?php echo e(old('bank_account_number', $employee->bank_account_number)); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['bank_account_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="bank_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Bank Name')); ?>

                            </label>
                            <select name="bank_name" id="bank_name"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['bank_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value=""><?php echo e(t('Select Bank')); ?></option>
                                <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($bank->name); ?>"
                                        <?php echo e(old('bank_name', $employee->bank_name) == $bank->name ? 'selected' : ''); ?>>
                                        <?php echo e($bank->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['bank_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="tax_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Tax ID')); ?>

                            </label>
                            <input type="text" id="tax_id" name="tax_id"
                                value="<?php echo e(old('tax_id', $employee->tax_id)); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['tax_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="social_security_number"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?php echo e(t('Social Security Number')); ?>

                            </label>
                            <input type="text" id="social_security_number" name="social_security_number"
                                value="<?php echo e(old('social_security_number', $employee->social_security_number)); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <?php $__errorArgs = ['social_security_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                <!-- Notes Section -->
                <div class="mb-8 border-t border-gray-200 dark:border-dark-600 pt-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">

                        <?php echo e(t('Additional Notes')); ?>

                    </h3>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Notes')); ?>

                        </label>
                        <textarea id="notes" name="notes" rows="4"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100"><?php echo e(old('notes', $employee->notes)); ?></textarea>
                        <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="border-t border-gray-200 dark:border-dark-600 pt-6">
                    <div class="flex items-center justify-end space-x-3">
                        <a href="<?php echo e(route('employees.show', $employee)); ?>"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm bg-white dark:bg-dark-700 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-dark-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">

                            <?php echo e(t('Cancel')); ?>

                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            <i class="bi bi-check-lg mr-2"></i>
                            <?php echo e(t('Update Employee')); ?>

                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('status');
            const terminationFields = document.getElementById('termination-fields');

            function toggleTerminationFields() {
                const status = statusSelect.value;
                if (status === 'terminated' || status === 'resigned') {
                    terminationFields.style.display = 'grid';
                } else {
                    terminationFields.style.display = 'none';
                }
            }

            statusSelect.addEventListener('change', toggleTerminationFields);
            toggleTerminationFields(); // Check on page load
        });

        // Cascading dropdowns for location
        async function loadProvinces(countryId) {
            const provinceSelect = document.getElementById('province_id');
            const districtSelect = document.getElementById('district_id');

            provinceSelect.innerHTML = '<option value=""><?php echo e(t('Select Province')); ?></option>';
            districtSelect.innerHTML = '<option value=""><?php echo e(t('Select District')); ?></option>';

            if (!countryId) return;

            try {
                const response = await fetch(`/api/provinces?country_id=${countryId}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const provinces = await response.json();

                if (response.ok) {
                    provinces.forEach(province => {
                        const option = new Option(province.name, province.id);
                        provinceSelect.add(option);
                    });
                }
            } catch (error) {
                console.error('Error loading provinces:', error);
            }
        }

        async function loadDistricts(provinceId) {
            const districtSelect = document.getElementById('district_id');

            districtSelect.innerHTML = '<option value=""><?php echo e(t('Select District')); ?></option>';

            if (!provinceId) return;

            try {
                const response = await fetch(`/api/districts?province_id=${provinceId}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const districts = await response.json();

                if (response.ok) {
                    districts.forEach(district => {
                        const option = new Option(district.name, district.id);
                        districtSelect.add(option);
                    });
                }
            } catch (error) {
                console.error('Error loading districts:', error);
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/employees/edit.blade.php ENDPATH**/ ?>