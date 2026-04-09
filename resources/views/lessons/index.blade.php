{{-- @extends('layouts.app')

@section('content') --}}
<h1>Lessons</h1>

<a href="{{ route('lessons.create') }}">Create</a>

@foreach($lessons as $lesson)
<p>
{{ $lesson->title }}
<a href="{{ route('lessons.show',$lesson) }}">Show</a>
<a href="{{ route('lessons.edit',$lesson) }}">Edit</a>
</p>
@endforeach
{{-- @endsection --}}