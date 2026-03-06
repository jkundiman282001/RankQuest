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
                        },
                        dark: {
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'glow': '0 0 20px rgba(14, 165, 233, 0.3)',
                        'card': '0 10px 30px -5px rgba(0, 0, 0, 0.05)',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen font-sans text-slate-800">
    
    <!-- Background Decor -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-100 rounded-full blur-[100px] opacity-50 -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-purple-100 rounded-full blur-[100px] opacity-50 translate-y-1/3 -translate-x-1/3"></div>
    </div>

    <!-- Top Navigation -->
    <nav class="glass-card sticky top-4 z-50 mx-4 sm:mx-6 lg:mx-8 rounded-2xl shadow-sm mt-4">
        <div class="px-4 sm:px-6">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-4">
                    <a href="/dashboard" class="flex items-center gap-2 text-brand-600 hover:text-brand-700 transition group">
                        <div class="relative">
                            <div class="absolute inset-0 bg-brand-400 blur-sm rounded-full opacity-0 group-hover:opacity-50 transition-opacity"></div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 relative" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <span class="text-xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-brand-600 to-brand-800">RankQuest</span>
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    <a href="/profile" class="hidden sm:flex items-center gap-3 bg-white/50 px-3 py-1.5 rounded-full border border-gray-100 shadow-sm hover:bg-white hover:shadow-md transition-all group">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center text-white font-bold text-sm shadow-md group-hover:scale-105 transition-transform overflow-hidden">
                            @if(auth()->user()->profile_photo_path)
                                <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                            @else
                                {{ substr(auth()->user()->name, 0, 1) }}
                            @endif
                        </div>
                        <span class="text-sm font-semibold text-gray-700 group-hover:text-brand-600 transition-colors">{{ auth()->user()->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-gray-500 hover:text-red-600 transition-colors p-2 rounded-lg hover:bg-red-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="relative z-10 max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        <!-- Welcome Header -->
        <div class="mb-10 relative overflow-hidden rounded-3xl bg-dark-900 text-white shadow-2xl group">
            <div class="absolute inset-0 bg-gradient-to-r from-brand-600 to-purple-600 opacity-90"></div>
            <div class="absolute inset-0">
                <svg class="absolute right-0 bottom-0 h-full w-3/4 text-white/5 transform translate-x-1/4" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 100 C 20 0 50 0 100 100 Z" />
                </svg>
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            </div>
            
            <div class="relative px-8 py-12 sm:px-12 md:flex md:items-center md:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs font-semibold text-brand-100 mb-4">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        ONLINE
                    </div>
                    <h1 class="text-4xl font-extrabold sm:text-5xl tracking-tight mb-2">
                        Hello, {{ explode(' ', auth()->user()->name)[0] }}! <span class="animate-pulse inline-block">👋</span>
                    </h1>
                    <p class="text-brand-100 text-lg max-w-xl">
                        Your journey in <span class="font-bold text-white border-b-2 border-brand-300">{{ $currentRank ? $currentRank->name : 'Nursery' }}</span> continues. Ready to earn some XP?
                    </p>
                </div>
                <div class="mt-8 md:mt-0 flex gap-4">
                    <div class="text-center p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/10 hover:bg-white/20 transition-colors">
                        <div class="text-3xl mb-1">🔥</div>
                        <div class="text-2xl font-bold">{{ $stats['streak'] }}</div>
                        <div class="text-xs text-brand-200 font-bold uppercase tracking-wider">Day Streak</div>
                    </div>
                    <div class="text-center p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/10 hover:bg-white/20 transition-colors">
                        <div class="text-3xl mb-1">⚡</div>
                        <div class="text-2xl font-bold">{{ $stats['xp'] }}</div>
                        <div class="text-xs text-brand-200 font-bold uppercase tracking-wider">Total XP</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left Column: Status Card (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Rank Card -->
                <div class="glass-card rounded-3xl shadow-card overflow-hidden relative group">
                    <div class="absolute top-0 inset-x-0 h-32 bg-gradient-to-b from-brand-50 to-transparent"></div>
                    
                    <div class="relative p-8 text-center">
                        <div class="relative inline-block mb-4 animate-float">
                            <div class="absolute inset-0 bg-yellow-400 blur-xl opacity-20 rounded-full"></div>
                            <div class="h-28 w-28 bg-white rounded-full mx-auto flex items-center justify-center text-5xl shadow-lg border-4 border-white relative z-10">
                                🏆
                            </div>
                            <div class="absolute -bottom-3 left-1/2 transform -translate-x-1/2 bg-dark-900 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg border-2 border-white z-20">
                                LVL {{ $currentRank ? $currentRank->sequence : 1 }}
                            </div>
                        </div>
                        
                        <h2 class="text-2xl font-extrabold text-slate-900">{{ $currentRank ? $currentRank->name : 'No Rank' }}</h2>
                        <p class="text-slate-500 font-medium">Current Stage</p>
                        
                        <div class="mt-8">
                            <div class="flex justify-between text-xs font-bold text-slate-400 mb-2 uppercase tracking-wide">
                                <span>Level Progress</span>
                                <span class="text-brand-600">{{ $rankProgress }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-3 mb-6 overflow-hidden shadow-inner">
                                <div class="bg-gradient-to-r from-brand-500 to-purple-500 h-3 rounded-full relative" style="width: {{ $rankProgress }}%">
                                    <div class="absolute inset-0 bg-white/20 w-full h-full" style="background-image: linear-gradient(45deg,rgba(255,255,255,.15) 25%,transparent 25%,transparent 50%,rgba(255,255,255,.15) 50%,rgba(255,255,255,.15) 75%,transparent 75%,transparent); background-size: 1rem 1rem;"></div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100">
                                    <span class="block text-xs text-slate-500 font-semibold uppercase">Modules</span>
                                    <span class="block text-xl font-bold text-slate-900">{{ $completedModules }}/{{ $totalModules }}</span>
                                </div>
                                <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100">
                                    <span class="block text-xs text-slate-500 font-semibold uppercase">Certificates</span>
                                    <span class="block text-xl font-bold text-slate-900">{{ auth()->user()->completedSubjects()->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Badges -->
                <div class="glass-card rounded-3xl shadow-card p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-bold text-slate-900 text-lg">Collection</h3>
                        <a href="#" class="text-xs font-bold text-brand-600 hover:text-brand-700 uppercase tracking-wide bg-brand-50 px-3 py-1 rounded-full">View All</a>
                    </div>
                    <div class="grid grid-cols-4 gap-3">
                        @if($currentRank && $currentRank->badge_image)
                            <div class="aspect-square bg-gradient-to-br from-yellow-50 to-orange-50 rounded-2xl flex items-center justify-center text-3xl border border-yellow-100 shadow-sm hover:shadow-md transition-all hover:-translate-y-1 cursor-help group" title="{{ $currentRank->name }}">
                                <span class="group-hover:scale-110 transition-transform">🏆</span>
                            </div>
                        @endif
                        <!-- Placeholders -->
                        @for($i = 0; $i < 3; $i++)
                            <div class="aspect-square bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 flex items-center justify-center opacity-50">
                                <div class="w-3 h-3 rounded-full bg-slate-200"></div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Right Column: Learning Path (8 cols) -->
            <div class="lg:col-span-8 space-y-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-6 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-600 text-white shadow-lg shadow-brand-500/30 text-xl">🗺️</span>
                        Your Learning Path
                    </h2>
                    
                    @if($subjects->count() > 0)
                        <div class="space-y-6">
                            @foreach($subjects as $subject)
                                <div class="glass-card rounded-3xl shadow-card overflow-hidden hover:shadow-xl transition-all duration-300 border-0 ring-1 ring-slate-900/5 cursor-pointer group" onclick="window.location='{{ route('subjects.show', $subject->id) }}'">
                                    <!-- Subject Header -->
                                    <div class="p-6 sm:p-8 border-b border-slate-100 flex items-start gap-6 bg-gradient-to-r from-white to-slate-50 group-hover:bg-slate-50 transition-colors">
                                        <div class="h-16 w-16 rounded-2xl bg-white flex items-center justify-center text-3xl shadow-md ring-1 ring-slate-900/5 group-hover:scale-110 transition-transform duration-300">
                                            @if(str_contains(strtolower($subject->name), 'math')) 🧮 
                                            @elseif(str_contains(strtolower($subject->name), 'english')) 🅰️ 
                                            @else 📚 
                                            @endif
                                        </div>
                                        <div class="flex-1 pt-1">
                                            <div class="flex justify-between items-start mb-2">
                                                <h3 class="text-xl font-bold text-slate-900 group-hover:text-brand-600 transition-colors">{{ $subject->name }}</h3>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                                    IN PROGRESS
                                                </span>
                                            </div>
                                            <p class="text-slate-500 leading-relaxed">{{ $subject->description }}</p>
                                            
                                            <!-- Subject Progress -->
                                            <div class="mt-4 flex items-center gap-3">
                                                <div class="flex-1 bg-slate-200 rounded-full h-2">
                                                    <div class="bg-green-500 h-2 rounded-full" style="width: {{ $subject->progress }}%"></div>
                                                </div>
                                                <span class="text-xs font-bold text-slate-500">{{ $subject->progress }}%</span>
                                            </div>
                                        </div>
                                        <div class="self-center">
                                            <svg class="w-6 h-6 text-slate-300 group-hover:text-brand-500 group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </div>
                                    </div>

                                    <!-- Action Footer -->
                                    <div class="bg-slate-50 p-4 text-center border-t border-slate-100 group-hover:bg-brand-50/50 transition-colors">
                                        <span class="inline-flex items-center gap-2 text-sm font-bold text-brand-600 hover:text-brand-700 transition-colors uppercase tracking-wide">
                                            <span>Continue Learning</span>
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="glass-card rounded-3xl shadow-card p-12 text-center border border-dashed border-slate-300">
                            <div class="mx-auto h-24 w-24 bg-slate-100 rounded-full flex items-center justify-center text-4xl mb-6 shadow-inner">
                                😴
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">No Quests Available</h3>
                            <p class="text-slate-500 max-w-sm mx-auto">It looks like there are no subjects for your current rank yet. Check back later!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
