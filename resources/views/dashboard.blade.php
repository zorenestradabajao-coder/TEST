<link rel="stylesheet" href="{{ asset('css/todo.css') }}">

<h2>Todo Dashboard</h2>

<a href=""/logout"">Logout</a>

<form action="/add-task" method="POST">
    @csrf
    <input type="text" name="task" required>
    <button>Add</button>
</form>

<ul>
@foreach($tasks as $task)
<li>
    {{ $task->task }}

    <a href="/edit-task/{{ $task->id }}">✏️</a>
    <a href="/delete-task/{{ $task->id }}">❌</a>
</li>
@endforeach
</ul>