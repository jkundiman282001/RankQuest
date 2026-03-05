<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - RankQuest</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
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
<body class="bg-gray-50 min-h-screen font-sans">
    
    <!-- Top Navigation -->
    <nav class="bg-white shadow-sm">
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
                    <span class="text-gray-700">Welcome, {{ auth()->user()->name }}!</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-red-600 font-medium text-sm">Log Out</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="md:flex md:items-center md:justify-between mb-8">
            <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                    My Learning Dashboard
                </h2>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Current Rank -->
            <div class="lg:col-span-1">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-brand-500 rounded-md p-3">
                                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        Current Rank
                                    </dt>
                                    <dd>
                                        <div class="text-lg font-medium text-gray-900">
                                            {{ $currentRank ? $currentRank->name : 'No Rank' }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-5 py-3">
                        <div class="text-sm">
                            <span class="font-medium text-brand-700 hover:text-brand-900">
                                Keep going to level up!
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Achievements / Badges Placeholder -->
                <div class="mt-8 bg-white overflow-hidden shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">My Badges</h3>
                        <div class="mt-4 grid grid-cols-3 gap-4">
                            @if($currentRank && $currentRank->badge_image)
                                <div class="text-center">
                                    <div class="h-16 w-16 bg-yellow-100 rounded-full mx-auto flex items-center justify-center text-2xl border-2 border-yellow-300">
                                        🏆
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">{{ $currentRank->name }}</p>
                                </div>
                            @else
                                <p class="text-sm text-gray-500 col-span-3">Complete your first rank to earn a badge!</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Subjects & Modules -->
            <div class="lg:col-span-2 space-y-8">
                @if($subjects->count() > 0)
                    @foreach($subjects as $subject)
                        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                                <div>
                                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                                        {{ $subject->name }}
                                    </h3>
                                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                        {{ $subject->description }}
                                    </p>
                                </div>
                                <div class="h-10 w-10 bg-blue-50 rounded-full flex items-center justify-center text-xl">
                                    📚
                                </div>
                            </div>
                            <div class="border-t border-gray-200">
                                <ul role="list" class="divide-y divide-gray-200">
                                    @foreach($subject->modules as $module)
                                        <li>
                                            <a href="#" class="block hover:bg-gray-50">
                                                <div class="px-4 py-4 sm:px-6">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            <div class="flex-shrink-0 mr-3">
                                                                @if($module->type == 'video')
                                                                    <span class="text-red-500">🎥</span>
                                                                @elseif($module->type == 'quiz')
                                                                    <span class="text-purple-500">❓</span>
                                                                @else
                                                                    <span class="text-gray-500">📄</span>
                                                                @endif
                                                            </div>
                                                            <p class="text-sm font-medium text-brand-600 truncate">
                                                                {{ $module->title }}
                                                            </p>
                                                        </div>
                                                        <div class="ml-2 flex-shrink-0 flex">
                                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                                Start
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="bg-white shadow sm:rounded-lg p-6 text-center">
                        <p class="text-gray-500">No subjects available for your current rank.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
