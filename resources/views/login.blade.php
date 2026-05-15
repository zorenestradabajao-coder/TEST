<h2>Login</h2>

<form method="POST" action="/login-user">
    @csrf
    <input type="text" name="username" required>
    <input type="password" name="password" required>
    <button>Login</button>
</form>

<a href="/register">Register</a>