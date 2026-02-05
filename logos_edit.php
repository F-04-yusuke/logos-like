<?php
// 1. ログインチェックなど
session_start();
include("functions.php");
check_session_id();

// 2. ID受け取り
if (!isset($_GET['id'])) {
    exit('paramError');
}
$id = $_GET['id'];

// 3. DB接続・データ取得
$pdo = connect_to_db();
$sql = 'SELECT * FROM gs_logos_table WHERE id=:id';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
    $status = $stmt->execute();
} catch (PDOException $e) {
    echo json_encode(["sql error" => "{$e->getMessage()}"]);
    exit();
}

$record = $stmt->fetch(PDO::FETCH_ASSOC);

// データが取れなかった場合
if (!$record) {
    exit('データが見つかりませんでした');
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>LOGOS - 情報源の編集</title>
  <style>
    body{font-family:sans-serif; padding:20px;}
    fieldset{border:1px solid #ccc; padding:20px; border-radius:5px; max-width: 600px;}
    legend{font-weight:bold; font-size: 1.2em;}
    div{margin-bottom:15px;}
    label{display:inline-block; width:100px; font-weight:bold; vertical-align:top;}
    input[type=text], textarea, select {padding:5px; width: 70%;}
  </style>
</head>
<body>
  <form action="logos_update.php" method="POST">
    <fieldset>
      <legend>編集：<?= get_theme_title() ?></legend>
      <a href="logos_read.php">一覧画面へ</a>
      <a href="logos_logout.php">ログアウト</a>
      <br><br>

      <div>
        <label>URL:</label>
        <input type="text" name="url" value="<?= $record['url'] ?>" required maxlength="255">
      </div>

      <div>
        <label>分類:</label>
        <select name="source_type">
          <option value="YouTube" <?= $record['source_type'] === 'YouTube' ? 'selected' : '' ?>>YouTube</option>
          <option value="記事" <?= $record['source_type'] === '記事' ? 'selected' : '' ?>>記事</option>
          <option value="書籍" <?= $record['source_type'] === '書籍' ? 'selected' : '' ?>>書籍</option>
          <option value="X" <?= $record['source_type'] === 'X' ? 'selected' : '' ?>>X</option>
          <option value="その他" <?= $record['source_type'] === 'その他' ? 'selected' : '' ?>>その他</option>
        </select>
      </div>

      <div>
        <label>該当箇所:</label>
        <input type="text" name="time_page" value="<?= $record['time_page'] ?>" maxlength="64">
      </div>

      <div>
        <label>コメント:</label>
        <textarea name="comment" rows="4" maxlength="500"><?= $record['comment'] ?></textarea>
      </div>
      
      <input type="hidden" name="id" value="<?= $record['id'] ?>">

      <button type="submit">更新する</button>
    </fieldset>
  </form>
</body>
</html>