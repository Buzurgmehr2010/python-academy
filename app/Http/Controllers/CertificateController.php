<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::with(['user', 'course'])->latest()->paginate(10);

        return view('certificates.index', compact('certificates'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        $courses = Course::orderBy('title')->get();

        return view('certificates.create', compact('users', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $data['unique_id'] = (string) Str::uuid();

        Certificate::create($data);

        return redirect()->route('certificates.index');
    }

    public function show(Certificate $certificate)
    {
        $certificate->load(['user', 'course']);

        return view('certificates.show', compact('certificate'));
    }

    public function edit(Certificate $certificate)
    {
        $users = User::orderBy('name')->get();
        $courses = Course::orderBy('title')->get();

        return view('certificates.edit', compact('certificate', 'users', 'courses'));
    }

    public function update(Request $request, Certificate $certificate)
    {
        $certificate->update($request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'course_id' => ['required', 'exists:courses,id'],
        ]));

        return redirect()->route('certificates.index');
    }

    public function destroy(Certificate $certificate)
    {
        $certificate->delete();

        return redirect()->route('certificates.index');
    }
}
