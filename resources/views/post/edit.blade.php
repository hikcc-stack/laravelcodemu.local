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
<h1>Редактировать пост №{{ $post->id }}</h1>
<form method="POST" action="/post/{{ $post->id }}/update">
    @csrf
    <div>
        <label>Заголовок:</label><br>
        <input
            type="text"
            name="title"
            value="{{ old('title', $post->title) }}"
        >
    </div>
    <br>
    <div>
        <label>Описание:</label><br>
        <textarea name="description">{{ old('description', $post->description) }}</textarea>
    </div>
    <br>
    <button type="submit">Сохранить</button>
</form>
</body>
</html>
