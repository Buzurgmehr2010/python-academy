{{-- @extends('layouts.app')

@section('content') --}}
<form method="POST" action="{{ route('tasks.update',$task) }}">
@csrf @method('PUT')

<input name="title" value="{{ $task->title }}">
<textarea name="description">{{ $task->description }}</textarea>

<button>Update</button>
</form>
{{-- @endsection --}}