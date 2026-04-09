{{-- @extends('layouts.app')

@section('content') --}}
<form method="POST" action="{{ route('tasks.store') }}">
@csrf

<input name="title">
<textarea name="description"></textarea><br>

<select name="difficulty">
<option>easy</option>
<option>medium</option>
<option>hard</option>
</select><br>

<button>Save</button>
</form>
{{-- @endsection --}}