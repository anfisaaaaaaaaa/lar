<header>
  <div class="container header__content">
    <a href="/">
      <img src="{{asset('assets/images/logotype/VershinyLogotype.svg')}}" alt="logo">
    </a>
    <div class="header__links">
      @auth
      <form action="/logout" method="post">
        @csrf
        <button type="submit">Выйти</button>
      </form>
      @else
      <a class="btn" href="/register">Создать аккаунт</a>
      <a class="btn" href="/login">Войти</a>
      @endauth
    </div>
  </div>
</header>