<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>お問い合わせフォーム</h2>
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
        <form action="confirm.php" method="POST">
            <table>
                <tr>
                    <th>お名前</th>
                    <td><input type="text" name="name" size="40" required></td>
                </tr>
                <tr>
                    <th>会社名</th>
                    <td><input type="text" name="company" size="40"></td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td><input type="email" name="email" size="40" required></td>
                </tr>
                <tr>
                    <th>年齢</th>
                    <td><input type="text" name="age" size="40"></td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td><textarea name="message" rows="5" cols="40"></textarea></td>
                </tr>
            </table>
            <input type="submit" value="送信">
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

