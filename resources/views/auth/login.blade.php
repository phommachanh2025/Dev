<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - HRM Laos Management</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        'primary': {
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
                        }
                    }
                }
            }
        }
    </script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="h-full bg-gray-50 font-sans">
    <div class="min-h-screen flex">

        <!-- Left Section - Login Form -->
        <div class="flex-1 flex flex-col justify-center px-4 py-12 sm:px-6 lg:flex-none lg:px-20 xl:px-24">
            <div class="mx-auto w-full max-w-sm lg:w-96">

                <!-- Logo Section -->
                <div class="text-center mb-8">
                    @if (!empty($settings['company_logo']))
                        <div class="mx-auto h-25 w-35 mb-6">
                            <img src="{{ asset('storage/' . $settings['company_logo']) }}" alt="Company Logo"
                                class="h-25 w-35 object-cover rounded-2xl">
                        </div>
                    @else
                        <div
                            class="mx-auto h-16 w-16 bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center shadow-lg mb-6">
                            <i class="bi bi-people text-white text-2xl"></i>
                        </div>
                    @endif
                </div>

                <!-- Login Title -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Login</h1>
                    <p class="mt-2 text-sm text-gray-600">Welcome back! Please sign in to your account.</p>
                </div>

                <!-- Login Form -->
                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-exclamation-circle text-red-400"></i>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm text-red-700">
                                        {{ $errors->first() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address
                        </label>
                        <div class="relative">
                            <input id="email" name="email" type="email" autocomplete="email" required
                                value="{{ old('email', 'admin@kpglao.com') }}"
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200"
                                placeholder="Enter your email">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="bi bi-envelope text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <input id="password" name="password" type="password" autocomplete="current-password"
                                required value="password"
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-200"
                                placeholder="Enter your password">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="bi bi-lock text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-700">
                            Remember me
                        </label>
                    </div>

                    <!-- Login Button -->
                    <div>
                        <button type="submit"
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-xl text-white bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transform hover:-translate-y-0.5 transition duration-200 shadow-lg hover:shadow-xl">
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <i class="bi bi-box-arrow-in-right text-primary-300 group-hover:text-primary-200"></i>
                            </span>
                            Login
                        </button>
                    </div>

                    <!-- Terms and Privacy -->
                    <div class="text-center">
                        <p class="text-xs text-gray-500">
                            By signing in, I agree to abide by the
                            <a href="#" class="text-primary-600 hover:text-primary-500 underline">Terms of
                                Service</a>
                            and
                            <a href="#" class="text-primary-600 hover:text-primary-500 underline">Privacy
                                Policy</a>
                        </p>
                    </div>

                    <!-- Demo Credentials -->
                    {{-- <div class="bg-primary-50 border border-primary-200 rounded-xl p-4">
                        <div class="text-center">
                            <h4 class="text-sm font-medium text-primary-800 mb-2">Demo Credentials</h4>
                            <div class="text-xs text-primary-700">
                                <div class="mb-1">📧 Email: <code
                                        class="bg-primary-100 px-2 py-1 rounded">admin@kpglao.com</code></div>
                                <div>🔑 Password: <code class="bg-primary-100 px-2 py-1 rounded">password</code></div>
                            </div>
                        </div>
                    </div> --}}
                </form>

                <!-- Footer -->
                <div class="mt-8 text-center">
                    <div class="text-xs text-gray-500 space-y-1">
                        <p class="font-medium">ERP Of KPG Management v1.0.0</p>
                        <p>Developed with ❤️ by <a href="https://www.kpglao.com"
                                class="text-primary-600 hover:text-primary-500">KPG</a></p>
                        <p class="flex items-center justify-center space-x-1">
                            <i class="bi bi-telephone text-primary-500"></i>
                            <span>020 59991550</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Section - Illustration (Hidden on mobile) -->
        <div class="hidden lg:block relative w-0 flex-1">
            <div class="absolute inset-0 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800">
                <!-- Decorative Elements -->
                <div class="absolute inset-0 bg-black opacity-10"></div>

                <!-- Geometric Shapes -->
                <div class="absolute top-0 left-0 w-full h-full overflow-hidden">
                    <div class="absolute top-20 left-20 w-32 h-32 bg-white bg-opacity-10 rounded-full blur-xl"></div>
                    <div class="absolute top-40 right-32 w-24 h-24 bg-white bg-opacity-20 rounded-lg rotate-45"></div>
                    <div class="absolute bottom-40 left-16 w-40 h-40 bg-white bg-opacity-5 rounded-full"></div>
                    <div class="absolute bottom-20 right-20 w-28 h-28 bg-white bg-opacity-15 rounded-lg rotate-12">
                    </div>
                </div>

                <!-- Main Illustration Content -->
                <div class="relative z-10 h-full flex items-center justify-center px-16">
                    <div class="text-center text-white">
                        <!-- Central Illustration -->
                        <div class="mb-8">
                            <div class="relative mx-auto w-80 h-80">
                                <!-- Background Circle -->
                                <div class="absolute inset-0 bg-white bg-opacity-10 rounded-full"></div>

                                <!-- HRM Icon -->
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-center">
                                        <i class="bi bi-people-fill text-8xl text-white mb-6 opacity-90"></i>
                                        <div class="space-y-2">
                                            <div class="flex justify-center space-x-2">
                                                <div class="w-3 h-3 bg-white bg-opacity-60 rounded-full"></div>
                                                <div class="w-3 h-3 bg-white bg-opacity-40 rounded-full"></div>
                                                <div class="w-3 h-3 bg-white bg-opacity-60 rounded-full"></div>
                                            </div>
                                            <div class="w-24 h-1 bg-white bg-opacity-30 rounded mx-auto"></div>
                                            <div class="w-16 h-1 bg-white bg-opacity-20 rounded mx-auto"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Floating Elements -->
                                <div
                                    class="absolute -top-6 -right-6 w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-graph-up text-white text-xl"></i>
                                </div>
                                <div
                                    class="absolute -bottom-6 -left-6 w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-calendar-check text-white text-xl"></i>
                                </div>
                                <div
                                    class="absolute top-16 -left-8 w-10 h-10 bg-white bg-opacity-15 rounded-full flex items-center justify-center">
                                    <i class="bi bi-clock text-white text-sm"></i>
                                </div>
                                <div
                                    class="absolute bottom-20 -right-8 w-10 h-10 bg-white bg-opacity-15 rounded-full flex items-center justify-center">
                                    <i class="bi bi-award text-white text-sm"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Text Content -->
                        <div class="max-w-md mx-auto">
                            <h2 class="text-3xl font-bold mb-4">
                                Welcome to ERP - KPG System Overview
                            </h2>
                            <p class="text-lg text-white text-opacity-90 mb-6">

                                An Enterprise Resource Planning (ERP) system is a comprehensive software platform that
                                integrates all core business processes into a single, unified system.

                            </p>

                            <!-- Feature Highlights -->
                            <div class="space-y-3 text-left">
                                <div class="flex items-center space-x-3">
                                    <div class="w-2 h-2 bg-white rounded-full opacity-70"></div>
                                    <span class="text-sm text-white text-opacity-80">Human Resource Management
                                        System</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <div class="w-2 h-2 bg-white rounded-full opacity-70"></div>
                                    <span class="text-sm text-white text-opacity-80">Admin & Asset Management
                                        System</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <div class="w-2 h-2 bg-white rounded-full opacity-70"></div>
                                    <span class="text-sm text-white text-opacity-80">Project Management System</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <div class="w-2 h-2 bg-white rounded-full opacity-70"></div>
                                    <span class="text-sm text-white text-opacity-80">Purchase Management System</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <div class="w-2 h-2 bg-white rounded-full opacity-70"></div>
                                    <span class="text-sm text-white text-opacity-80">Warehouse Management System</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <div class="w-2 h-2 bg-white rounded-full opacity-70"></div>
                                    <span class="text-sm text-white text-opacity-80">Account & Finance Management
                                        System</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
