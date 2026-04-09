{{-- @extends('layouts.app')

@section('content') --}}
<h1>Create Module</h1>

<form method="POST" action="{{ route('modules.store') }}">
@csrf

<select name="course_id">
@foreach($courses as $course)
<option value="{{ $course->id }}">{{ $course->title }}</option>
@endforeach
</select>

<input name="title">

<button>Save</button>
</form>
{{-- @endsection --}}