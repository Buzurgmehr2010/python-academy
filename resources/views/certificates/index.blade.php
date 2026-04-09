{{-- @extends('layouts.app')
@section('content') --}}

<h1>Certificates</h1>

<a href="{{ route('certificates.create') }}">Create</a>

@foreach($certificates as $c)
<p>
Certificate {{ $c->id }}
<a href="{{ route('certificates.show',$c) }}">Show</a>
<a href="{{ route('certificates.edit',$c) }}">Edit</a>
</p>
@endforeach

{{-- @endsection --}}