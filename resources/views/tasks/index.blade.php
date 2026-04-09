{{-- @extends('layouts.app')

@section('content') --}}
<h1>Tasks</h1>
<a href="{{ route('tasks.create') }}">Create</a>
@foreach($tasks as $task)
<p>
{{ $task->title }} ({{ $task->difficulty }})
<a href="{{ route('tasks.show',$task) }}">Show</a>
<a href="{{ route('tasks.edit',$task) }}">Edit</a>
</p>
@endforeach
{{-- @endsection --}}