{{-- @extends('layouts.app')
@section('content') --}}

<h1>Certificate #{{ $certificate->id }}</h1>

<p>User: {{ $certificate->user_id }}</p>
<p>Course: {{ $certificate->course_id }}</p>

{{-- @endsection --}}