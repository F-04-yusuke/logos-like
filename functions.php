<?php
// DB接続関数（PDO）
function connect_to_db()
{
    // XAMPPの初期設定
    $dbn = 'mysql:dbname=gs_php_logos;charset=utf8;port=3306;host=localhost';
    $user = 'root';
    $pwd = '';

    try {
        return new PDO($dbn, $user, $pwd);
    } catch (PDOException $e) {
        echo json_encode(["db error" => "{$e->getMessage()}"]);
        exit();
    }
}

// --------------------------------------------------
// ログイン状態をチェックする関数（門番）
// --------------------------------------------------
function check_session_id()
{
    // 失敗パターン：
    // 1. セッションキー(chk_ssid)を持っていない (!isset)
    // 2. 持っているキーが、サーバーの鍵と一致しない (!=)
    if (!isset($_SESSION["chk_ssid"]) || $_SESSION["chk_ssid"] != session_id()) {
        // ログイン画面へ強制退去
        header('Location: logos_login.php');
        exit();
    } else {
        // 成功パターン：
        // 鍵を新しく作り直して、セッション時間を延長する（セキュリティ対策）
        session_regenerate_id(true);
        $_SESSION["chk_ssid"] = session_id();
    }
}

// --------------------------------------------------
// 管理者かどうかチェックする関数（LOGOS版）
// --------------------------------------------------
function check_admin()
{
  // ログインしているかチェック
  if (
    !isset($_SESSION['chk_ssid']) || 
    $_SESSION['chk_ssid'] != session_id()
  ) {
    header('Location: logos_login.php');
    exit();
  } 
  
  // 管理者フラグ(kanri_flg)が 1 ではない場合
  if (!isset($_SESSION['kanri_flg']) || $_SESSION['kanri_flg'] != 1) {
    // 一般ユーザーなので一覧画面へ強制移動
    header('Location: logos_read.php');
    exit();
  } else {
    // 管理者なのでOK
    session_regenerate_id(true);
    $_SESSION['chk_ssid'] = session_id();
  }
}
function get_theme_title() {
    return "美味しいコーヒーのある生活";
}