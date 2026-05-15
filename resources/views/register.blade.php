<h2>Register</h2>

<form method="POST" action="/register-user">
    @csrf
    <input type="text" name="username" required>
    <input type="password" name="password" required>
    <button>Register</button>
</form>

<a href="/login">Login</a>