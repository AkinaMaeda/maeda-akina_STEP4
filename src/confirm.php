<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>STEP4 テスト</title>
</head>
<body>
    <h2>入力内容確認</h2>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $age = $_POST["age"];
        $tel = $_POST["tel"];
        $emailaddress = $_POST["email"];
        $address = $_POST["address"];
        $equestion = $_POST["question"];
        $gender = $_POST["gender"];

        //名前がひらがな、カタカナ、漢字、英字のみで構成されているかどうかを確認する
        if (preg_match("/^[a-zA-Zぁ-んァ-ヶー一-龠々\s]+$/u", $name)) {
            echo "<p>名前: $name</p>";
        } else {
            echo "<p>名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
        }

        //年齢が0〜150の間で入力されているかどうかを確認する
        if (preg_match("/^[0-9]+$/", $age) && $age >= 0 && $age <= 150) {
            echo "<p>年齢: $age</p>";
        } else {
            echo "<p>年齢は0から150の間で入力してください。</p>";
        }

        //電話番号が半角数字とハイフンのみで構成されているかどうかを確認する
        if (preg_match("/^[0-9\-]+$/", $tel) && strlen($tel) <= 13) {
            echo "<p>電話番号: $tel</p>";
        } else {
            echo "<p>電話番号は半角数字とハイフンのみ使用できます。</p>";
        }

        //メールアドレスが正しい形式で入力されているかどうかを確認する
        if (filter_var($emailaddress, FILTER_VALIDATE_EMAIL)) {
            echo "<p>メールアドレス: $emailaddress</p>";
        } else {
            echo "<p>メールアドレスの形式が正しくありません。</p>";
        }

        //住所が日本語、英字、数字、スペースのみで構成されているかどうかを確認する
        if (preg_match("/^[a-zA-Z0-9ぁ-んァ-ヶー一-龠々\s]+$/u", $address)) {
            echo "<p>住所: $address</p>";
        } else {
            echo "<p>住所は日本語、英字、数字、スペースのみ使用できます。</p>";
        }

        echo "<p>質問: $equestion</p>";
        echo "<p>性別: $gender</p>";
    }
?>
</body>
</html>