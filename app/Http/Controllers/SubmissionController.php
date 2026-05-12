<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function index()
    {
        $submissions = Submission::with(['task', 'user'])->latest()->paginate(10);

        return view('submissions.index', compact('submissions'));
    }

    public function create()
    {
        $tasks = Task::orderBy('title')->get();
        $users = User::orderBy('name')->get();

        return view('submissions.create', compact('tasks', 'users'));
    }

    public function store(Request $request)
    {
        Submission::create($request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'task_id' => ['required', 'exists:tasks,id'],
            'code' => ['required', 'string'],
            'status' => ['required', 'in:pending,accepted,error'],
        ]));

        return redirect()->route('submissions.index');
    }

    public function show(Submission $submission)
    {
        $submission->load(['task', 'user']);

        return view('submissions.show', compact('submission'));
    }

    public function edit(Submission $submission)
    {
        $tasks = Task::orderBy('title')->get();
        $users = User::orderBy('name')->get();

        return view('submissions.edit', compact('submission', 'tasks', 'users'));
    }

    public function update(Request $request, Submission $submission)
    {
        $submission->update($request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'task_id' => ['required', 'exists:tasks,id'],
            'code' => ['required', 'string'],
            'status' => ['required', 'in:pending,accepted,error'],
        ]));

        return redirect()->route('submissions.index');
    }

    public function destroy(Submission $submission)
    {
        $submission->delete();

        return redirect()->route('submissions.index');
    }
}
