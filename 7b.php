<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "student_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch students
$students = $conn->query("SELECT * FROM students")->fetch_all(MYSQLI_ASSOC);

// Selection sort by marks
function selectionSort(&$arr, $key) {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        $minIndex = $i;
        for ($j = $i + 1; $j < $n; $j++) {
            if ($arr[$j][$key] < $arr[$minIndex][$key]) $minIndex = $j;
        }
        [$arr[$i], $arr[$minIndex]] = [$arr[$minIndex], $arr[$i]];
    }
}

selectionSort($students, "marks");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Sorting</title>
    <style>
        body { font-family: Arial; background: #f0f4f8; padding: 20px; }
        h2 { text-align: center; color: #333; }
        table { margin: 30px auto; border-collapse: collapse; width: 70%; background: white; box-shadow: 0 0 10px #ccc; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background: #2c7be5; color: white; }
        tr:nth-child(even) { background: #f8f9fa; }
    </style>
</head>
<body>
    <h2>Student Records - Selection Sort</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Marks</th></tr>
        <?php foreach ($students as $s): ?>
        <tr><td><?=$s['id']?></td><td><?=$s['name']?></td><td><?=$s['marks']?></td></tr>
        <?php endforeach; ?>
    </table>
</body>
</html>