<!DOCTYPE html>
<html>
<head><title>Palindrome Check</title></head>
<body>
<h2>Palindrome Number Checker</h2>
<form method="post">
    Enter a Number: <input type="number" name="num" required>
    <input type="submit" value="Check Palindrome">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST["num"];
    $result = ($num == strrev($num)) ? "is a" : "is NOT a";
    echo "<h3>$num $result Palindrome Number.</h3>";
}
?>
</body>
</html>