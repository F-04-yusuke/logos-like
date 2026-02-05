<?php
session_start();             // 1. セッションを使う宣言
include("functions.php");    // 2. 関数ファイル読み込み
check_session_id();          // 3. 門番を作動させる！

// IDがない場合は処理しない
if (!isset($_GET['id'])) {
    exit('paramError');
}

$id = $_GET['id'];
$pdo = connect_to_db();

// 論理削除（deleted_at に現在時刻を入れる＝削除扱いにする）
$sql = 'UPDATE gs_logos_table SET deleted_at = sysdate() WHERE id = :id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
    $status = $stmt->execute();
} catch (PDOException $e) {
    echo json_encode(["sql error" => "{$e->getMessage()}"]);
    exit();
}

header("Location:logos_read.php");
exit();