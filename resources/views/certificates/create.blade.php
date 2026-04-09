{{-- @extends('layouts.app')
@section('content') --}}

<form method="POST" action="{{ route('certificates.store') }}">
@csrf

<input name="user_id" placeholder="User ID">
<input name="course_id" placeholder="Course ID">

<button>Save</button>
</form>

{{-- @endsection --}}