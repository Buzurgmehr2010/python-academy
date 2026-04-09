{{-- @extends('layouts.app')
@section('content') --}}

<h1>Progress</h1>

<p>User: {{ $progress->user_id }}</p>
<p>Lesson: {{ $progress->lesson_id }}</p>
<p>Status: {{ $progress->completed }}</p>

{{-- @endsection --}}