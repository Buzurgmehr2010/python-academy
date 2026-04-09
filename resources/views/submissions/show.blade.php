{{-- @extends('layouts.app')
@section('content') --}}

<h1>Submission #{{ $submission->id }}</h1>

<p>Status: {{ $submission->status }}</p>

<pre>{{ $submission->code }}</pre>

{{-- @endsection --}}