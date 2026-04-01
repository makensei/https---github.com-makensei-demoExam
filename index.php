<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Welcome</title>
    <link rel="stylesheet" href="assets/styles/style.css" />
  </head>
  <body>
    <main>
      <div>
        <h2>Регистрация</h2>
        <form action="registration.php" method="post">
          <input required ="text" placeholder="Логин" name="login" />
          <input required ="password" placeholder="Пароль" name="password" />
          <button type="submit">Зарегистрироваться</button>
        </form>
      </div>
      <div>
        <h2>Вход</h2>
        <form action="login.php" method="post">
          <input required ="text" placeholder="Логин" name="login" />
          <input required ="password" placeholder="Пароль" name="password" />
          <button type="submit">Войти</button>
        </form>
      </div>
    </main>
  </body>
</html>
