<?php
session_start();

// セッション変数を空にする
$_SESSION = array();

// クッキー（ブラウザ側の鍵）も期限切れにして消す
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 42000, '/');
}

// サーバー側のセッションを破壊
session_destroy();

// ログイン画面に戻る
header("Location: logos_login.php");
exit();
?>