<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject->name }} - RankQuest</title>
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
    </style>
</head>
<body class="bg-slate-50 min-h-screen font-sans text-slate-800">
    
    <!-- Background Decor -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-100 rounded-full blur-[100px] opacity-50 -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-purple-100 rounded-full blur-[100px] opacity-50 translate-y-1/3 -translate-x-1/3"></div>
    </div>

    <!-- Top Navigation -->
    <nav class="glass-card sticky top-4 z-50 mx-4 sm:mx-6 lg:mx-8 rounded-2xl shadow-sm mt-4 mb-8">
        <div class="px-4 sm:px-6">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-4">
                    <a href="/dashboard" class="flex items-center gap-2 text-slate-500 hover:text-brand-600 transition group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span class="font-bold">Back to Dashboard</span>
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    <a href="/profile" class="hidden sm:flex items-center gap-3 bg-white/50 px-3 py-1.5 rounded-full border border-gray-100 shadow-sm hover:bg-white hover:shadow-md transition-all group">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center text-white font-bold text-sm shadow-md overflow-hidden">
                            @if(auth()->user()->profile_photo_path)
                                <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                            @else
                                {{ substr(auth()->user()->name, 0, 1) }}
                            @endif
                        </div>
                        <span class="text-sm font-semibold text-gray-700 group-hover:text-brand-600 transition-colors">{{ auth()->user()->name }}</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        
        <!-- Subject Header -->
        <div class="glass-card rounded-3xl shadow-card overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-brand-600 to-purple-600 p-8 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative z-10 flex items-start gap-6">
                    <div class="h-20 w-20 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-4xl shadow-inner border border-white/30">
                        @if(str_contains(strtolower($subject->name), 'math')) 🧮 
                        @elseif(str_contains(strtolower($subject->name), 'english')) 🅰️ 
                        @else 📚 
                        @endif
                    </div>
                    <div class="flex-1">
                        <h1 class="text-3xl font-extrabold mb-2">{{ $subject->name }}</h1>
                        <p class="text-brand-100 text-lg">{{ $subject->description }}</p>
                        
                        <div class="mt-6">
                            <div class="flex justify-between text-xs font-bold text-brand-100 mb-2 uppercase tracking-wide">
                                <span>Progress</span>
                                <span>{{ $progress }}% Completed</span>
                            </div>
                            <div class="w-full bg-black/20 rounded-full h-3 overflow-hidden backdrop-blur-sm">
                                <div class="bg-white h-3 rounded-full relative transition-all duration-1000" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modules List -->
        <div class="space-y-6">
            <h2 class="text-xl font-bold text-slate-900 px-2">Modules</h2>
            
            @forelse($subject->modules as $module)
                <div class="glass-card rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden group">
                    <div class="p-6">
                        <div class="flex items-start gap-5">
                            <!-- Icon -->
                            <div class="flex-shrink-0 mt-1">
                                @php
                                    $isCompleted = auth()->user()->completedModules->contains($module->id);
                                @endphp
                                
                                @if($isCompleted)
                                    <div class="h-12 w-12 rounded-xl bg-green-100 flex items-center justify-center text-green-600 shadow-sm">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                @elseif($module->type == 'video')
                                    <div class="h-12 w-12 rounded-xl bg-red-50 flex items-center justify-center text-red-500 shadow-sm group-hover:bg-red-100 transition-colors">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </div>
                                @elseif($module->type == 'quiz')
                                    <div class="h-12 w-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-500 shadow-sm group-hover:bg-purple-100 transition-colors">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </div>
                                @else
                                    <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-500 shadow-sm group-hover:bg-blue-100 transition-colors">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-600 transition-colors">{{ $module->title }}</h3>
                                        <div class="flex items-center gap-3 mt-1 text-xs text-slate-500 font-medium">
                                            <span class="uppercase tracking-wider bg-slate-100 px-2 py-0.5 rounded">{{ ucfirst($module->type) }}</span>
                                            <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                            <span class="text-brand-600">+50 XP</span>
                                        </div>
                                    </div>
                                    
                                    @if($isCompleted)
                                        <span class="text-xs font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full border border-green-100">COMPLETED</span>
                                    @else
                                        <form method="POST" action="{{ route('modules.complete', $module->id) }}">
                                            @csrf
                                            <button type="submit" class="text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 px-4 py-2 rounded-lg transition-colors shadow-sm shadow-brand-500/30">
                                                Mark Complete
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <!-- Content Area -->
                                <div class="mt-4 pt-4 border-t border-slate-50">
                                    @if($module->type == 'video' && $module->content)
                                        <div class="rounded-xl overflow-hidden shadow-sm bg-black">
                                            <video controls class="w-full aspect-video">
                                                <source src="{{ asset('storage/' . $module->content) }}" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        </div>
                                    @elseif($module->type == 'text')
                                        <div class="prose prose-slate prose-sm max-w-none bg-slate-50 p-4 rounded-xl border border-slate-100">
                                            {{ $module->content }}
                                        </div>
                                    @elseif($module->type == 'quiz')
                                        <div class="bg-purple-50 p-4 rounded-xl border border-purple-100 flex items-center gap-3 text-purple-700">
                                            <span class="text-xl">📝</span>
                                            <span class="font-medium">Quiz content available in full view ({{ $module->content }})</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-white rounded-3xl border border-dashed border-slate-300">
                    <div class="text-4xl mb-4">📭</div>
                    <h3 class="text-lg font-bold text-slate-900">No modules yet</h3>
                    <p class="text-slate-500">Check back later for new content!</p>
                </div>
            @endforelse
        </div>

    </div>
</body>
</html>
