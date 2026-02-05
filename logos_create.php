<?php
session_start(); // セッション開始（必須！）
include("functions.php");
check_session_id();

// 1. データの受け取り
$url = $_POST["url"];
$source_type = $_POST["source_type"];
$time_page = $_POST["time_page"];
$comment = $_POST["comment"];

// ★ここが追加：ログインしている人のIDを取得
$user_id = $_SESSION["user_id"];

// 2. DB接続
$pdo = connect_to_db();

// 3. SQL作成（user_id を追加）
$sql = "INSERT INTO gs_logos_table (id, user_id, url, source_type, time_page, comment, indate) 
        VALUES (NULL, :user_id, :url, :source_type, :time_page, :comment, sysdate())";

$stmt = $pdo->prepare($sql);

// 4. バインド変数
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT); // ★追加
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':source_type', $source_type, PDO::PARAM_STR);
$stmt->bindValue(':time_page', $time_page, PDO::PARAM_STR);
$stmt->bindValue(':comment', $comment, PDO::PARAM_STR);

$status = $stmt->execute();

// ...（以下エラーチェックなどはそのまま）...
if ($status == false) {
  $error = $stmt->errorInfo();
  exit("QueryError:".$error[2]);
} else {
  header("Location: logos_read.php");
  exit();
}
?>