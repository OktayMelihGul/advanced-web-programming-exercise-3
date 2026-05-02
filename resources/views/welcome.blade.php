<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Project Management System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 text-gray-900 font-inter selection:bg-indigo-500 selection:text-white">
    <div class="relative min-h-screen flex flex-col overflow-hidden">
        
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div class="absolute -top-1/2 -right-1/4 w-[1000px] h-[1000px] rounded-full bg-gradient-to-bl from-indigo-100/60 to-purple-50/20 blur-3xl opacity-70"></div>
            <div class="absolute -bottom-1/2 -left-1/4 w-[800px] h-[800px] rounded-full bg-gradient-to-tr from-blue-100/50 to-indigo-50/10 blur-3xl opacity-70"></div>
        </div>

        <nav class="relative z-10 w-full px-6 py-6 sm:px-12 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30 text-white font-bold text-xl">
                    AW
                </div>
                <span class="text-xl font-bold tracking-tight text-gray-900">Advanced Web Programming Excercise 3</span>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden sm:flex sm:items-center space-x-3 bg-white/50 px-3 py-1.5 rounded-full border border-gray-200 backdrop-blur-sm">
                    <a href="{{ route('lang.switch', 'en') }}"
                        class="text-xs {{ app()->getLocale() === 'en' ? 'text-indigo-600 font-extrabold' : 'text-gray-600 hover:text-indigo-500 font-medium' }} transition-colors">EN</a>
                    <span class="text-gray-300 text-xs">|</span>
                    <a href="{{ route('lang.switch', 'tr') }}"
                        class="text-xs {{ app()->getLocale() === 'tr' ? 'text-indigo-600 font-extrabold' : 'text-gray-600 hover:text-indigo-500 font-medium' }} transition-colors">TR</a>
                    <span class="text-gray-300 text-xs">|</span>
                    <a href="{{ route('lang.switch', 'pl') }}"
                        class="text-xs {{ app()->getLocale() === 'pl' ? 'text-indigo-600 font-extrabold' : 'text-gray-600 hover:text-indigo-500 font-medium' }} transition-colors">PL</a>
                </div>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/projects') }}" class="text-sm font-semibold text-gray-700 hover:text-indigo-600 transition-colors px-4 py-2">
                            {{ __('Go to Projects') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 hover:text-indigo-600 transition-colors px-4 py-2">
                            {{ __('Log in') }}
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-gray-900 hover:bg-indigo-600 transition-all shadow-md hover:shadow-lg hover:shadow-indigo-500/20 px-5 py-2.5 rounded-lg">
                                {{ __('Register') }}
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>

        <main class="relative z-10 flex-grow flex items-center justify-center px-6 sm:px-12">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-5xl sm:text-7xl font-extrabold tracking-tight text-gray-900 mb-8 leading-tight">
                    {{ __('Manage your projects with') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">{{ __('clarity') }}</span> {{ __('&') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-500">{{ __('focus') }}</span>.
                </h1>
                
                <p class="mt-4 text-lg sm:text-xl text-gray-600 mb-12 max-w-2xl mx-auto leading-relaxed">
                    {{ __('A beautifully designed, powerful, and intuitive system to keep your team aligned, tasks organized, and deadlines met.') }}
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    @auth
                        <a href="{{ url('/projects') }}" class="w-full sm:w-auto px-8 py-4 text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-lg hover:shadow-xl hover:shadow-indigo-500/30 transition-all transform hover:-translate-y-0.5">
                            {{ __('Open Workspace') }}
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 text-base font-semibold text-white bg-gray-900 hover:bg-indigo-600 rounded-xl shadow-lg hover:shadow-xl hover:shadow-indigo-500/20 transition-all transform hover:-translate-y-0.5">
                            {{ __('Get Started for Free') }}
                        </a>
                        <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-4 text-base font-semibold text-gray-700 bg-white border border-gray-200 hover:border-indigo-300 hover:text-indigo-600 rounded-xl shadow-sm hover:shadow-md transition-all transform hover:-translate-y-0.5">
                            {{ __('Sign in to Account') }}
                        </a>
                    @endauth
                </div>
                
            </div>
        </main>

        <footer class="relative z-10 py-8 text-center text-sm text-gray-500">
        </footer>
    </div>
</body>
</html>
