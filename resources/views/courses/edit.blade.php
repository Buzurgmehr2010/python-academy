{{-- @extends('layouts.app')

@section('content') --}}
<div class="container">
    <h1>Edit Course</h1>

    <form method="POST" action="{{ route('courses.update',$course) }}">
        @csrf @method('PUT')

        <input name="title" value="{{ $course->title }}" class="form-control mb-2">
        <textarea name="description" class="form-control mb-2">{{ $course->description }}</textarea>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
{{-- @endsection --}}