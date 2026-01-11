<?php $__env->startSection('title', 'Add Employee - HRM Laos Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <!-- Page header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                <i class="bi bi-person-plus mr-3"></i><?php echo e(t('Add New Employee')); ?>

            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                <?php echo e(t('Create a new employee record with complete information')); ?>

            </p>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <a href="<?php echo e(route('employees.index')); ?>" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-dark-800 hover:bg-gray-50 dark:hover:bg-dark-700">
                <i class="bi bi-arrow-left mr-2"></i>
                <?php echo e(t('Back to Employees')); ?>

            </a>
        </div>
    </div>

    <!-- Form -->
    <form action="<?php echo e(route('employees.store')); ?>" method="POST" class="space-y-6">
        <?php echo csrf_field(); ?>

        <!-- Personal Information -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-person mr-2 text-primary-600 dark:text-primary-400"></i>
                    <?php echo e(t('Personal Information')); ?>

                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    <?php echo e(t('Basic personal details and contact information')); ?>

                </p>
            </div>
            <div class="p-6 space-y-6">
            
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('First Name')); ?> <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="first_name" 
                               id="first_name" 
                               required
                               value="<?php echo e(old('first_name')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Last Name')); ?> <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="last_name" 
                               id="last_name" 
                               required
                               value="<?php echo e(old('last_name')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Email')); ?>

                        </label>
                        <input type="email" 
                               name="email" 
                               id="email"
                               value="<?php echo e(old('email')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Phone')); ?> <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="phone" 
                               id="phone" 
                               required
                               value="<?php echo e(old('phone')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Date of Birth')); ?>

                        </label>
                        <input type="date" 
                               name="date_of_birth" 
                               id="date_of_birth"
                               value="<?php echo e(old('date_of_birth')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['date_of_birth'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['date_of_birth'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Gender')); ?>

                        </label>
                        <select name="gender" 
                                id="gender"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(t('Select Gender')); ?></option>
                            <option value="male" <?php echo e(old('gender') == 'male' ? 'selected' : ''); ?>><?php echo e(t('Male')); ?></option>
                            <option value="female" <?php echo e(old('gender') == 'female' ? 'selected' : ''); ?>><?php echo e(t('Female')); ?></option>
                            <option value="other" <?php echo e(old('gender') == 'other' ? 'selected' : ''); ?>><?php echo e(t('Other')); ?></option>
                        </select>
                        <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        <?php echo e(t('Address')); ?> <span class="text-red-500">*</span>
                    </label>
                    <textarea name="address" 
                              id="address" 
                              rows="3" 
                              required
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('address')); ?></textarea>
                    <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Location Fields -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="country_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Country')); ?>

                        </label>
                        <select name="country_id"
                                id="country_id"
                                onchange="loadProvinces(this.value)"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['country_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <option value=""><?php echo e(t('Select Country')); ?></option>
                            <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($country->id); ?>" <?php echo e(old('country_id') == $country->id ? 'selected' : ''); ?>>
                                    <?php echo e($country->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['country_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="province_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Province')); ?>

                        </label>
                        <select name="province_id"
                                id="province_id"
                                onchange="loadDistricts(this.value)"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['province_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <option value=""><?php echo e(t('Select Province')); ?></option>
                        </select>
                        <?php $__errorArgs = ['province_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="district_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('District')); ?>

                        </label>
                        <select name="district_id"
                                id="district_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['district_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <option value=""><?php echo e(t('Select District')); ?></option>
                        </select>
                        <?php $__errorArgs = ['district_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="national_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('National ID')); ?>

                        </label>
                        <input type="text" 
                               name="national_id" 
                               id="national_id"
                               value="<?php echo e(old('national_id')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['national_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['national_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="marital_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Marital Status')); ?>

                        </label>
                        <select name="marital_status" 
                                id="marital_status"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(t('Select Status')); ?></option>
                            <option value="single" <?php echo e(old('marital_status') == 'single' ? 'selected' : ''); ?>><?php echo e(t('Single')); ?></option>
                            <option value="married" <?php echo e(old('marital_status') == 'married' ? 'selected' : ''); ?>><?php echo e(t('Married')); ?></option>
                            <option value="divorced" <?php echo e(old('marital_status') == 'divorced' ? 'selected' : ''); ?>><?php echo e(t('Divorced')); ?></option>
                            <option value="widowed" <?php echo e(old('marital_status') == 'widowed' ? 'selected' : ''); ?>><?php echo e(t('Widowed')); ?></option>
                        </select>
                        <?php $__errorArgs = ['marital_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Emergency Contact Section -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-telephone mr-2 text-green-600 dark:text-green-400"></i>
                    <?php echo e(t('Emergency Contact')); ?>

                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    <?php echo e(t('Emergency contact information for the employee')); ?>

                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="emergency_contact_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Contact Name')); ?>

                        </label>
                        <input type="text" 
                               name="emergency_contact_name" 
                               id="emergency_contact_name"
                               value="<?php echo e(old('emergency_contact_name')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['emergency_contact_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['emergency_contact_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Contact Phone')); ?>

                        </label>
                        <input type="text" 
                               name="emergency_contact_phone" 
                               id="emergency_contact_phone"
                               value="<?php echo e(old('emergency_contact_phone')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['emergency_contact_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['emergency_contact_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="emergency_contact_relationship" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Relationship')); ?>

                        </label>
                        <input type="text" 
                               name="emergency_contact_relationship" 
                               id="emergency_contact_relationship"
                               value="<?php echo e(old('emergency_contact_relationship')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['emergency_contact_relationship'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['emergency_contact_relationship'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employment Information -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-briefcase mr-2 text-purple-600 dark:text-purple-400"></i>
                    <?php echo e(t('Employment Information')); ?>

                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    <?php echo e(t('Job details, department assignment, and employment terms')); ?>

                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="job_title_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Job Title')); ?> <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <select name="job_title_id"
                                    id="job_title_id"
                                    required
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
                                    <option value="<?php echo e($jobTitle->id); ?>" <?php echo e(old('job_title_id') == $jobTitle->id ? 'selected' : ''); ?>>
                                        <?php echo e($jobTitle->title); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <button type="button"
                                    onclick="openJobTitleModal()"
                                    class="mt-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md shadow-sm whitespace-nowrap">
                                <i class="bi bi-plus-lg"></i> <?php echo e(t('New')); ?>

                            </button>
                        </div>
                        <?php $__errorArgs = ['job_title_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="department_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Department')); ?>

                        </label>
                        <div class="flex gap-2">
                            <select name="department_id"
                                    id="department_id"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value=""><?php echo e(t('Select Department')); ?></option>
                                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($department->id); ?>" <?php echo e(old('department_id') == $department->id ? 'selected' : ''); ?>>
                                        <?php echo e($department->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <button type="button"
                                    onclick="openDepartmentModal()"
                                    class="mt-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md shadow-sm whitespace-nowrap">
                                <i class="bi bi-plus-lg"></i> <?php echo e(t('New')); ?>

                            </button>
                        </div>
                        <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="manager_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Manager')); ?>

                        </label>
                        <select name="manager_id" 
                                id="manager_id"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(t('Select Manager')); ?></option>
                            <?php $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($manager->id); ?>" <?php echo e(old('manager_id') == $manager->id ? 'selected' : ''); ?>>
                                    <?php echo e($manager->full_name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['manager_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="employment_type_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Employment Type')); ?> <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <select name="employment_type_id"
                                    id="employment_type_id"
                                    required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['employment_type_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value=""><?php echo e(t('Select Type')); ?></option>
                                <?php $__currentLoopData = $employmentTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employmentType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($employmentType->id); ?>" <?php echo e(old('employment_type_id') == $employmentType->id ? 'selected' : ''); ?>>
                                        <?php echo e($employmentType->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <button type="button"
                                    onclick="openEmploymentTypeModal()"
                                    class="mt-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md shadow-sm whitespace-nowrap">
                                <i class="bi bi-plus-lg"></i> <?php echo e(t('New')); ?>

                            </button>
                        </div>
                        <?php $__errorArgs = ['employment_type_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="hire_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Hire Date')); ?> <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="hire_date" 
                               id="hire_date" 
                               required
                               value="<?php echo e(old('hire_date', date('Y-m-d'))); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['hire_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['hire_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="probation_end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Probation End Date')); ?>

                        </label>
                        <input type="date" 
                               name="probation_end_date" 
                               id="probation_end_date"
                               value="<?php echo e(old('probation_end_date')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['probation_end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['probation_end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Salary Information -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-currency-dollar mr-2 text-green-600 dark:text-green-400"></i>
                    <?php echo e(t('Salary Information')); ?>

                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    <?php echo e(t('Compensation and banking details')); ?>

                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="salary_amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Salary Amount')); ?>

                        </label>
                        <input type="number" 
                               name="salary_amount" 
                               id="salary_amount" 
                               step="0.01" 
                               min="0"
                               value="<?php echo e(old('salary_amount')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['salary_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['salary_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="salary_currency" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Currency')); ?>

                        </label>
                        <select name="salary_currency" 
                                id="salary_currency"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value="LAK" <?php echo e(old('salary_currency', 'LAK') == 'LAK' ? 'selected' : ''); ?>>LAK (ກີບ)</option>
                            <option value="USD" <?php echo e(old('salary_currency') == 'USD' ? 'selected' : ''); ?>>USD ($)</option>
                            <option value="THB" <?php echo e(old('salary_currency') == 'THB' ? 'selected' : ''); ?>>THB (฿)</option>
                        </select>
                        <?php $__errorArgs = ['salary_currency'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="bank_account_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Bank Account Number')); ?>

                        </label>
                        <input type="text" 
                               name="bank_account_number" 
                               id="bank_account_number"
                               value="<?php echo e(old('bank_account_number')); ?>"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['bank_account_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['bank_account_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="bank_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Bank Name')); ?>

                        </label>
                        <select name="bank_name"
                                id="bank_name"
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
                                <option value="<?php echo e($bank->name); ?>" <?php echo e(old('bank_name') == $bank->name ? 'selected' : ''); ?>>
                                    <?php echo e($bank->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['bank_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Account Creation -->
        <div class="bg-white dark:bg-dark-800 shadow-lg rounded-xl border border-slate-200 dark:border-dark-700">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-dark-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    <i class="bi bi-person-check mr-2 text-indigo-600 dark:text-indigo-400"></i>
                    <?php echo e(t('User Account')); ?>

                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
                    <?php echo e(t('Create a user account for system access')); ?>

                </p>
            </div>
            <div class="p-6 space-y-6">
                <div class="flex items-center">
                    <input type="checkbox" 
                           id="create_user_account" 
                           name="create_user_account" 
                           value="1" 
                           <?php echo e(old('create_user_account') ? 'checked' : ''); ?>

                           class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 dark:border-dark-600 rounded">
                    <label for="create_user_account" class="ml-2 block text-sm text-gray-900 dark:text-gray-100">
                        <?php echo e(t('Create user account for this employee')); ?>

                    </label>
                </div>

                <div id="user-account-fields" class="grid grid-cols-1 gap-6 sm:grid-cols-2" style="display: none;">
                    <div>
                        <label for="user_role" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('User Role')); ?> <span class="text-red-500">*</span>
                        </label>
                        <select name="user_role" 
                                id="user_role"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100">
                            <option value=""><?php echo e(t('Select Role')); ?></option>
                            <option value="admin" <?php echo e(old('user_role') == 'admin' ? 'selected' : ''); ?>><?php echo e(t('Admin')); ?></option>
                            <option value="hr_manager" <?php echo e(old('user_role') == 'hr_manager' ? 'selected' : ''); ?>><?php echo e(t('HR Manager')); ?></option>
                            <option value="hr_staff" <?php echo e(old('user_role') == 'hr_staff' ? 'selected' : ''); ?>><?php echo e(t('HR Staff')); ?></option>
                            <option value="manager" <?php echo e(old('user_role') == 'manager' ? 'selected' : ''); ?>><?php echo e(t('Manager')); ?></option>
                            <option value="employee" <?php echo e(old('user_role', 'employee') == 'employee' ? 'selected' : ''); ?>><?php echo e(t('Employee')); ?></option>
                            <option value="viewer" <?php echo e(old('user_role') == 'viewer' ? 'selected' : ''); ?>><?php echo e(t('Viewer')); ?></option>
                        </select>
                        <?php $__errorArgs = ['user_role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            <?php echo e(t('Password')); ?> <span class="text-red-500">*</span>
                        </label>
                        <input type="password" 
                               name="password" 
                               id="password"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-800 dark:text-gray-100 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
            <button type="submit" class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:bg-primary-600 dark:hover:bg-primary-700 transition-colors duration-200">
                <i class="bi bi-plus-lg mr-2"></i>
                <?php echo e(t('Create Employee')); ?>

            </button>
        </div>
    </form>
</div>

<!-- Job Title Modal -->
<div id="jobTitleModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-dark-800">
        <div class="mt-3">
            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100 mb-4">
                <?php echo e(t('Add New Job Title')); ?>

            </h3>
            <form id="jobTitleForm" onsubmit="saveJobTitle(event)">
                <div class="mb-4">
                    <label for="new_job_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        <?php echo e(t('Job Title Name')); ?> <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="new_job_title" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                </div>
                <div class="mb-4">
                    <label for="job_title_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        <?php echo e(t('Description')); ?>

                    </label>
                    <textarea id="job_title_description" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100"></textarea>
                </div>
                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="closeJobTitleModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md">
                        <?php echo e(t('Cancel')); ?>

                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">
                        <?php echo e(t('Save')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Employment Type Modal -->
<div id="employmentTypeModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-dark-800">
        <div class="mt-3">
            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100 mb-4">
                <?php echo e(t('Add New Employment Type')); ?>

            </h3>
            <form id="employmentTypeForm" onsubmit="saveEmploymentType(event)">
                <div class="mb-4">
                    <label for="new_employment_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        <?php echo e(t('Employment Type Name')); ?> <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="new_employment_type" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                </div>
                <div class="mb-4">
                    <label for="employment_type_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        <?php echo e(t('Description')); ?>

                    </label>
                    <textarea id="employment_type_description" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100"></textarea>
                </div>
                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="closeEmploymentTypeModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md">
                        <?php echo e(t('Cancel')); ?>

                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">
                        <?php echo e(t('Save')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Department Modal -->
<div id="departmentModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-dark-800">
        <div class="mt-3">
            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100 mb-4">
                <?php echo e(t('Add New Department')); ?>

            </h3>
            <form id="departmentForm" onsubmit="saveDepartment(event)">
                <div class="mb-4">
                    <label for="new_department_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        <?php echo e(t('Department Name')); ?> <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="new_department_name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100">
                </div>
                <div class="mb-4">
                    <label for="department_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        <?php echo e(t('Description')); ?>

                    </label>
                    <textarea id="department_description" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-dark-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-dark-700 dark:text-gray-100"></textarea>
                </div>
                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="closeDepartmentModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md">
                        <?php echo e(t('Cancel')); ?>

                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-md">
                        <?php echo e(t('Save')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const createUserCheckbox = document.getElementById('create_user_account');
    const userAccountFields = document.getElementById('user-account-fields');

    function toggleUserAccountFields() {
        if (createUserCheckbox.checked) {
            userAccountFields.style.display = 'grid';
        } else {
            userAccountFields.style.display = 'none';
        }
    }

    createUserCheckbox.addEventListener('change', toggleUserAccountFields);
    toggleUserAccountFields(); // Check on page load
});

// Job Title Modal Functions
function openJobTitleModal() {
    document.getElementById('jobTitleModal').classList.remove('hidden');
}

function closeJobTitleModal() {
    document.getElementById('jobTitleModal').classList.add('hidden');
    document.getElementById('jobTitleForm').reset();
}

async function saveJobTitle(event) {
    event.preventDefault();

    const title = document.getElementById('new_job_title').value;
    const description = document.getElementById('job_title_description').value;

    try {
        const response = await fetch('/api/job-titles', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ title, description })
        });

        const data = await response.json();

        if (response.ok) {
            // Add new option to dropdown
            const select = document.getElementById('job_title_id');
            const option = new Option(data.title, data.id, true, true);
            select.add(option);

            closeJobTitleModal();

            // Show success message
            alert('<?php echo e(t("Job title created successfully")); ?>');
        } else {
            alert(data.message || '<?php echo e(t("Error creating job title")); ?>');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('<?php echo e(t("Error creating job title")); ?>');
    }
}

// Employment Type Modal Functions
function openEmploymentTypeModal() {
    document.getElementById('employmentTypeModal').classList.remove('hidden');
}

function closeEmploymentTypeModal() {
    document.getElementById('employmentTypeModal').classList.add('hidden');
    document.getElementById('employmentTypeForm').reset();
}

async function saveEmploymentType(event) {
    event.preventDefault();

    const name = document.getElementById('new_employment_type').value;
    const description = document.getElementById('employment_type_description').value;

    try {
        const response = await fetch('/api/employment-types', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ name, description })
        });

        const data = await response.json();

        if (response.ok) {
            // Add new option to dropdown
            const select = document.getElementById('employment_type_id');
            const option = new Option(data.name, data.id, true, true);
            select.add(option);

            closeEmploymentTypeModal();

            // Show success message
            alert('<?php echo e(t("Employment type created successfully")); ?>');
        } else {
            alert(data.message || '<?php echo e(t("Error creating employment type")); ?>');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('<?php echo e(t("Error creating employment type")); ?>');
    }
}

// Department Modal Functions
function openDepartmentModal() {
    document.getElementById('departmentModal').classList.remove('hidden');
}

function closeDepartmentModal() {
    document.getElementById('departmentModal').classList.add('hidden');
    document.getElementById('departmentForm').reset();
}

async function saveDepartment(event) {
    event.preventDefault();

    const name = document.getElementById('new_department_name').value;
    const description = document.getElementById('department_description').value;

    try {
        const response = await fetch('/api/departments', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ name, description })
        });

        const data = await response.json();

        if (response.ok) {
            // Add new option to dropdown
            const select = document.getElementById('department_id');
            const option = new Option(data.name, data.id, true, true);
            select.add(option);

            closeDepartmentModal();

            // Show success message
            alert('<?php echo e(t("Department created successfully")); ?>');
        } else {
            alert(data.message || '<?php echo e(t("Error creating department")); ?>');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('<?php echo e(t("Error creating department")); ?>');
    }
}

// Location Cascading Dropdowns
async function loadProvinces(countryId) {
    const provinceSelect = document.getElementById('province_id');
    const districtSelect = document.getElementById('district_id');

    // Clear province and district dropdowns
    provinceSelect.innerHTML = '<option value=""><?php echo e(t("Select Province")); ?></option>';
    districtSelect.innerHTML = '<option value=""><?php echo e(t("Select District")); ?></option>';

    if (!countryId) {
        return;
    }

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

    // Clear district dropdown
    districtSelect.innerHTML = '<option value=""><?php echo e(t("Select District")); ?></option>';

    if (!provinceId) {
        return;
    }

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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/employees/create.blade.php ENDPATH**/ ?>