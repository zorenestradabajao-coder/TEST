<h2>Edit Task</h2>

<form method="POST" action="/update-task/{{ $task->id }}">
    @csrf

    <input type="text" name="task" value="{{ $task->task }}">

    <button>Update</button>
</form>