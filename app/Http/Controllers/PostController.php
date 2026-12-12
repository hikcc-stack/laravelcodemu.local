<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Worker;
class PostController extends Controller
{
    //поиск поста по id
    // Введение в объект ответа Response в Laravel
    public function show()
    {
        $post = Post::first();
        return view('post', ['post' => $post]);
        //return view('post');
        //return 'text';

    }
    public function showResponse($id){

        if($id == 1){
            return new Response('page not found', 404);
        } elseif ($id == 2){
            //1
            return new Response('page', 201);
        } elseif ($id == 3) {
            //2
            return new Response('page not found', 404);
        } elseif ($id == 4) {
            //Вспомогательная функция для ответа в Laravel
            return response('text', 200);
        } elseif ($id == 5) {
            return response('page not found', 404);
        } elseif ($id == 6) {
            //1
            return response('text', 404);
        } elseif($id == 7) {
            //2
            return response('created', 201);
        } elseif($id == 8) {
            //Заголовки ответа в Laravel
            return response('text', 200)
                ->header('Content-Type', 'text/plain');
        } elseif($id == 9) {
            return response('text', 200)->withHeaders([
                'Content-Type' => 'text/plain',
                'X-Header-One' => 'value',
                'X-Header-Two' => 'value',
            ]);
        } elseif($id == 10) {
            // 1
            return response('text', 200)->header('Content-Type', 'text/plain');
        } elseif($id == 11) {
            //2
            return response('text1', 200)
                ->header('Content-Type', 'text/plain')
                ->header('X-Header-One', 'value');
        } elseif($id == 12) {
            //3
            return response('text2', 200)->withHeaders([
                'Content-Type' => 'text/plain',
                'X-Header-Two' => 'value',
            ]);
        } elseif($id == 13) {
            //Отдача представления в качестве отклика в Laravel
            return response()
                ->view('post')
                ->header('Content-Type', 'text/html');
        } elseif($id == 14) {
            return response()
                ->view('post')
                ->header('Content-Type', 'text/plain');
        } elseif($id == 15) {
            //JSON-ответ в Laravel
            return response()->json([
                'title' => 'title',
                'ok' => true,
            ]);
        } elseif($id == 16) {
            return response()->json([
                'message' => 'created',
            ], 201);
        } elseif($id == 17) {
            //1
            return response()->json([
                'title' => 'Capitan',
                'ok' => true,
            ]);
        } elseif($id == 18) {
            //2
            return response()->json([
                'message' => 'SUCCESS',
            ], 201);
        } elseif($id == 19) {
            //Редирект на именованные маршруты в Laravel
            return redirect()->route('blog');
        } elseif($id == 20) {
            return to_route('blog');
        }

    }
    public function index()
    {
        //3
        $posts = User::all();
        return response()->json($posts);
    }
    public function showId($id)
    {
        //Метод findOrFail в Laravel
        //$post = Post::findOrFail($id);
        $post = Post::find($id);
        //Функция abort в Laravel
        if(!$post){
            abort(403, 'Доступ закрыт');
        }
        return view('post', ['post' => $post]);
    }
    public function showUser($id){
        //$user = User::findOrFail($id);
        $user = User::find($id);
        if(!$user){
            abort(404, 'User not found');
        }
        return view('user', ['user' => $user]);
    }
    public function showWorker($slug)
    {
        $worker = Worker::where('slug', $slug)->first();
        if (!$worker) {
            abort(404, 'worker not found');
        }
        return view('worker', ['worker' => $worker]);
    }


    //Введение в редиректы в Laravel

    public function show1()
    {
        //return redirect('/show2');
        return redirect()->action([HomeController::class, 'index']);
    }

    public function show2()
    {
        return 'show2';
    }

    // задание с формой
    public function form()
    {
        return view('form');
    }
    public function result(Request $request)
    {
        $num = $request->input('num');
        if ($num >= 1 && $num <= 10) {
            return redirect()->route('success');
        }
        return 'Число должно быть от 1 до 10';
    }
    public function success()
    {
        return 'Успех!Вы ввели число от 1 до 10.';
    }

    public function all()
    {
        $posts = Post::all();
        return view('post.all', ['posts' => $posts]);
    }

    public function create()
    {
        // return redirect()->route('post', ['id' => 1]);
        //return to_route('post', ['id' => 1]);
        //45
        //return to_route('posts.index');
        //return to_route('posts.show', ['id' => 1]);
    }

    public function show3($id)
    {
        $post = Post::findOrFail($id);
        return view('post.show', ['post' => $post]);
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return back(); // перенаправит обратно на /blog/posts/all
    }

    public function registerForm()
    {
        return view('form.register');
    }

    public function store(Request $request)
    {
        if (!$request->filled('email')) {
            return back()->withInput();
        }
        return to_route('register.success')
            ->with('email', $request->input('email'));
    }

    public function uspeh()
    {
        return view('form.success');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);

        return view('post.edit', ['post' => $post]);
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        if (!$request->filled('title')) {
            return back()->withInput();
        }
        $post->title = $request->input('title');
        $post->description = $request->input('description');
        $post->save();
        return redirect('/posts');
    }

    public function oldForm()
    {
        return view('post.old_form');
    }
    public function oldStore(Request $request)
    {
        return redirect('/old-result')->withInput();
    }
    public function oldResult(Request $request)
    {
        $title = $request->old('title');
        $email = old('email'); // второй способ через хелпер
        dump($title, $email);
        return  $title . ' (' . $email . ')';
    }

    public function sessionTest(Request $request)
    {
        $session = $request->session();
        dump($session);
    }

    public function sessionPut(Request $request)
    {
        $request->session()->put('user_name', 'Анна');
    }

    public function sessionGet(Request $request)
    {
        $name = $request->session()->get('user_name');
    }

    public function counter(Request $request)
    {
        $count = $request->session()->get('counter', 0) + 1;
        $request->session()->put('counter', $count);
        return view('counter', ['count' => $count]);
    }

    public function sessionDefault(Request $request)
    {
        //  обновлений страницы (начинается с 1)
        $counter = $request->session()->get('page_counter', 1);
        $request->session()->put('page_counter', $counter + 1);
        // время первого захода (анонимная функция сработает только 1 раз)
        $firstVisit = $request->session()->get('first_visit', function () use ($request) {
            $time = date('H:i:s');
            $request->session()->put('first_visit', $time);
            return $time;
        });
        return view('session_default', [
            'counter'    => $counter,
            'firstVisit' => $firstVisit,
        ]);
    }

    public function sessionForget(Request $request)
    {
        $request->session()->forget('page_counter');
    }
    public function sessionSet(Request $request)
    {
        $request->session()->put('secret_msg', 'Привет из сессии!');
    }

    public function sessionPull(Request $request)
    {
        $message = $request->session()->pull('secret_message', 'Переменная уже удалена или не была задана');
        return view('session_pull', ['message' => $message]);
    }

    public function sessionFlush(Request $request)
    {
        $request->session()->flush();
    }
    public function sessionAll(Request $request)
    {
        $request->session()->put('user', 'Иван');
        $request->session()->put('role', 'admin');
        $request->session()->put('city', 'Томск');
        $data = $request->session()->all();
        dump($data);
    }

    public function sessionTime(Request $request)
    {
        if ($request->session()->has('time')) {
            return 'Сохранённое время из сессии: ' . $request->session()->get('time');
        } else {
            $request->session()->put('time', date('H:i:s'));
        }
    }

    public function sessionArray(Request $request)
    {
        // 1
        $request->session()->put('numbers', [10, 20, 30]);
        // 2
        $request->session()->push('numbers', 40);
        // проверка
        $numbers = $request->session()->get('numbers');
        dump($numbers);
    }
    public function sessionHelper()
    {
        // 1
        session(['city' => 'Томск']);
        // 2
        $city = session('city');
        // 3
        session()->put('language', 'PHP');
        $lang = session()->get('language');
        return "Город: $city, Язык: $lang";
    }

    // Введение в куки в Laravel
    // Куки хранятся на устройстве пользователя, а данные в сессии хранятся на сервере
    //27
    public function setOneCookie()
    {
        return response('theme установлена')
            ->cookie('theme', 'dark', 60);
    }

    public function setTwoCookies()
    {
        return response('Две куки установлены')
            ->cookie('theme', 'dark', 60)
            ->cookie('lang', 'ru', 60);
    }
    public function helperRoute()
    {
        $url = route('posts.index');
        dump($url);
    }

}
