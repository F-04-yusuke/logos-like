<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>LOGOSユーザ登録</title>
  <style>
    /* 簡易的な中央寄せスタイル */
    body{font-family:sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; margin:0;}
    fieldset{border:1px solid #ccc; padding:20px; border-radius:5px;}
    div{margin-bottom:10px;}
  </style>
</head>
<body>
  <form action="logos_register_act.php" method="POST">
    <fieldset>
      <legend>LOGOSユーザ登録画面</legend>
      <div>
        ID: <input type="text" name="username" required>
      </div>
      <div>
        PW: <input type="text" name="password" required>
      </div>
      <div>
        <button>Register</button>
      </div>
      <a href="logos_login.php">or login</a>
    </fieldset>
  </form>
</body>
</html>