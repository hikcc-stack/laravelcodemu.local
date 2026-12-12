<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Worker;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;


class MainController extends Controller
{

    public function get(Request $request)
    {
        //28
        $value = $request->cookie('name');

        // 2 счетчик обновлений страницы
        $count = $request->cookie('page_counter', 0) + 1;

        // 29 Добавление куки в очередь в Laravel
        Cookie::queue('name', 'value', 10);
        Cookie::queue('name', 'value', 20);
        Cookie::queue('name', 'value', 30);

        // 30 удаление куки
        Cookie::queue(Cookie::forget('name'));

        //32 практика
        //1
        if ($request->has('lang') && in_array($request->query('lang'), ['en', 'ru'])) {
            $locale = $request->query('lang');
            Cookie::queue('locale', $locale, 60 * 24 * 30);
        } else {
            $locale = $request->cookie('locale', 'ru');
        }
        App::setLocale($locale);
        //2 и 3
        if ($request->has('reset_theme')) {
            Cookie::queue(Cookie::forget('theme'));
            $theme = 'light';
        } elseif ($request->has('theme') && in_array($request->query('theme'), ['light', 'dark'])) {
            $theme = $request->query('theme');
            Cookie::queue('theme', $theme, 60 * 24 * 30);
        } else {
            $theme = $request->cookie('theme', 'light');
        }
        $posts = Post::all();
        $users =User::all();

        // метод session
        $request->session()->flash('status', 'Done');
        // отдельный редирект
        // return redirect('/main')
        session()->flash('status', 'Done');

        $url =route('home');

        //42 проверка имени маршрута
        /*
        if (Route::has('contact')){
            dump(route('contact'));
        }
        */
        $contactUrl = Route::has('contact') ? route('contact') : null;
        //43
        $workers = Worker::all();
        //44
        $url1 = url('/posts');
        $url2 = url('/workers');

        //47
        $current = url()->current();
        $fullUrl = url()->full();
        //48
        $previous = url()->previous();

        // 49

        if (Route::has('home')) {
            $homeUrl = route('home');
        }

        //31 Куки, представления и заголовки в Laravel
        return response()
            ->view('main', compact(
                'homeUrl',
                'previous',
                'fullUrl',
                'current',
                'url2',
                'url1',
                'workers',
                'contactUrl',
                'url',
                'users',
                'posts',
                'value',
                'count',
                'locale',
                'theme'))
            ->cookie('page_counter', $count, 60)
            ->header('Content-Type', 'text/html');
    }
    public function storePost(Request $request){
        $post = new Post();
        $post->title = $request->input('title');
        $post->description = $request->input('description');
        $post->user_id = $request->input('user_id');
        $post->save();
        return redirect('/main')
            ->with('status', 'пост сохранен')
            ->with('type', 'success');
    }
    public function storeUser(Request $request){
        $user = new User();
        $user->name = $request->input('name');
        $user->email= $request->input('email');
        $user->password = Hash::make($request->input('password'));
        $user->save();
        return redirect('/main')
            ->with('status', 'юзер сохранен')
            ->with('type', 'success');
    }
    public function updateUser(Request $request,$id){
        $user = User::findOrFail($id);
        $user->name  = $request->input('name');
        $user->email = $request->input('email');
        $user->save();
        return redirect('/main')
            ->with('status', "внесены изменения")
            ->with('type', 'info');

    }
    public function destroyUser( $id){
        $user = User::findOrFail($id);
        $user->delete();
        return redirect('/main')
            ->with('status', "пользователь удален")
            ->with('type', 'danger');
    }
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }






}
