<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Редактирование пользователя</title>
</head>
<body>
<h2>Редактирование пользователя: {{ $user->name }}</h2>
<form action="{{ route('main.user.update', $user->id) }}" method="POST">
    @csrf
    <div>
        <label>Имя:</label>
        <input type="text" name="name" value="{{ $user->name }}" required>
    </div>
    <div>
        <label>Email:</label>
        <input type="email" name="email" value="{{ $user->email }}" required>
    </div>
    <button type="submit">Сохранить</button>
</form>
</body>
</html>
