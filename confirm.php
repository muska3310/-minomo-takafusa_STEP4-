<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("フォームから送信してください。");
}

//入力値を受け取る
$name =$_POST["name"] ?? "";
$age = $_POST["age"] ?? "";
$phone = $_POST["phone"] ?? "";
$email = $_POST["email"] ?? "";
$address = $_POST["address"] ?? "";
$question = $_POST["question"] ?? "";

//エラーメッセ－ジを入れる配列
$errors = [];

//名前のチェック
if ($name ==="" || !preg_match("/\A[ぁ-ゖァ-ヺ一-龯々ーA-Za-z]+\z/u", $name)) {
    $errors[] = "名前はひらがな、カタカナ、漢字、英字のみ使用できます。";
}

//年齢のチェック
if ($age === "" || !ctype_digit($age) || (int)$age < 0 || (int)$age > 150) {
    $errors[] = "年齢は0から150の間で入力してください。";
}

//電話番号のチェック
if ($phone === "" || !preg_match("/\A[0-9-]+\z/", $phone)) {
    $errors[] = "電話番号は半角数字とハイフンのみ使用できます。";
}

//メールアドレスのチェック
if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "メールアドレスの形式が正しくありません。";
}

//住所のチェック
if ($address === "" || !preg_match("/\A[ぁ-ゖァ-ヺ一-龯々ーA-Za-z0-9-]+\z/u", $address)) {
    $errors[] = "住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ使用できます。";
}

//エラーがある場合
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "<br>";
    }
    exit;
}

//表示する値を安全に変換
$name = htmlspecialchars($_POST["name"] ?? "", ENT_QUOTES, "UTF-8");
$age = htmlspecialchars($_POST["age"] ?? "", ENT_QUOTES, "UTF-8");
$phone = htmlspecialchars($_POST["phone"]  ?? "", ENT_QUOTES, "UTF-8");
$email = htmlspecialchars($_POST["email"]  ?? "", ENT_QUOTES, "UTF-8");
$address = htmlspecialchars($_POST["address"] ?? "", ENT_QUOTES, "UTF-8");
$question = htmlspecialchars($_POST["question"] ?? "", ENT_QUOTES, "UTF-8");
$gender = htmlspecialchars($_POST["gender"] ?? "", ENT_QUOTES, "UTF-8");

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>入力内容確認</h1>

    <div class="container">

        <div class="form-group">
            <p>名前：<?php echo $name; ?></p>
        </div>

        <div class="form-group">
            <p>年齢：<?php echo $age; ?></p>
        </div>

        <div class="form-group">
            <p>電話番号：<?php echo $phone; ?></p>
        </div>

        <div class="form-group">
            <p>メールアドレス：<?php echo $email; ?></p>
        </div>

        <div class="form-group">
            <p>住所：<?php echo $address; ?></p>
        </div>

        <div class="form-group">
            <p>質問：<?php echo $question; ?></p>
        </div>

        <div class="form-group">
            <p>性別：<?php echo $gender; ?></p>
        </div>

        <button type="button" onclick="history.back()">戻る</button>

    </div>

</body>

</html>