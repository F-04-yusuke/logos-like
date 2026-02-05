<?php
include("functions.php");

if (
  !isset($_POST['username']) || $_POST['username'] == '' ||
  !isset($_POST['password']) || $_POST['password'] == ''
) {
  exit('ParamError');
}

$username = $_POST["username"];
$password = $_POST["password"];

$pdo = connect_to_db();

// 重複チェック
$sql = "SELECT COUNT(*) FROM users_table WHERE username=:username";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':username', $username, PDO::PARAM_STR);
$stmt->execute();

if ($stmt->fetchColumn() > 0) {
  echo "<p>すでにそのユーザー名は使われています。</p>";
  echo "<a href='logos_register.php'>戻る</a>";
  exit();
}

// ★ここが変更点：パスワードをハッシュ化する
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// 登録処理（暗号化したパスワードを入れる）
$sql = "INSERT INTO users_table (id, username, password, is_admin, is_deleted, created_at, updated_at) VALUES (NULL, :username, :password, 0, 0, sysdate(), sysdate())";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':username', $username, PDO::PARAM_STR);
$stmt->bindValue(':password', $password_hash, PDO::PARAM_STR); // ハッシュ値をセット
$status = $stmt->execute();

if ($status == false) {
  $error = $stmt->errorInfo();
  exit("QueryError:".$error[2]);
} else {
  header("Location: logos_login.php");
  exit();
}