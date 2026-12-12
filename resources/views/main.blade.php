<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h4>28 Чтение куки </h4>
    @dump($value)
    <p>№2</p>
    <p>Вы обновили страницу: {{ $count }} раз(а).</p>
    <h4>32 Практика на куки в Laravel</h4>
    <h3>1. Язык сайта: {{ $locale }}</h3>
    <a href="/main?lang=ru">Русский (ru)</a>
    <a href="/main?lang=en">English (en)</a>
    <p>
        {{ $locale === 'ru' ? 'если язык русский русский текст' : 'if lang en - text en' }}
    </p>
    <h3>2 и 3. Тема оформления: {{ $theme }}</h3>
    <a href="/main?theme=light">Светлая</a>
    <a href="/main?theme=dark">Тёмная</a>
    <form action="/main" method="GET" style="display: inline;">
        <button type="submit" name="reset_theme" value="1">Сбросить тему</button>
    </form>
    <h4>33 Введение в flash-данные в Laravel</h4>
    <p>Так удобно показывать сообщения после редиректа: «запись сохранена», «ошибка», «удалено»</p>

    <h4>34 Запись flash через redirect with в Laravel</h4>
    <h4>форма добавления поста</h4>
    <form action="{{ route('main.post.store') }}" method="POST">
        @csrf
        <input type="text" name="title" placeholder="Названия поста" required>
        <input type="text" name="description" placeholder="Описание поста" required>
        <input type="text" name="user_id" placeholder="Id юзера" required>
        <button type="submit">Сохранить пост</button>
    </form>
    {{-- вывод постов --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Описание</th>
                <th>Id пользователя</th>
            </tr>
        </thead>
        <tbody>
        @foreach($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ $post->title }}</td>
                <td>{{ $post->description }}</td>
                <td>{{ $post->user_id }}</td>
            </tr>
        @endforeach()
        </tbody>
    </table>
    <p>Задания</p>
    <h4>форма добавления юзера</h4>
    <form action="{{ route('main.user.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Имя и Фамилия" required>
        <input type="text" name="email" placeholder="Электронная почта " required>
        <input type="text" name="password" placeholder="Пароль" required>
        <button type="submit">Сохранить пользователя</button>
    </form>
    <table class="users-info">
        <thead>
        <tr>
            <th>Id</th>
            <th>Имя</th>
            <th>Email</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td class="actions">
                    <!-- Кнопка редактирования -->
                    <a href="{{ route('main.user.edit', $user) }}" class="btn-edit">Изменить</a>
                    <!-- Кнопка удаления -->
                    <form action="{{route('main.user.delete', $user)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Вы уверены что хотите удалить данного пользователя')">Удалить</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <h4>35 Вывод flash-сообщения в Blade</h4>
    @if(session('status'))
        <div class="alert-{{ session('type', 'success') }}">
            <p class="alert">{{ session('status') }} (тип: {{ session('type') }})</p>
        </div>
    @endif
    <h4>36 Одноразовость flash-сообщений</h4>
    <p>после обновления странице сообщение, которое выводилось после создания юзера или поста пропало</p>
    <h4>38 Практика на flash</h4>
    <h4>39 Введение в генерацию URL</h4>
    <p>потому что при наличии множества строк и при изменении маршрута придётся искать все вхождения чтобы ничего не сломать</p>
    <p>именованный маршрут products</p>
    <p>Route::get('/products', [ProductController::class, 'index'])->name('products.index')</p>
    <h4>41 хелпер route в laravel</h4>
    <a href="{{route('home')}}">home</a>
    <a href="{{route('about')}}">about</a>
    @dump($url)
    <h4>42 Проверка имени маршрута laravel</h4>
    @dump($contactUrl)
    @if (Route::has('about'))
        <a href="{{route('about')}}">about</a>
    @endif
    <h4>43 параметры route laravel</h4>
    <a href="{{route('posts.show', ['id' => 5])}}">post 5</a>
    <a href="{{route('posts.show', ['id'=> $post->id])}}">
        {{$post -> title}}
    </a>
    <a href="{{route('posts.show', ['id' => 5])}}">post 5</a>
    <a href="{{route('showUser', ['id' => 10])}}">user 10</a>
    @foreach ($workers as $worker)
        <a href="{{ route('worker.show', ['slug' => $worker->slug]) }}">
            {{ $worker->name }}
        </a>
    @endforeach
    <h4>44 хелпер url</h4>
    @dump($url1)
    <a href="{{url('/about')}}}">about</a>
    @dump($url2)
    <h4>45 хелпер asset</h4>
    <link rel="stylesheet" href="{{asset('css/app.css')}}">
    <script src="{{asset('js/app.js')}}"></script>
    <img src="{{asset('images/nagiev.jpg')}}" alt="logo">
    <h4>47 Текущий url laravel</h4>
    @dump($current)
    @dump($fullUrl)
    <h4>48 предыдущий url laravel</h4>
    @dump($previous)
    <a href="{{url()->previous()}}">back</a>
    <h4>49 практика по url</h4>
    <p>№1</p>
    @foreach ($posts as $post)
        <div>
            <h2>{{ $post->title }}</h2>
            <a href="{{ route('posts.show', ['id' => $post->id]) }}">Подробнее</a>
        </div>
    @endforeach
    <p>№3</p>
    <nav>
        <ul>
            <li><a href="{{ route('home') }}">Главная</a></li>
            <li><a href="{{ route('about') }}">О нас</a></li>
            <li><a href="{{ route('contact') }}">Контакты</a></li>
        </ul>
    </nav>
    <p>№4</p>
    <img src="{{asset('images/harlamov.jpg')}}" alt="harlamov">
    <link rel="stylesheet" href="{{asset('css/app.css')}}">
    @if (Route::has('home'))
        <a href="{{ route('home') }}">На главную</a>
    @endif
    <h4>50 Введение в Form Request в Laravel</h4>
    <p>№1</p>
    <p>чтобы не загромождать код и разделить ответственность</p>
    <p>№2</p>
    <p>форма регистрации, редактирования/создания товара</p>
    <p>№3</p>
    <p>в FormRequest валидация запускается сама до входа в тело действия, а не прописывается вручную</p>
    <h4>Создание Form Request в Laravel</h4>
    <p>созданный класс лежит по пути app/http/requests наследуется от FormRequest </p>
    <h4>Метод rules в Form Request Laravel</h4>
    <p>полями</p>
</body>
</html>
