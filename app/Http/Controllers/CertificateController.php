<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::paginate(10);
        return view('certificates.index', compact('certificates'));
    }

    public function create()
    {
        return view('certificates.create');
    }

    public function store(Request $request)
    {
        Certificate::create($request->validate([
            'user_id' => 'required',
            'course_id' => 'required'
        ]));

        return redirect()->route('certificates.index');
    }

    public function show(Certificate $certificate)
    {
        return view('certificates.show', compact('certificate'));
    }

    public function edit(Certificate $certificate)
    {
        return view('certificates.edit', compact('certificate'));
    }

    public function update(Request $request, Certificate $certificate)
    {
        $certificate->update($request->validate([
            'user_id' => 'required',
            'course_id' => 'required'
        ]));

        return redirect()->route('certificates.index');
    }

    public function destroy(Certificate $certificate)
    {
        $certificate->delete();
        return back();
    }
}