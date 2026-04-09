<?php

namespace App\Http\Controllers;

use App\Models\Progress;
use App\Models\Lesson;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function index()
    {
        $progress = Progress::paginate(10);
        return view('progress.index', compact('progress'));
    }

    public function create()
    {
        return view('progress.create');
    }

    public function store(Request $request)
    {
        Progress::create($request->validate([
            'user_id' => 'required',
            'lesson_id' => 'required',
            'completed' => 'required'
        ]));

        return redirect()->route('progress.index');
    }

    public function show(Progress $progress)
    {
        return view('progress.show', compact('progress'));
    }

    public function edit(Progress $progress)
    {
        return view('progress.edit', compact('progress'));
    }

    public function update(Request $request, Progress $progress)
    {
        $progress->update($request->validate([
            'completed' => 'required'
        ]));

        return redirect()->route('progress.index');
    }

    public function destroy(Progress $progress)
    {
        $progress->delete();
        return back();
    }
}