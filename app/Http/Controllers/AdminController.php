<?php

namespace App\Http\Controllers;

use App\Models\Rank;
use App\Models\Subject;
use App\Models\Module;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $ranks = Rank::with('subjects.modules')->orderBy('sequence')->get();
        return view('admin.dashboard', compact('ranks'));
    }

    public function storeRank(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sequence' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        Rank::create($request->all());

        return back()->with('success', 'Rank created successfully!');
    }

    public function storeSubject(Request $request)
    {
        $request->validate([
            'rank_id' => 'required|exists:ranks,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Subject::create($request->all());

        return back()->with('success', 'Subject created successfully!');
    }

    public function storeModule(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,text,quiz',
            'content' => 'required_if:type,text,quiz|nullable|string',
            'video_file' => 'required_if:type,video|nullable|file|mimetypes:video/mp4,video/webm,video/ogg|max:102400', // 100MB
            'order' => 'required|integer',
        ]);

        $data = $request->all();

        // Handle video upload
        if ($request->type === 'video' && $request->hasFile('video_file')) {
            $path = $request->file('video_file')->store('module-videos', 'public');
            $data['content'] = $path; // Store path in content column
        }

        Module::create($data);

        return back()->with('success', 'Module created successfully!');
    }
}
