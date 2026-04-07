<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>入力内容確認</h1>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $age = $_POST["age"];
        $phone = $_POST["phone"];
        $email = $_POST["email"];
        $address = $_POST["address"];
        $question = $_POST["question"];
        $gender = $_POST["gender"];

        if (!preg_match("/^[ぁ-んァ-ヶ一-龥a-zA-Z]+$/u", $name)) {
            echo "<p>名前: a</p>";
        }

        if (!preg_match("/^[0-9]+$/", $age)) {
            echo "<p>年齢: 10</p>";
        }

        if (!preg_match("/^[0-9]+$/", $phone)) {
            echo "<p>電話番号: 123-456-2345</p>";
        }

        if (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)) {
            echo "<p>メールアドレス: a@gmail.com</p>";
        }

        if (!preg_match("/^[ぁ-んァ-ヶ一-龥a-zA-Z]+$/", $address)) {
            echo "<p>住所: a</p>";
        } 

        if (!preg_match("/^[ぁ-んァ-ヶ一-龥a-zA-Z]+$/u", $question)) {
            echo "<p>質問: a<p>";
        }

        if (!preg_match("/^[ぁ-んァ-ヶ一-龥a-zA-Z]+$/u", $question)) {
            echo "<p>性別: 男性<p>";
        }
    
    } else { 
        echo "<p>データが送信されていません。</p>";
    }
    ?>
</body>
</html>
