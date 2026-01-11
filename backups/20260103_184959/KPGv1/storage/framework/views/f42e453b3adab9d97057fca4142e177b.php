<?php $__env->startSection('title', t('system_settings')); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h2
                    class="text-2xl font-bold leading-7 text-slate-700 dark:text-gray-100 sm:truncate sm:text-3xl sm:tracking-tight">
                    <i class="bi bi-gear mr-3 text-primary-600"></i><?php echo e(t('system_settings')); ?>

                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                    <?php echo e(t('manage_system_wide_settings_company_information_and_appearance')); ?>

                </p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <form method="POST" action="<?php echo e(route('settings.initialize')); ?>" class="inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-slate-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-red-900 transition-colors duration-200"
                        onclick="return confirm('<?php echo e(t('are_you_sure_you_want_to_reset_all_settings_to_default')); ?>')">
                        <i class="bi bi-arrow-clockwise mr-2 text-red-500"></i>
                        <?php echo e(t('initialize_defaults')); ?>

                    </button>
                </form>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('settings.update')); ?>" enctype="multipart/form-data" class="space-y-6">
            <?php echo csrf_field(); ?>

            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-slate-700 dark:text-gray-100">
                        <i class="bi bi-building mr-2 text-primary-600 dark:text-primary-400"></i>
                        <?php echo e(t('company_information')); ?>

                    </h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                        <?php echo e(t('basic_company_details_and_branding')); ?>

                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-2">
                            <?php echo e(t('company_logo')); ?>

                        </label>
                        <div class="flex items-center space-x-6">
                            <div class="shrink-0">
                                <?php
                                    $logoValue = $settings->get('general')?->get('company_logo')?->value ?? null;
                                    $faviconValue = $settings->get('general')?->get('company_favicon')?->value ?? null;
                                ?>
                                <?php if($logoValue): ?>
                                    <img class="h-20 w-20 object-cover rounded-lg shadow-lg"
                                        src="<?php echo e(asset('storage/' . $logoValue)); ?>" alt="<?php echo e(t('company_logo')); ?>"
                                        id="logo-preview-img">
                                <?php else: ?>
                                    <div class="h-20 w-20 rounded-lg bg-primary-100 dark:bg-primary-900 flex items-center justify-center shadow-lg"
                                        id="logo-preview-box">
                                        <i class="bi bi-building text-primary-500 dark:text-primary-400 text-2xl"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <input type="file" name="company_logo" id="company_logo" accept="image/*"
                                    class="block w-full text-sm text-slate-600 dark:text-gray-400
                                          file:mr-4 file:py-2 file:px-4
                                          file:rounded-lg file:border-0
                                          file:text-sm file:font-medium
                                          file:bg-primary-50 dark:file:bg-primary-900 file:text-primary-700 dark:file:text-primary-300
                                          hover:file:bg-primary-100 dark:hover:file:bg-primary-800
                                          file:transition-colors file:duration-200">
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    <?php echo e(t('png_jpg_gif_up_to_2mb')); ?>

                                </p>
                                <?php $__errorArgs = ['company_logo'];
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

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-gray-300 mb-2">
                            <?php echo e(t('company_favicon')); ?>

                        </label>
                        <div class="flex items-center space-x-4">
                            <div class="shrink-0">
                                <?php if($faviconValue): ?>
                                    <img class="h-10 w-10 object-contain rounded shadow-sm"
                                        src="<?php echo e(asset('storage/' . $faviconValue)); ?>" alt="<?php echo e(t('company_favicon')); ?>"
                                        id="favicon-preview-img">
                                <?php else: ?>
                                    <div class="h-10 w-10 rounded bg-primary-100 dark:bg-primary-900 flex items-center justify-center shadow-sm"
                                        id="favicon-preview-box">
                                        <i class="bi bi-image text-primary-600 dark:text-primary-400"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <input type="file" name="company_favicon" id="company_favicon" accept="image/*"
                                    class="block w-full text-sm text-slate-600 dark:text-gray-400
                                          file:mr-4 file:py-2 file:px-4
                                          file:rounded-lg file:border-0
                                          file:text-sm file:font-medium
                                          file:bg-primary-50 dark:file:bg-primary-900 file:text-primary-700 dark:file:text-primary-300
                                          hover:file:bg-primary-100 dark:hover:file:bg-primary-800
                                          file:transition-colors file:duration-200">
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    <?php echo e(t('favicon_note', ['size' => '32x32'])); ?>

                                </p>
                                <?php $__errorArgs = ['company_favicon'];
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

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <?php
                            // Helper to safely retrieve setting values or use default
                            $getSetting = fn($group, $key, $default) => $settings->get($group)?->get($key)?->value ?? $default;
                        ?>

                        <div>
                            <label for="company_name" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                <?php echo e(t('company_name')); ?> <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="company_name" id="company_name" required
                                value="<?php echo e(old('company_name', $getSetting('general', 'company_name', 'CRM Laos AutoSales'))); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 <?php $__errorArgs = ['company_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['company_name'];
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
                            <label for="company_email" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                <?php echo e(t('company_email')); ?> <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="company_email" id="company_email" required
                                value="<?php echo e(old('company_email', $getSetting('general', 'company_email', 'info@laosautosales.com'))); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 <?php $__errorArgs = ['company_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['company_email'];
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
                            <label for="company_phone" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                <?php echo e(t('company_phone')); ?>

                            </label>
                            <input type="text" name="company_phone" id="company_phone"
                                value="<?php echo e(old('company_phone', $getSetting('general', 'company_phone', '+856 20 1234 5678'))); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 <?php $__errorArgs = ['company_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['company_phone'];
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
                            <label for="currency" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                <?php echo e(t('currency')); ?> <span class="text-red-500">*</span>
                            </label>
                            <?php $currentCurrency = old('currency', $getSetting('system', 'currency', 'LAK')); ?>
                            <select name="currency" id="currency" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100">
                                <option value="LAK" <?php echo e($currentCurrency == 'LAK' ? 'selected' : ''); ?>>LAK -
                                    <?php echo e(t('lao_kip')); ?></option>
                                <option value="USD" <?php echo e($currentCurrency == 'USD' ? 'selected' : ''); ?>>USD -
                                    <?php echo e(t('us_dollar')); ?></option>
                                <option value="THB" <?php echo e($currentCurrency == 'THB' ? 'selected' : ''); ?>>THB -
                                    <?php echo e(t('thai_baht')); ?></option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="company_address" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                            <?php echo e(t('company_address')); ?>

                        </label>
                        <textarea name="company_address" id="company_address" rows="3"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 <?php $__errorArgs = ['company_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('company_address', $getSetting('general', 'company_address', 'Vientiane, Laos'))); ?></textarea>
                        <?php $__errorArgs = ['company_address'];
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

            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-slate-700 dark:text-gray-100">
                        <i class="bi bi-palette mr-2 text-purple-600 dark:text-purple-400"></i>
                        <?php echo e(t('appearance')); ?>

                    </h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                        <?php echo e(t('customize_the_look_and_feel_of_your_system')); ?>

                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="primary_color"
                                class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                <?php echo e(t('primary_color')); ?>

                            </label>
                            <?php $primaryColor = old('primary_color', $getSetting('appearance', 'primary_color', '#3b82f6')); ?>
                            <div class="flex items-center space-x-3 mt-1">
                                <input type="color" name="primary_color" id="primary_color"
                                    value="<?php echo e($primaryColor); ?>"
                                    class="h-10 w-16 rounded border border-gray-300 dark:border-gray-600">
                                <input type="text" name="primary_color_text_input" 
                                    class="block flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                                    id="primary_color_text" value="<?php echo e($primaryColor); ?>">
                            </div>
                            <?php $__errorArgs = ['primary_color'];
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
                            <label for="secondary_color"
                                class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                <?php echo e(t('secondary_color')); ?>

                            </label>
                            <?php $secondaryColor = old('secondary_color', $getSetting('appearance', 'secondary_color', '#64748b')); ?>
                            <div class="flex items-center space-x-3 mt-1">
                                <input type="color" name="secondary_color" id="secondary_color"
                                    value="<?php echo e($secondaryColor); ?>"
                                    class="h-10 w-16 rounded border border-gray-300 dark:border-gray-600">
                                <input type="text" name="secondary_color_text_input"
                                    class="block flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                                    id="secondary_color_text" value="<?php echo e($secondaryColor); ?>">
                            </div>
                            <?php $__errorArgs = ['secondary_color'];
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

            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-slate-700 dark:text-gray-100">
                        <i class="bi bi-cpu mr-2 text-green-600 dark:text-green-400"></i>
                        <?php echo e(t('system_configuration')); ?>

                    </h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-gray-300">
                        <?php echo e(t('configure_system_wide_preferences_and_formats')); ?>

                    </p>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="timezone" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                <?php echo e(t('timezone')); ?> <span class="text-red-500">*</span>
                            </label>
                            <?php $currentTimezone = old('timezone', $getSetting('system', 'timezone', 'Asia/Vientiane')); ?>
                            <select name="timezone" id="timezone" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 <?php $__errorArgs = ['timezone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="Asia/Vientiane"
                                    <?php echo e($currentTimezone == 'Asia/Vientiane' ? 'selected' : ''); ?>>Asia/Vientiane</option>
                                <option value="Asia/Bangkok" <?php echo e($currentTimezone == 'Asia/Bangkok' ? 'selected' : ''); ?>>
                                    Asia/Bangkok</option>
                                <option value="UTC" <?php echo e($currentTimezone == 'UTC' ? 'selected' : ''); ?>>UTC</option>
                                
                            </select>
                            <?php $__errorArgs = ['timezone'];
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
                            <label for="date_format" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                <?php echo e(t('date_format')); ?> <span class="text-red-500">*</span>
                            </label>
                            <?php $currentDateFormat = old('date_format', $getSetting('system', 'date_format', 'Y-m-d')); ?>
                            <select name="date_format" id="date_format" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 <?php $__errorArgs = ['date_format'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="Y-m-d" <?php echo e($currentDateFormat == 'Y-m-d' ? 'selected' : ''); ?>>YYYY-MM-DD
                                    (<?php echo e(\Carbon\Carbon::now()->format('Y-m-d')); ?>)</option>
                                <option value="d/m/Y" <?php echo e($currentDateFormat == 'd/m/Y' ? 'selected' : ''); ?>>DD/MM/YYYY
                                    (<?php echo e(\Carbon\Carbon::now()->format('d/m/Y')); ?>)</option>
                                <option value="m/d/Y" <?php echo e($currentDateFormat == 'm/d/Y' ? 'selected' : ''); ?>>MM/DD/YYYY
                                    (<?php echo e(\Carbon\Carbon::now()->format('m/d/Y')); ?>)</option>
                            </select>
                            <?php $__errorArgs = ['date_format'];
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
                            <label for="time_format" class="block text-sm font-medium text-slate-700 dark:text-gray-300">
                                <?php echo e(t('time_format')); ?> <span class="text-red-500">*</span>
                            </label>
                            <?php $currentTimeFormat = old('time_format', $getSetting('system', 'time_format', 'H:i')); ?>
                            <select name="time_format" id="time_format" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100 <?php $__errorArgs = ['time_format'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="H:i" <?php echo e($currentTimeFormat == 'H:i' ? 'selected' : ''); ?>>24-hour
                                    (<?php echo e(\Carbon\Carbon::now()->format('H:i')); ?>)</option>
                                <option value="g:i A" <?php echo e($currentTimeFormat == 'g:i A' ? 'selected' : ''); ?>>12-hour
                                    (<?php echo e(\Carbon\Carbon::now()->format('g:i A')); ?>)</option>
                            </select>
                            <?php $__errorArgs = ['time_format'];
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

            <div class="flex justify-end">
                <button type="submit"
                    class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-200">
                    <i class="bi bi-check-lg mr-2"></i>
                    <?php echo e(t('save_settings')); ?>

                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logo preview
            const logoInput = document.getElementById('company_logo');
            const logoPreviewBox = document.getElementById('logo-preview-box') || document.getElementById(
                'logo-preview-img').parentNode;

            logoInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Remove existing content or image
                        logoPreviewBox.innerHTML = '';
                        logoPreviewBox.classList.remove('bg-primary-100', 'dark:bg-primary-900', 'flex',
                            'items-center', 'justify-center');

                        // Create new image element
                        const img = document.createElement('img');
                        img.classList.add('h-20', 'w-20', 'object-cover', 'rounded-lg', 'shadow-lg');
                        img.src = e.target.result;
                        img.alt = "<?php echo e(t('logo_preview')); ?>";

                        logoPreviewBox.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Color input sync: Color Picker <-> Text Input (Hex Value)
            const primaryColor = document.getElementById('primary_color');
            const primaryColorText = document.getElementById('primary_color_text');
            const secondaryColor = document.getElementById('secondary_color');
            const secondaryColorText = document.getElementById('secondary_color_text');

            primaryColor.addEventListener('input', function() {
                primaryColorText.value = primaryColor.value.toUpperCase();
            });
            primaryColorText.addEventListener('input', function() {
                // Simple validation for hex format (e.g., #FFFFFF)
                if (/^#([0-9A-F]{3}){1,2}$/i.test(primaryColorText.value)) {
                    primaryColor.value = primaryColorText.value;
                }
            });

            secondaryColor.addEventListener('input', function() {
                secondaryColorText.value = secondaryColor.value.toUpperCase();
            });
            secondaryColorText.addEventListener('input', function() {
                if (/^#([0-9A-F]{3}){1,2}$/i.test(secondaryColorText.value)) {
                    secondaryColor.value = secondaryColorText.value;
                }
            });

            // Favicon preview
            const faviconInput = document.getElementById('company_favicon');
            if (faviconInput) {
                const faviconPreviewBox = document.getElementById('favicon-preview-box') || (document
                    .getElementById('favicon-preview-img') ? document.getElementById('favicon-preview-img')
                    .parentNode : null);
                faviconInput.addEventListener('change', function(event) {
                    const file = event.target.files[0];
                    if (file && faviconPreviewBox) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            faviconPreviewBox.innerHTML = '';
                            faviconPreviewBox.classList.remove('bg-primary-100', 'dark:bg-primary-900',
                                'flex', 'items-center', 'justify-center');

                            const img = document.createElement('img');
                            img.classList.add('h-10', 'w-10', 'object-contain', 'rounded', 'shadow-sm');
                            img.src = e.target.result;
                            img.alt = "<?php echo e(t('company_favicon')); ?>";

                            faviconPreviewBox.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ERP/ERP-KPG/backups/20260103_184959/KPGv1/resources/views/settings/index.blade.php ENDPATH**/ ?>