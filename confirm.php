<?php
// フォーム以外からのアクセスは contact.php にリダイレクト
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// 元の値を取得
$raw_name    = $_POST['name']    ?? '';
$raw_company = $_POST['company'] ?? '';
$raw_email   = $_POST['email']   ?? '';
$raw_age     = $_POST['age']     ?? '';
$raw_message = $_POST['message'] ?? '';

// 必須チェック（どれか1つでも未入力ならエラーを表示）
$errors = [];

if (trim($raw_name) === '') {
    $errors[] = 'お名前が未入力です。';
}
if (trim($raw_company) === '') {
    $errors[] = '会社名が未入力です。';
}
if (trim($raw_email) === '') {
    $errors[] = 'メールアドレスが未入力です。';
}
if (trim($raw_age) === '') {
    $errors[] = '年齢が未入力です。';
}
if (trim($raw_message) === '') {
    $errors[] = 'お問い合わせ内容が未入力です。';
}

// 表示用
$name    = htmlspecialchars($raw_name, ENT_QUOTES, 'UTF-8');
$company = htmlspecialchars($raw_company, ENT_QUOTES, 'UTF-8');
$email   = htmlspecialchars($raw_email, ENT_QUOTES, 'UTF-8');
$age     = htmlspecialchars($raw_age, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($raw_message, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム - 確認画面</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>お問い合わせフォーム - 確認画面</h2>
    </header>

    <div class="container">
        <aside>
            <nav>
                <ul>
                    <li><a href="index.php">トップページ</a></li>
                    <li><a href="popular.php">人気投稿</a></li>
                    <li><a href="products.php">エンジニアおすすめ商品</a></li>
                    <li><a href="articles.php">エンジニアおすすめ記事</a></li>
                    <li><a href="post.php">投稿ページ</a></li>
                </ul>
            </nav>
        </aside>

        <main>
        <?php if (!empty($errors)) : ?>
            <div class="error-messages">
                <p>以下の項目が未入力です。入力内容を確認してください。</p>
                <ul>
                    <?php foreach ($errors as $error) : ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="send.php" method="POST">
            <table>
                <tr>
                    <th>お名前</th>
                    <td><?php echo $name; ?></td>
                </tr>
                <tr>
                    <th>会社名</th>
                    <td><?php echo $company; ?></td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td><?php echo $email; ?></td>
                </tr>
                <tr>
                    <th>年齢</th>
                    <td><?php echo $age; ?></td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td><?php echo nl2br($message); ?></td>
                </tr>
            </table>

            <!-- 送信用の hidden フィールド -->
            <input type="hidden" name="name" value="<?php echo $name; ?>">
            <input type="hidden" name="company" value="<?php echo $company; ?>">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <input type="hidden" name="age" value="<?php echo $age; ?>">
            <input type="hidden" name="message" value="<?php echo $message; ?>">

            <input type="submit" value="送信">
            <button type="button" onclick="history.back();">戻る</button>
        </form>
        </main>
    </div>

    <footer>
        <p>横のボタンを押すとfooterの背景色が変わります。</p>
        <button type="button" id="footerButton">押してみてね!</button>
    </footer>

    <script src="style.js"></script>
</body>
</html>
