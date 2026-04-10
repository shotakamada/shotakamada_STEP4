<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>フォーム入力</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>フォーム入力</h1>
    <form action="confirm.php" method="post">
        <p>
        <label for="name">名前<br>
        <input type="text" id="name" name="name" required>
        </label><br>
        </p>

        <p>
        <label for="age">年齢<br>
        <input type="text" id="age" name="age" required>
        </label><br>
        </p>

        <p>
        <label for="phone">電話番号<br>
        <input type="tel" id="phone" name="phone" required>
        </label><br>
        </p>

        <p>
        <label for="email">メールアドレス<br>
        <input type="email" id="email" name="email" required>
        </label><br>
        </p>

        <p>
        <label for="address">住所<br>
        <input type="text" id="address" name="address" required>
        </label><br>
        </p>

        <p>
        <label for="question">質問<br>
        <textarea id="question" name="question" cols="80" rows="5" required></textarea>
        </label><br>
        </p>

        <p>
        <label for="gender">性別<br>
        <select name="gender" id="gender">
            <option value="male">男性</option>
            <option value="female">女性</option>
        </select></label><br><br>
        </p>

        <button type="submit">送信</button>
    </form>
    

        <p>
            <?php
                date_default_timezone_set('Asia/Tokyo');
                echo date('Y年m月d日 H:i:s');
            ?>
        </p>
</body>
</html>

