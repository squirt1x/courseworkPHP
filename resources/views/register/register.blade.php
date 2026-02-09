<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Регистрация / Вход</title>
  <link rel="stylesheet" href="{{ asset('resources/css/lishnee.css') }}">
  <link rel="stylesheet" href="{{ asset('resources/css/register.css') }}">
  <script src="{{ asset('resources/js/register.js') }}" defer></script>
</head>
<body data-mode="{{ session('mode', 'register') }}">
  <div class="auth-bg">
    <div class="auth-card">

      <a href="/"><button class="close-button" type="button">
        <img src="resources/images/close.svg" alt="Закрыть" />
      </button></a>

      <div class="auth-header">
        <h1 class="auth-title">
          <span class="auth-link register-link">Зарегистрироваться</span> /
          <span class="auth-link login-link">Войти</span>
        </h1>
      </div>

      <div class="main-underline"></div>

      <form class="auth-form" method="POST" action="/reg">
        @csrf

        <input type="hidden" name="mode" id="auth-mode" value="register">

        <div class="input-wrapper">
          <input
            id="email"
            name="email"
            type="email"
            placeholder="Почта"
            class="input-field input-email"
            required
          />
        </div>

        <div class="input-wrapper">
          <input
            id="password"
            name="password"
            type="password"
            placeholder="Пароль"
            class="input-field input-password"
            minlength="6"
            required
          />
          <button type="button" class="eye-button" aria-label="Показать пароль">
            <img src="resources/images/eye.svg" alt="Показать/скрыть пароль" />
          </button>
        </div>

        <button type="submit" class="submit-button">
          Зарегистрироваться
        </button>
      </form>

      @if ($errors->has('auth'))
          <p class="message" style="color:red;">
              {{ $errors->first('auth') }}
          </p>
      @endif

    </div>
  </div>

</body>
</html>
