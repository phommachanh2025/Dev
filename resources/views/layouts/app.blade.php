<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50 dark:bg-dark-900"
    x-data="{ darkMode: false }" x-init="darkMode = localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)" :class="{ 'dark': darkMode }">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HRM Laos Management')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Dynamic Theme Variables -->
    @include('components.theme-variables')

    <!-- Tailwind CSS Configuration -->
    @if (app()->environment('local', 'testing'))
        <!-- Development: Use CDN for convenience -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            // Suppress Tailwind CDN production warning
            console.warn = function(message) {
                if (!message.includes('cdn.tailwindcss.com should not be used in production')) {
                    console.log('Warning:', message);
                }
            };

            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        colors: {
                            primary: {
                                50: '#fff7ed',
                                100: '#ffedd5',
                                200: '#fed7aa',
                                300: '#fdba74',
                                400: '#fb923c',
                                500: '#f97316',
                                600: '#ea580c',
                                700: '#c2410c',
                                800: '#9a3412',
                                900: '#7c2d12',
                            },
                            // Neutral / dark mapping for logo gray tones
                            dark: {
                                50: '#f8fafc',
                                100: '#f1f5f9',
                                200: '#e2e8f0',
                                300: '#cbd5e1',
                                400: '#94a3b8',
                                500: '#64748b',
                                600: '#475569',
                                700: '#334155',
                                800: '#1f2937',
                                900: '#0b1220',
                            },
                        },
                        fontFamily: {
                            'sans': ['Inter', 'system-ui', 'sans-serif'],
                            'display': ['Poppins', 'system-ui', 'sans-serif']
                        }
                    }
                }
            }
        </script>
    @else
        <!-- Production: Use compiled CSS (requires setup) -->
        <style>
            /* Fallback styles for production if Tailwind is not compiled */
            .bg-gray-50 {
                background-color: #f9fafb;
            }

            .bg-dark-900 {
                background-color: #0f172a;
            }

            .text-gray-900 {
                color: #111827;
            }

            .text-white {
                color: #ffffff;
            }

            .shadow-lg {
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            }

            .rounded-md {
                border-radius: 0.375rem;
            }

            .px-4 {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .py-2 {
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }

            .transition-colors {
                transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out;
            }

            /* Add more essential classes as needed */
        </style>
        <script>
            console.log('Production mode: Please compile Tailwind CSS for optimal performance');
        </script>
    @endif

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Custom Styles -->
    <style>
        [x-cloak] {
            display: none !important;
        }

        .transition-sidebar {
            transition: transform 0.3s ease-in-out;
        }
    </style>
</head>

<body class="h-full bg-gray-50 dark:bg-dark-900" x-data="{ sidebarOpen: false }">
    <div class="min-h-full">
        <!-- Sidebar for desktop -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col">
            <div
                class="flex grow flex-col gap-y-5 overflow-y-auto bg-white dark:bg-dark-800 px-6 pb-4 shadow-xl border-r border-primary-100 dark:border-dark-700">
                <div class="flex h-15 shrink-0 items-center">
                    @if (company_logo())
                        <img src="{{ company_logo() }}" alt="{{ company_name() }}" class="h-15 w-25 rounded-lg">
                    @else
                        <i class="bi bi-building h-6 w-6 text-white"></i>
                    @endif
                    {{-- <h1 class="text-xl font-bold text-primary-600 dark:text-primary-400">
                        {{ company_name() }}
                    </h1> --}}
                </div>
                <nav class="flex flex-1 flex-col">
                    <ul role="list" class="flex flex-1 flex-col gap-y-6">
                        <!-- 📊 Dashboard Overview -->
                        <li>
                            <div
                                class="text-xs font-bold leading-6 text-primary-600 dark:text-primary-500 uppercase tracking-wider mt-4 mb-1">

                                {{ t('Dashboard') }}
                            </div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li>
                                    <a href="{{ route('dashboard') }}"
                                        class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('dashboard') ? 'bg-primary-600 text-white shadow-sm' : 'text-primary-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-700' }}">
                                        <i class="bi bi-house-door-fill h-5 w-5 shrink-0"></i>
                                        {{ t('Overview') }}
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <hr class="my-2 border-primary-200 dark:border-dark-700">

                        <!-- 👥 HRMS Module -->
                        <li>
                            <div
                                class="text-xs font-bold leading-6 text-primary-600 dark:text-primary-500 uppercase tracking-wider mt-4 mb-1">
                                {{ t('HR Management System') }}
                            </div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li>
                                    <div x-data="{ open: {{ request()->routeIs('employees.*', 'departments.*', 'job-titles.*', 'employment-types.*', 'attendance.*', 'leave-requests.*', 'performance-reviews.*', 'payroll.*', 'benefits.*', 'deductions.*', 'banks.*', 'resignations.*', 'exit-interviews.*', 'final-settlements.*', 'job-postings.*', 'candidates.*', 'job-applications.*') ? 'true' : 'false' }} }">
                                        <button @click="open = !open"
                                            class="group flex w-full gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('employees.*', 'departments.*', 'job-titles.*', 'employment-types.*', 'attendance.*', 'leave-requests.*', 'performance-reviews.*', 'payroll.*', 'benefits.*', 'deductions.*', 'banks.*', 'resignations.*', 'exit-interviews.*', 'final-settlements.*', 'job-postings.*', 'candidates.*', 'job-applications.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700' }}">
                                            <i class="bi bi-people-fill h-5 w-5 shrink-0"></i>
                                            {{ t('Human Resources') }}
                                            <i class="bi bi-chevron-down ml-auto h-4 w-4 transition-transform duration-200"
                                                :class="{ 'rotate-180': open }"></i>
                                        </button>
                                        <ul x-show="open" x-transition class="mt-1 px-2 space-y-1">
                                            <!-- Employees -->
                                            <li>
                                                <a href="{{ route('employees.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('employees.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-person-vcard h-4 w-4 shrink-0"></i>
                                                    {{ t('Employees') }}
                                                </a>
                                            </li>

                                            <!-- Departments -->
                                            <li>
                                                <a href="{{ route('departments.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('departments.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-diagram-3 h-4 w-4 shrink-0"></i>
                                                    {{ t('Departments') }}
                                                </a>
                                            </li>

                                            <!-- Job Titles -->
                                            <li>
                                                <a href="{{ route('job-titles.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('job-titles.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-briefcase h-4 w-4 shrink-0"></i>
                                                    {{ t('Job Titles') }}
                                                </a>
                                            </li>

                                            <!-- Employment Types -->
                                            <li>
                                                <a href="{{ route('employment-types.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('employment-types.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-person-badge h-4 w-4 shrink-0"></i>
                                                    {{ t('Employment Types') }}
                                                </a>
                                            </li>

                                            <!-- Divider -->
                                            <li class="border-t border-slate-200 dark:border-gray-700 my-2"></li>

                                            <!-- Attendance -->
                                            <li>
                                                <a href="{{ route('attendance.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('attendance.index') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-list-ul h-4 w-4 shrink-0"></i>
                                                    {{ t('Attendance Records') }}
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('attendance.create') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('attendance.create') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-plus-circle h-4 w-4 shrink-0"></i>
                                                    {{ t('Add New') }}
                                                </a>
                                            </li>

                                            {{--  <li>
                                                        <a href="{{ route('attendance.dashboard') }}"
                                                            class="group flex gap-x-3 rounded-md py-2 pl-14 pr-2 text-sm leading-6 text-slate-500 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('attendance.dashboard') ? 'text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-dark-700' : '' }}">
                                                            <i class="bi bi-speedometer2 h-4 w-4 shrink-0"></i>
                                                            {{ t('Dashboard') }}
                                                        </a>
                                                    </li> --}}



                                            <!-- Divider -->
                                            <li class="border-t border-slate-200 dark:border-gray-700 my-2"></li>
                                            <!-- Leave Management -->
                                            <li>
                                                <a href="{{ route('leave-requests.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('leave-requests.index') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-calendar-check h-4 w-4 shrink-0"></i>
                                                    {{ t('Leave Management') }}
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('leave-requests.create') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('leave-requests.create') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-plus-circle h-4 w-4 shrink-0"></i>
                                                    {{ t('Create Leave') }}
                                                </a>
                                            </li>

                                            <!-- Performance Reviews -->
                                            {{--  <li>
                                                <a href="{{ route('performance-reviews.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('performance-reviews.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-star-half h-4 w-4 shrink-0"></i>
                                                    {{ t('Performance Reviews') }}
                                                </a>
                                            </li> --}}

                                            <!-- Divider -->
                                            <li class="border-t border-slate-200 dark:border-gray-700 my-2"></li>

                                            <!-- Payroll -->
                                            <li>
                                                <a href="{{ route('payroll.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('payroll.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-credit-card-fill h-4 w-4 shrink-0"></i>
                                                    {{ t('Payroll') }}
                                                </a>
                                            </li>

                                            <!-- Benefits -->
                                            {{--  <li>
                                                <a href="{{ route('benefits.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('benefits.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-gift h-4 w-4 shrink-0"></i>
                                                    {{ t('Benefits') }}
                                                </a>
                                            </li> --}}

                                            <!-- Deductions -->
                                            {{--  <li>
                                                <a href="{{ route('deductions.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('deductions.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-scissors h-4 w-4 shrink-0"></i>
                                                    {{ t('Deductions') }}
                                                </a>
                                            </li> --}}

                                            <!-- Banks -->
                                            <li>
                                                <a href="{{ route('banks.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('banks.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-bank h-4 w-4 shrink-0"></i>
                                                    {{ t('Banks') }}
                                                </a>
                                            </li>

                                            {{-- <!-- Divider -->
                                            <li class="border-t border-slate-200 dark:border-gray-700 my-2"></li>

                                            <!-- Resignations -->
                                            <li>
                                                <a href="{{ route('resignations.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('resignations.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-box-arrow-right h-4 w-4 shrink-0"></i>
                                                    {{ t('Resignations') }}
                                                </a>
                                            </li>

                                            <!-- Exit Interviews -->
                                            <li>
                                                <a href="{{ route('exit-interviews.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('exit-interviews.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-chat-left-text h-4 w-4 shrink-0"></i>
                                                    {{ t('Exit Interviews') }}
                                                </a>
                                            </li>

                                            <!-- Final Settlements -->
                                            <li>
                                                <a href="{{ route('final-settlements.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('final-settlements.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-cash-stack h-4 w-4 shrink-0"></i>
                                                    {{ t('Final Settlements') }}
                                                </a>
                                            </li>

                                            <!-- Divider -->
                                            <li class="border-t border-slate-200 dark:border-gray-700 my-2"></li>

                                            <!-- Job Postings -->
                                            <li>
                                                <a href="{{ route('job-postings.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('job-postings.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-briefcase h-4 w-4 shrink-0"></i>
                                                    {{ t('Job Postings') }}
                                                </a>
                                            </li>

                                            <!-- Candidates -->
                                            <li>
                                                <a href="{{ route('candidates.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('candidates.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-people-fill h-4 w-4 shrink-0"></i>
                                                    {{ t('Candidates') }}
                                                </a>
                                            </li>

                                            <!-- Applications -->
                                            <li>
                                                <a href="{{ route('job-applications.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('job-applications.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-file-earmark-text h-4 w-4 shrink-0"></i>
                                                    {{ t('Applications') }}
                                                </a>
                                            </li> --}}
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </li>

                        <hr class="my-2 border-primary-200 dark:border-dark-700">

                        <!-- 📦 Assets Management Module -->
                        <li>
                            <div
                                class="text-xs font-bold leading-6 text-primary-600 dark:text-primary-500 uppercase tracking-wider mt-4 mb-1">
                                {{ t('Assets Management System') }}
                            </div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li>
                                    <div x-data="{ open: {{ request()->routeIs('assets.*', 'asset-categories.*', 'asset-locations.*', 'suppliers.*') ? 'true' : 'false' }} }">
                                        <button @click="open = !open"
                                            class="group flex w-full gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('assets.*', 'asset-categories.*', 'asset-locations.*', 'suppliers.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700' }}">
                                            <i class="bi bi-box-seam-fill h-5 w-5 shrink-0"></i>
                                            {{ t('Asset Management') }}
                                            <i class="bi bi-chevron-down ml-auto h-4 w-4 transition-transform duration-200"
                                                :class="{ 'rotate-180': open }"></i>
                                        </button>
                                        <ul x-show="open" x-transition class="mt-1 px-2 space-y-1">
                                            <!-- Assets -->
                                            <li>
                                                <a href="{{ route('assets.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('assets.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-box-seam h-4 w-4 shrink-0"></i>
                                                    {{ t('Assets') }}
                                                </a>
                                            </li>

                                            <!-- Asset Categories -->
                                            <li>
                                                <a href="{{ route('asset-categories.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('asset-categories.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-tags h-4 w-4 shrink-0"></i>
                                                    {{ t('Asset Categories') }}
                                                </a>
                                            </li>

                                            <!-- Asset Locations -->
                                            <li>
                                                <a href="{{ route('asset-locations.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('asset-locations.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-geo-alt h-4 w-4 shrink-0"></i>
                                                    {{ t('Asset Locations') }}
                                                </a>
                                            </li>

                                            <!-- Suppliers -->
                                            <li>
                                                <a href="{{ route('suppliers.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('suppliers.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-shop h-4 w-4 shrink-0"></i>
                                                    {{ t('Suppliers') }}
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </li>

                        <hr class="my-2 border-primary-200 dark:border-dark-700">

                        <!-- 🏭 Warehouse Management System -->
                        <li>
                            <div
                                class="text-xs font-bold leading-6 text-primary-600 dark:text-primary-500 uppercase tracking-wider mt-4 mb-1">
                                {{ t('Warehouse Management System') }}
                            </div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li>
                                    <div x-data="{ open: {{ request()->routeIs('warehouses.*', 'warehouse-locations.*', 'inventory.*', 'stock-movements.*', 'stock-adjustments.*', 'warehouse-reports.*') ? 'true' : 'false' }} }">
                                        <button @click="open = !open"
                                            class="group flex w-full gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('warehouses.*', 'warehouse-locations.*', 'inventory.*', 'stock-movements.*', 'stock-adjustments.*', 'warehouse-reports.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700' }}">
                                            <i class="bi bi-building h-5 w-5 shrink-0"></i>
                                            {{ t('Warehouse') }}
                                            <i class="bi bi-chevron-down ml-auto h-4 w-4 transition-transform duration-200"
                                                :class="{ 'rotate-180': open }"></i>
                                        </button>
                                        <ul x-show="open" x-transition class="mt-1 px-2 space-y-1">
                                            <!-- Warehouses -->
                                            <li>
                                                <a href="{{ route('warehouses.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('warehouses.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-building h-4 w-4 shrink-0"></i>
                                                    ສາງເກັບສິນຄ້າ
                                                </a>
                                            </li>

                                            <!-- Inventory -->
                                            <li>
                                                <a href="{{ route('inventory.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('inventory.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-box-seam h-4 w-4 shrink-0"></i>
                                                    ສິນຄ້າຄົງຄັງ
                                                </a>
                                            </li>

                                            <!-- Stock Movements -->
                                            <li>
                                                <a href="{{ route('stock-movements.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('stock-movements.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-arrow-left-right h-4 w-4 shrink-0"></i>
                                                    ການເຄື່ອນໄຫວສິນຄ້າ
                                                </a>
                                            </li>

                                            <!-- Stock Adjustments -->
                                            <li>
                                                <a href="{{ route('stock-adjustments.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('stock-adjustments.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-clipboard-check h-4 w-4 shrink-0"></i>
                                                    ການປັບຍອດ
                                                </a>
                                            </li>

                                            <!-- Divider -->
                                            <li class="border-t border-slate-200 dark:border-gray-700 my-2"></li>

                                            <!-- Low Stock Alert -->
                                            <li>
                                                <a href="{{ route('inventory.low-stock') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('inventory.low-stock') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-exclamation-triangle h-4 w-4 shrink-0"></i>
                                                    ສິນຄ້າໃກ້ໝົດ
                                                </a>
                                            </li>

                                            <!-- Expiring Products -->
                                            <li>
                                                <a href="{{ route('inventory.expiring') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('inventory.expiring') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-calendar-x h-4 w-4 shrink-0"></i>
                                                    ສິນຄ້າໃກ້ໝົດອາຍຸ
                                                </a>
                                            </li>

                                            <!-- Reports -->
                                            <li>
                                                <a href="{{ route('warehouse-reports.stock-summary') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('warehouse-reports.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-file-earmark-bar-graph h-4 w-4 shrink-0"></i>
                                                    ລາຍງານ
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </li>

                        <hr class="my-2 border-primary-200 dark:border-dark-700">

                        <!-- 📊 Project Management System -->
                        <li>
                            <div
                                class="text-xs font-bold leading-6 text-primary-600 dark:text-primary-500 uppercase tracking-wider mt-4 mb-1">
                                {{ t('Project Management System') }}
                            </div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li>
                                    <div x-data="{ open: {{ request()->routeIs('projects.*') ? 'true' : 'false' }} }">
                                        <button @click="open = !open"
                                            class="group flex w-full gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('projects.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700' }}">
                                            <i class="bi bi-kanban h-5 w-5 shrink-0"></i>
                                            {{ t('Projects') }}
                                            <i class="bi bi-chevron-down ml-auto h-4 w-4 transition-transform duration-200"
                                                :class="{ 'rotate-180': open }"></i>
                                        </button>
                                        <ul x-show="open" x-transition class="mt-1 px-2 space-y-1">
                                            <!-- Projects Overview -->
                                            <li>
                                                <a href="{{ route('projects.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('projects.index') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-list-task h-4 w-4 shrink-0"></i>
                                                    {{ t('All Projects') }}
                                                </a>
                                            </li>

                                            <!-- Create New Project -->
                                            <li>
                                                <a href="{{ route('projects.create') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('projects.create') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-plus-circle h-4 w-4 shrink-0"></i>
                                                    {{ t('Create New Project') }}
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </li>

                        <hr class="my-2 border-primary-200 dark:border-dark-700">

                        <!-- Procurement -->
                        <li>
                            <div
                                class="text-xs font-bold leading-6 text-primary-600 dark:text-primary-500 uppercase tracking-wider mt-4 mb-1">
                                {{ t('Procurement Management System') }}
                            </div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li>
                                    <div x-data="{ open: {{ request()->routeIs('procurement.*') ? 'true' : 'false' }} }">
                                        <button @click="open = !open"
                                            class="group flex w-full gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('procurement.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700' }}">
                                            {{ t('Procurement') }}
                                            <i class="bi bi-chevron-down ml-auto h-4 w-4 transition-transform duration-200"
                                                :class="{ 'rotate-180': open }"></i>
                                        </button>
                                        <ul x-show="open" x-transition class="mt-1 px-2 space-y-1">
                                            <!-- Purchase Requisitions -->
                                            <li>
                                                <a href="{{ route('procurement.requisitions.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('procurement.requisitions.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-list-task h-4 w-4 shrink-0"></i>
                                                    {{ t('Purchase Requisitions') }}
                                                </a>
                                            </li>

                                            <!-- Purchase Orders -->
                                            <li>
                                                <a href="{{ route('procurement.purchase-orders.index') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('procurement.purchase-orders.*') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-cart-check h-4 w-4 shrink-0"></i>
                                                    {{ t('Purchase Orders') }}
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </li>

                        <hr class="my-2 border-primary-200 dark:border-dark-700">

                        <!-- 📈 Reports & Analytics -->
                        <li>
                            <div
                                class="text-xs font-bold leading-6 text-primary-600 dark:text-primary-500 uppercase tracking-wider mt-4 mb-1">
                                {{ t('Reports & Analytics') }}
                            </div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li>
                                    <div x-data="{ open: {{ request()->routeIs('reports.*') ? 'true' : 'false' }} }">
                                        <button @click="open = !open"
                                            class="group flex w-full gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('reports.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700' }}">
                                            <i class="bi bi-file-earmark-bar-graph h-5 w-5 shrink-0"></i>
                                            {{ t('All Reports') }}
                                            <i class="bi bi-chevron-down ml-auto h-4 w-4 transition-transform duration-200"
                                                :class="{ 'rotate-180': open }"></i>
                                        </button>
                                        <ul x-show="open" x-transition class="mt-1 px-2 space-y-1">
                                            <li>
                                                <a href="{{ route('reports.employees') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('reports.employees') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-people h-4 w-4 shrink-0"></i>
                                                    {{ t('Employee Report') }}
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('reports.attendance') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('reports.attendance') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-clock h-4 w-4 shrink-0"></i>
                                                    {{ t('Attendance Report') }}
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('reports.leaves') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('reports.leaves') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-calendar-event h-4 w-4 shrink-0"></i>
                                                    {{ t('Leave Report') }}
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('reports.payroll') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('reports.payroll') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-cash-coin h-4 w-4 shrink-0"></i>
                                                    {{ t('Payroll Report') }}
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('reports.employee-analytics') }}"
                                                    class="group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700 {{ request()->routeIs('reports.employee-analytics') ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/20 dark:text-primary-400' : '' }}">
                                                    <i class="bi bi-graph-up h-4 w-4 shrink-0"></i>
                                                    {{ t('Analytics Dashboard') }}
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </li>

                        <hr class="my-2 border-primary-200 dark:border-dark-700">

                        <!-- 👤 Personal Area -->
                        <li class="mt-auto">
                            <div
                                class="text-xs font-bold leading-6 text-primary-600 dark:text-primary-500 uppercase tracking-wider mt-4 mb-1">
                                {{ t('Personal Area') }}
                            </div>
                            <ul role="list" class="-mx-2 mt-2 space-y-1">
                                <li>
                                    <a href="{{ route('profile') }}"
                                        class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('profile') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700' }}">
                                        <i class="bi bi-person-badge h-5 w-5 shrink-0"></i>
                                        {{ t('My Profile') }}
                                        @if (request()->routeIs('profile'))
                                            <span class="ml-auto">
                                                <i class="bi bi-chevron-right h-4 w-4"></i>
                                            </span>
                                        @endif
                                    </a>
                                </li>

                                <!-- Quick Actions -->
                                @if (auth()->user() && auth()->user()->role === 'employee')
                                    <li class="border-t border-slate-200 dark:border-gray-700 pt-2 mt-2">
                                        <p
                                            class="text-xs text-slate-500 dark:text-gray-400 uppercase tracking-wider mb-2 px-2">
                                            {{ t('Quick Actions') }}</p>
                                        <div class="space-y-1">
                                            <a href="{{ route('leave-requests.create') }}"
                                                class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-medium text-slate-600 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-400 hover:bg-green-50 dark:hover:bg-dark-700">
                                                <i class="bi bi-plus-circle h-4 w-4 shrink-0"></i>
                                                {{ t('Request Leave') }}
                                            </a>
                                            <a href="{{ route('attendance.dashboard') }}"
                                                class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-medium text-slate-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700">
                                                <i class="bi bi-clock h-4 w-4 shrink-0"></i>
                                                {{ t('Check Attendance') }}
                                            </a>
                                        </div>
                                    </li>
                                @endif
                            </ul>
                        </li>
                        <hr class="my-2 border-primary-200 dark:border-dark-700">
                        <!-- 📊 Master Data -->

                        <!-- ⚙️ System Administration -->
                        @if (auth()->user() && auth()->user()->isAdmin())
                            <li>
                                <div
                                    class="text-xs font-bold leading-6 text-primary-600 dark:text-primary-500 uppercase tracking-wider mt-4 mb-1">
                                    {{ t('System Administration') }}
                                </div>
                                <ul role="list" class="-mx-2 mt-2 space-y-1">
                                    <li>
                                        <a href="{{ route('users.index') }}"
                                            class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('users.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700' }}">
                                            <i class="bi bi-person-gear h-5 w-5 shrink-0"></i>
                                            {{ t('User Management') }}
                                            @if (request()->routeIs('users.*'))
                                                <span class="ml-auto">
                                                    <i class="bi bi-chevron-right h-4 w-4"></i>
                                                </span>
                                            @endif
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('roles.index') }}"
                                            class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('roles.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700' }}">
                                            <i class="bi bi-shield-check h-5 w-5 shrink-0"></i>
                                            {{ t('Access Control') }}
                                            @if (request()->routeIs('roles.*'))
                                                <span class="ml-auto">
                                                    <i class="bi bi-chevron-right h-4 w-4"></i>
                                                </span>
                                            @endif
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('settings.index') }}"
                                            class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('settings.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700' }}">
                                            <i class="bi bi-sliders h-5 w-5 shrink-0"></i>
                                            {{ t('System Settings') }}
                                            @if (request()->routeIs('settings.*'))
                                                <span class="ml-auto">
                                                    <i class="bi bi-chevron-right h-4 w-4"></i>
                                                </span>
                                            @endif
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                    </ul>
                </nav>
            </div>
        </div>

        <!-- Mobile sidebar -->
        <div x-show="sidebarOpen" class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-gray-900/80 dark:bg-dark-900/90"></div>
            <div class="fixed inset-0 flex">
                <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform"
                    x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in-out duration-300 transform"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                    class="relative mr-16 flex w-full max-w-xs flex-1">
                    <!-- Mobile sidebar content -->
                    <div
                        class="flex grow flex-col gap-y-5 overflow-y-auto bg-white dark:bg-dark-800 px-6 pb-4 shadow-xl border-r border-primary-100 dark:border-dark-700">
                        <div class="flex h-16 shrink-0 items-center">
                            <h1 class="text-xl font-bold text-primary-600 dark:text-primary-400">
                                <i class="bi bi-people"></i> HRM Laos
                            </h1>
                        </div>
                        <nav class="flex flex-1 flex-col">
                            <ul role="list" class="flex flex-1 flex-col gap-y-7">
                                <!-- Copy navigation structure from desktop sidebar -->
                                <li>
                                    <div
                                        class="text-xs font-semibold leading-6 text-slate-500 dark:text-gray-400 uppercase tracking-wider">
                                        {{ t('Overview') }}
                                    </div>
                                    <ul role="list" class="-mx-2 mt-2 space-y-1">
                                        <li>
                                            <a href="{{ route('dashboard') }}" @click="sidebarOpen = false"
                                                class="group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold {{ request()->routeIs('dashboard') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-dark-700' }}">
                                                <i class="bi bi-house-door-fill h-5 w-5 shrink-0"></i>
                                                {{ t('Dashboard') }}
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <div class="lg:pl-72">
            <!-- Top navigation -->
            <div
                class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-primary-100 dark:border-dark-700 bg-white dark:bg-dark-800 px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
                <button type="button" @click="sidebarOpen = true"
                    class="-m-2.5 p-2.5 text-slate-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 lg:hidden">
                    <i class="bi bi-list h-6 w-6"></i>
                </button>

                <div class="h-6 w-px bg-primary-200 dark:bg-dark-700 lg:hidden"></div>

                <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
                    <div class="relative flex flex-1">
                        <!-- Search form can go here -->
                    </div>
                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        <!-- Dark mode toggle -->
                        <button
                            @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light'); toast('Theme switched to ' + (darkMode ? 'dark' : 'light') + ' mode', 'info')"
                            class="p-2 text-slate-500 hover:text-primary-600 dark:text-gray-400 dark:hover:text-primary-400 transition-colors duration-200"
                            title="Toggle dark mode">
                            <i x-show="!darkMode" class="bi bi-moon h-5 w-5"></i>
                            <i x-show="darkMode" class="bi bi-sun h-5 w-5"></i>
                        </button>

                        <!-- Language switcher -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="p-2 text-slate-500 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors"
                                title="Change Language">
                                <i class="bi bi-translate h-5 w-5"></i>
                            </button>
                            <div x-show="open" x-cloak @click.away="open = false"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 z-50 mt-2 w-40 origin-top-right rounded-md bg-white dark:bg-dark-800 py-1 shadow-lg ring-1 ring-slate-200 dark:ring-dark-700 border border-slate-200 dark:border-dark-700">
                                <form method="POST" action="{{ route('set-language') }}" class="w-full">
                                    @csrf
                                    <input type="hidden" name="locale" value="en">
                                    <button type="submit"
                                        class="w-full flex items-center px-4 py-2 text-sm text-slate-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-dark-700 {{ app()->getLocale() == 'en' ? 'bg-primary-50 dark:bg-dark-700 text-primary-700 dark:text-primary-400' : '' }}">
                                        <span class="mr-2">🇺🇸</span>
                                        English
                                        @if (app()->getLocale() == 'en')
                                            <i class="bi bi-check ml-auto text-primary-600 dark:text-primary-400"></i>
                                        @endif
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('set-language') }}" class="w-full">
                                    @csrf
                                    <input type="hidden" name="locale" value="lo">
                                    <button type="submit"
                                        class="w-full flex items-center px-4 py-2 text-sm text-slate-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-dark-700 {{ app()->getLocale() == 'lo' ? 'bg-primary-50 dark:bg-dark-700 text-primary-700 dark:text-primary-400' : '' }}">
                                        <span class="mr-2">🇱🇦</span>
                                        ພາສາລາວ
                                        @if (app()->getLocale() == 'lo')
                                            <i class="bi bi-check ml-auto text-primary-600 dark:text-primary-400"></i>
                                        @endif
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Profile dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="flex items-center gap-x-2 text-sm font-semibold leading-6 text-slate-900 dark:text-gray-100 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                                <img class="h-8 w-8 rounded-full bg-primary-50 ring-2 ring-primary-200"
                                    src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->full_name) }}&background=ea580c&color=fff"
                                    alt="{{ auth()->user()->full_name }}">
                                <span>{{ auth()->user()->full_name }}</span>
                                <i class="bi bi-chevron-down h-5 w-5"></i>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 z-10 mt-2 w-32 origin-top-right rounded-md bg-white dark:bg-dark-800 py-2 shadow-lg ring-1 ring-slate-200 dark:ring-dark-700 border border-slate-200 dark:border-dark-700">
                                <a href="{{ route('profile') }}"
                                    class="block px-3 py-1 text-sm leading-6 text-slate-900 dark:text-gray-100 hover:bg-primary-50 dark:hover:bg-dark-700 hover:text-primary-600 dark:hover:text-primary-400">{{ t('Profile') }}</a>
                                <!-- Simple GET logout - no CSRF needed -->
                                <a href="{{ route('logout.get') }}" onclick="return confirmLogout(this, event);"
                                    class="block w-full px-3 py-1 text-left text-sm leading-6 text-slate-900 dark:text-gray-100 hover:bg-primary-50 dark:hover:bg-dark-700 hover:text-primary-600 dark:hover:text-primary-400">
                                    {{ t('Logout') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page content -->
            <main class="py-10 dark:bg-dark-900">
                <div class="px-4 sm:px-6 lg:px-8">
                    <!-- Toast Notification -->
                    <div x-data="{ show: false, message: '', type: 'success', timeout: null }" x-show="show" x-transition x-init="window.addEventListener('toast', e => {
                        message = e.detail.message;
                        type = e.detail.type || 'success';
                        show = true;
                        clearTimeout(timeout);
                        timeout = setTimeout(() => show = false, 3500);
                    });"
                        class="fixed top-6 right-6 z-50 w-80" x-cloak>
                        <div :class="{
                            'bg-green-50 dark:bg-green-900/50 border-green-400 text-green-800 dark:text-green-300': type === 'success',
                            'bg-red-50 dark:bg-red-900/50 border-red-400 text-red-800 dark:text-red-300': type === 'error',
                            'bg-yellow-50 dark:bg-yellow-900/50 border-yellow-400 text-yellow-800 dark:text-yellow-300': type === 'warning',
                            'bg-primary-50 dark:bg-primary-900/50 border-primary-400 text-primary-800 dark:text-primary-300': type === 'info',
                        }"
                            class="flex items-center border-l-4 px-4 py-3 rounded shadow-lg">
                            <i :class="{
                                'bi bi-check-circle text-green-400': type === 'success',
                                'bi bi-x-circle text-red-400': type === 'error',
                                'bi bi-exclamation-triangle text-yellow-400': type === 'warning',
                                'bi bi-info-circle text-primary-400': type === 'info',
                            }"
                                class="mr-3 text-xl"></i>
                            <span class="flex-1 text-sm font-medium" x-text="message"></span>
                            <button @click="show = false"
                                class="ml-4 text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>
                    <script>
                        // Helper to trigger toast from anywhere
                        window.toast = function(message, type = 'success') {
                            window.dispatchEvent(new CustomEvent('toast', {
                                detail: {
                                    message,
                                    type
                                }
                            }));
                        };
                    </script>
                    <!-- Replace session('success') block with toast trigger -->
                    @if (session('success'))
                        <script>
                            window.toast(@json(session('success')), 'success');
                        </script>
                    @endif
                    @if (session('error'))
                        <script>
                            window.toast(@json(session('error')), 'error');
                        </script>
                    @endif

                    @yield('content')
                </div>
            </main>

            <!-- Footer -->

            <footer class="bg-gray-50 dark:bg-dark-900 py-12">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <!-- Stats Cards Style Footer -->
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        <!-- System Information Card -->
                        <div
                            class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                            <dt>
                                <div class="absolute rounded-md bg-primary-500 p-3">
                                    <i class="bi bi-info-circle h-6 w-6 text-white"></i>
                                </div>

                            </dt>
                            <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                                {{ t('System Information') }}</p>
                            </dt>
                            <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                                <div>
                                    <p class="text-lg font-semibold text-slate-900 dark:text-gray-100">
                                        {{ company_name() ?? 'HRM Lao System' }}</p>
                                    <p class="text-xs text-slate-600 dark:text-gray-400">
                                        {{ t('HRM System for businesses in Laos') }}</p>
                                </div>
                                <div
                                    class="absolute inset-x-0 bottom-0 bg-primary-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                                    <div class="text-sm space-x-2">
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200">
                                            v1.0.0
                                        </span>
                                    </div>
                                </div>
                            </dd>
                        </div>

                        <!-- Support & Contact Card -->
                        <div
                            class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                            <dt>
                                <div class="absolute rounded-md bg-primary-500 p-3">
                                    <i class="bi bi-headset h-6 w-6 text-white"></i>
                                </div>
                                <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                                    {{ t('Support & Contact') }}</p>
                            </dt>
                            <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                                <div class="space-y-1">
                                    <div class="flex items-center text-sm">
                                        <i class="bi bi-envelope text-gray-400 mr-2 text-xs"></i>
                                        <a href="mailto:support@hrm-lao.com"
                                            class="text-primary-600 dark:text-primary-400 hover:underline">
                                            support@hrm-lao.com
                                        </a>
                                    </div>
                                    <div class="flex items-center text-sm">
                                        <i class="bi bi-telephone text-gray-400 mr-2 text-xs"></i>
                                        <a href="tel:+85620123456789"
                                            class="text-primary-600 dark:text-primary-400 hover:underline">
                                            +856 20 1234 5678
                                        </a>
                                    </div>
                                </div>
                                <div
                                    class="absolute inset-x-0 bottom-0 bg-primary-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                                    <div class="text-sm">
                                        <a href="mailto:bugs@hrm-lao.com"
                                            class="font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400 dark:hover:text-primary-300">{{ t('Report Issues') }}</a>
                                    </div>
                                </div>
                            </dd>
                        </div>

                        <!-- System Status Card -->
                        <div
                            class="relative overflow-hidden rounded-lg bg-white dark:bg-dark-800 px-4 pb-12 pt-5 shadow-lg dark:shadow-2xl sm:px-6 sm:pt-6">
                            <dt>
                                <div class="absolute rounded-md bg-primary-500 p-3">
                                    <i class="bi bi-shield-check h-6 w-6 text-white"></i>
                                </div>
                                <p class="ml-16 truncate text-sm font-medium text-slate-600 dark:text-gray-300">
                                    {{ t('System Status') }}</p>
                            </dt>
                            <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                                <div class="space-y-1 text-sm">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="h-2 w-2 bg-primary-400 rounded-full mr-2"></div>
                                            <span
                                                class="text-success-600 dark:text-success-400 font-medium">{{ t('Online') }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between text-slate-600 dark:text-gray-400">
                                        <span>{{ t('Server') }}</span>
                                        <span class="font-mono text-xs">{{ substr(gethostname(), 0, 12) }}</span>
                                    </div>
                                    <div class="flex items-center justify-between text-slate-600 dark:text-gray-400">
                                        <span>{{ t('Time') }}</span>
                                        <span class="font-mono text-xs">{{ now()->format('H:i:s') }}</span>
                                    </div>
                                </div>
                                <div
                                    class="absolute inset-x-0 bottom-0 bg-emerald-50 dark:bg-dark-700 px-4 py-4 sm:px-6">
                                    <div class="text-sm">
                                        <span
                                            class="font-medium text-primary-600 dark:text-primary-400">{{ t('All Systems Operational') }}</span>

                                    </div>
                                </div>
                            </dd>
                        </div>
                    </div>

                    <!-- Copyright -->
                    <div class="mt-12 pt-8 border-t border-gray-200 dark:border-dark-700">
                        <div
                            class="flex flex-col sm:flex-row justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                            <div class="flex items-center">
                                <div class="relative w-12 h-12 mr-3">
                                    @if (company_logo())
                                        <img src="{{ company_logo() }}"
                                            class="absolute inset-0 h-full w-full object-cover rounded-md">
                                    @else
                                        <i
                                            class="bi bi-building absolute inset-0 flex items-center justify-center text-white bg-primary-500 rounded-md"></i>
                                    @endif
                                </div>
                                <span>Copyright at Khamphay Sana Group © 2026
                                    {{ company_name() ?? 'HRM Lao System' }}. {{ t('All rights reserved.') }}</span>
                            </div>

                            <div class="mt-2 sm:mt-0 flex items-center">
                                <i class="bi bi-geo-alt mr-1"></i>
                                <span>{{ t('Made in KPG') }} 🇱🇦</span>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

    </div>

    <!-- Custom JavaScript -->
    <script>
        // Application initialization
        document.addEventListener('alpine:init', () => {
            console.log('HRM Application initialized');
        });

        // Global error handler for 419 errors (disabled to prevent infinite loops)
        /*
        window.addEventListener('unhandledrejection', function(event) {
            if (event.reason && event.reason.message && event.reason.message.includes('419')) {
                event.preventDefault();
                if (typeof window.toast === 'function') {
                    window.toast('Session expired. Please login again.', 'warning');
                }
                setTimeout(() => {
                    window.location.href = '/login';
                }, 2000);
            }
        });
        */

        // Load theme on page load to ensure real-time updates
        document.addEventListener('DOMContentLoaded', function() {
            // Temporarily disable all theme and session features to debug infinite loop
            console.log('App loaded - theme and session monitoring disabled for debugging');
            // loadThemeFromServer();
            // setupLogoutHandler();
            // startSessionMonitoring();
        });

        // Session monitoring to prevent unexpected 419 errors
        function startSessionMonitoring() {
            // Skip session monitoring on login page
            if (window.location.pathname === '/login') {
                console.log('Skipping session monitoring for login page');
                return;
            }

            // Old session monitoring - DISABLED
            // This has been replaced with the new refreshCSRFToken function below
            // which handles session expiration more gracefully
            if (false) {
                setTimeout(function() {
                    console.log('Starting session monitoring...');
                    setInterval(function() {
                        if (window.location.pathname === '/login') {
                            return;
                        }
                        const lastActivity = localStorage.getItem('lastActivity');
                        const now = Date.now();
                        if (lastActivity && (now - parseInt(lastActivity)) < 30 * 60 * 1000) {
                            return;
                        }
                        fetch('/refresh-csrf', {
                                method: 'GET',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(response => {
                                if (response.status === 419 || response.status === 401) {
                                    console.log('Session expired, redirecting to login');
                                    if (typeof window.toast === 'function') {
                                        window.toast('Session expired. Please login again.', 'warning');
                                    }
                                    setTimeout(() => {
                                        window.location.href = '/login';
                                    }, 3000);
                                } else if (response.ok) {
                                    return response.json();
                                }
                            })
                            .then(data => {
                                if (data && data.csrf_token) {
                                    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                                    const csrfInputs = document.querySelectorAll(
                                        'input[name="_token"]');
                                    if (csrfMeta) {
                                        csrfMeta.setAttribute('content', data.csrf_token);
                                    }
                                    csrfInputs.forEach(input => {
                                        input.value = data.csrf_token;
                                    });
                                    console.log('CSRF token refreshed');
                                }
                            })
                            .catch(error => {
                                console.warn('Session check failed:', error);
                            });
                    }, 30 * 60 * 1000);
                }, 60 * 1000);
            }
        }

        // Track user activity to prevent unnecessary session checks
        document.addEventListener('click', function() {
            localStorage.setItem('lastActivity', Date.now());
        });

        document.addEventListener('keydown', function() {
            localStorage.setItem('lastActivity', Date.now());
        });

        // Setup logout form handler with CSRF token refresh
        function setupLogoutHandler() {
            // Remove any existing event listeners to avoid conflicts
            const logoutForm = document.getElementById('logout-form');
            if (logoutForm) {
                // Don't add additional listeners if using onsubmit
                console.log('Logout form handler is set via onsubmit attribute');
            }
        }

        // Handle logout submit with better error handling
        function handleLogoutSubmit(event) {
            event.preventDefault();
            handleLogout();
            return false; // Prevent default form submission
        }

        // Handle logout with better error handling
        function handleLogout() {
            const form = document.getElementById('logout-form');
            const formData = new FormData(form);

            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Logging out...';
            submitBtn.disabled = true;

            // Attempt logout
            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (response.status === 419) {
                        // Token expired - show message and redirect
                        if (typeof window.toast === 'function') {
                            window.toast('Session expired. Redirecting to login...', 'warning');
                        }
                        setTimeout(() => {
                            window.location.href = '/login';
                        }, 1500);
                    } else if (response.ok || response.redirected) {
                        // Logout successful
                        if (typeof window.toast === 'function') {
                            window.toast('Logged out successfully', 'success');
                        }
                        setTimeout(() => {
                            window.location.href = '/login';
                        }, 1000);
                    } else {
                        throw new Error('Logout failed with status: ' + response.status);
                    }
                })
                .catch(error => {
                    console.error('Logout error:', error);
                    // Show error and try GET logout as fallback
                    if (typeof window.toast === 'function') {
                        window.toast('Using alternative logout method...', 'info');
                    }
                    // Try GET logout as fallback
                    setTimeout(() => {
                        window.location.href = '/logout';
                    }, 1000);
                })
                .finally(() => {
                    // Restore button state
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                });
        }

        // Simple logout confirmation with loading feedback (for GET logout)
        function confirmLogout(element, event) {
            // Show confirmation
            if (!confirm('{{ t('Are you sure you want to logout?') }}')) {
                event.preventDefault();
                return false;
            }

            // Show loading state
            const originalText = element.textContent;
            element.textContent = '{{ t('Logging out...') }}';
            element.style.pointerEvents = 'none';
            element.style.opacity = '0.6';

            // Show toast notification
            if (typeof window.toast === 'function') {
                window.toast('{{ t('Logging out...') }}', 'info');
            }

            // Add small delay for better UX, then proceed with logout
            setTimeout(() => {
                window.location.href = element.href;
            }, 500);

            // Prevent immediate navigation to show loading state
            event.preventDefault();
            return false;
        }

        // Function to load theme from server
        function loadThemeFromServer() {
            // Skip theme loading on login page or if not authenticated
            if (window.location.pathname === '/login' || !document.querySelector('meta[name="csrf-token"]')) {
                console.log('Skipping theme loading for login page or no CSRF token');
                return;
            }

            // Add small delay to ensure authentication is properly established
            setTimeout(function() {
                fetch('/api/settings/theme', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (response.status === 401 || response.status === 419) {
                            // User not authenticated, skip theme loading silently
                            console.log('Authentication issue, skipping theme loading');
                            return null;
                        }

                        if (!response.ok) {
                            throw new Error(`Theme API error: ${response.status}`);
                        }

                        return response.json();
                    })
                    .then(result => {
                        if (result && result.success && result.data) {
                            applyThemeFromServer(result.data);
                            console.log('Theme loaded successfully');
                        }
                    })
                    .catch(error => {
                        console.warn('Could not load theme from server:', error);
                        // Don't redirect on theme loading errors - just log them
                    });
            }, 1000); // Wait 1 second after page load
        }

        // Function to apply theme from server data
        function applyThemeFromServer(themeData) {
            if (themeData.primary_color) {
                document.documentElement.style.setProperty('--primary-color', themeData.primary_color);
                document.documentElement.style.setProperty('--primary-rgb', convertHexToRgb(themeData.primary_color));
            }

            if (themeData.secondary_color) {
                document.documentElement.style.setProperty('--secondary-color', themeData.secondary_color);
                document.documentElement.style.setProperty('--secondary-rgb', convertHexToRgb(themeData.secondary_color));
            }
        }

        // Helper function to convert hex to RGB
        function convertHexToRgb(hex) {
            const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
            if (result) {
                const r = parseInt(result[1], 16);
                const g = parseInt(result[2], 16);
                const b = parseInt(result[3], 16);
                return `${r}, ${g}, ${b}`;
            }
            return '0, 0, 0';
        }

        // Global CSRF token handler
        window.refreshCSRFToken = async function(silent = false) {
            try {
                const response = await fetch('/refresh-csrf', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                if (response.ok) {
                    const data = await response.json();

                    // Update all CSRF tokens on the page
                    document.querySelectorAll('input[name="_token"]').forEach(input => {
                        input.value = data.csrf_token;
                    });

                    // Update meta tag
                    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                    if (csrfMeta) {
                        csrfMeta.setAttribute('content', data.csrf_token);
                    }

                    return data.csrf_token;
                } else if (response.status === 401) {
                    // User is not authenticated
                    if (!silent) {
                        // Only redirect to login if this is not a silent background refresh
                        console.warn('User session expired, redirecting to login');
                        window.location.href = '/login';
                    } else {
                        // Silent refresh - just log the warning, don't redirect
                        console.warn('Session may have expired - will check on next user action');
                    }
                    return null;
                }
            } catch (error) {
                console.error('Failed to refresh CSRF token:', error);
                // Don't redirect on network errors - let the user continue working
                // Laravel will handle auth redirect when user tries to submit a form
                if (!silent && window.location.pathname !== '/login') {
                    console.warn('Network error refreshing CSRF token');
                }
            }
            return null;
        };

        // Handle 419 errors globally - DISABLED
        // Let Laravel handle CSRF token validation naturally
        // Intercepting form submission causes issues when session expires
        document.addEventListener('DOMContentLoaded', function() {
            // Form submission handler - DISABLED
            // This was preventing forms from submitting when session expired
            // Now we let Laravel handle it and redirect naturally on 419 errors
            if (false) {
                document.querySelectorAll('form[method="POST"]').forEach(form => {
                    form.addEventListener('submit', async function(e) {
                        const csrfToken = form.querySelector('input[name="_token"]');
                        if (!csrfToken) return;
                        if (form.action.includes('/logout')) {
                            return;
                        }
                        e.preventDefault();
                        try {
                            const newToken = await window.refreshCSRFToken();
                            if (newToken) {
                                form.submit();
                            } else {
                                console.warn(
                                    'Cannot refresh CSRF token, user may not be authenticated'
                                );
                                if (window.toast) {
                                    window.toast(
                                        '{{ t('Session expired. Redirecting to login...') }}',
                                        'error');
                                }
                                setTimeout(() => {
                                    window.location.href = '/login';
                                }, 1500);
                            }
                        } catch (error) {
                            console.error('Form submission error:', error);
                            if (window.toast) {
                                window.toast(
                                    '{{ t('Session expired. Redirecting to login...') }}',
                                    'error');
                            } else {
                                alert('{{ t('Session expired. Please login again.') }}');
                            }
                            setTimeout(() => {
                                window.location.href = '/login';
                            }, 2000);
                        }
                    });
                });
            }

            // Check authentication status on page load
            window.checkAuthStatus = async function() {
                try {
                    const response = await fetch('/refresh-csrf', {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    });

                    if (response.status === 401) {
                        // User is not authenticated
                        console.warn('User not authenticated, redirecting to login');

                        // Update session status indicator
                        const sessionStatus = document.getElementById('session-status');
                        if (sessionStatus) {
                            sessionStatus.textContent = '{{ t('Session Expired') }}';
                            sessionStatus.className = 'text-red-500 font-medium';
                        }

                        if (window.toast) {
                            window.toast('{{ t('Session expired. Please login again.') }}', 'warning');
                        }
                        setTimeout(() => {
                            window.location.href = '/login';
                        }, 1500);
                        return false;
                    }

                    return response.ok;
                } catch (error) {
                    console.error('Auth check failed:', error);
                    return false;
                }
            };

            // Auto-refresh CSRF token every 30 minutes (only if authenticated)
            // Use silent=true to avoid redirecting user while they're working
            // Don't check auth status on page load - Laravel will handle auth redirects
            setInterval(async () => {
                if (window.location.pathname !== '/login') {
                    await window.refreshCSRFToken(true); // silent mode - don't redirect on 401
                }
            }, 30 * 60 * 1000); // 30 minutes
        });
    </script>

    @stack('scripts')
</body>

</html>
