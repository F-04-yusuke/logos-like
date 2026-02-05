<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>LOGOS - ログイン</title>
  <style>
    /* 簡易的なデザイン */
    body{font-family:sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; margin:0;}
    fieldset{border:1px solid #ccc; padding:20px; border-radius:5px; background:#f9f9f9;}
    legend{font-weight:bold; padding:0 10px;}
    div{margin-bottom:15px;}
    input{padding:5px;}
    button{cursor:pointer; padding:5px 10px;}
  </style>
</head>
<body>
  <form action="logos_login_act.php" method="POST">
    <fieldset>
      <legend>LOGOS ログイン</legend>
      <div>ID: <input type="text" name="username" placeholder="IDを入力" required></div>
      <div>PW: <input type="text" name="password" placeholder="PWを入力" required></div>
      <button type="submit">LOGIN</button>
      <div style="margin-top: 15px; font-size: 14px;">
        初めての方はこちら<br>
        <a href="logos_register.php">新規ユーザー登録</a>
      </div>
    </fieldset>
  </form>
</body>
</html>