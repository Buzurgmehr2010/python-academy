{{-- @extends('layouts.app')

@section('content') --}}
<form method="POST" action="{{ route('lessons.store') }}">
@csrf

<select name="module_id">
@foreach($modules as $module)
<option value="{{ $module->id }}">{{ $module->title }}</option>
@endforeach
</select>

<input name="title">
<textarea name="content"></textarea>

<button>Save</button>
</form>
{{-- @endsection --}}