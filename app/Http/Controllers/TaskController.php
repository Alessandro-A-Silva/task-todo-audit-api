<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
class TaskController extends Controller
{
    /**
     * Listar todas as tarefas.
     */
    public function index(): JsonResponse
    {
        // Traz as tarefas com o criador e responsável (Eager Loading)
        $tasks = Task::with(['creator', 'assignee'])->get();
        
        return response()->json($tasks);
    }

    /**
     * Criar uma nova tarefa.
     */
    public function store(Request $request): JsonResponse
    {
        // Validação simples (o ideal para o portfólio depois é usar Form Request)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        // Simula o usuário logado id=1 enquanto não criamos a autenticação real
        $validated['user_id'] = Auth::id() ?? 1; 

        // Ao executar o create, o TaskObserver intercepta e grava o log 'created' automaticamente
        $task = Task::create($validated);

        return response()->json([
            'message' => 'Tarefa criada com sucesso!',
            'data' => $task
        ], 201);
    }

    /**
     * Atualizar uma tarefa existente.
     */
    public function update(Request $request, Task $task): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,in_progress,completed',
            'priority' => 'sometimes|in:low,medium,high',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        // Ao executar o update, o TaskObserver intercepta, vê o que mudou e grava o log 'updated'
        $task->update($validated);

        return response()->json([
            'message' => 'Tarefa atualizada com sucesso!',
            'data' => $task
        ]);
    }
}