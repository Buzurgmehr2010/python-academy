{{-- @extends('layouts.app')
@section('content') --}}

<form method="POST" action="{{ route('progress.store') }}">
@csrf

<input name="user_id" placeholder="User ID">
<input name="lesson_id" placeholder="Lesson ID">

<select name="completed">
<option value="0">No</option>
<option value="1">Yes</option>
</select>

<button>Save</button>
</form>

{{-- @endsection --}}