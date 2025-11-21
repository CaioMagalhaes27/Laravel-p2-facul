<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoria</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background-color: #f7f7f7; }
        .container { max-width: 600px; margin: auto; background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { border-bottom: 2px solid #f6993f; padding-bottom: 10px; margin-bottom: 20px; }
        form div { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { padding: 10px 15px; background-color: #38c172; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px; }
        .btn-back { padding: 10px 15px; background-color: #6c757d; color: white; border: none; border-radius: 4px; text-decoration: none; }
        .error { color: #e3342f; font-size: 0.9em; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Editar Categoria: {{ $category->nome }}</h1>

        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT') <div>
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="{{ old('nome', $category->nome) }}" required>
                @error('nome')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="descricao">Descrição (Opcional):</label>
                <textarea id="descricao" name="descricao" rows="4">{{ old('descricao', $category->descricao) }}</textarea>
                @error('descricao')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-save">Atualizar Categoria</button>
            <a href="{{ route('categories.index') }}" class="btn-back">Voltar</a>
        </form>
    </div>
</body>
</html>