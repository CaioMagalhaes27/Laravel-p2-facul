<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Categorias</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background-color: #f7f7f7; }
        .container { max-width: 900px; margin: auto; background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { border-bottom: 2px solid #3490dc; padding-bottom: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .btn-primary { padding: 10px 15px; background-color: #3490dc; color: white; border: none; border-radius: 4px; text-decoration: none; cursor: pointer; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #e9ecef; }
        .actions-col { width: 200px; text-align: center; }
        .btn-edit { background-color: #f6993f; margin-right: 5px; }
        .btn-delete { background-color: #e3342f; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏷️ Lista de Categorias</h1>
            <a href="{{ route('categories.create') }}" class="btn-primary">Criar Nova Categoria</a>
        </div>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th class="actions-col">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td><strong>{{ $category->nome }}</strong></td>
                        <td>{{ $category->descricao ?? 'N/A' }}</td>
                        <td class="actions-col">
                            <a href="{{ route('categories.edit', $category) }}" class="btn-primary btn-edit">Editar</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;" onsubmit="return confirm('Tem certeza que deseja excluir esta categoria?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-primary btn-delete">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #888;">Nenhuma categoria encontrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>