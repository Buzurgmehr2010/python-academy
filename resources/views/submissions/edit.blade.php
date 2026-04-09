{{-- @extends('layouts.app')
@section('content') --}}

<form method="POST" action="{{ route('submissions.update',$submission) }}">
@csrf @method('PUT')

<select name="task_id">
@foreach($tasks as $task)
<option value="{{ $task->id }}" @selected($task->id==$submission->task_id)>
{{ $task->title }}
</option>
@endforeach
</select>

<textarea name="code">{{ $submission->code }}</textarea>

<select name="status">
<option @selected($submission->status=='pending')>pending</option>
<option @selected($submission->status=='accepted')>accepted</option>
<option @selected($submission->status=='error')>error</option>
</select>

<button>Update</button>
</form>
{{-- @endsection --}}