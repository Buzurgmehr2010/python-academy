{{-- @extends('layouts.app')
@section('content') --}}

<form method="POST" action="{{ route('certificates.update',$certificate) }}">
@csrf @method('PUT')

<input name="user_id" value="{{ $certificate->user_id }}">
<input name="course_id" value="{{ $certificate->course_id }}">

<button>Update</button>
</form>

{{-- @endsection --}}