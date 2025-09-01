<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\ControllerArticle;
use App\Http\Controllers\ControllerHome;
use App\Http\Controllers\PostController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [ControllerHome::class, 'index']);
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/create', [PostController::class, 'create']);
Route::get('/posts/{post}/', [PostController::class, 'show']);


Route::get('/prueba', function(){

        //Creando registro

        $post = new Post();
        $post->title = 'Mi títuLo 5';
        $post->content = 'Mi contenido 5';
        $post->categoria = 'Mi categoria 5';

        $post->save();
    
    // $post = Post::find(1);

    /*
        Actualizando registros
        
        $post = Post::where('content','Mi contenido 2')
                ->first();
        $post->categoria = 'Desarrollo web';
        $post->save();
    */

    //$post = Post::All();

    /*
        Listar registros

        where = Filtros
        select = Determinar columnas
        orderBy = ordenar cualquier columna
        take = cantidad de registros
    
        $post = Post::orderBy('title', 'desc')
                    ->select('id','title','content')
                    ->take(2)
                    ->get();
    */
    /*
        Eliminar registros
        $post = Post::find(1);
        $post->delete();
    */
    return $post;
});


Route::get('/articulos/{id}', [ControllerArticle::class, 'show']);
