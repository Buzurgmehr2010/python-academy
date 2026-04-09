{{-- @extends('layouts.app')
@section('content') --}}
<h1>Submissions</h1>

<a href="{{ route('submissions.create') }}">Create</a>

@foreach($submissions as $s)
<p>
#{{ $s->id }} - {{ $s->status }}
<a href="{{ route('submissions.show',$s) }}">Show</a>
<a href="{{ route('submissions.edit',$s) }}">Edit</a>
</p>
@endforeach
{{-- @endsection --}}