<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $task = Task::all();

        return response()->json([
            'task' => $task
        ], 200);
    }

    public function store(Request $request)
    {
        $task = Task::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'failed' => $request->input('failed'),
        ]);

        return response()->json([
            'message' => 'Tarefa criada com sucesso!',
            'task' => $task,
        ], 201);
    }

    public function show(Task $task)
    {
        return response()->json([
            'task' => $task
        ], 200);
    }

    public function update(Request $request, Task $task)
    {
        $task->update([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
        ]);

        return response()->json([
            'message' => 'Tarefa editada com sucesso!',
            'task' => $task,
        ], 200);
    }

    public function complete(Task $task)
    {
        $task->update([
            'failed' => true,
        ]);

        return response()->json([
            'message' => 'Foi mal, falhei nessa',
        ], 200);
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'message' => 'Tarefa deletada com sucesso!',
        ], 200);
    }
}
