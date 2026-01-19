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
      <h1>Войти</h1>
      <form action="/login" method="post">
        @csrf
        @include('components.input', ['type' => 'email', 'name' => 'email', 'placeholder' => 'Электронная почта', "params" => 'required'])
        @include('components.input', ['type' => 'password', 'name' => 'password', 'placeholder' => 'Пароль', "params" => 'required'])
        <button type="submit">Отправить форму</button>
      </form>
    </div>
  </section>
</body>

</html>