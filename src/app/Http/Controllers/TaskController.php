<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * READ - Exibe a lista de tarefas e o formulário de criação (index).
     */
    public function index()
    {
        // Pega todas as tarefas ordenadas por status de conclusão (pendente primeiro) e data de criação
        $tasks = Task::orderBy('is_completed')->orderBy('created_at', 'desc')->get();
        
        // Retorna a view 'tasks.index'
        return view('tasks.index', compact('tasks'));
    }

    /**
     * CREATE - Armazena uma nova tarefa no banco de dados (store).
     */
    public function store(Request $request)
    {
        // Validação básica dos dados
        $request->validate([
            'description' => 'required|max:255',
        ]);

        // Cria a tarefa usando a Model
        Task::create([
            'description' => $request->input('description'),
            'is_completed' => false,
        ]);

        // Redireciona para a lista com mensagem de sucesso
        return redirect()->route('tasks.index')->with('success', 'Tarefa criada com sucesso!');
    }

    /**
     * UPDATE - Atualiza o status de conclusão da tarefa (update).
     */
    public function update(Request $request, Task $task)
    {
        // Alternar o status de conclusão (toggle)
        if ($request->has('toggle_completed')) {
            $task->is_completed = !$task->is_completed;
        }
        
        // Salva a alteração
        $task->save();

        return redirect()->route('tasks.index')->with('success', 'Tarefa atualizada com sucesso!');
    }

    /**
     * DELETE - Remove uma tarefa específica (destroy).
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tarefa deletada com sucesso!');
    }
}