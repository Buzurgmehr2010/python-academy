<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::query()
            ->withCount(['modules', 'lessons'])
            ->with([
                'modules' => function ($query) {
                    $query->withCount('lessons')->orderBy('title');
                },
            ])
            ->orderBy('title')
            ->paginate(10);

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Course::create($data);

        return redirect()->route('courses.index');
    }

    public function show(Course $course)
    {
        $course
            ->loadCount(['modules', 'lessons'])
            ->load([
                'modules' => function ($query) {
                    $query->withCount('lessons')->orderBy('title');
                },
            ]);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $course->update($request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]));

        return redirect()->route('courses.index');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index');
    }
}
