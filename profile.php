<?php
  require_once __DIR__ .'/helpers.php';
  session_start();
  $userId = $_SESSION['user']['id'];
  $userLogin = $_SESSION['user']['login'];
  $userRole = $_SESSION['user']['role'];
  $adminStatus = "<p>Слушаю и повинуюсь</p>";

  if($userId == '') {
    header("Location: /index.php");
  }
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Профиль</title>
    <link rel="stylesheet" href="assets/styles/style.css" />
  </head>
  <body>
    <main>
      <form method="post" action="logout.php">
        <h2>Профиль</h2>
        <p>Добро пожаловать, <?= $userLogin ?></p>
        <p>ID сессии: <?= $userId ?></p>
        <p>Роль: <?= $userRole ?></p>
        <?php
          if($userRole === 'admin') {
            echo $adminStatus;
          }
    
        ?>
        <button type="submit" name="logout">Выход</button>
      </form> 
    </main>
  </body>
</html>
