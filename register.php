<?php
$csvFile = "users.csv";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    if ($user == "" || $pass == "") {
        $msg = "تمام فیلدها الزامی هستند.";
    } else {
        $line = "$user,$pass\n";
        file_put_contents($csvFile, $line, FILE_APPEND);
        $msg = "ثبت‌نام انجام شد!";
    }
}
?>
<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>ثبت‌نام</h2>

    <?php if (!empty($msg)) echo "<p>$msg</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="نام کاربری">
        <input type="password" name="password" placeholder="رمز عبور">
        <button type="submit">ثبت‌نام</button>
    </form>

    <a href="login.php">ورود</a>
</div>
