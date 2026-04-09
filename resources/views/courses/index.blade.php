{{-- @extends('layouts.app')

@section('content') --}}
<div class="container">
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn btn-primary mb-3">Create</a>

    <table class="table" border=1>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Actions</th>
        </tr>

        @foreach($courses as $course)
        <tr>
            <td>{{ $course->id }}</td>
            <td>{{ $course->title }}</td>
            <td>
                <a href="{{ route('courses.show',$course) }}">Show</a>
                <a href="{{ route('courses.edit',$course) }}">Edit</a>

                <form method="POST" action="{{ route('courses.destroy',$course) }}">
                    @csrf @method('DELETE')
                    <button>Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
{{-- @endsection --}}