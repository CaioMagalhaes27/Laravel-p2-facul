<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * READ: Exibe uma lista de todas as categorias.
     */
    public function index()
    {
        // Obtém todas as categorias ordenadas pelo nome
        $categories = Category::orderBy('nome')->get();
        // Retorna a view 'categories.index'
        return view('categories.index', compact('categories'));
    }

    /**
     * CREATE: Exibe o formulário para criar uma nova categoria.
     */
    public function create()
    {
        // Retorna a view 'categories.create'
        return view('categories.create');
    }

    /**
     * CREATE: Armazena uma nova categoria no banco de dados.
     */
    public function store(Request $request)
    {
        // Validação dos dados
        $request->validate([
            'nome' => 'required|string|max:100|unique:categories,nome',
            'descricao' => 'nullable|string',
        ]);

        // Cria a categoria
        Category::create($request->all());

        // Redireciona para a lista com mensagem de sucesso
        return redirect()->route('categories.index')->with('success', 'Categoria criada com sucesso!');
    }

    // O método show() não é necessário para este CRUD

    /**
     * EDIT: Exibe o formulário para editar uma categoria específica.
     */
    public function edit(Category $category)
    {
        // Retorna a view 'categories.edit' e passa a categoria
        return view('categories.edit', compact('category'));
    }

    /**
     * EDIT/UPDATE: Atualiza a categoria especificada no banco de dados.
     */
    public function update(Request $request, Category $category)
    {
        // Validação dos dados (ignora o próprio nome da categoria no unique check)
        $request->validate([
            'nome' => 'required|string|max:100|unique:categories,nome,' . $category->id,
            'descricao' => 'nullable|string',
        ]);

        // Atualiza a categoria
        $category->update($request->all());

        // Redireciona para a lista com mensagem de sucesso
        return redirect()->route('categories.index')->with('success', 'Categoria atualizada com sucesso!');
    }

    /**
     * DELETE: Remove uma categoria específica do banco de dados.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Categoria excluída com sucesso!');
    }
}