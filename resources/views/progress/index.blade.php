{{-- @extends('layouts.app')
@section('content') --}}

<h1>Progress</h1>

<a href="{{ route('progress.create') }}">Create</a>

@foreach($progress as $p)
<p>
User {{ $p->user_id }} → Lesson {{ $p->lesson_id }}
<a href="{{ route('progress.show',$p) }}">Show</a>
<a href="{{ route('progress.edit',$p) }}">Edit</a>
</p>
@endforeach

{{-- @endsection --}}