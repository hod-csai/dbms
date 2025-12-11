<!DOCTYPE html>
<html>
<head><title>Sum of Digits</title></head>
<body>
<h2>Sum of Individual Digits</h2>
<form method="post">
    Enter a Number: <input type="number" name="num" required>
    <input type="submit" value="Find Sum">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST["num"];
    $sum = array_sum(str_split($num));
    echo "<h3>Sum of digits of $num = $sum</h3>";
}
?>
</body>
</html>