<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Course;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::with('course')->paginate(10);
        return view('modules.index', compact('modules'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('modules.create', compact('courses'));
    }

    public function store(Request $request)
    {
        Module::create($request->validate([
            'course_id' => 'required',
            'title' => 'required'
        ]));

        return redirect()->route('modules.index');
    }

    public function show(Module $module)
    {
        return view('modules.show', compact('module'));
    }

    public function edit(Module $module)
    {
        $courses = Course::all();
        return view('modules.edit', compact('module', 'courses'));
    }

    public function update(Request $request, Module $module)
    {
        $module->update($request->validate([
            'course_id' => 'required',
            'title' => 'required'
        ]));

        return redirect()->route('modules.index');
    }

    public function destroy(Module $module)
    {
        $module->delete();
        return back();
    }
}