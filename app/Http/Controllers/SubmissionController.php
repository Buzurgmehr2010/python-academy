<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Task;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function index()
    {
        $submissions = Submission::with('task')->paginate(10);
        return view('submissions.index', compact('submissions'));
    }

    public function create()
    {
        $tasks = Task::all();
        return view('submissions.create', compact('tasks'));
    }

    public function store(Request $request)
    {
        Submission::create($request->validate([
            'task_id' => 'required',
            'code' => 'required',
            'status' => 'required'
        ]));

        return redirect()->route('submissions.index');
    }

    public function show(Submission $submission)
    {
        return view('submissions.show', compact('submission'));
    }

    public function edit(Submission $submission)
    {
        $tasks = Task::all();
        return view('submissions.edit', compact('submission','tasks'));
    }

    public function update(Request $request, Submission $submission)
    {
        $submission->update($request->validate([
            'task_id' => 'required',
            'code' => 'required',
            'status' => 'required'
        ]));

        return redirect()->route('submissions.index');
    }

    public function destroy(Submission $submission)
    {
        $submission->delete();
        return back();
    }
}