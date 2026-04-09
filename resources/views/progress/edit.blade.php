{{-- @extends('layouts.app')
@section('content') --}}

<form method="POST" action="{{ route('progress.update',$progress) }}">
@csrf @method('PUT')

<select name="completed">
<option value="0" @selected(!$progress->completed)>No</option>
<option value="1" @selected($progress->completed)>Yes</option>
</select>

<button>Update</button>
</form>

{{-- @endsection --}}