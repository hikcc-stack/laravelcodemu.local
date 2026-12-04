<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Добавить пользователя</title>
</head>
<body>
<h1>Новый пользователь</h1>
<form action="/storeuser" method="POST">
    @csrf
    <div>
        <input type="text" name="name" placeholder="Имя" value="{{ old('name') }}">
    </div>
    <br>
    <div>
        <input type="text" name="email" placeholder="Email" value="{{ old('email') }}">
    </div>
    <br>
    <div>
        <input type="password" name="password" placeholder="Пароль">
    </div>
    <br>
    <button type="submit">Сохранить</button>
</form>
</body>
</html>
