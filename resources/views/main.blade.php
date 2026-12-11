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

</body>
</html>
