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
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name = $_POST["name"] ?? '';
        $age = $_POST["age"] ?? ''; 
        $phone = $_POST["phone"] ?? '';
        $email = $_POST["email"] ?? '';
        $address = $_POST["address"] ?? '';

        $hasError = false;

        if (!preg_match("/^[ぁ-んァ-ヶ一-龥a-zA-Z]+$/u", $name))  {
            echo "<p>名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
            $hasError = true;
        }

        if (!preg_match("/^[0-9]+$/", $age)|| $age < 0 || $age > 150) {
            echo "<p>年齢は0から150の間で入力してください。</p>";
            $hasError = true;
        }

        if (!preg_match("/^[0-9-]+$/", $phone)) {
            echo "<p>電話番号は半角数字とハイフンのみ使用できます。</p>";
            $hasError = true;
        }

        if (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)) {
            echo "<p>メールアドレスの形式が正しくありません。</p>";
            $hasError = true;
        }

        if (!preg_match("/^[ぁ-んァ-ヶ一-龥a-zA-Z0-9\-ー\s]+$/u", $address)) {
            echo "<p>住所はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
            $hasError = true;
        } 
        
        if (!$hasError) {
            echo "<p>名前: ". htmlspecialchars($name, ENT_QUOTES, 'UTF-8')."</p>";
            echo "<p>年齢: ". htmlspecialchars($age, ENT_QUOTES, 'UTF-8')."</p>";
            echo "<p>電話番号: ". htmlspecialchars($phone, ENT_QUOTES, 'UTF-8')."</p>";
            echo "<p>メールアドレス: ". htmlspecialchars($email, ENT_QUOTES, 'UTF-8')."</p>";
            echo "<p>住所: ". htmlspecialchars($address, ENT_QUOTES, 'UTF-8')."</p>";
        }

        } else { 
            echo "<p>データが送信されていません。</p>";
    }
    ?>
</body>
</html>
