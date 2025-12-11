<?php
$counter_file = "counter.txt";
if (!file_exists($counter_file)) file_put_contents($counter_file, 0);
$counter = (int)file_get_contents($counter_file) + 1;
file_put_contents($counter_file, $counter);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Visitor Counter</title>
    <style>
        body { background: #f7f7f7; font-family: Arial, sans-serif; text-align: center; margin-top: 100px; }
        .container { background: white; width: 400px; margin: auto; padding: 30px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        h1 { color: #444; }
        .count { font-size: 60px; font-weight: bold; color: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Website Visitor Counter</h1>
        <p>Total number of visitors:</p>
        <div class="count"><?= $counter ?></div>
    </div>
</body>
</html>