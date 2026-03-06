<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Subject;
use App\Models\Module;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function showSubject(Subject $subject)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        
        $subject->load(['modules' => function($query) {
            $query->orderBy('order');
        }]);

        // Calculate progress for this subject
        $totalModules = $subject->modules->count();
        $completedCount = $user->completedModules()
            ->whereIn('module_id', $subject->modules->pluck('id'))
            ->count();
        
        $progress = $totalModules > 0 
            ? round(($completedCount / $totalModules) * 100) 
            : 0;

        return view('subject', compact('user', 'subject', 'progress'));
    }

    public function updateProfilePhoto(Request $request)
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:1024'], // 1MB Max
        ]);

        /** @var \App\Models\User $user */
        $user = auth()->user();

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            $path = $request->file('photo')->store('profile-photos', 'public');
            $user->update(['profile_photo_path' => $path]);
        }

        return back()->with('success', 'Profile photo updated successfully.');
    }

    private function getStats(User $user)
    {
        $xp = $user->completedModules->count() * 50;

        // Calculate Streak
        $streak = 0;
        $progress = $user->completedModules()
            ->select('user_progress.created_at')
            ->orderBy('user_progress.created_at', 'desc')
            ->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->created_at)->format('Y-m-d');
            });

        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        if ($progress->has($today->format('Y-m-d'))) {
            $streak++;
            $checkDate = $yesterday;
        } elseif ($progress->has($yesterday->format('Y-m-d'))) {
            $checkDate = $yesterday;
        } else {
            $checkDate = null; // Streak broken
        }

        if ($checkDate) {
            while ($progress->has($checkDate->format('Y-m-d'))) {
                $streak++;
                $checkDate->subDay();
            }
        }
        
        // If streak started today (1) but not yesterday, check backwards loop handles logic correctly?
        // Actually simpler:
        // Get unique dates
        // Loop backwards from today
        // If today exists, count++
        // If yesterday exists, count++
        // Continue until break
        
        // Revised Logic:
        $dates = $user->completedModules()
            ->orderBy('user_progress.created_at', 'desc')
            ->get()
            ->pluck('pivot.created_at')
            ->map(function($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->unique()
            ->values();

        $streak = 0;
        if ($dates->isEmpty()) {
            return ['xp' => 0, 'streak' => 0, 'accuracy' => 100];
        }

        $currentCheck = Carbon::today();
        
        // Check if user did something today
        if ($dates->contains($currentCheck->format('Y-m-d'))) {
            $streak++;
            $currentCheck->subDay();
        } elseif ($dates->contains($currentCheck->copy()->subDay()->format('Y-m-d'))) {
             // Allow streak to continue if they missed today but did yesterday (standard streak logic often counts "current active streak")
             // But strict streak requires today or yesterday. If neither, 0.
             $currentCheck->subDay();
        } else {
            return ['xp' => $xp, 'streak' => 0, 'accuracy' => 100];
        }

        // Count backwards
        while ($dates->contains($currentCheck->format('Y-m-d'))) {
            $streak++;
            $currentCheck->subDay();
        }

        return [
            'xp' => $xp,
            'streak' => $streak,
            'accuracy' => 100 // Placeholder for now
        ];
    }

    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $user->load('ranks', 'completedSubjects', 'completedModules');

        $currentRank = $user->ranks->sortByDesc('sequence')->first();
        
        // Fallback rank logic
        if (!$currentRank) {
            $nursery = \App\Models\Rank::where('name', 'Nursery')->first();
            if ($nursery) {
                $user->ranks()->attach($nursery->id);
                $currentRank = $nursery;
            }
        }
        
        $subjects = $currentRank ? $currentRank->subjects()->with('modules')->get() : collect();

        // Calculate Progress
        $totalModules = 0;
        $completedModules = 0;
        
        foreach ($subjects as $subject) {
            $subjectModulesCount = $subject->modules->count();
            $totalModules += $subjectModulesCount;
            
            $completedCount = $user->completedModules()
                ->whereIn('module_id', $subject->modules->pluck('id'))
                ->count();
            $completedModules += $completedCount;
            
            $subject->progress = $subjectModulesCount > 0 
                ? round(($completedCount / $subjectModulesCount) * 100) 
                : 0;
        }

        $rankProgress = $totalModules > 0 
            ? round(($completedModules / $totalModules) * 100) 
            : 0;

        $stats = $this->getStats($user);
        
        return view('dashboard', compact('user', 'currentRank', 'subjects', 'rankProgress', 'completedModules', 'totalModules', 'stats'));
    }

    public function profile()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $user->load('ranks', 'completedSubjects', 'completedModules');

        $currentRank = $user->ranks->sortByDesc('sequence')->first();
        $stats = $this->getStats($user);
        
        return view('profile', compact('user', 'currentRank', 'stats'));
    }

    public function completeModule(Request $request, $moduleId)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $module = Module::findOrFail($moduleId);

        if (!$user->completedModules()->where('module_id', $moduleId)->exists()) {
            $user->completedModules()->attach($moduleId, ['created_at' => now(), 'updated_at' => now()]);
            
            // Check if subject is complete
            $subject = $module->subject;
            if ($subject) {
                $totalInSubject = $subject->modules()->count();
                $completedInSubject = $user->completedModules()
                    ->whereIn('module_id', $subject->modules()->pluck('id'))
                    ->count();
                
                if ($completedInSubject >= $totalInSubject) {
                    // Award Subject Certificate if not already
                    if (!$user->completedSubjects()->where('subject_id', $subject->id)->exists()) {
                        $user->completedSubjects()->attach($subject->id);
                    }
                }
            }
        }

        return redirect()->back()->with('success', 'Module completed! +50 XP');
    }
}
