<?php
session_start();
include("functions.php");
check_session_id();

// 1. 入力チェック
if (
  !isset($_POST['url']) || $_POST['url'] == '' ||
  !isset($_POST['id']) || $_POST['id'] == ''
) {
  exit('ParamError');
}

// 2. データの受け取り
$id = $_POST["id"];
$url = $_POST["url"];
$source_type = $_POST["source_type"];
$time_page = $_POST["time_page"];
$comment = $_POST["comment"]; // summary から comment に変更

// 3. DB接続
$pdo = connect_to_db();

// 4. SQL作成 (ここを comment カラムに修正)
$sql = "UPDATE gs_logos_table SET 
          url = :url, 
          source_type = :source_type, 
          time_page = :time_page, 
          comment = :comment, 
          indate = sysdate() 
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

// 5. バインド変数の設定
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':source_type', $source_type, PDO::PARAM_STR);
$stmt->bindValue(':time_page', $time_page, PDO::PARAM_STR);
$stmt->bindValue(':comment', $comment, PDO::PARAM_STR); // comment をセット
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

// 6. 実行
try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

// 7. 一覧へ戻る
header("Location: logos_read.php");
exit();
?>