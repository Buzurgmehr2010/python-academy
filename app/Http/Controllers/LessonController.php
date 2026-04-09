<?php


namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::with('module')->paginate(10);
        return view('lessons.index', compact('lessons'));
    }

    public function create()
    {
        $modules = Module::all();
        return view('lessons.create', compact('modules'));
    }

    public function store(Request $request)
    {
        Lesson::create($request->validate([
            'module_id' => 'required',
            'title' => 'required',
            'content' => 'required'
        ]));

        return redirect()->route('lessons.index');
    }

    public function show(Lesson $lesson)
    {
        return view('lessons.show', compact('lesson'));
    }

    public function edit(Lesson $lesson)
    {
        $modules = Module::all();
        return view('lessons.edit', compact('lesson', 'modules'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $lesson->update($request->validate([
            'module_id' => 'required',
            'title' => 'required',
            'content' => 'required'
        ]));

        return redirect()->route('lessons.index');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return back();
    }
}