<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    private function checkAuth()
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }
    }

    public function dashboard()
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $tasks = Task::where('user_id', session('user_id'))->get();

        return view('dashboard', compact('tasks'));
    }

    public function addTask(Request $request)
    {
        Task::create([
            'user_id' => session('user_id'),
            'task' => $request->task
        ]);

        return redirect('/dashboard');
    }

    public function editTask($id)
    {
        $task = Task::where('id', $id)
                    ->where('user_id', session('user_id'))
                    ->firstOrFail();

        return view('edit', compact('task'));
    }

    public function updateTask(Request $request, $id)
    {
        $task = Task::where('id', $id)
                    ->where('user_id', session('user_id'))
                    ->firstOrFail();

        $task->update([
            'task' => $request->task
        ]);

        return redirect('/dashboard');
    }

    public function deleteTask($id)
    {
        Task::where('id', $id)
            ->where('user_id', session('user_id'))
            ->delete();

        return redirect('/dashboard');
    }
}