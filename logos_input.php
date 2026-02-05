<?php
session_start();
include("functions.php");
check_session_id();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>LOGOS - 情報源の投稿</title>
  <style>
    body{font-family:sans-serif; padding:20px;}
    fieldset{border:1px solid #ccc; padding:20px; border-radius:5px; max-width: 600px;}
    div{margin-bottom:15px;}
    label{display:inline-block; width:100px; font-weight:bold; vertical-align:top;}
    input[type=text], textarea, select {padding:5px; width: 70%;}
  </style>
</head>
<body>
  <form action="logos_create.php" method="POST">
    <fieldset>
      <legend>投稿：<?= get_theme_title() ?></legend>
      <a href="logos_read.php">一覧画面へ</a>
      <a href="logos_logout.php">ログアウト</a>
      <br><br>

      <div>
        <label>URL:</label>
        <input type="text" name="url" required maxlength="255" placeholder="https://...">
      </div>

      <div>
        <label>分類:</label>
        <select name="source_type">
          <option value="YouTube">YouTube</option>
          <option value="記事">記事</option>
          <option value="書籍">書籍</option>
          <option value="X">X</option>
          <option value="その他">その他</option>
        </select>
      </div>

      <div>
        <label>該当箇所:</label>
        <input type="text" name="time_page" maxlength="64" placeholder="例: 7:15, p.42">
      </div>

      <div>
        <label>コメント:</label>
        <textarea name="comment" rows="4" placeholder="コメントを入力してください"></textarea>
      </div>

      <button type="submit">投稿する</button>
    </fieldset>
  </form>
</body>
</html>