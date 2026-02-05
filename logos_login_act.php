<?php
session_start();
include("functions.php");

$username = $_POST["username"];
$password = $_POST["password"];

$pdo = connect_to_db();

// ユーザー名だけで検索する（パスワードはここではチェックしない）
$sql = "SELECT * FROM users_table WHERE username = :username AND is_deleted = 0";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':username', $username, PDO::PARAM_STR);
$status = $stmt->execute();

if ($status == false) {
    $error = $stmt->errorInfo();
    exit("QueryError:".$error[2]);
}

$val = $stmt->fetch(PDO::FETCH_ASSOC);

// ★ここが変更点：パスワードの検証
if (!$val) {
    // ユーザーがいない
    echo "<p>IDまたはパスワードが間違っています。</p>";
    echo "<a href='logos_login.php'>戻る</a>";
    exit();
} elseif(password_verify($password, $val['password'])){ 
    // 【成功！】検証OK
    $_SESSION["chk_ssid"]  = session_id();
    $_SESSION["user_id"]   = $val['id'];      // ユーザーID
    $_SESSION["kanri_flg"] = $val['is_admin']; // 管理者フラグ
    $_SESSION["name"]      = $val['username']; // ユーザー名

    header("Location: logos_read.php");
    exit();
} else {
    // パスワード違い
    echo "<p>IDまたはパスワードが間違っています。</p>";
    echo "<a href='logos_login.php'>戻る</a>";
    exit();
}
?>