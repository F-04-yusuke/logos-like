<?php
include("functions.php");
session_start();
check_session_id();

// 1. どの投稿(logos_id)が押されたか受け取る
$logos_id = $_GET["logos_id"];
$user_id = $_SESSION["user_id"];

$pdo = connect_to_db();

// 2. 「すでに押しているか？」を確認
$sql = 'SELECT COUNT(*) FROM logos_like_table WHERE user_id=:user_id AND logos_id=:logos_id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':logos_id', $logos_id, PDO::PARAM_INT);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

$like_count = $stmt->fetchColumn();

// 3. 押してあれば削除、押してなければ追加
if ($like_count != 0) {
  // すでに押されている -> 解除(DELETE)
  $sql = 'DELETE FROM logos_like_table WHERE user_id=:user_id AND logos_id=:logos_id';
} else {
  // まだ押されていない -> 登録(INSERT)
  $sql = 'INSERT INTO logos_like_table (id, user_id, logos_id, created_at) VALUES (NULL, :user_id, :logos_id, sysdate())';
}

// 4. SQL実行
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':logos_id', $logos_id, PDO::PARAM_INT);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

// 5. 一覧画面に戻る
header("Location:logos_read.php");
exit();