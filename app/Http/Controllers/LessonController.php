<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::with('module')->latest()->paginate(10);

        return view('lessons.index', compact('lessons'));
    }

    public function create()
    {
        $modules = Module::orderBy('title')->get();
        
        return view('lessons.create', compact('modules'));
    }

    public function store(Request $request)
    {
        Lesson::create($request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
        ]));

        return redirect()->route('lessons.index');
    }

    public function show(Lesson $lesson)
    {
        $lesson->load('module');

        return view('lessons.show', compact('lesson'));
    }

    public function edit(Lesson $lesson)
    {
        $modules = Module::orderBy('title')->get();

        return view('lessons.edit', compact('lesson', 'modules'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $lesson->update($request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
        ]));

        return redirect()->route('lessons.index');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        return redirect()->route('lessons.index');
    }
}
