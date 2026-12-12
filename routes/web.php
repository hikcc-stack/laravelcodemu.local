<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;

Route::get('/', [PostController::class, 'show']);
Route::get('/show/{id}', [PostController::class, 'showResponse']);

Route::get('/post/{id}', [PostController::class, 'showId']);
Route::get('/user/{id}', [PostController::class, 'showUser'])->name('showUser');

Route::get('/show1', [PostController::class, 'show1']);
Route::get('/show2', [PostController::class, 'show2']);


Route::get('/form', [PostController::class, 'form']);
Route::post('/form', [PostController::class, 'result']);
Route::get('/success', [PostController::class, 'success']);

Route::get('/home', [HomeController::class, 'index']);


Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/createuser', [UserController::class, 'create']);
Route::post('/storeuser', [UserController::class, 'store']);

Route::get('blog/posts/all', [PostController::class, 'all'])
    ->name('blog');

Route::get('/post/create', [PostController::class, 'create']);

Route::get('/blog/post/{id}', [PostController::class, 'show3'])
    ->name('post');

Route::get('/post/{id}/delete', [PostController::class, 'destroy']);

Route::get('/register-form', [PostController::class, 'registerForm']);
Route::post('/register-form', [PostController::class, 'store']);
Route::get('/register-success', [PostController::class, 'uspeh'])->name('register.success');

//Route::get('/posts', [PostController::class, 'all'])->name('blog');
Route::get('/post/{id}/edit', [PostController::class, 'edit']);
Route::post('/post/{id}/update', [PostController::class, 'update']);

Route::get('/old-test', [PostController::class, 'oldForm']);
Route::post('/old-test', [PostController::class, 'oldStore']);
Route::get('/old-result', [PostController::class, 'oldResult']);

Route::redirect('/old-posts', '/posts');

Route::get('/session-test', [PostController::class, 'sessionTest']);

Route::get('/session/put', [PostController::class, 'sessionPut']);
Route::get('/session/get', [PostController::class, 'sessionGet']);
Route::get('/session/counter', [PostController::class, 'counter']);
Route::get('/session/default-test', [PostController::class, 'sessionDefault']);
Route::get('/session/forget', [PostController::class, 'sessionForget']);

Route::get('/session/set', [PostController::class, 'sessionSet']);
Route::get('/session/pull', [PostController::class, 'sessionPull']);
Route::get('/session/flush', [PostController::class, 'sessionFlush']);

Route::get('/session/all', [PostController::class, 'sessionAll']);
Route::get('/session/time', [PostController::class, 'sessionTime']);

Route::get('/session/array', [PostController::class, 'sessionArray']);
Route::get('/session/helper', [PostController::class, 'sessionHelper']);
Route::get('/cookie/set1', [PostController::class, 'setOneCookie']);
Route::get('/cookie/set2', [PostController::class, 'setTwoCookies']);

Route::get('/main', [MainController::class, 'get']);
Route::post('/main/post', [MainController::class, 'storePost'])->name('main.post.store');
Route::post('/main/user', [MainController::class, 'storeUser'])->name('main.user.store');
Route::get('/main/user/{id}/edit', [MainController::class, 'edit'])->name('main.user.edit');
Route::post('/main/user/{id}/update', [MainController::class, 'updateUser'])->name('main.user.update');;
Route::delete('/main/user/{id}/delete', [MainController::class, 'destroyUser'])->name('main.user.delete');

// 40 именованные маршруты
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{id}', [PostController::class, 'showId'])->name('posts.show');
//1
Route::get('/employees')->name('employees');
Route::get('/employees/{slug}')->name('employees.slug');
//2
Route::get('/about', [HomeController::class, 'about'])->name('about');
//41 helper
Route::get('/home', [HomeController::class, 'index'])->name('home');
// 42 проверка имени маршрута
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
//43
Route::get('/worker/{slug}', [PostController::class, 'showWorker'])->name('worker.show');


