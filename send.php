<?php
// フォーム以外からのアクセスは contact.php にリダイレクト
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// フォームから送られてきたデータを受け取る
$name        = $_POST['name']        ?? '';
$companyName = $_POST['company']     ?? '';
$email       = $_POST['email']       ?? '';
$age         = $_POST['age']         ?? '';
$message     = $_POST['message']     ?? '';

// メール本文の作成
$to      = 'test@test.com'; 
$subject = 'お問い合わせフォームからのメッセージ';

$body  = "名前 : {$name}\n";
$body .= "会社名 : {$companyName}\n";
$body .= "メールアドレス : {$email}\n";
$body .= "年齢 : {$age}\n";
$body .= "お問い合わせ内容 : {$message}\n";

// 送信元ヘッダー
$headers = '';
if (!empty($email)) {
    $headers = "From: {$email}\r\n";
}

// メール送信処理
$isSent = @mail($to, $subject, $body, $headers);

// 特定のメールアドレスを入力すると成功画面を表示
// メールアドレスが "success@test.com" の場合は成功画面、それ以外は失敗画面を表示
$testEmail = 'success@test.com';
if (strtolower(trim($email)) === strtolower($testEmail)) {
    $isSent = true; 
}

// 画面表示用メッセージ
$resultMessage = $isSent
    ? 'お問い合わせが送信されました。ありがとうございます！'
    : '申し訳ありませんが、メール送信に失敗しました。時間をおいて再度お試しください。';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム - 送信完了画面</title>
</head>
<body>
    <h1>お問い合わせフォーム - 送信完了画面</h1>
    <p><?php echo htmlspecialchars($resultMessage, ENT_QUOTES, 'UTF-8'); ?></p>
    <p><a href="contact.php">お問い合わせフォームに戻る</a></p>
</body>
</html>
