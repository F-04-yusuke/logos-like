<?php
session_start();
include("functions.php");
check_session_id();
$pdo = connect_to_db();

// ソート機能
$order_sql = "ORDER BY indate DESC";
if (isset($_GET["sort"])) {
    if ($_GET["sort"] === "like") {
        $order_sql = "ORDER BY like_count DESC, indate DESC";
    } elseif ($_GET["sort"] === "old") {
        // 古い順（昇順）
        $order_sql = "ORDER BY indate ASC";
    }
}


// SQL改造：users_table も結合して「username」を取得する
$sql = 'SELECT 
          gs_logos_table.*, 
          users_table.username, 
          result_table.like_count 
        FROM gs_logos_table
        LEFT JOIN users_table ON gs_logos_table.user_id = users_table.id
        LEFT OUTER JOIN (
          SELECT logos_id, COUNT(id) AS like_count FROM logos_like_table GROUP BY logos_id
        ) AS result_table
        ON gs_logos_table.id = result_table.logos_id ' . $order_sql;

$stmt = $pdo->prepare($sql);
$status = $stmt->execute();

if ($status == false) {
  $error = $stmt->errorInfo();
  exit("QueryError:".$error[2]);
}

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
$output = "";

foreach ($result as $record) {
  $like_count = $record['like_count'] !== NULL ? $record['like_count'] : 0;
  
  // 投稿者名が取れない場合（古いデータなど）は「不明」にする
  $poster_name = $record['username'] ? $record['username'] : "不明";

  // ボタンの出し分けロジック
  // 「自分の投稿」または「管理者(is_admin=1)」ならボタンを表示
  $edit_link = "";
  $delete_link = "";

  if ($_SESSION["user_id"] == $record["user_id"] || $_SESSION["kanri_flg"] == 1) {
      $edit_link = "<a href='logos_edit.php?id={$record["id"]}'>編集</a>";
      $delete_link = "<a href='logos_delete.php?id={$record["id"]}'>削除</a>";
  } else {
      $edit_link = "-"; // 権限なし
      $delete_link = "-"; // 権限なし
  }

  $output .= "
    <tr>
      <td>{$poster_name}</td>  
      <td><a href='{$record["url"]}' target='_blank'>Link</a></td> 
      <td>{$record["source_type"]}</td> <td>{$record["time_page"]}</td>   
      <td>{$record["comment"]}</td>     
      <td>
        <a href='logos_like_create.php?logos_id={$record["id"]}'>参考になった ({$like_count})</a>
      </td> 
      <td>{$record["indate"]}</td>      
      <td>{$edit_link}</td>             
      <td>{$delete_link}</td>           
    </tr>
  ";
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>LOGOS - 情報源一覧</title>
  <style>
    body{padding:20px; font-family:sans-serif;}
    table{width:100%; border-collapse: collapse; margin-top:20px;}
    th, td{border: 1px solid #ccc; padding: 10px; text-align:left;}
    th{background-color: #f0f0f0;}
    a{text-decoration:none; color:#007bff;}
  </style>
</head>
<body>
  <fieldset>
    <legend>LOGOS - <?= get_theme_title() ?></legend>
    <p>ようこそ、<?= $_SESSION["name"] ?> さん</p> <a href="logos_input.php">新規投稿</a>
    <a href="logos_logout.php">ログアウト</a>

    <div style="margin: 10px 0;">
      並び替え：
      <a href="logos_read.php?sort=new">新しい順</a> |
      <a href="logos_read.php?sort=old">古い順</a> | 
      <a href="logos_read.php?sort=like">評価が高い順</a>
    </div>

    <table>
      <thead>
        <tr>
          <th>投稿者</th>
          <th>URL</th>
          <th>分類</th>
          <th>該当箇所</th>
          <th>コメント</th>
          <th>評価</th>
          <th>登録日時</th> 
          <th>操作</th>
          <th>削除</th>
        </tr>
      </thead>
      <tbody>
        <?= $output ?>
      </tbody>
    </table>
  </fieldset>
</body>
</html>