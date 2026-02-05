<?php
session_start();
include("functions.php");
check_session_id(); // まずログインしてるか？
check_admin();      // 次に管理者か？
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>管理者画面</title>
</head>
<body>
    <h1>管理者専用ページ</h1>
    <p>ようこそ、管理者さん。</p>
    <p>このページは kanri_flg が 1 の人しか見れません。</p>
    <a href="logos_read.php">一覧画面へ戻る</a>
</body>
</html>