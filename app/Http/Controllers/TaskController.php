<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('lesson')->latest()->paginate(10);

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $lessons = Lesson::orderBy('title')->get();

        return view('tasks.create', compact('lessons'));
    }

    public function store(Request $request)
    {
        Task::create($request->validate([
            'lesson_id' => ['required', 'exists:lessons,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
        ]));

        return redirect()->route('tasks.index');
    }

    public function show(Task $task)
    {
        $task->load('lesson');

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $lessons = Lesson::orderBy('title')->get();

        return view('tasks.edit', compact('task', 'lessons'));
    }

    public function update(Request $request, Task $task)
    {
        $task->update($request->validate([
            'lesson_id' => ['required', 'exists:lessons,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
        ]));

        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index');
    }
}
