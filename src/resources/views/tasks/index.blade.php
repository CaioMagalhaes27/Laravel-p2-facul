<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>CRUD de Tarefas</title>
        <style>
            body { font-family: sans-serif; margin: 20px; }
            .container { max-width: 800px; margin: auto; }
            .header { border-bottom: 1px solid #ccc; padding-bottom: 10px; margin-bottom: 20px; }
            .task-list { list-style: none; padding: 0; }
            .task-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px dotted #eee; }
            .completed { text-decoration: line-through; color: #888; }
            form { display: inline; margin-left: 10px; }
            input[type="text"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 60%; }
            button { padding: 8px 15px; background-color: #3490dc; color: white; border: none; border-radius: 4px; cursor: pointer; }
            .delete-btn { background-color: #e3342f; }
            .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1 class="header">📋 Gerenciador Simples de Tarefas (CRUD)</h1>

            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <div style="margin-bottom: 30px;">
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <input type="text" name="description" placeholder="Nova tarefa..." required>
                    <button type="submit">Adicionar Tarefa</button>
                    @error('description')
                        <p style="color: red; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </form>
            </div>

            <h2 style="border-bottom: 1px solid #eee; padding-bottom: 5px;">Tarefas Pendentes / Concluídas</h2>
            <ul class="task-list">
                @forelse ($tasks as $task)
                    <li class="task-item">
                        <span class="{{ $task->is_completed ? 'completed' : '' }}">
                            {{ $task->description }}
                        </span>

                        <div>
                            <form action="{{ route('tasks.update', $task) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="toggle_completed" value="1">
                                <button type="submit" style="background-color: {{ $task->is_completed ? '#38c172' : '#f6993f' }};">
                                    {{ $task->is_completed ? 'Desfazer' : 'Concluir' }}
                                </button>
                            </form>

                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja deletar esta tarefa?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Deletar</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li style="color: #888; text-align: center; padding: 20px;">Nenhuma tarefa encontrada.</li>
                @endforelse
            </ul>
        </div>
    </body>
</html>