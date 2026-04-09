{{-- @extends('layouts.app')

@section('content') --}}
<div class="container">
    <h1>Create Course</h1>

    <form method="POST" action="{{ route('courses.store') }}">
        @csrf

        <input name="title" class="form-control mb-2" placeholder="Title">
        <textarea name="description" class="form-control mb-2"></textarea>

        <button class="btn btn-success">Save</button>
    </form>
</div>
{{-- @endsection --}}