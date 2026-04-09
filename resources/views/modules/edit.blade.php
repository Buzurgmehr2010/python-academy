{{-- @extends('layouts.app')

@section('content') --}}
<h1>Edit Module</h1>

<form method="POST" action="{{ route('modules.update',$module) }}">
@csrf @method('PUT')

<select name="course_id">
@foreach($courses as $course)
<option value="{{ $course->id }}" @selected($course->id==$module->course_id)>
{{ $course->title }}
</option>
@endforeach
</select>

<input name="title" value="{{ $module->title }}">

<button>Update</button>
</form>
{{-- @endsection --}}