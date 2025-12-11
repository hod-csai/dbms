<?php
session_start();
date_default_timezone_set("Asia/Kolkata");

if (isset($_POST['login'])) {
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['start'] = time();
}

if (isset($_POST['logout'])) {
    $duration = time() - $_SESSION['start'];
    $used = sprintf("%02d:%02d:%02d", floor($duration/3600), floor(($duration%3600)/60), $duration%60);
    echo "<h2>Thank You, {$_SESSION['name']}!</h2><p>Usage Time: <b>$used</b></p>";
    session_destroy();
    exit();
}
?>
<!DOCTYPE html>
<html>
<body>
<?php if (!isset($_SESSION['name'])) { ?>
    <h2>Enter Name</h2>
    <form method="post">
        <input type="text" name="name" required>
        <input type="submit" name="login" value="Submit">
    </form>
<?php } else { ?>
    <div style="position:absolute;top:10px;right:20px;">Start Time: <?= date("H:i:s", $_SESSION['start']) ?></div>
    <h2>Hello, <?= $_SESSION['name'] ?>!</h2>
    <form method="post">
        <input type="submit" name="logout" value="Logout">
    </form>
<?php } ?>
<hr>
<h3>Date: <?= date("d-m-Y") ?><br>Time: <?= date("H:i:s") ?><br>Day: <?= date("l") ?></h3>
</body>
</html>