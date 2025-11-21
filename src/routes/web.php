<?php

use App\Http\Controllers\CategoryController; // Importa o novo Controller
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aqui é onde você pode registrar rotas web para sua aplicação.
| Estes routes são carregados pelo RouteServiceProvider e recebem o grupo
| de middleware "web".
|
*/

// Mapeia todas as rotas do CRUD para o CategoryController (index, store, edit, update, destroy)
Route::resource('categories', CategoryController::class);

// Rota padrão ('/')
Route::get('/', function () {
    // Redireciona a rota base para a lista de categorias
    return redirect()->route('categories.index');
});