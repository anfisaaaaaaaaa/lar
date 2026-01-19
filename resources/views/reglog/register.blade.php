<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
  <title>Document</title>
</head>

<body>
  @include('components.header')
  <section class="container form_section">
    <div class="form--default">
      <h1>Регистрация</h1>
      <form action="/register" method="post">
        @csrf
        @include('components.input', ['name' => 'name', 'placeholder' => 'Имя', "params" => 'required'])
        @include('components.input', ['name' => 'surname', 'placeholder' => 'Фамилия', "params" => 'required'])
        @include('components.input', ['name' => 'patronymic', 'placeholder' => 'Отчество'])
        @include('components.input', ['name' => 'phone', 'placeholder' => 'Номер телефона', "params" => 'required'])
        @include('components.input', ['name' => 'login', 'placeholder' => 'Логин', "params" => 'required'])
        @include('components.input', ['type' => 'email', 'name' => 'email', 'placeholder' => 'Электронная почта', "params" => 'required'])
        @include('components.input', ['type' => 'password', 'name' => 'password', 'placeholder' => 'Пароль', "params" => 'required'])
        @include('components.input', ['type' => 'password', 'name' => 'password_confirmation', 'placeholder' => 'Подтверждение пароля', "params" => 'required'])
        @include('components.input', ['name' => 'age', 'placeholder' => 'Возраст', "params" => 'required'])
        <button type="submit">Отправить форму</button>
      </form>
    </div>
  </section>
</body>

</html>