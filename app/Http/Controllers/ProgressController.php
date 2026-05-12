<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Progress;
use App\Models\User;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function index()
    {
        $progress = Progress::with(['user', 'lesson'])->latest()->paginate(10);

        return view('progress.index', compact('progress'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        $lessons = Lesson::orderBy('title')->get();

        return view('progress.create', compact('users', 'lessons'));
    }

    public function store(Request $request)
    {
        Progress::create($request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'lesson_id' => ['required', 'exists:lessons,id'],
            'completed' => ['required', 'boolean'],
        ]));

        return redirect()->route('progress.index');
    }

    public function show(Progress $progress)
    {
        $progress->load(['user', 'lesson']);

        return view('progress.show', compact('progress'));
    }

    public function edit(Progress $progress)
    {
        $users = User::orderBy('name')->get();
        $lessons = Lesson::orderBy('title')->get();

        return view('progress.edit', compact('progress', 'users', 'lessons'));
    }

    public function update(Request $request, Progress $progress)
    {
        $progress->update($request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'lesson_id' => ['required', 'exists:lessons,id'],
            'completed' => ['required', 'boolean'],
        ]));

        return redirect()->route('progress.index');
    }

    public function destroy(Progress $progress)
    {
        $progress->delete();

        return redirect()->route('progress.index');
    }
}
