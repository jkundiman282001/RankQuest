<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - RankQuest</title>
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
                    <a href="/profile" class="hidden sm:flex items-center gap-3 bg-white px-3 py-1.5 rounded-full border border-brand-200 shadow-md transition-all group ring-2 ring-brand-100">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center text-white font-bold text-sm shadow-md overflow-hidden">
                            @if(auth()->user()->profile_photo_path)
                                <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                            @else
                                {{ substr(auth()->user()->name, 0, 1) }}
                            @endif
                        </div>
                        <span class="text-sm font-bold text-brand-700">{{ auth()->user()->name }}</span>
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
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left Column: User Card -->
            <div class="lg:col-span-4 space-y-6">
                <div class="glass-card rounded-3xl shadow-card overflow-hidden p-8 text-center">
                    <div class="relative inline-block mb-4 group">
                        <div class="h-32 w-32 rounded-full bg-gradient-to-br from-brand-400 to-purple-500 p-1 mx-auto shadow-lg overflow-hidden relative">
                            @if($user->profile_photo_path)
                                <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}" class="h-full w-full rounded-full object-cover">
                            @else
                                <div class="h-full w-full rounded-full bg-white flex items-center justify-center text-5xl font-bold text-slate-800">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                            
                            <!-- Upload Overlay -->
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer" onclick="document.getElementById('photo-upload').click()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                        </div>
                        
                        <form id="photo-form" action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data" class="hidden">
                            @csrf
                            <input type="file" id="photo-upload" name="photo" accept="image/*" onchange="document.getElementById('photo-form').submit()">
                        </form>

                        @if($currentRank)
                            <div class="absolute bottom-0 right-0 bg-yellow-400 text-white p-2 rounded-full border-4 border-white shadow-md" title="{{ $currentRank->name }}">
                                🏆
                            </div>
                        @endif
                    </div>
                    
                    <h1 class="text-2xl font-bold text-slate-900">{{ $user->name }}</h1>
                    <p class="text-slate-500">{{ $user->email }}</p>
                    <div class="mt-2 inline-flex items-center px-3 py-1 rounded-full bg-slate-100 text-xs font-semibold text-slate-600">
                        Joined {{ $user->created_at->format('M Y') }}
                    </div>

                    <div class="mt-8 border-t border-slate-100 pt-6">
                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div>
                                <div class="text-xl font-bold text-brand-600">{{ $user->completedModules->count() }}</div>
                                <div class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Modules</div>
                            </div>
                            <div>
                                <div class="text-xl font-bold text-purple-600">{{ $user->completedSubjects->count() }}</div>
                                <div class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Certs</div>
                            </div>
                            <div>
                                <div class="text-xl font-bold text-yellow-500">{{ $user->ranks->count() }}</div>
                                <div class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Ranks</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Current Rank Status -->
                <div class="glass-card rounded-3xl shadow-card p-6 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-brand-100 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 opacity-50"></div>
                    <h3 class="font-bold text-slate-900 text-lg mb-4 relative z-10">Current Rank</h3>
                    <div class="flex items-center gap-4 relative z-10">
                        <div class="h-16 w-16 bg-yellow-50 rounded-2xl flex items-center justify-center text-3xl border border-yellow-100 shadow-sm">
                            🏆
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-lg">{{ $currentRank ? $currentRank->name : 'Novice' }}</h4>
                            <p class="text-sm text-slate-500">Level {{ $currentRank ? $currentRank->sequence : 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Stats & Activity -->
            <div class="lg:col-span-8 space-y-8">
                
                <!-- Stats Overview -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="glass-card p-6 rounded-3xl shadow-card hover:translate-y-[-2px] transition-transform">
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-12 rounded-xl bg-blue-100 flex items-center justify-center text-2xl text-blue-600">
                                ⚡
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-500">Total XP</p>
                                <p class="text-2xl font-bold text-slate-900">{{ $user->completedModules->count() * 50 }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="glass-card p-6 rounded-3xl shadow-card hover:translate-y-[-2px] transition-transform">
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-12 rounded-xl bg-orange-100 flex items-center justify-center text-2xl text-orange-600">
                                🔥
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-500">Day Streak</p>
                                <p class="text-2xl font-bold text-slate-900">3</p>
                            </div>
                        </div>
                    </div>
                    <div class="glass-card p-6 rounded-3xl shadow-card hover:translate-y-[-2px] transition-transform">
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-12 rounded-xl bg-green-100 flex items-center justify-center text-2xl text-green-600">
                                🎯
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-500">Accuracy</p>
                                <p class="text-2xl font-bold text-slate-900">92%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="glass-card rounded-3xl shadow-card overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-900 text-lg">Recent Activity</h3>
                    </div>
                    <div class="divide-y divide-slate-50">
                        @if($user->completedModules->count() > 0)
                            @foreach($user->completedModules->sortByDesc('pivot.created_at')->take(5) as $module)
                                <div class="p-4 sm:px-6 hover:bg-slate-50 transition-colors flex items-center gap-4">
                                    <div class="h-10 w-10 rounded-full bg-brand-50 flex items-center justify-center text-brand-600">
                                        ✓
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-bold text-slate-900">{{ $module->title }}</p>
                                        <p class="text-xs text-slate-500">Completed {{ $module->pivot->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="text-sm font-bold text-green-600">+50 XP</span>
                                </div>
                            @endforeach
                        @else
                            <div class="p-8 text-center">
                                <p class="text-slate-500">No recent activity yet. Start a module!</p>
                                <a href="/dashboard" class="mt-4 inline-block text-sm font-bold text-brand-600 hover:text-brand-700">Go to Dashboard &rarr;</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
