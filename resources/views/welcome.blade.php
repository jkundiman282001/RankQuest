<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>RankQuest - Level Up Your Learning</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <!-- Tailwind CSS via CDN for immediate preview -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            laravel: '#EF3B2D',
                            brand: {
                                50: '#f0f9ff',
                                100: '#e0f2fe',
                                500: '#0ea5e9',
                                600: '#0284c7',
                                900: '#0c4a6e',
                            }
                        }
                    }
                }
            }
        </script>
    </head>
    <body class="antialiased bg-gray-50 text-gray-800 font-sans">
        
        <!-- Navigation -->
        <nav class="bg-white shadow-sm fixed w-full z-10 top-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <span class="text-2xl font-bold text-brand-600 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            RankQuest
                        </span>
                    </div>
                    <div class="flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-brand-600 font-medium">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-gray-700 hover:text-brand-600 font-medium">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="bg-brand-600 text-white px-4 py-2 rounded-lg hover:bg-brand-500 transition shadow-md">Get Started</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <header class="pt-32 pb-20 lg:pt-48 lg:pb-32 bg-gradient-to-br from-brand-50 to-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-center">
                    <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                        <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-brand-100 text-brand-900 mb-4">
                            <span class="bg-brand-500 w-2 h-2 rounded-full mr-2"></span>
                            Gamified Learning Platform
                        </div>
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl lg:text-5xl xl:text-6xl">
                            <span class="block">Turn Learning into</span>
                            <span class="block text-brand-600">An Epic Quest</span>
                        </h1>
                        <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            Start your journey from <strong>Nursery</strong> rank and level up! Complete modules, earn badges, and collect certificates as you master new subjects.
                        </p>
                        <div class="mt-8 sm:max-w-lg sm:mx-auto sm:text-center lg:text-left lg:mx-0">
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-brand-600 hover:bg-brand-700 md:py-4 md:text-lg md:px-10 shadow-lg transform transition hover:-translate-y-1">
                                Start Your Quest
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="mt-12 relative sm:max-w-lg sm:mx-auto lg:mt-0 lg:max-w-none lg:mx-0 lg:col-span-6 lg:flex lg:items-center">
                        <div class="relative mx-auto w-full rounded-lg shadow-lg lg:max-w-md">
                            <div class="relative block w-full bg-white rounded-lg overflow-hidden">
                                <!-- Mockup of a Rank Card -->
                                <div class="p-8 bg-white border-2 border-brand-100 rounded-xl shadow-2xl transform rotate-3 hover:rotate-0 transition duration-300">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h3 class="text-2xl font-bold text-gray-800">Nursery Rank</h3>
                                            <p class="text-gray-500">Current Stage</p>
                                        </div>
                                        <div class="bg-yellow-100 p-3 rounded-full">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-500" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.699-3.181a1 1 0 011.827.954L16.25 7l2.229 4.177a1 1 0 01-1.827.954l-3.182-1.699-.57 3.954h1.323a1 1 0 010 2h-1.323l-.57 3.954 3.182 1.699a1 1 0 01-1.827.954L12.05 19l-3.954 1.582V22a1 1 0 01-2 0v-1.323l-3.954-1.582-1.699 3.181a1 1 0 01-1.827-.954L3.75 17l-2.229-4.177a1 1 0 011.827-.954l3.182 1.699.57-3.954H5.777a1 1 0 010-2h1.323l.57-3.954-3.182-1.699a1 1 0 011.827-.954L8.25 5l3.954-1.582V2a1 1 0 011-1z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                            <div class="flex items-center">
                                                <div class="bg-blue-100 p-2 rounded-md mr-3">
                                                    <span class="text-xl">🧮</span>
                                                </div>
                                                <span class="font-medium">Mathematics</span>
                                            </div>
                                            <span class="text-green-500 font-bold">Done ✓</span>
                                        </div>
                                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                            <div class="flex items-center">
                                                <div class="bg-green-100 p-2 rounded-md mr-3">
                                                    <span class="text-xl">🅰️</span>
                                                </div>
                                                <span class="font-medium">English</span>
                                            </div>
                                            <span class="text-gray-400 text-sm">In Progress</span>
                                        </div>
                                    </div>
                                    <div class="mt-6 pt-4 border-t border-gray-100">
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="bg-brand-600 h-2.5 rounded-full" style="width: 45%"></div>
                                        </div>
                                        <p class="text-xs text-right text-gray-500 mt-1">45% to next Rank</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Features Section -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2 class="text-base font-semibold text-brand-600 tracking-wide uppercase">How It Works</h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                        Your Path to Mastery
                    </p>
                </div>

                <div class="mt-16">
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                        <!-- Step 1 -->
                        <div class="relative p-6 bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition">
                            <div class="absolute -top-4 left-6 bg-brand-500 text-white w-8 h-8 flex items-center justify-center rounded-full font-bold shadow-lg">1</div>
                            <div class="h-12 w-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-4 text-2xl">
                                🚀
                            </div>
                            <h3 class="text-lg font-medium text-gray-900">Start at Nursery</h3>
                            <p class="mt-2 text-gray-500">
                                Begin your journey at the first rank. Access tailored modules designed for beginners.
                            </p>
                        </div>

                        <!-- Step 2 -->
                        <div class="relative p-6 bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition">
                            <div class="absolute -top-4 left-6 bg-brand-500 text-white w-8 h-8 flex items-center justify-center rounded-full font-bold shadow-lg">2</div>
                            <div class="h-12 w-12 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mb-4 text-2xl">
                                📚
                            </div>
                            <h3 class="text-lg font-medium text-gray-900">Complete Modules</h3>
                            <p class="mt-2 text-gray-500">
                                Watch videos, read lessons, and take quizzes to prove your knowledge in each subject.
                            </p>
                        </div>

                        <!-- Step 3 -->
                        <div class="relative p-6 bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition">
                            <div class="absolute -top-4 left-6 bg-brand-500 text-white w-8 h-8 flex items-center justify-center rounded-full font-bold shadow-lg">3</div>
                            <div class="h-12 w-12 bg-yellow-100 text-yellow-600 rounded-lg flex items-center justify-center mb-4 text-2xl">
                                🏆
                            </div>
                            <h3 class="text-lg font-medium text-gray-900">Earn Certificates</h3>
                            <p class="mt-2 text-gray-500">
                                Get certified for every subject you master and unlock new Ranks as you grow!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="bg-brand-600">
            <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8 lg:flex lg:items-center lg:justify-between">
                <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                    <span class="block">Ready to start learning?</span>
                    <span class="block text-brand-200">Join RankQuest today.</span>
                </h2>
                <div class="mt-8 flex lg:mt-0 lg:flex-shrink-0">
                    <div class="inline-flex rounded-md shadow">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-brand-600 bg-white hover:bg-brand-50">
                            Create Account
                        </a>
                    </div>
                    <div class="ml-3 inline-flex rounded-md shadow">
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-brand-700 hover:bg-brand-800">
                            Log In
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <span class="text-xl font-bold flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        RankQuest
                    </span>
                    <p class="text-gray-400 text-sm mt-1">Gamifying education for everyone.</p>
                </div>
                <div class="text-gray-400 text-sm">
                    &copy; {{ date('Y') }} RankQuest. All rights reserved.
                </div>
            </div>
        </footer>
    </body>
</html>
