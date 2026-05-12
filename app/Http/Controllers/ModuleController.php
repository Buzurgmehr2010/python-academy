<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::query()
            ->with('course')
            ->withCount('lessons')
            ->orderBy('course_id')
            ->orderBy('title')
            ->paginate(12);

        $courseOverview = Course::query()
            ->withCount(['modules', 'lessons'])
            ->with([
                'modules' => function ($query) {
                    $query->withCount('lessons')->orderBy('title');
                },
            ])
            ->orderBy('title')
            ->get();

        return view('modules.index', compact('modules', 'courseOverview'));
    }

    public function create()
    {
        $courses = Course::orderBy('title')->get();
        $selectedCourseId = request()->integer('course_id');

        return view('modules.create', compact('courses', 'selectedCourseId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'redirect_course_id' => ['nullable', 'integer', 'exists:courses,id'],
        ]);

        $module = Module::create([
            'course_id' => $data['course_id'],
            'title' => $data['title'],
        ]);

        if (! empty($data['redirect_course_id']) && (int) $data['redirect_course_id'] === (int) $module->course_id) {
            return redirect()->route('courses.show', $module->course_id);
        }

        return redirect()->route('modules.index');
    }

    public function show(Module $module)
    {
        $module
            ->loadCount('lessons')
            ->load([
                'course',
                'lessons' => function ($query) {
                    $query->orderBy('id');
                },
            ]);

        return view('modules.show', compact('module'));
    }

    public function edit(Module $module)
    {
        $courses = Course::orderBy('title')->get();

        return view('modules.edit', compact('module', 'courses'));
    }

    public function update(Request $request, Module $module)
    {
        $module->update($request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
        ]));

        return redirect()->route('modules.index');
    }

    public function destroy(Module $module)
    {
        $module->delete();

        return redirect()->route('modules.index');
    }
}
