<h1>Create</h1>

<form action="/users" method="POST">
    @csrf

    <input name="name" placeholder="Name">
    <input name="email" placeholder="Email">
    <input name="password" placeholder="Password">

    <button>Save</button>
</form>