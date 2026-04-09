<h1>Edit</h1>

<form action="/users/{{ $user->id }}" method="POST">
    @csrf
    @method('PUT')

    <input name="name" value="{{ $user->name }}">
    <input name="email" value="{{ $user->email }}">
    <input name="password" placeholder="New password">

    <button>Update</button>
</form>