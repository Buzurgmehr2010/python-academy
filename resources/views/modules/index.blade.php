{{-- @extends('layouts.app')

@section('content') --}}
<h1>Modules</h1>

<a href="{{ route('modules.create') }}">Create</a>

@foreach($modules as $module)
<p>
{{ $module->title }} ({{ $module->course->title }})
<a href="{{ route('modules.show',$module) }}">Show</a>
<a href="{{ route('modules.edit',$module) }}">Edit</a>
</p>
@endforeach
{{-- @endsection --}}