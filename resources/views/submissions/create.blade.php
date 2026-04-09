{{-- @extends('layouts.app')
@section('content') --}}

<form method="POST" action="{{ route('submissions.store') }}">
@csrf

<select name="task_id">
@foreach($tasks as $task)
<option value="{{ $task->id }}">{{ $task->title }}</option>
@endforeach
</select>

<textarea name="code"></textarea>

<select name="status">
<option>pending</option>
<option>accepted</option>
<option>error</option>
</select>

<button>Save</button>
</form>
{{-- @endsection --}}