{{-- @extends('layouts.app')

@section('content') --}}
<form method="POST" action="{{ route('lessons.update',$lesson) }}">
@csrf @method('PUT')

<input name="title" value="{{ $lesson->title }}">
<textarea name="content">{{ $lesson->content }}</textarea>

<button>Update</button>
</form>
{{-- @endsection --}}