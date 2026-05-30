<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="style.css">
        <title>STEP4 テスト</title>
    </head>
    <body>
        <h1>フォーム入力</h1>
        <form action="confirm.php" method="post">
            <label for="name">名前:</label>
            <input type="text" id="name" name="name" autocomplete="name"><br>

            <label for="age">年齢:</label>
            <input type="number" id="age" name="age"><br>

            <label for="phone">電話番号:</label>
            <input type="tel" id="phone" name="tel" autocomplete="tel"><br>

            <label for="email">メールアドレス:</label>
            <input type="email" id="email" name="email"><br>

            <label for="address">住所:</label>
            <input type="text" id="address" name="address" autocomplete="address"><br>

            <label for="question">質問:</label>
            <input type="text" id="question" name="question"><br>

            <label for="gender">性別:</label>
            <select id="gender" name="gender">
                <option value="男性">男性</option>
                <option value="女性">女性</option>
            </select><br>

            <button type="submit">送信</button>
        </form>
    </body>
</html>
