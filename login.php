<?php
$csvFile = "users.csv";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    if (!file_exists($csvFile)) {
        $msg = "هیچ کاربری ثبت نشده است!";
    } else {
        $rows = file($csvFile);
        $found = false;

        foreach ($rows as $row) {
            list($u, $p) = explode(",", trim($row));

            if ($u == $user && $p == $pass) {
                $found = true;
                break;
            }
        }

        if ($found)
            $msg = "ورود موفقیت‌آمیز!";
        else
            $msg = "نام کاربری یا رمز اشتباه است!";
    }
}
?>
<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>ورود</h2>

    <?php if (!empty($msg)) echo "<p>$msg</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="نام کاربری">
        <input type="password" name="password" placeholder="رمز عبور">
        <button type="submit">ورود</button>
    </form>

    <a href="register.php">ثبت‌نام</a>
</div>
