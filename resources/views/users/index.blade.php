<h1>Users</h1>

<a href="/users/create">Create</a>

@foreach($users as $user)
    <p>
        {{ $user->name }} - {{ $user->email }}

        <a href="/users/{{ $user->id }}">Show</a>
        <a href="/users/{{ $user->id }}/edit">Edit</a>

        <form action="/users/{{ $user->id }}" method="POST">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    </p>
@endforeach